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
            --bg:#F5FBF8; --bg-soft:#EDF5F1; --surface:#FFFFFF; --surface-2:#F0F7F3;
            --text:#171D1B; --muted:#3F4946; --faint:#6B7674; --border:#DDE5E1; --border-strong:#BFC9C5;
            --accent:#00635A; --accent-strong:#004A43; --accent-container:#008378; --accent-soft:#D9EFE9; --on-accent:#FFFFFF;
            --magenta:#B61B4B; --magenta-soft:#FDECEF; --magenta-container:#FFD9E1;
            --danger:#BA1A1A;
            --benefit-bg:#D9EFE9; --benefit-fg:#00635A;
            --cost-bg:#FEF3C7; --cost-fg:#92400E;
            --success-bg:#D9EFE9; --success-fg:#004A43;
            --warn-bg:#FEF3C7; --warn-fg:#92400E;
            --shadow:0 1px 2px rgba(23,29,27,.05);
            --shadow-lg:0 6px 18px rgba(23,29,27,.08);
            --mono:'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        * { box-sizing: border-box; }
        /* Lenis: jangan pakai scroll-behavior smooth di html, karena berbenturan dengan Lenis. */
        html.lenis, html.lenis body { height:auto; }
        .lenis.lenis-smooth { scroll-behavior:auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior:contain; }
        .lenis.lenis-stopped { overflow:hidden; }
        body { margin:0; font-family:'Inter', system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--text); line-height:1.65; }
        h1, h2, h3 { letter-spacing:-0.02em; }
        a { color:var(--accent); }
        .wrap { max-width:1100px; margin:0 auto; padding:0 1.2rem; }

        /* ===== Navbar atas ===== */
        .topnav { position:sticky; top:0; z-index:50; background:rgba(255,255,255,.94); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); border-bottom:1px solid var(--border); transition:box-shadow .25s ease; }
        .topnav.scrolled { box-shadow:0 4px 14px rgba(23,29,27,.08); }
        .topnav .wrap { display:flex; align-items:center; gap:1.4rem; padding-top:.7rem; padding-bottom:.7rem; }
        .brand { display:flex; gap:.6rem; align-items:center; text-decoration:none; color:var(--text); margin-right:auto; }
        .brand-mark {
            width:38px; height:38px; flex:0 0 38px; border-radius:.6rem; background:var(--accent); color:var(--on-accent);
            display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.78rem; box-shadow:none;
            transition:transform .2s ease;
        }
        .brand:hover .brand-mark { transform:rotate(-6deg) scale(1.06); }
        .brand-name { display:block; font-weight:800; line-height:1.2; font-size:.95rem; }
        .brand-sub { display:block; color:var(--muted); font-size:.72rem; line-height:1.2; }
        .nav-links { display:flex; gap:1.2rem; align-items:center; }
        .nav-links a { color:var(--text); text-decoration:none; font-weight:600; font-size:.92rem; }
        .nav-links a:not(.btn) { position:relative; padding:.35rem .1rem; transition:color .2s ease; }
        .nav-links a:not(.btn)::after { content:""; position:absolute; left:0; right:0; bottom:-2px; height:2px; border-radius:2px; background:var(--accent); transform:scaleX(0); transform-origin:left; transition:transform .25s ease; }
        .nav-links a:not(.btn):hover { color:var(--accent-strong); }
        .nav-links a:not(.btn):hover::after { transform:scaleX(1); }
        .nav-links a.btn { color:var(--on-accent); box-shadow:none; transition:transform .2s ease, box-shadow .2s ease, filter .2s ease; }
        .nav-links a.btn:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(0,99,90,.25); }

        /* ===== Tombol hamburger (hanya tampil di layar sempit) ===== */
        .nav-toggle { display:none; width:44px; height:44px; flex:0 0 44px; padding:0; border:1px solid var(--border); border-radius:.55rem; background:var(--surface); cursor:pointer; flex-direction:column; align-items:center; justify-content:center; gap:5px; }
        .nav-toggle span { display:block; width:20px; height:2px; border-radius:2px; background:var(--text); transition:transform .2s ease, opacity .2s ease; }
        .topnav.nav-open .nav-toggle span:nth-child(1) { transform:translateY(7px) rotate(45deg); }
        .topnav.nav-open .nav-toggle span:nth-child(2) { opacity:0; }
        .topnav.nav-open .nav-toggle span:nth-child(3) { transform:translateY(-7px) rotate(-45deg); }
        .preview-row .pv-name { min-width:150px; }

        /* ===== Tombol & lencana ===== */
        .btn { display:inline-block; background:var(--accent); color:var(--on-accent); border:1px solid var(--accent); padding:.6rem 1.2rem; border-radius:.55rem; cursor:pointer; font-weight:700; font-size:.95rem; text-decoration:none; }
        .btn:hover { filter:brightness(1.07); }
        .btn-ghost { background:transparent; color:var(--text); border:1px solid var(--border); }
        .btn-ghost:hover { background:var(--surface-2); filter:none; }
        .btn-lg { padding:.75rem 1.5rem; font-size:1.02rem; }
        .badge { display:inline-block; padding:.14rem .55rem; border-radius:999px; font-size:.76rem; font-weight:700; white-space:nowrap; }
        .badge-benefit { background:var(--benefit-bg); color:var(--benefit-fg); }
        .badge-cost { background:var(--cost-bg); color:var(--cost-fg); }
        .badge-ok { background:var(--success-bg); color:var(--success-fg); }
        .badge-warn { background:var(--warn-bg); color:var(--warn-fg); }
        .chip { display:inline-block; padding:.14rem .5rem; border-radius:.45rem; background:var(--surface-2); border:1px solid var(--border); font-weight:700; font-size:.85rem; font-family:var(--mono); }
        .rank { display:inline-flex; width:28px; height:28px; flex:0 0 28px; border-radius:50%; align-items:center; justify-content:center; font-weight:800; background:var(--surface-2); border:1px solid var(--border); font-variant-numeric:tabular-nums; }
        .rank-1 { background:var(--magenta); border-color:var(--magenta); color:#fff; }
        .rank-2 { background:var(--accent-container); border-color:var(--accent-container); color:#fff; }
        .rank-3 { background:var(--faint); border-color:var(--faint); color:#fff; }
        .muted { color:var(--muted); }

        /* ===== Hero ===== */
        .hero { background:var(--bg); padding:3.6rem 0 3rem; }
        .hero h1 { font-size:2.9rem; line-height:1.12; font-weight:800; letter-spacing:-0.025em; margin:0 0 .9rem; max-width:20ch; }
        .hero p.lead { font-size:1.2rem; color:var(--muted); max-width:62ch; margin:0 0 1.6rem; }
        .hero-cta { display:flex; gap:.8rem; flex-wrap:wrap; margin-bottom:2.2rem; }
        .hero-stats { display:flex; gap:2.2rem; flex-wrap:wrap; }
        .hero-stats .num { font-size:1.6rem; font-weight:800; font-family:var(--mono); font-variant-numeric:tabular-nums; }
        .hero-stats .lbl { color:var(--muted); font-size:.85rem; }

        /* ===== Bagian ===== */
        section.block { padding:3.2rem 0; }
        section.block.alt { background:var(--bg-soft); }
        .eyebrow { color:var(--accent); font-weight:800; font-size:.78rem; text-transform:uppercase; letter-spacing:.14em; margin:0 0 .4rem; }
        section.block h2 { font-size:1.9rem; font-weight:800; line-height:1.25; margin:0 0 .6rem; }
        section.block .intro { color:var(--muted); max-width:70ch; margin:0 0 1.8rem; }
        .grid-3 { display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.1rem; }
        .grid-2 { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:1.1rem; }
        .card { background:var(--surface); border:1px solid var(--border); border-radius:.8rem; padding:1.2rem 1.3rem; box-shadow:var(--shadow); }
        .card h3 { margin:0 0 .4rem; font-size:1.1rem; font-weight:700; }
        .card p { margin:0; color:var(--muted); }
        .step-num {
            width:34px; height:34px; border-radius:50%; background:var(--accent-soft); color:var(--accent-strong);
            display:flex; align-items:center; justify-content:center; font-weight:800; margin-bottom:.7rem;
        }

        /* ===== Tabel ringkas ===== */
        .table-wrap { overflow-x:auto; border:1px solid var(--border); border-radius:.8rem; background:var(--surface); box-shadow:var(--shadow); }
        table { border-collapse:collapse; width:100%; background:var(--surface); }
        th, td { padding:.55rem .7rem; text-align:left; border-bottom:1px solid var(--border); }
        thead th { background:var(--surface-2); font-size:.82rem; text-transform:uppercase; letter-spacing:.04em; color:var(--muted); border-bottom:2px solid var(--border); }
        tbody tr:nth-child(even) { background:var(--surface-2); }
        td.num, th.num { text-align:right; font-family:var(--mono); font-variant-numeric:tabular-nums; }
        .mono { font-family:var(--mono); font-variant-numeric:tabular-nums; }

        /* ===== CTA & footer ===== */
        .cta { background:#06302B; color:var(--on-accent); border-radius:1rem; padding:2.2rem 2rem; text-align:center; }
        .cta h2 { margin:0 0 .5rem; }
        .cta p { margin:0 0 1.4rem; opacity:.9; }
        .cta .btn { background:var(--on-accent); color:#06302B; border-color:var(--on-accent); }
        .cta .btn-ghost { background:transparent; color:var(--on-accent); border-color:var(--on-accent); }
        footer.site { border-top:1px solid var(--border); padding:2rem 0; color:var(--muted); font-size:.85rem; }
        footer.site .wrap { display:flex; gap:1rem; flex-wrap:wrap; justify-content:space-between; align-items:center; }

        .alert { padding:.75rem 1rem; border-radius:.6rem; margin:1rem auto; border:1px solid var(--border); background:var(--surface); max-width:1100px; }
        .alert-success { background:var(--success-bg); color:var(--success-fg); border-color:transparent; }
        .alert-error { background:var(--danger-soft, #fdecec); color:var(--danger); border-color:transparent; }

        /* ===== Pola Webflow: hero dengan pratinjau produk ===== */
        .hero-eyebrow { display:inline-block; color:var(--accent); font-weight:800; font-size:.78rem; text-transform:uppercase; letter-spacing:.14em; margin-bottom:1rem; }
        .hero-preview { margin-top:2.6rem; background:var(--surface); border:1px solid var(--border); border-radius:1rem; box-shadow:var(--shadow-lg); overflow:hidden; text-align:left; }
        .preview-bar { display:flex; align-items:center; gap:.6rem; background:var(--surface-2); border-bottom:1px solid var(--border); padding:.6rem .9rem; }
        .preview-dot { width:11px; height:11px; border-radius:50%; background:var(--border); }
        .preview-dot:first-child { background:#f87171; }
        .preview-dot:nth-child(2) { background:#fbbf24; }
        .preview-dot:nth-child(3) { background:#34d399; }
        .preview-url { flex:1; background:var(--surface); border:1px solid var(--border); border-radius:.45rem; padding:.25rem .7rem; font-size:.8rem; color:var(--muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .preview-body { padding:1.1rem 1.2rem 1.3rem; }
        .preview-body h3 { margin:0 0 .2rem; font-size:1rem; }
        .preview-body .sub { color:var(--muted); font-size:.85rem; margin:0 0 .9rem; }
        .preview-row { display:flex; align-items:center; gap:.8rem; padding:.55rem 0; border-bottom:1px solid var(--border); }
        .preview-row:last-child { border-bottom:none; }
        .preview-row .vbar { flex:1; }
        .preview-row .v { font-weight:800; font-variant-numeric:tabular-nums; min-width:64px; text-align:right; }
        .vbar { height:8px; border-radius:99px; background:var(--surface-2); border:1px solid var(--border); overflow:hidden; }
        .vbar > span { display:block; height:100%; background:var(--accent); }

        /* ===== Pola Webflow: strip "dibangun dengan" ===== */
        .stack-strip { display:flex; flex-wrap:wrap; gap:.6rem 2rem; justify-content:center; align-items:center; padding:1.1rem 0; }
        .stack-strip .stack-label { color:var(--muted); font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; }
        .stack-strip .stack-item { font-weight:800; font-size:1rem; color:var(--muted); }

        /* ===== Pola Webflow: bento grid fitur ===== */
        .grid-bento { display:grid; grid-template-columns:repeat(3, 1fr); gap:1.1rem; }
        .grid-bento .span-2 { grid-column:span 2; }
        .mini-steps { display:flex; flex-wrap:wrap; gap:.45rem; margin-top:.9rem; }
        .mini-steps .chip { font-size:.8rem; }

        /* ===== Pola Webflow: stepper horizontal ===== */
        .stepper { list-style:none; margin:0; padding:0; display:grid; grid-template-columns:repeat(4, 1fr); gap:1.1rem; position:relative; }
        .stepper::before { content:""; position:absolute; top:17px; left:6%; right:6%; border-top:2px dashed var(--border); }
        .stepper li { position:relative; }
        .stepper .step-num { position:relative; z-index:1; }

        /* ===== Pola Webflow: kutipan verifikasi ===== */
        .quote-card { max-width:760px; margin:0 auto; text-align:center; }
        .quote-card blockquote { font-size:1.25rem; font-weight:700; line-height:1.5; margin:0 0 .8rem; }
        .quote-card blockquote::before { content:"\201C"; color:var(--accent); font-size:2.2rem; line-height:0; vertical-align:-.35em; margin-right:.15rem; }
        .quote-card cite { color:var(--muted); font-style:normal; font-size:.9rem; }


        /* ===== Gaya Stitch: hero dua kolom, kartu ringkasan, sorot prioritas ===== */
        .hero-grid { display:grid; grid-template-columns:1.15fr .85fr; gap:2.4rem; align-items:center; }
        .summary-card { background:var(--surface); border:1px solid var(--border); border-radius:1rem; padding:1.3rem 1.4rem; box-shadow:var(--shadow-lg); }
        .summary-card h3 { margin:0 0 .15rem; font-size:1.05rem; font-weight:800; }
        .summary-card .sub { color:var(--faint); font-size:.85rem; margin:0 0 1rem; }
        .summary-grid { display:grid; grid-template-columns:1fr 1fr; gap:.8rem; }
        .summary-box { background:var(--surface-2); border:1px solid var(--border); border-radius:.7rem; padding:.85rem 1rem; }
        .summary-box.wide { grid-column:1 / -1; }
        .summary-box .lbl { color:var(--faint); font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.1em; }
        .summary-box .num { font-family:var(--mono); font-size:1.7rem; font-weight:700; color:var(--accent); line-height:1.25; }
        .summary-box .cap { color:var(--muted); font-size:.82rem; }
        .badge-priority { background:var(--magenta); color:#fff; }
        tr.row-top td { background:var(--magenta-soft); }
        .card-warn { border-top:3px solid var(--magenta); }
        .card-solution { border-top:3px solid var(--accent); }
        .alt-list { display:grid; gap:.8rem; }
        .alt-card { display:flex; gap:.9rem; align-items:flex-start; background:var(--surface); border:1px solid var(--border); border-radius:.8rem; padding:1rem 1.1rem; box-shadow:var(--shadow); }
        .alt-card h3 { margin:0 0 .2rem; font-size:1rem; font-weight:700; }
        .alt-card p { margin:0; color:var(--muted); font-size:.92rem; }
        .split { display:grid; grid-template-columns:1fr 1.15fr; gap:1.4rem; align-items:start; }
        @media (max-width: 860px) {
            .hero-grid, .split { grid-template-columns:1fr; }
        }

        /* ===== Tampilan mobile: breakpoint bertingkat ===== */
        @media (max-width: 860px) {
            /* Navbar: tautan masuk ke panel hamburger di bawah bilah atas */
            .nav-toggle { display:inline-flex; }
            .nav-links {
                display:none; position:absolute; top:100%; left:0; right:0;
                flex-direction:column; align-items:stretch; gap:0;
                background:var(--surface); border-bottom:1px solid var(--border);
                box-shadow:var(--shadow-lg); padding:.5rem 1.2rem 1rem;
            }
            .topnav.nav-open .nav-links { display:flex; }
            .nav-links a:not(.btn) { display:flex; align-items:center; min-height:44px; padding:.6rem .1rem; border-bottom:1px solid var(--border); }
            .nav-links a:not(.btn)::after { display:none; }
            .nav-links a.btn { margin-top:.7rem; min-height:44px; display:flex; align-items:center; justify-content:center; }

            .hero { padding:3rem 0 2.4rem; }
            .hero h1 { font-size:clamp(1.9rem, 6.5vw, 2.5rem); }
            .hero p.lead { font-size:1.08rem; }
            .hero-stats { display:grid; grid-template-columns:repeat(2, 1fr); gap:1.1rem 1.4rem; }
            section.block { padding:2.4rem 0; }
            section.block h2 { font-size:clamp(1.45rem, 4.5vw, 1.9rem); }
            .grid-bento { grid-template-columns:repeat(2, 1fr); }
            .stepper { grid-template-columns:repeat(2, 1fr); }
            .stepper::before { display:none; }
        }
        @media (max-width: 640px) {
            .wrap { padding:0 1rem; }
            .btn { min-height:44px; display:inline-flex; align-items:center; justify-content:center; }
            .hero h1 { font-size:clamp(1.7rem, 8vw, 2.1rem); }
            /* Hero menumpuk vertikal, tombol CTA lebar penuh */
            .hero-cta { flex-direction:column; align-items:stretch; }
            .hero-cta .btn { width:100%; text-align:center; }
            /* Pratinjau dashboard di hero mengecil proporsional */
            .hero-preview { margin-top:2rem; }
            .preview-body { padding:.95rem 1rem 1.1rem; }
            .preview-row { flex-wrap:wrap; row-gap:.35rem; }
            .preview-row .pv-name { min-width:0; flex:1 1 130px; }
            .preview-row .vbar { flex:1 1 140px; }
            .grid-3, .grid-2, .grid-bento { grid-template-columns:1fr; }
            .grid-bento .span-2 { grid-column:auto; }
            /* Stepper Cara Kerja menjadi vertikal */
            .stepper { grid-template-columns:1fr; }
            .cta { padding:1.7rem 1.2rem; }
            .cta .btn { width:100%; margin-left:0 !important; }
            .cta .btn + .btn { margin-top:.6rem; }
            /* Tabel bisa digeser horizontal, kolom pertama lengket */
            .table-wrap table { min-width:580px; }
            .table-wrap th:first-child, .table-wrap td:first-child { position:sticky; left:0; z-index:1; background:var(--surface); }
            .table-wrap thead th:first-child { background:var(--surface-2); z-index:2; }
            .table-wrap tbody tr:nth-child(even) td:first-child { background:var(--surface-2); }
            footer.site .wrap { flex-direction:column; align-items:flex-start; gap:.4rem; }
        }
        @media (max-width: 400px) {
            /* Statistik hero menjadi satu kolom */
            .hero-stats { grid-template-columns:1fr; }
            .brand-sub { display:none; }
            .brand-name { font-size:.88rem; }
            .stack-strip { gap:.45rem 1.1rem; }
            .preview-url { display:none; }
        }

        /* ===== Penyempurnaan mobile HP (360–430px) ===== */
        html, body { overflow-x:clip; }
        img, svg { max-width:100%; }
        .nav-cta-mobile { display:none; }
        .table-wrap { -webkit-overflow-scrolling:touch; scrollbar-width:thin; }
        @media (max-width: 860px) {
            .brand { min-width:0; flex:1 1 auto; }
            .brand-mark { flex:0 0 auto; }
            .brand-name { white-space:normal; overflow:visible; line-height:1.15; display:block; }
            .brand-sub { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block; }
            /* Tombol masuk tetap terlihat di bilah atas, tidak tersembunyi di panel menu */
            .nav-cta-mobile { display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:.5rem .9rem; flex:0 0 auto; }
            .nav-links a.btn { display:none; }
            .topnav .wrap { gap:.6rem; }
            .hero-grid { gap:1.6rem; }
        }
        @media (max-width: 640px) {
            .brand-sub { display:block; font-size:.66rem; line-height:1.2; }
            .brand-name { font-size:.85rem; }
            .brand-mark { width:34px; height:34px; flex-basis:34px; }
            .hero { padding:2.2rem 0 2rem; }
            .hero-eyebrow, .eyebrow { letter-spacing:.09em; font-size:.72rem; }
            .hero p.lead { font-size:1.02rem; }
            .btn-lg { min-height:48px; font-size:1rem; }
            .summary-card { padding:1.1rem 1rem; }
            .summary-grid { gap:.6rem; }
            .summary-box { padding:.75rem .8rem; }
            .summary-box .num { font-size:1.45rem; }
            section.block { padding:2rem 0; }
            .card { padding:1.05rem 1rem; }
            .alt-card { padding:.9rem; gap:.7rem; }
            .cta { padding:1.6rem 1.1rem; }
            .cta h2 { font-size:1.35rem; }
            footer.site { padding:1.4rem 0; }
            /* Petunjuk visual tabel dapat digeser: bayangan tepi kanan */
            .table-wrap { box-shadow:inset -14px 0 14px -14px rgba(0,99,90,.35), var(--shadow); }
            th, td { padding:.55rem .6rem; }
        }
        @media (max-width: 400px) {
            .nav-cta-mobile { padding:.5rem .7rem; font-size:.88rem; }
            .summary-box .num { font-size:1.3rem; }
            .summary-box .lbl { font-size:.66rem; }
        }
    </style>
</head>
<body>
<header class="topnav">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">SPK</span>
            <span>
                <span class="brand-name">SPK TOPSIS SIAT</span>
                <span class="brand-sub">Universitas Negeri Gorontalo</span>
            </span>
        </a>
        <nav class="nav-links" id="nav-links">
            <a href="#masalah">Masalah</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#kriteria-alternatif">Kriteria &amp; Alternatif</a>
            <a href="#hasil-peringkat">Hasil Peringkat</a>
            <a class="btn" href="{{ route('criteria.index') }}">Masuk ke Aplikasi</a>
        </nav>
        <a class="btn nav-cta-mobile" href="{{ route('criteria.index') }}" aria-label="Masuk ke Aplikasi">Masuk</a>
        <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="nav-links">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<main>
    @yield('content')
</main>

<footer class="site">
    <div class="wrap">
        <span><strong>Sistem Pendukung Keputusan Prioritas Perbaikan Fitur SIAT</strong> — Universitas Negeri Gorontalo</span>
        <span>Tugas Besar SPK &middot; Kelompok 3 SI-A</span>
    </div>
</footer>

{{-- Animasi beranda: GSAP 3.15 + ScrollTrigger + Lenis 1.1.18 lewat CDN.
     Semua animasi bersifat progresif: bila CDN gagal dimuat atau pengguna
     memakai prefers-reduced-motion, halaman tetap tampil utuh tanpa animasi. --}}
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Navbar: beri bayangan saat halaman di-scroll (efek kaca tetap aktif).
    (function () {
        var nav = document.querySelector('.topnav');
        if (!nav) return;
        var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 8); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();

    // Menu hamburger (layar ≤860px): buka/tutup panel tautan navigasi.
    // Memilih tautan atau menekan Escape menutup panel kembali; tautan jangkar
    // tetap diteruskan ke penanganan Lenis di bawah.
    (function () {
        var nav = document.querySelector('.topnav');
        var toggle = document.querySelector('.nav-toggle');
        if (!nav || !toggle) return;
        var setOpen = function (open) {
            nav.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        toggle.addEventListener('click', function () { setOpen(!nav.classList.contains('nav-open')); });
        nav.querySelectorAll('.nav-links a').forEach(function (a) {
            a.addEventListener('click', function () { setOpen(false); });
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    })();

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hasGsap = typeof window.gsap !== 'undefined';
    var hasTrigger = hasGsap && typeof window.ScrollTrigger !== 'undefined';
    var lenis = null;

    // Lenis: guliran halus, disambung ke ticker GSAP bila GSAP tersedia.
    if (!reduced && typeof window.Lenis !== 'undefined') {
        lenis = new Lenis({ duration: 1.1 });
        if (hasTrigger) {
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
            gsap.ticker.lagSmoothing(0);
        } else {
            var raf = function (time) { lenis.raf(time); requestAnimationFrame(raf); };
            requestAnimationFrame(raf);
        }
        // Tautan jangkar navbar memakai Lenis (offset untuk navbar yang menempel).
        document.querySelectorAll('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var id = a.getAttribute('href');
                if (id.length > 1) {
                    var target = document.querySelector(id);
                    if (target) { e.preventDefault(); lenis.scrollTo(target, { offset: -70 }); }
                }
            });
        });
    }

    if (reduced || !hasTrigger) { return; }
    gsap.registerPlugin(ScrollTrigger);

    // Hero: judul, pengantar, tombol, dan statistik muncul berurutan.
    gsap.from('.anim-hero', {
        y: 28, opacity: 0, duration: 0.8, ease: 'power3.out', stagger: 0.12
    });

    // Bagian di bawah hero: kartu, tabel, dan CTA muncul saat di-scroll.
    gsap.utils.toArray('section.block .card, section.block .table-wrap, section.block .cta, section.block h2, section.block .intro, section.block .stack-item, .anim-reveal').forEach(function (el) {
        gsap.from(el, {
            y: 30, opacity: 0, duration: 0.7, ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true }
        });
    });

    // Angka statistik hero menghitung naik dari 0.
    document.querySelectorAll('.count[data-count]').forEach(function (el) {
        var target = parseFloat(el.getAttribute('data-count')) || 0;
        var state = { v: 0 };
        gsap.to(state, {
            v: target, duration: 1.2, ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 95%', once: true },
            onUpdate: function () { el.textContent = Math.round(state.v); }
        });
    });
});
</script>
</body>
</html>
