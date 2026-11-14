<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_displays_the_sign_in_form(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Akun Syabooks')
            ->assertSee('Masuk ke akun')
            ->assertSee('name="login"', false)
            ->assertSee('name="password"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('Buat Akun');
    }

    public function test_valid_credentials_authenticate_the_reader(): void
    {
        $user = User::factory()->create([
            'email' => 'reader@example.com',
            'username' => 'reader',
            'password' => 'reader-password',
        ]);

        $response = $this->post(route('login.store'), [
            'login' => 'reader@example.com',
            'password' => 'reader-password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_valid_username_can_authenticate_the_reader(): void
    {
        $user = User::factory()->create([
            'username' => 'reader',
            'password' => 'reader-password',
        ]);

        $response = $this->post(route('login.store'), [
            'login' => 'reader',
            'password' => 'reader-password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_is_redirected_to_the_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'admin-password',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $response = $this->post(route('login.store'), [
            'login' => 'admin@example.com',
            'password' => 'admin-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_return_a_generic_error(): void
    {
        User::factory()->create([
            'email' => 'reader@example.com',
            'username' => 'reader',
            'password' => 'reader-password',
        ]);

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'login' => 'reader@example.com',
                'password' => 'incorrect-password',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'login' => 'Email, username, atau kata sandi yang dimasukkan tidak sesuai.',
            ]);
        $this->assertGuest();
    }

    public function test_missing_credentials_are_rejected(): void
    {
        $response = $this->from(route('login'))
            ->post(route('login.store'));

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors(['login', 'password']);
        $this->assertGuest();
    }
}
