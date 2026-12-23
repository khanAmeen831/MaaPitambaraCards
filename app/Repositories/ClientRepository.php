<?php

namespace App\Repositories;

use App\Models\Client;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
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

    public function paginateInShuffledOrder(string $seed, int $perPage, int $currentPage, string $pageName): LengthAwarePaginator
    {
        $clients = Client::query()
            ->get()
            ->sortBy(fn (Client $client): string => hash('sha256', $seed.':'.$client->id))
            ->values();

        $lastPage = max(1, (int) ceil($clients->count() / $perPage));
        $currentPage = min(max($currentPage, 1), $lastPage);

        return new LengthAwarePaginator(
            $clients->forPage($currentPage, $perPage)->values(),
            $clients->count(),
            $perPage,
            $currentPage,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => $pageName,
            ],
        );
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
