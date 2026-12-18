<div>
    <div class="eyebrow">Account settings</div>
    <h1>My profile</h1>
    <p class="muted">Manage your personal information.</p>
    <section class="card form-card">
        <h2>Profile details</h2>
        <p class="muted">Update the name and email address associated with your account.</p>
        @if ($message) <div class="success" role="status">{{ $message }}</div> @endif
        <form wire:submit="save">
            <div class="field">
                <label for="name">Name</label>
                <input id="name" type="text" wire:model="name" autocomplete="name" required>
                @error('name') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" type="email" wire:model="email" autocomplete="email" required>
                @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="actions"><button class="button" type="submit" wire:loading.attr="disabled">Save changes</button></div>
        </form>
    </section>
</div>
