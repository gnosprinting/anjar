<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8f7ff">
    <title>@yield('title', $profile?->full_name ?? 'Portfolio') · Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portfolio-site">
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
    <nav class="container site-nav" aria-label="Main navigation">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ $profile?->full_name ?: 'Portfolio' }} — Home">{{ $profile?->full_name ?: 'Your Name' }}<span>.</span></a>
        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="portfolio-navigation">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <div class="nav-links" id="portfolio-navigation">
            <a href="{{ route('home') }}#beranda">Home</a>
            <a href="{{ route('home') }}#tentang">About</a>
            <a href="{{ route('home') }}#keahlian">Skills</a>
            <a href="{{ route('home') }}#proyek">Projects</a>
            @if($hasExperiences ?? false)
                <a href="{{ route('home') }}#pengalaman">Experience</a>
            @endif
            <a href="{{ route('home') }}#kontak">Contact</a>
        </div>
        @if($profile?->whatsappUrl())
            <a class="button button-dark nav-cv" href="{{ $profile->whatsappUrl() }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
        @else
            <a class="button button-dark nav-cv" href="{{ route('home') }}#kontak"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
        @endif
    </nav>
</header>
@if (session('success') && ! request()->routeIs('home'))
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show" role="status">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif
@yield('content')
<footer class="site-footer">
    <div class="container footer-inner">
        <a class="brand" href="{{ route('home') }}">{{ $profile?->full_name ?: 'Your Name' }}<span>.</span></a>
        <span>© {{ date('Y') }} {{ $profile?->full_name ?: 'Personal Portfolio' }}</span>
        <a class="footer-admin-link" href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">Admin</a>
    </div>
</footer>
</body>
</html>
