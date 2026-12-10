<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | Admin {{ $bpp->name }}</title>
    <link rel="icon" href="{{ $bpp->logo_url }}">
    <link href="{{ asset('vendor/poppins/poppins.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    @stack('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body data-max-files="{{ (int) ini_get('max_file_uploads') }}" data-max-file="{{ ini_parse_quantity((string) ini_get('upload_max_filesize')) }}" data-max-post="{{ ini_parse_quantity((string) ini_get('post_max_size')) }}">
@php
    $unread = \App\Models\ContactMessage::unreadCount();
    $groups = [
        'Utama' => [
            ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
            ['Profil BPP', route('admin.profile.edit', 'bpp'), request()->is('admin/profil/bpp')],
            ['Profil Kecamatan', route('admin.profile.edit', 'kecamatan'), request()->is('admin/profil/kecamatan')],
        ],
        'Konten' => [
            ['Kegiatan Pertanian', route('admin.activities.index'), request()->routeIs('admin.activities.*')],
            ['Kategori Kegiatan', route('admin.categories.index'), request()->routeIs('admin.categories.*')],
            ['Galeri Dokumentasi', route('admin.gallery.index'), request()->routeIs('admin.gallery.*')],
            ['Berita BPP', route('admin.posts.index'), request()->routeIs('admin.posts.*')],
            ['Dokumen dan PPID', route('admin.documents.index'), request()->routeIs('admin.documents.*')],
            ['Pesan Masuk', route('admin.messages.index'), request()->routeIs('admin.messages.*'), $unread],
        ],
        'Data Wilayah' => [
            ['Data Desa', route('admin.villages.index'), request()->routeIs('admin.villages.*')],
            ['Potensi Pertanian', route('admin.commodities.index'), request()->routeIs('admin.commodities.*')],
            ['Peta Wilayah', route('admin.locations.index'), request()->routeIs('admin.locations.*')],
            ['Data Jalur', route('admin.routes.index'), request()->routeIs('admin.routes.*')],
            ['Penyuluh', route('admin.workers.index'), request()->routeIs('admin.workers.*')],
        ],
    ];
    if (auth()->user()->isAdmin()) {
        $groups['Sistem'] = [
            ['Pengaturan Website', route('admin.settings.edit'), request()->routeIs('admin.settings.*')],
            ['Manajemen Pengguna', route('admin.users.index'), request()->routeIs('admin.users.*')],
            ['Log Aktivitas', route('admin.logs.index'), request()->routeIs('admin.logs.*')],
        ];
    }
    $initial = mb_strtoupper(mb_substr(auth()->user()->name, 0, 1));
@endphp

<div class="admin-wrap">
    <aside class="admin-sidebar" id="sidebar" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="side-brand">
            <img src="{{ $bpp->logo_url }}" alt="Logo" width="40" height="40">
            <span><strong>Admin BPP Routa</strong><small>Panel pengelola</small></span>
        </a>
        <nav class="side-nav">
            @foreach ($groups as $heading => $items)
                <div class="side-group">{{ $heading }}</div>
                @foreach ($items as $item)
                    @php [$label, $url, $isActive] = $item; $badge = $item[3] ?? 0; @endphp
                    <a href="{{ $url }}" class="{{ $isActive ? 'active' : '' }}" @if ($isActive) aria-current="page" @endif><span>{{ $label }}</span>@if (! empty($badge))<span class="side-badge">{{ $badge }}</span>@endif</a>
                @endforeach
            @endforeach
        </nav>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="side-site">Lihat website</a>
    </aside>
    <div class="side-backdrop" id="sideBackdrop"></div>

    <div class="admin-main">
        <header class="admin-top">
            <button class="btn btn-light d-lg-none" id="sideToggle" aria-label="Buka menu">Menu</button>
            <div class="admin-heading">
                <h1 class="admin-title">@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')<p class="admin-subtitle">@yield('subtitle')</p>@endif
            </div>
            <div class="ms-auto dropdown">
                <button class="user-chip dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar" aria-hidden="true">{{ $initial }}</span>
                    <span class="d-none d-sm-flex flex-column text-start lh-sm">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor' }}</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('admin.account.edit') }}">Akun Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">@csrf
                            <button class="dropdown-item">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert"><strong>Data belum bisa disimpan.</strong> Periksa isian yang bertanda merah di bawah.</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
