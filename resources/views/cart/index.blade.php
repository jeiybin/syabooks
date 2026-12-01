<!DOCTYPE html>
<html lang="id" class="page-profile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#390d1b">
    <title>Keranjang — Syabooks</title>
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
                <section class="cart-section" aria-labelledby="cart-title">
                    <div class="cart-page-heading">
                        <div>
                            <h1 id="cart-title">Keranjang</h1>
                            <p>{{ $cartCount }} Barang</p>
                        </div>
                        <a class="cart-catalog-link" href="{{ route('home') }}#koleksi">
                            <i data-lucide="arrow-left" aria-hidden="true"></i>
                            Lanjut belanja
                        </a>
                    </div>

                    @if (session('status'))
                        <div class="cart-alert cart-alert-success" role="status">{{ session('status') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="cart-alert cart-alert-error" role="alert">{{ session('error') }}</div>
                    @endif

                    @if ($cartItems->isNotEmpty())
                        <div class="cart-layout">
                            <div class="cart-items">
                                @foreach ($cartItems as $item)
                                    <article
                                        class="cart-item"
                                        data-cart-item
                                        data-book-id="{{ $item->id_books }}"
                                        data-price="{{ (float) $item->price }}"
                                        data-stock="{{ (int) $item->stock }}"
                                        data-quantity="{{ (int) $item->quantity }}"
                                    >
                                        <a class="cart-item-cover-link" href="{{ route('books.show', $item->id_books) }}">
                                            @if ($item->cover_image)
                                                <img class="cart-item-cover" src="{{ route('books.cover', $item->id_books, false) }}" alt="Sampul {{ $item->title }}">
                                            @else
                                                <span class="cart-item-cover-placeholder" role="img" aria-label="Sampul belum tersedia untuk {{ $item->title }}">
                                                    <i data-lucide="book-open" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                        </a>

                                        <div class="cart-item-copy">
                                            <a href="{{ route('books.show', $item->id_books) }}">
                                                <strong>{{ $item->title }}</strong>
                                            </a>
                                            <span>{{ $item->author }}</span>
                                            <span class="cart-item-price">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</span>
                                            <span class="cart-item-subtotal" data-cart-subtotal>
                                                Subtotal Rp {{ number_format((float) $item->price * (int) $item->quantity, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <div class="cart-item-controls">
                                            <form
                                                class="cart-quantity-form"
                                                method="POST"
                                                action="{{ route('cart.items.update', $item->id_books) }}"
                                                data-cart-update-form
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="button" data-cart-decrement aria-label="Kurangi jumlah {{ $item->title }}" title="Kurangi jumlah">
                                                    <i data-lucide="minus" aria-hidden="true"></i>
                                                </button>
                                                <input
                                                    type="text"
                                                    name="quantity"
                                                    value="{{ (int) $item->quantity }}"
                                                    readonly
                                                    aria-label="Jumlah {{ $item->title }}"
                                                    data-cart-quantity
                                                >
                                                <button type="button" data-cart-increment aria-label="Tambah jumlah {{ $item->title }}" title="Tambah jumlah" @disabled((int) $item->quantity >= (int) $item->stock)>
                                                    <i data-lucide="plus" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('cart.items.destroy', $item->id_books) }}" data-cart-delete-form>
                                                @csrf
                                                @method('DELETE')
                                                <button class="cart-remove-button" type="submit" aria-label="Hapus {{ $item->title }} dari keranjang" title="Hapus dari keranjang">
                                                    <i data-lucide="trash-2" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <aside class="cart-summary" aria-label="Ringkasan pembayaran">
                                <h2>Ringkasan</h2>
                                <div>
                                    <span>Subtotal</span>
                                    <strong>Rp {{ number_format((float) $cartTotal, 0, ',', '.') }}</strong>
                                </div>
                                <a href="{{ route('checkout') }}">Lanjut ke pembayaran</a>
                            </aside>
                        </div>
                    @else
                        <div class="cart-empty-state">
                            <i data-lucide="shopping-cart" aria-hidden="true"></i>
                            <strong>Keranjang kamu masih kosong</strong>
                            <span>Tambahkan buku yang ingin dibeli ke keranjang.</span>
                            <a href="{{ route('home') }}#koleksi">Jelajahi katalog</a>
                        </div>
                    @endif
                </section>
            </div>
        </main>
    </div>
</body>
</html>
