<div class="client-showcase-card customer-clients__card rounded-2xl border border-transparent text-center px-3 py-7 sm:p-8 hover:border-brandGreen hover:bg-[#edf5ec] motion-safe:transition-colors motion-safe:duration-300">
    <div class="client-showcase-content">
        <img src="{{ '/storage/'.$client->image_path }}" alt="{{ $isClone ? '' : $client->name }}" loading="lazy" class="mx-auto h-24 w-24 object-contain">
        <h3 class="font-display font-bold text-lg text-brandDark mt-4">{{ $client->name }}</h3>
        <p class="text-sm text-gray-600 mt-1 text-center">{{ $client->specification }}</p>
    </div>
</div>
