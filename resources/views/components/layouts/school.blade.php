<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>School Portal | {{ config('app.name') }}</title>
    <link rel="icon" type="image/webp" href="{{ asset('customer/logo.webp') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('customer/tailwind-config.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('customer/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/theme.css') }}">
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col bg-gray-50 antialiased">
    <header class="border-b border-gray-100 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="javascript:void(0)" class="flex items-center gap-3">
                <img src="{{ asset('customer/logo.webp') }}" alt="" class="h-10 w-10 rounded-full">
                <span class="font-display font-bold text-brandDark">Maa Pitambara Cards</span>
            </a>
            <span class="text-sm font-semibold text-brandGreen">School Portal</span>
        </div>
    </header>
    <main class="flex-1">{{ $slot }}</main>
    <footer class="border-t border-gray-100 bg-white px-4 py-5 text-center text-xs text-gray-500">
        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </footer>
    @livewireScripts
</body>
</html>
