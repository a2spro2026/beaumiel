<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_admin_can_log_in(): void
    {
        $user = $this->user(User::ROLE_ADMIN);

        $response = $this->post(route('login.store'), [
            'statut' => 'administration',
            'email' => $user->email,
            'password' => 'test-secret',
        ]);

        $response->assertRedirect(route('admin.home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_log_in_with_username(): void
    {
        $user = $this->user(User::ROLE_ADMIN);
        $user->update(['name' => 'zerraguiabdelilah']);

        $response = $this->post(route('login.store'), [
            'statut' => 'gerant',
            'login' => 'zerraguiabdelilah',
            'password' => 'test-secret',
        ]);

        $response->assertRedirect(route('admin.home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_active_commercial_can_log_in(): void
    {
        $user = $this->user(User::ROLE_COMMERCIAL);

        $response = $this->post(route('login.store'), [
            'statut' => 'commercial',
            'email' => $user->email,
            'password' => 'test-secret',
        ]);

        $response->assertRedirect(route('commercial.home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = $this->user(User::ROLE_COMMERCIAL, User::STATUS_SUSPENDED);

        $response = $this->post(route('login.store'), [
            'statut' => 'commercial',
            'email' => $user->email,
            'password' => 'test-secret',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Votre compte est suspendu. Contactez un administrateur.',
        ]);
        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected_without_revealing_account_details(): void
    {
        $user = $this->user(User::ROLE_COMMERCIAL);

        $response = $this->post(route('login.store'), [
            'statut' => 'commercial',
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Les identifiants fournis sont incorrects.',
        ]);
        $this->assertGuest();
    }

    public function test_login_panel_shows_logo_statut_login_and_password(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('images/beaumiel-logo.png')
            ->assertSee('Statut')
            ->assertSee('Gérant')
            ->assertSee('Administration')
            ->assertSee('Commercial')
            ->assertSee('Login')
            ->assertSee('Mot de passe');
    }

    public function test_login_is_rejected_when_statut_does_not_match_role(): void
    {
        $user = $this->user(User::ROLE_ADMIN);

        $this->post(route('login.store'), [
            'statut' => 'commercial',
            'email' => $user->email,
            'password' => 'test-secret',
        ])->assertSessionHasErrors(['statut']);

        $this->assertGuest();
    }

    public function test_commercial_cannot_access_admin_area(): void
    {
        $user = $this->user(User::ROLE_COMMERCIAL);

        $this->actingAs($user)
            ->get(route('admin.home'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_commercial_area(): void
    {
        $user = $this->user(User::ROLE_ADMIN);

        $this->actingAs($user)
            ->get(route('commercial.home'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_protected_areas(): void
    {
        $this->get(route('admin.home'))->assertRedirect(route('login'));
        $this->get(route('commercial.home'))->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_authentication_session(): void
    {
        $user = $this->user(User::ROLE_ADMIN);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_authenticated_user_is_logged_out_after_suspension(): void
    {
        $user = $this->user(User::ROLE_COMMERCIAL);
        $this->actingAs($user);
        $user->update(['status' => User::STATUS_SUSPENDED]);

        $this->get(route('commercial.home'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    private function user(string $role, string $status = User::STATUS_ACTIVE): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => $status,
            'password' => Hash::make('test-secret'),
        ]);
    }
}
