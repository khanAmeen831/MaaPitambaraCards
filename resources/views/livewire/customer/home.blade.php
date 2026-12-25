<div>
    <section class="hero-slider" aria-label="Featured services" aria-roledescription="carousel" x-data="customerHero({{ max(1, $sliders->count()) }})">
        @forelse ($sliders as $slider)
            <article class="hero-slide" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" :class="{ 'is-active': slide === {{ $loop->index }} }" :aria-hidden="(slide !== {{ $loop->index }}).toString()" :inert="slide !== {{ $loop->index }}">
                <img class="hero-slide__image" src="{{ '/storage/'.$slider->image_path }}" alt="">
                <div class="hero-slide__content">
                    <span class="inline-flex px-4 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-bold uppercase tracking-widest">{{ $slider->label }}</span>
                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl mt-5 max-w-2xl"><span class="sr-only">{{ $slider->heading }}</span><span class="hero-animated" aria-hidden="true">{{ $slider->heading }}</span></h1>
                    <p class="text-white/85 text-sm sm:text-lg max-w-xl mt-4"><span class="sr-only">{{ $slider->sub_heading }}</span><span class="hero-animated" aria-hidden="true">{{ $slider->sub_heading }}</span></p>
                    <a href="{{ route('customer.categories.show', $slider->category_id) }}" wire:navigate class="inline-block mt-7 px-6 py-3 rounded-full bg-brandOrange text-white font-bold">{{ $slider->button_text }}</a>
                </div>
            </article>
        @empty
            <article class="hero-slide is-active"><img class="hero-slide__image" src="{{ asset('customer/images/identity.jpg') }}" alt=""><div class="hero-slide__content"><span class="text-brandLime font-bold uppercase text-xs tracking-widest">Corporate Identity &amp; Printing</span><h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-5 max-w-2xl"><span class="sr-only">Creative printing for your brand</span><span class="hero-animated" aria-hidden="true">Creative printing for your brand</span></h1><p class="mt-4 text-white/85"><span class="sr-only">Discover ID cards, stationery and promotional products made for your business.</span><span class="hero-animated" aria-hidden="true">Discover ID cards, stationery and promotional products made for your business.</span></p><a href="{{ route('customer.catalog') }}" wire:navigate class="inline-block mt-7 px-6 py-3 rounded-full bg-brandOrange font-bold">Explore products →</a></div></article>
        @endforelse
        @if ($sliders->count() > 1)
            <div class="hero-controls">
                <button type="button" class="hero-control" @click="showSlide(slide - 1)" aria-label="Previous slide">←</button>
                <div class="hero-dots" aria-label="Choose a slide">
                    @foreach ($sliders as $slider)
                        <button type="button" class="hero-dot" @click="showSlide({{ $loop->index }})" :aria-current="(slide === {{ $loop->index }}).toString()" aria-label="Show slide {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
                <button type="button" class="hero-control" @click="showSlide(slide + 1)" aria-label="Next slide">→</button>
                <button x-ref="play" type="button" class="hero-control" @click="togglePlayback()" :aria-label="playing ? 'Pause slideshow' : 'Play slideshow'" x-text="playing ? 'Pause' : 'Play'"></button>
            </div>
        @endif
    </section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-10 relative z-20 mb-4" aria-label="Browse product categories">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            @php($borders = ['border-[#78a882]', 'border-[#e49b72]', 'border-[#7ca8b2]', 'border-[#b7b56d]'])
            @php($backgrounds = ['bg-[#e5f1e6] text-brandDark', 'bg-[#fff0e6] text-brandDark', 'bg-[#e2f0f4] text-brandDark', 'bg-[#f3f2dc] text-brandDark'])
            @php($subtextColors = ['text-brandDark/75', 'text-brandDark/75', 'text-brandDark/75', 'text-brandDark/75'])
            @forelse ($categories as $category)
                @php($children = $subcategories->get($category->id, collect()))
                @php($categoryName = strtolower($category->name))
                @php($icon = str_contains($categoryName, 'card') ? '🪪' : (str_contains($categoryName, 'stationery') ? '📄' : (str_contains($categoryName, 'gift') ? '🎁' : '📦')))
                <a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="{{ $backgrounds[$loop->index % count($backgrounds)] }} home-category-card flex min-h-32 flex-col items-center justify-center gap-2 rounded-2xl border-b-4 p-3 text-center sm:min-h-36 sm:p-5 {{ $borders[$loop->index % count($borders)] }}">
                    <span class="home-category-card__icon flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brandSurface text-2xl" aria-hidden="true">{{ $icon }}</span>
                    <span class="home-category-card__content min-w-0"><strong class="block font-display text-sm leading-tight sm:text-base">{{ $category->name }}</strong><span class="mt-1 hidden text-xs {{ $subtextColors[$loop->index % count($subtextColors)] }} sm:block">{{ $children->take(3)->pluck('name')->implode(', ') ?: 'Explore products' }}</span></span>
                </a>
            @empty
                <p class="text-sm text-gray-500 col-span-full">Categories will appear here when available.</p>
            @endforelse
        </div>
    </section>
    <section class="w-full px-4 sm:px-6 mt-24 pb-16" aria-labelledby="featured-products-heading">
        <div class="rounded-3xl bg-white px-3 py-5 sm:px-4 sm:py-8">
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-4 mb-8">
                <div>
                    <p class="text-xs font-bold text-brandOrange uppercase tracking-widest">Complete printing catalog</p>
                    <h2 id="featured-products-heading" class="font-display font-extrabold text-3xl mt-2">Our Signature Products</h2>
                    <p class="text-sm text-gray-500 mt-2">Images are for illustration; actual products may vary.</p>
                </div>
                <a href="{{ route('customer.catalog') }}" wire:navigate class="text-sm font-bold text-brandGreen whitespace-nowrap">Inspect Product Details &amp; Pricing <span aria-hidden="true">→</span></a>
            </div>
            @foreach ($categories as $category)
                @php($categoryProducts = $products->get($category->id, collect()))
                @if ($categoryProducts->isNotEmpty())
                    <section class="border-t border-gray-100 pt-7 mb-8 last:mb-0" wire:key="featured-category-{{ $category->id }}" aria-labelledby="featured-category-{{ $category->id }}">
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                            <a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="group min-w-0 max-w-full rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brandGreen">
                                <h3 id="featured-category-{{ $category->id }}" class="font-display text-xl font-extrabold leading-tight text-brandOrange underline decoration-brandGreen decoration-2 underline-offset-8 transition-colors duration-300 group-hover:text-brandGreen group-hover:decoration-brandOrange sm:text-2xl">
                                    {{ $category->name }}
                                </h3>
                            </a>
                            <a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="group inline-flex shrink-0 items-center gap-1.5 rounded-full border border-brandGreen/20 bg-white px-3 py-2 text-xs font-bold text-brandGreen transition duration-300 hover:border-brandGreen hover:bg-brandGreen hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brandGreen sm:px-4 sm:text-sm">
                                View all
                                <span class="transition-transform duration-300 motion-safe:group-hover:translate-x-1" aria-hidden="true">→</span>
                            </a>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                            @foreach ($categoryProducts as $product)
                                @include('livewire.customer.partials.product-card', ['featured' => true])
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
            @if ($products->isEmpty())
                <p class="text-gray-500">Products will appear here when available.</p>
            @endif
        </div>
    </section>
    <section class="w-full px-4 sm:px-6 pb-16" aria-labelledby="why-choose-us-heading">
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-100 shadow-sm">
            <div class="text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-brandGreen">{{ $whyChooseUsSection->label }}</p>
                <h2 id="why-choose-us-heading" class="font-display font-extrabold text-3xl mt-2">{{ $whyChooseUsSection->heading }}</h2>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
                @foreach ($whyChooseUsCards as $card)
                    <div class="rounded-2xl bg-brandSurface p-6" wire:key="why-choose-us-{{ $card->id }}">
                        <span class="text-3xl" aria-hidden="true">{{ $card->emoji }}</span>
                        <h3 class="font-display font-bold text-lg mt-4">{{ $card->heading }}</h3>
                        <p class="text-sm text-gray-600 mt-2 text-justify">{{ $card->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @if ($testimonials->isNotEmpty())
    <section class="w-full px-4 sm:px-6 pb-16" aria-labelledby="testimonials-heading" aria-roledescription="carousel" x-data="customerTestimonials({{ count($testimonials) }})">
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-100 shadow-sm grid lg:grid-cols-3 gap-8 lg:gap-12 items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-brandGreen">{{ $testimonialSection->label }}</p>
                <h2 id="testimonials-heading" class="font-display font-extrabold text-3xl mt-2">{{ $testimonialSection->heading }}</h2>
                @if ($testimonialSection->description !== '')
                    <p class="text-sm text-gray-600 mt-4 text-justify">{{ $testimonialSection->description }}</p>
                @endif
            </div>
            <div class="lg:col-span-2">
                <div :aria-live="playing ? 'off' : 'polite'">
                    @foreach ($testimonials as $testimonial)
                        <figure wire:key="testimonial-{{ $testimonial->id }}" class="testimonial-slide rounded-3xl bg-brandSurface p-8" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" :hidden="slide !== {{ $loop->index }}" @if (! $loop->first) hidden @endif>
                            <span class="text-4xl font-bold text-brandOrange" aria-hidden="true">“</span>
                            <blockquote class="font-display font-semibold text-xl sm:text-2xl mt-4">{{ $testimonial->quote }}</blockquote>
                            <figcaption class="border-t border-gray-200 mt-6 pt-6">
                                <span class="block font-bold">{{ $testimonial->client_name }}</span>
                                @if ($testimonial->organization !== '')
                                    <span class="block text-sm text-gray-500 mt-1">{{ $testimonial->organization }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                @if ($testimonials->count() > 1)
                <div x-cloak class="flex items-center gap-3 mt-5">
                    <button type="button" class="h-10 w-10 rounded-full border border-gray-200 hover:border-brandGreen focus-visible:outline focus-visible:outline-2 focus-visible:outline-brandGreen" @click="showSlide(slide - 1)" aria-label="Previous testimonial">←</button>
                    <button type="button" class="h-10 w-10 rounded-full border border-gray-200 hover:border-brandGreen focus-visible:outline focus-visible:outline-2 focus-visible:outline-brandGreen" @click="showSlide(slide + 1)" aria-label="Next testimonial">→</button>
                    <span class="text-sm font-semibold text-gray-600" x-text="(slide + 1) + ' / {{ count($testimonials) }}'">1 / {{ count($testimonials) }}</span>
                    <button type="button" class="ml-auto text-sm font-bold text-brandGreen focus-visible:outline focus-visible:outline-2 focus-visible:outline-brandGreen" @click="togglePlayback()" :aria-label="playing ? 'Pause testimonials' : 'Play testimonials'" x-text="playing ? 'Pause' : 'Play'">Play</button>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <div class="rounded-3xl bg-gradient-to-r from-[#1b2419] to-[#188337] px-6 py-10 sm:px-10 sm:py-12 shadow-xl text-white flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
            <div class="max-w-2xl">
                <h2 class="font-display text-2xl sm:text-3xl font-bold">Ready to elevate your brand identity?</h2>
                <p class="text-white/85 mt-2">Tell us your quantities for ID cards, lanyards, medals, or mugs and get a customized quotation within hours.</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('customer.quote') }}" wire:navigate class="rounded-full bg-brandOrange px-6 py-3 font-bold text-white text-center">Get Free Quote</a>
                <a href="{{ route('customer.contact') }}" wire:navigate class="rounded-full bg-white/15 border border-white/25 px-6 py-3 font-bold text-white text-center hover:bg-white/20 transition">Contact Sales</a>
            </div>
        </div>
    </section>
</div>
