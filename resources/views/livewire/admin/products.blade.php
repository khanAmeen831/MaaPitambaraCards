<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>Product management</h1>
            <p class="muted">Create and manage your product catalogue.</p>
        </div>
        <a class="button" href="{{ route('admin.products.create') }}" wire:navigate><span class="button-icon" aria-hidden="true">+</span> Add product</a>
    </div>

    @if ($message) <div class="success {{ $warning ? 'warning' : '' }}" role="{{ $warning ? 'alert' : 'status' }}">{{ $message }}</div> @endif

    <section class="card category-list">
        <div class="list-heading">
            <div>
                <h2>All products</h2>
                <p class="muted">View, edit or remove your products. {{ $products->total() }} {{ trim($search) !== '' ? 'matching records' : 'records' }}</p>
            </div>
            <div class="category-search">
                <label for="product-search">Search products</label>
                <div class="search-input">
                    <span class="search-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg></span>
                    <input id="product-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search products" aria-describedby="product-search-help">
                </div>
                <p id="product-search-help" class="muted search-help">Search by product, SKU, category or subcategory.</p>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Image</th><th>Product</th><th>SKU</th><th>Category</th><th>Subcategory</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr wire:key="product-{{ $product->id }}">
                            @php($productImagePath = $product->images->first()?->path ?? (collect($product->variants ?? [])->first(fn ($variant) => is_array($variant) && ! empty($variant['image']))['image'] ?? null))
                            <td>
                                @if ($productImagePath)
                                    <img class="slider-thumbnail" src="{{ asset('storage/'.$productImagePath) }}" alt="" loading="lazy">
                                @else
                                    <span class="muted">Image unavailable</span>
                                @endif
                            </td>
                            <td class="category-name">{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category->name }}@if ($product->category->trashed()) (deleted) @elseif (! $product->category->is_active) (inactive) @endif</td>
                            <td>{{ $product->subcategory->name }}@if ($product->subcategory->trashed()) (deleted) @elseif (! $product->subcategory->is_active) (inactive) @endif</td>
                            <td><div class="table-actions">
                                <a class="text-button" href="{{ route('admin.products.show', $product->id) }}" wire:navigate aria-label="View {{ $product->name }}">View</a>
                                <a class="text-button" href="{{ route('admin.products.edit', $product->id) }}" wire:navigate aria-label="Edit {{ $product->name }}">Edit</a>
                                <button class="text-button danger" type="button" wire:click="deleteProduct({{ $product->id }})" wire:confirm="Delete this product?" wire:loading.attr="disabled" aria-label="Delete {{ $product->name }}">Delete</button>
                            </div></td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="6">
                                @if ($products->total() > 0)
                                    No products on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @elseif (trim($search) !== '')
                                    No products match your search.
                                @else
                                    No products yet. Add a product to get started.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->total() > 0)
            <div class="pagination" aria-label="Product pagination">
                <span>Showing {{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }} of {{ $products->total() }}</span>
                @if ($products->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($products->onFirstPage())>Previous</button>
                        <span>Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $products->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
