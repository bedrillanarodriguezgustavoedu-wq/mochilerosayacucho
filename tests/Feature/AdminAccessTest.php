<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\HeroSlide;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_user_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_create_a_destination(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'name' => 'Patagonia',
            'slug' => 'patagonia',
            'country' => 'Argentina',
            'description' => 'Montañas y glaciares.',
            'starting_price' => '1200.00',
            'is_featured' => '1',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.destinations.index'));
        $this->assertDatabaseHas('destinations', [
            'slug' => 'patagonia',
            'country' => 'Argentina',
            'is_featured' => true,
            'is_published' => true,
        ]);
    }

    public function test_admin_can_manage_experiences(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)
            ->get(route('admin.experiences.create'))
            ->assertOk()
            ->assertSee('Agregar experiencia');
        $destination = Destination::query()->create([
            'name' => 'Patagonia',
            'slug' => 'patagonia',
            'country' => 'Argentina',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.experiences.store'), [
            'destination_id' => $destination->id,
            'name' => 'Caminata glaciar',
            'slug' => 'caminata-glaciar',
            'description' => 'Ruta guiada por el glaciar.',
            'duration_minutes' => 180,
            'price' => '75.00',
            'is_published' => '1',
        ]);

        $experience = Experience::query()->where('slug', 'caminata-glaciar')->firstOrFail();
        $response->assertRedirect(route('admin.experiences.index'));
        $this->assertSame($destination->id, $experience->destination_id);
        $this->assertTrue($experience->is_published);
        $this->get(route('admin.experiences.index'))
            ->assertOk()
            ->assertSee('Caminata glaciar');

        $this->put(route('admin.experiences.update', $experience), [
            'name' => 'Caminata glaciar avanzada',
            'slug' => 'caminata-glaciar-avanzada',
            'description' => 'Ruta extendida.',
            'duration_minutes' => 240,
            'price' => '95.00',
            'is_published' => '1',
        ])->assertRedirect(route('admin.experiences.index'));

        $this->assertDatabaseHas('experiences', [
            'id' => $experience->id,
            'slug' => 'caminata-glaciar-avanzada',
            'duration_minutes' => 240,
        ]);

        $this->delete(route('admin.experiences.destroy', $experience))
            ->assertRedirect(route('admin.experiences.index'));
        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }

    public function test_admin_can_create_a_testimonial_as_a_published_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)
            ->get(route('admin.testimonials.create'))
            ->assertOk()
            ->assertSee('Agregar testimonio');

        $response = $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'customer_name' => 'Ana Viajera',
            'customer_role' => 'Lima, Perú',
            'rating' => 5,
            'comment' => 'Una experiencia inolvidable.',
            'is_published' => '1',
            'is_featured' => '1',
        ]);

        $response->assertRedirect(route('admin.testimonials.index'));
        $this->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee('Ana Viajera');
        $this->assertDatabaseHas('testimonials', [
            'customer_name' => 'Ana Viajera',
            'rating' => 5,
            'is_published' => true,
            'is_featured' => true,
        ]);
    }

    public function test_admin_can_view_the_destination_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->get(route('admin.destinations.create'));

        $response->assertOk();
        $response->assertSee('Agregar destino');
        $response->assertSee('Guardar destino');
    }

    public function test_destination_form_suggests_peruvian_regions(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->get(route('admin.destinations.create'));

        $response->assertOk()
            ->assertSee('list="peru-regions"', false)
            ->assertSee('<option value="Ayacucho">', false)
            ->assertSee('<option value="Ucayali">', false);
    }

    public function test_admin_dashboard_and_package_form_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Panel de administración');
        $dashboard->assertSee('aria-current="page"', false);
        $dashboard->assertSee('--admin-primary:', false);
        $dashboard->assertSee('--admin-accent:', false);
        $dashboard->assertSee(route('admin.destinations.create'), false);
        $dashboard->assertSee(route('admin.packages.create'), false);
        $dashboard->assertSee('Aún no tienes reservas');

        $packageForm = $this->get(route('admin.packages.create'));
        $packageForm->assertOk();
        $packageForm->assertSee('Guardar paquete');
        $packageForm->assertSee('O usar imagen de la tarjeta (URL)');
        $packageForm->assertSee('Subir imagen desde tu equipo');
        $packageForm->assertSee('Reservas por WhatsApp');
        $packageForm->assertSee('WhatsApp del guía');
        $packageForm->assertSee('Mensaje de reserva');
        $packageForm->assertSee('Publicado en el sitio');

        $package = Package::query()->create([
            'name' => 'Ruta andina',
            'slug' => 'ruta-andina',
            'duration_days' => 5,
            'price' => 400,
            'featured_image' => 'https://example.test/ruta-andina.jpg',
            'is_published' => true,
        ]);

        $packageList = $this->get(route('admin.packages.index'));
        $packageList->assertOk();
        $packageList->assertSee('Viajes de la portada');
        $packageList->assertSee('https://example.test/ruta-andina.jpg');
        $packageList->assertSee(route('admin.packages.edit', $package), false);

        $packageForm = $this->get(route('admin.packages.edit', $package));
        $packageForm->assertOk();
        $packageForm->assertSee('Vista previa de la imagen');
        $packageForm->assertSee('https://example.test/ruta-andina.jpg');
    }

    public function test_admin_can_upload_a_package_card_image_and_display_it_on_the_package_page(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Ruta andina',
            'slug' => 'ruta-andina',
            'duration_days' => 5,
            'price' => '400.00',
            'is_published' => '1',
            'image_file' => UploadedFile::fake()->create('ruta-andina.png', 1, 'image/png'),
        ]);

        $response->assertRedirect(route('admin.packages.index'))
            ->assertSessionHasNoErrors();
        $package = Package::query()->where('slug', 'ruta-andina')->firstOrFail();
        $this->assertNotNull($package->image_path);
        $this->assertNull($package->featured_image);
        Storage::disk('public')->assertExists($package->image_path);

        $this->get(route('packages.show', ['package' => $package->slug]))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($package->image_path), false);
    }

    public function test_admin_can_replace_a_package_upload_with_a_url_and_remove_the_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('packages/old-package.png', 'old image');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $package = Package::query()->create([
            'name' => 'Ruta andina',
            'slug' => 'ruta-andina',
            'duration_days' => 5,
            'price' => 400,
            'image_path' => 'packages/old-package.png',
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.packages.update', $package), [
            'name' => 'Ruta andina',
            'slug' => 'ruta-andina',
            'duration_days' => 5,
            'price' => '400.00',
            'featured_image' => 'https://example.test/ruta-andina.jpg',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.packages.index'));
        $this->assertDatabaseHas('packages', [
            'id' => $package->id,
            'featured_image' => 'https://example.test/ruta-andina.jpg',
            'image_path' => null,
        ]);
        Storage::disk('public')->assertMissing('packages/old-package.png');
    }

    public function test_admin_cannot_upload_a_non_image_as_a_package_card_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->from(route('admin.packages.create'))
            ->post(route('admin.packages.store'), [
                'name' => 'Archivo inválido',
                'slug' => 'archivo-invalido',
                'duration_days' => 5,
                'price' => '400.00',
                'image_file' => UploadedFile::fake()->create('archivo.txt', 1, 'text/plain'),
            ]);

        $response->assertSessionHasErrors('image_file');
        $this->assertDatabaseMissing('packages', ['slug' => 'archivo-invalido']);
    }

    public function test_admin_can_configure_a_package_whatsapp_number_and_custom_message(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Vilcashuaman',
            'slug' => 'vilcashuaman',
            'duration_days' => 1,
            'price' => '190.27',
            'whatsapp_phone' => '+51 999 123 456',
            'whatsapp_message' => 'Hola, quiero reservar {viaje}.',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.packages.index'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('packages', [
            'slug' => 'vilcashuaman',
            'whatsapp_phone' => '51999123456',
            'whatsapp_message' => 'Hola, quiero reservar {viaje}.',
        ]);
    }

    public function test_admin_cannot_save_a_package_with_an_invalid_whatsapp_phone(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->from(route('admin.packages.create'))
            ->post(route('admin.packages.store'), [
                'name' => 'Viaje de prueba',
                'slug' => 'viaje-de-prueba',
                'duration_days' => 1,
                'price' => '100',
                'whatsapp_phone' => 'numero-invalido',
            ]);

        $response->assertSessionHasErrors('whatsapp_phone');
        $this->assertDatabaseMissing('packages', ['slug' => 'viaje-de-prueba']);
    }

    public function test_package_form_only_offers_published_destinations(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        Destination::query()->create([
            'name' => 'Lago Titicaca',
            'slug' => 'lago-titicaca',
            'country' => 'Perú',
            'is_published' => true,
        ]);
        Destination::query()->create([
            'name' => 'Destino internacional oculto',
            'slug' => 'destino-internacional-oculto',
            'country' => 'Suiza',
            'is_published' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.packages.create'));

        $response->assertOk();
        $response->assertSee('Lago Titicaca');
        $response->assertDontSee('Destino internacional oculto');
    }

    public function test_admin_dashboard_translates_recent_reservation_statuses(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $package = Package::query()->create([
            'name' => 'Ruta andina',
            'slug' => 'ruta-andina',
            'duration_days' => 5,
            'price' => 400,
        ]);
        Reservation::query()->create([
            'package_id' => $package->id,
            'customer_name' => 'Ana Viajera',
            'customer_email' => 'ana@example.test',
            'customer_phone' => '+1 555 0100',
            'travel_date' => '2027-01-15',
            'travelers' => 2,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Ana Viajera');
        $response->assertSee('Ruta andina');
        $response->assertSee('Pendiente');
    }

    public function test_admin_can_create_and_publish_a_hero_banner(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)
            ->get(route('admin.hero-slides.create'))
            ->assertOk()
            ->assertSee('Agregar banner')
            ->assertSee('Subir imagen desde tu equipo');

        $response = $this->post(route('admin.hero-slides.store'), [
            'eyebrow' => 'Viajes pensados para ti',
            'title' => 'Descubre Perú',
            'subtitle' => 'Una aventura inolvidable.',
            'button_text' => 'Ver destinos',
            'button_url' => '#destinos',
            'image_url' => 'https://example.com/banner.jpg',
            'sort_order' => 2,
            'is_published' => '1',
            'show_overlay_text' => '1',
            'show_featured_card' => '1',
        ]);

        $slide = HeroSlide::query()->where('title', 'Descubre Perú')->firstOrFail();
        $response->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'title' => 'Descubre Perú',
            'sort_order' => 2,
            'is_published' => true,
            'show_overlay_text' => true,
            'show_featured_card' => true,
        ]);
    }

    public function test_admin_can_upload_a_hero_banner_image_and_show_it_on_homepage(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Banner subido',
            'sort_order' => 1,
            'is_published' => '1',
            'show_overlay_text' => '1',
            'image_file' => UploadedFile::fake()->create('banner.png', 1, 'image/png'),
        ]);

        $response->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasNoErrors();
        $slide = HeroSlide::query()->where('title', 'Banner subido')->firstOrFail();
        $this->assertNotNull($slide->image_path);
        $this->assertSame('', $slide->image_url);
        Storage::disk('public')->assertExists($slide->image_path);

        $imagePath = $slide->image_path;
        $this->actingAs($admin)
            ->put(route('admin.hero-slides.update', $slide), [
                'title' => 'Banner subido editado',
                'sort_order' => 1,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasNoErrors();
        $slide->refresh();
        $this->assertSame($imagePath, $slide->image_path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($slide->image_path), false)
            ->assertSee('Banner subido editado');
    }

    public function test_admin_can_replace_an_uploaded_banner_with_a_url_and_remove_the_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero-slides/old-banner.png', 'old banner');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $slide = HeroSlide::query()->create([
            'title' => 'Banner existente',
            'image_path' => 'hero-slides/old-banner.png',
            'image_url' => 'https://example.com/old-banner.jpg',
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.hero-slides.update', $slide), [
            'title' => 'Banner actualizado',
            'sort_order' => 1,
            'image_url' => 'https://example.com/banner-nuevo.jpg',
        ]);

        $response->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'image_path' => null,
            'image_url' => 'https://example.com/banner-nuevo.jpg',
        ]);
        Storage::disk('public')->assertMissing('hero-slides/old-banner.png');
    }

    public function test_deleting_a_hero_banner_removes_its_uploaded_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero-slides/banner-to-delete.png', 'banner');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $slide = HeroSlide::query()->create([
            'title' => 'Banner por eliminar',
            'image_url' => '',
            'image_path' => 'hero-slides/banner-to-delete.png',
            'sort_order' => 1,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.hero-slides.destroy', $slide));

        $response->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing('hero-slides/banner-to-delete.png');
    }

    public function test_admin_cannot_upload_a_non_image_as_a_hero_banner(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)
            ->from(route('admin.hero-slides.create'))
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Archivo inválido',
                'sort_order' => 1,
                'image_file' => UploadedFile::fake()->create('not-an-image.txt', 1, 'text/plain'),
            ]);

        $response->assertSessionHasErrors('image_file');
        $this->assertDatabaseMissing('hero_slides', ['title' => 'Archivo inválido']);
        Storage::disk('public')->assertDirectoryEmpty('hero-slides');
    }

    public function test_admin_can_search_banners_by_title(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        HeroSlide::query()->create([
            'title' => 'Aventura en Cusco',
            'image_url' => 'https://example.com/cusco.jpg',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        HeroSlide::query()->create([
            'title' => 'Playas del Caribe',
            'image_url' => 'https://example.com/caribe.jpg',
            'sort_order' => 2,
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.hero-slides.index', ['buscar' => 'Cusco']));

        $response->assertOk();
        $response->assertSee('Aventura en Cusco');
        $response->assertDontSee('Playas del Caribe');
        $response->assertSee(route('home', ['banner' => HeroSlide::query()->where('title', 'Aventura en Cusco')->value('id')]).'#inicio', false);
    }

    public function test_admin_can_update_reservation_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $package = Package::query()->create([
            'name' => 'Viaje de prueba',
            'slug' => 'viaje-de-prueba',
            'duration_days' => 3,
            'price' => 250,
        ]);
        $reservation = Reservation::query()->create([
            'package_id' => $package->id,
            'customer_name' => 'Cliente de prueba',
            'customer_email' => 'cliente@example.test',
            'customer_phone' => '+1 555 0100',
            'travel_date' => '2027-01-15',
            'travelers' => 1,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.reservations.update', $reservation), [
            'status' => 'confirmed',
        ]);

        $response->assertRedirect(route('admin.reservations.index'));
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_mark_a_contact_message_as_replied(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $message = ContactMessage::query()->create([
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.test',
            'message' => 'Necesito más información.',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.messages.update', $message), [
            'status' => 'replied',
        ]);

        $response->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => 'replied',
        ]);
        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_admin_login_authenticates_an_active_admin(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'secure-password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'secure-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
