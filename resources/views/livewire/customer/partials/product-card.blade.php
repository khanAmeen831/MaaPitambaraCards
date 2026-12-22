@php($isFeatured = $featured ?? false)
<a href="{{ route('customer.products.show', $product->id) }}" wire:navigate class="group bg-white rounded-2xl border border-gray-300 shadow-sm hover:shadow-xl transition overflow-hidden flex flex-col {{ $isFeatured ? 'product-card-lift duration-300' : '' }}">
    @if ($product->images->isNotEmpty())
        <div class="relative h-52 overflow-hidden">
            <img src="{{ '/storage/'.$product->images->first()->path }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover {{ $isFeatured ? 'motion-safe:group-hover:scale-105 transition-transform duration-300' : '' }}">
            @if ($isFeatured)
                <span class="absolute top-3 left-3 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-brandDark shadow-sm">{{ $product->subcategory->name }}</span>
                <span class="absolute top-3 right-3 rounded-md bg-black/70 px-2 py-1 text-[10px] font-semibold text-white">SKU: {{ $product->sku }}</span>
            @endif
        </div>
    @else
        <div class="h-52 bg-brandSurface flex items-center justify-center text-gray-500">Image unavailable</div>
    @endif
    <div class="p-5 flex-1">
        @unless ($isFeatured)
            <p class="text-xs font-semibold uppercase text-brandGreen">{{ $product->subcategory->name }}</p>
        @endunless
        <h3 class="font-display font-bold text-lg text-brandDark group-hover:text-brandOrange mt-2">{{ $product->name }}</h3>
        <p class="text-sm text-gray-600 mt-2">{{ \Illuminate\Support\Str::limit($product->description, 110) }}</p>
        <span class="inline-block text-sm font-bold text-brandGreen mt-4">View details →</span>
    </div>
</a>
