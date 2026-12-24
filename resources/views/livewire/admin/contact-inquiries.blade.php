<div>
    <div class="page-heading count-heading">
        <div>
            <div class="eyebrow">Messages / Your website</div>
            <h1>Contact inquiries</h1>
            <p class="muted">Messages submitted through the public contact form.</p>
        </div>
        <button class="page-heading-note count-filter" type="button" wire:click="toggleUnreadOnly" aria-pressed="{{ $showUnreadOnly ? 'true' : 'false' }}" aria-label="{{ $showUnreadOnly ? 'Show all contact inquiries' : 'Show unread contact inquiries' }}" @disabled($unreadCount === 0 && ! $showUnreadOnly)>
            {{ $unreadCount }} unread {{ $unreadCount === 1 ? 'contact inquiry' : 'contact inquiries' }}
        </button>
    </div>

    <section class="card category-list">
        <div class="list-heading">
            <div class="section-heading">
                <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/></svg></span>
                <div>
                    <h2>Recent messages</h2>
                    <p class="muted">{{ $showUnreadOnly ? 'Showing unread contact inquiries only. Click the count above to show all.' : 'Newest contact form submissions appear first.' }}</p>
                </div>
            </div>
            <div class="category-search">
                <label for="contact-inquiry-search">Search inquiries</label>
                <div class="search-input">
                    <span class="search-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg></span>
                    <input id="contact-inquiry-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search inquiries" aria-describedby="contact-inquiry-search-help">
                </div>
                <p id="contact-inquiry-search-help" class="muted search-help">Search by name, phone, email or message.</p>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Received</th>
                        <th scope="col">Name</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Email</th>
                        <th scope="col">Message</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inquiries as $inquiry)
                        <tr wire:key="contact-inquiry-{{ $inquiry->id }}">
                            <td>{{ \Illuminate\Support\Carbon::parse($inquiry->created_at)->format('M j, Y g:i A') }}</td>
                            <td class="category-name">{{ $inquiry->name }}</td>
                            <td><a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></td>
                            <td><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td>
                            <td>{{ $inquiry->message }}</td>
                            <td><span class="badge {{ $inquiry->is_read ? 'inactive' : '' }}">{{ $inquiry->is_read ? 'Read' : 'Unread' }}</span></td>
                            <td>
                                @if (! $inquiry->is_read)
                                    <div class="table-actions">
                                        <button class="text-button" type="button" wire:click="markAsRead({{ $inquiry->id }})" wire:confirm="Mark this inquiry as read?" wire:loading.attr="disabled" aria-label="Mark {{ $inquiry->name }} inquiry as read">Mark as read</button>
                                    </div>
                                @else
                                    <span class="muted">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="7">
                                @if ($inquiries->total() > 0)
                                    No inquiries on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @elseif (trim($search) !== '')
                                    No contact inquiries match your search.
                                @elseif ($showUnreadOnly)
                                    No unread contact inquiries.
                                @else
                                    No contact inquiries yet. New messages will appear here.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($inquiries->total() > 0)
            <div class="pagination" aria-label="Contact inquiry pagination">
                <span>Showing {{ $inquiries->firstItem() ?? 0 }}&ndash;{{ $inquiries->lastItem() ?? 0 }} of {{ $inquiries->total() }}</span>
                @if ($inquiries->hasPages())
                    <div class="pagination-controls">
                        <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($inquiries->onFirstPage())>Previous</button>
                        <span>Page {{ $inquiries->currentPage() }} of {{ $inquiries->lastPage() }}</span>
                        <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $inquiries->hasMorePages())>Next</button>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
