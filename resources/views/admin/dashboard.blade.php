@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('subtitle', now()->translatedFormat('l, d F Y'))

@section('content')
@php
    $hour = (int) now()->format('G');
    $salam = $hour < 11 ? 'pagi' : ($hour < 15 ? 'siang' : ($hour < 18 ? 'sore' : 'malam'));
    $firstName = \Illuminate\Support\Str::before(auth()->user()->name, ' ');
@endphp
<section class="welcome">
    <div>
        <h2>Selamat {{ $salam }}, {{ $firstName }}</h2>
        <p>Berikut ringkasan data dan aktivitas terbaru di website BPP Routa.</p>
    </div>
    <div class="welcome-actions">
        <a href="{{ route('admin.activities.create') }}" class="btn btn-accent">Tambah Kegiatan</a>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-light">Tulis Berita</a>
    </div>
</section>

<div class="row g-3 mb-4">
    @foreach ($stats as $s)
        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route($s['route']) }}" class="stat-card">

                <div class="stat-num">{{ number_format($s['value'], 0, ',', '.') }}</div>
                <div class="stat-label">{{ $s['label'] }}</div>
                <span class="stat-go">Kelola</span>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-head">
                <h2 class="h6 fw-bold mb-0">Kegiatan Terbaru</h2>
                <a href="{{ route('admin.activities.create') }}" class="btn btn-green btn-sm">Tambah Kegiatan</a>
            </div>
            @if ($latest->isEmpty())
                <p class="text-muted mb-0">Belum ada kegiatan. Klik “Tambah Kegiatan” untuk mulai mendokumentasikan.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($latest as $a)
                            <tr>
                                <td>@can('update-record', $a)<a href="{{ route('admin.activities.edit', $a) }}" class="fw-semibold text-decoration-none">{{ \Illuminate\Support\Str::limit($a->title, 80) }}</a>@else<span class="fw-semibold">{{ \Illuminate\Support\Str::limit($a->title, 80) }}</span>@endcan</td>
                                <td>{{ $a->category?->name ?? '-' }}</td>
                                <td class="text-nowrap">{{ $a->activity_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td><x-status-badge :status="$a->status" /></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-box mb-3">
            <h2 class="h6 fw-bold mb-3">Statistik Kunjungan</h2>
            <div class="row text-center g-2 mb-3">
                @foreach (['today' => 'Hari ini', 'week' => '7 hari', 'month' => '30 hari', 'total' => 'Total'] as $key => $label)
                    <div class="col-3"><div class="fw-bold">{{ number_format($visits[$key], 0, ',', '.') }}</div><div class="small text-muted">{{ $label }}</div></div>
                @endforeach
            </div>
            <div class="small fw-semibold mb-1">Halaman terpopuler (30 hari)</div>
            @forelse ($topPages as $t)
                <div class="d-flex justify-content-between small"><span class="text-truncate me-2">{{ $t->path }}</span><span>{{ number_format($t->total, 0, ',', '.') }}</span></div>
            @empty
                <div class="small text-muted">Belum ada data kunjungan.</div>
            @endforelse
            <div class="form-text mt-2">Tanpa menyimpan IP atau cookie pelacak. Kunjungan bot dan halaman admin tidak dihitung.</div>
        </div>
        <div class="card-box">
            <h2 class="h6 fw-bold mb-3">Status Pemetaan</h2>
            @foreach ($mapping as $label => $counts)
                @php $total = $counts->sum(); @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold"><span>{{ $label }}</span><span>{{ $total }} data</span></div>
                    @if ($total === 0)
                        <div class="small text-muted">Belum ada data.</div>
                    @else
                        <div class="progress mt-1" style="height: 10px">
                            <div class="progress-bar bg-success" style="width: {{ ($counts['verified'] ?? 0) / $total * 100 }}%"></div>
                            <div class="progress-bar bg-warning" style="width: {{ ($counts['unverified'] ?? 0) / $total * 100 }}%"></div>
                            <div class="progress-bar bg-secondary" style="width: {{ ($counts['draft'] ?? 0) / $total * 100 }}%"></div>
                        </div>
                        <div class="small text-muted mt-1">
                            @foreach ($statuses as $k => $name)
                                {{ $name }}: <strong>{{ $counts[$k] ?? 0 }}</strong>@if (! $loop->last) · @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
            <div class="d-grid gap-2">
                <a href="{{ route('admin.locations.create') }}" class="btn btn-outline-green btn-sm">Tambah Titik Lokasi</a>
                <a href="{{ route('admin.routes.create') }}" class="btn btn-outline-green btn-sm">Tambah Jalur</a>
            </div>
        </div>
    </div>
</div>
@endsection
