<!DOCTYPE html>
<html lang="id" class="page-profile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#390d1b">
    <title>Wishlist — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body class="wishlist-page">
    <header class="site-header" id="top">
        <div class="header-inner">
            <div class="profile-header-brand">
                <button class="account-drawer-toggle header-icon" type="button" aria-label="Buka menu akun" title="Buka menu akun" aria-expanded="false" aria-controls="account-drawer-panel">
                    <i data-lucide="menu" aria-hidden="true"></i>
                </button>
                <a class="brand profile-brand" href="{{ route('home') }}">syabooks</a>
            </div>
        </div>
    </header>

    @include('profile.partials.account-drawer', ['activeSection' => 'wishlist'])

    <div class="profile-layout">
        <main class="profile-main wishlist-main">
            <div class="profile-content wishlist-content">
                <section class="wishlist-section" aria-labelledby="wishlist-title">
                    <div class="wishlist-page-heading">
                        <div>
                            <h1 id="wishlist-title">Wishlist</h1>
                            <p>{{ $wishlistBooks->count() }} Barang</p>
                        </div>
                    </div>

                    @if ($wishlistBooks->isNotEmpty())
                        <div class="wishlist-list">
                            @foreach ($wishlistBooks as $book)
                                <article class="wishlist-item">
                                    <a class="wishlist-item-link" href="{{ route('books.show', $book) }}">
                                        <div class="wishlist-item-cover-stage">
                                            @if ($book->cover_image)
                                                <img
                                                    class="wishlist-item-cover"
                                                    src="{{ route('books.cover', $book, false) }}"
                                                    alt="Sampul {{ $book->title }}"
                                                >
                                            @else
                                                <span class="wishlist-item-cover-placeholder" role="img" aria-label="Sampul belum tersedia untuk {{ $book->title }}">
                                                    <i data-lucide="book-open" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                            <span class="wishlist-category-badge">{{ $book->category?->category_name ?? 'Koleksi' }}</span>
                                        </div>
                                        <span class="wishlist-item-copy">
                                            <span class="wishlist-item-meta">
                                                <i data-lucide="star" aria-hidden="true"></i>
                                                <span>Belum ada rating</span>
                                                <span aria-hidden="true">·</span>
                                                <span>Stok {{ number_format((int) $book->stock, 0, ',', '.') }}</span>
                                            </span>
                                            <span class="wishlist-item-author">{{ $book->author }}</span>
                                            <strong>{{ $book->title }}</strong>
                                            <span class="wishlist-item-price">Rp {{ number_format((float) $book->price, 0, ',', '.') }}</span>
                                        </span>
                                    </a>
                                    <form class="wishlist-remove-form" method="POST" action="{{ route('wishlist.items.destroy', $book) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="wishlist-remove-button"
                                            type="submit"
                                            aria-label="Hapus {{ $book->title }} dari wishlist"
                                            title="Hapus dari wishlist"
                                        >
                                            <i data-lucide="heart" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="wishlist-empty-state">
                            <i data-lucide="heart" aria-hidden="true"></i>
                            <strong>Wishlist kamu masih kosong</strong>
                            <span>Simpan buku yang kamu suka, lalu temukan semuanya di sini.</span>
                            <a href="{{ route('home') }}#koleksi">Jelajahi katalog</a>
                        </div>
                    @endif
                </section>
            </div>
        </main>
    </div>
</body>
</html>
