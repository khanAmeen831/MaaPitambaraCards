<?php

namespace App\Repositories;

use App\Models\Client;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ClientRepository
{
    public function all(): Collection
    {
        return Client::query()->orderBy('id')->get();
    }

    public function paginate(): LengthAwarePaginator
    {
        return Client::query()->orderBy('id')->paginate(10);
    }

    public function latestForShowcase(): Collection
    {
        return Client::query()
            ->latest()
            ->orderByDesc('id')
            ->limit(8)
            ->get()
            ->shuffle();
    }

    public function findOrFail(int $id, bool $lock = false): Client
    {
        return Client::query()
            ->when($lock, fn ($query) => $query->lockForUpdate())
            ->findOrFail($id);
    }

    public function create(array $attributes): Client
    {
        return Client::create($attributes);
    }

    public function update(Client $client, array $attributes): void
    {
        $client->update($attributes);
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }

    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback, 3);
    }
}
