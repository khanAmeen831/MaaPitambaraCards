<?php

namespace App\Services;

use App\Repositories\QuoteInquiryRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;

class QuoteInquiryService
{
    public function listing(string $search = '', bool $unreadOnly = false): array
    {
        $this->authorize();
        $repository = app(QuoteInquiryRepository::class);

        return [
            'inquiries' => $repository->paginate($search, $unreadOnly),
            'unreadCount' => $repository->unreadCount(),
        ];
    }

    /**
     * @return array{
     *     id: int,
     *     created_at: string,
     *     name: string,
     *     phone: string,
     *     email: string,
     *     company: ?string,
     *     category_name: string,
     *     quantity: int,
     *     message: string,
     *     items: array<int, array<string, mixed>>,
     *     has_attachment: bool,
     *     is_read: bool
     * }
     */
    public function details(int $id): array
    {
        $this->authorize();
        $inquiry = app(QuoteInquiryRepository::class)->find($id);

        if (! $inquiry) {
            throw (new ModelNotFoundException)->setModel('Quote inquiry', [$id]);
        }

        return [
            'id' => (int) $inquiry->id,
            'created_at' => $inquiry->created_at,
            'name' => $inquiry->name,
            'phone' => $inquiry->phone,
            'email' => $inquiry->email,
            'company' => $inquiry->company,
            'category_name' => $inquiry->category_name,
            'quantity' => (int) $inquiry->quantity,
            'message' => $inquiry->message,
            'items' => $inquiry->items,
            'has_attachment' => (bool) $inquiry->has_attachment,
            'is_read' => (bool) $inquiry->is_read,
        ];
    }

    public function attachmentPath(int $id): string
    {
        $this->authorize();
        $path = app(QuoteInquiryRepository::class)->attachmentPath($id);

        if (! $path) {
            throw (new ModelNotFoundException)->setModel('Quote inquiry attachment', [$id]);
        }

        return $path;
    }

    public function markAsRead(int $id): void
    {
        $this->authorize();

        if (! app(QuoteInquiryRepository::class)->markAsRead($id)) {
            throw (new ModelNotFoundException)->setModel('Quote inquiry', [$id]);
        }
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
