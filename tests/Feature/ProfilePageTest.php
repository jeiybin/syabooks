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
    use CreatesCatalogSchema;
    use RefreshDatabase;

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
            ->assertSee('href="'.route('wishlist.index').'" aria-label="Wishlist, 0 buku"', false)
            ->assertSee('Informasi pribadi')
            ->assertSee('pembacasyabooks')
            ->assertSee('reader@example.com')
            ->assertSee('account-drawer-toggle', false)
            ->assertSee('aria-label="Buka menu akun"', false)
            ->assertSee('class="brand profile-brand"', false)
            ->assertSee('syabooks.')
            ->assertSee('id="account-drawer-panel" aria-label="Navigasi akun"', false)
            ->assertDontSee('brand-mark', false)
            ->assertSee('Nomor telepon')
            ->assertSee('Tanggal lahir')
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Logout');
    }

    public function test_customer_can_update_their_profile(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'username' => 'pembaca_lama',
            'email' => 'lama@example.com',
        ]);

        $response = $this->actingAs($customer)->patch(route('profile.update'), [
            'username' => 'pembaca_baru',
            'email' => 'baru@example.com',
            'phone' => '081234567890',
            'date_of_birth' => '2000-05-12',
        ]);

        $response->assertRedirect(route('profile'))
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id_users' => $customer->getKey(),
            'username' => 'pembaca_baru',
            'email' => 'baru@example.com',
            'phone' => '081234567890',
            'date_of_birth' => '2000-05-12',
        ]);
    }

    public function test_profile_update_rejects_email_used_by_another_account(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'email' => 'customer@example.com',
        ]);
        User::factory()->create(['email' => 'dipakai@example.com']);

        $response = $this->actingAs($customer)->from(route('profile'))->patch(route('profile.update'), [
            'username' => $customer->username,
            'email' => 'dipakai@example.com',
            'phone' => null,
            'date_of_birth' => null,
        ]);

        $response->assertRedirect(route('profile'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id_users' => $customer->getKey(),
            'email' => 'customer@example.com',
        ]);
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

    public function test_profile_links_to_separate_wishlist_page_without_listing_saved_books(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $category = Category::query()->create(['category_name' => 'Fiksi']);
        $savedBook = $this->createBook($category, 'Buku Tersimpan');
        DB::table('wishlists')->insert([
            'id_users' => $customer->getKey(),
            'id_books' => $savedBook->getKey(),
        ]);

        $this->actingAs($customer)->get(route('profile'))
            ->assertOk()
            ->assertSee('href="'.route('wishlist.index').'" aria-label="Wishlist, 1 buku"', false)
            ->assertDontSee($savedBook->title);
    }

    public function test_customer_can_view_only_their_wishlisted_books_on_the_wishlist_page(): void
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

        $response = $this->actingAs($customer)->get(route('wishlist.index'));

        $response->assertOk()
            ->assertSee('Wishlist')
            ->assertSee('1 Barang')
            ->assertSee($customer->email)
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
