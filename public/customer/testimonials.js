window.customerTestimonials = (count) => ({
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
