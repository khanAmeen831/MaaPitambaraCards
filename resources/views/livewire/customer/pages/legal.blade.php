<div>
    @php($pageHeading = match ($page) {
        'terms' => 'Terms & Conditions',
        'privacy' => 'Privacy Policy',
        'refund' => 'Refund & Cancellation Policy',
        default => 'Shipping / Delivery Policy',
    })
    <section class="bg-brandDark text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">{{ $pageHeading }}</h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
        <article class="rounded-3xl bg-white border border-gray-200 shadow-sm p-6 sm:p-8 text-gray-600 leading-relaxed break-words">
            @if (filled($legalContent))
                {!! $legalContent !!}
            @else
                <p>{{ $pageHeading }} content has not been added yet.</p>
            @endif
        </article>
    </section>
</div>
