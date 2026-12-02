@extends('layouts.public')

@section('title', 'Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
@endpush

@push('head')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@@context' => 'https://schema.org',
    '@@type' => 'GovernmentOrganization',
    'name' => $bpp->institution_name ?: $bpp->name,
    'alternateName' => $bpp->name,
    'url' => url('/'),
    'logo' => $bpp->logo_url,
    'telephone' => $bpp->phone ?: null,
    'email' => $bpp->email ?: null,
    'address' => $bpp->address ? ['@@type' => 'PostalAddress', 'streetAddress' => $bpp->address, 'addressCountry' => 'ID'] : null,
    'sameAs' => array_values(array_filter([$site['instagram_url'] ?? null, $site['facebook_url'] ?? null, $site['youtube_url'] ?? null, $site['tiktok_url'] ?? null])) ?: null,
]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
@php
    $heroUrl = \App\Services\ImageService::url($site['hero_image'] ?? null, 'images/routa-udara-2.jpg');
@endphp

{{-- A. HERO --}}
<section class="hero" style="background-image: url('{{ $heroUrl }}')">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
        <span class="hero-badge">{{ $bpp->institution_name ?: 'Kementerian Pertanian' }}</span>
        <h1 class="hero-title">Balai Penyuluhan Pertanian Kecamatan Routa</h1>
        <p class="hero-sub">{{ $site['slogan'] ?? 'Membangun Pertanian Routa yang Maju, Mandiri, dan Berkelanjutan.' }}</p>
        <a href="#ikhtisar" class="btn btn-accent btn-lg px-4">Selengkapnya</a>
    </div>
</section>

{{-- B. TIGA PANEL --}}
<section class="panels" aria-label="Ringkasan">
    <div class="container">
        <div class="panels-row">
            <article class="panel">
                <h2>Tentang BPP</h2>
                <p>{{ $bpp->description ? \Illuminate\Support\Str::limit($bpp->description, 230) : 'Profil BPP belum diisi. Petugas dapat mengisinya di Dashboard Admin, menu Profil BPP.' }}</p>
                <a href="{{ route('about') }}" class="panel-link">Profil lengkap</a>
                <div class="panel-photo" style="background-image: url('{{ asset('images/routa-udara-1.jpg') }}')"></div>
            </article>

            <article class="panel">
                <h2>Layanan Utama</h2>
                <div class="expertise">
                    <div class="expertise-item"><span class="expertise-no">01</span><strong>Penyuluhan Pertanian</strong><span class="t">Pendampingan teknis budidaya bagi petani di seluruh desa.</span></div>
                    <div class="expertise-item"><span class="expertise-no">02</span><strong>Kelompok Tani</strong><span class="t">Pembinaan kelembagaan dan penguatan kelompok tani.</span></div>
                    <div class="expertise-item"><span class="expertise-no">03</span><strong>Informasi Pertanian</strong><span class="t">Berita, dokumen, dan data potensi komoditas wilayah.</span></div>
                    <div class="expertise-item"><span class="expertise-no">04</span><strong>Pemetaan Wilayah</strong><span class="t">Peta desa, lahan, dan jalur akses Kecamatan Routa.</span></div>
                </div>
            </article>

            <article class="panel">
                <h2>Kegiatan Terbaru</h2>
                @forelse ($activities->take(2) as $activity)
                    <a class="project-card" href="{{ route('activities.show', $activity->slug) }}">
                        <img src="{{ $activity->cover_url }}" alt="{{ $activity->title }}" loading="lazy">
                        <span>{{ \Illuminate\Support\Str::limit($activity->title, 60) }}</span>
                    </a>
                @empty
                    <p class="empty-note">Kegiatan akan tampil di sini setelah petugas menambahkannya.</p>
                @endforelse
                <a href="{{ route('activities.index') }}" class="panel-link">Semua kegiatan</a>
            </article>
        </div>
    </div>
</section>

{{-- C. IKHTISAR --}}
<section id="ikhtisar" class="overview">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center gx-lg-5">
            <div class="col-lg-6">
                <h2 class="overview-title">Sekilas Tentang {{ $district->name }}</h2>
                @if ($district->description)
                    <p class="text-muted">{{ \Illuminate\Support\Str::limit($district->description, 420) }}</p>
                @else
                    <p class="placeholder-note">Perkenalan singkat Kecamatan Routa belum diisi. Petugas dapat mengisinya di Dashboard Admin, menu Profil Kecamatan.</p>
                @endif
                <div class="stat-row">
                    <div class="stat"><b>{{ $stats['desa'] }}</b><small>Desa terdata</small></div>
                    <div class="stat"><b>{{ $stats['kegiatan'] }}</b><small>Kegiatan terdokumentasi</small></div>
                    <div class="stat"><b>{{ $stats['penyuluh'] }}</b><small>Petugas penyuluh</small></div>
                </div>
                <a href="{{ route('district') }}" class="btn btn-green px-4">Profil Kecamatan</a>
            </div>
            <div class="col-lg-6">
                <img src="{{ $district->cover_url }}" class="overview-photo" alt="Wilayah {{ $district->name }}">
            </div>
        </div>
    </div>
</section>

{{-- D. POTENSI PERTANIAN --}}
<section class="section potensi-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
            <div>
                <div class="section-label">Potensi Pertanian</div>
                <h2 class="section-title mb-0">Komoditas Kecamatan Routa</h2>
            </div>
            <a href="{{ route('commodities.index') }}" class="btn btn-outline-green">Lihat Semua Potensi</a>
        </div>
        @if ($commodities->isEmpty())
            <x-empty title="Data komoditas belum diisi" text="Komoditas ditambahkan oleh petugas melalui Dashboard Admin / Potensi Pertanian." />
        @else
            <div class="potensi-grid">
            @foreach ($commodities as $c)
                <a href="{{ route('commodities.index', ['kategori' => $c->category]) }}" class="potensi-tile">
                    @if ($c->image)
                        <img src="{{ $c->image_url }}" alt="{{ $c->name }}" loading="lazy">
                    @else

                    @endif
                    <span class="potensi-chip">{{ $c->category }}</span>
                    <div class="potensi-info"><strong>{{ $c->name }}</strong></div>
                </a>
            @endforeach
            </div>
            @if ($commodities->contains(fn ($c) => $c->image))
                <p class="small text-muted mt-3 mb-0">Sebagian foto adalah foto ilustrasi (Wikimedia Commons) dan akan diganti foto lapangan Routa.</p>
            @endif
        @endif
    </div>
</section>

{{-- E. PETA WILAYAH --}}
<section class="section">
    <div class="container">
        <div class="section-label">Peta Wilayah</div>
        <h2 class="section-title">Peta Wilayah Kecamatan Routa</h2>
        <div class="row g-0 map-preview shadow-soft">
            <div class="col-lg-8">
                <div id="map" class="map-box map-mini" data-config='@json($mapConfig)'></div>
            </div>
            <div class="col-lg-4 map-side">
                <h3 class="h5 fw-bold">Informasi Peta</h3>
                <p class="text-muted small">Peta ini menampilkan lokasi kantor BPP, desa, kelompok tani, dan lahan pertanian yang sudah dipetakan petugas.</p>
                @unless ($hasLocations)
                    <p class="placeholder-note small">Belum ada titik lokasi yang diterbitkan. Titik ditambahkan bertahap oleh petugas.</p>
                @endunless
                <a href="{{ route('map') }}" class="btn btn-green mt-auto">Lihat Peta Lengkap</a>
            </div>
        </div>
    </div>
</section>

{{-- F. GALERI --}}
@if ($posts->isNotEmpty())
<section class="section" id="berita-bpp">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
            <div>
                <div class="section-label">Dari BPP Routa</div>
                <h2 class="section-title mb-0">Berita Terbaru BPP</h2>
            </div>
            <a href="{{ route('news') }}" class="btn btn-outline-green">Semua Berita</a>
        </div>
        <div class="row g-4">
            @foreach ($posts as $post)
                <div class="col-md-6 col-lg-4">@include('partials.post-card', ['post' => $post])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.kementan-news', ['news' => $news, 'compact' => true])

<section class="section pt-0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
            <div>
                <div class="section-label">Galeri Dokumentasi</div>
                <h2 class="section-title mb-0">Momen di Lapangan</h2>
            </div>
            <a href="{{ route('gallery') }}" class="btn btn-outline-green">Lihat Galeri Lengkap</a>
        </div>
        @if ($photos->isEmpty())
            <x-empty title="Belum ada foto dokumentasi" text="Foto kegiatan akan tampil di sini setelah diunggah petugas." />
        @else
            <div class="row g-3">
                @foreach ($photos as $photo)
                    <div class="col-6 col-md-4">
                        <a href="{{ $photo->url }}" class="gallery-item" data-lightbox="home" data-caption="{{ $photo->caption ?: $photo->activity?->title }}">
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: 'Dokumentasi kegiatan' }}" loading="lazy">
                            <span class="zoom"></span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('js/public-map.js') }}"></script>
@endpush
