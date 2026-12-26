<div class="flex flex-nowrap items-center gap-0.5 sm:gap-2">
    @foreach ([
        'facebook_url' => ['Facebook', 'f'],
        'instagram_url' => ['Instagram'],
        'youtube_url' => ['YouTube', '▶'],
        'linkedin_url' => ['LinkedIn', 'in'],
        'whatsapp_url' => ['WhatsApp'],
        'google_maps_url' => ['Rate us on Google Maps'],
    ] as $field => $socialLink)
        @if (filled($contact[$field] ?? null))
            <a href="{{ $contact[$field] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $socialLink[0] }}" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white text-sm font-bold text-brandOrange transition hover:bg-brandOrange hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:h-8 sm:w-8">
                @if ($field === 'instagram_url')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3.25" y="3.25" width="17.5" height="17.5" rx="5.5" stroke="currentColor" stroke-width="2"/>
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
                        <circle cx="17.5" cy="6.75" r="1.1" fill="currentColor"/>
                    </svg>
                @elseif ($field === 'whatsapp_url')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20.4 11.8a8.4 8.4 0 0 1-12.4 7.4L4 20l.8-3.9a8.4 8.4 0 1 1 15.6-4.3Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                        <path d="M8.3 7.4c-.2-.3-.4-.3-.6-.3h-.5c-.2 0-.5.1-.7.4-.3.3-.9.9-.9 2.1s.9 2.4 1 2.6c.1.2 1.8 2.9 4.4 4 .6.3 1.1.4 1.5.5.6.1 1.2.1 1.7-.1.5-.2 1.4-.6 1.6-1.2.2-.6.2-1.1.1-1.2-.1-.1-.2-.2-.5-.3l-1.7-.8c-.2-.1-.4-.1-.6.2l-.8.9c-.2.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.4-1.7-.1-.2 0-.4.1-.5l.4-.5.3-.4c.1-.2 0-.3 0-.5L8.3 7.4Z" fill="currentColor"/>
                    </svg>
                @elseif ($field === 'google_maps_url')
                    <span aria-hidden="true" class="text-xs font-extrabold leading-none">G+</span>
                @else
                    <span aria-hidden="true">{{ $socialLink[1] }}</span>
                @endif
            </a>
        @endif
    @endforeach
</div>
