<div>
    <section class="bg-brandDark text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Disclaimer</h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
        <div class="rounded-3xl bg-white border border-gray-200 shadow-sm p-6 sm:p-8 text-justify">
            @if (filled($disclaimer))
                <div class="text-sm sm:text-base text-gray-600 leading-relaxed whitespace-pre-wrap break-words">{!! $disclaimer !!}</div>
            @else
                <p class="text-sm text-gray-600">Disclaimer content has not been added yet.</p>
            @endif
        </div>
    </section>
</div>
