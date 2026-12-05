<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') — SPK SIAT TOPSIS</title>
    <style>
        :root {
            color-scheme: light;
            --bg:#ffffff; --bg-soft:#f2f5f7; --surface:#ffffff; --surface-2:#f6f8fa;
            --text:#17222e; --muted:#5b6b7c; --border:#d9dfe7;
            --accent:#1e40af; --accent-strong:#1e3a8a; --accent-soft:#dbeafe; --on-accent:#ffffff;
            --danger:#b91c1c;
            --benefit-bg:#dcfce7; --benefit-fg:#15803d;
            --cost-bg:#fdf0e2; --cost-fg:#8a5410;
            --gold:#b8860b; --gold-bg:#fbf3d5;
            --success-bg:#e5f4ea; --success-fg:#14532d;
            --warn-bg:#fef3c7; --warn-fg:#7c5410;
            --shadow:0 1px 3px rgba(16,24,40,.08);
            --shadow-lg:0 10px 30px rgba(16,24,40,.12);
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --bg:#0d1319; --bg-soft:#101a22; --surface:#16202b; --surface-2:#1b2836;
                --text:#e9eff6; --muted:#9db0c3; --border:#2e4055;
                --accent:#60a5fa; --accent-strong:#93c5fd; --accent-soft:#172554; --on-accent:#0b1e3f;
                --danger:#fca5a5;
                --benefit-bg:#123524; --benefit-fg:#86efac;
                --cost-bg:#3a2a12; --cost-fg:#fbbf24;
                --gold:#fbbf24; --gold-bg:#3a2f10;
                --success-bg:#123524; --success-fg:#86efac;
                --warn-bg:#3a2f10; --warn-fg:#fcd34d;
                --shadow:0 1px 3px rgba(0,0,0,.4);
                --shadow-lg:0 10px 30px rgba(0,0,0,.5);
            }
        }
        * { box-sizing: border-box; }
        /* Lenis: jangan pakai scroll-behavior smooth di html, karena berbenturan dengan Lenis. */
        html.lenis, html.lenis body { height:auto; }
        .lenis.lenis-smooth { scroll-behavior:auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior:contain; }
        .lenis.lenis-stopped { overflow:hidden; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--text); line-height:1.6; }
        a { color:var(--accent); }
        .wrap { max-width:1100px; margin:0 auto; padding:0 1.2rem; }

        /* ===== Navbar atas ===== */
        .topnav { position:sticky; top:0; z-index:10; background:var(--bg); border-bottom:1px solid var(--border); }
        .topnav .wrap { display:flex; align-items:center; gap:1.4rem; padding-top:.7rem; padding-bottom:.7rem; }
        .brand { display:flex; gap:.6rem; align-items:center; text-decoration:none; color:var(--text); margin-right:auto; }
        .brand-mark {
            width:38px; height:38px; flex:0 0 38px; border-radius:.6rem; background:var(--accent); color:var(--on-accent);
            display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.78rem;
        }
        .brand-name { font-weight:800; line-height:1.25; font-size:.95rem; }
        .brand-sub { color:var(--muted); font-size:.72rem; }
        .nav-links { display:flex; gap:1.2rem; align-items:center; }
        .nav-links a { color:var(--text); text-decoration:none; font-weight:600; font-size:.92rem; }
        .nav-links a:hover { color:var(--accent); }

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
        .chip { display:inline-block; padding:.14rem .5rem; border-radius:.45rem; background:var(--surface-2); border:1px solid var(--border); font-weight:700; font-size:.85rem; }
        .muted { color:var(--muted); }

        /* ===== Hero ===== */
        .hero { background:linear-gradient(180deg, var(--accent-soft), var(--bg)); padding:4rem 0 3rem; }
        .hero h1 { font-size:2.3rem; line-height:1.2; margin:0 0 .9rem; max-width:20ch; }
        .hero p.lead { font-size:1.12rem; color:var(--muted); max-width:62ch; margin:0 0 1.6rem; }
        .hero-cta { display:flex; gap:.8rem; flex-wrap:wrap; margin-bottom:2.2rem; }
        .hero-stats { display:flex; gap:2.2rem; flex-wrap:wrap; }
        .hero-stats .num { font-size:1.6rem; font-weight:800; font-variant-numeric:tabular-nums; }
        .hero-stats .lbl { color:var(--muted); font-size:.85rem; }

        /* ===== Bagian ===== */
        section.block { padding:3.2rem 0; }
        section.block.alt { background:var(--bg-soft); }
        .eyebrow { color:var(--accent-strong); font-weight:800; font-size:.8rem; text-transform:uppercase; letter-spacing:.08em; margin:0 0 .4rem; }
        section.block h2 { font-size:1.6rem; margin:0 0 .6rem; }
        section.block .intro { color:var(--muted); max-width:70ch; margin:0 0 1.8rem; }
        .grid-3 { display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.1rem; }
        .grid-2 { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:1.1rem; }
        .card { background:var(--surface); border:1px solid var(--border); border-radius:.8rem; padding:1.2rem 1.3rem; box-shadow:var(--shadow); }
        .card h3 { margin:0 0 .4rem; font-size:1.05rem; }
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
        td.num, th.num { text-align:right; font-variant-numeric:tabular-nums; }

        /* ===== CTA & footer ===== */
        .cta { background:var(--accent); color:var(--on-accent); border-radius:1rem; padding:2.2rem 2rem; text-align:center; }
        .cta h2 { margin:0 0 .5rem; }
        .cta p { margin:0 0 1.4rem; opacity:.9; }
        .cta .btn { background:var(--on-accent); color:var(--accent-strong); border-color:var(--on-accent); }
        .cta .btn-ghost { background:transparent; color:var(--on-accent); border-color:var(--on-accent); }
        footer.site { border-top:1px solid var(--border); padding:2rem 0; color:var(--muted); font-size:.85rem; }
        footer.site .wrap { display:flex; gap:1rem; flex-wrap:wrap; justify-content:space-between; align-items:center; }

        .alert { padding:.75rem 1rem; border-radius:.6rem; margin:1rem auto; border:1px solid var(--border); background:var(--surface); max-width:1100px; }
        .alert-success { background:var(--success-bg); color:var(--success-fg); border-color:transparent; }
        .alert-error { background:var(--danger-soft, #fdecec); color:var(--danger); border-color:transparent; }

        @media (max-width: 760px) {
            .hero h1 { font-size:1.8rem; }
            .nav-links a:not(.btn) { display:none; }
            section.block { padding:2.2rem 0; }
        }
    </style>
</head>
<body>
<header class="topnav">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">SPK</span>
            <span>
                <span class="brand-name">SPK Prioritas Perbaikan Fitur SIAT</span><br>
                <span class="brand-sub">Sistem Pendukung Keputusan · TOPSIS</span>
            </span>
        </a>
        <nav class="nav-links">
            <a href="#tentang">Tentang</a>
            <a href="#metode">Metode</a>
            <a href="#fitur">Fitur</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="{{ route('topsis.index') }}">Hasil TOPSIS</a>
            <a class="btn" href="{{ route('criteria.index') }}">Buka Aplikasi</a>
        </nav>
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
        <span><strong>SPK Prioritas Perbaikan Fitur SIAT</strong> — metode TOPSIS, dihitung oleh Python, ditampilkan oleh Laravel.</span>
        <span>Tugas Besar Sistem Pendukung Keputusan</span>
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
    gsap.utils.toArray('section.block .card, section.block .table-wrap, section.block .cta, section.block h2, section.block .intro').forEach(function (el) {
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
