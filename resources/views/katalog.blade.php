<!DOCTYPE html>
<html lang="id" class="page-home page-collection">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <meta name="description" content="Jelajahi seluruh koleksi buku Syabooks.">
    <title>Koleksi Buku — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body class="collection-page">
    <header class="site-header" id="top">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Syabooks, kembali ke beranda">
                <span class="brand-mark" aria-hidden="true">
                    <i data-lucide="book-open" aria-hidden="true"></i>
                </span>
                <span>syabooks</span>
            </a>

            <div class="header-actions">
                <a class="collection-nav-link" href="{{ route('collection.index') }}" aria-current="page">Koleksi</a>
                @if (auth()->user()?->role === 'admin')
                    <a class="header-icon" href="{{ route('admin.dashboard') }}" aria-label="Kembali ke dashboard admin" title="Kembali ke dashboard admin">
                        <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                    </a>
                @elseif (auth()->user()?->role === 'customer')
                    <a class="header-icon" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ $cartCount }} buku">
                        <i data-lucide="shopping-cart" aria-hidden="true"></i>
                        @if ($cartCount > 0)
                            <span class="cart-count" aria-hidden="true">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a class="header-icon" href="{{ route('profile') }}" aria-label="Profil akun" title="Profil akun">
                        <i data-lucide="user" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="collection-main">
        <section class="section shell collection-section" aria-labelledby="collection-title">
            <div class="collection-heading">
                <div>
                    <p class="eyebrow">Koleksi buku Syabooks</p>
                    <h1 id="collection-title">Jelajahi Katalog</h1>
                    <p class="collection-result-count">{{ number_format($books->total(), 0, ',', '.') }} buku</p>
                </div>
                <a class="collection-home-link" href="{{ route('home') }}">Kembali ke beranda</a>
            </div>

            <form class="collection-filters" method="GET" action="{{ route('collection.index') }}">
                <label class="collection-search">
                    <i data-lucide="search" aria-hidden="true"></i>
                    <span class="sr-only">Cari berdasarkan judul atau penulis</span>
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul buku atau nama penulis..."
                    >
                </label>
                <label class="collection-category">
                    <span class="sr-only">Filter kategori</span>
                    <select name="id_categories" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_categories }}" @selected((string) request('id_categories') === (string) $category->id_categories)>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button class="collection-search-button" type="submit">
                    <i data-lucide="search" aria-hidden="true"></i>
                    Cari
                </button>
                @if (request()->hasAny(['search', 'id_categories']))
                    <a class="collection-reset-link" href="{{ route('collection.index') }}">Reset</a>
                @endif
            </form>

            @if ($books->isNotEmpty())
                <div class="book-grid collection-grid">
                    @foreach ($books as $book)
                        <article class="book-card collection-book-card">
                            <a class="collection-book-cover-link" href="{{ route('books.show', $book) }}" aria-label="Lihat detail buku {{ $book->title }}">
                                <div class="book-stage">
                                    @if ($book->cover_image)
                                        <img class="book-cover book-cover-photo" src="{{ route('books.cover', $book, false) }}" alt="Sampul {{ $book->title }}">
                                    @else
                                        <div class="book-cover book-cover-dynamic" role="img" aria-label="Sampul belum tersedia untuk {{ $book->title }}">
                                            <small>{{ $book->category?->category_name ?? 'KOLEKSI' }}</small>
                                            <strong>{{ $book->title }}</strong>
                                            <span>{{ $book->author }}</span>
                                        </div>
                                    @endif
                                </div>
                            </a>
                            <div class="book-details">
                                <p class="book-category">{{ $book->category?->category_name ?? 'Koleksi' }}</p>
                                <h2><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h2>
                                <p class="book-author">{{ $book->author }}</p>
                                <div class="book-price-stock">
                                    <strong class="book-price">Rp {{ number_format((float) $book->price, 0, ',', '.') }}</strong>
                                    @if ((int) $book->stock > 0)
                                        <span class="book-availability is-available">Tersedia</span>
                                    @else
                                        <span class="book-availability is-unavailable">Stok habis</span>
                                    @endif
                                </div>
                                <div class="collection-book-actions">
                                    <a class="collection-detail-button" href="{{ route('books.show', $book) }}">Lihat detail</a>
                                    @if (auth()->guest() || auth()->user()?->role === 'customer')
                                        <form method="POST" action="{{ route('cart.items.store', $book) }}">
                                            @csrf
                                            <button
                                                class="collection-cart-button"
                                                type="submit"
                                                aria-label="Tambahkan {{ $book->title }} ke keranjang"
                                                title="Tambah ke keranjang"
                                                @disabled((int) $book->stock < 1)
                                            >
                                                <i data-lucide="shopping-cart" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($books->total() > 0)
                    <nav class="collection-pagination" aria-label="Navigasi halaman koleksi">
                        @if ($books->hasPages())
                            @if ($books->onFirstPage())
                                <span class="is-disabled" aria-disabled="true">Sebelumnya</span>
                            @else
                                <a href="{{ $books->previousPageUrl() }}">Sebelumnya</a>
                            @endif
                        @endif

                        @foreach ($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                            @if ($page === $books->currentPage())
                                <span class="is-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($books->hasPages())
                            @if ($books->hasMorePages())
                                <a href="{{ $books->nextPageUrl() }}">Berikutnya</a>
                            @else
                                <span class="is-disabled" aria-disabled="true">Berikutnya</span>
                            @endif
                        @endif
                    </nav>
                @endif
            @else
                <div class="collection-empty-state">
                    <i data-lucide="book-open" aria-hidden="true"></i>
                    <strong>Buku tidak ditemukan</strong>
                    <span>Coba ubah kata pencarian atau pilih kategori lain.</span>
                    <a href="{{ route('collection.index') }}">Lihat semua koleksi</a>
                </div>
            @endif
        </section>
    </main>
</body>
</html>