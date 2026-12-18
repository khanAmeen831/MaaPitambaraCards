window.customerHero = (count) => ({
    slide: 0,
    playing: false,
    timer: null,
    frame: null,
    media: null,
    onVisibility: null,
    onMotionChange: null,

    init() {
        this.media = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.playing = !this.media.matches && count > 1;
        this.onVisibility = () => this.schedule();
        this.onMotionChange = (event) => {
            if (event.matches) {
                this.playing = false;
                this.stopTyping();
                this.schedule();
            }
        };
        document.addEventListener('visibilitychange', this.onVisibility);
        this.media.addEventListener('change', this.onMotionChange);
        this.$nextTick(() => {
            this.startTyping();
            this.schedule();
        });
    },

    destroy() {
        clearInterval(this.timer);
        this.stopTyping();
        document.removeEventListener('visibilitychange', this.onVisibility);
        this.media.removeEventListener('change', this.onMotionChange);
    },

    schedule() {
        clearInterval(this.timer);
        if (this.playing && !document.hidden && count > 1) {
            this.timer = setInterval(() => this.showSlide(this.slide + 1), 5000);
        }
    },

    showSlide(index) {
        const previous = this.$el.querySelectorAll('.hero-slide')[this.slide];
        if (previous?.contains(document.activeElement) && this.$refs.play) {
            this.$refs.play.focus();
        }
        this.slide = (index + count) % count;
        this.$nextTick(() => this.startTyping());
        this.schedule();
    },

    togglePlayback() {
        this.playing = !this.playing;
        this.schedule();
    },

    stopTyping() {
        cancelAnimationFrame(this.frame);
        this.$el.querySelectorAll('.hero-typing').forEach((element) => {
            element.classList.remove('hero-typing');
            element.style.removeProperty('--hero-text-color');
            delete element.dataset.typed;
        });
    },

    startTyping() {
        this.stopTyping();
        if (this.media.matches) return;

        const active = this.$el.querySelectorAll('.hero-slide')[this.slide];
        let duration = 0;
        const parts = Array.from(active.querySelectorAll('.hero-animated'), (element) => {
            const characters = Array.from(element.textContent);
            const speed = element.closest('h1') ? 24 : 12;
            const part = { element, characters, speed, delay: duration };
            duration += characters.length * speed + 150;
            element.style.setProperty('--hero-text-color', getComputedStyle(element).color);
            element.dataset.typed = '';
            element.classList.add('hero-typing');
            return part;
        });
        const started = performance.now();
        const step = (now) => {
            parts.forEach(({ element, characters, speed, delay }) => {
                const length = Math.max(0, Math.floor((now - started - delay) / speed));
                element.dataset.typed = characters.slice(0, length).join('');
            });
            if (now - started < duration) this.frame = requestAnimationFrame(step);
            else this.stopTyping();
        };
        this.frame = requestAnimationFrame(step);
    },
});
