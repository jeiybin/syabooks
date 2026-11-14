<!DOCTYPE html>
<html lang="id" class="page-admin">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <title>{{ $isEditing ? 'Edit Buku' : 'Tambah Buku' }} — Syabooks Admin</title>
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
                    <a href="{{ route('admin.books.index') }}">Katalog buku</a>
                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                    <strong>{{ $isEditing ? 'Edit buku' : 'Tambah buku' }}</strong>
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
                        <span class="admin-eyebrow"><i data-lucide="book-open" aria-hidden="true"></i> DATA KOLEKSI</span>
                        <h1>{{ $isEditing ? 'Edit buku' : 'Tambah buku baru' }}</h1>
                        <p>Lengkapi detail buku sesuai informasi pada katalog.</p>
                    </div>
                    <a class="catalog-back-link" href="{{ route('admin.books.index') }}">
                        <i data-lucide="arrow-left" aria-hidden="true"></i>
                        Kembali ke katalog
                    </a>
                </section>

                @if ($categories->isEmpty())
                    <div class="catalog-alert catalog-alert-error" role="alert">
                        Belum ada kategori. Tambahkan kategori terlebih dahulu dari halaman katalog.
                    </div>
                @endif

                <section class="catalog-form-panel" aria-label="Form buku">
                    <form method="POST" action="{{ $isEditing ? route('admin.books.update', $book) : route('admin.books.store') }}" enctype="multipart/form-data">
                        @csrf
                        @if ($isEditing)
                            @method('PUT')
                        @endif

                        <div class="catalog-form-grid">
                            <label class="catalog-field">
                                <span>Judul buku <b>*</b></span>
                                <input name="title" type="text" value="{{ old('title', $book->title) }}" maxlength="200" required>
                                @error('title') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>Kategori <b>*</b></span>
                                <select name="id_categories" required>
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id_categories }}" @selected((string) old('id_categories', $book->id_categories) === (string) $category->id_categories)>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_categories') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>Penulis <b>*</b></span>
                                <input name="author" type="text" value="{{ old('author', $book->author) }}" maxlength="150" required>
                                @error('author') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>Penerbit</span>
                                <input name="publisher" type="text" value="{{ old('publisher', $book->publisher) }}" maxlength="150">
                                @error('publisher') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>ISBN</span>
                                <input name="isbn" type="text" value="{{ old('isbn', $book->isbn) }}" maxlength="30">
                                @error('isbn') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>Harga (Rp) <b>*</b></span>
                                <input name="price" type="number" value="{{ old('price', $book->price) }}" min="0" max="9999999999.99" step="0.01" required>
                                @error('price') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>Stok</span>
                                <input name="stock" type="number" value="{{ old('stock', $book->stock ?? 0) }}" min="0" step="1">
                                @error('stock') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field">
                                <span>Sampul buku</span>
                                <input name="cover_image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                <small>JPG, PNG, atau WEBP; maksimal 2 MB.</small>
                                @if ($book->cover_image)
                                    <img class="catalog-form-cover" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($book->cover_image) }}" alt="Sampul {{ $book->title }}">
                                @endif
                                @error('cover_image') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>

                            <label class="catalog-field catalog-field-wide">
                                <span>Deskripsi</span>
                                <textarea name="description" rows="5">{{ old('description', $book->description) }}</textarea>
                                @error('description') <small class="catalog-field-error">{{ $message }}</small> @enderror
                            </label>
                        </div>

                        <div class="catalog-form-actions">
                            <a class="catalog-back-link" href="{{ route('admin.books.index') }}">Batal</a>
                            <button class="catalog-primary-button" type="submit" @disabled($categories->isEmpty())>
                                <i data-lucide="{{ $isEditing ? 'save' : 'plus' }}" aria-hidden="true"></i>
                                {{ $isEditing ? 'Simpan perubahan' : 'Simpan buku' }}
                            </button>
                        </div>
                    </form>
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
