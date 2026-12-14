<?php

namespace Database\Seeders;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Score;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data final laporan Kelompok 3 (alternatif A1-A4, kriteria C1-C6).
 *
 * Menjalankan seeder ini MENGHAPUS data lama (termasuk data uji)
 * lalu mengisi data final. Jalankan secara eksplisit:
 *
 *   php artisan db:seed --class=FinalDataSeeder
 *
 * Catatan bobot: bobot C6 di laporan tertulis 16,8 sehingga totalnya
 * 100,1. Di sini C6 = 16,7 agar total tepat 100 (syarat perhitungan).
 * Hasil yang diharapkan: V A1=0,6985; A2=0,5348; A3=0,9467; A4=0,0000
 * Peringkat: A3 > A1 > A2 > A4
 */
class FinalDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('scores')->delete();
        DB::table('alternatives')->delete();
        DB::table('criteria')->delete();

        $criteria = [
            ['code' => 'C1', 'name' => 'Dampak Layanan', 'weight' => 17.7, 'attribute' => 'benefit', 'description' => 'Skala 1-5: 1 = dampak sangat kecil (hanya menyangkut tampilan); 5 = dampak sangat besar terhadap layanan akademik.'],
            ['code' => 'C2', 'name' => 'Urgensi Keluhan', 'weight' => 17.0, 'attribute' => 'benefit', 'description' => 'Skala 1-5: 1 = keluhan jarang dan tidak mendesak; 5 = keluhan sangat sering dan sangat mendesak.'],
            ['code' => 'C3', 'name' => 'Estimasi Biaya', 'weight' => 14.7, 'attribute' => 'cost', 'description' => 'Juta rupiah, berdasarkan estimasi teknis.'],
            ['code' => 'C4', 'name' => 'Estimasi Waktu', 'weight' => 17.6, 'attribute' => 'cost', 'description' => 'Hari kerja, berdasarkan estimasi teknis.'],
            ['code' => 'C5', 'name' => 'Jumlah Pengguna Terdampak', 'weight' => 16.3, 'attribute' => 'benefit', 'description' => 'Jumlah orang, berdasarkan observasi.'],
            ['code' => 'C6', 'name' => 'Kompleksitas dan Risiko Teknis', 'weight' => 16.7, 'attribute' => 'cost', 'description' => 'Skala 1-5: 1 = sangat sederhana dan berisiko rendah; 5 = sangat kompleks dan berisiko tinggi.'],
        ];

        $alternatives = [
            ['code' => 'A1', 'name' => 'Perbaikan fitur Lupa Password'],
            ['code' => 'A2', 'name' => 'Pembaruan modul Pengumuman agar selalu up to date'],
            ['code' => 'A3', 'name' => 'Penggantian verifikasi login ke Cloudflare'],
            ['code' => 'A4', 'name' => 'Perbaikan dan aktivasi fitur E-Learning'],
        ];

        // Nilai matriks keputusan per alternatif, urutan C1..C6.
        $scores = [
            'A1' => [4.49, 4.49, 2, 14, 5000, 3],
            'A2' => [3.86, 3.86, 3, 21, 5000, 2],
            'A3' => [4.20, 4.20, 1, 7, 5000, 2],
            'A4' => [3.71, 3.71, 5, 30, 3000, 4],
        ];

        $criterionModels = collect($criteria)
            ->map(fn (array $row) => Criterion::create($row))
            ->values();

        foreach ($alternatives as $row) {
            $alternative = Alternative::create($row);

            foreach ($criterionModels as $index => $criterion) {
                Score::create([
                    'alternative_id' => $alternative->id,
                    'criterion_id' => $criterion->id,
                    'value' => $scores[$row['code']][$index],
                ]);
            }
        }
    }
}
