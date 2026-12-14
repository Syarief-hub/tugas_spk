<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') — SPK SIAT TOPSIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bg:#F5FBF8; --surface:#FFFFFF; --surface-2:#F0F7F3;
            --text:#171D1B; --muted:#3F4946; --faint:#6B7674; --border:#DDE5E1; --border-strong:#BFC9C5;
            --accent:#00635A; --accent-strong:#004A43; --accent-container:#008378; --accent-soft:#D9EFE9; --on-accent:#FFFFFF;
            --magenta:#B61B4B; --magenta-soft:#FDECEF; --magenta-container:#FFD9E1;
            --danger:#BA1A1A; --danger-soft:#FDECEA;
            --benefit-bg:#D9EFE9; --benefit-fg:#00635A;
            --cost-bg:#FEF3C7; --cost-fg:#92400E;
            --success-bg:#D9EFE9; --success-fg:#004A43;
            --warn-bg:#FEF3C7; --warn-fg:#92400E;
            --shadow:0 1px 2px rgba(23,29,27,.05);
            --mono:'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        * { box-sizing: border-box; }
        body { margin:0; font-family:'Inter', system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--text); line-height:1.65; }
        h1, h2, h3 { letter-spacing:-0.02em; }
        a { color:var(--accent); }

        /* ===== Struktur dashboard: sidebar teal sangat gelap + konten ===== */
        .layout { display:flex; min-height:100vh; }
        .sidebar {
            width:256px; flex:0 0 256px; color:#D9EFE9;
            background:#06302B;
            padding:1.1rem .9rem;
            position:sticky; top:0; height:100vh; display:flex; flex-direction:column; gap:1rem;
        }
        .brand { display:flex; gap:.65rem; align-items:center; padding:.2rem .4rem .9rem; border-bottom:1px solid rgba(255,255,255,.12); }
        .brand-mark {
            width:40px; height:40px; flex:0 0 40px; border-radius:.65rem;
            background:var(--accent-container); color:#fff;
            display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.8rem; letter-spacing:.02em;
            box-shadow:none;
        }
        .brand-name { font-weight:800; line-height:1.25; font-size:.95rem; color:#fff; }
        .brand-sub { color:#9FC4BB; font-size:.75rem; }
        .nav { display:flex; flex-direction:column; gap:.25rem; }
        .nav-label { font-size:.7rem; text-transform:uppercase; letter-spacing:.12em; color:#7FA79D; padding:.4rem .55rem .2rem; }
        .nav a {
            display:flex; align-items:center; gap:.6rem; padding:.55rem .6rem; border-radius:.55rem;
            color:#C4DDD6; text-decoration:none; font-weight:600; font-size:.92rem;
            transition:background .15s ease, color .15s ease;
        }
        .nav a svg { width:18px; height:18px; flex:0 0 18px; }
        .nav a:hover { background:rgba(255,255,255,.08); color:#fff; }
        .nav a.active { background:rgba(0,131,120,.35); color:#fff; box-shadow:inset 3px 0 0 #2DD4BF; }
        /* Tombol hamburger dashboard (hanya tampil di layar sangat sempit) */
        .nav-toggle { display:none; align-items:center; gap:.5rem; margin-left:auto; min-height:44px; padding:.5rem .8rem; border-radius:.55rem; border:1px solid rgba(255,255,255,.25); background:rgba(255,255,255,.08); color:#fff; font:inherit; font-weight:700; font-size:.9rem; cursor:pointer; }
        .sidebar-foot { margin-top:auto; color:#9FC4BB; font-size:.75rem; line-height:1.5; padding:.6rem .4rem 0; border-top:1px solid rgba(255,255,255,.12); }
        .sidebar-foot strong { color:#D9EFE9; }
        .main { flex:1; min-width:0; padding:0 1.8rem 2.5rem; }
        .content { max-width:1060px; margin:0 auto; }

        /* ===== Bilah atas aplikasi (breadcrumb + aksi cepat) ===== */
        .topbar { position:sticky; top:0; z-index:20; display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.75rem 0; margin-bottom:1.2rem; background:rgba(245,251,248,.92); backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px); border-bottom:1px solid var(--border); }
        .crumbs { color:var(--muted); font-size:.85rem; font-weight:600; }
        .crumbs strong { color:var(--text); }
        .topbar-actions { display:flex; gap:.6rem; align-items:center; }

        /* ===== Kepala halaman ===== */
        .page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1.2rem; }
        .page-head h1 { margin:0; font-size:1.7rem; font-weight:800; line-height:1.25; }
        .page-head .sub { color:var(--muted); margin:.3rem 0 0; max-width:60ch; }
        .page-head .actions { flex:0 0 auto; padding-top:.15rem; display:flex; gap:.6rem; flex-wrap:wrap; justify-content:flex-end; }

        /* ===== Kartu & statistik ===== */
        .card { background:var(--surface); border:1px solid var(--border); border-radius:1rem; padding:1.25rem 1.35rem; margin:0 0 1.1rem; box-shadow:var(--shadow); }
        .card h2 { margin-top:0; font-size:1.1rem; font-weight:700; }
        .step-title { display:flex; align-items:center; gap:.7rem; margin-bottom:.9rem; }
        .step-title h2 { margin:0; }
        .step-num { width:30px; height:30px; flex:0 0 30px; border-radius:50%; background:var(--accent); color:var(--on-accent); display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.9rem; }
        .stats { display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; margin-bottom:1.1rem; }
        .stat { background:var(--surface); border:1px solid var(--border); border-radius:1rem; padding:1rem 1.1rem; box-shadow:var(--shadow); transition:transform .15s ease, box-shadow .15s ease; }
        .stat:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(16,24,40,.10); }
        .stat .label { color:var(--faint); font-size:.74rem; font-weight:800; text-transform:uppercase; letter-spacing:.1em; }
        .stat .value { font-size:1.9rem; font-weight:800; margin:.25rem 0 .1rem; font-variant-numeric:tabular-nums; }
        .stat .value.mono, td.num, th.num, .chip, .rank { font-family:var(--mono); }
        .stat .hint { color:var(--muted); font-size:.82rem; }
        .steps { counter-reset:step; list-style:none; margin:0; padding:0; display:grid; gap:.7rem; }
        .steps li { display:flex; gap:.8rem; align-items:flex-start; }
        .steps li::before {
            counter-increment:step; content:counter(step);
            width:26px; height:26px; flex:0 0 26px; border-radius:50%;
            background:var(--accent-soft); color:var(--accent-strong);
            display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.85rem;
        }

        /* ===== Tabel ===== */
        .table-wrap { overflow-x:auto; border:1px solid var(--border); border-radius:.8rem; background:var(--surface); box-shadow:var(--shadow); margin:.5rem 0 1.1rem; }
        table { border-collapse:collapse; width:100%; background:var(--surface); }
        th, td { padding:.65rem .8rem; text-align:left; border-bottom:1px solid var(--border); vertical-align:top; }
        tbody tr { transition:background .12s ease; }
        thead th { background:var(--surface-2); font-size:.82rem; text-transform:uppercase; letter-spacing:.04em; color:var(--muted); border-bottom:2px solid var(--border); }
        tbody tr:nth-child(even) { background:var(--surface-2); }
        tbody tr:hover { background:var(--accent-soft); }
        tfoot th { background:var(--surface-2); border-bottom:none; }
        td.num, th.num { text-align:right; font-variant-numeric:tabular-nums; }
        .row-top { background:var(--magenta-soft) !important; font-weight:600; }
        .badge-priority { background:var(--magenta); color:#fff; }
        .stat-priority { background:var(--magenta-soft); border-color:var(--magenta-container); }
        .stat-priority .label, .stat-priority .value { color:var(--magenta); }

        /* ===== Lencana & chip ===== */
        .badge { display:inline-block; padding:.14rem .55rem; border-radius:999px; font-size:.76rem; font-weight:700; white-space:nowrap; }
        .badge-benefit { background:var(--benefit-bg); color:var(--benefit-fg); }
        .badge-cost { background:var(--cost-bg); color:var(--cost-fg); }
        .badge-ok { background:var(--success-bg); color:var(--success-fg); }
        .badge-warn { background:var(--warn-bg); color:var(--warn-fg); }
        .chip { display:inline-block; padding:.14rem .5rem; border-radius:.45rem; background:var(--surface-2); border:1px solid var(--border); font-weight:700; font-size:.85rem; font-variant-numeric:tabular-nums; }
        .rank { display:inline-flex; width:28px; height:28px; border-radius:50%; align-items:center; justify-content:center; font-weight:800; background:var(--surface-2); border:1px solid var(--border); font-variant-numeric:tabular-nums; }
        .rank-1 { background:var(--magenta); border-color:var(--magenta); color:#fff; }
        .rank-2 { background:var(--accent-container); border-color:var(--accent-container); color:#fff; }
        .rank-3 { background:var(--faint); border-color:var(--faint); color:#fff; }
        .vbar { height:8px; border-radius:99px; background:var(--surface-2); border:1px solid var(--border); overflow:hidden; min-width:90px; }
        .vbar > span { display:block; height:100%; background:var(--accent); }
        tr.row-top .vbar > span { background:var(--magenta); }

        /* ===== Tombol & formulir ===== */
        .btn { display:inline-block; background:var(--accent); color:var(--on-accent); border:1px solid var(--accent); padding:.55rem 1.05rem; border-radius:.55rem; cursor:pointer; font-weight:700; font-size:.92rem; text-decoration:none; transition:transform .15s ease, box-shadow .15s ease, filter .15s ease; }
        .btn:hover { filter:brightness(1.07); transform:translateY(-1px); box-shadow:0 6px 16px rgba(0,99,90,.22); }
        .btn-ghost { background:var(--surface); color:var(--text); border:1px solid var(--border); }
        .btn-ghost:hover { background:var(--surface-2); filter:none; box-shadow:0 4px 12px rgba(16,24,40,.10); }
        .btn-danger { background:transparent; color:var(--danger); border:1px solid var(--danger); }
        .btn-danger:hover { background:var(--danger-soft); filter:none; box-shadow:none; }
        .btn-sm { padding:.32rem .7rem; font-size:.85rem; border-radius:.45rem; }
        .actions-cell { white-space:nowrap; }
        .actions-cell .btn, .actions-cell a { margin-right:.35rem; }
        form.narrow { max-width:640px; }
        label { display:block; font-weight:600; margin:.9rem 0 .3rem; }
        input, select, textarea {
            width:100%; padding:.5rem .6rem; border:1px solid var(--border); border-radius:.5rem;
            background:var(--surface); color:var(--text); font:inherit;
        }
        input:focus, select:focus, textarea:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(0,99,90,.15); }
        td input { padding:.35rem .45rem; }
        .form-actions { display:flex; gap:.7rem; align-items:center; margin-top:1.2rem; }

        /* ===== Pesan ===== */
        .alert { padding:.75rem 1rem; border-radius:.6rem; margin:0 0 1rem; border:1px solid var(--border); border-left:4px solid var(--accent); background:var(--surface); }
        .alert-success { background:var(--success-bg); color:var(--success-fg); border-color:transparent; border-left-color:var(--success-fg); }
        .alert-error { background:var(--danger-soft); color:var(--danger); border-color:transparent; border-left-color:var(--danger); }

        /* ===== Status kosong (pola empty state template dashboard Webflow) ===== */
        .empty-state { text-align:center; padding:2.2rem 1.2rem; border:1.5px dashed var(--border); background:var(--surface); border-radius:1rem; box-shadow:var(--shadow); }
        .empty-state h2 { margin:0 0 .3rem; font-size:1.15rem; }
        .empty-state p { color:var(--muted); margin:.3rem 0 1.1rem; }
        .errors { margin:.4rem 0 0; }
        .muted { color:var(--muted); }
        .conclusion { border-left:4px solid var(--accent); }
        footer.foot { color:var(--muted); font-size:.8rem; margin-top:1.5rem; }

        /* ===== Modal (tambah & ubah kriteria/alternatif) ===== */
        dialog.modal { border:none; border-radius:1rem; padding:0; width:min(540px, calc(100vw - 2rem)); background:var(--surface); color:var(--text); box-shadow:0 20px 60px rgba(16,24,40,.28); }
        dialog.modal::backdrop { background:rgba(15,23,42,.55); backdrop-filter:blur(2px); }
        .modal-head { display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:1.05rem 1.3rem .9rem; border-bottom:1px solid var(--border); }
        .modal-head h2 { margin:0; font-size:1.2rem; font-weight:800; }
        .modal-close { flex:0 0 auto; width:32px; height:32px; border-radius:.5rem; border:1px solid var(--border); background:var(--surface-2); color:var(--text); font-size:1.1rem; line-height:1; cursor:pointer; }
        .modal-close:hover { background:var(--border); }
        .modal-body { padding:1rem 1.3rem 1.3rem; }
        .modal-errors { background:var(--danger-soft); color:var(--danger); border-radius:.6rem; padding:.7rem .9rem; margin-bottom:.6rem; font-size:.9rem; }
        .modal-errors ul { margin:.35rem 0 0; padding-left:1.1rem; }

        /* ===== Layar sempit: sidebar menjadi bilah atas ===== */
        @media (max-width: 860px) {
            .layout { flex-direction:column; }
            .sidebar { width:100%; flex:none; height:auto; position:static; border-right:none; border-bottom:1px solid var(--border); }
            .nav { flex-direction:row; flex-wrap:wrap; }
            .nav a { min-height:44px; }
            .nav-label, .sidebar-foot { display:none; }
            .main { padding:0 1rem 2rem; }
            /* Bilah atas membungkus rapi, kartu statistik dua kolom */
            .topbar { flex-wrap:wrap; row-gap:.5rem; }
            .stats { grid-template-columns:repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            /* Menu dashboard masuk ke hamburger di bilah atas */
            .nav-toggle { display:inline-flex; }
            .sidebar .nav { display:none; }
            .sidebar.nav-open .nav { display:flex; flex-direction:column; flex-wrap:nowrap; gap:.25rem; }
            .btn { min-height:44px; display:inline-flex; align-items:center; justify-content:center; }
            .btn-sm { min-height:40px; }
            /* Isian 16px mencegah zoom otomatis di peramban ponsel */
            input, select, textarea { font-size:16px; }
            /* Kepala halaman menumpuk, tombol aksi lebar penuh */
            .page-head { flex-direction:column; }
            .page-head .actions { width:100%; padding-top:0; }
            .page-head .actions .btn { width:100%; }
            .page-head h1 { font-size:1.45rem; }
            .card { padding:1.05rem 1rem; }
            .form-actions { flex-wrap:wrap; }
            .form-actions .btn { flex:1 1 auto; }
            /* Tabel tetap dalam wadah gulir horizontal, kolom pertama lengket */
            .table-wrap table { min-width:600px; }
            .table-wrap th:first-child, .table-wrap td:first-child { position:sticky; left:0; z-index:1; background:var(--surface); }
            .table-wrap thead th:first-child { background:var(--surface-2); z-index:2; }
            .table-wrap tbody tr:nth-child(even) td:first-child { background:var(--surface-2); }
            .table-wrap tbody tr:hover td:first-child { background:var(--accent-soft); }
            .table-wrap tr.row-top td:first-child { background:var(--magenta-soft); }
            /* Sel matriks tetap nyaman diisi dari ponsel */
            td input { min-width:88px; min-height:42px; padding:.45rem .5rem; }
            /* Bilah nilai V menyempit agar kolom peringkat tetap terbaca */
            .vbar { min-width:56px; }
            /* Modal tambah/ubah menjadi hampir layar penuh */
            dialog.modal { width:calc(100vw - 1rem); max-height:calc(100dvh - 1.5rem); }
            .modal-body { max-height:calc(100dvh - 8rem); overflow-y:auto; padding:.9rem 1rem 1.1rem; }
            .modal-close { width:40px; height:40px; }
        }
        @media (max-width: 400px) {
            /* Kartu statistik menjadi satu kolom */
            .stats { grid-template-columns:1fr; }
            .brand-sub { display:none; }
            .topbar-actions { width:100%; }
            .topbar-actions .btn { flex:1 1 auto; }
        }

        /* ===== Cetak laporan: hanya isi halaman, tanpa navigasi ===== */
        .print-only { display:none; }
        @media print {
            @page { size:A4; margin:14mm; }
            body { background:#fff; font-size:11pt; line-height:1.45; }
            .sidebar, .topbar, .page-head .actions, .alert, footer.foot { display:none !important; }
            .layout { display:block; min-height:auto; }
            .main { padding:0; }
            .content { max-width:none; }
            .print-only { display:block; }
            .print-head { border-bottom:2px solid var(--accent); padding-bottom:.6rem; margin-bottom:1rem; }
            .print-head .print-title { font-size:16pt; font-weight:800; color:var(--accent-strong); }
            .print-head .print-meta { color:var(--muted); font-size:10pt; }
            .page-head { margin-bottom:.8rem; }
            .page-head h1 { font-size:15pt; }
            .card, .stat { box-shadow:none; break-inside:avoid; }
            .stats { grid-template-columns:repeat(3, 1fr); }
            .table-wrap { overflow:visible; box-shadow:none; }
            .table-wrap table { min-width:0; }
            th, td { padding:.35rem .45rem; font-size:10pt; }
            thead { display:table-header-group; }
            tr { break-inside:avoid; }
            .vbar { display:none; }
            * { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">SPK</div>
            <div>
                <div class="brand-name">Aplikasi SPK TOPSIS SIAT</div>
                <div class="brand-sub">Universitas Negeri Gorontalo &middot; Kelompok 3 SI-A</div>
            </div>
            <button class="nav-toggle" type="button" aria-label="Buka menu dashboard" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                Menu
            </button>
        </div>
        <nav class="nav">
            <div class="nav-label">Menu Utama</div>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
                Beranda
            </a>
            <a href="{{ route('criteria.index') }}" class="{{ request()->routeIs('criteria.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13"/><circle cx="3.5" cy="6" r="1" fill="currentColor"/><circle cx="3.5" cy="12" r="1" fill="currentColor"/><circle cx="3.5" cy="18" r="1" fill="currentColor"/></svg>
                Kriteria
            </a>
            <a href="{{ route('alternatives.index') }}" class="{{ request()->routeIs('alternatives.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                Alternatif
            </a>
            <a href="{{ route('scores.index') }}" class="{{ request()->routeIs('scores.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>
                Matriks Keputusan
            </a>
            <a href="{{ route('topsis.index') }}" class="{{ request()->routeIs('topsis.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>
                Hasil TOPSIS
            </a>
        </nav>
        <div class="sidebar-foot">
            <strong>Metode TOPSIS</strong><br>
            Laravel 13 &middot; Python 3 &middot; SQLite<br>
            Perhitungan dijalankan Python, ditampilkan Laravel.
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="crumbs">SPK SIAT <span aria-hidden="true">/</span> <strong>@yield('title', 'Beranda')</strong></div>
            <div class="topbar-actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('home') }}">Lihat Beranda</a>
                <a class="btn btn-sm" href="{{ route('topsis.index') }}">Lihat Hasil TOPSIS</a>
            </div>
        </div>
        <div class="content">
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

            <footer class="foot">SPK Prioritas Perbaikan Fitur SIAT — Universitas Negeri Gorontalo &middot; Metode TOPSIS</footer>
        </div>
    </main>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Menu hamburger dashboard (layar ≤640px): buka/tutup daftar menu di bilah atas.
    var sbToggle = document.querySelector('.nav-toggle');
    var sidebar = document.querySelector('.sidebar');
    if (sbToggle && sidebar) {
        sbToggle.addEventListener('click', function () {
            var open = sidebar.classList.toggle('nav-open');
            sbToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
    // Buka modal dari tombol [data-modal-open="id-dialog"].
    document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var dlg = document.getElementById(btn.getAttribute('data-modal-open'));
            if (dlg && typeof dlg.showModal === 'function') dlg.showModal();
        });
    });
    // Tutup modal dari tombol [data-modal-close] dan dari klik di luar kotak modal.
    document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var dlg = btn.closest('dialog');
            if (dlg) dlg.close();
        });
    });
    document.querySelectorAll('dialog.modal').forEach(function (dlg) {
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    });
    // Setelah validasi gagal, controller meminta modal terkait dibuka kembali.
    @if (session('modal'))
        var auto = document.getElementById('{{ session('modal') }}');
        if (auto && typeof auto.showModal === 'function') auto.showModal();
    @endif
});
</script>
</body>
</html>
