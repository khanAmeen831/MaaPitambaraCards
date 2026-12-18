<div>
    <section class="bg-brandGreen text-white py-14"><div class="max-w-7xl mx-auto px-4 sm:px-6"><span class="text-xs font-bold uppercase tracking-widest text-brandLime">Get in touch</span><h1 class="font-display font-extrabold text-3xl sm:text-4xl mt-2">Contact Us</h1><p class="text-white/85 mt-2">Have a question about bulk orders, artwork formats, or delivery timelines?</p></div></section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5 space-y-4"><div class="bg-white rounded-2xl p-6 border border-gray-100"><h2 class="font-display font-bold text-xl">Maa Pitambara Cards</h2><p class="text-sm text-gray-600 mt-4">Share your requirements with us using the form. For product-specific enquiries, use our quote form.</p></div><div class="rounded-2xl bg-brandDark text-white p-6"><h2 class="text-brandLime font-bold">Bulk Inquiries</h2><p class="text-sm text-white/85 mt-2">Tell us about your printing or corporate gifting project.</p><a href="{{ route('customer.quote') }}" wire:navigate class="inline-block mt-4 font-bold text-brandLime">Open quote form →</a></div></div>
        <form wire:submit="submit" class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm space-y-4">
            <h2 class="font-display font-bold text-xl">Send a Message</h2>
            @if ($notice) <p role="status" class="rounded-xl bg-green-50 p-3 text-green-800">{{ $notice }}</p> @endif
            <div class="grid sm:grid-cols-2 gap-4">@include('livewire.customer.partials.form-field', ['field' => 'name', 'label' => 'Your name *', 'required' => true]) @include('livewire.customer.partials.form-field', ['field' => 'phone', 'label' => 'Phone number *', 'type' => 'tel', 'required' => true])</div>
            @include('livewire.customer.partials.form-field', ['field' => 'email', 'label' => 'Email address *', 'type' => 'email', 'required' => true])
            @include('livewire.customer.partials.form-field', ['field' => 'message', 'label' => 'Message *', 'type' => 'textarea', 'required' => true])
            <button type="submit" wire:loading.attr="disabled" class="px-7 py-3 rounded-full bg-brandOrange text-white font-bold">Send Message</button>
        </form>
    </section>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16"><div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100"><h2 class="font-display font-extrabold text-2xl">Find Us on the Map</h2><p class="text-sm text-gray-600 mt-2 mb-5">Map shows Indore, Madhya Pradesh, not the exact shop location.</p><iframe title="Map of Indore, Madhya Pradesh" src="https://maps.google.com/maps?q=Indore%2C%20Madhya%20Pradesh%2C%20India&amp;output=embed" class="w-full h-72 rounded-2xl border-0" loading="lazy" referrerpolicy="no-referrer"></iframe></div></section>
</div>
