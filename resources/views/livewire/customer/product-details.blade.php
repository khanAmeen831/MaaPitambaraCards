<div class="w-full px-4 py-8 sm:px-6 sm:py-12">
    <a href="{{ route('customer.categories.show', $product->category_id) }}" wire:navigate class="text-sm font-bold text-brandGreen">← {{ $product->category->name }}</a>

    <div class="mt-6 rounded-3xl bg-white p-5 sm:p-8">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)] lg:gap-12">
            <div class="min-w-0" x-data="{ image: 0, fallbackVariantImage: @js($product->images->isEmpty() && $variantImages->isNotEmpty() ? '/storage/'.$variantImages->first() : null), variantImage: null }" x-init="variantImage = fallbackVariantImage" @variant-image-selected.window="variantImage = $event.detail.image || fallbackVariantImage">
                @if ($product->images->isNotEmpty() || $variantImages->isNotEmpty())
                    <button type="button" @click="$refs.imageDialog.showModal()" aria-label="View full image of {{ $product->name }}" class="group relative block aspect-square w-full overflow-hidden rounded-3xl bg-brandSurface shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                        @foreach ($product->images as $image)
                            <img wire:key="product-image-{{ $image->id }}" x-show="variantImage === null && image === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif src="{{ '/storage/'.$image->path }}" alt="{{ $product->name }}" class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
                        @endforeach
                        @foreach ($variantImages as $variantImage)
                            <img wire:key="product-variant-image-{{ $loop->index }}" data-variant-image="{{ '/storage/'.$variantImage }}" x-show="variantImage === $el.dataset.variantImage" x-cloak src="{{ '/storage/'.$variantImage }}" alt="{{ $product->name }} variant" class="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
                        @endforeach
                        <span class="absolute bottom-4 right-4 rounded-full bg-brandDark px-4 py-2 text-xs font-bold text-white">View full image</span>
                    </button>

                    <div class="mt-4 flex gap-3 overflow-x-auto p-0.5">
                        @foreach ($product->images as $image)
                            <button wire:key="product-thumbnail-{{ $image->id }}" type="button" @click="variantImage = null; image = {{ $loop->index }}" :aria-pressed="variantImage === null && image === {{ $loop->index }}" aria-label="Show image {{ $loop->iteration }}" :class="variantImage === null && image === {{ $loop->index }} ? 'border-brandGreen ring-2 ring-brandGreen/30' : 'border-gray-200'" class="h-[74px] w-[74px] shrink-0 overflow-hidden rounded-xl border-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                                <img src="{{ '/storage/'.$image->path }}" alt="" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                        @foreach ($variantImages as $variantImage)
                            <button wire:key="product-variant-thumbnail-{{ $loop->index }}" type="button" data-variant-image="{{ '/storage/'.$variantImage }}" @click="variantImage = $el.dataset.variantImage" :aria-pressed="variantImage === $el.dataset.variantImage" aria-label="Show variant image {{ $loop->iteration }}" :class="variantImage === $el.dataset.variantImage ? 'border-brandGreen ring-2 ring-brandGreen/30' : 'border-gray-200'" class="h-[74px] w-[74px] shrink-0 overflow-hidden rounded-xl border-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen">
                                <img src="{{ '/storage/'.$variantImage }}" alt="" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs leading-relaxed text-gray-500">Reference images are illustrative. Select a thumbnail, then click or tap the image to view it in full.</p>

                    <dialog x-ref="imageDialog" @click.self="$el.close()" @keydown.escape.stop="$el.close()" aria-label="Full image of {{ $product->name }}" class="m-auto max-h-[90vh] max-w-[90vw] overflow-visible bg-transparent p-0 backdrop:bg-black/80">
                        <div class="relative">
                            <button type="button" @click="$refs.imageDialog.close()" aria-label="Close image" class="absolute right-2 top-2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-brandDark text-2xl text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">&times;</button>
                            @foreach ($product->images as $image)
                                <img wire:key="product-full-image-{{ $image->id }}" x-show="variantImage === null && image === {{ $loop->index }}" @if (! $loop->first) x-cloak @endif src="{{ '/storage/'.$image->path }}" alt="{{ $product->name }}" class="max-h-[90vh] max-w-[90vw] object-contain">
                            @endforeach
                            @foreach ($variantImages as $variantImage)
                                <img wire:key="product-full-variant-image-{{ $loop->index }}" data-variant-image="{{ '/storage/'.$variantImage }}" x-show="variantImage === $el.dataset.variantImage" x-cloak src="{{ '/storage/'.$variantImage }}" alt="{{ $product->name }} variant" class="max-h-[90vh] max-w-[90vw] object-contain">
                            @endforeach
                        </div>
                    </dialog>
                @else
                    <div class="flex aspect-square items-center justify-center rounded-3xl bg-brandSurface text-gray-500">Image unavailable</div>
                @endif
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    <span class="rounded-full bg-green-50 px-3 py-1 text-brandGreen">{{ $product->subcategory->name }}</span>
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-gray-500">SKU: {{ $product->sku }}</span>
                </div>
                <h1 class="mt-4 break-words font-display text-3xl font-extrabold tracking-tight text-brandDark sm:text-4xl lg:text-5xl">{{ $product->name }}</h1>
                <p class="mt-3 whitespace-pre-line break-words leading-relaxed text-gray-600 text-justify">{{ $product->description }}</p>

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
                    @if (! empty($product->variants))
                        <section class="mb-6" aria-labelledby="product-variants-heading">
                            <h2 id="product-variants-heading" class="text-xs font-bold uppercase tracking-wide text-gray-500">Variants</h2>
                            @foreach (collect($product->variants)->groupBy('label') as $label => $variants)
                                <fieldset wire:key="product-variant-group-{{ bin2hex((string) $label) }}" class="mt-4">
                                    <legend class="sr-only">{{ $label }}</legend>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span aria-hidden="true" class="max-w-full break-words text-xs font-bold text-gray-500">{{ $label }}:</span>
                                        @foreach ($variants as $variant)
                                            <label wire:key="product-variant-{{ bin2hex((string) $label) }}-{{ $loop->index }}" class="max-w-full cursor-pointer">
                                                <input type="radio" name="variant-{{ bin2hex((string) $label) }}" value="{{ $variant['value'] }}" wire:model="selectedVariants.{{ bin2hex((string) $label) }}" data-variant-image="{{ ! empty($variant['image'] ?? null) ? '/storage/'.$variant['image'] : '' }}" @change="$dispatch('variant-image-selected', { image: $el.dataset.variantImage })" class="peer sr-only">
                                                @if (strtolower(trim((string) $label)) === 'color')
                                                    <span style="background-color: {{ $variant['value'] }}" class="block h-7 w-7 rounded-full border border-gray-300 peer-checked:ring-2 peer-checked:ring-brandGreen peer-checked:ring-offset-2 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brandGreen"></span>
                                                    <span class="sr-only">{{ $variant['value'] }}</span>
                                                @else
                                                    <span class="block break-words rounded-full border border-gray-200 px-3 py-1.5 text-xs font-semibold text-brandDark peer-checked:border-brandGreen peer-checked:bg-green-50 peer-checked:text-brandGreen peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brandGreen">{{ $variant['value'] }}</span>
                                                @endif
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endforeach
                            @error('selectedVariants') <p role="alert" class="mt-1 w-fit rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</p> @enderror
                            @foreach ($errors->get('selectedVariants.*') as $variantErrors)
                                @foreach ($variantErrors as $variantError) <p role="alert" class="mt-1 w-fit rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $variantError }}</p> @endforeach
                            @endforeach
                        </section>
                    @endif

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
                    @error('option') <p role="alert" class="mt-1 w-fit rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</p> @enderror

                    <section class="mt-6 hidden overflow-hidden rounded-2xl border border-[#e7ebe5]">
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

    @if ($subcategoryRelatedProducts->isNotEmpty())
        <section class="mt-12 rounded-3xl bg-white px-3 py-5 sm:px-4 sm:py-8" aria-labelledby="subcategory-related-products-heading">
            <h2 id="subcategory-related-products-heading" class="font-display text-2xl font-bold text-brandDark">Related Products</h2>
            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6">
                @foreach ($subcategoryRelatedProducts as $relatedProduct)
                    @include('livewire.customer.partials.product-card', ['product' => $relatedProduct, 'featured' => true])
                @endforeach
            </div>
        </section>
    @endif

    @if ($relatedProducts->isNotEmpty())
        <section class="mt-12 rounded-3xl bg-white px-3 py-5 sm:px-4 sm:py-8" aria-labelledby="explore-other-products-heading">
            <h2 id="explore-other-products-heading" class="font-display text-2xl font-bold text-brandDark">Explore Other Products</h2>
            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6">
                @foreach ($relatedProducts as $relatedProduct)
                    @include('livewire.customer.partials.product-card', ['product' => $relatedProduct, 'featured' => true])
                @endforeach
            </div>
        </section>
    @endif
</div>
