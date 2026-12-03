# SPK Prioritas Perbaikan Fitur SIAT — Metode TOPSIS (Laravel + Python)

Pengembangan Sistem Pendukung Keputusan Penentuan Prioritas Perbaikan Fitur
Sistem Informasi Akademik Terpadu (SIAT) Menggunakan Metode TOPSIS.

Tugas Besar Sistem Pendukung Keputusan — Program Studi Sistem Informasi.

Aplikasi ini adalah versi Laravel + Python dari aplikasi SPK SIAT.
Laravel mengelola antarmuka, data, dan basis data; seluruh perhitungan
TOPSIS dilakukan oleh script Python.

## Teknologi

- **Laravel 13** dengan **PHP 8.3+** — routing, controller, Blade, Eloquent ORM
- **Python 3** (standard library saja, tanpa numpy/pandas) — mesin TOPSIS di `python/topsis.py`
- **SQLite** (bawaan/default) atau **MySQL** — basis data
- Validasi dan proses eksternal: Symfony Process (bagian dari Laravel)

## Cara Kerja Integrasi Laravel -> Python

1. Pengguna mengisi kriteria, alternatif, dan matriks keputusan lewat Laravel.
   Data tersimpan di tabel `criteria`, `alternatives`, dan `scores`.
2. `TopsisController` mengumpulkan data dari basis data dan memeriksa total
   bobot kriteria harus 100 serta matriks keputusan lengkap.
3. `app/Services/TopsisService.php` menjalankan Python sebagai proses terpisah
   memakai Symfony Process, mengirim data sebagai **JSON lewat stdin**, dengan
   batas waktu (timeout) dan penanganan error.
4. `python/topsis.py` menghitung: pembagi normalisasi, matriks ternormalisasi
   (R), matriks terbobot (Y), solusi ideal positif (A+) dan negatif (A-),
   jarak D+ dan D-, nilai preferensi V, dan peringkat — lalu menulis hasil
   **JSON ke stdout**.
5. Laravel membaca JSON tersebut dan menampilkannya langkah demi langkah di
   halaman Hasil TOPSIS. Tidak ada perhitungan TOPSIS duplikat di PHP;
   sumber kebenaran perhitungan adalah Python.

Konfigurasi ada di `.env`:

```
TOPSIS_PYTHON_BINARY=python      # Windows; gunakan python3 di Linux/macOS
TOPSIS_SCRIPT_PATH=python/topsis.py
```

Format input/output JSON didokumentasikan lengkap di kepala berkas
`python/topsis.py`.

## Instalasi di Windows (Laragon/XAMPP)

Syarat: PHP 8.3+, Composer, dan Python 3 terpasang dan dapat dipanggil dari
terminal (`python --version`).

```bat
cd spk-siat-topsis
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Buka http://localhost:8000 di peramban.

Catatan basis data: bawaan `.env.example` memakai SQLite. Untuk SQLite,
buat berkas kosong `database/database.sqlite` sebelum `migrate` bila belum ada.
Untuk MySQL, ubah `DB_CONNECTION=mysql` dan isian `DB_*` di `.env`, lalu buat
database kosong bernama sesuai `DB_DATABASE` (mis. lewat phpMyAdmin/Laragon).

Untuk mengisi data uji resmi:

```bat
php artisan db:seed --class=SampleDataSeeder
```

## Instalasi di Linux

Syarat: PHP 8.3+ beserta ekstensi yang dibutuhkan Laravel, Composer, Python 3.

```bash
cd spk-siat-topsis
composer install
cp .env.example .env
sed -i 's/TOPSIS_PYTHON_BINARY=python/TOPSIS_PYTHON_BINARY=python3/' .env
php artisan key:generate
touch database/database.sqlite   # hanya bila memakai SQLite
php artisan migrate
php artisan serve
```

Untuk MySQL di Linux, sesuaikan `DB_*` di `.env` seperti catatan Windows di atas.

## Verifikasi Perhitungan Python

Mesin TOPSIS dapat diuji tanpa Laravel:

```bash
python3 python/test_topsis.py     # Linux/macOS
python python\test_topsis.py      # Windows
```

Uji memakai data uji resmi (6 kriteria: Urgensi 25 benefit, Pengguna
Terdampak 20 benefit, Frekuensi 20 benefit, Dampak Akademik 15 benefit,
Biaya 10 cost, Waktu 10 cost; 5 alternatif fitur SIAT) dan memeriksa dengan
toleransi 0,001:

- Nilai preferensi: A1 = 0,8815; A2 = 0,5692; A3 = 0,5641; A4 = 0,4872; A5 = 0,2481
- Peringkat: A1 > A2 > A3 > A4 > A5
- A+ = [0,1310; 0,0970; 0,1155; 0,0725; 0,0211; 0,0176]

Hasil Python terverifikasi cocok dengan perhitungan manual dan dengan versi
aplikasi sebelumnya untuk data uji yang sama.

## Struktur Direktori

```
app/
  Http/Controllers/   CriterionController, AlternativeController,
                      ScoreController, TopsisController, HomeController
  Models/             Criterion, Alternative, Score
  Services/           TopsisService (jembatan ke Python)
config/topsis.php     Konfigurasi path Python & script TOPSIS
database/
  migrations/         Tabel users/cache/jobs bawaan + criteria, alternatives, scores
  seeders/            DatabaseSeeder (kosong) & SampleDataSeeder (data uji)
python/
  topsis.py           Mesin TOPSIS (JSON stdin -> JSON stdout)
  test_topsis.py      Uji otomatis dengan data uji resmi
resources/views/      Blade: layout, beranda, kriteria, alternatif,
                      matriks keputusan, hasil TOPSIS
routes/web.php        Rute web
```

## Langkah Penggunaan

1. Isi **Kriteria** beserta bobot dan atribut benefit/cost (total bobot = 100).
2. Isi **Alternatif**, yaitu fitur-fitur SIAT yang akan dinilai.
3. Isi **Matriks Keputusan** dengan nilai setiap alternatif untuk setiap kriteria.
4. Buka **Hasil TOPSIS** untuk melihat seluruh tahapan perhitungan dan peringkat
   prioritas perbaikan.
