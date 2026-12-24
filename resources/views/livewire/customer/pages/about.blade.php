<div>
    <section class="relative overflow-hidden bg-brandDark text-white ">
        <img
            src="{{ $about->story_image_path ? asset('storage/'.$about->story_image_path) : asset('customer/images/identity.jpg') }}"
            alt=""
            class="absolute inset-x-0 top-0 h-full w-full object-cover object-left sm:h-[calc(100%+100px)] sm:object-center"
        >
        <div class="about-story-overlay absolute inset-0 bg-gradient-to-r from-brandDark/95 via-brandDark/80" aria-hidden="true"></div>
        <div class="about-story-content relative py-12 sm:py-14">
            <span class="text-xs font-bold uppercase tracking-widest text-brandLime">{{ $about->content['story_label'] }}</span>
            <h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">{{ $about->content['story_heading'] }}</h1>
            <p class="w-full text-white/85 text-sm sm:text-base mt-4 leading-relaxed text-justify">{{ $about->content['story_description'] }}</p>
        </div>
    </section>

    {{-- <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-8 relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($about->content['stats'] as $stat)
                <div class="bg-white rounded-2xl p-4 sm:p-6 text-center shadow-md border border-gray-100" wire:key="about-stat-{{ $loop->index }}">
                    <div class="about-stat-value font-display font-extrabold text-2xl sm:text-3xl text-brandOrange"><span class="about-stat-outline" aria-hidden="true">{{ $stat['value'] }}</span><span class="relative">{{ $stat['value'] }}</span></div>
                    <div class="text-xs sm:text-sm font-semibold text-gray-600 mt-1">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </section> --}}

    <section class="max-w-7xl text-left mx-auto px-4 sm:px-6 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="space-y-4">
            <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-brandDark">{{ $about->content['mission_heading'] }}</h2>
            <p class="text-sm sm:text-base text-gray-600 leading-relaxed text-justify">{{ $about->content['mission_description'] }}</p>
            <ul class="space-y-2.5 text-sm text-brandDark font-medium pt-2">
                @foreach ($about->content['highlights'] as $highlight)
                    <li class="flex items-center gap-2.5" wire:key="about-highlight-{{ $loop->index }}"><span class="h-5 w-5 rounded-full bg-brandGreen text-white flex items-center justify-center text-xs">✓</span> {{ $highlight }}</li>
                @endforeach
            </ul>
        </div>
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-lg flex flex-col items-center text-center">
            <img src="{{ $about->image_path ? asset('storage/'.$about->image_path) : asset('customer/logo.webp') }}" alt="{{ $about->content['image_alt'] }}" class="h-36 w-auto rounded-full object-contain" />
            <p class="text-sm text-gray-500 mt-4 max-w-sm text-justify">{{ $about->content['image_caption'] }}</p>
        </div>
    </section>
</div>
