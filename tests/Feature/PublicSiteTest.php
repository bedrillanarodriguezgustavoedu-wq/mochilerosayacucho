<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Experience;
use App\Models\HeroSlide;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_only_shows_published_database_content(): void
    {
        $publishedPackage = Package::query()->create([
            'name' => 'Andes eternos',
            'slug' => 'andes-eternos',
            'summary' => 'Una aventura entre montañas.',
            'duration_days' => 7,
            'price' => 950,
            'max_travelers' => 12,
            'is_published' => true,
        ]);
        Package::query()->create([
            'name' => 'Paquete en borrador',
            'slug' => 'paquete-en-borrador',
            'duration_days' => 4,
            'price' => 500,
            'is_published' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Una selección de nuestros últimos viajes');
        $response->assertSee('Descubre experiencias únicas en el corazón del Imperio Inca.');
        $response->assertSee('Andes eternos');
        $response->assertSee('Una aventura entre montañas.');
        $response->assertSee('Hasta 12 personas');
        $response->assertDontSee('$950.00');
        $response->assertDontSee('Paquete en borrador');
        $response->assertDontSee('Galería de destinos');
        $response->assertDontSee('Postales para tu próxima');
        $response->assertDontSee('Escápate a lo');
        $response->assertDontSee('Tu viaje, paso');
        $response->assertDontSee('id="booking-title"', false);
        $response->assertDontSee('id="contact-title"', false);
        $response->assertDontSee('id="reservation-estimate"', false);
        $response->assertSee('id="hero-trip-card"', false);
        $response->assertSee(route('packages.show', ['package' => 'andes-eternos']), false);
        $response->assertSee(route('reservations.create', ['paquete' => $publishedPackage->id]), false);
        $response->assertSee('Enlaces rápidos');
        $response->assertSee('Tours populares');
        $response->assertSee('VISA');
        $response->assertSee('Yape');
        $response->assertSee('plin');
        $response->assertSee('Código de Conducta ESNNA');
    }

    public function test_homepage_shows_only_published_experiences_and_testimonials(): void
    {
        Experience::query()->create([
            'name' => 'Paseo por los Andes',
            'slug' => 'paseo-por-los-andes',
            'description' => 'Una ruta con guías locales.',
            'is_published' => true,
        ]);
        Experience::query()->create([
            'name' => 'Experiencia en borrador',
            'slug' => 'experiencia-en-borrador',
            'is_published' => false,
        ]);
        Testimonial::query()->create([
            'customer_name' => 'María Viajera',
            'rating' => 5,
            'comment' => 'Un viaje maravilloso.',
            'is_published' => true,
        ]);
        Testimonial::query()->create([
            'customer_name' => 'Testimonio privado',
            'rating' => 4,
            'comment' => 'Este comentario aún no debe mostrarse.',
            'is_published' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Paseo por los Andes');
        $response->assertSee('María Viajera');
        $response->assertDontSee('Experiencia en borrador');
        $response->assertDontSee('Testimonio privado');
    }

    public function test_homepage_keeps_testimonials_navigation_target_when_no_reviews_exist(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('id="testimonios"', false);
        $response->assertSee('Pronto compartiremos aquí las experiencias de nuestros viajeros.');
    }

    public function test_homepage_renders_latest_trips_and_faq_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('>Inicio</a>', false);
        $response->assertSee('>Nosotros</a>', false);
        $response->assertSee('>Iniciar sesión</a>', false);
        $response->assertDontSee('Destinos</a>');
        $response->assertDontSee('Paquetes</a>');
        $response->assertDontSee('Experiencias</a>');
        $response->assertDontSee('Contacto</a>');
        $response->assertDontSee('Cotiza tu viaje');
        $response->assertSee('id="latest-trips-title"', false);
        $response->assertSee('id="preguntas"', false);
        $response->assertDontSee('id="como-funciona"', false);
        $response->assertSee('¿La solicitud confirma mi reserva?');
        $response->assertSee(route('customer.login'), false);
        $response->assertSee('Iniciar sesión');
    }

    public function test_homepage_shows_six_most_recent_packages_and_keeps_older_featured_package(): void
    {
        $featuredPackage = Package::query()->create([
            'name' => 'Paquete destacado antiguo',
            'slug' => 'paquete-destacado-antiguo',
            'duration_days' => 8,
            'price' => 800,
            'is_featured' => true,
            'is_published' => true,
        ]);
        $featuredPackage->forceFill(['created_at' => now()->subDays(30)])->save();

        foreach (range(1, 7) as $number) {
            Package::query()->create([
                'name' => 'Viaje '.$number,
                'slug' => 'viaje-'.$number,
                'duration_days' => 3,
                'price' => 300,
                'is_published' => true,
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Paquete destacado antiguo');
        $response->assertSee(route('packages.show', ['package' => $featuredPackage->slug]), false);
        $response->assertDontSee('$800 USD');
        $response->assertDontSee('Viaje 1');
        foreach (range(2, 7) as $number) {
            $response->assertSee('Viaje '.$number);
        }
        $this->assertSame(6, substr_count($response->getContent(), 'class="latest-trip-card"'));
    }

    public function test_homepage_can_open_a_selected_published_hero_banner_first(): void
    {
        $selectedSlide = HeroSlide::query()->create([
            'title' => 'Aventura seleccionada',
            'image_url' => 'https://example.com/aventura.jpg',
            'sort_order' => 9,
            'is_published' => true,
            'show_overlay_text' => true,
        ]);

        $response = $this->get(route('home', ['banner' => $selectedSlide->id]));

        $response->assertOk();
        $response->assertSee('hero-copy-slide is-active', false);
        $response->assertSee('Aventura seleccionada');
    }

    public function test_published_destinations_list_and_detail_only_show_published_content(): void
    {
        $destination = Destination::query()->create([
            'name' => 'Valle Sagrado',
            'slug' => 'valle-sagrado',
            'country' => 'Perú',
            'region' => 'Cusco',
            'short_description' => 'Montañas, historia y cultura viva.',
            'description' => 'Descubre las rutas del Valle Sagrado.',
            'starting_price' => 500,
            'is_published' => true,
        ]);
        $draftDestination = Destination::query()->create([
            'name' => 'Destino privado',
            'slug' => 'destino-privado',
            'country' => 'Perú',
            'is_published' => false,
        ]);
        $package = Package::query()->create([
            'destination_id' => $destination->id,
            'name' => 'Ruta del Valle',
            'slug' => 'ruta-del-valle',
            'duration_days' => 5,
            'price' => 650,
            'is_published' => true,
        ]);
        Package::query()->create([
            'destination_id' => $destination->id,
            'name' => 'Paquete en borrador',
            'slug' => 'paquete-en-borrador',
            'duration_days' => 3,
            'price' => 400,
            'is_published' => false,
        ]);

        $catalog = $this->get(route('destinations.index'));
        $catalog->assertOk();
        $catalog->assertSee('Valle Sagrado');
        $catalog->assertSee('1 paquete');
        $catalog->assertDontSee('Destino privado');
        $catalog->assertSee(route('destinations.show', ['destination' => $destination->slug]), false);

        $detail = $this->get(route('destinations.show', ['destination' => $destination->slug]));
        $detail->assertOk();
        $detail->assertSee('Descubre las rutas del Valle Sagrado.');
        $detail->assertSee('Ruta del Valle');
        $detail->assertDontSee('Paquete en borrador');
        $detail->assertSee(route('packages.show', ['package' => $package->slug]), false);

        $this->get(route('destinations.show', ['destination' => $draftDestination->slug]))
            ->assertNotFound();
    }

    public function test_destination_detail_has_a_contact_path_when_it_has_no_published_packages(): void
    {
        $destination = Destination::query()->create([
            'name' => 'Costa tranquila',
            'slug' => 'costa-tranquila',
            'country' => 'Perú',
            'is_published' => true,
        ]);

        $response = $this->get(route('destinations.show', ['destination' => $destination->slug]));

        $response->assertOk();
        $response->assertSee('Aún no hay paquetes publicados para este destino.');
        $response->assertSee(route('contact'), false);
    }

    public function test_reservation_page_lists_all_published_packages_and_prefills_the_selected_package(): void
    {
        foreach (range(1, 7) as $number) {
            $package = Package::query()->create([
                'name' => 'Paquete '.$number,
                'slug' => 'paquete-'.$number,
                'duration_days' => 3,
                'price' => 300,
                'is_published' => true,
            ]);
        }

        Package::query()->create([
            'name' => 'Paquete en borrador',
            'slug' => 'paquete-en-borrador-reserva',
            'duration_days' => 3,
            'price' => 300,
            'is_published' => false,
        ]);

        $response = $this->get(route('reservations.create', ['paquete' => $package->id]));

        $response->assertOk();
        $response->assertSee('Solicita una');
        $response->assertSee(route('reservations.store'), false);
        $response->assertSee('Paquete 1');
        $response->assertDontSee('Paquete en borrador');
        $this->assertMatchesRegularExpression(
            '/<option value="'.$package->id.'"[^>]*selected/',
            (string) $response->getContent(),
        );
        $response->assertSee('id="reservation-estimate"', false);
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="reservation-estimate"', false);
    }

    public function test_published_packages_have_catalog_and_detail_pages_while_drafts_stay_hidden(): void
    {
        $package = Package::query()->create([
            'name' => 'Ruta secreta',
            'slug' => 'ruta-secreta',
            'summary' => 'Un viaje para descubrir.',
            'description' => 'Detalles de la ruta.',
            'duration_days' => 4,
            'price' => 620,
            'is_published' => true,
        ]);
        $draft = Package::query()->create([
            'name' => 'Paquete privado',
            'slug' => 'paquete-privado',
            'duration_days' => 2,
            'price' => 300,
            'is_published' => false,
        ]);

        $catalog = $this->get(route('packages.index'));
        $catalog->assertOk();
        $catalog->assertSee('Ruta secreta');
        $catalog->assertDontSee('Paquete privado');
        $catalog->assertSee(route('packages.show', ['package' => $package->slug]), false);
        $detail = $this->get(route('packages.show', ['package' => $package->slug]));
        $detail->assertOk();
        $detail->assertSee('Detalles de la ruta.');
        $detail->assertSee(route('reservations.create', ['paquete' => $package->id]), false);

        $this->get(route('packages.show', ['package' => $draft->slug]))
            ->assertNotFound();
    }

    public function test_package_reservation_opens_guide_whatsapp_with_the_package_specific_message(): void
    {
        $package = Package::query()->create([
            'name' => 'Vilcashuaman',
            'slug' => 'vilcashuaman',
            'duration_days' => 1,
            'price' => 190.27,
            'whatsapp_phone' => '51999123456',
            'whatsapp_message' => 'Hola, quiero reservar {viaje}.',
            'is_published' => true,
        ]);
        $whatsappUrl = 'https://wa.me/51999123456?text=Hola%2C%20quiero%20reservar%20Vilcashuaman.';

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.$whatsappUrl.'"', false)
            ->assertSee('Reservar por WhatsApp');

        $this->get(route('packages.index'))
            ->assertOk()
            ->assertSee('href="'.$whatsappUrl.'"', false);

        $this->get(route('packages.show', ['package' => $package->slug]))
            ->assertOk()
            ->assertSee('href="'.$whatsappUrl.'"', false);
    }

    public function test_package_reservation_uses_the_general_whatsapp_url_when_guide_number_is_empty(): void
    {
        SiteSetting::query()->create([
            'site_name' => 'Club Mochileros',
            'whatsapp_url' => 'https://wa.me/51987654321',
        ]);
        $package = Package::query()->create([
            'name' => 'Cascada de Rurugua',
            'slug' => 'cascada-de-rurugua',
            'duration_days' => 1,
            'price' => 80,
            'is_published' => true,
        ]);

        $this->get(route('packages.show', ['package' => $package->slug]))
            ->assertOk()
            ->assertSee('href="https://wa.me/51987654321?text=Quiero%20hacer%20una%20reserva%20de%20viaje%3A%20Cascada%20de%20Rurugua."', false);
    }

    public function test_published_experiences_have_catalog_and_detail_pages_while_drafts_stay_hidden(): void
    {
        $experience = Experience::query()->create([
            'name' => 'Paseo por el valle',
            'slug' => 'paseo-por-el-valle',
            'description' => 'Una caminata guiada.',
            'duration_minutes' => 180,
            'price' => 45,
            'is_published' => true,
        ]);
        $draft = Experience::query()->create([
            'name' => 'Experiencia privada',
            'slug' => 'experiencia-privada',
            'is_published' => false,
        ]);

        $catalog = $this->get(route('experiences.index'));
        $catalog->assertOk();
        $catalog->assertSee('Paseo por el valle');
        $catalog->assertDontSee('Experiencia privada');
        $catalog->assertSee(route('experiences.show', ['experience' => $experience->slug]), false);

        $detail = $this->get(route('experiences.show', ['experience' => $experience->slug]));
        $detail->assertOk();
        $detail->assertSee('Una caminata guiada.');

        $this->get(route('experiences.show', ['experience' => $draft->slug]))
            ->assertNotFound();
    }

    public function test_about_and_contact_pages_render_and_contact_form_returns_to_contact_page(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Aventura para descubrir')
            ->assertSee('Quiénes')
            ->assertSee('Somos una agencia de turismo en Ayacucho con tres años de trayectoria')
            ->assertSee('Misión')
            ->assertSee('Visión')
            ->assertSee('sin dejar rastro ni ensuciar')
            ->assertSee('impacto positivo y sostenible en las economías locales')
            ->assertSee(asset('img/JOSE.jpeg'), false)
            ->assertSee(asset('img/TENGOHAMBRE.jpeg'), false)
            ->assertSee(asset('img/WhatsApp%20Image%202026-11-25%20at%2011.02.03%20AM.jpeg'), false)
            ->assertSee(route('packages.index'), false)
            ->assertSee(route('contact'), false);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Lo planeamos')
            ->assertSee('contigo.')
            ->assertSee('action="'.route('contact-page.store').'"', false);

        $response = $this->post(route('contact-page.store'), [
            'name' => 'Lucía Viajera',
            'email' => 'lucia@example.test',
            'message' => 'Quiero planear un viaje.',
        ]);

        $response->assertRedirect(route('contact'));
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'lucia@example.test',
            'status' => 'new',
        ]);
    }

    public function test_unknown_page_uses_the_branded_not_found_page(): void
    {
        $response = $this->get('/pagina-inexistente');

        $response->assertNotFound();
        $response->assertSee('No encontramos');
        $response->assertSee('Explorar paquetes');
        $response->assertSee('<meta name="robots" content="noindex,follow">', false);
    }

    public function test_package_details_escape_admin_content_in_html_and_metadata(): void
    {
        $package = Package::query()->create([
            'name' => 'Ruta <script>alert("x")</script>',
            'slug' => 'ruta-segura',
            'duration_days' => 3,
            'price' => 300,
            'is_published' => true,
        ]);

        $response = $this->get(route('packages.show', ['package' => $package->slug]));

        $response->assertOk();
        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert("x")</script>', false);
    }

    public function test_public_reservation_is_saved_as_pending_with_a_total(): void
    {
        $package = Package::query()->create([
            'name' => 'Ruta andina',
            'slug' => 'ruta-andina',
            'duration_days' => 5,
            'price' => 400,
            'is_published' => true,
        ]);

        $response = $this->post(route('reservations.store'), [
            'package_id' => $package->id,
            'customer_name' => 'Ana Pérez',
            'customer_email' => 'ana@example.test',
            'customer_phone' => '+1 555 0100',
            'travel_date' => '2027-01-15',
            'travelers' => 2,
            'notes' => 'Vegetarian meals, please.',
        ]);

        $response->assertRedirect(route('reservations.create', ['paquete' => $package->id]));
        $this->assertDatabaseHas('reservations', [
            'package_id' => $package->id,
            'customer_email' => 'ana@example.test',
            'travelers' => 2,
            'status' => 'pending',
            'total_amount' => '800.00',
        ]);
    }

    public function test_contact_message_is_saved_and_returns_to_the_contact_page(): void
    {
        $response = $this->post(route('contact-messages.store'), [
            'name' => 'Luis García',
            'email' => 'luis@example.test',
            'phone' => '',
            'subject' => 'Consulta de viaje',
            'message' => 'Quiero conocer más sobre sus destinos.',
        ]);

        $response->assertRedirect(route('contact'));
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'luis@example.test',
            'status' => 'new',
        ]);
    }

    public function test_unpublished_package_cannot_be_reserved(): void
    {
        $package = Package::query()->create([
            'name' => 'Paquete oculto',
            'slug' => 'paquete-oculto',
            'duration_days' => 3,
            'price' => 300,
            'is_published' => false,
        ]);

        $response = $this->from(route('reservations.create'))->post(route('reservations.store'), [
            'package_id' => $package->id,
            'customer_name' => 'Ana Pérez',
            'customer_email' => 'ana@example.test',
            'customer_phone' => '+1 555 0100',
            'travel_date' => '2027-01-15',
            'travelers' => 1,
        ]);

        $response->assertRedirect(route('reservations.create'));
        $response->assertSessionHasErrors('package_id');
        $this->assertDatabaseCount('reservations', 0);
    }
}
