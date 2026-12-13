<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\HeroSlide;
use App\Models\Package;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;

class PeruTourismSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Destination::query()->firstOrCreate(
            ['slug' => 'peru'],
            [
                'name' => 'Los Andes eternos',
                'country' => 'Perú',
                'region' => 'Cusco',
                'short_description' => 'Montañas, historia y cultura andina.',
                'featured_image' => 'https://images.unsplash.com/photo-1526392060635-9d6019884377?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        Destination::query()->firstOrCreate(
            ['slug' => 'lago-titicaca'],
            [
                'name' => 'Lago Titicaca',
                'country' => 'Perú',
                'region' => 'Puno',
                'short_description' => 'Conoce las islas, paisajes y tradiciones de Puno.',
                'description' => 'Descubre el Lago Titicaca y las comunidades que mantienen vivas las tradiciones de Puno.',
                'is_featured' => true,
                'is_published' => true,
            ],
        );

        Destination::query()
            ->where('country', '!=', 'Perú')
            ->where('is_published', true)
            ->update(['is_published' => false]);

        $peruvianDestinationIds = Destination::query()
            ->where('country', 'Perú')
            ->pluck('id');

        Package::query()
            ->where('is_published', true)
            ->where(function (Builder $query) use ($peruvianDestinationIds): void {
                $query->whereNotIn('destination_id', $peruvianDestinationIds)
                    ->orWhereNull('destination_id');
            })
            ->update(['is_published' => false]);

        HeroSlide::query()
            ->where('title', "Viaja lejos.\nSiéntete acompañado.")
            ->update([
                'eyebrow' => 'Turismo por el Perú',
                'title' => "Descubre el Perú.\nViaja con nosotros.",
                'subtitle' => 'Explora paisajes, historia y cultura local en rutas diseñadas para conocer el Perú.',
            ]);
    }
}
