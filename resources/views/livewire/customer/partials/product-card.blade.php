@php($isFeatured = $featured ?? false)
@php($productImagePath = $product->images->first()?->path ?? (collect($product->variants ?? [])->first(fn ($variant) => is_array($variant) && ! empty($variant['image']))['image'] ?? null))
<a href="{{ route('customer.products.show', $product->id) }}" wire:key="product-card-{{ $product->id }}" wire:navigate class="group flex min-w-0 flex-col {{ $isFeatured ? 'product-card-lift duration-300' : 'overflow-hidden rounded-2xl border border-gray-300 bg-white shadow-sm transition hover:border-brandOrange hover:shadow-xl focus-visible:border-brandOrange' }}">
    @if ($isFeatured)
        <div class="relative aspect-square overflow-hidden rounded-2xl border border-gray-300 bg-[#f5f5f5] transition-colors group-hover:border-brandOrange group-hover:ring-2 group-hover:ring-brandOrange/40 group-focus-visible:border-brandOrange group-focus-visible:ring-2 group-focus-visible:ring-brandOrange/40">
            @if ($productImagePath)
                <img src="{{ '/storage/'.$productImagePath }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
            @else
                <div class="flex h-full items-center justify-center text-xs text-gray-500">Image unavailable</div>
            @endif
            <span class="absolute left-2 top-2 max-w-[calc(100%-1rem)] truncate rounded-md bg-black/70 px-2 py-1 text-[9px] font-semibold leading-tight text-white shadow-sm sm:text-[10px]">SKU: {{ $product->sku }}</span>
        </div>
    @else
        @if ($productImagePath)
            <div class="relative h-52 overflow-hidden">
                <img src="{{ '/storage/'.$productImagePath }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover">
            </div>
        @else
            <div class="flex h-52 items-center justify-center bg-brandSurface text-gray-500">Image unavailable</div>
        @endif
        <div class="flex-1 p-5">
            <p class="text-xs font-semibold uppercase text-brandGreen">{{ $product->subcategory->name }}</p>
            <h3 class="mt-2 font-display text-lg font-bold text-brandDark group-hover:text-brandOrange">{{ $product->name }}</h3>
            <p class="mt-2 text-sm text-gray-600 text-justify">{{ \Illuminate\Support\Str::limit($product->description, 110) }}</p>
            <span class="mt-4 inline-block text-sm font-bold text-brandGreen">View details →</span>
        </div>
    @endif
    @if ($isFeatured)
        <h3 class="mt-2 min-h-10 line-clamp-2 text-xs font-semibold leading-tight text-brandDark group-hover:text-brandOrange sm:text-sm">{{ $product->name }}</h3>
    @endif
</a>
