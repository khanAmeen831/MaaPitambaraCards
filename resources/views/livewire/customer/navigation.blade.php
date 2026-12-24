<header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm" x-data="{ open: false, services: false, selected: null, mobileServices: false, mobileCategory: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-20 gap-4">
        <a href="{{ route('customer.home') }}" wire:navigate class="flex items-center gap-3">
            <img src="{{ asset('customer/logo.webp') }}" alt="Maa Pitambara Cards logo" class="h-12 sm:h-14 w-auto rounded-full">
            <span class="leading-tight"><strong class="block font-display text-lg sm:text-xl lg:text-2xl text-brandDark">Maa Pitambara Cards</strong><span class="text-sm text-brandGreen"><b>Corporate Printing &amp; ID Studio</b></span></span>
        </a>
        <nav class="hidden lg:flex items-center h-full gap-5 text-sm font-medium" aria-label="Main navigation">
            <a href="{{ route('customer.home') }}" wire:navigate @if (request()->routeIs('customer.home')) aria-current="page" @endif class="{{ request()->routeIs('customer.home') ? 'text-brandOrange font-semibold' : 'text-gray-700 hover:text-brandGreen' }}">Home</a>
            <div class="relative h-full flex items-center" @mouseenter="services = true" @mouseleave="if (!$el.contains(document.activeElement)) { services = false; selected = null }" @focusout="if (!$el.contains($event.relatedTarget)) { services = false; selected = null }" @click.outside="services = false; selected = null" @keydown.escape.stop="services = false; selected = null; $refs.servicesButton.focus()">
                <button x-ref="servicesButton" type="button" @click="services = !services" :aria-expanded="services.toString()" aria-controls="desktop-services-menu" class="inline-flex items-center gap-1 {{ request()->routeIs('customer.services.*', 'customer.catalog', 'customer.categories.*', 'customer.subcategories.*', 'customer.products.*') ? 'text-brandOrange font-semibold' : 'text-gray-700 hover:text-brandGreen' }}">
                    Services
                    <svg class="customer-nav-chevron" :class="{ 'is-open': services }" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div id="desktop-services-menu" x-cloak x-show="services" class="customer-services-menu">
                    <div class="customer-services-list">
                        <p class="services-menu-label">Our services</p>
                        @foreach ($categories as $category)
                            @php($children = $subcategories->get($category->id, collect()))
                            <div>
                                <a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="services-menu-link customer-category-link" @mouseenter="selected = {{ $category->id }}" @focus="selected = {{ $category->id }}" :class="{ 'customer-category-selected': selected === {{ $category->id }} }" @if ($children->isNotEmpty()) aria-haspopup="true" :aria-expanded="(selected === {{ $category->id }}).toString()" aria-controls="desktop-category-{{ $category->id }}" @keydown.right.prevent="$nextTick(() => document.getElementById('desktop-category-{{ $category->id }}').querySelector('a').focus())" @endif>
                                    <strong>{{ $category->name }}</strong>
                                    <span>{{ $children->isNotEmpty() ? $children->take(3)->pluck('name')->implode(', ') : 'Explore products' }}</span>
                                    @if ($children->isNotEmpty())
                                        <svg class="customer-category-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false">
                                            <path d="m6 3 5 5-5 5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @foreach ($categories as $category)
                        @php($children = $subcategories->get($category->id, collect()))
                        @if ($children->isNotEmpty())
                            <div id="desktop-category-{{ $category->id }}" x-cloak x-show="selected === {{ $category->id }}" class="customer-submenu" aria-label="{{ $category->name }} subcategories">
                                <p class="services-menu-label">Explore {{ $category->name }}</p>
                                @foreach ($children as $child)
                                    <a href="{{ route('customer.subcategories.show', [$category->id, $child->id]) }}" wire:navigate class="services-menu-link">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            <a href="{{ route('customer.about') }}" wire:navigate @if (request()->routeIs('customer.about')) aria-current="page" @endif class="{{ request()->routeIs('customer.about') ? 'text-brandOrange font-semibold' : 'text-gray-700 hover:text-brandGreen' }}">About Us</a>
            <a href="{{ route('customer.customers') }}" wire:navigate @if (request()->routeIs('customer.customers')) aria-current="page" @endif class="{{ request()->routeIs('customer.customers') ? 'text-brandOrange font-semibold' : 'text-gray-700 hover:text-brandGreen' }}">Our Customers</a>
            <a href="{{ route('customer.contact') }}" wire:navigate @if (request()->routeIs('customer.contact')) aria-current="page" @endif class="{{ request()->routeIs('customer.contact') ? 'text-brandOrange font-semibold' : 'text-gray-700 hover:text-brandGreen' }}">Contact Us</a>
            <a href="{{ route('customer.career') }}" wire:navigate @if (request()->routeIs('customer.career')) aria-current="page" @endif class="{{ request()->routeIs('customer.career') ? 'text-brandOrange font-semibold' : 'text-gray-700 hover:text-brandGreen' }}">Career</a>
            <a href="{{ route('customer.quote') }}" wire:navigate @if (request()->routeIs('customer.quote')) aria-current="page" @endif class="px-5 py-2.5 rounded-full bg-brandOrange text-white font-bold {{ request()->routeIs('customer.quote') ? 'ring-2 ring-brandGreen ring-offset-2' : '' }}">Get Quote</a>
        </nav>
        <button type="button" class="lg:hidden p-3" @click="open = !open" :aria-expanded="open.toString()" aria-controls="customer-mobile-menu" aria-label="Toggle navigation">☰</button>
    </div>
    <nav id="customer-mobile-menu" x-cloak x-show="open" class="lg:hidden border-t px-4 py-4 grid gap-3 text-sm max-h-[calc(100vh-5rem)] overflow-y-auto" aria-label="Mobile navigation">
        <a href="{{ route('customer.home') }}" wire:navigate @if (request()->routeIs('customer.home')) aria-current="page" @endif class="{{ request()->routeIs('customer.home') ? 'text-brandOrange font-semibold' : '' }}">Home</a>
        <button type="button" class="inline-flex items-center gap-1 text-left font-semibold {{ request()->routeIs('customer.services.*', 'customer.catalog', 'customer.categories.*', 'customer.subcategories.*', 'customer.products.*') ? 'text-brandOrange' : '' }}" @click="mobileServices = !mobileServices" :aria-expanded="mobileServices.toString()" aria-controls="customer-mobile-services">
            Services
            <svg class="customer-nav-chevron" :class="{ 'is-open': mobileServices }" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <div id="customer-mobile-services" x-cloak x-show="mobileServices" class="pl-4 grid gap-3">
            @foreach ($categories as $category)
                @php($children = $subcategories->get($category->id, collect()))
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="font-semibold">{{ $category->name }}</a>
                        @if ($children->isNotEmpty())
                            <button type="button" @click="mobileCategory = mobileCategory === {{ $category->id }} ? null : {{ $category->id }}" :aria-expanded="(mobileCategory === {{ $category->id }}).toString()" aria-label="Toggle {{ $category->name }} subcategories" aria-controls="mobile-category-{{ $category->id }}" class="mr-4 inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-gray-200 bg-white text-brandGreen shadow-sm transition hover:border-brandGreen hover:bg-brandGreen hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                                <svg :class="{ 'rotate-180': mobileCategory === {{ $category->id }} }" class="h-5 w-5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                    <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                    @if ($children->isNotEmpty())
                        <div id="mobile-category-{{ $category->id }}" x-cloak x-show="mobileCategory === {{ $category->id }}" class="pl-4 mt-2 grid gap-2 border-l-2 border-brandGreen/30">
                            @foreach ($children as $child)<a href="{{ route('customer.subcategories.show', [$category->id, $child->id]) }}" wire:navigate>{{ $child->name }}</a>@endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        @foreach (['about' => 'About Us', 'customers' => 'Our Customers', 'contact' => 'Contact Us', 'career' => 'Career'] as $name => $label)
            <a href="{{ route('customer.'.$name) }}" wire:navigate @if (request()->routeIs('customer.'.$name)) aria-current="page" @endif class="{{ request()->routeIs('customer.'.$name) ? 'text-brandOrange font-semibold' : '' }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('customer.quote') }}" wire:navigate @if (request()->routeIs('customer.quote')) aria-current="page" @endif class="font-bold text-brandOrange">Get Quote</a>
    </nav>
</header>
