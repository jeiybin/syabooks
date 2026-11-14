<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_the_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_is_forbidden_from_the_admin_dashboard(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_the_dashboard_with_account_counts(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $secondAdmin = User::factory()->create();
        $secondAdmin->forceFill(['role' => 'admin'])->save();

        User::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Selamat datang, '.$admin->username.'.')
            ->assertSee('Total akun')
            ->assertSee('class="admin-stat-value">3</strong>', false)
            ->assertSee('class="admin-stat-value">2</strong>', false)
            ->assertSee('class="admin-stat-value">1</strong>', false)
            ->assertSee('Katalog buku')
            ->assertSee('Pesanan')
            ->assertSee('Segera hadir');
    }
}
