<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>Career openings</h1>
            <p class="muted">Manage the roles displayed on the careers page.</p>
        </div>
        <div class="page-heading-note">{{ $openings->total() }} records</div>
    </div>

    @if ($message)
        <div class="success" role="status">{{ $message }}</div>
    @endif

    <section class="card">
        <div class="section-heading">
            <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/></svg></span>
            <div>
                <h2>{{ $editingId === null ? 'Add career opening' : 'Edit career opening' }}</h2>
                <p class="muted">Only active roles are available to applicants on the public careers page.</p>
            </div>
        </div>

        <form class="slider-fields" wire:submit="save">
            <div class="field slider-wide">
                <label for="career-label">Role label</label>
                <input id="career-label" type="text" wire:model="label" maxlength="100" placeholder="e.g. Example role" required>
                @error('label') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="career-title">Job title</label>
                <input id="career-title" type="text" wire:model="title" maxlength="255" placeholder="e.g. Senior Graphic Designer" required>
                @error('title') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="career-description">Job description</label>
                <textarea id="career-description" wire:model="description" rows="4" maxlength="10000" placeholder="Describe the role and its responsibilities" required></textarea>
                @error('description') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <span class="field-label">Status</span>
                <div class="status-field">
                    <label class="checkbox-label" for="career-active">
                        <input id="career-active" type="checkbox" wire:model="is_active">
                        Active on careers page
                    </label>
                </div>
                @error('is_active') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="actions form-actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled">@if ($editingId === null) <span class="button-icon" aria-hidden="true">+</span> @endif{{ $editingId === null ? 'Add opening' : 'Save changes' }}</button>
                @if ($editingId !== null)
                    <button class="text-button" type="button" wire:click="resetForm" wire:loading.attr="disabled">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card category-list">
        <div class="list-heading">
            <div class="section-heading">
                <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"/></svg></span>
                <div>
                    <h2>All career openings</h2>
                    <p class="muted">Inactive roles are hidden from applicants.</p>
                </div>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Role label</th><th scope="col">Job title</th><th scope="col">Description</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($openings as $opening)
                        <tr wire:key="career-opening-{{ $opening->id }}">
                            <td>{{ $opening->label }}</td>
                            <td class="category-name">{{ $opening->title }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($opening->description, 160) }}</td>
                            <td><span class="badge {{ $opening->is_active ? '' : 'inactive' }}">{{ $opening->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="text-button" type="button" wire:click="editOpening({{ $opening->id }})" wire:loading.attr="disabled" aria-label="Edit {{ $opening->title }}">Edit</button>
                                    <button class="text-button danger" type="button" wire:click="deleteOpening({{ $opening->id }})" wire:confirm="Delete this career opening? Applicants will no longer be able to apply for it." wire:loading.attr="disabled" aria-label="Delete {{ $opening->title }}">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="5">
                                @if ($openings->total() > 0)
                                    No openings on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @else
                                    No career openings yet. Add one above to publish it.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($openings->total() > 0)
            <div class="pagination" aria-label="Career opening pagination">
                <span>Showing {{ $openings->firstItem() ?? 0 }}&ndash;{{ $openings->lastItem() ?? 0 }} of {{ $openings->total() }}</span>
                @if ($openings->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($openings->onFirstPage())>Previous</button>
                        <span>Page {{ $openings->currentPage() }} of {{ $openings->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $openings->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
