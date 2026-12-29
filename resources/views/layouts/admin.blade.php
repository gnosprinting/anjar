<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Portfolio CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
<a class="skip-link" href="#admin-main-content">Lewati ke konten utama</a>
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi admin">
        <div class="admin-sidebar-head">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-mark" aria-hidden="true">P</span>
                <span class="admin-brand-text">PORTO<span>CMS</span></span>
            </a>
            <button class="admin-sidebar-close" type="button" aria-label="Tutup menu">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="sidebar-label">DASHBOARD</div>
        <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
            <i class="fa-solid fa-table-cells-large" aria-hidden="true"></i>
            <span>Ringkasan</span>
        </a>

        <div class="sidebar-label">KONTEN WEBSITE</div>
        <a class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}" @if(request()->routeIs('admin.projects.*')) aria-current="page" @endif>
            <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
            <span>Proyek</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}" href="{{ route('admin.experiences.index') }}" @if(request()->routeIs('admin.experiences.*')) aria-current="page" @endif>
            <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
            <span>Pengalaman</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}" href="{{ route('admin.skills.index') }}" @if(request()->routeIs('admin.skills.*')) aria-current="page" @endif>
            <i class="fa-solid fa-code" aria-hidden="true"></i>
            <span>Keahlian</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.skill-categories.*') ? 'active' : '' }}" href="{{ route('admin.skill-categories.index') }}" @if(request()->routeIs('admin.skill-categories.*')) aria-current="page" @endif>
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
            <span>Kategori keahlian</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}" @if(request()->routeIs('admin.profile.*')) aria-current="page" @endif>
            <i class="fa-solid fa-user" aria-hidden="true"></i>
            <span>Profil &amp; CV</span>
        </a>

        <div class="sidebar-label">KOMUNIKASI</div>
        <a class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}" @if(request()->routeIs('admin.messages.*')) aria-current="page" @endif>
            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            <span>Pesan masuk</span>
            @if(isset($adminUnreadCount) && $adminUnreadCount)<b class="sidebar-count">{{ $adminUnreadCount }}</b>@endif
        </a>

        <div class="sidebar-spacer"></div>

        <a class="sidebar-link" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            <span>Lihat website</span>
        </a>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button class="sidebar-link sidebar-button" type="submit">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </aside>
    <div class="admin-sidebar-backdrop" aria-hidden="true"></div>

    <main class="admin-main" id="admin-main-content">
        <header class="admin-topbar">
            <button class="admin-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="admin-sidebar">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
            <div class="admin-breadcrumb">@yield('breadcrumb', 'Ringkasan')</div>
            <div class="admin-topbar-actions">
                <span class="admin-date">{{ now()->translatedFormat('d F Y') }}</span>
                <span class="admin-user"><i>{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</i><span class="admin-user-name">{{ auth()->user()->name }}</span></span>
            </div>
        </header>
        <div class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Periksa isian berikut.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
@yield('scripts')
</body>
</html>
