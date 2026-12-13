<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSiteSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_site_settings_and_public_branding(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $settings = $this->validSettings([
            'site_name' => 'Rutas del Mundo',
            'tagline' => 'Viajes a tu manera.',
            'logo_url' => 'https://cdn.example.test/logo.png',
            'contact_email' => 'hola@example.test',
            'contact_address' => 'Lima, Perú',
            'instagram_url' => 'https://instagram.com/rutas',
            'footer_text' => '© 2026 Rutas del Mundo',
            'seo_title' => 'Rutas del Mundo | Viajes',
            'seo_description' => 'Descubre nuevos destinos con Rutas del Mundo.',
            'primary_color' => '#112233',
            'accent_color' => '#dd2277',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Configuración del sitio')
            ->assertSee('Redes sociales')
            ->assertSee('data-admin-logo-preview', false)
            ->assertSee('data-preview-target="[data-admin-logo-preview]"', false);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $settings)
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'site_name' => 'Rutas del Mundo',
            'logo_url' => 'https://cdn.example.test/logo.png',
            'contact_email' => 'hola@example.test',
            'primary_color' => '#112233',
            'accent_color' => '#dd2277',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Rutas del Mundo | Viajes</title>', false)
            ->assertSee('RUTAS DEL MUNDO')
            ->assertSee('https://cdn.example.test/logo.png', false)
            ->assertSee('hola@example.test')
            ->assertSee('https://instagram.com/rutas', false)
            ->assertSee('© 2026 Rutas del Mundo')
            ->assertSee('--ink: #112233', false);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Lima, Perú');
    }

    public function test_admin_can_upload_and_remove_a_logo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('site/old-logo.png', 'old logo');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        SiteSetting::query()->create([
            'site_name' => 'Andeana',
            'logo_path' => 'site/old-logo.png',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $this->validSettings([
                'logo_file' => UploadedFile::fake()->create('new-logo.png', 1, 'image/png'),
            ]))
            ->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::query()->findOrFail(1);
        $this->assertNotNull($settings->logo_path);
        $this->assertNull($settings->logo_url);
        Storage::disk('public')->assertExists($settings->logo_path);
        Storage::disk('public')->assertMissing('site/old-logo.png');

        $logoUrl = Storage::disk('public')->url($settings->logo_path);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="icon" href="'.$logoUrl.'?v=', false)
            ->assertSee('<img class="brand-logo" src="'.$logoUrl.'" alt="">', false);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('<link rel="icon" href="'.$logoUrl.'?v=', false);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $this->validSettings([
                'remove_logo' => '1',
            ]))
            ->assertRedirect(route('admin.settings.edit'));

        $settings->refresh();
        $this->assertNull($settings->logo_path);
        $this->assertNull($settings->logo_url);
        Storage::disk('public')->assertMissing('site/old-logo.png');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="icon" href="'.asset('favicon.ico').'?v=', false);
    }

    public function test_admin_logo_is_independent_from_the_public_logo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('site/public-logo.png', 'public logo');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        SiteSetting::query()->create([
            'site_name' => 'Andeana',
            'logo_path' => 'site/public-logo.png',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $this->validSettings([
                'admin_logo_file' => UploadedFile::fake()->create('admin-logo.png', 1, 'image/png'),
            ]))
            ->assertRedirect(route('admin.settings.edit'));

        $settings = SiteSetting::query()->findOrFail(1);
        $this->assertSame('site/public-logo.png', $settings->logo_path);
        $this->assertNotNull($settings->admin_logo_path);
        $this->assertNull($settings->admin_logo_url);
        Storage::disk('public')->assertExists('site/public-logo.png');
        $adminLogoPath = $settings->admin_logo_path;
        Storage::disk('public')->assertExists($adminLogoPath);

        $publicLogoUrl = Storage::disk('public')->url('site/public-logo.png');
        $adminLogoUrl = Storage::disk('public')->url($adminLogoPath);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<img class="brand-logo" src="'.$publicLogoUrl.'" alt="">', false)
            ->assertDontSee($adminLogoUrl, false);

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Logo del administrador')
            ->assertSee('<img class="admin-brand-image" src="'.$adminLogoUrl.'" alt="">', false)
            ->assertSee($adminLogoUrl, false);

        $this->put(route('admin.settings.update'), $this->validSettings([
            'remove_admin_logo' => '1',
        ]))
            ->assertRedirect(route('admin.settings.edit'));

        $settings->refresh();
        $this->assertSame('site/public-logo.png', $settings->logo_path);
        $this->assertNull($settings->admin_logo_path);
        $this->assertNull($settings->admin_logo_url);
        Storage::disk('public')->assertExists('site/public-logo.png');
        Storage::disk('public')->assertMissing($adminLogoPath);

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('<img class="admin-brand-image" src="'.$publicLogoUrl.'" alt="">', false);

        $this->put(route('admin.settings.update'), $this->validSettings([
            'admin_logo_url' => 'https://cdn.example.test/admin-logo.png',
        ]))
            ->assertRedirect(route('admin.settings.edit'));

        $settings->refresh();
        $this->assertSame('site/public-logo.png', $settings->logo_path);
        $this->assertNull($settings->admin_logo_path);
        $this->assertSame('https://cdn.example.test/admin-logo.png', $settings->admin_logo_url);

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('<img class="admin-brand-image" src="https://cdn.example.test/admin-logo.png" alt="">', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<img class="brand-logo" src="'.$publicLogoUrl.'" alt="">', false)
            ->assertDontSee('https://cdn.example.test/admin-logo.png', false);
    }

    public function test_admin_login_page_displays_the_configured_logo_as_favicon(): void
    {
        SiteSetting::query()->create([
            'site_name' => 'Andeana',
            'logo_url' => 'https://cdn.example.test/public-logo.png',
            'admin_logo_url' => 'https://cdn.example.test/admin-logo.png',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<link rel="icon" href="https://cdn.example.test/admin-logo.png?v=', false)
            ->assertSee('<img class="admin-login-logo mt-6" src="https://cdn.example.test/admin-logo.png" alt="">', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="icon" href="https://cdn.example.test/public-logo.png?v=', false)
            ->assertSee('<img class="brand-logo" src="https://cdn.example.test/public-logo.png" alt="">', false);
    }

    public function test_site_settings_routes_are_restricted_to_administrators(): void
    {
        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);

        $this->actingAs($customer)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->put(route('admin.settings.update'), $this->validSettings())
            ->assertForbidden();
    }

    public function test_logo_and_social_links_only_accept_http_or_https_urls(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), $this->validSettings([
                'logo_url' => 'javascript:alert(1)',
                'admin_logo_url' => 'javascript:alert(1)',
                'instagram_url' => 'javascript:alert(1)',
                'primary_color' => 'red',
            ]))
            ->assertSessionHasErrors(['logo_url', 'admin_logo_url', 'instagram_url', 'primary_color']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validSettings(array $overrides = []): array
    {
        return array_merge([
            'site_name' => 'Andeana',
            'tagline' => 'Viajes que dejan huella.',
            'logo_url' => '',
            'admin_logo_url' => '',
            'contact_email' => '',
            'contact_phone' => '',
            'contact_address' => '',
            'instagram_url' => '',
            'facebook_url' => '',
            'tiktok_url' => '',
            'youtube_url' => '',
            'whatsapp_url' => '',
            'seo_title' => '',
            'seo_description' => '',
            'footer_text' => '',
            'primary_color' => '#35142b',
            'accent_color' => '#e00078',
        ], $overrides);
    }
}
