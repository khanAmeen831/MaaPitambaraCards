<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Settings / Your website</div>
            <h1>Terms &amp; Privacy</h1>
            <p class="muted">Manage the legal content linked from the contact form.</p>
        </div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <form wire:submit="save">
        @foreach ([
            'termsContent' => ['Terms & Conditions', 'terms-content'],
            'privacyContent' => ['Privacy Policy', 'privacy-content'],
        ] as $property => [$heading, $id])
            <section class="card" wire:key="legal-section-{{ $property }}">
                <h2>{{ $heading }}</h2>
                <div class="field">
                    <label for="{{ $id }}">{{ $heading }} content</label>
                    <div wire:ignore x-data="tinyMceEditor('{{ $property }}')" x-init="initialize($wire)" data-legal-editor="{{ $property }}">
                        <textarea id="{{ $id }}" x-ref="textarea">{{ $this->{$property} }}</textarea>
                        <p class="error" x-show="error" x-text="error" role="alert"></p>
                    </div>
                    @error($property) <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
            </section>
        @endforeach
        <div class="actions">
            <button class="button" type="submit" wire:loading.attr="disabled" wire:target="save">Save Terms &amp; Privacy</button>
        </div>
    </form>
</div>
