<div>
    {{-- @if (str_starts_with($page, 'services-'))
        <div class="bg-amber-50 text-amber-900 text-center text-sm p-3">Service examples, prices and quantities are illustrative. Browse the <a href="{{ route('customer.catalog') }}" wire:navigate class="underline font-bold">current product catalog</a> for actual products.</div>
    @elseif ($page === 'about')
        <div class="bg-amber-50 text-amber-900 text-center text-sm p-3">Business information and figures on this page are from the supplied prototype and have not been verified.</div>
    @endif --}}
    @include(in_array($page, ['terms', 'privacy', 'refund', 'shipping'], true) ? 'livewire.customer.pages.legal' : 'livewire.customer.pages.'.$page)
</div>
