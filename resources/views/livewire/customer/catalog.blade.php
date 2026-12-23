<div>
    <section class="bg-brandDark text-white py-14"><div class="max-w-7xl mx-auto px-4 sm:px-6"><span class="text-brandLime text-xs font-bold uppercase tracking-widest">Our products @if ($subcategory) / {{ $category->name }} @endif</span><h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">{{ $subcategory?->name ?? $category?->name ?? 'Browse the catalog' }}</h1><p class="text-white/75 mt-3">Explore our products and request a tailored quote.</p></div></section>
    <section class="w-full px-3 py-12 sm:px-4">
        <div class="flex flex-wrap gap-2 mb-8"><a href="{{ route('customer.catalog') }}" wire:navigate class="px-4 py-2 rounded-full bg-white border text-sm font-semibold">All</a>@foreach ($categories as $item)<a href="{{ route('customer.categories.show', $item->id) }}" wire:navigate class="px-4 py-2 rounded-full border text-sm font-semibold {{ $category?->id === $item->id ? 'bg-brandGreen text-white' : 'bg-white' }}">{{ $item->name }}</a>@endforeach</div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6">@forelse ($products as $product) @include('livewire.customer.partials.product-card', ['featured' => true]) @empty<p class="col-span-full text-gray-500">No products available in this category yet.</p>@endforelse</div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>
</div>
