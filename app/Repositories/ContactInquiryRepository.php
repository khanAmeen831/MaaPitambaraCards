<?php

namespace App\Repositories;

use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use stdClass;

class ContactInquiryRepository
{
    public function unreadCount(): int
    {
        return DB::table('customer_enquiries')
            ->where('type', 'contact')
            ->where('is_read', false)
            ->count();
    }

    public function paginate(string $search = '', bool $unreadOnly = false): LengthAwarePaginator
    {
        $search = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim($search));
        $pattern = "%{$search}%";

        return DB::table('customer_enquiries')
            ->where('type', 'contact')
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
            ->through(static function (stdClass $inquiry): stdClass {
                $details = json_decode($inquiry->details, true, flags: JSON_THROW_ON_ERROR);
                $inquiry->message = $details['message'];

                return $inquiry;
            });
    }

    public function markAsRead(int $id): bool
    {
        $inquiryExists = DB::table('customer_enquiries')
            ->where('id', $id)
            ->where('type', 'contact')
            ->exists();

        if (! $inquiryExists) {
            return false;
        }

        DB::table('customer_enquiries')
            ->where('id', $id)
            ->where('type', 'contact')
            ->update([
                'is_read' => true,
                'updated_at' => now(),
            ]);

        return true;
    }
}
