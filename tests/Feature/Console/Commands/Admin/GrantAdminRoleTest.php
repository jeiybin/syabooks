<?php

namespace Tests\Feature\Console\Commands\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrantAdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_can_be_promoted_to_admin_after_confirmation(): void
    {
        $user = User::factory()->create();

        $this->artisan('admin:grant', ['email' => $user->email])
            ->expectsConfirmation("Berikan akses admin ke {$user->email}?", 'yes')
            ->expectsOutput("Akses admin berhasil diberikan ke {$user->email}.")
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'id_users' => $user->id_users,
            'role' => 'admin',
        ]);
    }

    public function test_registered_user_is_not_promoted_when_confirmation_is_declined(): void
    {
        $user = User::factory()->create();

        $this->artisan('admin:grant', ['email' => $user->email])
            ->expectsConfirmation("Berikan akses admin ke {$user->email}?", 'no')
            ->expectsOutput('Tidak ada perubahan.')
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'id_users' => $user->id_users,
            'role' => 'customer',
        ]);
    }

    public function test_command_fails_when_the_email_is_not_registered(): void
    {
        $this->artisan('admin:grant', ['email' => 'missing@example.com'])
            ->expectsOutput('Akun tidak ditemukan. Daftarkan akun terlebih dahulu.')
            ->assertExitCode(1);
    }
}
