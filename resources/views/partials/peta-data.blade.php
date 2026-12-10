{{-- Peta data petugas (Leaflet). Elemen id di sini dipakai public/js/public-map.js. --}}
<section class="section pb-0">
    <div class="container">
        <h2 class="section-title">Peta Lokasi dan Jalur</h2>
        <div id="map-filters" class="chip-row mb-3"></div>
        <p id="map-empty" class="placeholder-note small d-none">Belum ada titik lokasi atau jalur yang diterbitkan.</p>
        <div class="row g-3">
            <div class="col-lg-8">
                <div id="map" class="map-box map-lg" data-config='@json($mapConfig)'></div>
            </div>
            <div class="col-lg-4">
                <div id="info-panel" class="info-card mb-3"><p class="text-muted small mb-0">Klik penanda atau jalur pada peta untuk melihat rinciannya.</p></div>
                <div class="info-card">
                    <h3 class="h6 fw-bold mb-2">Keterangan</h3>
                    <ul id="map-legend" class="map-legend list-unstyled small mb-0"></ul>
                </div>
            </div>
        </div>
    </div>
</section>
