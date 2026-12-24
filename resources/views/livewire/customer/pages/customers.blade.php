<div>
    <section class="bg-brandDark text-white py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <span class="text-xs font-bold uppercase tracking-widest text-brandLime">Our Community</span>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">Our Customers</h1>
            <p class="text-white/80 text-sm sm:text-base mt-4 leading-relaxed text-justify">A showcase of the organizations and ideas behind great printing projects.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-14" aria-labelledby="customers-heading">
        <div class="mb-9 max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-widest text-brandGreen">Customer Showcase</span>
            <h2 id="customers-heading" class="font-display font-extrabold text-2xl sm:text-3xl text-brandDark mt-2">Our Happy Clients</h2>
        </div>

        <div class="rounded-3xl bg-white border border-gray-200 shadow-sm p-5 sm:p-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                @forelse ($clients as $client)
                    <article wire:key="client-{{ $client->id }}" class="group rounded-2xl bg-brandSurface text-center px-3 py-7 sm:p-8 hover:bg-[#edf5ec] transition-colors duration-300">
                        <img src="{{ '/storage/'.$client->image_path }}" alt="{{ $client->name }}" loading="lazy" class="mx-auto w-20 h-20 rounded-full object-cover ring-4 ring-white shadow-sm motion-safe:group-hover:-translate-y-1 transition-transform duration-300">
                        <h3 class="font-display font-bold text-sm sm:text-base text-brandDark mt-4">{{ $client->name }}</h3>
                        <p class="text-xs text-gray-600 mt-1 text-justify">{{ $client->specification }}</p>
                    </article>
                @empty
                    <p class="col-span-full rounded-2xl bg-brandSurface px-6 py-12 text-center text-sm text-gray-600">No clients have been added yet.</p>
                @endforelse
            </div>

            @if ($clients->hasPages())
                <div class="mt-8 border-t border-gray-100 pt-6">
                    <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                        <p class="text-center text-xs font-medium text-gray-500 sm:text-left">
                        </p>

                        <nav class="inline-flex items-center gap-1.5 rounded-full bg-brandSurface p-1.5" aria-label="Customer pagination">
                            <button type="button" wire:click="previousPage('customer-clients')" wire:loading.attr="disabled" wire:target="previousPage,nextPage" @disabled($clients->onFirstPage()) aria-label="Previous customer page" class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-brandDark shadow-sm transition hover:border-brandGreen hover:bg-brandGreen hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen disabled:pointer-events-none disabled:opacity-40">
                                <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="m12.5 4.5-5.5 5.5 5.5 5.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></svg>
                                <span class="hidden sm:inline">Previous</span>
                            </button>
                            <span class="min-w-24 px-3 text-center text-sm font-bold text-brandDark" aria-live="polite">Page {{ $clients->currentPage() }} of {{ $clients->lastPage() }}</span>
                            <button type="button" wire:click="nextPage('customer-clients')" wire:loading.attr="disabled" wire:target="previousPage,nextPage" @disabled($clients->onLastPage()) aria-label="Next customer page" class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-brandDark shadow-sm transition hover:border-brandGreen hover:bg-brandGreen hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen disabled:pointer-events-none disabled:opacity-40">
                                <span class="hidden sm:inline">Next</span>
                                <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="m7.5 4.5 5.5 5.5-5.5 5.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></svg>
                            </button>
                        </nav>
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-10 rounded-3xl bg-brandDark text-white p-8 sm:p-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <h2 class="font-display font-bold text-xl sm:text-2xl">Have a project in mind?</h2>
                <p class="text-sm text-white/75 mt-2 text-justify">Tell us what you need and we will help you get started.</p>
            </div>
            <a href="{{ route('customer.quote') }}" wire:navigate class="inline-flex px-6 py-3 rounded-full bg-brandOrange hover:bg-orange-600 text-white font-display font-bold text-sm transition">Get a Quote &rarr;</a>
        </div>
    </section>
</div>
