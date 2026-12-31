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
            @php($cloneCount = 5)
            @if ($clients->isNotEmpty())
                <div class="customer-clients" x-data="customerClientsSlider({{ $clients->count() }}, {{ $clients->count() > 1 ? $cloneCount : 0 }})" role="region" aria-roledescription="carousel" aria-label="Our customers">
                    <div class="customer-clients__viewport" :aria-live="playing ? 'off' : 'polite'">
                        <div class="customer-clients__track {{ $clients->count() > 1 ? 'customer-clients__track--loop' : 'customer-clients__track--single' }}" :class="{ 'customer-clients__track--no-transition': ! transitionEnabled }" :style="`transform: translateX(-${position * 100 / visibleSlides}%)`" @transitionend.self="resetLoopPosition()">
                            @if ($clients->count() > 1)
                                @foreach (range(0, $cloneCount - 1) as $cloneOffset)
                                    @php($client = $clients->get(($clients->count() * 3 - $cloneCount + $cloneOffset) % $clients->count()))
                                    <article wire:key="client-before-{{ $cloneOffset }}" class="customer-clients__slide" aria-hidden="true">
                                        @include('livewire.customer.partials.customer-showcase-card', ['client' => $client, 'isClone' => true])
                                    </article>
                                @endforeach
                            @endif

                            @foreach ($clients as $client)
                                <article wire:key="client-original-{{ $client->id }}" class="customer-clients__slide" @if ($clients->count() > 1) aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @endif>
                                    @include('livewire.customer.partials.customer-showcase-card', ['client' => $client, 'isClone' => false])
                                </article>
                            @endforeach

                            @if ($clients->count() > 1)
                                @foreach (range(0, $cloneCount - 1) as $cloneOffset)
                                    @php($client = $clients->get($cloneOffset % $clients->count()))
                                    <article wire:key="client-after-{{ $cloneOffset }}" class="customer-clients__slide" aria-hidden="true">
                                        @include('livewire.customer.partials.customer-showcase-card', ['client' => $client, 'isClone' => true])
                                    </article>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    @if ($clients->count() > 1)
                        <div x-cloak class="customer-clients__controls">
                            <button type="button" class="customer-clients__arrow" @click="previous()" aria-label="Previous customers">←</button>
                            <button type="button" class="customer-clients__arrow" @click="next()" aria-label="Next customers">→</button>
                            <button type="button" class="ml-auto text-sm font-bold text-brandGreen focus-visible:outline focus-visible:outline-2 focus-visible:outline-brandGreen" @click="togglePlayback()" :aria-label="playing ? 'Pause customer slider' : 'Play customer slider'" x-text="playing ? 'Pause' : 'Play'">Play</button>
                        </div>
                    @endif
                </div>
            @else
                <p class="rounded-2xl bg-brandSurface px-6 py-12 text-center text-sm text-gray-600">No clients have been added yet.</p>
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
