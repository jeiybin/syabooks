<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AddressControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('addresses', function (Blueprint $table): void {
            $table->bigIncrements('id_addresses');
            $table->unsignedBigInteger('id_users');
            $table->string('recipient_name', 100);
            $table->string('phone', 20);
            $table->string('province', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('street_name')->nullable();
            $table->string('building_name')->nullable();
            $table->string('house_number', 20)->nullable();
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->text('note')->nullable();
            $table->text('full_address');
            $table->boolean('is_default')->default(false);
            $table->foreign('id_users')->references('id_users')->on('users');
        });

        Http::fake([
            'www.emsifa.com/api-wilayah-indonesia/api/provinces.json' => Http::response([
                ['id' => '31', 'name' => 'DKI JAKARTA'],
            ]),
            'www.emsifa.com/api-wilayah-indonesia/api/regencies/31.json' => Http::response([
                ['id' => '3171', 'name' => 'KOTA JAKARTA SELATAN'],
            ]),
            'www.emsifa.com/api-wilayah-indonesia/api/districts/3171.json' => Http::response([
                ['id' => '3171010', 'name' => 'JAGAKARSA'],
            ]),
            'www.emsifa.com/api-wilayah-indonesia/api/villages/3171010.json' => Http::response([
                ['id' => '3171010001', 'name' => 'CIPEDAK', 'postal_code' => '12630'],
            ]),
        ]);
    }

    public function test_customer_can_save_a_structured_default_address(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->post(route('addresses.store'), $this->addressInput());

        $response->assertRedirect(route('addresses.index'))
            ->assertSessionHas('status', 'Alamat berhasil ditambahkan.');

        $this->assertDatabaseHas('addresses', [
            'id_users' => $customer->getKey(),
            'recipient_name' => 'Sabri',
            'province' => 'DKI JAKARTA',
            'city' => 'KOTA JAKARTA SELATAN',
            'district' => 'JAGAKARSA',
            'village' => 'CIPEDAK',
            'postal_code' => '12630',
            'full_address' => 'Apartemen Mutiara, Jl. Merdeka, No. 8, RT 01/RW 02, Kel. CIPEDAK, Kec. JAGAKARSA, KOTA JAKARTA SELATAN, DKI JAKARTA, 12630',
            'is_default' => true,
        ]);
    }

    public function test_customer_can_update_their_saved_address(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $address = $this->createAddress($customer, true);

        $this->actingAs($customer)->patch(route('addresses.update', $address), $this->addressInput([
            'recipient_name' => 'Nama Baru',
            'street_name' => 'Jl. Baru',
            'is_default' => '',
        ]))->assertRedirect(route('addresses.index'))
            ->assertSessionHas('status', 'Alamat berhasil diperbarui.');

        $this->assertDatabaseHas('addresses', [
            'id_addresses' => $address->getKey(),
            'recipient_name' => 'Nama Baru',
            'street_name' => 'Jl. Baru',
            'is_default' => true,
        ]);
    }

    public function test_setting_another_address_as_default_clears_the_previous_default(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $primary = $this->createAddress($customer, true);
        $otherAddress = $this->createAddress($customer, false);

        $this->actingAs($customer)->patch(route('addresses.default', $otherAddress))
            ->assertRedirect(route('addresses.index'));

        $this->assertDatabaseHas('addresses', [
            'id_addresses' => $primary->getKey(),
            'is_default' => false,
        ]);
        $this->assertDatabaseHas('addresses', [
            'id_addresses' => $otherAddress->getKey(),
            'is_default' => true,
        ]);
    }

    public function test_deleting_a_default_address_promotes_another_address(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $primary = $this->createAddress($customer, true);
        $replacement = $this->createAddress($customer, false);

        $this->actingAs($customer)->delete(route('addresses.destroy', $primary))
            ->assertRedirect(route('addresses.index'));

        $this->assertDatabaseMissing('addresses', ['id_addresses' => $primary->getKey()]);
        $this->assertDatabaseHas('addresses', [
            'id_addresses' => $replacement->getKey(),
            'is_default' => true,
        ]);
    }

    public function test_customer_cannot_edit_or_delete_another_users_address(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $address = $this->createAddress($otherCustomer, true);

        $this->actingAs($customer)->patch(route('addresses.update', $address), [])
            ->assertNotFound();
        $this->actingAs($customer)->delete(route('addresses.destroy', $address))
            ->assertNotFound();

        $this->assertDatabaseHas('addresses', ['id_addresses' => $address->getKey()]);
    }

    public function test_customer_cannot_select_another_users_region_mismatch(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->from(route('addresses.index'))->post(route('addresses.store'), $this->addressInput([
            'province_id' => '32',
        ]));

        $response->assertRedirect(route('addresses.index'))
            ->assertSessionHasErrors('province');

        $this->assertDatabaseCount('addresses', 0);
    }

    public function test_guest_cannot_view_saved_addresses(): void
    {
        $this->get(route('addresses.index'))->assertRedirect(route('login'));
    }

    private function addressInput(array $overrides = []): array
    {
        return array_merge([
            'recipient_name' => 'Sabri',
            'phone' => '081234567890',
            'province' => 'Input palsu',
            'province_id' => '31',
            'city' => 'Input palsu',
            'city_id' => '3171',
            'district' => 'Input palsu',
            'district_id' => '3171010',
            'village' => 'Input palsu',
            'village_id' => '3171010001',
            'postal_code' => '',
            'street_name' => 'Jl. Merdeka',
            'building_name' => 'Apartemen Mutiara',
            'house_number' => '8',
            'rt' => '01',
            'rw' => '02',
            'note' => 'Dekat taman',
            'is_default' => '1',
        ], $overrides);
    }

    private function createAddress(User $user, bool $isDefault): Address
    {
        return Address::query()->create([
            'id_users' => $user->getKey(),
            'recipient_name' => $user->username,
            'phone' => '081234567890',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta',
            'district' => 'Menteng',
            'village' => 'Menteng',
            'postal_code' => '10310',
            'street_name' => 'Jl. Contoh',
            'full_address' => 'Jl. Contoh',
            'is_default' => $isDefault,
        ]);
    }
}
