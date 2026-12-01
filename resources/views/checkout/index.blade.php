<!DOCTYPE html>
<html lang="id" class="page-profile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#390d1b">
    <title>Pembayaran — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body class="cart-page">
    <header class="site-header" id="top">
        <div class="header-inner">
            <div class="profile-header-brand">
                <button class="account-drawer-toggle header-icon" type="button" aria-label="Buka menu akun" title="Buka menu akun" aria-expanded="false" aria-controls="account-drawer-panel">
                    <i data-lucide="menu" aria-hidden="true"></i>
                </button>
                <a class="brand profile-brand" href="{{ route('home') }}">syabooks.</a>
            </div>
        </div>
    </header>

    @include('profile.partials.account-drawer', ['activeSection' => 'cart'])

    <div class="profile-layout">
        <main class="profile-main cart-main">
            <div class="profile-content cart-content">
                <section class="checkout-section" aria-labelledby="checkout-title">
                    <div class="checkout-heading">
                        <div>
                            <a href="{{ route('cart.index') }}">
                                <i data-lucide="arrow-left" aria-hidden="true"></i>
                                Kembali ke keranjang
                            </a>
                            <h1 id="checkout-title">Pembayaran</h1>
                        </div>
                    </div>

                    <div class="checkout-layout">
                        <form class="checkout-form" method="POST" action="{{ route('checkout.process') }}">
                            @csrf

                            <h2>Informasi pengiriman</h2>

                            @if ($addresses->isNotEmpty())
                                <label>
                                    Pilih alamat pengiriman
                                    <select name="address_id" data-checkout-address-select required>
                                        @foreach ($addresses as $address)
                                            @php
                                                $checkoutAddress = [
                                                    'recipient_name' => $address->recipient_name,
                                                    'phone' => $address->phone,
                                                    'address' => $address->full_address,
                                                ];

                                                if ($address->note) {
                                                    $checkoutAddress['address'] .= ', Patokan: '.$address->note;
                                                }
                                            @endphp
                                            <option
                                                value="{{ $address->getKey() }}"
                                                data-address='@json($checkoutAddress)'
                                                @selected((int) old('address_id', $selectedAddress?->getKey()) === (int) $address->getKey())
                                            >{{ $address->recipient_name }} — {{ $address->full_address }}{{ $address->is_default ? ' (Alamat Utama)' : '' }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                @error('address_id')
                                    <span class="checkout-error">{{ $message }}</span>
                                @enderror
                                <a class="checkout-address-manage" href="{{ route('addresses.index') }}">Kelola alamat tersimpan</a>
                            @else
                                <p class="checkout-address-empty">
                                    Belum ada alamat tersimpan. <a href="{{ route('addresses.index') }}">Tambahkan alamat</a>
                                </p>
                            @endif

                            <label>
                                Nama penerima
                                <input type="text" name="recipient_name" value="{{ old('recipient_name', $selectedAddress?->recipient_name ?? $user->username) }}" @readonly($addresses->isNotEmpty()) required>
                            </label>
                            @error('recipient_name')
                                <span class="checkout-error">{{ $message }}</span>
                            @enderror

                            <label>
                                Nomor telepon
                                <input type="tel" name="phone" value="{{ old('phone', $selectedAddress?->phone) }}" @readonly($addresses->isNotEmpty()) required>
                            </label>
                            @error('phone')
                                <span class="checkout-error">{{ $message }}</span>
                            @enderror


                            <h2>Metode pembayaran</h2>
                            <div class="checkout-payment-options" role="radiogroup" aria-label="Pilih metode pembayaran">
                                <label class="checkout-payment-option">
                                    <input type="radio" name="payment_method" value="transfer" @checked(old('payment_method', 'transfer') === 'transfer') required>
                                    <span class="checkout-payment-icon" aria-hidden="true">
                                        <i data-lucide="credit-card"></i>
                                    </span>
                                    <span>
                                        <strong>Transfer Bank</strong>
                                        <small>Pilih pembayaran melalui transfer bank.</small>
                                    </span>
                                </label>
                                <label class="checkout-payment-option">
                                    <input type="radio" name="payment_method" value="qris" @checked(old('payment_method') === 'qris') required>
                                    <span class="checkout-payment-icon checkout-payment-icon-qr" aria-hidden="true">QR</span>
                                    <span>
                                        <strong>QRIS</strong>
                                        <small>Pilih pembayaran menggunakan QRIS.</small>
                                    </span>
                                </label>
                            </div>
                            @error('payment_method')
                                <span class="checkout-error">{{ $message }}</span>
                            @enderror

                            <button type="submit">Bayar sekarang</button>
                        </form>

                        <aside class="checkout-summary" aria-label="Ringkasan pesanan">
                            <h2>Ringkasan pesanan</h2>
                            <div class="checkout-items">
                                @foreach ($cartItems as $item)
                                    <div class="checkout-item">
                                        <span>{{ $item->title }} <small>x{{ $item->quantity }}</small></span>
                                        <strong>Rp {{ number_format((float) $item->price * (int) $item->quantity, 0, ',', '.') }}</strong>
                                    </div>
                                @endforeach
                            </div>
                            <div class="checkout-total">
                                <span>Subtotal</span>
                                <strong>Rp {{ number_format((float) $cartTotal, 0, ',', '.') }}</strong>
                            </div>
                        </aside>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
