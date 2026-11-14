<!DOCTYPE html>
<html lang="id" class="page-admin">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <title>Katalog Buku — Syabooks Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/css/admin.css', 'resources/js/app.js'])
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-icon" aria-hidden="true"><i data-lucide="book-open"></i></span>
                <span class="admin-brand-name">syabooks<span>.</span><small>ADMIN CONSOLE</small></span>
            </a>

            <p class="admin-nav-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Menu utama">
                <a href="{{ route('admin.dashboard') }}">
                    <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                    Dashboard
                </a>
                <a class="is-active" href="{{ route('admin.books.index') }}" aria-current="page">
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
                    <span class="admin-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->username, 0, 2)) }}</span>
                    <span class="admin-user-copy">
                        <strong>{{ auth()->user()->username }}</strong>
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
                    <a href="{{ route('admin.dashboard') }}">Syabooks</a>
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                    <strong>Katalog buku</strong>
                </div>
                <a class="admin-profile-link" href="{{ route('profile') }}">
                    <span class="admin-avatar admin-avatar-small" aria-hidden="true">{{ strtoupper(substr(auth()->user()->username, 0, 2)) }}</span>
                    <span>{{ auth()->user()->username }}</span>
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                </a>
            </header>

            <main class="admin-content">
                <section class="catalog-heading">
                    <div>
                        <span class="admin-eyebrow"><i data-lucide="book-open" aria-hidden="true"></i> TOKO BUKU</span>
                        <h1>Katalog buku</h1>
                        <p>Kelola koleksi, informasi, harga, dan stok buku Syabooks.</p>
                    </div>
                    <a class="catalog-primary-button" href="{{ route('admin.books.create') }}">
                        <i data-lucide="plus" aria-hidden="true"></i>
                        Tambah buku
                    </a>
                </section>

                @if (session('status'))
                    <div class="catalog-alert catalog-alert-success" role="status">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="catalog-alert catalog-alert-error" role="alert">{{ session('error') }}</div>
                @endif

                <section class="catalog-stats" aria-label="Ringkasan katalog">
                    <article class="catalog-stat">
                        <span class="catalog-stat-icon"><i data-lucide="library-big" aria-hidden="true"></i></span>
                        <div><span>Total judul</span><strong>{{ number_format($totalBooks, 0, ',', '.') }}</strong></div>
                    </article>
                    <article class="catalog-stat">
                        <span class="catalog-stat-icon catalog-stat-icon-rose"><i data-lucide="boxes" aria-hidden="true"></i></span>
                        <div><span>Total stok</span><strong>{{ number_format((int) $totalStock, 0, ',', '.') }}</strong></div>
                    </article>
                    <article class="catalog-stat">
                        <span class="catalog-stat-icon catalog-stat-icon-sand"><i data-lucide="triangle-alert" aria-hidden="true"></i></span>
                        <div><span>Stok menipis</span><strong>{{ number_format($lowStockBooks, 0, ',', '.') }}</strong></div>
                    </article>
                </section>

                <section class="catalog-panel" aria-labelledby="book-list-title">
                    <div class="catalog-panel-heading">
                        <div>
                            <span class="catalog-section-kicker">KOLEKSI</span>
                            <h2 id="book-list-title">Daftar buku</h2>
                            <p>Gunakan pencarian atau kategori untuk menemukan buku.</p>
                        </div>
                        <span class="catalog-result-count">{{ $books->total() }} buku</span>
                    </div>

                    <form class="catalog-filters" method="GET" action="{{ route('admin.books.index') }}">
                        <label class="catalog-search">
                            <i data-lucide="search" aria-hidden="true"></i>
                            <span class="sr-only">Cari buku</span>
                            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, penerbit, atau ISBN...">
                        </label>
                        <label class="catalog-category-select">
                            <span class="sr-only">Filter kategori</span>
                            <select name="id_categories">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id_categories }}" @selected((string) request('id_categories') === (string) $category->id_categories)>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <button class="catalog-secondary-button" type="submit">Terapkan</button>
                        @if (request()->hasAny(['search', 'id_categories']))
                            <a class="catalog-clear-filter" href="{{ route('admin.books.index') }}">Reset</a>
                        @endif
                    </form>

                    <div class="catalog-table-scroll">
                        <table class="catalog-table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Sampul</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Penulis</th>
                                    <th scope="col">Penerbit</th>
                                    <th scope="col">ISBN</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Stok</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col"><span class="sr-only">Aksi</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($books as $book)
                                    <tr>
                                        <td class="catalog-id">#{{ $book->id_books }}</td>
                                        <td>
                                            @if ($book->cover_image)
                                                <img class="catalog-cover" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($book->cover_image) }}" alt="Sampul {{ $book->title }}">
                                            @else
                                                <span class="catalog-cover-placeholder" aria-label="Sampul belum tersedia"><i data-lucide="book-open" aria-hidden="true"></i></span>
                                            @endif
                                        </td>
                                        <td class="catalog-book-title">{{ $book->title }}</td>
                                        <td>
                                            <span class="catalog-category-name">{{ $book->category?->category_name ?? 'Kategori tidak tersedia' }}</span>
                                            <small class="catalog-muted">ID {{ $book->id_categories }}</small>
                                        </td>
                                        <td>{{ $book->author }}</td>
                                        <td>{{ $book->publisher ?: '—' }}</td>
                                        <td>{{ $book->isbn ?: '—' }}</td>
                                        <td class="catalog-price">Rp {{ number_format((float) $book->price, 0, ',', '.') }}</td>
                                        <td><span class="catalog-stock {{ (int) $book->stock <= 5 ? 'is-low' : '' }}">{{ number_format((int) $book->stock, 0, ',', '.') }}</span></td>
                                        <td class="catalog-description" title="{{ $book->description }}">{{ \Illuminate\Support\Str::limit($book->description ?: '—', 64) }}</td>
                                        <td>
                                            <div class="catalog-row-actions">
                                                <a class="catalog-icon-button" href="{{ route('admin.books.edit', $book) }}" aria-label="Edit {{ $book->title }}" title="Edit buku">
                                                    <i data-lucide="pencil" aria-hidden="true"></i>
                                                </a>
                                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="catalog-icon-button catalog-delete-button" type="submit" aria-label="Hapus {{ $book->title }}" title="Hapus buku">
                                                        <i data-lucide="trash-2" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="catalog-empty" colspan="12">
                                            <span class="catalog-empty-icon"><i data-lucide="book-open-check" aria-hidden="true"></i></span>
                                            <strong>{{ request()->hasAny(['search', 'id_categories']) ? 'Buku tidak ditemukan' : 'Belum ada buku di katalog' }}</strong>
                                            <span>{{ request()->hasAny(['search', 'id_categories']) ? 'Coba ubah kata pencarian atau filter kategori.' : 'Tambahkan buku pertama untuk mulai mengisi koleksi Syabooks.' }}</span>
                                            @if (! request()->hasAny(['search', 'id_categories']))
                                                <a class="catalog-primary-button" href="{{ route('admin.books.create') }}">Tambah buku</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($books->hasPages())
                        <div class="catalog-pagination">{{ $books->links() }}</div>
                    @endif
                </section>

                <footer class="admin-footer">
                    <span>Syabooks Admin</span>
                    <a href="{{ route('admin.dashboard') }}">Kembali ke dashboard <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>
