<div>
    <section class="bg-gradient-to-r from-brandDark to-brandOrange text-white py-14"><div class="max-w-7xl mx-auto px-4 sm:px-6"><span class="text-xs font-bold uppercase tracking-widest text-brandLime">Fast Estimate</span><h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">Request a Custom Quote</h1><p class="text-white/85 mt-2">Select products and quantities to request a tailored quotation.</p></div></section>
    <section class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
        <form wire:submit="submit" class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-100 shadow-lg space-y-6" autocomplete="off">
            @if ($notice) <p role="status" class="rounded-xl bg-green-50 p-3 text-green-800">{{ $notice }}</p> @endif
            @if (count($items))
                <div class="p-4 rounded-2xl bg-brandSurface border border-brandGreen/30"><h2 class="text-xs font-bold uppercase text-brandGreen mb-2">Items in your quote list</h2><ul class="space-y-2">@foreach ($items as $item)<li class="flex flex-wrap items-center justify-between gap-2 text-sm"><span>{{ $item['name'] }} — {{ $item['option'] }} @foreach ($item['variants'] as $variant) · {{ $variant['label'] }}: {{ $variant['value'] }} @endforeach @if (! $item['available']) <strong class="text-red-700">(unavailable)</strong> @endif</span><button type="button" wire:click="removeItem({{ $item['id'] }})" class="underline text-red-700">Remove</button></li>@endforeach</ul></div>
            @endif
            @error('cart') <p class="text-red-700 text-sm">{{ $message }}</p> @enderror
            <div class="grid sm:grid-cols-2 gap-4">
                @include('livewire.customer.partials.form-field', ['field' => 'name', 'label' => 'Full name / contact person *', 'required' => true])
                @include('livewire.customer.partials.form-field', ['field' => 'company', 'label' => 'Company / school name'])
                @include('livewire.customer.partials.form-field', ['field' => 'phone', 'label' => 'Phone / WhatsApp *', 'type' => 'tel', 'required' => true])
                @include('livewire.customer.partials.form-field', ['field' => 'email', 'label' => 'Email address', 'type' => 'email'])
                <div><label for="category_id" class="block text-xs font-semibold text-gray-600 mb-1">Product / service category *</label><select id="category_id" wire:model="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-sm"><option value="">Select category</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach<option value="other">Others</option></select>@error('category_id') <p class="text-red-700 text-sm mt-1">{{ $message }}</p> @enderror</div>
                @include('livewire.customer.partials.form-field', ['field' => 'quantity', 'label' => 'Estimated quantity *', 'type' => 'number', 'required' => true])
            </div>
            @include('livewire.customer.partials.form-field', ['field' => 'message', 'label' => 'Selected items / printing specifications', 'type' => 'textarea'])
            <div><label for="attachment" class="block text-xs font-semibold text-gray-600 mb-1">Artwork / logo (PDF, PNG, JPG; max 5 MB)</label><input id="attachment" type="file" wire:model="attachment" accept=".pdf,.png,.jpg,.jpeg">@error('attachment') <p class="text-red-700 text-sm">{{ $message }}</p> @enderror</div>
            <div>
                <label for="accepted-terms" class="flex items-start gap-2 text-sm text-gray-700">
                    <input id="accepted-terms" type="checkbox" wire:model="acceptedTerms" required class="mt-1 h-4 w-4 accent-brandGreen">
                    <span>I agree to the <a href="{{ route('customer.terms') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brandGreen underline">Terms &amp; Conditions</a> and <a href="{{ route('customer.privacy') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-brandGreen underline">Privacy Policy</a>.</span>
                </label>
                @error('terms_accepted') <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="inline-flex w-full items-center justify-center gap-2 py-4 rounded-full bg-brandOrange text-white font-bold shadow-lg transition disabled:cursor-wait disabled:opacity-70">
                <span wire:loading.remove wire:target="submit">Submit Quote Request</span>
                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2" role="status" aria-live="polite">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    Sending quote request...
                </span>
            </button>
        </form>
    </section>
</div>
