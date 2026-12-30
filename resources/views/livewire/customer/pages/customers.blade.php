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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                @forelse ($clients as $client)
                    <article wire:key="client-{{ $client->id }}" class="client-showcase-card rounded-2xl border border-transparent text-center px-3 py-7 sm:p-8 hover:border-brandGreen hover:bg-[#edf5ec] motion-safe:transition-colors motion-safe:duration-300">
                        <div class="client-showcase-content">
                            <img src="{{ '/storage/'.$client->image_path }}" alt="{{ $client->name }}" loading="lazy" class="mx-auto h-24 w-24 object-contain">
                            <h3 class="font-display font-bold text-lg text-brandDark mt-4">{{ $client->name }}</h3>
                            <p class="text-sm text-gray-600 mt-1 text-center">{{ $client->specification }}</p>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full rounded-2xl bg-brandSurface px-6 py-12 text-center text-sm text-gray-600">No clients have been added yet.</p>
                @endforelse
            </div>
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
