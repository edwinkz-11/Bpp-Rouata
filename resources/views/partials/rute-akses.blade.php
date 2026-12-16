@php
    $dest = urlencode(config('routa.maps_query'));
    $origins = config('routa.origins');
@endphp
<section class="section pt-0" id="rute">
    <div class="container">
        <h2 class="section-title">Rute dan Estimasi Waktu Tempuh ke Routa</h2>

        <div class="chip-row mb-3" id="rute-tabs">
            <button type="button" class="btn btn-sm btn-green" data-rute="semua" aria-pressed="true">Semua rute</button>
            @foreach ($origins as $o)
                <button type="button" class="btn btn-sm btn-outline-green" data-rute="{{ $o['key'] }}" aria-pressed="false">Dari {{ $o['name'] }}</button>
            @endforeach
        </div>
        <div id="rute-map" class="rounded-3 border" style="height: min(70vh, 620px); min-height: 380px; position: relative; z-index: 0"
             data-src="{{ asset('data/rute-routa.json') }}"
             data-origins="{{ json_encode(array_map(fn ($o) => \Illuminate\Support\Arr::only($o, ['key', 'name', 'km', 'motor', 'mobil']), $origins)) }}"></div>
        <p class="small text-muted mt-2">Citra satelit Esri World Imagery. Garis merah mengikuti jalur jalan dari data OpenStreetMap yang disederhanakan. Jarak adalah perkiraan, dan ruas terakhir menuju pusat Routa (garis putus-putus) belum terpetakan lengkap.</p>

        <h3 class="h5 fw-bold mb-3 mt-4">Estimasi waktu tempuh</h3>
        <div class="table-responsive mb-3">
            <table class="table table-bordered align-middle small route-table">
                <thead class="table-success">
                    <tr><th>Berangkat dari</th><th class="text-end">Jarak (perkiraan)</th><th>Motor</th><th>Mobil</th></tr>
                </thead>
                <tbody>
                    @foreach ($origins as $o)
                        <tr><th scope="row">{{ $o['name'] }}</th><td class="text-end">± {{ $o['km'] }} km</td><td>{{ $o['motor'] }}</td><td>{{ $o['mobil'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="alert alert-warning small">
            Waktu tempuh bisa jauh lebih lama saat musim hujan. Banyak ruas menuju Routa rusak, berlumpur, atau sewaktu-waktu terputus karena longsor.
            <strong>Tanyakan kondisi jalan terbaru ke kantor BPP atau kecamatan sebelum berangkat.</strong>
        </div>

        <div class="row g-3">
            @foreach ($origins as $o)
                <div class="col-md-6 col-lg-3">
                    <a class="btn btn-outline-green w-100 h-100 text-start" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/dir/?api=1&origin={{ urlencode($o['query']) }}&destination={{ $dest }}&travelmode=driving">
                        <strong>Google Maps dari {{ $o['name'] }}</strong>
                        <span class="d-block small text-muted">{{ $o['note'] }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
