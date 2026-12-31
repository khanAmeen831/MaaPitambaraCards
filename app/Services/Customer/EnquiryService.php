<?php

namespace App\Services\Customer;

use App\Mail\CustomerEnquirySubmitted;
use App\Repositories\Customer\CatalogRepository;
use App\Repositories\Customer\EnquiryRepository;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class EnquiryService
{
    public function submit(string $type, array $input): array
    {
        if ($type === 'quote' && blank($input['email'] ?? null)) {
            $input['email'] = null;
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => $type === 'quote' ? ['nullable', 'email', 'max:255'] : ['required', 'email', 'max:255'],
        ];
        $quoteCategoryRules = ($input['category_id'] ?? null) === 'other'
            ? ['required', Rule::in(['other'])]
            : ['required', 'integer'];
        $extra = match ($type) {
            'contact' => [
                'message' => ['required', 'string', 'max:10000'],
                'terms_accepted' => ['accepted'],
            ],
            'career' => [
                'position' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::exists('career_openings', 'title')
                        ->where(fn (Builder $query) => $query->where('is_active', true)),
                ],
                'experience' => ['nullable', 'string', 'max:10000'],
                'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            ],
            'quote' => [
                'company' => ['nullable', 'string', 'max:255'],
                'category_id' => $quoteCategoryRules,
                'quantity' => ['required', 'integer', 'min:1', 'max:100000000'],
                'message' => ['nullable', 'string', 'max:10000'],
                'terms_accepted' => ['accepted'],
                'attachment' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
            ],
            default => throw new \InvalidArgumentException('Unsupported enquiry type.'),
        };
        $data = Validator::make($input, $rules + $extra)->validate();
        $ownerEmail = null;
        if (in_array($type, ['contact', 'quote'], true)) {
            $ownerEmail = config('mail.owner_address');
            if (! is_string($ownerEmail) || filter_var($ownerEmail, FILTER_VALIDATE_EMAIL) === false) {
                throw new RuntimeException('Set MAIL_OWNER_ADDRESS to a valid email address to receive customer enquiries.');
            }
        }

        if ($type === 'quote') {
            if ($data['category_id'] === 'other') {
                $data['category_name'] = 'Others';
            } else {
                $category = app(CatalogRepository::class)->categories()->firstWhere('id', (int) $data['category_id']);
                if (! $category) {
                    throw ValidationException::withMessages(['category_id' => 'Choose an active category.']);
                }
                $data['category_name'] = $category->name;
            }

            $items = app(CatalogService::class)->quoteItems()['items'];
            if (collect($items)->contains(fn (array $item) => ! $item['available'])) {
                throw ValidationException::withMessages(['cart' => 'Remove unavailable items from your quote list before submitting.']);
            }
            $data['items'] = $items;
        }

        $attachment = $data['attachment'] ?? null;
        unset($data['attachment']);
        $path = null;
        try {
            if ($attachment) {
                $path = $attachment->store('customer-enquiries', 'local');
                if ($path === false) {
                    throw new RuntimeException('Unable to store the attachment.');
                }
            }
            app(EnquiryRepository::class)->create([
                'type' => $type,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'details' => json_encode(collect($data)->except(['name', 'phone', 'email'])->all(), JSON_THROW_ON_ERROR),
                'attachment_path' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            if ($path && ! Storage::disk('local')->delete($path)) {
                Log::error('Failed to clean up enquiry attachment.', ['path' => $path]);
            }
            throw $exception;
        }
        if ($type === 'quote') {
            session()->forget('customer_quote_cart');
        }
        if ($ownerEmail !== null) {
            Mail::to($ownerEmail)->send(new CustomerEnquirySubmitted($type, $data, true));
            if (filled($data['email'] ?? null)) {
                Mail::to($data['email'])->send(new CustomerEnquirySubmitted($type, $data, false));
            }
        }

        return ['message' => 'Thank you. Your submission has been saved.'];
    }
}
