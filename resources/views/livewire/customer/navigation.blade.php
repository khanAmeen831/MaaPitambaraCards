<header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm" x-data="{ open: false, services: false, selected: null, mobileServices: false, mobileCategory: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-20 gap-4">
        <a href="{{ route('customer.home') }}" wire:navigate class="flex items-center gap-3">
            <img src="{{ asset('customer/logo.webp') }}" alt="Maa Pitambara Cards logo" class="h-12 sm:h-14 w-auto rounded-full">
            <span class="leading-tight"><strong class="block font-display text-lg sm:text-xl lg:text-2xl text-brandDark">Maa Pitambara Cards</strong><span class="text-sm text-brandGreen"><b>Corporate Printing &amp; ID Studio</b></span></span>
        </a>
        <nav class="hidden xl:absolute xl:right-6 xl:top-1/2 xl:flex xl:-translate-y-1/2 items-center gap-2 text-sm font-medium 2xl:gap-3" aria-label="Main navigation">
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
            <button type="button" @click="$refs.productSearchDialog.showModal()" aria-haspopup="dialog" aria-controls="customer-product-search" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-brandGreen px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                    <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Search
            </button>
        </nav>
        <button type="button" class="xl:hidden p-3 text-2xl leading-none" @click="open = !open" :aria-expanded="open.toString()" aria-controls="customer-mobile-menu" aria-label="Toggle navigation">☰</button>
    </div>
    <nav id="customer-mobile-menu" x-cloak x-show="open" class="xl:hidden border-t px-4 py-4 grid gap-3 text-sm max-h-[calc(100vh-5rem)] overflow-y-auto" aria-label="Mobile navigation">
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
        <button type="button" @click="$refs.productSearchDialog.showModal(); open = false" aria-haspopup="dialog" aria-controls="customer-product-search" class="inline-flex items-center gap-2 rounded-full bg-brandGreen px-4 py-2.5 font-semibold text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            Search products
        </button>
    </nav>
    <dialog x-ref="productSearchDialog" id="customer-product-search" aria-labelledby="customer-product-search-title" @click.self="$el.close()" class="fixed inset-0 m-0 h-full max-h-full w-full max-w-none overflow-y-auto bg-transparent p-4 backdrop:bg-brandDark/60">
        <div class="mx-auto mt-[15vh] w-full max-w-xl rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="customer-product-search-title" class="font-display text-2xl font-bold text-brandDark">Search products</h2>
                    <p class="mt-1 text-sm text-gray-600">Find a product by name, SKU, category or subcategory.</p>
                </div>
                <button type="button" @click="$refs.productSearchDialog.close()" aria-label="Close product search" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-brandDark">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
            <form method="get" action="{{ route('customer.catalog') }}" wire:submit="performSearch" class="mt-6" autocomplete="off">
                <label for="customer-product-search-input" class="mb-2 block text-sm font-semibold text-brandDark">What are you looking for?</label>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input id="customer-product-search-input" wire:model="search" autofocus name="search" type="search" required aria-describedby="customer-product-search-help" placeholder="e.g. ID card, SKU or category" class="min-w-0 flex-1 rounded-xl border border-gray-300 px-4 py-3 text-sm text-brandDark outline-none transition placeholder:text-gray-400 focus:border-brandGreen focus:ring-2 focus:ring-brandGreen/20">
                    <button type="submit" wire:loading.attr="disabled" wire:loading.class="cursor-wait opacity-80" wire:target="performSearch" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brandOrange px-6 py-3 text-sm font-semibold text-white transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandOrange">
                        <svg wire:loading.remove wire:target="performSearch" class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.8"/>
                            <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <svg wire:loading wire:target="performSearch" class="h-4 w-4 motion-safe:animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/>
                            <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                        <span wire:loading.remove wire:target="performSearch">Search</span>
                        <span wire:loading wire:target="performSearch" role="status">Searching...</span>
                    </button>
                </div>
                <p id="customer-product-search-help" class="mt-2 text-xs text-gray-500">Search by product name, SKU, category or subcategory.</p>
            </form>
        </div>
    </dialog>
</header>
