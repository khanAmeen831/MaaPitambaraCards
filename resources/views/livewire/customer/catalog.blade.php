<div>
    <section class="relative isolate overflow-hidden bg-brandDark py-14 text-white">
        <div class="relative z-10 mx-auto max-w-7xl px-4 text-center sm:px-6">
            <span class="text-xs font-bold uppercase tracking-widest text-brandLime">@if ($subcategory) {{ $category->name }} @endif</span>
            <h1 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">{{ $search !== '' ? 'Search results' : ($subcategory?->name ?? $category?->name ?? 'Browse the catalog') }}</h1>
            <p class="mt-3 text-white/75">{{ $search !== '' ? 'Products matching “'.$search.'”.' : 'Explore our products and request a tailored quote.' }}</p>
        </div>
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="catalog-starfield absolute inset-0"></div>
            <svg class="absolute left-[12%] top-5 h-3 w-3 text-brandLime/80 motion-safe:animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute left-[30%] bottom-5 h-2.5 w-2.5 text-white/70 motion-safe:animate-pulse" style="animation-delay: 700ms" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[30%] top-6 h-3.5 w-3.5 text-brandLime/70 motion-safe:animate-pulse" style="animation-delay: 350ms" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[12%] bottom-6 h-2.5 w-2.5 text-white/70 motion-safe:animate-pulse" style="animation-delay: 1s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute left-[5%] top-8 h-2 w-2 text-white/60 motion-safe:animate-pulse" style="animation-delay: 250ms" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute left-[22%] top-3 h-2 w-2 text-brandLime/60 motion-safe:animate-pulse" style="animation-delay: 1.2s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute left-[42%] bottom-2 h-1.5 w-1.5 text-white/50 motion-safe:animate-pulse" style="animation-delay: 1.5s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[42%] top-3 h-2 w-2 text-white/60 motion-safe:animate-pulse" style="animation-delay: 900ms" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[22%] bottom-3 h-2 w-2 text-brandLime/60 motion-safe:animate-pulse" style="animation-delay: 1.4s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[5%] top-1/2 h-1.5 w-1.5 text-white/60 motion-safe:animate-pulse" style="animation-delay: 500ms" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="catalog-star-drift absolute left-[7%] bottom-10 h-2 w-2 text-brandLime/70" style="animation-delay: 1.1s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute left-[20%] top-1/2 h-1.5 w-1.5 text-white/50 motion-safe:animate-pulse" style="animation-delay: 800ms" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="catalog-star-drift absolute left-[36%] top-8 h-1.5 w-1.5 text-white/60" style="animation-delay: 2.7s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute left-[45%] bottom-6 h-1 w-1 text-brandLime/70 motion-safe:animate-pulse" style="animation-delay: 1.8s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="catalog-star-drift absolute right-[36%] bottom-8 h-1.5 w-1.5 text-brandLime/70" style="animation-delay: 3.2s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[20%] top-12 h-2 w-2 text-white/60 motion-safe:animate-pulse" style="animation-delay: 2s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="catalog-star-drift absolute right-[7%] top-1/3 h-2 w-2 text-white/70" style="animation-delay: 2s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
            <svg class="absolute right-[45%] top-8 h-1 w-1 text-white/50 motion-safe:animate-pulse" style="animation-delay: 1.3s" viewBox="0 0 24 24" fill="currentColor">
                <path d="m12 0 2.4 8.4L22 12l-7.6 3.6L12 24l-2.4-8.4L2 12l7.6-3.6z"/>
            </svg>
        </div>
    </section>
    <section class="w-full px-3 py-12 sm:px-4">
        <div class="flex flex-wrap gap-2 mb-8"><a href="{{ route('customer.catalog') }}" wire:navigate class="px-4 py-2 rounded-full bg-white border text-sm font-semibold">All</a>@foreach ($categories as $item)<a href="{{ route('customer.categories.show', $item->id) }}" wire:navigate class="px-4 py-2 rounded-full border text-sm font-semibold {{ $category?->id === $item->id ? 'bg-brandGreen text-white' : 'bg-white' }}">{{ $item->name }}</a>@endforeach</div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6">@forelse ($products as $product) @include('livewire.customer.partials.product-card', ['featured' => true]) @empty<p class="col-span-full text-gray-500">{{ $search !== '' ? 'No products match your search.' : 'No products available in this category yet.' }}</p>@endforelse</div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>
</div>
