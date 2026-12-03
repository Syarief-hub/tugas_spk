# SPK Prioritas Perbaikan Fitur SIAT — Metode TOPSIS

Pengembangan Sistem Pendukung Keputusan Penentuan Prioritas Perbaikan Fitur
Sistem Informasi Akademik Terpadu (SIAT) Menggunakan Metode TOPSIS.

Tugas Besar Sistem Pendukung Keputusan — Program Studi Sistem Informasi.

## Tentang Aplikasi

Aplikasi web ini membantu pengelola SIAT menentukan urutan prioritas
perbaikan fitur berdasarkan beberapa kriteria. Kriteria, bobot, atribut
(benefit/cost), alternatif (fitur SIAT), dan nilai penilaian dapat dikelola
secara dinamis, kemudian diolah dengan metode TOPSIS hingga menghasilkan
peringkat prioritas perbaikan.

## Tahapan Perhitungan TOPSIS

1. Menyusun matriks keputusan.
2. Menghitung matriks ternormalisasi (R): `r_ij = x_ij / sqrt(sum(x_ij^2))`.
3. Menghitung matriks ternormalisasi terbobot (Y): `y_ij = w_j * r_ij`.
4. Menentukan solusi ideal positif (A+) dan solusi ideal negatif (A-),
   dengan memperhatikan atribut benefit dan cost setiap kriteria.
5. Menghitung jarak setiap alternatif ke A+ (D+) dan ke A- (D-).
6. Menghitung nilai preferensi: `V_i = D- / (D+ + D-)`.
7. Mengurutkan alternatif berdasarkan nilai V terbesar sebagai prioritas
   perbaikan tertinggi.

## Teknologi

- Bahasa: TypeScript
- Frontend: React 19, TanStack React Query, Recharts
- Styling: Tailwind CSS 4 (mode terang dan gelap)
- Backend: Server actions TypeScript dengan validasi Zod
- Basis data: SQLite dengan Drizzle ORM (tabel `criteria`, `alternatives`, `scores`)
- Runtime & package manager: Bun
- Platform: Hatch Spaces (`@hatch/space-sdk`)

## Struktur Direktori

```
client/   Antarmuka pengguna (React + TypeScript)
  src/    App.tsx, main.tsx, api.ts, theme.css
server/   Logika server dan perhitungan TOPSIS
  src/    actions.ts, schema.ts
drizzle/  Migrasi basis data SQLite
```

## Catatan

Kode sumber ini merupakan snapshot dari aplikasi yang berjalan di platform
Hatch Spaces, sehingga dependensi `@hatch/space-sdk` digunakan untuk
menjalankan server actions dan mengakses basis data di platform tersebut.
Data kriteria, alternatif, dan nilai yang tersimpan di basis data aplikasi
tidak disertakan dalam repository ini.
