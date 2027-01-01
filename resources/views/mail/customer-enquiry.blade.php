<x-mail::layout>
<x-slot:header>
    <x-mail::header :url="config('app.url')">
        <img src="{{ $message->embed(public_path('customer/logo.webp')) }}" alt="Maa Pitambara Cards logo" width="76" style="display: inline-block; height: auto; max-width: 100%; border-radius: 50%;">
    </x-mail::header>
</x-slot:header>

@if ($forOwner)
<h1 style="margin: 0 0 8px; color: #1B2419; font-size: 24px; text-align: center;">New {{ ucfirst($enquiryLabel) }}</h1>

<p style="margin: 0 0 24px; color: #52525B; text-align: center;">A new request has arrived. The customer details are below.</p>
@else
<h1 style="margin: 0 0 8px; color: #1B2419; font-size: 24px; text-align: center;">Thank you for reaching out</h1>

<p style="margin: 0 0 24px; color: #52525B; text-align: center;">We received your {{ $enquiryLabel }} and our team will be in touch.</p>
@endif

@if ($forOwner)
<x-mail::panel>
**Contact details**

**Name:** {{ $details['name'] }}  
**Email:** {{ $details['email'] }}  
**Phone:** {{ $details['phone'] }}
</x-mail::panel>
@endif

@if ($type === 'contact')
@if ($forOwner)
<x-mail::panel>
<p style="margin: 0 0 8px; color: #1C7C2C; font-weight: 700;">Message</p>
<p style="margin: 0; white-space: pre-line;">{{ $details['message'] }}</p>
</x-mail::panel>
@endif
@else
<x-mail::panel>
**Quote details**

@if ($forOwner && ! empty($details['company']))
**Company:** {{ $details['company'] }}  
@endif
**Category:** {{ $details['category_name'] }}  
**Quantity:** {{ $details['quantity'] }}

@if ($forOwner && ! empty($details['message']))
<p style="margin: 12px 0 0; white-space: pre-line;"><strong>Additional details:</strong><br>{{ $details['message'] }}</p>
@endif
</x-mail::panel>

@if (! empty($details['items']))
<h2 style="margin: 24px 0 12px; color: #1B2419; font-size: 18px;">Requested products</h2>
<ul style="margin: 0; padding-left: 20px;">
@foreach ($details['items'] as $item)
    <li style="margin-bottom: 8px;"><strong>{{ $item['name'] }}</strong><br><span style="color: #52525B;">
        @if (! empty($item['sku']))
            SKU: {{ $item['sku'] }} ·
        @endif
        {{ $item['option'] }}@foreach ($item['variants'] ?? [] as $variant) · {{ $variant['label'] }}: {{ $variant['value'] }}@endforeach
    </span></li>
@endforeach
</ul>
@endif
@endif

<p style="margin: 24px 0 0; color: #52525B;">Regards,<br><strong style="color: #1B2419;">{{ config('app.name') }}</strong></p>

<x-slot:footer>
    <x-mail::footer>
        © {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
    </x-mail::footer>
</x-slot:footer>
</x-mail::layout>
