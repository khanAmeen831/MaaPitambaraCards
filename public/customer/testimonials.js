window.customerCarousel = (count) => ({
    slide: 0,
    playing: false,
    timer: null,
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
                this.schedule();
            }
        };
        document.addEventListener('visibilitychange', this.onVisibility);
        this.media.addEventListener('change', this.onMotionChange);
        this.schedule();
    },

    destroy() {
        clearInterval(this.timer);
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
        this.slide = (index + count) % count;
        this.schedule();
    },

    togglePlayback() {
        this.playing = !this.playing;
        this.schedule();
    },
});

window.customerTestimonials = window.customerCarousel;

window.customerClientsSlider = (count, cloneCount) => ({
    position: cloneCount,
    visibleSlides: 1,
    transitionEnabled: true,
    playing: false,
    timer: null,
    media: null,
    onVisibility: null,
    onMotionChange: null,
    onResize: null,

    init() {
        this.media = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.playing = !this.media.matches && count > 1;
        this.onVisibility = () => this.schedule();
        this.onMotionChange = (event) => {
            if (event.matches) {
                this.playing = false;
                this.schedule();
            }
        };
        this.onResize = () => this.updateVisibleSlides();
        document.addEventListener('visibilitychange', this.onVisibility);
        window.addEventListener('resize', this.onResize, { passive: true });
        this.media.addEventListener('change', this.onMotionChange);
        this.updateVisibleSlides();
        this.schedule();
    },

    destroy() {
        clearInterval(this.timer);
        document.removeEventListener('visibilitychange', this.onVisibility);
        window.removeEventListener('resize', this.onResize);
        this.media.removeEventListener('change', this.onMotionChange);
    },

    updateVisibleSlides() {
        this.visibleSlides = window.innerWidth >= 1024 ? 5 : window.innerWidth >= 768 ? 3 : window.innerWidth >= 640 ? 2 : 1;
    },

    schedule() {
        clearInterval(this.timer);
        if (this.playing && !document.hidden && count > 1) {
            this.timer = setInterval(() => this.next(), 5000);
        }
    },

    next() {
        if (count < 2) {
            return;
        }

        this.position++;
        this.schedule();
    },

    previous() {
        if (count < 2) {
            return;
        }

        this.position--;
        this.schedule();
    },

    resetLoopPosition() {
        if (this.position === cloneCount - 1) {
            this.resetPosition(count + cloneCount - 1);
        } else if (this.position === count + cloneCount) {
            this.resetPosition(cloneCount);
        }
    },

    resetPosition(position) {
        this.transitionEnabled = false;
        this.position = position;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                this.transitionEnabled = true;
            });
        });
    },

    togglePlayback() {
        this.playing = !this.playing;
        this.schedule();
    },
});
