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

];
