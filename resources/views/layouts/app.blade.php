<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') — SPK SIAT TOPSIS</title>
    <style>
        :root { color-scheme: light; --bg:#f6f7f9; --surface:#ffffff; --text:#1c2733; --muted:#5b6b7c; --border:#d8dee6; --accent:#0f766e; --accent-fg:#ffffff; --danger:#b91c1c; --warn-bg:#fef3c7; }
        @media (prefers-color-scheme: dark) {
            :root { color-scheme: dark; --bg:#0f151c; --surface:#18222d; --text:#eaf0f6; --muted:#9db0c3; --border:#33465c; --accent:#2dd4bf; --accent-fg:#07332e; --danger:#fca5a5; --warn-bg:#3a2f10; }
        }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background:var(--bg); color:var(--text); }
        header { background:var(--surface); border-bottom:1px solid var(--border); }
        .wrap { max-width:1100px; margin:0 auto; padding:1rem; }
        nav a { color:var(--text); text-decoration:none; margin-right:1rem; font-weight:600; }
        nav a:hover { color:var(--accent); }
        h1 { font-size:1.4rem; } h2 { font-size:1.15rem; margin-top:2rem; }
        table { border-collapse:collapse; width:100%; background:var(--surface); margin:.5rem 0 1rem; }
        th, td { border:1px solid var(--border); padding:.45rem .6rem; text-align:left; }
        th { background:var(--bg); }
        input, select, textarea { width:100%; padding:.45rem; border:1px solid var(--border); border-radius:.375rem; background:var(--surface); color:var(--text); }
        label { display:block; font-weight:600; margin:.8rem 0 .3rem; }
        .btn { display:inline-block; background:var(--accent); color:var(--accent-fg); border:none; padding:.5rem 1rem; border-radius:.375rem; cursor:pointer; font-weight:700; text-decoration:none; }
        .btn-danger { background:transparent; color:var(--danger); border:1px solid var(--danger); }
        .alert { padding:.7rem 1rem; border-radius:.375rem; margin:1rem 0; border:1px solid var(--border); }
        .alert-success { background:var(--warn-bg); }
        .alert-error { border-color:var(--danger); color:var(--danger); }
        .muted { color:var(--muted); } .card { background:var(--surface); border:1px solid var(--border); border-radius:.5rem; padding:1rem; margin:1rem 0; }
        .errors { color:var(--danger); }
        td.num, th.num { text-align:right; font-variant-numeric: tabular-nums; }
    </style>
</head>
<body>
<header>
    <div class="wrap">
        <strong>SPK Prioritas Perbaikan Fitur SIAT — TOPSIS</strong>
        <nav style="margin-top:.5rem">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('criteria.index') }}">Kriteria</a>
            <a href="{{ route('alternatives.index') }}">Alternatif</a>
            <a href="{{ route('scores.index') }}">Matriks Keputusan</a>
            <a href="{{ route('topsis.index') }}">Hasil TOPSIS</a>
        </nav>
    </div>
</header>
<main class="wrap">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali isian Anda:</strong>
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
<footer class="wrap muted">
    <small>Sistem Pendukung Keputusan — Metode TOPSIS dihitung oleh Python, ditampilkan oleh Laravel.</small>
</footer>
</body>
</html>
