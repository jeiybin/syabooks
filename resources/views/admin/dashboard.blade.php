<!DOCTYPE html>
<html lang="id" class="page-admin">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <title>Dashboard Admin — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/css/admin.css', 'resources/js/app.js'])
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-icon" aria-hidden="true">
                    <i data-lucide="book-open"></i>
                </span>
                <span class="admin-brand-name">syabooks<span>.</span><small>ADMIN CONSOLE</small></span>
            </a>

            <p class="admin-nav-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Menu utama">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                    Dashboard
                </a>
                <a class="{{ request()->routeIs('admin.books.*') ? 'is-active' : '' }}" href="{{ route('admin.books.index') }}" @if (request()->routeIs('admin.books.*')) aria-current="page" @endif>
                    <i data-lucide="book-open" aria-hidden="true"></i>
                    Katalog buku
                </a>
                <span class="admin-nav-disabled" aria-disabled="true">
                    <i data-lucide="shopping-bag" aria-hidden="true"></i>
                    Pesanan
                    <span class="admin-nav-soon">Nanti</span>
                </span>
                <span class="admin-nav-disabled" aria-disabled="true">
                    <i data-lucide="users" aria-hidden="true"></i>
                    Pengguna
                    <span class="admin-nav-soon">Nanti</span>
                </span>
            </nav>

            <div class="admin-sidebar-bottom">
                <div class="admin-sidebar-user">
                    <span class="admin-avatar" aria-hidden="true">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                    <span class="admin-user-copy">
                        <strong>{{ $user->username }}</strong>
                        <small>Administrator</small>
                    </span>
                </div>
                <a class="admin-sidebar-link" href="{{ route('home') }}">
                    <i data-lucide="house" aria-hidden="true"></i>
                    Lihat website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="admin-sidebar-link admin-logout" type="submit">
                        <i data-lucide="log-out" aria-hidden="true"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-breadcrumb">
                    <span>Syabooks</span>
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                    <strong>Dashboard</strong>
                </div>
                <a class="admin-profile-link" href="{{ route('profile') }}">
                    <span class="admin-avatar admin-avatar-small" aria-hidden="true">{{ strtoupper(substr($user->username, 0, 2)) }}</span>
                    <span>{{ $user->username }}</span>
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                </a>
            </header>

            <main class="admin-content">
                <section class="admin-welcome" aria-labelledby="admin-title">
                    <div class="admin-welcome-copy">
                        <span class="admin-eyebrow">
                            <i data-lucide="shield-check" aria-hidden="true"></i>
                            PANEL ADMINISTRATOR
                        </span>
                        <h1 id="admin-title">Selamat datang, {{ $user->username }}.</h1>
                        <p>Ringkasan aktivitas akun Syabooks dan akses ke pengelolaan toko.</p>
                    </div>
                    <div class="admin-welcome-decoration" aria-hidden="true">
                        <i data-lucide="book-open"></i>
                    </div>
                </section>

                <section class="admin-stats" aria-label="Ringkasan pengguna">
                    <article class="admin-stat-card">
                        <span class="admin-stat-icon admin-stat-icon-wine" aria-hidden="true">
                            <i data-lucide="users"></i>
                        </span>
                        <div>
                            <span class="admin-stat-label">Total akun</span>
                            <strong class="admin-stat-value">{{ number_format((int) $userCounts->sum(), 0, ',', '.') }}</strong>
                            <span class="admin-stat-note">Akun terdaftar</span>
                        </div>
                    </article>
                    <article class="admin-stat-card">
                        <span class="admin-stat-icon admin-stat-icon-rose" aria-hidden="true">
                            <i data-lucide="shield-check"></i>
                        </span>
                        <div>
                            <span class="admin-stat-label">Administrator</span>
                            <strong class="admin-stat-value">{{ number_format((int) $userCounts->get('admin', 0), 0, ',', '.') }}</strong>
                            <span class="admin-stat-note">Akun dengan akses admin</span>
                        </div>
                    </article>
                    <article class="admin-stat-card">
                        <span class="admin-stat-icon admin-stat-icon-sand" aria-hidden="true">
                            <i data-lucide="user"></i>
                        </span>
                        <div>
                            <span class="admin-stat-label">Pelanggan</span>
                            <strong class="admin-stat-value">{{ number_format((int) $userCounts->get('customer', 0), 0, ',', '.') }}</strong>
                            <span class="admin-stat-note">Akun pelanggan</span>
                        </div>
                    </article>
                </section>

                <section class="admin-management" aria-labelledby="management-title">
                    <div class="admin-section-heading">
                        <div>
                            <span class="admin-section-kicker">TOKO BUKU</span>
                            <h2 id="management-title">Area pengelolaan</h2>
                            <p>Modul admin yang sedang disiapkan untuk Syabooks.</p>
                        </div>
                        <span class="admin-module-count">2 modul direncanakan</span>
                    </div>

                    <div class="admin-module-grid">
                        <a class="admin-module-card admin-module-link" href="{{ route('admin.books.index') }}">
                            <span class="admin-module-icon" aria-hidden="true">
                                <i data-lucide="book-open"></i>
                            </span>
                            <div class="admin-module-copy">
                                <h3>Katalog buku</h3>
                                <p>Kelola informasi buku, kategori, harga, dan stok.</p>
                            </div>
                            <span class="admin-module-status">Buka katalog</span>
                        </a>
                        <article class="admin-module-card">
                            <span class="admin-module-icon admin-module-icon-rose" aria-hidden="true">
                                <i data-lucide="shopping-bag"></i>
                            </span>
                            <div class="admin-module-copy">
                                <h3>Pesanan</h3>
                                <p>Pantau pesanan pelanggan dan proses pemenuhannya.</p>
                            </div>
                            <span class="admin-module-status">Segera hadir</span>
                        </article>
                    </div>
                </section>

                <footer class="admin-footer">
                    <span>Syabooks Admin</span>
                    <a href="{{ route('home') }}">Kembali ke toko <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>
