@extends('layouts.landing')

@section('title', 'Beranda')

@section('content')
    @php
        $fmtNum = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
        $expectedScores = $criteriaCount * $alternativesCount;
        $completePct = $expectedScores > 0 ? round($scoresCount / $expectedScores * 100) : 0;
    @endphp

    {{-- ===== Hero ===== --}}
    <section class="hero">
        <div class="wrap">
            <h1 class="anim-hero">Tentukan Prioritas Perbaikan Fitur SIAT dengan Tepat</h1>
            <p class="lead anim-hero">
                Sistem Pendukung Keputusan ini membantu menentukan urutan perbaikan fitur Sistem
                Informasi Akademik Terpadu (SIAT) secara objektif — berdasarkan kriteria, bobot,
                dan nilai dari kuesioner — menggunakan metode TOPSIS.
            </p>
            <div class="hero-cta anim-hero">
                <a class="btn btn-lg" href="{{ route('topsis.index') }}">Lihat Hasil TOPSIS</a>
                <a class="btn btn-ghost btn-lg" href="{{ route('criteria.index') }}">Mulai Isi Data</a>
            </div>
            <div class="hero-stats anim-hero">
                <div><div class="num"><span class="count" data-count="{{ $criteriaCount }}">{{ $criteriaCount }}</span></div><div class="lbl">Kriteria penilaian</div></div>
                <div><div class="num"><span class="count" data-count="{{ $alternativesCount }}">{{ $alternativesCount }}</span></div><div class="lbl">Fitur SIAT dinilai</div></div>
                <div><div class="num"><span class="count" data-count="{{ $scoresCount }}">{{ $scoresCount }}</span> / {{ $expectedScores }}</div><div class="lbl">Nilai terisi ({{ $completePct }}%)</div></div>
                <div><div class="num"><span class="count" data-count="{{ (int) round($totalWeight) }}">{{ $fmtNum($totalWeight) }}</span> / 100</div><div class="lbl">Total bobot</div></div>
            </div>
        </div>
    </section>

    {{-- ===== Tentang ===== --}}
    <section class="block" id="tentang">
        <div class="wrap">
            <p class="eyebrow">Tentang Aplikasi</p>
            <h2>Kenapa prioritas perbaikan perlu diputuskan dengan sistem?</h2>
            <p class="intro">
                Fitur SIAT dipakai ribuan pengguna setiap semester, tetapi sumber daya perbaikan
                terbatas. Aplikasi ini mengubah penilaian dari kuesioner menjadi satu urutan
                prioritas yang bisa dipertanggungjawabkan: fitur mana yang diperbaiki dulu,
                dan alasannya tercatat di setiap langkah perhitungan.
            </p>
            <div class="grid-3">
                <div class="card">
                    <h3>Objektif</h3>
                    <p>Keputusan diambil dari angka — urgensi, jumlah pengguna terdampak, frekuensi penggunaan, dampak akademik, biaya, dan waktu — bukan dari tebakan.</p>
                </div>
                <div class="card">
                    <h3>Transparan</h3>
                    <p>Setiap langkah TOPSIS ditampilkan: normalisasi, pembobotan, solusi ideal, jarak, sampai nilai preferensi dan peringkat akhir.</p>
                </div>
                <div class="card">
                    <h3>Fleksibel</h3>
                    <p>Kriteria, bobot, atribut benefit/cost, alternatif, dan nilai semuanya dapat diubah mengikuti hasil kuesioner terbaru.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Metode TOPSIS ===== --}}
    <section class="block alt" id="metode">
        <div class="wrap">
            <p class="eyebrow">Metode</p>
            <h2>Metode TOPSIS, langkah demi langkah</h2>
            <p class="intro">
                TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution)
                memilih alternatif yang paling dekat dengan solusi ideal positif dan paling jauh
                dari solusi ideal negatif. Perhitungannya dijalankan oleh Python dan hasilnya
                ditampilkan di halaman Hasil TOPSIS.
            </p>
            <div class="grid-3">
                <div class="card"><div class="step-num">1</div><h3>Matriks Keputusan</h3><p>Nilai setiap fitur untuk setiap kriteria disusun menjadi matriks awal.</p></div>
                <div class="card"><div class="step-num">2</div><h3>Normalisasi (R)</h3><p>Matriks dinormalisasi agar kriteria dengan satuan berbeda bisa dibandingkan.</p></div>
                <div class="card"><div class="step-num">3</div><h3>Pembobotan (Y)</h3><p>Matriks ternormalisasi dikalikan bobot kriteria, dengan total bobot 100.</p></div>
                <div class="card"><div class="step-num">4</div><h3>Solusi Ideal A+ dan A-</h3><p>Nilai terbaik dan terburuk tiap kriteria ditetapkan, memperhatikan atribut benefit dan cost.</p></div>
                <div class="card"><div class="step-num">5</div><h3>Jarak D+ dan D-</h3><p>Jarak setiap fitur ke solusi ideal positif dan negatif dihitung.</p></div>
                <div class="card"><div class="step-num">6</div><h3>Nilai Preferensi (V)</h3><p>Nilai V 0 sampai 1 menentukan peringkat — semakin dekat ke 1, semakin diprioritaskan.</p></div>
            </div>
        </div>
    </section>

    {{-- ===== Fitur ===== --}}
    <section class="block" id="fitur">
        <div class="wrap">
            <p class="eyebrow">Fitur Aplikasi</p>
            <h2>Semua yang Anda butuhkan untuk mengambil keputusan</h2>
            <p class="intro">Dari pengumpulan kriteria sampai peringkat akhir, semuanya ada dalam satu aplikasi.</p>
            <div class="grid-2">
                <div class="card"><h3>Kriteria Dinamis</h3><p>Tambah, ubah, dan hapus kriteria beserta bobot dan atribut benefit/cost-nya. Total bobot harus tepat 100.</p></div>
                <div class="card"><h3>Alternatif Dinamis</h3><p>Kelola daftar fitur SIAT yang dinilai — dari Login &amp; SSO sampai Pembayaran &amp; Validasi UKT.</p></div>
                <div class="card"><h3>Matriks Keputusan</h3><p>Isi nilai setiap fitur untuk setiap kriteria dalam satu formulir tabel yang rapi.</p></div>
                <div class="card"><h3>Hasil Langkah demi Langkah</h3><p>Perhitungan lengkap ditampilkan per langkah, lengkap dengan lencana peringkat dan bilah nilai preferensi.</p></div>
            </div>
        </div>
    </section>

    {{-- ===== Data saat ini: kriteria & alternatif ===== --}}
    <section class="block alt">
        <div class="wrap">
            <p class="eyebrow">Data Saat Ini</p>
            <h2>Kriteria dan alternatif yang sedang dinilai</h2>
            <p class="intro">Ringkasan data yang sudah masuk ke aplikasi. Data dapat diubah kapan saja dari menu aplikasi.</p>
            @if ($criteria->isEmpty())
                <div class="card"><p style="margin:0">Belum ada kriteria. <a href="{{ route('criteria.index') }}">Tambahkan kriteria hasil kuesioner Anda</a> untuk memulai.</p></div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Kode</th><th>Kriteria</th><th class="num">Bobot (%)</th><th>Atribut</th><th>Pedoman Skor / Keterangan</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($criteria as $criterion)
                                <tr>
                                    <td><span class="chip">{{ $criterion->code }}</span></td>
                                    <td><strong>{{ $criterion->name }}</strong></td>
                                    <td class="num">{{ $fmtNum($criterion->weight) }}</td>
                                    <td>
                                        @if ($criterion->attribute === 'benefit')
                                            <span class="badge badge-benefit">Benefit</span>
                                        @else
                                            <span class="badge badge-cost">Cost</span>
                                        @endif
                                    </td>
                                    <td>{{ $criterion->description }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            @if ($alternatives->isNotEmpty())
                <div class="grid-3" style="margin-top:1.1rem">
                    @foreach ($alternatives as $alternative)
                        <div class="card">
                            <h3><span class="chip">{{ $alternative->code }}</span> {{ $alternative->name }}</h3>
                            <p>{{ $alternative->description ?: 'Fitur SIAT yang dinilai dalam sistem ini.' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
            <p style="margin-top:1.2rem">
                @if ((float) $totalWeight === 100.0 && $expectedScores > 0 && $scoresCount >= $expectedScores)
                    <span class="badge badge-ok">Data lengkap — siap dihitung</span>
                @else
                    <span class="badge badge-warn">Data belum lengkap — lengkapi kriteria, alternatif, dan matriks nilai</span>
                @endif
            </p>
        </div>
    </section>

    {{-- ===== Cara kerja ===== --}}
    <section class="block" id="cara-kerja">
        <div class="wrap">
            <p class="eyebrow">Cara Kerja</p>
            <h2>Mulai dalam empat langkah</h2>
            <p class="intro">Alur penggunaan aplikasi, dari data kuesioner sampai peringkat prioritas.</p>
            <div class="grid-2">
                <div class="card"><div class="step-num">1</div><h3>Isi Kriteria</h3><p>Tentukan kriteria penilaian beserta bobot dan atribut benefit/cost. Total bobot harus tepat 100.</p></div>
                <div class="card"><div class="step-num">2</div><h3>Isi Alternatif</h3><p>Daftarkan fitur-fitur SIAT yang akan dinilai prioritas perbaikannya.</p></div>
                <div class="card"><div class="step-num">3</div><h3>Isi Matriks Keputusan</h3><p>Masukkan nilai setiap fitur untuk setiap kriteria, lalu simpan matriksnya.</p></div>
                <div class="card"><div class="step-num">4</div><h3>Lihat Hasil TOPSIS</h3><p>Buka halaman Hasil TOPSIS untuk melihat peringkat prioritas beserta seluruh langkah perhitungannya.</p></div>
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section class="block">
        <div class="wrap">
            <div class="cta">
                <h2>Siap menentukan prioritas perbaikan fitur SIAT?</h2>
                <p>Buka aplikasi dan lihat peringkatnya — atau lengkapi dulu data kuesioner Anda.</p>
                <a class="btn btn-lg" href="{{ route('topsis.index') }}">Lihat Hasil TOPSIS</a>
                <a class="btn btn-ghost btn-lg" href="{{ route('scores.index') }}" style="margin-left:.6rem">Isi Matriks Keputusan</a>
            </div>
        </div>
    </section>
@endsection
