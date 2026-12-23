<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>Our Customers</h1>
            <p class="muted">Manage the clients displayed on your customer page.</p>
        </div>
        <div class="page-heading-note">{{ $clients->total() }} records</div>
    </div>

    @if ($message)
        <div class="success {{ $warning ? 'warning' : '' }}" role="{{ $warning ? 'alert' : 'status' }}">{{ $message }}</div>
    @endif

    <section class="card">
        <div class="section-heading">
            <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/></svg></span>
            <div>
                <h2>{{ $editingId === null ? 'Add customer' : 'Edit customer' }}</h2>
                <p class="muted">Add a client name, specification and image.</p>
            </div>
        </div>

        <form class="slider-fields" wire:submit="save">
            <div class="field">
                <label for="client-name">Client name</label>
                <input id="client-name" type="text" wire:model="name" maxlength="255" placeholder="e.g. Sample Company" required>
                @error('name') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="client-specification">Client specification</label>
                <input id="client-specification" type="text" wire:model="specification" maxlength="255" placeholder="e.g. Education" required>
                @error('specification') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="client-image">Client image{{ $editingId !== null ? ' (optional replacement)' : '' }}</label>
                <input id="client-image" type="file" wire:model="image" wire:key="client-image-{{ $imageInputKey }}" accept="image/jpeg,image/png,image/webp" @required($editingId === null)>
                <p class="muted slider-help">JPG, PNG or WebP up to 5 MB. SVG files are not supported.</p>
                <p class="muted slider-help" wire:loading wire:target="image">Uploading image...</p>
                @error('image') <p class="error" role="alert">{{ $message }}</p> @enderror
                @if ($image)
                    <div class="current-image">
                        <p class="muted slider-help">New image preview</p>
                        <img src="{{ $image->temporaryUrl() }}" alt="New client image preview">
                    </div>
                @elseif ($currentImage !== '')
                    <div class="current-image">
                        <p class="muted slider-help">Current image</p>
                        <img src="{{ asset('storage/'.$currentImage) }}" alt="Current client image">
                    </div>
                @endif
            </div>
            <div class="actions form-actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="image,save">@if ($editingId === null) <span class="button-icon" aria-hidden="true">+</span> @endif{{ $editingId === null ? 'Add customer' : 'Save changes' }}</button>
                @if ($editingId !== null)
                    <button class="text-button" type="button" wire:click="resetForm" wire:loading.attr="disabled">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card category-list">
        <div class="list-heading">
            <div class="section-heading">
                <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.5"/></svg></span>
                <div>
                    <h2>All customers</h2>
                    <p class="muted">View, edit or remove your clients.</p>
                </div>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Image</th><th scope="col">Client name</th><th scope="col">Specification</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr wire:key="client-{{ $client->id }}">
                            <td><img class="slider-thumbnail" src="{{ asset('storage/'.$client->image_path) }}" alt="" loading="lazy"></td>
                            <td class="category-name">{{ $client->name }}</td>
                            <td>{{ $client->specification }}</td>
                            <td>
                                <div class="table-actions">
                                    <button class="text-button" type="button" wire:click="editClient({{ $client->id }})" wire:loading.attr="disabled" aria-label="Edit {{ $client->name }}">Edit</button>
                                    <button class="text-button danger" type="button" wire:click="deleteClient({{ $client->id }})" wire:confirm="Delete this client?" wire:loading.attr="disabled" aria-label="Delete {{ $client->name }}">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="4">
                                @if ($clients->total() > 0)
                                    No customers on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @else
                                    No customers yet. Add one above to get started.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($clients->total() > 0)
            <div class="pagination" aria-label="Customer pagination">
                <span>Showing {{ $clients->firstItem() ?? 0 }}&ndash;{{ $clients->lastItem() ?? 0 }} of {{ $clients->total() }}</span>
                @if ($clients->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($clients->onFirstPage())>Previous</button>
                        <span>Page {{ $clients->currentPage() }} of {{ $clients->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $clients->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
