<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
    <a href="{{ route('customer.categories.show', $product->category_id) }}" wire:navigate class="text-sm font-bold text-brandGreen">← {{ $product->category->name }}</a>

    <div class="mt-6 rounded-3xl bg-white p-5 sm:p-8">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)] lg:gap-12">
            <div x-data="{ image: 0 }">
                @if ($product->images->isNotEmpty())
                    <button type="button" @click="$refs.imageDialog.showModal()" aria-label="View full image of {{ $product->name }}" class="group relative block aspect-square w-full overflow-hidden rounded-3xl bg-brandSurface shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                        @foreach ($product->images as $image)
                            <img wire:key="product-image-{{ $image->id }}" x-show="image === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif src="{{ '/storage/'.$image->path }}" alt="{{ $product->name }}" class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
                        @endforeach
                        <span class="absolute bottom-4 right-4 rounded-full bg-brandDark px-4 py-2 text-xs font-bold text-white">View full image</span>
                    </button>

                    <div class="mt-4 flex gap-3 overflow-x-auto p-0.5">
                        @foreach ($product->images as $image)
                            <button wire:key="product-thumbnail-{{ $image->id }}" type="button" @click="image = {{ $loop->index }}" :aria-pressed="image === {{ $loop->index }}" aria-label="Show image {{ $loop->iteration }}" :class="image === {{ $loop->index }} ? 'border-brandGreen ring-2 ring-brandGreen/30' : 'border-gray-200'" class="h-[74px] w-[74px] shrink-0 overflow-hidden rounded-xl border-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                                <img src="{{ '/storage/'.$image->path }}" alt="" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs leading-relaxed text-gray-500">Reference images are illustrative. Select a thumbnail, then click or tap the image to view it in full.</p>

                    <dialog x-ref="imageDialog" @click.self="$el.close()" @keydown.escape.stop="$el.close()" aria-label="Full image of {{ $product->name }}" class="m-auto max-h-[90vh] max-w-[90vw] overflow-visible bg-transparent p-0 backdrop:bg-black/80">
                        <div class="relative">
                            <button type="button" @click="$refs.imageDialog.close()" aria-label="Close image" class="absolute right-2 top-2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-brandDark text-2xl text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">&times;</button>
                            @foreach ($product->images as $image)
                                <img wire:key="product-full-image-{{ $image->id }}" x-show="image === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif src="{{ '/storage/'.$image->path }}" alt="{{ $product->name }}" class="max-h-[90vh] max-w-[90vw] object-contain">
                            @endforeach
                        </div>
                    </dialog>
                @else
                    <div class="flex aspect-square items-center justify-center rounded-3xl bg-brandSurface text-gray-500">Image unavailable</div>
                @endif
            </div>

            <div>
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    <span class="rounded-full bg-green-50 px-3 py-1 text-brandGreen">{{ $product->subcategory->name }}</span>
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-gray-500">SKU: {{ $product->sku }}</span>
                </div>
                <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-brandDark sm:text-4xl lg:text-5xl">{{ $product->name }}</h1>
                <p class="mt-3 whitespace-pre-line leading-relaxed text-gray-600">{{ $product->description }}</p>

                @if (count($product->specifications))
                    <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($product->specifications as $spec)
                            <div wire:key="product-specification-{{ $loop->index }}" class="rounded-2xl border border-[#e7ebe5] bg-[#f6f8f5] p-4">
                                <dt class="text-xs font-semibold text-gray-500">{{ $spec['label'] }}</dt>
                                <dd class="mt-2 text-sm font-bold text-brandDark">{{ $spec['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                <form wire:submit="addToQuote" class="mt-6">
                    <fieldset>
                        <legend class="text-xs font-bold uppercase tracking-wide text-gray-500">Available Options / Sizes</legend>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($product->options as $option)
                                <label wire:key="product-option-{{ $loop->index }}" class="cursor-pointer">
                                    <input type="radio" name="option" value="{{ $option }}" wire:model="option" class="peer sr-only">
                                    <span class="block rounded-full border border-gray-200 px-3 py-1.5 text-xs font-semibold text-brandDark peer-checked:border-brandGreen peer-checked:bg-green-50 peer-checked:text-brandGreen peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brandGreen">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    @error('option') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror

                    <section class="mt-6 overflow-hidden rounded-2xl border border-[#e7ebe5]">
                        <h2 class="bg-[#edf4ed] px-5 py-4 text-sm font-bold">Bulk Quantity Pricing Tiers</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-xs text-gray-500">
                                    <tr><th scope="col" class="px-5 py-3">Quantity Slab</th><th scope="col" class="px-5 py-3">Est. Unit Price</th><th scope="col" class="px-5 py-3">Savings</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($product->pricing_tiers as $tier)
                                        <tr wire:key="product-tier-{{ $loop->index }}" class="border-t border-gray-100">
                                            <td class="whitespace-nowrap px-5 py-3 font-semibold">{{ $tier['slab'] }}</td>
                                            <td class="whitespace-nowrap px-5 py-3 font-bold text-brandOrange">{{ $tier['price'] }}</td>
                                            <td class="px-5 py-3"><span class="whitespace-nowrap rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-brandGreen">{{ $tier['savings'] }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>

                    @if ($notice) <p role="status" class="mt-3 text-sm text-brandGreen">{{ $notice }} <a href="{{ route('customer.quote') }}" wire:navigate class="underline">View quote list</a></p> @endif
                    <button type="submit" class="quote-button mt-6 rounded-full bg-brandOrange px-7 py-3 font-bold text-white" wire:loading.attr="disabled">Add to quote</button>
                </form>
            </div>
        </div>

    </div>

    @if ($relatedProducts->isNotEmpty())
        <section class="mt-12 rounded-3xl bg-white p-5 sm:p-8" aria-labelledby="related-products-heading">
            <h2 id="related-products-heading" class="font-display text-2xl font-bold text-brandDark">Explore Other Products</h2>
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <div wire:key="related-product-{{ $relatedProduct->id }}" class="flex">
                        <a href="{{ route('customer.products.show', $relatedProduct->id) }}" wire:navigate class="product-card-lift group flex w-full flex-col overflow-hidden rounded-2xl border border-gray-300 bg-white shadow-sm transition duration-300 hover:shadow-xl">
                            @if ($relatedProduct->images->isNotEmpty())
                                <div class="relative h-52 overflow-hidden">
                                    <img src="{{ '/storage/'.$relatedProduct->images->first()->path }}" alt="{{ $relatedProduct->name }}" loading="lazy" class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
                                </div>
                            @else
                                <div class="flex h-52 items-center justify-center bg-brandSurface text-gray-500">Image unavailable</div>
                            @endif
                            <div class="flex flex-1 flex-col p-5">
                                <p class="text-xs font-semibold uppercase text-brandGreen">{{ $relatedProduct->subcategory->name }}</p>
                                <h3 class="mt-2 font-display text-lg font-bold text-brandDark group-hover:text-brandOrange">{{ $relatedProduct->name }}</h3>
                                <p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($relatedProduct->description, 110) }}</p>
                                <div class="mt-auto flex items-end justify-between gap-3 border-t border-gray-100 pt-4">
                                    <span class="ml-auto rounded-full bg-brandSurface px-3 py-2 text-xs font-bold text-brandDark group-hover:text-brandGreen">View details →</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
