<div>
    <div class="brand"><span class="brand-mark">M</span><span>Maa Pitambara<small>Admin panel</small></span></div>
    <div class="eyebrow">Welcome back</div>
    <h1>Sign in</h1>
    <p class="muted">Enter your admin credentials to continue.</p>
    <form wire:submit="login">
        <div class="field">
            <label for="email">Email address</label>
            <input id="email" type="email" wire:model="email" autocomplete="username" required>
            @error('email') <p class="error" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" wire:model="password" autocomplete="current-password" required>
            @error('password') <p class="error" role="alert">{{ $message }}</p> @enderror
        </div>
        <div class="actions"><button class="button" type="submit" wire:loading.attr="disabled">Sign in</button></div>
    </form>
</div>
