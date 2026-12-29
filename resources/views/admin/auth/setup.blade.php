<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat akun admin · Portfolio CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <div class="login-card">
        <a class="admin-brand" href="{{ route('home') }}">
            <span class="admin-brand-mark" aria-hidden="true">P</span>
            <span class="admin-brand-text">PORTO<span>CMS</span></span>
        </a>
        <span class="eyebrow">SETUP PERTAMA</span>
        <h1>Buat akun administrator</h1>
        <p>Formulir setup hanya tersedia sebelum akun admin pertama dibuat.</p>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('admin.setup.store') }}">
            @csrf
            <label>
                <span class="label-text">Nama admin</span>
                <input type="text" name="name" value="{{ old('name') }}" maxlength="120" required autocomplete="name" autofocus>
            </label>
            <label>
                <span class="label-text">Email admin</span>
                <input type="email" name="email" value="{{ old('email') }}" maxlength="255" required autocomplete="username">
            </label>
            <label>
                <span class="label-text">Kata sandi <span class="field-hint">(minimal 12 karakter)</span></span>
                <input type="password" name="password" required minlength="12" autocomplete="new-password">
            </label>
            <label>
                <span class="label-text">Ulangi kata sandi</span>
                <input type="password" name="password_confirmation" required minlength="12" autocomplete="new-password">
            </label>
            <button class="button button-dark w-100" type="submit">Buat akun dan masuk</button>
        </form>
        <a class="back-link" href="{{ route('home') }}">← Kembali ke website</a>
    </div>
</body>
</html>
