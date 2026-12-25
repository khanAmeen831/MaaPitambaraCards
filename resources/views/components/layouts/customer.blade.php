<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Maa Pitambara Cards | Corporate Printing &amp; ID Studio</title>
    <link rel="icon" type="image/webp" href="{{ asset('customer/logo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('customer/tailwind-config.js') }}"></script>
    <script src="{{ asset('customer/hero.js') }}"></script>
    <script src="{{ asset('customer/testimonials.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('customer/styles.css') }}">
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="antialiased min-h-screen flex flex-col">
    <livewire:customer.navigation />
    <main class="flex-1">{{ $slot }}</main>
    <footer class="bg-brandDark text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-10 lg:gap-12">
            <div class="min-w-0">
                <h2 class="font-bold text-brandLime mb-5">Quick Links</h2>
                <ul class="space-y-2.5 text-sm text-white/75">
                    <li><a href="{{ route('customer.home') }}" wire:navigate class="hover:text-brandLime transition">Home</a></li>
                    <li><a href="{{ route('customer.about') }}" wire:navigate class="hover:text-brandLime transition">About Us</a></li>
                    <li><a href="{{ route('customer.career') }}" wire:navigate class="hover:text-brandLime transition">Career</a></li>
                    <li><a href="{{ route('customer.contact') }}" wire:navigate class="hover:text-brandLime transition">Contact Us</a></li>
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
            <div class="col-span-2 lg:col-span-1 min-w-0">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <h2 class="font-bold text-brandLime">{{ $footerContact['reach_heading'] }}</h2>
                </div>
                <ul class="space-y-3 text-sm text-white/75 leading-relaxed">
                    <li class="flex items-start gap-2"><span aria-hidden="true">📍</span><span><b>Maa Pitambara Cards</b> <br>{{ $footerContact['address'] }}</span></li>
                    <li class="flex items-start gap-2"><span aria-hidden="true">📞</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerContact['phone']) }}" class="hover:text-brandLime transition">{{ $footerContact['phone'] }}</a></li>
                    <li class="flex items-start gap-2"><span aria-hidden="true">✉️</span><a href="mailto:{{ str_replace('%40', '@', rawurlencode($footerContact['email'])) }}" class="break-all hover:text-brandLime transition">{{ $footerContact['email'] }}</a></li>
                    <li class="flex items-start gap-2"><span aria-hidden="true">🕒</span><span>{{ $footerContact['hours'] }}</span></li>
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
</body>
</html>
