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

        /* ===== Struktur aplikasi: top bar putih + tab navigasi (referensi Stitch) ===== */
        .appbar-wrap { position:sticky; top:0; z-index:20; background:var(--surface); }
        .appbar { border-bottom:1px solid var(--border); }
        .appbar-inner { max-width:1180px; margin:0 auto; padding:.7rem 1.8rem; display:flex; align-items:center; gap:1rem; }
        .btn-back { flex:0 0 auto; display:inline-flex; align-items:center; gap:.35rem; padding:.42rem .75rem; border:1px solid var(--border); border-radius:.55rem; background:var(--surface); color:var(--muted); text-decoration:none; font-weight:700; font-size:.88rem; transition:background .15s ease, color .15s ease; }
        .btn-back:hover { background:var(--surface-2); color:var(--accent); }
        .brand { display:flex; gap:.65rem; align-items:center; min-width:0; text-decoration:none; }
        .brand:hover .brand-name { color:var(--accent); }
        .brand-mark {
            width:40px; height:40px; flex:0 0 40px; border-radius:.65rem;
            background:var(--accent); color:#fff;
            display:flex; align-items:center; justify-content:center;
        }
        .brand-mark svg { width:22px; height:22px; }
        .brand-name { font-weight:800; line-height:1.25; font-size:1rem; color:var(--text); white-space:nowrap; }
        .brand-sub { color:var(--faint); font-size:.78rem; white-space:nowrap; }
        .appbar-actions { margin-left:auto; display:flex; gap:.6rem; align-items:center; flex:0 0 auto; }

        /* Tab navigasi bergaris bawah */
        .tabs { background:var(--surface); border-bottom:1px solid var(--border); }
        .tabs-inner { max-width:1180px; margin:0 auto; padding:0 1.8rem; display:flex; gap:1.6rem; overflow-x:auto; scrollbar-width:none; }
        .tabs-inner::-webkit-scrollbar { display:none; }
        .tabs a {
            flex:0 0 auto; padding:.75rem .1rem; margin-bottom:-1px;
            color:var(--faint); text-decoration:none; font-weight:600; font-size:.94rem; white-space:nowrap;
            border-bottom:3px solid transparent; transition:color .15s ease, border-color .15s ease;
        }
        .tabs a:hover { color:var(--accent); }
        .tabs a.active { color:var(--accent); font-weight:800; border-bottom-color:var(--accent); }

        .main { padding:1.6rem 1.8rem 2.5rem; }
        .content { max-width:1180px; margin:0 auto; }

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
        footer.foot { display:flex; flex-wrap:wrap; gap:.4rem 1.2rem; justify-content:space-between; color:var(--faint); font-size:.82rem; margin-top:2rem; padding-top:1rem; border-top:1px solid var(--border); }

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

        /* ===== Layar sempit ===== */
        @media (max-width: 860px) {
            .appbar-inner, .tabs-inner { padding-left:1rem; padding-right:1rem; }
            .main { padding:1.2rem 1rem 2rem; }
            .tabs-inner { gap:1.1rem; }
            /* Kartu statistik dua kolom */
            .stats { grid-template-columns:repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .brand-sub { display:none; }
            .brand-name { font-size:.92rem; white-space:normal; }
            .appbar-actions .btn { min-height:40px; }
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
            .btn-back { padding:.42rem .55rem; }
            .appbar-actions { display:none; }
        }


        /* ===== Penyempurnaan mobile HP (360–430px) ===== */
        html, body { overflow-x:clip; }
        img, svg { max-width:100%; }
        .table-wrap { -webkit-overflow-scrolling:touch; scrollbar-width:thin; }
        @media (max-width: 640px) {
            .appbar-inner { gap:.6rem; padding-top:.55rem; padding-bottom:.55rem; }
            .brand-mark { width:36px; height:36px; flex-basis:36px; }
            .brand-name { font-size:.9rem; }
            .tabs-inner { gap:1.2rem; padding-left:1rem; padding-right:1rem; }
            .tabs a { display:inline-flex; align-items:center; min-height:44px; padding:.55rem .1rem; font-size:.9rem; }
            .main { padding:1.1rem 1rem 1.8rem; }
            .page-head { gap:.8rem; }
            .page-head .actions { flex-direction:column; gap:.55rem; }
            .page-head .actions .btn { min-height:48px; }
            /* Kartu prioritas membentang penuh, statistik lain dua kolom */
            .stats { gap:.7rem; }
            .stat { padding:.9rem; }
            .stat-priority { grid-column:1 / -1; }
            .stat .value { font-size:1.5rem; overflow-wrap:anywhere; }
            .step-title { flex-wrap:wrap; }
            .card h2 { font-size:1.02rem; }
            /* Petunjuk visual tabel dapat digeser */
            .table-wrap { box-shadow:inset -14px 0 14px -14px rgba(0,99,90,.35), var(--shadow); }
            th, td { padding:.55rem .6rem; }
            .actions-cell .btn, .actions-cell a.btn { min-height:44px; padding:.5rem .75rem; margin-bottom:.35rem; }
            /* Formulir & modal: tombol besar, bertumpuk rapi */
            .form-actions { flex-direction:column-reverse; align-items:stretch; gap:.55rem; }
            .form-actions .btn { width:100%; min-height:48px; }
            dialog.modal { border-radius:.9rem; }
            .modal-head { padding:.9rem 1rem .75rem; }
            .modal-head h2 { font-size:1.05rem; }
            .modal-close { width:44px; height:44px; }
            footer.foot { flex-direction:column; gap:.25rem; }
        }
        @media (max-width: 400px) {
            .stats { grid-template-columns:repeat(2, 1fr); }
            .stat .value { font-size:1.3rem; }
            .brand-name { font-size:.85rem; }
        }

        /* ===== Cetak laporan: hanya isi halaman, tanpa navigasi ===== */
        .print-only { display:none; }
        @media print {
            @page { size:A4; margin:14mm; }
            body { background:#fff; font-size:11pt; line-height:1.45; }
            .appbar-wrap, .page-head .actions, .alert, footer.foot { display:none !important; }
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
<div class="appbar-wrap">
    <header class="appbar">
        <div class="appbar-inner">
            <a class="brand" href="{{ route('home') }}" title="Kembali ke Beranda">
                <div class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/></svg>
                </div>
                <div>
                    <div class="brand-name">Aplikasi SPK TOPSIS SIAT</div>
                    <div class="brand-sub">Universitas Negeri Gorontalo &middot; Kelompok 3 SI-A</div>
                </div>
            </a>
        </div>
    </header>
    <nav class="tabs" aria-label="Navigasi aplikasi">
        <div class="tabs-inner">
            <a href="{{ route('criteria.index') }}" class="{{ request()->routeIs('criteria.*') ? 'active' : '' }}">Kriteria &amp; Bobot</a>
            <a href="{{ route('alternatives.index') }}" class="{{ request()->routeIs('alternatives.*') ? 'active' : '' }}">Alternatif Fitur</a>
            <a href="{{ route('scores.index') }}" class="{{ request()->routeIs('scores.*') ? 'active' : '' }}">Matriks Keputusan</a>
            <a href="{{ route('topsis.index') }}" class="{{ request()->routeIs('topsis.*') ? 'active' : '' }}">Hasil TOPSIS</a>
        </div>
    </nav>
</div>

<main class="main">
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

            <footer class="foot">
                <span>SPK Prioritas Perbaikan Fitur SIAT — Universitas Negeri Gorontalo</span>
                <span>Metode TOPSIS &middot; 103 Responden Kuesioner &middot; <a href="{{ route('home') }}">&larr; Kembali ke Beranda</a></span>
            </footer>
        </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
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
