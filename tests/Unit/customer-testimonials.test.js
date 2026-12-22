import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import { runInNewContext } from 'node:vm';

const script = readFileSync(new URL('../../public/customer/testimonials.js', import.meta.url), 'utf8');

function carousel(reducedMotion = false) {
    const listeners = {};
    const media = {
        matches: reducedMotion,
        addEventListener: (event, listener) => { listeners.motion = listener; },
        removeEventListener: () => { delete listeners.motion; },
    };
    const document = {
        hidden: false,
        addEventListener: (event, listener) => { listeners.visibility = listener; },
        removeEventListener: () => { delete listeners.visibility; },
    };
    let timer = null;
    const window = { matchMedia: () => media };
    runInNewContext(script, {
        window, document,
        setInterval: (callback) => { timer = callback; return callback; },
        clearInterval: () => { timer = null; },
    });

    return { component: window.customerTestimonials(3), document, listeners, tick: () => timer?.(), hasTimer: () => timer !== null };
}

test('carousel advances, wraps, and pauses', () => {
    const { component, tick, hasTimer } = carousel();
    component.init();
    tick();
    assert.equal(component.slide, 1);
    component.showSlide(2);
    tick();
    assert.equal(component.slide, 0);
    component.showSlide(-1);
    assert.equal(component.slide, 2);
    component.togglePlayback();
    assert.equal(hasTimer(), false);
    tick();
    assert.equal(component.slide, 2);
    component.destroy();
});

test('carousel respects reduced motion and page visibility', () => {
    const { component, document, listeners, hasTimer } = carousel(true);
    component.init();
    assert.equal(hasTimer(), false);
    component.togglePlayback();
    assert.equal(hasTimer(), true);
    document.hidden = true;
    listeners.visibility();
    assert.equal(hasTimer(), false);
    document.hidden = false;
    listeners.visibility();
    assert.equal(hasTimer(), true);
    listeners.motion({ matches: true });
    assert.equal(component.playing, false);
    assert.equal(hasTimer(), false);
    component.destroy();
    assert.equal(listeners.visibility, undefined);
    assert.equal(listeners.motion, undefined);
});
