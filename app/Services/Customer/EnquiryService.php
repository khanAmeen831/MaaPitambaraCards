<?php

namespace App\Services\Customer;

use App\Repositories\Customer\CatalogRepository;
use App\Repositories\Customer\EnquiryRepository;
use Illuminate\Support\Facades\Log;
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
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255'],
        ];
        $extra = match ($type) {
            'contact' => ['message' => ['required', 'string', 'max:10000']],
            'career' => [
                'position' => ['required', Rule::in(['Senior Graphic Designer', 'Printing Press Operator (Sublimation & UV)', 'B2B Sales & Account Executive'])],
                'experience' => ['nullable', 'string', 'max:10000'],
                'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            ],
            'quote' => [
                'company' => ['nullable', 'string', 'max:255'],
                'category_id' => ['required', 'integer'],
                'quantity' => ['required', 'integer', 'min:1', 'max:100000000'],
                'message' => ['nullable', 'string', 'max:10000'],
                'attachment' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
            ],
            default => throw new \InvalidArgumentException('Unsupported enquiry type.'),
        };
        $data = Validator::make($input, $rules + $extra)->validate();
        if ($type === 'quote') {
            $category = app(CatalogRepository::class)->categories()->firstWhere('id', (int) $data['category_id']);
            if (! $category) {
                throw ValidationException::withMessages(['category_id' => 'Choose an active category.']);
            }
            $items = app(CatalogService::class)->quoteItems()['items'];
            if (collect($items)->contains(fn (array $item) => ! $item['available'])) {
                throw ValidationException::withMessages(['cart' => 'Remove unavailable items from your quote list before submitting.']);
            }
            $data['category_name'] = $category->name;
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

        return ['message' => 'Thank you. Your submission has been saved.'];
    }
}
