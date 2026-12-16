/* Peta satelit rute menuju Routa: Leaflet + Esri World Imagery, garis merah dari public/data/rute-routa.json */
(function () {
    const el = document.getElementById('rute-map');
    if (!el || typeof L === 'undefined') return;

    const origins = JSON.parse(el.dataset.origins);
    const routa = [-3.03189, 121.88975];
    const esri = 'https://server.arcgisonline.com/ArcGIS/rest/services/';
    const map = L.map(el, { scrollWheelZoom: false, maxZoom: 17 }).setView([-3.55, 122.0], 8);

    L.tileLayer(esri + 'World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 17,
        attribution: 'Citra &copy; Esri, Maxar, Earthstar Geographics | Rute &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>, OSRM'
    }).addTo(map);
    L.tileLayer(esri + 'Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', { maxZoom: 17, opacity: .6 }).addTo(map);
    L.tileLayer(esri + 'Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 17 }).addTo(map);
    L.control.scale({ imperial: false }).addTo(map);

    L.circleMarker(routa, { radius: 9, color: '#fff', weight: 3, fillColor: '#15803D', fillOpacity: 1 })
        .addTo(map).bindTooltip('<strong>Routa</strong>', { permanent: true, direction: 'top', offset: [0, -8] });

    const layers = {};
    let all = L.latLngBounds([routa]);

    function select(key) {
        Object.entries(layers).forEach(([k, l]) => {
            const on = key === 'semua' || k === key;
            l.halo.setStyle({ opacity: on ? .85 : .2 });
            l.line.setStyle({ opacity: on ? 1 : .25, weight: k === key ? 6 : 4 });
            if (k === key) { l.halo.bringToFront(); l.line.bringToFront(); l.marker.openPopup(); }
        });
        if (key === 'semua') map.closePopup();
        map.fitBounds(key === 'semua' ? all : layers[key].line.getBounds().extend(routa), { padding: [50, 50], animate: false });
        document.querySelectorAll('#rute-tabs button').forEach(b => {
            const on = b.dataset.rute === key;
            b.className = 'btn btn-sm ' + (on ? 'btn-green' : 'btn-outline-green');
            b.setAttribute('aria-pressed', on);
        });
    }

    fetch(el.dataset.src).then(r => { if (!r.ok) throw new Error(r.status); return r.json(); }).then(data => {
        let end = null;
        origins.forEach(o => {
            const pts = data[o.key];
            if (!pts) return;
            end = pts[pts.length - 1];
            const info = '<strong>' + o.name + ' ke Routa</strong><br>Jarak: &plusmn; ' + o.km + ' km<br>Motor: ' + o.motor + '<br>Mobil: ' + o.mobil;
            const halo = L.polyline(pts, { color: '#fff', weight: 8, opacity: .85, interactive: false }).addTo(map);
            const line = L.polyline(pts, { color: '#E11D1D', weight: 4 }).addTo(map).bindPopup(info);
            const marker = L.circleMarker(pts[0], { radius: 7, color: '#fff', weight: 2, fillColor: '#E11D1D', fillOpacity: 1 })
                .addTo(map).bindPopup(info, { autoPan: false })
                .bindTooltip(o.name + ' &middot; &plusmn;' + o.km + ' km', { permanent: true, direction: 'bottom', offset: [0, 7] });
            layers[o.key] = { halo, line, marker };
            all.extend(line.getBounds());
        });
        if (end) L.polyline([end, routa], { color: '#E11D1D', weight: 3, dashArray: '6 6' }).addTo(map);

        document.getElementById('rute-tabs').addEventListener('click', e => {
            const b = e.target.closest('button[data-rute]');
            if (b) select(b.dataset.rute);
        });
        select('semua');
    }).catch(() => {
        el.insertAdjacentHTML('beforeend', '<p class="bg-white small p-2 m-2 rounded" style="position:relative;z-index:1000">Data rute gagal dimuat. Muat ulang halaman.</p>');
    });
})();
