<!DOCTYPE html>
<html lang="id" class="page-profile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#390d1b">
    <title>Profil Akun — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" id="top">
        <div class="header-inner">
            <div class="profile-header-brand">
                <button class="account-drawer-toggle header-icon" type="button" aria-label="Buka menu akun" title="Buka menu akun" aria-expanded="false" aria-controls="account-drawer-panel">
                    <i data-lucide="menu" aria-hidden="true"></i>
                </button>
                <a class="brand profile-brand" href="{{ route('home') }}">syabooks</a>
            </div>

            <div class="header-actions">
                @if ($user->role === 'admin')
                    <a class="header-icon" href="{{ route('admin.dashboard') }}" aria-label="Dashboard admin" title="Dashboard admin">
                        <i data-lucide="layout-dashboard" aria-hidden="true"></i>
                    </a>
                @else
                    <a class="header-icon" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ $cartCount }} buku">
                        <i data-lucide="shopping-cart" aria-hidden="true"></i>
                        @if ($cartCount > 0)
                            <span class="cart-count" aria-hidden="true">{{ $cartCount }}</span>
                        @endif
                    </a>
                @endif
            </div>
        </div>
    </header>

    @include('profile.partials.account-drawer', ['activeSection' => 'profile'])

    @if (session('status'))
        <div class="book-action-toast is-success" role="status" aria-live="polite" data-book-action-toast>
            <span>{{ session('status') }}</span>
            <button type="button" class="book-action-toast-dismiss" aria-label="Tutup notifikasi" data-toast-dismiss>
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    <div class="profile-layout">
        <main class="profile-main">
            <div class="profile-content">
                <section aria-labelledby="profile-title">
                    <p class="profile-eyebrow">AKUN SAYA</p>
                    <h1 class="profile-greeting" id="profile-title">Halo, {{ $user->username }}.</h1>
                </section>

                <section class="personal-card" id="informasi-pribadi" aria-labelledby="personal-title">
                    <div class="personal-heading">
                        <div>
                            <h2 id="personal-title">Informasi pribadi</h2>
                            <p>Data yang terhubung ke akunmu.</p>
                        </div>
                        <button class="edit-profile-button" type="button" data-profile-edit-button aria-expanded="false">Edit profil</button>
                    </div>
                    <form class="profile-edit-form {{ $errors->any() ? 'is-editing' : '' }}" method="POST" action="{{ route('profile.update') }}" data-profile-edit-form>
                        @csrf
                        @method('PATCH')
                        <dl class="personal-grid" data-profile-details>
                            <div class="personal-field">
                                <dt>Username</dt>
                                <dd>
                                    <span class="profile-view-value" data-profile-view-value>{{ $user->username }}</span>
                                    <input class="profile-inline-input" type="text" name="username" value="{{ old('username', $user->username) }}" maxlength="50" readonly data-original-value="{{ $user->username }}" required>
                                </dd>
                                @error('username')
                                    <small class="profile-field-error">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="personal-field">
                                <dt>Email</dt>
                                <dd>
                                    <span class="profile-view-value" data-profile-view-value>{{ $user->email }}</span>
                                    <input class="profile-inline-input" type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="100" readonly data-original-value="{{ $user->email }}" required>
                                </dd>
                                @error('email')
                                    <small class="profile-field-error">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="personal-field">
                                <dt>Nomor telepon</dt>
                                <dd>
                                    <span class="profile-view-value" data-profile-view-value>{{ $user->phone ?: 'Belum diisi' }}</span>
                                    <input class="profile-inline-input" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="Belum diisi" readonly data-original-value="{{ $user->phone }}">
                                </dd>
                                @error('phone')
                                    <small class="profile-field-error">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="personal-field">
                                <dt>Tanggal lahir</dt>
                                <dd>
                                    <span class="profile-view-value" data-profile-view-value>
                                        {{ $user->date_of_birth ? $user->date_of_birth->format('d/m/Y') : 'Belum diisi' }}
                                    </span>
                                    <input class="profile-inline-input profile-date-input" type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" readonly data-original-value="{{ $user->date_of_birth?->format('Y-m-d') }}">
                                </dd>
                                @error('date_of_birth')
                                    <small class="profile-field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </dl>
                        <div class="profile-edit-actions">
                            <button class="edit-profile-cancel" type="button" data-profile-edit-cancel>Batal</button>
                            <button class="edit-profile-save" type="submit">Simpan perubahan</button>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>