<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Settings / Your website</div>
            <h1>Disclaimer page</h1>
            <p class="muted">Manage the disclaimer displayed on your website.</p>
        </div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <form wire:submit="save">
        <section class="card">
            <div class="field">
                <label for="disclaimer-content">Disclaimer content</label>
                <textarea id="disclaimer-content" wire:model="content" rows="16" maxlength="30000" required></textarea>
                @error('content') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
        </section>
        <div class="actions">
            <button class="button" type="submit" wire:loading.attr="disabled" wire:target="save">Save Disclaimer page</button>
        </div>
    </form>
</div>
