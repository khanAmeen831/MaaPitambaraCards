<div>
    <section class="bg-brandGreen text-white py-14"><div class="max-w-7xl mx-auto px-4 sm:px-6"><span class="text-xs font-bold uppercase tracking-widest text-brandLime">{{ $contactContent['hero_label'] }}</span><h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">{{ $contactContent['hero_heading'] }}</h1><p class="text-white/85 mt-2 text-justify">{{ $contactContent['hero_description'] }}</p></div></section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5 space-y-4"><div class="bg-white rounded-2xl p-6 border border-gray-100"><h2 class="font-display font-bold text-xl">{{ $contactContent['business_heading'] }}</h2><p class="text-sm text-gray-600 mt-4 text-justify">{{ $contactContent['business_description'] }}</p></div><div class="rounded-2xl bg-brandDark text-white p-6"><h2 class="text-brandLime font-bold">{{ $contactContent['bulk_heading'] }}</h2><p class="text-sm text-white/85 mt-2 text-justify">{{ $contactContent['bulk_description'] }}</p><a href="{{ route('customer.quote') }}" wire:navigate class="inline-block mt-4 font-bold text-brandLime">{{ $contactContent['quote_link_text'] }} →</a></div></div>
        <form wire:submit="submit" class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4" autocomplete="off">
            <h2 class="font-display font-bold text-xl">{{ $contactContent['form_heading'] }}</h2>
            @if ($notice) <p role="status" class="rounded-xl bg-green-50 p-3 text-green-800">{{ $notice }}</p> @endif
            <div class="grid sm:grid-cols-2 gap-4">@include('livewire.customer.partials.form-field', ['field' => 'name', 'label' => $contactContent['name_label'].' *', 'required' => true]) @include('livewire.customer.partials.form-field', ['field' => 'phone', 'label' => $contactContent['phone_label'].' *', 'type' => 'tel', 'required' => true])</div>
            @include('livewire.customer.partials.form-field', ['field' => 'email', 'label' => $contactContent['email_label'].' *', 'type' => 'email', 'required' => true])
            @include('livewire.customer.partials.form-field', ['field' => 'message', 'label' => $contactContent['message_label'].' *', 'type' => 'textarea', 'required' => true])
            <div>
                <label for="accepted-terms" class="flex items-start gap-2 text-sm text-gray-700">
                    <input id="accepted-terms" type="checkbox" wire:model="acceptedTerms" required class="mt-1 h-4 w-4 accent-brandGreen">
                    <span>I agree to the <a href="{{ route('customer.terms') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brandGreen underline">Terms &amp; Conditions</a> and <a href="{{ route('customer.privacy') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brandGreen underline">Privacy Policy</a>.</span>
                </label>
                @error('terms_accepted') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full bg-brandOrange text-white font-bold transition disabled:cursor-wait disabled:opacity-70">
                <span wire:loading.remove wire:target="submit">{{ $contactContent['submit_label'] }}</span>
                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2" role="status" aria-live="polite">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    Sending...
                </span>
            </button>
        </form>
    </section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16"><div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100"><h2 class="font-display font-extrabold text-2xl">{{ $contactContent['map_heading'] }}</h2><p class="text-sm text-gray-600 mt-2 mb-5 text-justify">{{ $contactContent['map_description'] }}</p><iframe title="Map showing the selected location" src="{{ $mapUrl }}" class="w-full h-96 rounded-2xl border-0" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe></div></section>
</div>
