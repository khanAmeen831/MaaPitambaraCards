<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>Slider management</h1>
            <p class="muted">Create and manage the slides for your website.</p>
        </div>
        <div class="page-heading-note">{{ $sliders->total() }} records</div>
    </div>

    @if ($message) <div class="success {{ $warning ? 'warning' : '' }}" role="{{ $warning ? 'alert' : 'status' }}">{{ $message }}</div> @endif

    <section class="card">
        <div class="section-heading">
            <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/><circle cx="12" cy="12" r="9"/></svg></span>
            <div>
                <h2>{{ $editingId === null ? 'Add slider' : 'Edit slider' }}</h2>
                <p class="muted">Add the text and image for a slide.</p>
            </div>
        </div>
        <form class="slider-fields" wire:submit="save">
            <div class="field">
                <label for="slider-category">Category</label>
                <select id="slider-category" wire:model="category_id" required>
                    <option value="">Select an active category</option>
                    @if ($editingId !== null && $category_id !== '' && ! $categories->contains('id', (int) $category_id))
                        <option value="{{ $category_id }}" disabled>{{ $currentCategoryName }} (unavailable; select another)</option>
                    @endif
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="slider-label">Label</label>
                <input id="slider-label" type="text" wire:model="label" maxlength="100" placeholder="e.g. Corporate identity" required>
                @error('label') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="slider-heading">Heading</label>
                <input id="slider-heading" type="text" wire:model="heading" maxlength="255" placeholder="e.g. Precision ID Cards" required>
                @error('heading') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="slider-sub-heading">Sub heading</label>
                <textarea id="slider-sub-heading" wire:model="sub_heading" rows="3" maxlength="1000" placeholder="Describe this slide" required></textarea>
                @error('sub_heading') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="slider-button-text">Button text</label>
                <input id="slider-button-text" type="text" wire:model="button_text" maxlength="100" placeholder="e.g. Explore ID Cards" required>
                @error('button_text') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="slider-image">Slider image{{ $editingId !== null ? ' (optional replacement)' : '' }}</label>
                <input id="slider-image" type="file" wire:model="image" wire:key="slider-image-{{ $imageInputKey }}" accept="image/*" @required($editingId === null)>
                <p class="muted slider-help">Image up to 5 MB. SVG files are not supported.</p>
                <p class="muted slider-help" wire:loading wire:target="image">Uploading image...</p>
                @error('image') <p class="error" role="alert">{{ $message }}</p> @enderror
                @if ($currentImage !== '')
                    <div class="current-image"><p class="muted slider-help">Current image</p><img src="{{ asset('storage/'.$currentImage) }}" alt="Current slider image"></div>
                @endif
            </div>
            <div class="actions form-actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="image,save">@if ($editingId === null) <span class="button-icon" aria-hidden="true">+</span> @endif{{ $editingId === null ? 'Add slider' : 'Save changes' }}</button>
                @if ($editingId !== null)
                    <button class="text-button" type="button" wire:click="resetForm" wire:loading.attr="disabled">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card category-list">
        <div class="list-heading">
            <div class="section-heading">
                <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8" cy="9" r="1.5"/><path d="m4 17 5-5 4 4 3-3 4 4"/></svg></span>
                <div>
                    <h2>All sliders</h2>
                    <p class="muted">View, edit or remove your slides.</p>
                </div>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Image</th><th scope="col">Category</th><th scope="col">Label</th><th scope="col">Heading</th><th scope="col">Button</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($sliders as $slider)
                        <tr wire:key="slider-{{ $slider->id }}">
                            <td><img class="slider-thumbnail" src="{{ asset('storage/'.$slider->image_path) }}" alt="" loading="lazy"></td>
                            <td>{{ $slider->category->name }}@if ($slider->category->trashed()) (deleted) @elseif (! $slider->category->is_active) (inactive) @endif</td>
                            <td>{{ $slider->label }}</td>
                            <td class="category-name">{{ $slider->heading }}</td>
                            <td>{{ $slider->button_text }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="text-button" href="{{ route('admin.sliders.show', $slider->id) }}" wire:navigate aria-label="View {{ $slider->heading }}">View</a>
                                    <button class="text-button" type="button" wire:click="editSlider({{ $slider->id }})" wire:loading.attr="disabled" aria-label="Edit {{ $slider->heading }}">Edit</button>
                                    <button class="text-button danger" type="button" wire:click="deleteSlider({{ $slider->id }})" wire:confirm="Delete this slider?" wire:loading.attr="disabled" aria-label="Delete {{ $slider->heading }}">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="6">
                                @if ($sliders->total() > 0)
                                    No sliders on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @else
                                    No sliders yet. Add one above to get started.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($sliders->total() > 0)
            <div class="pagination" aria-label="Slider pagination">
                <span>Showing {{ $sliders->firstItem() ?? 0 }}&ndash;{{ $sliders->lastItem() ?? 0 }} of {{ $sliders->total() }}</span>
                @if ($sliders->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($sliders->onFirstPage())>Previous</button>
                        <span>Page {{ $sliders->currentPage() }} of {{ $sliders->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $sliders->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
