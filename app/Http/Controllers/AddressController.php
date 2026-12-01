<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AddressController extends Controller
{
    private const REGION_API = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    public function index(Request $request): View
    {
        DB::transaction(function () use ($request): void {
            $this->lockUserAddresses($request);
            $addresses = Address::query()
                ->where('id_users', $request->user()->getKey())
                ->orderByDesc('is_default')
                ->orderBy('id_addresses')
                ->get();
            $default = $addresses->firstWhere('is_default', true);

            if ($default === null) {
                $default = $addresses->first();
            }

            if ($default && $addresses->where('is_default', true)->count() !== 1) {
                Address::query()
                    ->where('id_users', $request->user()->getKey())
                    ->update(['is_default' => false]);
                $default->update(['is_default' => true]);
            }
        });

        $addresses = Address::query()
            ->where('id_users', $request->user()->getKey())
            ->orderByDesc('is_default')
            ->orderByDesc('id_addresses')
            ->get();

        return view('profile.addresses', [
            'user' => $request->user(),
            'addresses' => $addresses,
            'cartCount' => $this->cartCount($request),
            'wishlistCount' => $this->wishlistCount($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAddress($request);
        $addressData = $this->addressData($request->user()->getKey(), $validated);

        DB::transaction(function () use ($request, $addressData): void {
            $this->lockUserAddresses($request);

            if ($addressData['is_default']) {
                Address::query()
                    ->where('id_users', $request->user()->getKey())
                    ->update(['is_default' => false]);
            } elseif (! Address::query()->where('id_users', $request->user()->getKey())->where('is_default', true)->exists()) {
                $addressData['is_default'] = true;
            }

            Address::query()->create($addressData);
        });

        return redirect()->route('addresses.index')->with('status', 'Alamat berhasil ditambahkan.');
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);
        $validated = $this->validateAddress($request);
        $addressData = $this->addressData($request->user()->getKey(), $validated);
        $addressData['is_default'] = $addressData['is_default'] || (bool) $address->is_default;

        DB::transaction(function () use ($request, $address, $addressData): void {
            $this->lockUserAddresses($request);

            if ($addressData['is_default']) {
                Address::query()
                    ->where('id_users', $request->user()->getKey())
                    ->where('id_addresses', '!=', $address->getKey())
                    ->update(['is_default' => false]);
            }

            $address->update($addressData);
        });

        return redirect()->route('addresses.index')->with('status', 'Alamat berhasil diperbarui.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);

        if (Schema::hasTable('orders') && DB::table('orders')->where('id_addresses', $address->getKey())->exists()) {
            return redirect()->route('addresses.index')
                ->with('error', 'Alamat ini sudah digunakan pada pesanan dan tidak dapat dihapus.');
        }

        DB::transaction(function () use ($request, $address): void {
            $this->lockUserAddresses($request);
            $wasDefault = (bool) $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $replacement = Address::query()
                    ->where('id_users', $request->user()->getKey())
                    ->orderByDesc('id_addresses')
                    ->first();

                if ($replacement) {
                    $replacement->update(['is_default' => true]);
                }
            }
        });

        return redirect()->route('addresses.index')->with('status', 'Alamat berhasil dihapus.');
    }

    public function setDefault(Request $request, Address $address): RedirectResponse
    {
        $this->authorizeAddress($request, $address);

        DB::transaction(function () use ($request, $address): void {
            $this->lockUserAddresses($request);
            Address::query()
                ->where('id_users', $request->user()->getKey())
                ->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return redirect()->route('addresses.index')->with('status', 'Alamat utama berhasil diperbarui.');
    }

    public function provinces(): JsonResponse
    {
        return $this->regionJson('provinces', 'provinces.json');
    }

    public function cities(string $provinceId): JsonResponse
    {
        return $this->regionJson("cities:$provinceId", "regencies/$provinceId.json");
    }

    public function districts(string $cityId): JsonResponse
    {
        return $this->regionJson("districts:$cityId", "districts/$cityId.json");
    }

    public function villages(string $districtId): JsonResponse
    {
        return $this->regionJson("villages:$districtId", "villages/$districtId.json");
    }

    private function validateAddress(Request $request): array
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s()-]+$/'],
            'province' => ['required', 'string', 'max:100'],
            'province_id' => ['required', 'regex:/^\d+$/'],
            'city' => ['required', 'string', 'max:100'],
            'city_id' => ['required', 'regex:/^\d+$/'],
            'district' => ['required', 'string', 'max:100'],
            'district_id' => ['required', 'regex:/^\d+$/'],
            'village' => ['required', 'string', 'max:100'],
            'village_id' => ['required', 'regex:/^\d+$/'],
            'postal_code' => ['nullable', 'string', 'max:10', 'regex:/^\d+$/'],
            'street_name' => ['required', 'string', 'max:255'],
            'building_name' => ['nullable', 'string', 'max:255'],
            'house_number' => ['nullable', 'string', 'max:20'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:1000'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $province = $this->findRegion(
            $this->regionData('provinces', 'provinces.json'),
            $validated['province_id'],
            'province',
        );
        $city = $this->findRegion(
            $this->regionData("cities:{$validated['province_id']}", "regencies/{$validated['province_id']}.json"),
            $validated['city_id'],
            'city',
        );
        $district = $this->findRegion(
            $this->regionData("districts:{$validated['city_id']}", "districts/{$validated['city_id']}.json"),
            $validated['district_id'],
            'district',
        );
        $village = $this->findRegion(
            $this->regionData("villages:{$validated['district_id']}", "villages/{$validated['district_id']}.json"),
            $validated['village_id'],
            'village',
        );

        $validated['province'] = $province['name'];
        $validated['city'] = $city['name'];
        $validated['district'] = $district['name'];
        $validated['village'] = $village['name'];
        $validated['postal_code'] = $validated['postal_code'] ?: ($village['postal_code'] ?? null);

        return $validated;
    }

    private function findRegion(array $regions, string $id, string $field): array
    {
        foreach ($regions as $region) {
            if ((string) ($region['id'] ?? '') === $id) {
                return $region;
            }
        }

        throw ValidationException::withMessages([
            $field => 'Wilayah yang dipilih tidak sesuai dengan lokasi sebelumnya.',
        ]);
    }

    private function addressData(int $userId, array $validated): array
    {
        $parts = [];
        if (! empty($validated['building_name'])) {
            $parts[] = $validated['building_name'];
        }
        $parts[] = $validated['street_name'];
        if (! empty($validated['house_number'])) {
            $parts[] = 'No. '.$validated['house_number'];
        }
        if (! empty($validated['rt']) || ! empty($validated['rw'])) {
            $parts[] = 'RT '.($validated['rt'] ?: '-').'/RW '.($validated['rw'] ?: '-');
        }
        $parts[] = 'Kel. '.$validated['village'];
        $parts[] = 'Kec. '.$validated['district'];
        $parts[] = $validated['city'];
        $parts[] = $validated['province'];
        if (! empty($validated['postal_code'])) {
            $parts[] = $validated['postal_code'];
        }

        return [
            'id_users' => $userId,
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'province' => $validated['province'],
            'city' => $validated['city'],
            'district' => $validated['district'],
            'village' => $validated['village'],
            'postal_code' => $validated['postal_code'] ?: null,
            'street_name' => $validated['street_name'],
            'building_name' => $validated['building_name'] ?: null,
            'house_number' => $validated['house_number'] ?: null,
            'rt' => $validated['rt'] ?: null,
            'rw' => $validated['rw'] ?: null,
            'note' => $validated['note'] ?: null,
            'full_address' => implode(', ', $parts),
            'is_default' => (bool) ($validated['is_default'] ?? false),
        ];
    }

    private function authorizeAddress(Request $request, Address $address): void
    {
        abort_unless((int) $address->id_users === (int) $request->user()->getKey(), 404);
    }

    private function lockUserAddresses(Request $request): void
    {
        DB::table('users')
            ->where('id_users', $request->user()->getKey())
            ->lockForUpdate()
            ->first();
    }

    private function regionJson(string $cacheKey, string $path): JsonResponse
    {
        return response()->json($this->regionData($cacheKey, $path));
    }

    private function regionData(string $cacheKey, string $path): array
    {
        return Cache::remember("address-regions:$cacheKey", 86400, function () use ($path): array {
            try {
                $request = Http::retry(2, 500)->timeout(15);
                $caBundle = config('services.indonesia_regions.ca_bundle');

                if (is_string($caBundle) && $caBundle !== '') {
                    $request = $request->withOptions(['verify' => $caBundle]);
                } elseif (PHP_OS_FAMILY === 'Windows') {
                    $windowsCaBundle = 'C:\\Program Files\\Git\\usr\\ssl\\certs\\ca-bundle.crt';

                    if (is_file($windowsCaBundle)) {
                        $request = $request->withOptions(['verify' => $windowsCaBundle]);
                    }
                }

                $response = $request->get(self::REGION_API.'/'.$path);
            } catch (ConnectionException) {
                abort(502, 'Gagal terhubung ke data wilayah Indonesia. Periksa koneksi internet lalu coba lagi.');
            }

            if (! $response->successful()) {
                abort(502, 'Data wilayah Indonesia tidak dapat dimuat.');
            }

            $json = $response->json();
            if (! is_array($json)) {
                abort(502, 'Format data wilayah Indonesia tidak valid.');
            }

            return $json;
        });
    }

    private function cartCount(Request $request): int
    {
        if ($request->user()->role !== 'customer' || ! Schema::hasTable('cart_details') || ! Schema::hasTable('carts')) {
            return 0;
        }

        return (int) DB::table('cart_details')
            ->join('carts', 'carts.id_carts', '=', 'cart_details.id_carts')
            ->where('carts.id_users', $request->user()->getKey())
            ->sum('cart_details.quantity');
    }

    private function wishlistCount(Request $request): int
    {
        if ($request->user()->role !== 'customer' || ! Schema::hasTable('wishlists')) {
            return 0;
        }

        return (int) DB::table('wishlists')->where('id_users', $request->user()->getKey())->count();
    }
}
