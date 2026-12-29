<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Maa Pitambara Cards | Corporate Printing &amp; ID Studio</title>
    <link rel="icon" type="image/webp" href="{{ asset('customer/logo.webp') }}">
    <script src="{{ asset('customer/theme.js') }}"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('customer/tailwind-config.js') }}"></script>
    <script src="{{ asset('customer/hero.js') }}"></script>
    <script src="{{ asset('customer/testimonials.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('customer/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/theme.css') }}">
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body id="page-top" class="antialiased min-h-screen flex flex-col">
    <div class="bg-gray-800 text-white">
        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2 sm:flex-nowrap sm:px-6">
            <div class="ml-auto flex shrink-0 items-center gap-1 sm:gap-2">
                @include('livewire.customer.partials.social-links', ['contact' => $footerContact])
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerContact['phone']) }}" class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full bg-brandOrange px-2 py-1 text-[11px] font-semibold text-white transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:gap-2 sm:px-3 sm:py-1.5 sm:text-sm">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M2.7 2.5a1.5 1.5 0 0 1 1.6-.35l2.4 1a1.5 1.5 0 0 1 .9 1.5l-.2 2.1a1.5 1.5 0 0 1-.8 1.2l-1.2.6a12.1 12.1 0 0 0 5.4 5.4l.6-1.2a1.5 1.5 0 0 1 1.2-.8l2.1-.2a1.5 1.5 0 0 1 1.5.9l1 2.4a1.5 1.5 0 0 1-.35 1.6l-1.3 1.3a2 2 0 0 1-1.9.55A17 17 0 0 1 2.15 5.7a2 2 0 0 1 .55-1.9L4 2.5Z"/>
                    </svg>
                    <span>Call Us</span>
                </a>
                <button type="button" data-theme-toggle aria-label="Dark mode" aria-pressed="false" title="Dark mode" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/50 text-white transition hover:bg-white/15 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <svg data-theme-icon="dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.5 8.5 0 1 0 10.7 10.7Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg data-theme-icon="light" class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <livewire:customer.navigation />
    <main class="flex-1">{{ $slot }}</main>
    <footer class="bg-brandDark text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-10 lg:gap-x-16 lg:gap-y-12">
            <div class="col-span-2 min-w-0 lg:col-span-1">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <h2 class="font-bold text-brandLime">{{ $footerContact['reach_heading'] }}</h2>
                </div>
                <ul class="space-y-3 text-sm text-white/75 leading-relaxed">
                    <li class="flex items-start gap-2"><span aria-hidden="true">📍</span><span><b>Maa Pitambara Cards</b> <br>{{ $footerContact['address'] }}</span></li>
                    <li class="flex items-start gap-2"><span aria-hidden="true">📞</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerContact['phone']) }}" class="hover:text-brandLime transition">{{ $footerContact['phone'] }}</a></li>
                    <li class="flex items-start gap-2"><span aria-hidden="true">✉️</span><a href="mailto:{{ str_replace('%40', '@', rawurlencode($footerContact['email'])) }}" class="break-all hover:text-brandLime transition">{{ $footerContact['email'] }}</a></li>
                </ul>
            </div>
            <div class="min-w-0">
                <h2 class="font-bold text-brandLime mb-5">Quick Links</h2>
                <ul class="space-y-2.5 text-sm text-white/75">
                    <li><a href="{{ route('customer.home') }}" wire:navigate class="hover:text-brandLime transition">Home</a></li>
                    <li><a href="{{ route('customer.about') }}" wire:navigate class="hover:text-brandLime transition">About Us</a></li>
                    <li><a href="{{ route('customer.career') }}" wire:navigate class="hover:text-brandLime transition">Career</a></li>
                    <li><a href="{{ route('customer.contact') }}" wire:navigate class="hover:text-brandLime transition">Contact Us</a></li>
                    <li><a href="{{ route('customer.disclaimer') }}" wire:navigate class="hover:text-brandLime transition">Disclaimer</a></li>
                    <li><a href="{{ route('customer.quote') }}" wire:navigate class="font-semibold hover:text-brandLime transition">Get Quote →</a></li>
                </ul>
            </div>
            <div class="min-w-0">
                <h2 class="font-bold text-brandLime mb-5">Our Services</h2>
                <ul class="space-y-2.5 text-sm text-white/75">
                    @foreach ($footerCategories as $category)
                        <li><a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="hover:text-brandLime transition">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-span-2 min-w-0 lg:col-span-1">
                <h2 class="font-bold text-brandLime mb-5">Support</h2>
                <ul class="space-y-3 text-sm text-white/75 leading-relaxed">
                    <li class="flex items-start gap-2"><span aria-hidden="true">🕒</span><span>{{ $footerContact['hours'] }}</span></li>
                    @if (filled($footerContact['facebook_url'] ?? null) || filled($footerContact['instagram_url'] ?? null) || filled($footerContact['youtube_url'] ?? null) || filled($footerContact['linkedin_url'] ?? null) || filled($footerContact['whatsapp_url'] ?? null) || filled($footerContact['google_maps_url'] ?? null))
                        <li class="flex items-start gap-2">
                            <span aria-hidden="true">🌐</span>
                            <div class="min-w-0">
                                <span class="mb-2 block">Social Platform</span>
                                @include('livewire.customer.partials.social-links', ['contact' => $footerContact])
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 flex flex-col sm:flex-row justify-between items-center gap-2 text-center sm:text-left text-xs text-white/55">
                <span>© {{ date('Y') }} Maa Pitambara Cards (mpc). All rights reserved.</span>
                <span>Weaving the Creativity...</span>
            </div>
        </div>
    </footer>
    <a href="#page-top" x-data="{ isVisible: false }" x-init="isVisible = window.scrollY > 300" @scroll.window.throttle.100ms="isVisible = window.scrollY > 300" @click.prevent="window.scrollTo({ top: 0, behavior: 'smooth' })" x-show="isVisible" x-transition.opacity.duration.200ms x-cloak aria-label="Back to top" title="Back to top" class="fixed bottom-6 right-6 z-50 flex h-12 w-12 items-center justify-center rounded-full bg-brandOrange text-white shadow-lg transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandDark">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="m6 14 6-6 6 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"/>
        </svg>
    </a>
</body>
</html>
