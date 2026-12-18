<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your catalog / Organize</div>
            <h1>Categories</h1>
            <p class="muted">A thoughtful home for your categories and subcategories.</p>
        </div>
        <div class="page-heading-note">{{ $categories->total() }} {{ trim($search) !== '' ? 'matching records' : 'records' }}</div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <section class="card">
        <div class="section-heading">
            <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/></svg></span>
            <div>
                <h2>{{ $editingId === null ? 'Add category' : 'Edit category' }}</h2>
                <p class="muted">Choose a parent to create a subcategory. Each status is managed independently.</p>
            </div>
        </div>
        <form class="category-form" wire:submit="save">
            <div class="category-fields">
                <div class="field">
                    <label for="category-name">Name</label>
                    <input id="category-name" type="text" wire:model="name" maxlength="255" placeholder="e.g. Wedding cards" required>
                    @error('name') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="category-parent">Parent category</label>
                    <select id="category-parent" wire:model="parent_id">
                        <option value="">None (category)</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}{{ $parent->trashed() ? ' (deleted)' : '' }}</option>
                        @endforeach
                    </select>
                    @error('parent_id') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <span class="field-label">Status</span>
                    <div class="status-field">
                        <label class="checkbox-label" for="category-active">
                            <input id="category-active" type="checkbox" wire:model="is_active">
                            Active
                        </label>
                    </div>
                    @error('is_active') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="actions form-actions">
                <button class="button" type="submit" wire:loading.attr="disabled">@if ($editingId === null) <span class="button-icon" aria-hidden="true">+</span> @endif{{ $editingId === null ? 'Add category' : 'Save changes' }}</button>
                @if ($editingId !== null)
                    <button class="text-button" type="button" wire:click="resetForm" wire:loading.attr="disabled">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card category-list">
        <div class="list-heading">
            <div class="section-heading">
                <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/><path d="M8 5v4M8 10v4M8 15v4"/></svg></span>
                <div>
                    <h2>All categories</h2>
                    <p class="muted">Deleting a category keeps its subcategories and their statuses unchanged.</p>
                </div>
            </div>
            <div class="category-search">
                <label for="category-search">Search by name</label>
                <div class="search-input">
                    <span class="search-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg></span>
                    <input id="category-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search categories" aria-describedby="category-search-help">
                </div>
                <p id="category-search-help" class="muted search-help">A matching category includes its subcategories.</p>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Name</th><th scope="col">Type</th><th scope="col">Parent</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr wire:key="category-{{ $category->id }}">
                            <td class="{{ $category->parent_id !== null ? 'subcategory-name' : 'category-name' }}">
                                @if ($category->parent_id !== null) <span class="subcategory-marker" aria-hidden="true">&#8627;</span> @endif
                                {{ $category->name }}
                            </td>
                            <td class="category-type">{{ $category->parent_id === null ? 'Category' : 'Subcategory' }}</td>
                            <td class="parent-name">@if ($category->parent) {{ $category->parent->name }}{{ $category->parent->trashed() ? ' (deleted)' : '' }} @else &mdash; @endif</td>
                            <td><span class="badge {{ $category->is_active ? '' : 'inactive' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="text-button" type="button" wire:click="editCategory({{ $category->id }})" wire:loading.attr="disabled" aria-label="Edit {{ $category->name }}">Edit</button>
                                    <button class="text-button" type="button" wire:click="toggleStatus({{ $category->id }})" wire:loading.attr="disabled" aria-label="{{ $category->is_active ? 'Deactivate' : 'Activate' }} {{ $category->name }}">{{ $category->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    <button class="text-button danger" type="button" wire:click="deleteCategory({{ $category->id }})" wire:confirm="Delete this category? Its subcategories will be kept." wire:loading.attr="disabled" aria-label="Delete {{ $category->name }}">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="5">
                                @if ($categories->total() > 0)
                                    No categories on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @elseif (trim($search) !== '')
                                    No categories match your search.
                                @else
                                    No categories yet. Add one above to get started.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->total() > 0)
            <div class="pagination" aria-label="Category pagination">
                <span>Showing {{ $categories->firstItem() ?? 0 }}&ndash;{{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }}</span>
                @if ($categories->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($categories->onFirstPage())>Previous</button>
                        <span>Page {{ $categories->currentPage() }} of {{ $categories->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $categories->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
