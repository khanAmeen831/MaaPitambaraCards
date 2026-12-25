<?php

namespace App\Services;

use App\Repositories\ContactPageRepository;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ContactPageService
{
    public function edit(): array
    {
        $this->authorize();

        return app(ContactPageRepository::class)->get();
    }

    public function save(array $input): void
    {
        $this->authorize();
        $data = Validator::make($input, [
            'content' => ['required', 'array:hero_label,hero_heading,hero_description,business_heading,business_description,bulk_heading,bulk_description,quote_link_text,form_heading,name_label,phone_label,email_label,message_label,submit_label,map_heading,map_description,map_query,reach_heading,address,phone,email,hours,facebook_url,instagram_url,youtube_url,linkedin_url,whatsapp_url,google_maps_url'],
            'content.hero_label' => ['required', 'string', 'max:100'],
            'content.hero_heading' => ['required', 'string', 'max:255'],
            'content.hero_description' => ['required', 'string', 'max:1000'],
            'content.business_heading' => ['required', 'string', 'max:255'],
            'content.business_description' => ['required', 'string', 'max:1000'],
            'content.bulk_heading' => ['required', 'string', 'max:255'],
            'content.bulk_description' => ['required', 'string', 'max:1000'],
            'content.quote_link_text' => ['required', 'string', 'max:100'],
            'content.form_heading' => ['required', 'string', 'max:255'],
            'content.name_label' => ['required', 'string', 'max:100'],
            'content.phone_label' => ['required', 'string', 'max:100'],
            'content.email_label' => ['required', 'string', 'max:100'],
            'content.message_label' => ['required', 'string', 'max:100'],
            'content.submit_label' => ['required', 'string', 'max:100'],
            'content.map_heading' => ['required', 'string', 'max:255'],
            'content.map_description' => ['required', 'string', 'max:1000'],
            'content.map_query' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && str_contains($value, '://') && ! $this->isGoogleMapsEmbedUrl($value)) {
                        $fail('Enter a location or a valid Google Maps embed URL.');
                    }
                },
            ],
            'content.reach_heading' => ['required', 'string', 'max:100'],
            'content.address' => ['required', 'string', 'max:255'],
            'content.phone' => ['required', 'string', 'max:30', 'regex:/^(?=(?:\D*\d){6})\+?[0-9][0-9 ()-]{5,29}$/'],
            'content.email' => ['required', 'string', 'email', 'max:254'],
            'content.hours' => ['required', 'string', 'max:255'],
            'content.facebook_url' => ['nullable', 'string', 'url:https', 'max:2048'],
            'content.instagram_url' => ['nullable', 'string', 'url:https', 'max:2048'],
            'content.youtube_url' => ['nullable', 'string', 'url:https', 'max:2048'],
            'content.linkedin_url' => ['nullable', 'string', 'url:https', 'max:2048'],
            'content.whatsapp_url' => ['nullable', 'string', 'url:https', 'max:2048'],
            'content.google_maps_url' => ['nullable', 'string', 'url:https', 'max:2048'],
        ])->validate();

        app(ContactPageRepository::class)->get();
        app(ContactPageRepository::class)->update($data['content']);
    }

    public function mapUrl(string $mapQuery): string
    {
        if ($this->isGoogleMapsEmbedUrl($mapQuery)) {
            return $mapQuery;
        }

        return 'https://maps.google.com/maps?q='.rawurlencode($mapQuery).'&output=embed';
    }

    private function isGoogleMapsEmbedUrl(string $url): bool
    {
        $parts = parse_url($url);

        return is_array($parts)
            && ($parts['scheme'] ?? null) === 'https'
            && strtolower($parts['host'] ?? '') === 'www.google.com'
            && ($parts['path'] ?? null) === '/maps/embed'
            && str_starts_with($parts['query'] ?? '', 'pb=');
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
