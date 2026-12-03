<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Integrasi Mesin TOPSIS Python
    |--------------------------------------------------------------------------
    |
    | Perhitungan TOPSIS dilakukan oleh script Python (sumber kebenaran
    | perhitungan). Laravel mengirim data sebagai JSON lewat stdin dan
    | membaca hasil JSON dari stdout melalui App\Services\TopsisService.
    |
    | TOPSIS_PYTHON_BINARY : perintah Python, mis. "python" (Windows) atau
    |                        "python3" (Linux/macOS).
    | TOPSIS_SCRIPT_PATH   : lokasi script, absolut atau relatif terhadap
    |                        direktori basis aplikasi (base_path).
    |
    */

    'python_binary' => env('TOPSIS_PYTHON_BINARY', 'python'),

    'script_path' => env('TOPSIS_SCRIPT_PATH', 'python/topsis.py'),

    'timeout' => (int) env('TOPSIS_TIMEOUT', 30),

    /*
    | PYTHONHASHSEED yang diberikan ke proses Python. Nilai tetap (bawaan "0")
    | membuat Python tidak perlu meminta angka acak dari sistem operasi saat
    | pertama kali dijalankan. Tanpa ini, Python yang dipanggil dari PHP di
    | Windows dapat gagal start dengan pesan:
    | "Fatal Python error: _Py_HashRandomization_Init: failed to get random
    | numbers to initialize Python". Nilai ini tidak memengaruhi hasil
    | perhitungan TOPSIS.
    */
    'hash_seed' => env('TOPSIS_HASH_SEED', '0'),

];
