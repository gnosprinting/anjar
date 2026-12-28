<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8f7ff">
    <title>@yield('title', $profile?->full_name ?? 'Portfolio') · Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portfolio-site">
<header class="site-header">
    <nav class="container site-nav" aria-label="Main navigation">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ $profile?->full_name ?: 'Nama Anda' }} — Home">{{ $profile?->full_name ?: 'Nama Anda' }}<span>.</span></a>
        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="portfolio-navigation">☰</button>
        <div class="nav-links" id="portfolio-navigation">
            <a href="{{ route('home') }}#beranda">Home</a>
            <a href="{{ route('home') }}#tentang">About</a>
            <a href="{{ route('home') }}#keahlian">Skills</a>
            <a href="{{ route('home') }}#proyek">Projects</a>
            <a href="{{ route('home') }}#kontak">Contact</a>
        </div>
        @if($profile?->whatsappUrl())
            <a class="button button-dark nav-cv" href="{{ $profile->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">WhatsApp <span aria-hidden="true">↗</span></a>
        @else
            <a class="button button-dark nav-cv" href="{{ route('home') }}#kontak">WhatsApp <span aria-hidden="true">↗</span></a>
        @endif
    </nav>
</header>
@if (session('success'))
    <div class="container pt-3"><div class="alert alert-success alert-dismissible fade show" role="status">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div></div>
@endif
@yield('content')
<footer class="site-footer">
    <div class="container footer-inner">
        <a class="brand" href="{{ route('home') }}">{{ $profile?->full_name ?: 'Nama Anda' }}<span>.</span></a>
        <span>© {{ date('Y') }} {{ $profile?->full_name ?: 'Portofolio pribadi' }}</span>
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">Admin</a>
    </div>
</footer>
</body>
</html>
