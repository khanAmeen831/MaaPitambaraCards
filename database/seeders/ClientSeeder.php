<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        if (Client::query()->exists()) {
            return;
        }

        $samples = [
            ['name' => 'Sample Company', 'specification' => 'Corporate', 'image' => 'customer-sample-1.jpg'],
            ['name' => 'Sample School', 'specification' => 'Education', 'image' => 'customer-sample-2.jpg'],
            ['name' => 'Sample Hospital', 'specification' => 'Healthcare', 'image' => 'customer-sample-3.jpg'],
            ['name' => 'Sample Events', 'specification' => 'Events', 'image' => 'customer-sample-4.jpg'],
            ['name' => 'Sample Retail', 'specification' => 'Retail', 'image' => 'customer-sample-5.jpg'],
            ['name' => 'Sample Technology', 'specification' => 'Technology', 'image' => 'customer-sample-6.jpg'],
        ];

        $disk = Storage::disk('public');
        $storedPaths = [];

        try {
            $clients = [];
            foreach ($samples as $sample) {
                $source = public_path('customer/images/'.$sample['image']);
                if (! is_file($source)) {
                    throw new RuntimeException('Unable to find a sample client image: '.$source);
                }

                $imagePath = $disk->putFileAs('clients', new File($source), $sample['image']);
                if ($imagePath === false) {
                    throw new RuntimeException('Unable to store a sample client image.');
                }

                $storedPaths[] = $imagePath;
                $clients[] = [
                    'name' => $sample['name'],
                    'specification' => $sample['specification'],
                    'image_path' => $imagePath,
                ];
            }

            DB::transaction(function () use ($clients): void {
                foreach ($clients as $client) {
                    Client::create($client);
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                if (! $disk->delete($path)) {
                    Log::error('Failed to clean up a sample client image after seeding failed.', ['path' => $path]);
                }
            }

            throw $exception;
        }
    }
}
