<div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
    <a href="{{ route('customer.categories.show', $product->category_id) }}" wire:navigate class="text-sm font-bold text-brandGreen">← {{ $product->category->name }}</a>
    <div class="grid lg:grid-cols-2 gap-10 mt-6">
        <div x-data="{ image: 0 }">
            @foreach ($product->images as $image)
                <img x-show="image === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="{{ $product->name }}" class="w-full h-96 object-contain bg-white rounded-3xl">
            @endforeach
            <div class="flex gap-3 mt-4 overflow-x-auto">@foreach ($product->images as $image)<button type="button" @click="image = {{ $loop->index }}" aria-label="Show image {{ $loop->iteration }}" class="border rounded-xl overflow-hidden"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="" class="w-20 h-20 object-cover"></button>@endforeach</div>
        </div>
        <div>
            <p class="text-xs font-bold uppercase text-brandGreen">{{ $product->subcategory->name }} · {{ $product->sku }}</p>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-3">{{ $product->name }}</h1>
            <p class="text-gray-600 leading-relaxed mt-4 whitespace-pre-line">{{ $product->description }}</p>
            <h2 class="font-display font-bold text-xl mt-8">Specifications</h2>
            <dl class="mt-3 divide-y divide-gray-200">@foreach ($product->specifications as $spec)<div class="py-2 flex gap-4 text-sm"><dt class="font-semibold w-1/3">{{ $spec['label'] }}</dt><dd>{{ $spec['value'] }}</dd></div>@endforeach</dl>
            <form wire:submit="addToQuote" class="mt-8">
                <label for="option" class="block text-sm font-bold mb-2">Available Options / Sizes</label>
                <select id="option" wire:model="option" class="w-full rounded-xl border border-gray-300 p-3"><option value="">Select an option</option>@foreach ($product->options as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
                @error('option') <p class="text-red-700 text-sm mt-1">{{ $message }}</p> @enderror
                @if ($notice) <p role="status" class="text-brandGreen text-sm mt-3">{{ $notice }} <a href="{{ route('customer.quote') }}" wire:navigate class="underline">View quote list</a></p> @endif
                <button type="submit" class="mt-4 rounded-full bg-brandOrange px-7 py-3 text-white font-bold" wire:loading.attr="disabled">Add to quote</button>
            </form>
        </div>
    </div>
    <section class="mt-12"><h2 class="font-display font-bold text-2xl mb-4">Bulk Quantity Pricing Tiers</h2><div class="overflow-x-auto rounded-2xl bg-white border border-gray-100"><table class="w-full text-left text-sm"><thead class="bg-brandDark text-white"><tr><th class="p-4">Quantity</th><th class="p-4">Price</th><th class="p-4">Savings</th></tr></thead><tbody>@foreach ($product->pricing_tiers as $tier)<tr class="border-t border-gray-100"><td class="p-4">{{ $tier['slab'] }}</td><td class="p-4">{{ $tier['price'] }}</td><td class="p-4">{{ $tier['savings'] }}</td></tr>@endforeach</tbody></table></div></section>
</div>
