<div>
    <div class="eyebrow">Your website / Product management</div>
    <h1>{{ $product->name }}</h1>
    <p class="muted">
        {{ $product->category->name }}@if ($product->category->trashed()) (deleted) @elseif (! $product->category->is_active) (inactive) @endif
        / {{ $product->subcategory->name }}@if ($product->subcategory->trashed()) (deleted) @elseif (! $product->subcategory->is_active) (inactive) @endif
        &middot; SKU: {{ $product->sku }}
    </p>
    <div class="quick-links"><a class="quick-link" href="{{ route('admin.products') }}" wire:navigate>&larr; Back to products</a></div>
    <section class="card">
        <div class="product-detail-layout">
            <div class="product-gallery">
                @foreach ($product->images as $image)
                    <a href="{{ asset('storage/'.$image->path) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('storage/'.$image->path) }}" alt="Image of {{ $product->name }}"></a>
                @endforeach
            </div>
            <div>
                <p class="product-description">{{ $product->description }}</p>
                <div class="product-specifications">
                    @foreach ($product->specifications as $specification)
                        <div><span class="field-label">{{ $specification['label'] }}</span><strong>{{ $specification['value'] }}</strong></div>
                    @endforeach
                </div>
                @if (! empty($product->variants))
                    <div class="product-section">
                        <h3>Variants</h3>
                        <div class="product-specifications">
                            @foreach ($product->variants as $variant)
                                <div><span class="field-label">{{ $variant['label'] }}</span><strong>{{ $variant['value'] }}</strong></div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="product-section">
                    <h3>Available options / sizes</h3>
                    <div class="product-options">
                        @foreach ($product->options as $option) <span>{{ $option }}</span> @endforeach
                    </div>
                </div>
                <div class="product-section">
                    <h3>Bulk quantity pricing tiers</h3>
                    <div class="table-wrap">
                        <table class="product-pricing">
                            <thead><tr><th>Quantity slab</th><th>Est. unit price</th><th>Savings</th></tr></thead>
                            <tbody>
                                @foreach ($product->pricing_tiers as $tier)
                                    <tr><td>{{ $tier['slab'] }}</td><td>{{ $tier['price'] }}</td><td>{{ $tier['savings'] }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
