<!DOCTYPE html>
<html lang="id" class="page-profile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#390d1b">
    <title>Alamat Saya — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body class="page-profile">
    <header class="site-header" id="top">
        <div class="header-inner">
            <div class="profile-header-brand">
                <button class="account-drawer-toggle header-icon" type="button" aria-label="Buka menu akun" title="Buka menu akun" aria-expanded="false" aria-controls="account-drawer-panel">
                    <i data-lucide="menu" aria-hidden="true"></i>
                </button>
                <a class="brand profile-brand" href="{{ route('home') }}">syabooks.</a>
            </div>
            <div class="header-actions">
                <a class="header-icon" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ $cartCount }} buku">
                    <i data-lucide="shopping-cart" aria-hidden="true"></i>
                    @if ($cartCount > 0)
                        <span class="cart-count" aria-hidden="true">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    @include('profile.partials.account-drawer', ['activeSection' => 'addresses'])

    @if (session('status'))
        <div class="book-action-toast is-success" role="status" aria-live="polite" data-book-action-toast>
            <span>{{ session('status') }}</span>
            <button type="button" class="book-action-toast-dismiss" aria-label="Tutup notifikasi" data-toast-dismiss>
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
    @endif
    @if (session('error'))
        <div class="book-action-toast is-error" role="alert" data-book-action-toast>
            <span>{{ session('error') }}</span>
            <button type="button" class="book-action-toast-dismiss" aria-label="Tutup notifikasi" data-toast-dismiss>
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    <div class="profile-layout">
        <main class="profile-main">
            <div class="profile-content address-content">
                <section class="address-page-heading" aria-labelledby="addresses-title">
                    <div>
                        <p class="profile-eyebrow">AKUN SAYA</p>
                        <h1 class="profile-greeting" id="addresses-title">Alamat Saya</h1>
                        <p class="address-page-description">Simpan alamat pengiriman buku favoritmu.</p>
                    </div>
                    <button class="edit-profile-button address-add-button" type="button" data-address-add>
                        <i data-lucide="plus" aria-hidden="true"></i>
                        Tambah Alamat
                    </button>
                </section>

                @if ($errors->any())
                    <div class="address-validation-summary" role="alert">Periksa kembali data alamat yang kamu masukkan.</div>
                @endif

                <section class="address-form-card" data-address-form-card data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}" data-edit-address-id="{{ old('editing_address_id') }}" @if (! $errors->any()) hidden @endif aria-labelledby="address-form-title">
                    <div class="address-section-heading">
                        <h2 id="address-form-title">Tambah alamat</h2>
                        <button class="address-close-form" type="button" data-address-cancel aria-label="Tutup form alamat">
                            <i data-lucide="x" aria-hidden="true"></i>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('addresses.store') }}" data-address-form data-store-url="{{ route('addresses.store') }}">
                        @csrf
                        <input type="hidden" name="_method" value="POST" data-address-method>
                        <input type="hidden" name="province_id" data-region-id="province">
                        <input type="hidden" name="city_id" data-region-id="city">
                        <input type="hidden" name="district_id" data-region-id="district">
                        <input type="hidden" name="village_id" data-region-id="village">
                        <input type="hidden" name="editing_address_id" value="{{ old('editing_address_id') }}" data-editing-address-id>
                        <div class="address-form-grid">
                            <label>
                                Nama penerima
                                <input name="recipient_name" type="text" maxlength="100" value="{{ old('recipient_name') }}" required>
                                @error('recipient_name')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Nomor telepon / WhatsApp
                                <input name="phone" type="tel" maxlength="20" value="{{ old('phone') }}" required>
                                @error('phone')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Provinsi
                                <select name="province" data-region="province" data-url="{{ route('addresses.regions.provinces') }}" data-initial="{{ old('province') }}" required>
                                    <option value="">Pilih provinsi</option>
                                </select>
                                @error('province')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Kota / Kabupaten
                                <select name="city" data-region="city" data-url-template="{{ route('addresses.regions.cities', ['provinceId' => '__id__']) }}" data-initial="{{ old('city') }}" required disabled>
                                    <option value="">Pilih kota/kabupaten</option>
                                </select>
                                @error('city')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Kecamatan
                                <select name="district" data-region="district" data-url-template="{{ route('addresses.regions.districts', ['cityId' => '__id__']) }}" data-initial="{{ old('district') }}" required disabled>
                                    <option value="">Pilih kecamatan</option>
                                </select>
                                @error('district')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Kelurahan / Desa
                                <select name="village" data-region="village" data-url-template="{{ route('addresses.regions.villages', ['districtId' => '__id__']) }}" data-initial="{{ old('village') }}" required disabled>
                                    <option value="">Pilih kelurahan/desa</option>
                                </select>
                                @error('village')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Kode pos
                                <input name="postal_code" type="text" maxlength="10" value="{{ old('postal_code') }}" placeholder="Isi kode pos" data-postal-code>
                                @error('postal_code')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Nama jalan
                                <input name="street_name" type="text" maxlength="255" value="{{ old('street_name') }}" required>
                                @error('street_name')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Nama gedung / perumahan <span class="address-optional">(opsional)</span>
                                <input name="building_name" type="text" maxlength="255" value="{{ old('building_name') }}">
                                @error('building_name')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                Nomor rumah
                                <input name="house_number" type="text" maxlength="20" value="{{ old('house_number') }}">
                                @error('house_number')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                RT
                                <input name="rt" type="text" maxlength="10" value="{{ old('rt') }}">
                                @error('rt')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>
                                RW
                                <input name="rw" type="text" maxlength="10" value="{{ old('rw') }}">
                                @error('rw')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                            <label class="address-form-wide">
                                Patokan / informasi tambahan <span class="address-optional">(opsional)</span>
                                <textarea name="note" rows="2" maxlength="1000">{{ old('note') }}</textarea>
                                @error('note')<small class="address-field-error">{{ $message }}</small>@enderror
                            </label>
                        </div>
                        <label class="address-default-option">
                            <input type="checkbox" name="is_default" value="1" @checked(old('is_default'))>
                            Jadikan sebagai alamat utama
                        </label>
                        <p class="address-region-error" role="alert" data-region-error hidden></p>
                        <div class="address-form-actions">
                            <button class="edit-profile-cancel" type="button" data-address-cancel>Batal</button>
                            <button class="edit-profile-save" type="submit">Simpan Alamat</button>
                        </div>
                    </form>
                </section>

                @if ($addresses->isEmpty())
                    <div class="address-empty-state">
                        <i data-lucide="map-pin" aria-hidden="true"></i>
                        <strong>Belum ada alamat tersimpan</strong>
                        <span>Tambahkan alamat untuk mempermudah proses pengiriman pesanan.</span>
                    </div>
                @else
                    <div class="address-list">
                        @foreach ($addresses as $address)
                            <article class="address-card">
                                <div class="address-card-heading">
                                    <div class="address-recipient">
                                        <h2>{{ $address->recipient_name }}</h2>
                                        <span>{{ $address->phone }}</span>
                                    </div>
                                    @if ($address->is_default)
                                        <span class="address-default-badge">Alamat Utama</span>
                                    @endif
                                </div>
                                <p class="address-card-full">{{ $address->full_address }}</p>
                                @if ($address->note)
                                    <p class="address-card-note">Patokan: {{ $address->note }}</p>
                                @endif
                                <div class="address-card-actions">
                                    @unless ($address->is_default)
                                        <form method="POST" action="{{ route('addresses.default', $address) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="address-action-link" type="submit">Jadikan Alamat Utama</button>
                                        </form>
                                    @endunless
                                    <button
                                        class="address-action-link"
                                        type="button"
                                        data-address-edit
                                        data-address='@json($address)'
                                        data-update-url="{{ route('addresses.update', $address) }}"
                                    >Edit</button>
                                    <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="address-action-link is-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
