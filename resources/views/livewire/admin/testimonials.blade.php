<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>Testimonials</h1>
            <p class="muted">Manage the homepage testimonial section and client stories.</p>
        </div>
        <div class="page-heading-note">{{ $testimonials->total() }} testimonials</div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <section class="card">
        <h2>Section content</h2>
        <form class="slider-fields" wire:submit="saveSection">
            <div class="field">
                <label for="testimonial-section-label">Top label</label>
                <input id="testimonial-section-label" type="text" wire:model="sectionLabel" maxlength="100" required>
                @error('sectionLabel') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="testimonial-section-heading">Main heading</label>
                <input id="testimonial-section-heading" type="text" wire:model="sectionHeading" maxlength="255" required>
                @error('sectionHeading') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="testimonial-section-description">Description (optional)</label>
                <textarea id="testimonial-section-description" wire:model="sectionDescription" rows="3" maxlength="1000"></textarea>
                @error('sectionDescription') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="saveSection">Save section</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>{{ $editingId === null ? 'Add testimonial' : 'Edit testimonial' }}</h2>
        <form class="slider-fields" wire:submit="saveTestimonial">
            <div class="field slider-wide">
                <label for="testimonial-quote">Testimonial</label>
                <textarea id="testimonial-quote" wire:model="quote" rows="3" maxlength="1000" required></textarea>
                @error('quote') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="testimonial-client-name">Client name</label>
                <input id="testimonial-client-name" type="text" wire:model="client_name" maxlength="255" required>
                @error('client_name') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="testimonial-organization">Company / organization (optional)</label>
                <input id="testimonial-organization" type="text" wire:model="organization" maxlength="255">
                @error('organization') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="actions form-actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="saveTestimonial">{{ $editingId === null ? 'Add testimonial' : 'Save changes' }}</button>
                @if ($editingId !== null)
                    <button class="text-button" type="button" wire:click="resetForm" wire:loading.attr="disabled">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card category-list">
        <div class="list-heading"><div><h2>All testimonials</h2><p class="muted">Testimonials appear on the homepage in the order shown.</p></div></div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Testimonial</th><th scope="col">Client name</th><th scope="col">Company / organization</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr wire:key="testimonial-{{ $testimonial->id }}">
                            <td>{{ $testimonial->quote }}</td>
                            <td class="category-name">{{ $testimonial->client_name }}</td>
                            <td>{{ $testimonial->organization }}</td>
                            <td><div class="table-actions">
                                <button class="text-button" type="button" wire:click="editTestimonial({{ $testimonial->id }})" wire:loading.attr="disabled" aria-label="Edit testimonial by {{ $testimonial->client_name }}">Edit</button>
                                <button class="text-button danger" type="button" wire:click="deleteTestimonial({{ $testimonial->id }})" wire:confirm="Delete this testimonial?" wire:loading.attr="disabled" aria-label="Delete testimonial by {{ $testimonial->client_name }}">Delete</button>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="empty-row" colspan="4">No testimonials yet. Add one above to get started.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($testimonials->total() > 0)
            <div class="pagination" aria-label="Testimonial pagination">
                <span>Showing {{ $testimonials->firstItem() ?? 0 }}&ndash;{{ $testimonials->lastItem() ?? 0 }} of {{ $testimonials->total() }}</span>
                @if ($testimonials->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($testimonials->onFirstPage())>Previous</button>
                        <span>Page {{ $testimonials->currentPage() }} of {{ $testimonials->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $testimonials->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
