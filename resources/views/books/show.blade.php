<!DOCTYPE html>
<html lang="id" class="page-book-detail">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <meta name="description" content="Detail buku {{ $book->title }} di Syabooks.">
    <title>{{ $book->title }} — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    <header class="book-detail-header">
        <div class="book-detail-header-inner">
            <a class="book-detail-brand" href="{{ route('home') }}">syabooks.</a>
            <a class="book-detail-back-link" href="{{ route('home') }}#koleksi">
                <i data-lucide="arrow-left" aria-hidden="true"></i>
                Kembali ke katalog
            </a>
        </div>
    </header>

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

    <main class="book-detail-shell">
        <nav class="book-detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('home') }}#koleksi">Koleksi</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $book->title }}</span>
        </nav>

        <section class="book-detail-layout" aria-labelledby="book-title">
            <div class="book-detail-cover-panel">
                @if ($book->cover_image)
                    <img
                        class="book-detail-cover"
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($book->cover_image) }}"
                        alt="Sampul {{ $book->title }}"
                    >
                @else
                    <div class="book-detail-cover-placeholder" role="img" aria-label="Sampul belum tersedia untuk {{ $book->title }}">
                        <i data-lucide="book-open" aria-hidden="true"></i>
                        <strong>{{ $book->title }}</strong>
                        <span>{{ $book->author }}</span>
                    </div>
                @endif
            </div>

            <div class="book-detail-content">
                <p class="book-detail-category">{{ $book->category?->category_name ?? 'Koleksi' }}</p>
                <h1 id="book-title">{{ $book->title }}</h1>
                <p class="book-detail-author">{{ $book->author }}</p>

                <div class="book-detail-price-stock">
                    <strong>Rp {{ number_format((float) $book->price, 0, ',', '.') }}</strong>
                    @if (auth()->user()?->role === 'customer')
                        <div class="book-detail-actions">
                            <form method="POST" action="{{ route('cart.items.store', $book) }}">
                                @csrf
                                <button
                                    class="book-detail-action-button"
                                    type="submit"
                                    aria-label="Tambahkan {{ $book->title }} ke keranjang"
                                    title="Tambah ke keranjang"
                                    @disabled((int) $book->stock < 1)
                                >
                                    <i data-lucide="shopping-cart" aria-hidden="true"></i>
                                </button>
                            </form>

                            <form
                                method="POST"
                                action="{{ $isInWishlist ? route('wishlist.items.destroy', $book) : route('wishlist.items.store', $book) }}"
                            >
                                @csrf
                                @if ($isInWishlist)
                                    @method('DELETE')
                                @endif
                                <button
                                    class="book-detail-action-button book-detail-wishlist-button {{ $isInWishlist ? 'is-saved' : '' }}"
                                    type="submit"
                                    aria-label="{{ $isInWishlist ? 'Hapus '.$book->title.' dari wishlist' : 'Tambahkan '.$book->title.' ke wishlist' }}"
                                    aria-pressed="{{ $isInWishlist ? 'true' : 'false' }}"
                                    title="{{ $isInWishlist ? 'Hapus dari wishlist' : 'Tambah ke wishlist' }}"
                                >
                                    <i data-lucide="heart" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <section class="book-detail-description" aria-labelledby="description-title">
                    <h2 id="description-title">Deskripsi buku</h2>
                    <p>{{ $book->description ?: 'Deskripsi buku belum tersedia.' }}</p>
                </section>

                <dl class="book-detail-metadata">
                    <div>
                        <dt>Penerbit</dt>
                        <dd>{{ $book->publisher ?: 'Belum dicantumkan' }}</dd>
                    </div>
                    <div>
                        <dt>ISBN</dt>
                        <dd>{{ $book->isbn ?: 'Belum dicantumkan' }}</dd>
                    </div>
                    <div>
                        <dt>Kategori</dt>
                        <dd>{{ $book->category?->category_name ?? 'Kategori tidak tersedia' }}</dd>
                    </div>
                    <div>
                        <dt>Stok</dt>
                        <dd>{{ number_format((int) $book->stock, 0, ',', '.') }} buku</dd>
                    </div>
                </dl>

                <a class="book-detail-catalog-button" href="{{ route('home') }}#koleksi">
                    Lihat koleksi lainnya
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    </main>
</body>
</html>
