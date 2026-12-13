<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use Database\Seeders\PeruTourismSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeruTourismSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_peru_seeder_publishes_peruvian_content_and_hides_international_examples(): void
    {
        $peruDestination = Destination::query()->create([
            'name' => 'Destino de prueba Perú',
            'slug' => 'destino-prueba-peru',
            'country' => 'Perú',
            'is_published' => true,
        ]);
        $internationalDestination = Destination::query()->create([
            'name' => 'Destino de prueba internacional',
            'slug' => 'destino-prueba-internacional',
            'country' => 'Suiza',
            'is_published' => true,
        ]);
        $peruPackage = Package::query()->create([
            'destination_id' => $peruDestination->id,
            'name' => 'Paquete de prueba Perú',
            'slug' => 'paquete-prueba-peru',
            'duration_days' => 3,
            'price' => 300,
            'is_published' => true,
        ]);
        $internationalPackage = Package::query()->create([
            'destination_id' => $internationalDestination->id,
            'name' => 'Paquete internacional de prueba',
            'slug' => 'paquete-prueba-internacional',
            'duration_days' => 3,
            'price' => 500,
            'is_published' => true,
        ]);

        $this->seed(PeruTourismSeeder::class);

        $this->assertDatabaseHas('destinations', [
            'slug' => 'lago-titicaca',
            'name' => 'Lago Titicaca',
            'country' => 'Perú',
            'is_published' => true,
        ]);
        $this->assertDatabaseHas('destinations', [
            'id' => $internationalDestination->id,
            'is_published' => false,
        ]);
        $this->assertDatabaseHas('packages', [
            'id' => $peruPackage->id,
            'is_published' => true,
        ]);
        $this->assertDatabaseHas('packages', [
            'id' => $internationalPackage->id,
            'is_published' => false,
        ]);

        $this->get(route('destinations.index'))
            ->assertOk()
            ->assertSee('Lago Titicaca')
            ->assertSee('El Perú te')
            ->assertSee('espera')
            ->assertDontSee('Destino de prueba internacional');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Descubre el Perú')
            ->assertDontSee('Paquete internacional de prueba');
    }
}
