{{-- Atribusi wajib untuk foto ilustrasi berlisensi CC BY-SA. Hilang sendiri jika petugas mengganti fotonya. --}}
@if ($commodities->contains(fn ($c) => $c->image === 'komoditas/padi.jpg'))
    <p class="small text-muted mt-3 mb-0">Foto padi sawah adalah ilustrasi: <a href="https://commons.wikimedia.org/wiki/File:Petani_padi.jpg" target="_blank" rel="noopener">Petani padi</a> oleh Imadedana, lisensi <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0</a>.</p>
@endif
