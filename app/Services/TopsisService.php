<?php

namespace App\Services;

use RuntimeException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

/**
 * Jembatan Laravel -> Python untuk perhitungan TOPSIS.
 *
 * Seluruh perhitungan TOPSIS dilakukan oleh script Python
 * (python/topsis.py). Kelas ini TIDAK menghitung TOPSIS di PHP;
 * tugasnya hanya mengirim data sebagai JSON lewat stdin, menjalankan
 * proses Python, dan membaca hasil JSON dari stdout.
 */
class TopsisService
{
    /**
     * @param  array{criteria: array, alternatives: array, scores: array}  $payload
     * @return array Hasil perhitungan dari Python (divisors, matriks R, matriks Y,
     *               ideal positif/negatif, jarak, preferensi, ranking).
     *
     * @throws RuntimeException Pesan kesalahan yang aman ditampilkan ke pengguna.
     */
    public function calculate(array $payload): array
    {
        $binary = (string) config('topsis.python_binary', 'python');
        $script = (string) config('topsis.script_path', 'python/topsis.py');
        $scriptPath = $this->resolveScriptPath($script);

        if (! is_file($scriptPath)) {
            throw new RuntimeException(
                "Script TOPSIS Python tidak ditemukan di: {$script}. ".
                'Periksa TOPSIS_SCRIPT_PATH di berkas .env.'
            );
        }

        $process = new Process([$binary, $scriptPath], null, $this->pythonEnvironment());
        $process->setInput(json_encode($payload, JSON_THROW_ON_ERROR));
        $process->setTimeout((float) config('topsis.timeout', 30));

        try {
            $process->run();
        } catch (ProcessTimedOutException) {
            throw new RuntimeException(
                'Perhitungan TOPSIS melebihi batas waktu. Coba lagi atau periksa instalasi Python.'
            );
        } catch (\Throwable $e) {
            throw new RuntimeException(
                "Python tidak dapat dijalankan ('{$binary}'). Pastikan Python 3 terpasang ".
                'dan TOPSIS_PYTHON_BINARY di .env sudah benar. Detail: '.$e->getMessage()
            );
        }

        $output = trim($process->getOutput());
        $decoded = json_decode($output, true);

        if (! is_array($decoded)) {
            $detail = trim($process->getErrorOutput());

            throw new RuntimeException(
                'Hasil perhitungan Python tidak dapat dibaca.'.
                ($detail !== '' ? " Detail: {$detail}" : '')
            );
        }

        if (($decoded['ok'] ?? false) !== true) {
            throw new RuntimeException(
                (string) ($decoded['error'] ?? 'Perhitungan TOPSIS gagal di Python.')
            );
        }

        return $decoded;
    }

    /**
     * Lingkungan (environment) tambahan untuk proses Python.
     *
     * - PYTHONHASHSEED tetap: mencegah kegagalan start Python di Windows
     *   saat dipanggil dari PHP ("failed to get random numbers to
     *   initialize Python"), karena Python tidak lagi meminta angka acak
     *   dari sistem operasi untuk inisialisasi hash.
     * - SystemRoot/windir di Windows: diteruskan secara eksplisit agar
     *   Python dapat menemukan pustaka sistem Windows.
     */
    private function pythonEnvironment(): array
    {
        $env = [];

        $hashSeed = getenv('PYTHONHASHSEED');

        $env['PYTHONHASHSEED'] = $hashSeed !== false && $hashSeed !== ''
            ? $hashSeed
            : (string) config('topsis.hash_seed', '0');

        if (PHP_OS_FAMILY === 'Windows') {
            foreach (['SystemRoot', 'windir'] as $key) {
                $value = getenv($key) ?: ($_SERVER[$key] ?? null);

                if (is_string($value) && $value !== '') {
                    $env[$key] = $value;
                }
            }

            $env['SystemRoot'] ??= 'C:\\Windows';
            $env['windir'] ??= $env['SystemRoot'];
        }

        return $env;
    }

    private function resolveScriptPath(string $script): string
    {
        if (preg_match('/^[A-Za-z]:[\\\\\/]/', $script) === 1 || str_starts_with($script, '/')) {
            return $script;
        }

        return base_path($script);
    }
}
