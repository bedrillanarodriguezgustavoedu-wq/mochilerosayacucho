<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = config('app.admin.email');
        $adminPassword = config('app.admin.password');

        if (! $adminEmail || ! $adminPassword) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in the environment before seeding the administrator.');
        }

        User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => config('app.admin.name'),
                'password' => $adminPassword,
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $this->call(PeruTourismSeeder::class);

        Experience::query()->firstOrCreate(
            ['slug' => 'caminata-andina'],
            [
                'destination_id' => Destination::query()->where('slug', 'peru')->value('id'),
                'name' => 'Caminata andina',
                'description' => 'Recorre senderos de montaña junto a guías locales y descubre la cultura de los Andes.',
                'duration_minutes' => 240,
                'price' => 85,
                'featured_image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85',
                'is_featured' => true,
                'is_published' => true,
            ],
        );
    }
}
