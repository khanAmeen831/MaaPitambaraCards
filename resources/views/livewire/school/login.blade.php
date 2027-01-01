<div>
    <section class="mx-auto max-w-xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-lg sm:p-10">
            <p class="text-xs font-bold uppercase tracking-widest text-brandGreen">School portal</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold text-brandDark sm:text-4xl">School login</h1>
            <p class="mt-3 text-sm text-gray-600">Sign in with the email address and password provided to your school.</p>

            <form wire:submit="login" class="mt-8 space-y-5" autocomplete="off">
                <div>
                    <label for="school-email" class="mb-1 block text-sm font-semibold text-gray-700">Email address</label>
                    <input id="school-email" type="email" wire:model="email" autocomplete="username" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20">
                    @error('email') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="school-password" class="mb-1 block text-sm font-semibold text-gray-700">Password</label>
                    <input id="school-password" type="password" wire:model="password" autocomplete="current-password" required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20">
                    @error('password') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="login"
                    class="inline-flex w-full items-center justify-center rounded-full bg-brandGreen px-6 py-3 font-bold text-white transition hover:brightness-110 disabled:cursor-wait disabled:opacity-70">
                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login" role="status">Signing in...</span>
                </button>
            </form>
        </div>
    </section>
</div>
