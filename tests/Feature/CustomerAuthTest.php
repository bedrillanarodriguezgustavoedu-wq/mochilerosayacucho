<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class CustomerAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_login_page_shows_admin_and_google_access_together(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
        ]);

        $response = $this->get(route('customer.login'));

        $response->assertOk();
        $response->assertSee(route('admin.login.store'), false);
        $response->assertSee(route('customer.google.redirect'), false);
        $response->assertSee('Administración');
        $response->assertSee('Clientes');
        $response->assertSee('Continuar con Google');
    }

    public function test_admin_login_page_also_shows_customer_google_access(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
        ]);

        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee(route('admin.login.store'), false);
        $response->assertSee(route('customer.google.redirect'), false);
        $response->assertSee('Continuar con Google');
    }

    public function test_customer_login_page_explains_when_google_oauth_is_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
            'services.google.redirect' => null,
        ]);

        $response = $this->get(route('customer.login'));

        $response->assertOk();
        $response->assertSee('El inicio de sesión con Google todavía no está configurado.');
        $response->assertDontSee(route('customer.google.redirect'), false);
    }

    public function test_google_redirect_starts_the_customer_oauth_flow(): void
    {
        $this->configureGoogleOAuth();
        Socialite::fake('google');

        $response = $this->get(route('customer.google.redirect'));

        $response->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_google_callback_creates_and_authenticates_a_verified_customer(): void
    {
        $this->configureGoogleOAuth();
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-customer-123',
            'name' => 'Cliente Google',
            'email' => 'cliente@example.test',
            'email_verified' => true,
        ]));

        $response = $this->get(route('customer.google.callback'));

        $customer = User::query()->where('email', 'cliente@example.test')->firstOrFail();
        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($customer);
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'google_id' => 'google-customer-123',
            'role' => 'customer',
            'is_active' => true,
        ]);
        $this->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Cliente Google');
    }

    public function test_google_callback_rejects_an_unverified_email(): void
    {
        $this->configureGoogleOAuth();
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-unverified-123',
            'name' => 'Cuenta sin verificar',
            'email' => 'sin-verificar@example.test',
            'email_verified' => false,
        ]));

        $response = $this->get(route('customer.google.callback'));

        $response->assertRedirect(route('customer.login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sin-verificar@example.test']);
    }

    public function test_google_callback_cannot_link_or_authenticate_an_admin_account(): void
    {
        $this->configureGoogleOAuth();
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'role' => 'admin',
            'is_active' => true,
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-admin-123',
            'email' => 'admin@example.test',
            'email_verified' => true,
        ]));

        $response = $this->get(route('customer.google.callback'));

        $response->assertRedirect(route('customer.login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
            'google_id' => null,
        ]);
    }

    public function test_google_callback_links_an_existing_customer_by_verified_email(): void
    {
        $this->configureGoogleOAuth();
        $customer = User::factory()->create([
            'email' => 'existing@example.test',
            'role' => 'customer',
            'is_active' => true,
        ]);
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-existing-123',
            'name' => 'Cliente existente',
            'email' => 'existing@example.test',
            'email_verified' => true,
        ]));

        $response = $this->get(route('customer.google.callback'));

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($customer);
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'google_id' => 'google-existing-123',
        ]);
    }

    public function test_google_callback_rejects_an_inactive_customer(): void
    {
        $customer = User::factory()->create([
            'email' => 'inactive@example.test',
            'role' => 'customer',
            'is_active' => false,
        ]);
        $this->configureGoogleOAuth();
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-inactive-123',
            'email' => 'inactive@example.test',
            'email_verified' => true,
        ]));

        $response = $this->get(route('customer.google.callback'));

        $response->assertRedirect(route('customer.login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'is_active' => false,
            'google_id' => null,
        ]);
    }

    public function test_google_callback_rejects_a_customer_linked_to_a_different_google_account(): void
    {
        $customer = User::factory()->create([
            'email' => 'linked@example.test',
            'role' => 'customer',
            'is_active' => true,
            'google_id' => 'google-original-123',
        ]);
        $this->configureGoogleOAuth();
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-other-123',
            'email' => 'linked@example.test',
            'email_verified' => true,
        ]));

        $response = $this->get(route('customer.google.callback'));

        $response->assertRedirect(route('customer.login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'google_id' => 'google-original-123',
        ]);
    }

    public function test_customer_dashboard_redirects_guests_and_forbids_administrators(): void
    {
        $this->get(route('customer.dashboard'))
            ->assertRedirect(route('customer.login'));

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }

    public function test_customer_can_sign_out_without_changing_admin_login(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);

        $this->actingAs($customer)
            ->post(route('customer.logout'))
            ->assertRedirect(route('customer.login'));

        $this->assertGuest();
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('admin.login.store'), false)
            ->assertSee('Ingresa con la cuenta de administrador.');
    }

    private function configureGoogleOAuth(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'http://127.0.0.1/cliente/google/callback',
        ]);
    }
}
