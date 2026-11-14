<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_displays_the_sign_up_form(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('Buat Akun')
            ->assertSee('name="username"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_valid_registration_creates_and_authenticates_the_reader(): void
    {
        $response = $this->post(route('register.store'), [
            'username' => 'pembacasyabooks',
            'email' => 'reader@example.com',
            'password' => 'reader-password',
            'password_confirmation' => 'reader-password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', [
            'username' => 'pembacasyabooks',
            'email' => 'reader@example.com',
            'role' => 'customer',
        ]);
        $this->assertAuthenticatedAs(User::where('email', 'reader@example.com')->firstOrFail());
    }

    public function test_registration_rejects_an_email_that_is_already_registered(): void
    {
        User::factory()->create(['email' => 'reader@example.com']);

        $response = $this->from(route('register'))
            ->post(route('register.store'), [
                'username' => 'anotherreader',
                'email' => 'reader@example.com',
                'password' => 'reader-password',
                'password_confirmation' => 'reader-password',
            ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_a_short_or_unconfirmed_password(): void
    {
        $response = $this->from(route('register'))
            ->post(route('register.store'), [
                'username' => 'newreader',
                'email' => 'reader@example.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['password']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_does_not_allow_assigning_an_admin_role(): void
    {
        $this->post(route('register.store'), [
            'username' => 'newreader',
            'email' => 'reader@example.com',
            'password' => 'reader-password',
            'password_confirmation' => 'reader-password',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'username' => 'newreader',
            'role' => 'customer',
        ]);
    }
}
