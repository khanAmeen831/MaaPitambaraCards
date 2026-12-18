<div>
    <div class="eyebrow">Account settings</div>
    <h1>Change password</h1>
    <p class="muted">Keep your account secure with a strong password.</p>
    <section class="card form-card">
        <h2>Update your password</h2>
        <p class="muted">Your new password must be at least 8 characters long.</p>
        @if ($message) <div class="success" role="status">{{ $message }}</div> @endif
        <form wire:submit="save">
            <div class="field">
                <label for="current_password">Current password</label>
                <input id="current_password" type="password" wire:model="current_password" autocomplete="current-password" required>
                @error('current_password') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="password">New password</label>
                <input id="password" type="password" wire:model="password" autocomplete="new-password" required>
                @error('password') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" required>
            </div>
            <div class="actions"><button class="button" type="submit" wire:loading.attr="disabled">Update password</button></div>
        </form>
    </section>
</div>
