@extends('layouts.landing')

@section('title', 'Beranda')

@section('content')
    {{-- ===== Hero dua kolom (referensi desain Stitch) ===== --}}
    <section class="hero">
        <div class="wrap">
            <div class="hero-grid">
                <div>
                    <span class="hero-eyebrow anim-hero">Tugas Besar SPK &middot; Kelompok 3 SI-A &middot; Metode TOPSIS</span>
                    <h1 class="anim-hero">Penentuan Prioritas Perbaikan Fitur SIAT Universitas Negeri Gorontalo</h1>
                    <p class="lead anim-hero">
                        Sistem Pendukung Keputusan ini membantu pengelola SIAT dan tim pengembang
                        menentukan fitur yang harus diperbaiki lebih dulu berdasarkan penilaian
                        terukur dari kuesioner pengguna, menggunakan metode TOPSIS.
                    </p>
                    <div class="hero-cta anim-hero" style="margin-bottom:0">
                        <a class="btn btn-lg" href="{{ route('criteria.index') }}">Masuk ke Aplikasi SPK &rarr;</a>
                        <a class="btn btn-ghost btn-lg" href="#hasil-peringkat">Lihat Hasil Peringkat</a>
                    </div>
                </div>
                <div class="summary-card anim-hero">
                    <h3>Ringkasan Data Evaluasi</h3>
                    <p class="sub">Basis perhitungan kuesioner SIAT UNG</p>
                    <div class="summary-grid">
                        <div class="summary-box">
                            <div class="lbl">Alternatif Fitur</div>
                            <div class="num">4</div>
                        </div>
                        <div class="summary-box">
                            <div class="lbl">Kriteria Penilaian</div>
                            <div class="num">6</div>
                        </div>
                        <div class="summary-box wide">
                            <div class="lbl">Total Responden Kuesioner</div>
                            <div class="num">103</div>
                            <div class="cap">99 mahasiswa, 3 dosen, 1 operator</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Masalah ===== --}}
    <section class="block" id="masalah">
        <div class="wrap">
            <p class="eyebrow">Masalah</p>
            <h2>Mengapa Prioritas Perbaikan Memerlukan Penilaian Terukur?</h2>
            <p class="intro">
                Fitur SIAT dipakai ribuan pengguna setiap semester, tetapi sumber daya perbaikan
                terbatas. Tanpa penilaian terukur, urutan perbaikan mudah ditentukan oleh keluhan
                yang paling baru terdengar, bukan oleh kebutuhan yang paling besar.
            </p>
            <div class="grid-2">
                <div class="card card-warn">
                    <h3>Kondisi Sebelumnya</h3>
                    <p>
                        Urutan perbaikan fitur berdasarkan perkiraan atau keluhan terbaru, sehingga
                        sulit menimbang urgensi terhadap biaya, waktu, dan kompleksitas teknis.
                        Masukan mahasiswa, dosen, dan operator juga belum teragregasi menjadi satu
                        dasar keputusan.
                    </p>
                </div>
                <div class="card card-solution">
                    <h3>Solusi dengan TOPSIS</h3>
                    <p>
                        Setiap alternatif dinilai secara seragam terhadap 6 kriteria benefit dan
                        cost, dengan bobot yang berasal dari 103 responden kuesioner. Hasilnya
                        berupa urutan prioritas yang transparan, lengkap dengan jejak perhitungan
                        langkah demi langkah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Cara kerja ===== --}}
    <section class="block alt" id="cara-kerja">
        <div class="wrap">
            <p class="eyebrow">Cara Kerja</p>
            <h2>Cara Kerja Sistem &amp; Metode TOPSIS</h2>
            <p class="intro">
                TOPSIS memilih alternatif yang paling dekat dengan solusi ideal positif dan
                paling jauh dari solusi ideal negatif. Alur penggunaannya empat langkah:
            </p>
            <ol class="stepper">
                <li class="card"><div class="step-num">1</div><h3>Kelola Kriteria, Bobot &amp; Alternatif</h3><p>Tentukan kriteria penilaian beserta bobot dan atribut benefit/cost, lalu daftarkan fitur SIAT yang dinilai.</p></li>
                <li class="card"><div class="step-num">2</div><h3>Isi Matriks Penilaian</h3><p>Masukkan nilai setiap alternatif untuk setiap kriteria berdasarkan hasil kuesioner dan estimasi teknis.</p></li>
                <li class="card"><div class="step-num">3</div><h3>Hitung Metode TOPSIS</h3><p>Sistem menormalisasi matriks, membobotkannya, lalu menghitung jarak ke solusi ideal positif dan negatif.</p></li>
                <li class="card"><div class="step-num">4</div><h3>Peringkat &amp; Ekspor Laporan</h3><p>Lihat peringkat prioritas beserta nilai preferensi V, lalu cetak laporan atau unduh hasilnya sebagai CSV.</p></li>
            </ol>
        </div>
    </section>

    {{-- ===== Kriteria & alternatif (data final kelompok, 103 responden) ===== --}}
    <section class="block" id="kriteria-alternatif">
        <div class="wrap">
            <p class="eyebrow">Kriteria &amp; Alternatif</p>
            <h2>Kriteria dan Alternatif yang Dinilai</h2>
            <p class="intro">
                Empat alternatif perbaikan fitur dinilai dengan enam kriteria. Bobot berasal dari
                rata-rata tingkat kepentingan gabungan 103 responden yang dinormalisasi menjadi
                total 100%.
            </p>
            <div class="split">
                <div class="alt-list">
                    <div class="alt-card">
                        <span class="chip">A1</span>
                        <div>
                            <h3>Perbaikan Fitur Lupa Password</h3>
                            <p>Mempermudah mahasiswa yang lupa kata sandi untuk memulihkan akses akun SIAT secara mandiri.</p>
                        </div>
                    </div>
                    <div class="alt-card">
                        <span class="chip">A2</span>
                        <div>
                            <h3>Pembaruan Modul Pengumuman</h3>
                            <p>Memastikan modul pengumuman selalu up to date sehingga informasi akademik tidak terlewat.</p>
                        </div>
                    </div>
                    <div class="alt-card">
                        <span class="chip">A3</span>
                        <div>
                            <h3>Penggantian Verifikasi Login ke Cloudflare</h3>
                            <p>Mengganti verifikasi login yang menyulitkan pengguna dengan verifikasi Cloudflare yang lebih lancar.</p>
                        </div>
                    </div>
                    <div class="alt-card">
                        <span class="chip">A4</span>
                        <div>
                            <h3>Perbaikan &amp; Aktivasi Fitur E-Learning</h3>
                            <p>Memperbaiki dan mengaktifkan kembali fitur e-learning untuk mendukung perkuliahan daring.</p>
                        </div>
                    </div>
                </div>
                <div class="table-wrap" style="margin:0">
                    <table>
                        <thead>
                            <tr><th>Kode</th><th>Kriteria Penilaian</th><th>Atribut</th><th class="num">Bobot (%)</th></tr>
                        </thead>
                        <tbody>
                            <tr><td><span class="chip">C1</span></td><td><strong>Dampak Layanan</strong></td><td><span class="badge badge-benefit">Benefit</span></td><td class="num">17,6</td></tr>
                            <tr><td><span class="chip">C2</span></td><td><strong>Urgensi Keluhan</strong></td><td><span class="badge badge-benefit">Benefit</span></td><td class="num">17,1</td></tr>
                            <tr><td><span class="chip">C3</span></td><td><strong>Estimasi Biaya</strong></td><td><span class="badge badge-cost">Cost</span></td><td class="num">14,8</td></tr>
                            <tr><td><span class="chip">C4</span></td><td><strong>Estimasi Waktu</strong></td><td><span class="badge badge-cost">Cost</span></td><td class="num">17,2</td></tr>
                            <tr><td><span class="chip">C5</span></td><td><strong>Jumlah Pengguna Terdampak</strong></td><td><span class="badge badge-benefit">Benefit</span></td><td class="num">16,6</td></tr>
                            <tr><td><span class="chip">C6</span></td><td><strong>Kompleksitas &amp; Risiko Teknis</strong></td><td><span class="badge badge-cost">Cost</span></td><td class="num">16,7</td></tr>
                        </tbody>
                        <tfoot>
                            <tr><th colspan="3">Total Bobot (6 Kriteria)</th><th class="num">100,0</th></tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Hasil peringkat (data final kelompok, 103 responden) ===== --}}
    <section class="block alt" id="hasil-peringkat">
        <div class="wrap">
            <p class="eyebrow">Hasil Peringkat</p>
            <h2>Hasil Peringkat Terakhir TOPSIS</h2>
            <p class="intro">
                Berdasarkan kuesioner 103 responden (99 mahasiswa, 3 dosen, 1 operator) dan
                estimasi teknis, urutan prioritas perbaikan fitur SIAT adalah sebagai berikut.
                Semakin besar nilai preferensi V, semakin tinggi prioritasnya.
            </p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Peringkat</th><th>Alternatif Perbaikan Fitur</th><th class="num">Nilai Preferensi (V)</th><th>Status Prioritas</th></tr>
                    </thead>
                    <tbody>
                        <tr class="row-top">
                            <td><span class="rank rank-1">1</span></td>
                            <td><span class="chip">A3</span> <strong>Penggantian Verifikasi Login ke Cloudflare</strong></td>
                            <td class="num">0,9735</td>
                            <td><span class="badge badge-priority">Prioritas Utama</span></td>
                        </tr>
                        <tr>
                            <td><span class="rank rank-2">2</span></td>
                            <td><span class="chip">A1</span> <strong>Perbaikan Fitur Lupa Password</strong></td>
                            <td class="num">0,6983</td>
                            <td><span class="badge badge-benefit">Prioritas Kedua</span></td>
                        </tr>
                        <tr>
                            <td><span class="rank rank-3">3</span></td>
                            <td><span class="chip">A2</span> <strong>Pembaruan Modul Pengumuman</strong></td>
                            <td class="num">0,5404</td>
                            <td><span class="badge badge-benefit">Prioritas Ketiga</span></td>
                        </tr>
                        <tr>
                            <td><span class="rank">4</span></td>
                            <td><span class="chip">A4</span> <strong>Perbaikan &amp; Aktivasi Fitur E-Learning</strong></td>
                            <td class="num">0,0000</td>
                            <td><span class="badge badge-benefit">Prioritas Keempat</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section class="block">
        <div class="wrap">
            <div class="cta">
                <h2>Siap Mengelola Data &amp; Menghitung Prioritas TOPSIS?</h2>
                <p>Buka aplikasi untuk mengelola kriteria dan alternatif, mengisi matriks penilaian, dan melihat perhitungan lengkapnya.</p>
                <a class="btn btn-lg" href="{{ route('criteria.index') }}">Masuk ke Aplikasi SPK</a>
            </div>
        </div>
    </section>
@endsection
