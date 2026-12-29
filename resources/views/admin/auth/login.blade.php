<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk · Portfolio CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <div class="login-card">
        <a class="admin-brand" href="{{ route('home') }}">
            <span class="admin-brand-mark" aria-hidden="true">P</span>
            <span class="admin-brand-text">PORTO<span>CMS</span></span>
        </a>
        <span class="eyebrow">AREA ADMINISTRATOR</span>
        <h1>Selamat datang.</h1>
        <p>Masuk untuk mengelola profil, proyek, dan pengalaman Anda.</p>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <label>
                <span class="label-text">Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </label>
            <label>
                <span class="label-text">Kata sandi</span>
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <label class="remember-line">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
            <button class="button button-dark w-100" type="submit">Masuk ke dashboard <span aria-hidden="true">↗</span></button>
        </form>
        <a class="back-link" href="{{ route('home') }}">← Kembali ke website</a>
    </div>
</body>
</html>
