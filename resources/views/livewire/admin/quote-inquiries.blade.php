<div>
    <div class="page-heading count-heading">
        <div>
            <div class="eyebrow">Messages / Your website</div>
            <h1>Quote inquiries</h1>
            <p class="muted">Quote requests submitted through the public website.</p>
        </div>
        <button class="page-heading-note count-filter" type="button" wire:click="toggleUnreadOnly" aria-pressed="{{ $showUnreadOnly ? 'true' : 'false' }}" aria-label="{{ $showUnreadOnly ? 'Show all quote inquiries' : 'Show unread quote inquiries' }}" @disabled($unreadCount === 0 && ! $showUnreadOnly)>
            {{ $unreadCount }} unread quote {{ $unreadCount === 1 ? 'inquiry' : 'inquiries' }}
        </button>
    </div>

    <section class="card category-list">
        <div class="list-heading">
            <div class="section-heading">
                <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/><path d="M8 16h8"/></svg></span>
                <div>
                    <h2>Recent quote requests</h2>
                    <p class="muted">{{ $showUnreadOnly ? 'Showing unread quote inquiries only. Click the count above to show all.' : 'Newest quote requests appear first.' }}</p>
                </div>
            </div>
            <div class="category-search">
                <label for="quote-inquiry-search">Search inquiries</label>
                <div class="search-input">
                    <span class="search-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg></span>
                    <input id="quote-inquiry-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Search inquiries" aria-describedby="quote-inquiry-search-help">
                </div>
                <p id="quote-inquiry-search-help" class="muted search-help">Search by name, contact details, company or request details.</p>
            </div>
        </div>
        <p class="table-scroll-hint">Scroll sideways to see all columns.</p>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Received</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inquiries as $inquiry)
                        <tr wire:key="quote-inquiry-{{ $inquiry->id }}">
                            <td>{{ \Illuminate\Support\Carbon::parse($inquiry->created_at)->format('M j, Y g:i A') }}</td>
                            <td>
                                <div class="category-name">{{ $inquiry->name }}</div>
                                <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>
                            </td>
                            <td><a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></td>
                            <td><span class="badge {{ $inquiry->is_read ? 'inactive' : '' }}">{{ $inquiry->is_read ? 'Read' : 'Unread' }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="text-button" type="button" wire:click="viewInquiry({{ $inquiry->id }})" wire:loading.attr="disabled" aria-label="View quote inquiry from {{ $inquiry->name }}">View</button>
                                    @if (! $inquiry->is_read)
                                        <button class="text-button" type="button" wire:click="markAsRead({{ $inquiry->id }})" wire:confirm="Mark this quote inquiry as read?" wire:loading.attr="disabled" aria-label="Mark {{ $inquiry->name }} quote inquiry as read">Mark as read</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-row" colspan="5">
                                @if ($inquiries->total() > 0)
                                    No inquiries on this page.
                                    <button class="text-button" type="button" wire:click="setPage(1)">Go to first page</button>
                                @elseif (trim($search) !== '')
                                    No quote inquiries match your search.
                                @elseif ($showUnreadOnly)
                                    No unread quote inquiries.
                                @else
                                    No quote inquiries yet. New quote requests will appear here.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($inquiries->total() > 0)
            <div class="pagination" aria-label="Quote inquiry pagination">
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

    @if ($selectedInquiry !== null)
        <div class="quote-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="quote-inquiry-dialog-title" tabindex="-1" wire:click.self="closeInquiry" wire:keydown.escape.window="closeInquiry">
            <section class="quote-modal-panel">
                <header class="quote-modal-header">
                    <div>
                        <div class="eyebrow">Quote inquiry</div>
                        <h2 id="quote-inquiry-dialog-title">Request details</h2>
                        <p class="muted">Received {{ \Illuminate\Support\Carbon::parse($selectedInquiry['created_at'])->format('M j, Y g:i A') }}</p>
                    </div>
                    <button class="quote-modal-close" type="button" wire:click="closeInquiry" aria-label="Close quote inquiry details" autofocus>&times;</button>
                </header>
                <dl class="quote-modal-grid">
                    <div class="quote-modal-field">
                        <dt>Customer</dt>
                        <dd>{{ $selectedInquiry['name'] }}</dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Company</dt>
                        <dd>{{ $selectedInquiry['company'] ?: 'Not provided' }}</dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Email</dt>
                        <dd><a href="mailto:{{ $selectedInquiry['email'] }}">{{ $selectedInquiry['email'] }}</a></dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Phone</dt>
                        <dd><a href="tel:{{ $selectedInquiry['phone'] }}">{{ $selectedInquiry['phone'] }}</a></dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Category</dt>
                        <dd>{{ $selectedInquiry['category_name'] }}</dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Requested quantity</dt>
                        <dd>{{ number_format($selectedInquiry['quantity']) }}</dd>
                    </div>
                    <div class="quote-modal-field quote-modal-field-wide">
                        <dt>Requested items</dt>
                        <dd>
                            <ul class="quote-modal-items">
                                @forelse ($selectedInquiry['items'] as $item)
                                    <li wire:key="quote-item-{{ $loop->index }}">
                                        <strong>{{ $item['name'] }}</strong>
                                        @if (! empty($item['sku']))
                                            <span> · SKU: {{ $item['sku'] }}</span>
                                        @endif
                                        ({{ $item['option'] }})@foreach ($item['variants'] ?? [] as $variant) · {{ $variant['label'] }}: {{ $variant['value'] }}@endforeach
                                    </li>
                                @empty
                                    <li>No quote items included.</li>
                                @endforelse
                            </ul>
                        </dd>
                    </div>
                    <div class="quote-modal-field quote-modal-field-wide">
                        <dt>Message</dt>
                        <dd class="quote-modal-message">{{ $selectedInquiry['message'] ?: 'No additional message.' }}</dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Attachment</dt>
                        <dd>
                            @if ($selectedInquiry['has_attachment'])
                                <a class="text-button" href="{{ route('admin.quote-inquiries.attachment', $selectedInquiry['id']) }}">Download attachment</a>
                            @else
                                No attachment submitted.
                            @endif
                        </dd>
                    </div>
                    <div class="quote-modal-field">
                        <dt>Status</dt>
                        <dd><span class="badge {{ $selectedInquiry['is_read'] ? 'inactive' : '' }}">{{ $selectedInquiry['is_read'] ? 'Read' : 'Unread' }}</span></dd>
                    </div>
                </dl>
                <footer class="quote-modal-footer">
                    <button class="button" type="button" wire:click="closeInquiry">Close</button>
                </footer>
            </section>
        </div>
    @endif
</div>
