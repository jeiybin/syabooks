<!DOCTYPE html>
<html lang="id" class="page-login">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <title>Masuk — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    <header class="login-header">
        <a class="brand" href="{{ route('home') }}" aria-label="Syabooks, kembali ke beranda">
            <span class="brand-mark" aria-hidden="true">
                <i data-lucide="book-open" aria-hidden="true"></i>
            </span>
            <span>syabooks.</span>
        </a>
        <a class="back-link" href="{{ route('home') }}">
            <i data-lucide="arrow-right" aria-hidden="true"></i>
            Kembali ke beranda
        </a>
    </header>

    <main class="login-layout">
        <section class="welcome-panel" aria-label="Selamat datang kembali">
            <div class="welcome-copy">
                <p class="eyebrow">Senang bertemu lagi</p>
                <h1>Cerita baik selalu menunggumu.</h1>
                <p>Masuk untuk melanjutkan perjalanan membaca dan menemukan kisah berikutnya.</p>
            </div>
        </section>

        <section class="form-panel" aria-labelledby="login-title">
            <div class="login-form-wrap">
                <p class="form-eyebrow">Akun Syabooks</p>
                <h2 class="form-heading" id="login-title">Selamat datang</h2>
                <p class="form-intro">Masuk dengan email atau username dan kata sandi akunmu.</p>

                <form class="login-form" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="field">
                        <label for="login">Email atau username</label>
                        <input
                            id="login"
                            name="login"
                            type="text"
                            value="{{ old('login') }}"
                            placeholder="Email atau username"
                            autocomplete="username"
                            required
                            autofocus
                            @if ($errors->has('login')) aria-invalid="true" aria-describedby="login-error" @endif
                        >
                        @error('login')
                            <p class="field-error" id="login-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                        >
                        @error('password')
                            <p class="field-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-options">
                        <a class="help-link" href="mailto:halo@syabooks.id?subject=Bantuan%20akun%20Syabooks">Butuh bantuan?</a>
                    </div>

                    <button class="submit-button" type="submit">
                        Masuk ke akun
                        <i data-lucide="arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="form-footer">Belum punya akun? <a href="{{ route('register') }}">Buat Akun</a></p>
            </div>
        </section>
    </main>
</body>
</html>
