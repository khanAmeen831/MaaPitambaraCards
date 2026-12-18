<div>
    <section class="hero-slider" aria-label="Featured services" aria-roledescription="carousel" x-data="customerHero({{ max(1, $sliders->count()) }})">
        @forelse ($sliders as $slider)
            <article class="hero-slide" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" :class="{ 'is-active': slide === {{ $loop->index }} }" :aria-hidden="(slide !== {{ $loop->index }}).toString()" :inert="slide !== {{ $loop->index }}">
                <img class="hero-slide__image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($slider->image_path) }}" alt="">
                <div class="hero-slide__content">
                    <span class="inline-flex px-4 py-1.5 rounded-full bg-white/15 border border-white/20 text-xs font-bold uppercase tracking-widest">{{ $slider->label }}</span>
                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl mt-5 max-w-2xl"><span class="sr-only">{{ $slider->heading }}</span><span class="hero-animated" aria-hidden="true">{{ $slider->heading }}</span></h1>
                    <p class="text-white/85 text-sm sm:text-lg max-w-xl mt-4"><span class="sr-only">{{ $slider->sub_heading }}</span><span class="hero-animated" aria-hidden="true">{{ $slider->sub_heading }}</span></p>
                    <a href="{{ route('customer.categories.show', $slider->category_id) }}" wire:navigate class="inline-block mt-7 px-6 py-3 rounded-full bg-brandOrange text-white font-bold">{{ $slider->button_text }}</a>
                    <a href="{{ route('customer.quote') }}" wire:navigate class="inline-block mt-7 ml-2 px-6 py-3 rounded-full bg-white/15 border border-white/30 text-white font-semibold">Get Bulk Quote</a>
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
            @php($borders = ['border-brandGreen', 'border-brandOrange', 'border-brandLime', 'border-brandDark'])
            @forelse ($categories as $category)
                @php($children = $subcategories->get($category->id, collect()))
                @php($categoryName = strtolower($category->name))
                @php($icon = str_contains($categoryName, 'card') ? '🪪' : (str_contains($categoryName, 'stationery') ? '📄' : (str_contains($categoryName, 'gift') ? '🎁' : '📦')))
                <a href="{{ route('customer.categories.show', $category->id) }}" wire:navigate class="bg-white rounded-2xl p-4 sm:p-5 shadow-md hover:shadow-xl border-b-4 {{ $borders[$loop->index % count($borders)] }} flex items-center gap-3 transition">
                    <span class="h-12 w-12 rounded-2xl bg-brandSurface flex items-center justify-center text-2xl shrink-0" aria-hidden="true">{{ $icon }}</span>
                    <span><strong class="block font-display text-sm sm:text-base leading-tight">{{ $category->name }}</strong><span class="text-xs text-gray-500">{{ $children->take(3)->pluck('name')->implode(', ') ?: 'Explore products' }}</span></span>
                </a>
            @empty
                <p class="text-sm text-gray-500 col-span-full">Categories will appear here when available.</p>
            @endforelse
            <a href="{{ route('customer.quote') }}" wire:navigate class="bg-white rounded-2xl p-4 sm:p-5 shadow-md hover:shadow-xl border-b-4 border-brandDark flex items-center gap-3 transition">
                <span class="h-12 w-12 rounded-2xl bg-brandSurface flex items-center justify-center text-2xl shrink-0" aria-hidden="true">⚡</span>
                <span><strong class="block font-display text-sm sm:text-base leading-tight">Get Instant Quote</strong><span class="text-xs text-gray-500">Bulk &amp; Custom Orders</span></span>
            </a>
        </div>
    </section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-24 pb-16" aria-labelledby="featured-products-heading">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-4 mb-8">
            <div>
                <p class="text-xs font-bold text-brandOrange uppercase tracking-widest">Complete printing catalog</p>
                <h2 id="featured-products-heading" class="font-display font-extrabold text-3xl mt-2">Our Signature Products</h2>
                <p class="text-sm text-gray-500 mt-2">Images are for illustration; actual products may vary.</p>
            </div>
            <a href="{{ route('customer.catalog') }}" wire:navigate class="text-sm font-bold text-brandGreen whitespace-nowrap">Inspect Product Details &amp; Pricing <span aria-hidden="true">→</span></a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">@forelse ($products as $product) @include('livewire.customer.partials.product-card', ['featured' => true]) @empty<p class="text-gray-500 col-span-full">Products will appear here when available.</p>@endforelse</div>
    </section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16" aria-labelledby="testimonials-heading">
        <div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-100 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-widest text-brandGreen">Client Stories</p>
            <h2 id="testimonials-heading" class="font-display font-extrabold text-3xl mt-2">What Our Clients Say</h2>
            <p class="text-sm text-gray-600 mt-3">Sample testimonials shown below. Replace them with feedback from your clients.</p>
            <div class="grid md:grid-cols-3 gap-4 mt-6">
                @foreach (['The ID cards looked professional and the entire process was easy from start to finish.', 'Our printed stationery brought a consistent, polished look to our business.', 'The custom gifts were a thoughtful addition to our event and our team loved them.'] as $testimonial)
                    <figure class="rounded-2xl bg-brandSurface p-6"><blockquote class="font-display font-semibold">{{ $testimonial }}</blockquote><figcaption class="text-sm text-gray-500 mt-4">Client name · Company / Organization</figcaption></figure>
                @endforeach
            </div>
        </div>
    </section>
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
