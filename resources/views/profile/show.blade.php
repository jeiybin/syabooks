<!DOCTYPE html>
<html lang="id" class="page-profile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <title>Profil Akun — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    @php($roleLabel = $user->role === 'admin' ? 'Administrator' : 'Pelanggan')

    <header class="site-header" id="top">
        <div class="header-inner">
            <div class="profile-header-brand">
                <button class="account-drawer-toggle header-icon" type="button" aria-label="Buka menu akun" title="Buka menu akun" aria-expanded="false" aria-controls="account-drawer-panel">
                    <i data-lucide="menu" aria-hidden="true"></i>
                </button>
                <a class="brand profile-brand" href="{{ route('home') }}">syabooks.</a>
            </div>

            <div class="header-actions">
                <a class="header-icon" href="{{ route('home') }}#koleksi" aria-label="Keranjang, 2 buku">
                    <i data-lucide="shopping-cart" aria-hidden="true"></i>
                    <span class="cart-count" aria-hidden="true">2</span>
                </a>
            </div>
        </div>
    </header>

    <div class="account-drawer" id="account-drawer" aria-hidden="true">
        <button class="account-drawer-backdrop" type="button" tabindex="-1" aria-label="Tutup menu akun"></button>
        <aside class="account-sidebar" id="account-drawer-panel" role="dialog" aria-modal="true" aria-label="Navigasi akun">
            <button class="account-drawer-close" type="button" aria-label="Tutup menu akun">
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
            <div class="sidebar-user">
                <div class="sidebar-avatar" aria-hidden="true">{{ strtoupper(substr($user->username, 0, 2)) }}</div>
                <strong>{{ $user->username }}</strong>
                <span>{{ $roleLabel }} Syabooks</span>
            </div>

            <nav class="account-nav" aria-label="Navigasi akun">
                <a href="{{ route('home') }}#">
                    <i data-lucide="house" aria-hidden="true"></i>
                    Beranda
                </a>

                @if ($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-lucide="shield-check" aria-hidden="true"></i>
                        Dashboard admin
                    </a>
                @endif

                <a href="{{ route('profile') }}" aria-current="page">
                    <i data-lucide="user" aria-hidden="true"></i>
                    Profil saya
                </a>
                <a href="{{ route('home') }}#layanan">
                    <i data-lucide="shopping-bag" aria-hidden="true"></i>
                    Pesanan
                </a>
                <a href="{{ route('home') }}#layanan">
                    <i data-lucide="map-pin" aria-hidden="true"></i>
                    Alamat
                </a>
                <form class="account-nav-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="account-nav-button" type="submit">
                        <i data-lucide="log-out" aria-hidden="true"></i>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>
    </div>

    <div class="profile-layout">
        <main class="profile-main">
            <div class="profile-content">
                <section aria-labelledby="profile-title">
                    <p class="profile-eyebrow">AKUN SAYA</p>
                    <h1 class="profile-greeting" id="profile-title">Halo, {{ $user->username }}.</h1>
                </section>

                @if ($user->role === 'customer')
                    <section class="account-stats" aria-label="Ringkasan akun">
                        <a class="account-stat" href="#wishlist" aria-label="Wishlist, {{ $wishlistBooks->count() }} buku">
                            <span class="stat-icon" aria-hidden="true">
                                <i data-lucide="heart" aria-hidden="true"></i>
                            </span>
                            <span class="stat-copy"><strong>{{ $wishlistBooks->count() }}</strong><span>Wishlist</span></span>
                        </a>
                    </section>

                    <section class="wishlist-section" id="wishlist" aria-labelledby="wishlist-title">
                        <div class="wishlist-heading">
                            <div>
                                <p class="profile-eyebrow">KOLEKSI PRIBADI</p>
                                <h2 id="wishlist-title">Wishlist saya</h2>
                                <p>Buku yang kamu simpan untuk dibaca nanti.</p>
                            </div>
                            <span class="wishlist-count">{{ $wishlistBooks->count() }} buku</span>
                        </div>

                        @if ($wishlistBooks->isNotEmpty())
                            <div class="wishlist-list">
                                @foreach ($wishlistBooks as $book)
                                    <article class="wishlist-item">
                                        <a class="wishlist-item-link" href="{{ route('books.show', $book) }}">
                                            @if ($book->cover_image)
                                                <img
                                                    class="wishlist-item-cover"
                                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($book->cover_image) }}"
                                                    alt="Sampul {{ $book->title }}"
                                                >
                                            @else
                                                <span class="wishlist-item-cover-placeholder" aria-hidden="true">
                                                    <i data-lucide="book-open"></i>
                                                </span>
                                            @endif
                                            <span class="wishlist-item-copy">
                                                <span class="wishlist-item-category">{{ $book->category?->category_name ?? 'Koleksi' }}</span>
                                                <strong>{{ $book->title }}</strong>
                                                <span class="wishlist-item-author">{{ $book->author }}</span>
                                                <span class="wishlist-item-price">Rp {{ number_format((float) $book->price, 0, ',', '.') }}</span>
                                            </span>
                                        </a>
                                        <form method="POST" action="{{ route('wishlist.items.destroy', $book) }}">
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
                @endif

                <section class="personal-card" id="informasi-pribadi" aria-labelledby="personal-title">
                    <div class="personal-heading">
                        <div>
                            <h2 id="personal-title">Informasi pribadi</h2>
                            <p>Data yang terhubung ke akunmu.</p>
                        </div>
                        <button class="edit-profile-button" type="button" disabled title="Fitur edit profil belum tersedia">Edit profil</button>
                    </div>
                    <dl class="personal-grid">
                        <div class="personal-field">
                            <dt>Username</dt>
                            <dd>{{ $user->username }}</dd>
                        </div>
                        <div class="personal-field">
                            <dt>Email</dt>
                            <dd>{{ $user->email }}</dd>
                        </div>
                        <div class="personal-field">
                            <dt>Nomor telepon</dt>
                            <dd>Belum diisi</dd>
                        </div>
                        <div class="personal-field">
                            <dt>Tanggal lahir</dt>
                            <dd>Belum diisi</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </main>
    </div>
    <script>
        const accountDrawer = document.querySelector('#account-drawer');
        const accountDrawerPanel = document.querySelector('#account-drawer-panel');
        const accountDrawerToggle = document.querySelector('.account-drawer-toggle');
        const accountDrawerClose = document.querySelector('.account-drawer-close');
        const accountDrawerBackdrop = document.querySelector('.account-drawer-backdrop');

        const closeAccountDrawer = () => {
            accountDrawer.classList.remove('is-open');
            accountDrawer.setAttribute('aria-hidden', 'true');
            accountDrawerToggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('account-drawer-open');
            accountDrawerToggle.focus();
        };

        accountDrawerToggle.addEventListener('click', () => {
            if (accountDrawer.classList.contains('is-open')) {
                closeAccountDrawer();
                return;
            }

            accountDrawer.classList.add('is-open');
            accountDrawer.setAttribute('aria-hidden', 'false');
            accountDrawerToggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('account-drawer-open');
            accountDrawerClose.focus();
        });

        accountDrawerClose.addEventListener('click', closeAccountDrawer);
        accountDrawerBackdrop.addEventListener('click', closeAccountDrawer);

        accountDrawer.addEventListener('click', (event) => {
            if (event.target.closest('.account-nav a')) {
                closeAccountDrawer();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (!accountDrawer.classList.contains('is-open')) {
                return;
            }

            if (event.key === 'Escape') {
                closeAccountDrawer();
                return;
            }

            if (event.key === 'Tab') {
                const focusableElements = accountDrawerPanel.querySelectorAll(
                    'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
                );
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (event.shiftKey && document.activeElement === firstElement) {
                    event.preventDefault();
                    lastElement.focus();
                } else if (!event.shiftKey && document.activeElement === lastElement) {
                    event.preventDefault();
                    firstElement.focus();
                }
            }
        });
    </script>
</body>
</html>