<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Settings / Your website</div>
            <h1>Contact page</h1>
            <p class="muted">Manage the contact page and the Reach Us section shown in the website footer.</p>
        </div>
    </div>

    @if ($message) <div class="success" role="status">{{ $message }}</div> @endif

    <form wire:submit="save">
        @foreach ([
            'Contact introduction' => [
                'hero_label' => ['Top label', 100],
                'hero_heading' => ['Heading', 255],
                'hero_description' => ['Introduction', 1000, 'textarea'],
            ],
            'Business and bulk inquiries' => [
                'business_heading' => ['Business heading', 255],
                'business_description' => ['Business description', 1000, 'textarea'],
                'bulk_heading' => ['Bulk inquiries heading', 255],
                'bulk_description' => ['Bulk inquiries description', 1000, 'textarea'],
                'quote_link_text' => ['Quote link text', 100],
            ],
            'Contact form' => [
                'form_heading' => ['Form heading', 255],
                'name_label' => ['Name field label', 100],
                'phone_label' => ['Phone field label', 100],
                'email_label' => ['Email field label', 100],
                'message_label' => ['Message field label', 100],
                'submit_label' => ['Submit button text', 100],
            ],
            'Map' => [
                'map_heading' => ['Map heading', 255],
                'map_description' => ['Map description', 1000, 'textarea'],
                'map_query' => ['Map location or address', 255],
            ],
            'Reach Us footer' => [
                'reach_heading' => ['Footer heading', 100],
                'address' => ['Address', 255],
                'phone' => ['Phone number', 30, 'tel'],
                'email' => ['Email address', 254, 'email'],
                'hours' => ['Business hours', 255],
            ],
            'Social media links' => [
                'facebook_url' => ['Facebook URL', 2048, 'url', false],
                'instagram_url' => ['Instagram URL', 2048, 'url', false],
                'youtube_url' => ['YouTube URL', 2048, 'url', false],
                'linkedin_url' => ['LinkedIn URL', 2048, 'url', false],
                'whatsapp_url' => ['WhatsApp URL', 2048, 'url', false],
                'google_maps_url' => ['Google Maps review URL', 2048, 'url', false],
            ],
        ] as $section => $fields)
            <section class="card" wire:key="contact-section-{{ $loop->index }}">
                <h2>{{ $section }}</h2>
                @if ($section === 'Map')
                    <p class="muted">Enter a location or address, or paste a Google Maps embed URL. Update the description to match the map.</p>
                @elseif ($section === 'Social media links')
                    <p class="muted">Add an HTTPS link for each platform. For Google Maps, use your place or review link. Leave a field blank to hide that link from the website header and footer.</p>
                @endif
                <div class="slider-fields">
                    @foreach ($fields as $field => $definition)
                        <div class="field {{ ($definition[2] ?? '') === 'textarea' ? 'slider-wide' : '' }}" wire:key="contact-field-{{ $field }}">
                            <label for="{{ $field }}">{{ $definition[0] }}</label>
                            @if (($definition[2] ?? '') === 'textarea')
                                <textarea id="{{ $field }}" wire:model="content.{{ $field }}" rows="3" maxlength="{{ $definition[1] }}" required></textarea>
                            @else
                                <input id="{{ $field }}" type="{{ $definition[2] ?? 'text' }}" wire:model="content.{{ $field }}" maxlength="{{ $field === 'map_query' ? 2048 : $definition[1] }}" @if (($definition[3] ?? true)) required @endif @if (($definition[2] ?? '') === 'url') placeholder="https://..." @endif>
                            @endif
                            @error('content.'.$field) <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
        <div class="actions">
            <button class="button" type="submit" wire:loading.attr="disabled" wire:target="save">Save Contact page</button>
        </div>
    </form>
</div>
