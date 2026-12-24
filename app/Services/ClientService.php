<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\ClientRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class ClientService
{
    public function listing(): array
    {
        $this->authorize();

        return ['clients' => app(ClientRepository::class)->paginate()];
    }

    public function edit(int $id): Client
    {
        $this->authorize();

        return app(ClientRepository::class)->findOrFail($id);
    }

    public function save(?int $id, array $input): array
    {
        $this->authorize();

        foreach (['name', 'specification'] as $field) {
            if (isset($input[$field]) && is_string($input[$field])) {
                $input[$field] = trim($input[$field]);
            }
        }

        $data = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'specification' => ['required', 'string', 'max:255'],
            'image' => [$id === null ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ])->validate();

        $newImagePath = null;
        if (isset($data['image'])) {
            $newImagePath = $data['image']->storePublicly('clients', 'public');
            if ($newImagePath === false) {
                throw new RuntimeException('Unable to store the client image.');
            }
            $data['image_path'] = $newImagePath;
        }
        unset($data['image']);

        $clients = app(ClientRepository::class);

        try {
            $oldImagePath = $clients->transaction(function () use ($clients, $id, $data): ?string {
                if ($id === null) {
                    $clients->create($data);

                    return null;
                }

                $client = $clients->findOrFail($id, true);
                $oldImagePath = isset($data['image_path']) ? $client->image_path : null;
                $clients->update($client, $data);

                return $oldImagePath;
            });
        } catch (Throwable $exception) {
            if ($newImagePath !== null && ! Storage::disk('public')->delete($newImagePath)) {
                Log::error('Failed to clean up client image after a save error.', ['path' => $newImagePath]);
            }

            throw $exception;
        }

        if ($oldImagePath !== null && ! Storage::disk('public')->delete($oldImagePath)) {
            Log::error('Failed to remove replaced client image.', ['path' => $oldImagePath]);

            return ['message' => 'Client saved, but the previous image could not be removed.', 'warning' => true];
        }

        return [
            'message' => $id === null ? 'Client created.' : 'Client updated.',
            'warning' => false,
        ];
    }

    public function delete(int $id): array
    {
        $this->authorize();
        $clients = app(ClientRepository::class);
        $client = $clients->findOrFail($id);
        $clients->delete($client);

        if (! Storage::disk('public')->delete($client->image_path)) {
            Log::error('Failed to remove deleted client image.', ['path' => $client->image_path]);

            return ['message' => 'Client deleted, but its image could not be removed.', 'warning' => true];
        }

        return ['message' => 'Client deleted.', 'warning' => false];
    }

    private function authorize(): void
    {
        if (! Auth::guard('admin')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['admin'], route('admin.login'));
        }
    }
}
