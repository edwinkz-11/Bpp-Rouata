(function () {
    // Konfirmasi hapus: <form data-confirm="Pesan">
    document.addEventListener('submit', function (e) {
        const msg = e.target.dataset && e.target.dataset.confirm;
        if (msg && !window.confirm(msg)) e.preventDefault();
    });

    // Batas unggah PHP: file berlebih dibuang server tanpa pesan, jadi dicegah sebelum dikirim.
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        const files = Array.from(e.target.querySelectorAll('input[type=file]')).flatMap(i => Array.from(i.files));
        const maxFiles = Number(document.body.dataset.maxFiles) || Infinity;
        const maxFile = Number(document.body.dataset.maxFile) || Infinity;
        const maxPost = Number(document.body.dataset.maxPost) || Infinity;
        const mb = n => (n / 1048576).toFixed(1) + ' MB';
        const total = files.reduce((sum, f) => sum + f.size, 0);
        const big = files.find(f => f.size > maxFile);
        let msg = '';

        if (files.length > maxFiles) msg = 'Server hanya menerima ' + maxFiles + ' file sekali kirim, Anda memilih ' + files.length + '. Unggah bertahap.';
        else if (big) msg = 'File "' + big.name + '" (' + mb(big.size) + ') melebihi batas server ' + mb(maxFile) + '.';
        else if (total > maxPost) msg = 'Total ' + mb(total) + ' melebihi batas server ' + mb(maxPost) + '. Unggah bertahap.';

        if (msg) { e.preventDefault(); window.alert(msg); }
    });

    // Sidebar mobile
    const side = document.getElementById('sidebar');
    const backdrop = document.getElementById('sideBackdrop');
    const toggle = document.getElementById('sideToggle');
    const close = () => { side.classList.remove('open'); backdrop.classList.remove('show'); };
    toggle && toggle.addEventListener('click', () => { side.classList.toggle('open'); backdrop.classList.toggle('show'); });
    backdrop && backdrop.addEventListener('click', close);

    // Pratinjau satu foto
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const img = document.querySelector(input.dataset.preview);
            if (!img) return;
            if (input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.classList.remove('d-none'); }
            else img.classList.add('d-none');
        });
    });

    // Pratinjau banyak foto
    document.querySelectorAll('input[type=file][data-multi-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const box = document.querySelector(input.dataset.multiPreview);
            if (!box) return;
            box.innerHTML = '';
            Array.from(input.files).slice(0, 30).forEach(function (f) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(f);
                img.alt = f.name;
                box.appendChild(img);
            });
        });
    });

    // Tabel jadi kartu di layar kecil: ambil label kolom dari thead
    document.querySelectorAll('.admin-content table').forEach(function (table) {
        const heads = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
        table.classList.add('table-stack');
        table.querySelectorAll('tbody tr').forEach(function (tr) {
            Array.from(tr.children).forEach(function (td, i) {
                if (heads[i]) td.setAttribute('data-label', heads[i]);
                if (td.classList.contains('fw-semibold')) td.classList.add('cell-title');
            });
        });
    });
})();
