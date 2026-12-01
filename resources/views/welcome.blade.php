<!DOCTYPE html>
<html lang="id" class="page-home">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <meta name="description" content="Temukan pilihan buku terbaik yang dikurasi khusus untuk menemani perjalanan, pikiran, dan imajinasimu.">
    <title>Syabooks — Buku baik untuk hari-hari yang lebih bermakna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" id="top">
        <div class="header-inner">
            <a class="brand" href="#" aria-label="Syabooks, kembali ke beranda">
                <span class="brand-mark" aria-hidden="true">
                    <i data-lucide="book-open" aria-hidden="true"></i>
                </span>
                <span>syabooks</span>
            </a>

            <form class="header-search" method="GET" action="{{ route('collection.index') }}" role="search">
                <i data-lucide="search" aria-hidden="true"></i>
                <input
                    id="header-search-input"
                    type="search"
                    name="search"
                    placeholder="Cari judul buku atau nama penulis..."
                    value="{{ request('search') }}"
                >
                <button type="submit" aria-label="Cari">
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                </button>
            </form>

            <div class="header-actions">
                @if (auth()->user()?->role === 'admin')
                    <a class="header-icon" href="{{ route('admin.dashboard') }}" aria-label="Kembali ke dashboard admin" title="Kembali ke dashboard admin">
                        <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                    </a>
                @else
                    @auth
                        <a class="header-icon" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ $cartCount }} buku">
                            <i data-lucide="shopping-cart" aria-hidden="true"></i>
                            @if ($cartCount > 0)
                                <span class="cart-count" aria-hidden="true">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endauth
                    <a class="header-icon" href="{{ route('profile') }}" aria-label="Profil akun" title="Profil akun">
                        <i data-lucide="user" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main>
        <section class="hero shell" aria-labelledby="hero-title">
            <div class="hero-content">
                <p class="eyebrow">
                    <i data-lucide="sparkles" aria-hidden="true"></i>
                    Temukan cerita favoritmu
                </p>
                <h1 id="hero-title">Buku baik, untuk hari-hari yang lebih bermakna.</h1>
                <p class="hero-copy">Temukan pilihan buku terbaik yang dikurasi khusus untuk menemani perjalanan, pikiran, dan imajinasimu.</p>
                <div class="hero-actions">
                    <a class="button-primary" href="{{ route('collection.index') }}">
                        Katalog
                        <i data-lucide="arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="text-link" href="#cerita">Kenal lebih dekat</a>
                </div>
                <div class="reader-proof" role="group" aria-label="Rating pembeli 4,9 dari 5">
                    <div class="rating-overview">
                        <div class="rating-score">
                            <i class="rating-star" data-lucide="star" aria-hidden="true"></i>
                            <strong>4.9</strong>
                            <span>/ 5.0</span>
                        </div>
                        <p class="rating-satisfaction">98% pembeli merasa puas</p>
                        <p class="rating-counts">6.853 rating <span aria-hidden="true">·</span> 1.845 ulasan</p>
                    </div>
                    <div class="rating-distribution" role="img" aria-label="Distribusi rating: 5 bintang 6.532, 4 bintang 241, 3 bintang 42, 2 bintang 18, 1 bintang 20">
                        <div class="rating-row" aria-hidden="true">
                            <i class="rating-star" data-lucide="star"></i>
                            <span>5</span>
                            <span class="rating-bar"><span class="rating-fill rating-fill-953"></span></span>
                            <span class="rating-row-count">6.532</span>
                        </div>
                        <div class="rating-row" aria-hidden="true">
                            <i class="rating-star" data-lucide="star"></i>
                            <span>2</span>
                            <span class="rating-bar"><span class="rating-fill rating-fill-03"></span></span>
                            <span class="rating-row-count">18</span>
                        </div>
                        <div class="rating-row" aria-hidden="true">
                            <i class="rating-star" data-lucide="star"></i>
                            <span>4</span>
                            <span class="rating-bar"><span class="rating-fill rating-fill-35"></span></span>
                            <span class="rating-row-count">241</span>
                        </div>
                        <div class="rating-row" aria-hidden="true">
                            <i class="rating-star" data-lucide="star"></i>
                            <span>1</span>
                            <span class="rating-bar"><span class="rating-fill rating-fill-03"></span></span>
                            <span class="rating-row-count">20</span>
                        </div>
                        <div class="rating-row" aria-hidden="true">
                            <i class="rating-star" data-lucide="star"></i>
                            <span>3</span>
                            <span class="rating-bar"><span class="rating-fill rating-fill-06"></span></span>
                            <span class="rating-row-count">42</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-photo">
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Rak-rak penuh buku di sebuah toko buku yang hangat">
                </div>
                <div class="weekly-note">
                    <span class="note-icon" aria-hidden="true">
                        <i data-lucide="book-open"></i>
                    </span>
                    <div>
                        <span>Pilihan minggu ini</span>
                        <strong>25 buku penuh inspirasi</strong>
                    </div>
                </div>
                <blockquote class="hero-quote">“Membaca adalah cara paling tenang untuk menjelajah.”</blockquote>
            </div>
        </section>

        <section class="benefits" id="layanan" aria-label="Keunggulan layanan Syabooks">
            <div class="benefit-grid shell">
                <div class="benefit">
                    <i data-lucide="shield-check" aria-hidden="true"></i>
                    <div><strong>100% Original</strong><span>Garansi buku asli</span></div>
                </div>
                <div class="benefit">
                    <i data-lucide="truck" aria-hidden="true"></i>
                    <div><strong>Pengiriman cepat</strong><span>Diproses dalam 24 jam</span></div>
                </div>
                <div class="benefit">
                    <i data-lucide="package" aria-hidden="true"></i>
                    <div><strong>Packing aman</strong><span>Dikemas sepenuh hati</span></div>
                </div>
                <div class="benefit">
                    <i data-lucide="credit-card" aria-hidden="true"></i>
                    <div><strong>Pembayaran mudah</strong><span>Banyak pilihan metode</span></div>
                </div>
            </div>
        </section>

        <section class="section shell" id="koleksi" aria-labelledby="collection-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Koleksi buku Syabooks</p>
                    <h2 id="collection-title">Koleksi terbaru</h2>
                </div>
                <a class="section-link" href="{{ route('collection.index') }}">
                    Lihat semua
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="book-grid">
                @forelse ($books as $book)
                    <a class="book-card" href="{{ route('books.show', $book) }}" aria-label="Lihat detail buku {{ $book->title }}">
                        <div class="book-stage">
                            @if ($book->cover_image)
                                <img class="book-cover book-cover-photo" src="{{ route('books.cover', $book, false) }}" alt="Sampul {{ $book->title }}">
                            @else
                                <div class="book-cover book-cover-dynamic" role="img" aria-label="Sampul belum tersedia untuk {{ $book->title }}">
                                    <small>{{ $book->category?->category_name ?? 'Katalog' }}</small>
                                    <strong>{{ $book->title }}</strong>
                                    <span>{{ $book->author }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="book-details">
                            <p class="book-category">{{ $book->category?->category_name ?? 'Katalog' }}</p>
                            <h3>{{ $book->title }}</h3>
                            <p class="book-author">{{ $book->author }}</p>
                            <div class="book-price-stock">
                                <strong class="book-price">Rp {{ number_format((float) $book->price, 0, ',', '.') }}</strong>
                                <span class="book-availability {{ (int) $book->stock > 0 ? 'is-available' : 'is-unavailable' }}">
                                    {{ (int) $book->stock > 0 ? 'Tersedia' : 'Stok habis' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="book-empty-state">
                        <i data-lucide="book-open" aria-hidden="true"></i>
                        <strong>Belum ada buku di katalog</strong>
                        <p>Kami sedang menyiapkan koleksi buku terbaik untukmu. Silakan kembali lagi nanti.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="story-section" id="cerita" aria-labelledby="story-title">
            <div class="story-layout shell section">
                <div class="story-photo">
                    <img src="https://i.pinimg.com/736x/df/99/64/df9964d6649af3d2408f929f2385cdf1.jpg"Suasana nyaman di antara rak-rak buku Syabooks">
                </div>
                <div class="story-copy">
                    <p class="eyebrow">Cerita kami</p>
                    <h2 id="story-title">Lebih dari sekadar toko buku.</h2>
                    <p>Syabooks lahir dari keyakinan sederhana: buku yang tepat bisa datang di waktu yang tepat dan mengubah cara kita melihat dunia.</p>
                    <p>Kami mengkurasi setiap judul dengan penuh perhatian—dari cerita yang menghangatkan hati sampai gagasan yang membuka pikiran.</p>
                    <p>Dengan setiap buku yang kami kirim, kami berharap bisa menghadirkan pengalaman membaca yang lebih bermakna bagi setiap pembaca.</p>  
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-layout shell">
            <div>
                <a class="brand footer-brand" href="#" aria-label="Syabooks, kembali ke beranda">
                    <span class="brand-mark" aria-hidden="true">
                        <i data-lucide="book-open" aria-hidden="true"></i>
                    </span>
                    <span>syabooks</span>
                </a>
                <p class="footer-intro">Buku baik untuk hari-hari yang lebih bermakna.</p>
                <div class="social-links" aria-label="Media sosial">
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
                        </svg>
                    </a>
                    <a href="https://wa.me/" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.04 2a9.84 9.84 0 0 0-8.43 14.93L2 22l5.2-1.56A9.95 9.95 0 1 0 12.04 2Zm0 17.78a7.86 7.86 0 0 1-4.01-1.1l-.29-.17-3.08.93.96-3-.19-.31A7.84 7.84 0 1 1 12.04 19.78Zm4.3-5.87c-.24-.12-1.39-.69-1.61-.77-.21-.08-.37-.12-.53.12-.15.24-.61.77-.75.92-.14.16-.28.18-.52.06-.24-.12-1-.37-1.91-1.18-.71-.63-1.18-1.41-1.32-1.65-.14-.24-.01-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.53-1.28-.73-1.75-.19-.46-.38-.4-.53-.41h-.45c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.69 2.58 4.1 3.62.57.25 1.02.39 1.37.5.57.18 1.1.16 1.51.1.46-.07 1.39-.57 1.59-1.12.2-.55.2-1.02.14-1.12-.06-.1-.22-.16-.46-.28Z"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Jelajahi</h3>
                <nav class="footer-links" aria-label="Jelajahi">
                    <a href="{{ route('collection.index') }}">Katalog buku</a>
                    <a href="#koleksi">Buku terbaru</a>
                    <a href="#koleksi">Buku terlaris</a>
                    <a href="#koleksi">Pre-order</a>
                </nav>
            </div>
            <div class="footer-column">
                <h3>Bantuan</h3>
                <nav class="footer-links" aria-label="Bantuan">
                    <a href="">Cara belanja</a>
                    <a href="">Pengiriman</a>
                    <a href="">Pembayaran</a>
                    <a href="">Lacak pesanan</a>
                </nav>
            </div>
            <div class="footer-column">
                <h3>Kunjungi kami</h3>
                <div class="footer-links">
                    <address>Jl. Cerita No. 12, Jakarta Selatan 12730</address>
                    <a href="mailto:halo@syabooks.id">halo@syabooks.id</a>
                    <a href="tel:+6281234567890">+62 812 3456 7890</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom shell">
            <span>© {{ date('Y') }} Syabooks</span>            
        </div>
    </footer>
</body>
</html>
