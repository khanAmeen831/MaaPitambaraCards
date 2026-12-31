<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Settings / Your website</div>
            <h1>
                {{ match ($policy) {
                    'refund' => 'Refund & Cancellation Policy',
                    'shipping' => 'Shipping / Delivery Policy',
                    default => 'Terms & Privacy',
                } }}
            </h1>
            <p class="muted">
                {{ $policy === 'legal' ? 'Manage the legal content linked from the contact form.' : 'Manage the content displayed on this policy page.' }}
            </p>
        </div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <form wire:submit="save">
        @if ($policy === 'legal')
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
        @else
            @php($heading = $policy === 'refund' ? 'Refund & Cancellation Policy' : 'Shipping / Delivery Policy')
            <section class="card">
                <h2>{{ $heading }}</h2>
                <div class="field">
                    <label for="{{ $policy }}-content">{{ $heading }} content</label>
                    <div wire:ignore x-data="tinyMceEditor('content')" x-init="initialize($wire)" data-legal-editor="content">
                        <textarea id="{{ $policy }}-content" x-ref="textarea">{{ $content }}</textarea>
                        <p class="error" x-show="error" x-text="error" role="alert"></p>
                    </div>
                    @error('content') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
            </section>
            <div class="actions">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="save">Save {{ $heading }}</button>
            </div>
        @endif
    </form>
</div>
