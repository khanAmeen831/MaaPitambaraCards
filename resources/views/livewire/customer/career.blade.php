<div>
    <section class="bg-brandDark text-white py-14"><div class="max-w-7xl mx-auto px-4 sm:px-6"><span class="text-xs font-bold uppercase tracking-widest text-brandLime">Build With Us</span><h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">Careers at Maa Pitambara Cards</h1><p class="text-white/80 mt-2">Join a creative printing studio where design craftsmanship meets modern production.</p></div></section>
    <section class="max-w-5xl mx-auto px-4 sm:px-6 py-12 space-y-5">
        <p class="text-sm text-gray-600">These example roles are illustrative; current vacancies have not been confirmed.</p>
        @if ($notice) <p role="status" class="rounded-xl bg-green-50 p-3 text-green-800">{{ $notice }}</p> @endif
        @foreach (['Senior Graphic Designer' => 'Design corporate ID cards, lanyards, brochures and gift mockups.', 'Printing Press Operator (Sublimation & UV)' => 'Operate printing and heat-press equipment with a focus on quality.', 'B2B Sales & Account Executive' => 'Coordinate bulk orders, quotations and client relationships.'] as $job => $description)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4"><div><span class="text-xs text-brandGreen font-bold">Example role</span><h2 class="font-display font-bold text-xl mt-1">{{ $job }}</h2><p class="text-sm text-gray-600 mt-2">{{ $description }}</p></div><button type="button" wire:click="apply(@js($job))" class="shrink-0 px-6 py-2.5 rounded-full bg-brandOrange text-white font-bold">Apply Now</button></div>
        @endforeach
        @if ($position)
            <form wire:submit="submit" class="bg-white rounded-2xl p-6 border border-gray-100 space-y-4">
                <h2 class="font-display font-bold text-xl">Apply for {{ $position }}</h2>
                @error('position') <p class="text-red-700 text-sm">{{ $message }}</p> @enderror
                <div class="grid sm:grid-cols-2 gap-4">@include('livewire.customer.partials.form-field', ['field' => 'name', 'label' => 'Full name *', 'required' => true]) @include('livewire.customer.partials.form-field', ['field' => 'phone', 'label' => 'Phone number *', 'type' => 'tel', 'required' => true])</div>
                @include('livewire.customer.partials.form-field', ['field' => 'email', 'label' => 'Email address *', 'type' => 'email', 'required' => true])
                @include('livewire.customer.partials.form-field', ['field' => 'experience', 'label' => 'Relevant experience', 'type' => 'textarea'])
                <div><label for="attachment" class="block text-xs font-semibold text-gray-600 mb-1">Resume (PDF, DOC, DOCX; max 5 MB)</label><input id="attachment" type="file" wire:model="attachment" accept=".pdf,.doc,.docx">@error('attachment') <p class="text-red-700 text-sm">{{ $message }}</p> @enderror</div>
                <button type="submit" wire:loading.attr="disabled" class="px-7 py-3 rounded-full bg-brandOrange text-white font-bold">Submit Application</button>
            </form>
        @endif
    </section>
</div>
