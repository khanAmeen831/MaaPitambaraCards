<?php

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use stdClass;

class QuoteInquiryRepository
{
    public function unreadCount(): int
    {
        return DB::table('customer_enquiries')
            ->where('type', 'quote')
            ->where('is_read', false)
            ->count();
    }

    public function paginate(string $search = '', bool $unreadOnly = false): LengthAwarePaginator
    {
        $search = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim($search));
        $pattern = "%{$search}%";

        return DB::table('customer_enquiries')
            ->where('type', 'quote')
            ->when($unreadOnly, fn (Builder $query) => $query->where('is_read', false))
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($pattern): void {
                $query->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("phone LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("email LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("CAST(details AS CHAR) LIKE ? ESCAPE '!'", [$pattern]);
            }))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->through(fn (stdClass $inquiry): stdClass => $this->withDetails($inquiry));
    }

    public function find(int $id): ?stdClass
    {
        $inquiry = DB::table('customer_enquiries')
            ->where('type', 'quote')
            ->where('id', $id)
            ->first();

        return $inquiry ? $this->withDetails($inquiry) : null;
    }

    public function attachmentPath(int $id): ?string
    {
        return DB::table('customer_enquiries')
            ->where('type', 'quote')
            ->where('id', $id)
            ->value('attachment_path');
    }

    public function markAsRead(int $id): bool
    {
        $inquiryExists = DB::table('customer_enquiries')
            ->where('id', $id)
            ->where('type', 'quote')
            ->exists();

        if (! $inquiryExists) {
            return false;
        }

        DB::table('customer_enquiries')
            ->where('id', $id)
            ->where('type', 'quote')
            ->update([
                'is_read' => true,
                'updated_at' => now(),
            ]);

        return true;
    }

    private function withDetails(stdClass $inquiry): stdClass
    {
        $details = json_decode($inquiry->details, true, flags: JSON_THROW_ON_ERROR);
        $inquiry->company = $details['company'] ?? null;
        $inquiry->category_name = $details['category_name'];
        $inquiry->quantity = $details['quantity'];
        $inquiry->message = $details['message'] ?? '';
        $inquiry->items = $details['items'] ?? [];
        $inquiry->has_attachment = $inquiry->attachment_path !== null;

        return $inquiry;
    }
}
