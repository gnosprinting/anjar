<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat akun admin · Portfolio CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <div class="login-card">
        <a class="admin-brand" href="{{ route('home') }}">PORTO<span>CMS</span></a>
        <span class="eyebrow">SETUP PERTAMA</span>
        <h1>Buat akun administrator</h1>
        <p>Formulir setup hanya tersedia sebelum akun admin pertama dibuat.</p>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('admin.setup.store') }}">
            @csrf
            <label>Nama admin
                <input type="text" name="name" value="{{ old('name', 'Anjar') }}" maxlength="120" required autocomplete="name" autofocus>
            </label>
            <label>Email admin
                <input type="email" name="email" value="{{ old('email', 'anjar.hexacore@gmail.com') }}" maxlength="255" required autocomplete="username">
            </label>
            <label>Kata sandi <span class="field-hint">(minimal 12 karakter)</span>
                <input type="password" name="password" required minlength="12" autocomplete="new-password">
            </label>
            <label>Ulangi kata sandi
                <input type="password" name="password_confirmation" required minlength="12" autocomplete="new-password">
            </label>
            <button class="button button-dark w-100" type="submit">Buat akun dan masuk</button>
        </form>
        <a class="back-link" href="{{ route('home') }}">← Kembali ke website</a>
    </div>
</body>
</html>
