<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin | {{ $bpp->name }}</title>
    <link rel="icon" href="{{ $bpp->logo_url }}">
    <link href="{{ asset('vendor/poppins/poppins.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="login-body">
<main class="login-shell">
    <section class="login-visual" style="background-image: url('{{ asset('images/routa-udara-2.jpg') }}')" aria-hidden="true">
        <div class="login-visual-inner">
            <img src="{{ $bpp->logo_url }}" alt="" width="64" height="64">
            <h2>{{ $bpp->name }}</h2>
            <p>Mencatat kegiatan penyuluhan, memetakan wilayah, dan menyampaikan informasi pertanian untuk Kecamatan Routa.</p>
        </div>
    </section>
    <section class="login-card">
        <div class="mb-4">
            <img src="{{ $bpp->logo_url }}" alt="Logo" width="56" height="56" class="login-logo mb-3">
            <h1 class="h4 mb-1">Masuk ke Dashboard</h1>
            <p class="text-muted small mb-0">Khusus petugas BPP Routa. Gunakan akun yang diberikan administrator.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" class="form-control @error('email') is-invalid @enderror" autocomplete="username" autofocus required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Kata sandi</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
            </div>
            <button class="btn btn-green w-100 py-2">Masuk</button>
        </form>
        <div class="text-center mt-4"><a href="{{ route('home') }}" class="small text-decoration-none">Kembali ke website</a></div>
    </section>
</main>
</body>
</html>
