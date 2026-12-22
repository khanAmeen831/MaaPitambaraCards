<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>Why choose us</h1>
            <p class="muted">Manage the headings and cards on your homepage.</p>
        </div>
        <div class="page-heading-note">{{ $cards->total() }} cards</div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <section class="card">
        <h2>Section headings</h2>
        <form class="slider-fields" wire:submit="saveSection">
            <div class="field">
                <label for="section-label">Top label</label>
                <input id="section-label" type="text" wire:model="sectionLabel" maxlength="100" required>
                @error('sectionLabel') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="section-heading">Main heading</label>
                <input id="section-heading" type="text" wire:model="sectionHeading" maxlength="255" required>
                @error('sectionHeading') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="saveSection">Save headings</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>{{ $editingId === null ? 'Add card' : 'Edit card' }}</h2>
        <form class="slider-fields" wire:submit="saveCard">
            <div class="field">
                <label for="card-emoji">Emoji</label>
                <input id="card-emoji" type="text" wire:model="emoji" maxlength="32" placeholder="Paste an emoji" required>
                @error('emoji') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="card-heading">Heading</label>
                <input id="card-heading" type="text" wire:model="heading" maxlength="255" required>
                @error('heading') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field slider-wide">
                <label for="card-description">Description</label>
                <textarea id="card-description" wire:model="description" rows="3" maxlength="1000" required></textarea>
                @error('description') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="actions form-actions slider-wide">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="saveCard">{{ $editingId === null ? 'Add card' : 'Save changes' }}</button>
                @if ($editingId !== null)
                    <button class="text-button" type="button" wire:click="resetForm" wire:loading.attr="disabled">Cancel</button>
                @endif
            </div>
        </form>
    </section>

    <section class="card category-list">
        <div class="list-heading"><div><h2>All cards</h2><p class="muted">Cards appear on the homepage in the order shown.</p></div></div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Emoji</th><th scope="col">Heading</th><th scope="col">Description</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    @forelse ($cards as $card)
                        <tr wire:key="card-{{ $card->id }}">
                            <td>{{ $card->emoji }}</td>
                            <td class="category-name">{{ $card->heading }}</td>
                            <td>{{ $card->description }}</td>
                            <td><div class="table-actions">
                                <button class="text-button" type="button" wire:click="editCard({{ $card->id }})" wire:loading.attr="disabled" aria-label="Edit {{ $card->heading }}">Edit</button>
                                <button class="text-button danger" type="button" wire:click="deleteCard({{ $card->id }})" wire:confirm="Delete this card?" wire:loading.attr="disabled" aria-label="Delete {{ $card->heading }}">Delete</button>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="empty-row" colspan="4">No cards yet. Add one above to get started.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($cards->total() > 0)
            <div class="pagination" aria-label="Card pagination">
                <span>Showing {{ $cards->firstItem() ?? 0 }}&ndash;{{ $cards->lastItem() ?? 0 }} of {{ $cards->total() }}</span>
                @if ($cards->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($cards->onFirstPage())>Previous</button>
                        <span>Page {{ $cards->currentPage() }} of {{ $cards->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $cards->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
