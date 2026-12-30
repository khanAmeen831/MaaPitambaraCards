(() => {
    let tinyMceScriptPromise;
    const apiKey = document.currentScript?.dataset.tinymceApiKey;

    function loadTinyMce() {
        if (window.tinymce) {
            return Promise.resolve(window.tinymce);
        }

        if (!apiKey) {
            return Promise.reject(new Error('Set TINYMCE_API_KEY to enable the legal content editor.'));
        }

        if (!tinyMceScriptPromise) {
            tinyMceScriptPromise = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = `https://cdn.tiny.cloud/1/${encodeURIComponent(apiKey)}/tinymce/8/tinymce.min.js`;
                script.referrerPolicy = 'origin';
                script.crossOrigin = 'anonymous';
                script.onload = () => resolve(window.tinymce);
                script.onerror = () => reject(new Error('TinyMCE could not be loaded from Tiny Cloud.'));
                document.head.appendChild(script);
            });
        }

        return tinyMceScriptPromise;
    }

    document.addEventListener('alpine:init', () => {
        window.Alpine.data('tinyMceEditor', (property) => ({
            editor: null,
            error: '',

            async initialize($wire) {
                try {
                    const tinymce = await loadTinyMce();
                    const editors = await tinymce.init({
                        target: this.$refs.textarea,
                        plugins: 'link lists',
                        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link | removeformat',
                        menubar: false,
                        promotion: false,
                        statusbar: false,
                        height: 360,
                        setup: (editor) => {
                            editor.on('input change undo redo', () => {
                                $wire.$set(property, editor.getContent(), false);
                            });
                        },
                    });
                    this.editor = editors[0];
                } catch (error) {
                    this.error = error instanceof Error ? error.message : 'TinyMCE could not be initialized.';
                }
            },

            destroy() {
                this.editor?.remove();
            },
        }));
    });
})();
