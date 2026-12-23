<?php

namespace App\Services;

use App\Repositories\ContactInquiryRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;

class ContactInquiryService
{
    public function listing(string $search = '', bool $unreadOnly = false): array
    {
        $this->authorize();
        $repository = app(ContactInquiryRepository::class);

        return [
            'inquiries' => $repository->paginate($search, $unreadOnly),
            'unreadCount' => $repository->unreadCount(),
        ];
    }

    public function markAsRead(int $id): void
    {
        $this->authorize();

        if (! app(ContactInquiryRepository::class)->markAsRead($id)) {
            throw (new ModelNotFoundException)->setModel('Contact inquiry', [$id]);
        }
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
