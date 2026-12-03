<?php

namespace Database\Seeders;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Score;
use Illuminate\Database\Seeder;

/**
 * Data uji resmi untuk memverifikasi perhitungan TOPSIS.
 *
 * Jalankan secara eksplisit (tidak dipanggil oleh DatabaseSeeder):
 *
 *   php artisan db:seed --class=SampleDataSeeder
 *
 * Hasil yang diharapkan dari data ini (diverifikasi oleh python/test_topsis.py):
 * V A1=0,8815; A2=0,5692; A3=0,5641; A4=0,4872; A5=0,2481
 * Peringkat: A1 > A2 > A3 > A4 > A5
 */
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            ['code' => 'C1', 'name' => 'Tingkat Urgensi Perbaikan', 'weight' => 25, 'attribute' => 'benefit', 'description' => 'Skor 1-5: seberapa mendesak fitur harus diperbaiki.'],
            ['code' => 'C2', 'name' => 'Jumlah Pengguna Terdampak', 'weight' => 20, 'attribute' => 'benefit', 'description' => 'Jumlah pengguna per semester.'],
            ['code' => 'C3', 'name' => 'Frekuensi Penggunaan Fitur', 'weight' => 20, 'attribute' => 'benefit', 'description' => 'Skor 1-5: seberapa sering fitur digunakan.'],
            ['code' => 'C4', 'name' => 'Dampak terhadap Proses Akademik', 'weight' => 15, 'attribute' => 'benefit', 'description' => 'Skor 1-5: dampak kerusakan fitur terhadap proses akademik.'],
            ['code' => 'C5', 'name' => 'Biaya Perbaikan', 'weight' => 10, 'attribute' => 'cost', 'description' => 'Perkiraan biaya perbaikan dalam juta Rupiah.'],
            ['code' => 'C6', 'name' => 'Waktu Pengerjaan', 'weight' => 10, 'attribute' => 'cost', 'description' => 'Perkiraan waktu pengerjaan dalam hari.'],
        ];

        $alternatives = [
            ['code' => 'A1', 'name' => 'Login & SSO'],
            ['code' => 'A2', 'name' => 'KRS Online'],
            ['code' => 'A3', 'name' => 'Nilai & KHS'],
            ['code' => 'A4', 'name' => 'Jadwal Kuliah'],
            ['code' => 'A5', 'name' => 'Pembayaran & Validasi UKT'],
        ];

        // Nilai per alternatif, urutan C1..C6.
        $scores = [
            'A1' => [5, 5000, 5, 5, 15, 7],
            'A2' => [5, 4800, 4, 5, 25, 14],
            'A3' => [4, 4500, 4, 5, 20, 10],
            'A4' => [3, 4000, 3, 4, 10, 5],
            'A5' => [4, 4700, 3, 4, 30, 21],
        ];

        $criterionModels = collect($criteria)
            ->map(fn (array $row) => Criterion::updateOrCreate(['code' => $row['code']], $row))
            ->values();

        foreach ($alternatives as $row) {
            $alternative = Alternative::updateOrCreate(['code' => $row['code']], $row);

            foreach ($criterionModels as $index => $criterion) {
                Score::updateOrCreate(
                    ['alternative_id' => $alternative->id, 'criterion_id' => $criterion->id],
                    ['value' => $scores[$row['code']][$index]],
                );
            }
        }
    }
}
