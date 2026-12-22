<?php

namespace App\Services;

use App\Repositories\ContactPageRepository;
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
            'content' => ['required', 'array:hero_label,hero_heading,hero_description,business_heading,business_description,bulk_heading,bulk_description,quote_link_text,form_heading,name_label,phone_label,email_label,message_label,submit_label,map_heading,map_description,map_query,reach_heading,address,phone,email,hours'],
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
            'content.map_query' => ['required', 'string', 'max:255'],
            'content.reach_heading' => ['required', 'string', 'max:100'],
            'content.address' => ['required', 'string', 'max:255'],
            'content.phone' => ['required', 'string', 'max:30', 'regex:/^(?=(?:\D*\d){6})\+?[0-9][0-9 ()-]{5,29}$/'],
            'content.email' => ['required', 'string', 'email', 'max:254'],
            'content.hours' => ['required', 'string', 'max:255'],
        ])->validate();

        app(ContactPageRepository::class)->get();
        app(ContactPageRepository::class)->update($data['content']);
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
