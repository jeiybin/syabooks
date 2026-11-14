<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class ProfilePageTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCatalogSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookInteractionTables();
    }

    public function test_home_account_icon_links_to_the_profile_page(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('href="'.route('profile').'" aria-label="Profil akun"', false);
    }

    public function test_admin_sees_homepage_without_customer_actions(): void
    {
        $admin = (new User)->forceFill([
            'id_users' => 44,
            'username' => 'syabooksadmin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('home'));

        $response->assertOk()
            ->assertSee('id="hero-title"', false)
            ->assertSee('href="'.route('admin.dashboard').'" aria-label="Kembali ke dashboard admin"', false)
            ->assertDontSee('aria-label="Keranjang, 2 buku"', false)
            ->assertDontSee('aria-label="Profil akun"', false);
    }

    public function test_guest_is_redirected_to_login_from_the_profile_page(): void
    {
        $response = $this->get(route('profile'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_their_profile(): void
    {
        $user = (new User)->forceFill([
            'id_users' => 42,
            'username' => 'pembacasyabooks',
            'email' => 'reader@example.com',
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user)->get(route('profile'));

        $response->assertOk()
            ->assertSee('Halo, pembacasyabooks.')
            ->assertSee('Wishlist')
            ->assertSee('Informasi pribadi')
            ->assertSee('pembacasyabooks')
            ->assertSee('reader@example.com')
            ->assertSee('Pelanggan')
            ->assertSee('Wishlist kamu masih kosong')
            ->assertSee('account-drawer-toggle', false)
            ->assertSee('aria-label="Buka menu akun"', false)
            ->assertSee('class="brand profile-brand"', false)
            ->assertSee('syabooks.')
            ->assertSee('id="account-drawer-panel" role="dialog" aria-modal="true"', false)
            ->assertDontSee('brand-mark', false)
            ->assertSee('Nomor telepon')
            ->assertSee('Tanggal lahir')
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Logout');
    }

    public function test_admin_sees_a_link_to_the_admin_dashboard_in_the_account_menu(): void
    {
        $admin = (new User)->forceFill([
            'id_users' => 43,
            'username' => 'syabooksadmin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('profile'));

        $response->assertOk()
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertSee('Dashboard admin')
            ->assertDontSee('Wishlist saya');
    }

    public function test_customer_can_view_only_their_wishlisted_books_from_the_profile(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $category = Category::query()->create(['category_name' => 'Fiksi']);
        $savedBook = $this->createBook($category, 'Buku Tersimpan');
        $otherBook = $this->createBook($category, 'Buku Milik Orang Lain');
        DB::table('wishlists')->insert([
            ['id_users' => $customer->getKey(), 'id_books' => $savedBook->getKey()],
            ['id_users' => $otherCustomer->getKey(), 'id_books' => $otherBook->getKey()],
        ]);

        $response = $this->actingAs($customer)->get(route('profile'));

        $response->assertOk()
            ->assertSee('Wishlist saya')
            ->assertSee('1 buku')
            ->assertSee($savedBook->title)
            ->assertSee($savedBook->author)
            ->assertSee('href="'.route('books.show', $savedBook).'"', false)
            ->assertDontSee($otherBook->title);
    }

    public function test_authenticated_user_can_log_out_from_the_profile_page(): void
    {
        $user = (new User)->forceFill([
            'id_users' => 42,
            'username' => 'pembacasyabooks',
            'email' => 'reader@example.com',
            'role' => 'customer',
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    private function createBook(Category $category, string $title): Book
    {
        return Book::query()->create([
            'id_categories' => $category->getKey(),
            'title' => $title,
            'author' => 'Penulis Syabooks',
            'price' => 82000,
            'stock' => 3,
        ]);
    }
}
