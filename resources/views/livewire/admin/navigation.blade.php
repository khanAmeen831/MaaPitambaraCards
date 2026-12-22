<aside class="sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}" wire:navigate>
        <span class="brand-mark">M</span>
        <span>Maa Pitambara<small>Admin panel</small></span>
    </a>
    <div class="sidebar-divider"></div>
    <div class="nav-label">Workspace</div>
    <nav aria-label="Admin navigation">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" wire:navigate @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
            Dashboard
        </a>
        <a class="nav-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}" wire:navigate @if (request()->routeIs('admin.categories')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 10h18"/></svg></span>
            Categories
        </a>
        <a class="nav-link {{ request()->routeIs('admin.sliders*') ? 'active' : '' }}" href="{{ route('admin.sliders') }}" wire:navigate @if (request()->routeIs('admin.sliders*')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8" cy="9" r="1.5"/><path d="m4 17 5-5 4 4 3-3 4 4"/></svg></span>
            Sliders
        </a>
        <a class="nav-link {{ request()->routeIs('admin.why-choose-us') ? 'active' : '' }}" href="{{ route('admin.why-choose-us') }}" wire:navigate @if (request()->routeIs('admin.why-choose-us')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 2.8 5.7L21 9.6l-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9z"/></svg></span>
            Why choose us
        </a>
        <a class="nav-link {{ request()->routeIs('admin.testimonials') ? 'active' : '' }}" href="{{ route('admin.testimonials') }}" wire:navigate @if (request()->routeIs('admin.testimonials')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h6"/></svg></span>
            Testimonials
        </a>
        <a class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products') }}" wire:navigate @if (request()->routeIs('admin.products*')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7 12 3l8 4v10l-8 4-8-4zM4 7l8 4 8-4M12 11v10"/></svg></span>
            Products
        </a>
        <details @if (request()->routeIs('admin.settings.*')) open @endif>
            <summary class="nav-link" style="cursor: pointer">Settings</summary>
            <a class="nav-link {{ request()->routeIs('admin.settings.about') ? 'active' : '' }}" style="padding-left: 32px" href="{{ route('admin.settings.about') }}" wire:navigate @if (request()->routeIs('admin.settings.about')) aria-current="page" @endif>About</a>
            <a class="nav-link {{ request()->routeIs('admin.settings.contact') ? 'active' : '' }}" style="padding-left: 32px" href="{{ route('admin.settings.contact') }}" wire:navigate @if (request()->routeIs('admin.settings.contact')) aria-current="page" @endif>Contact</a>
        </details>
        <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}" href="{{ route('admin.profile') }}" wire:navigate @if (request()->routeIs('admin.profile')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg></span>
            My profile
        </a>
        <a class="nav-link {{ request()->routeIs('admin.password') ? 'active' : '' }}" href="{{ route('admin.password') }}" wire:navigate @if (request()->routeIs('admin.password')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v2"/></svg></span>
            Change password
        </a>
    </nav>
    <div class="sidebar-note"><strong>Your workspace</strong>Everything you need to manage your catalog.</div>
    <form class="logout" wire:submit="logout">
        <button class="nav-link" type="submit" wire:loading.attr="disabled">
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4M14 8l4 4-4 4M8 12h10"/></svg></span>
            Sign out
        </button>
    </form>
</aside>
