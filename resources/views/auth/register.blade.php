<!DOCTYPE html>
<html lang="id" class="page-register">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f3ed">
    <title>Buat Akun — Syabooks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    <header class="register-header">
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

    <main class="register-layout">
        <section class="welcome-panel" aria-label="Mulai perjalanan membaca">
            <div class="welcome-copy">
                <p class="eyebrow">Temukan cerita favoritmu</p>
                <h1>Setiap cerita dimulai dari sini.</h1>
                <p>Buat akun Syabooks dan temukan bacaan yang terasa seperti dibuat khusus untukmu.</p>
            </div>
        </section>

        <section class="form-panel" aria-labelledby="register-title">
            <div class="register-form-wrap">
                <p class="form-eyebrow">Bergabung bersama kami</p>
                <h2 class="form-heading" id="register-title">Buat Akun</h2>
                <p class="form-intro">Isi data berikut untuk memulai perjalanan membacamu.</p>

                <form class="register-form" method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            placeholder="Pilih username"
                            autocomplete="username"
                            maxlength="50"
                            required
                            autofocus
                            @if ($errors->has('username')) aria-invalid="true" aria-describedby="username-error" @endif
                        >
                        @error('username')
                            <p class="field-error" id="username-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="email">Alamat email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            maxlength="100"
                            required
                            @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                        >
                        @error('email')
                            <p class="field-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                            @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                        >
                        @error('password')
                            <p class="field-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button class="submit-button" type="submit">
                        Buat Akun
                        <i data-lucide="arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="form-footer">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </section>
    </main>
</body>
</html>
