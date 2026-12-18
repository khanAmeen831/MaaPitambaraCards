<x-layouts.admin>
    <div class="eyebrow">Your workspace / Overview</div>
    <h1>Welcome back, {{ auth('admin')->user()->name }}</h1>
    <p class="muted">A little space to keep everything in order.</p>
    <section class="card dashboard-card">
        <div>
            <div class="eyebrow">Ready when you are</div>
            <h2 class="dashboard-title">Manage your account</h2>
            <p class="muted">Keep your profile information and password up to date, or head to your catalog.</p>
            <div class="quick-links">
                <a class="quick-link" href="{{ route('admin.categories') }}" wire:navigate>Manage categories &rarr;</a>
                <a class="quick-link" href="{{ route('admin.profile') }}" wire:navigate>Edit profile &rarr;</a>
                <a class="quick-link" href="{{ route('admin.password') }}" wire:navigate>Change password &rarr;</a>
            </div>
        </div>
        <div class="dashboard-mark" aria-hidden="true">M</div>
    </section>
</x-layouts.admin>
