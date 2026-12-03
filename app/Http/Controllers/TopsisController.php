<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Score;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class TopsisController extends Controller
{
    public function __construct(private readonly TopsisService $topsis) {}

    /**
     * Kumpulkan data dari basis data, kirim ke mesin TOPSIS Python,
     * dan tampilkan hasil perhitungan secara bertahap.
     */
    public function index(): View|RedirectResponse
    {
        $criteria = Criterion::orderBy('code')->get();
        $alternatives = Alternative::orderBy('code')->get();

        if ($criteria->isEmpty() || $alternatives->isEmpty()) {
            return redirect()->route('home')
                ->with('error', 'Isi kriteria dan alternatif terlebih dahulu sebelum menghitung TOPSIS.');
        }

        $totalWeight = (float) $criteria->sum('weight');
        if (abs($totalWeight - 100.0) > 0.001) {
            return redirect()->route('criteria.index')
                ->with('error', 'Total bobot kriteria harus 100, saat ini totalnya '
                    .rtrim(rtrim(number_format($totalWeight, 2, ',', '.'), '0'), ',')
                    .'. Perbaiki bobot kriteria terlebih dahulu.');
        }

        $scoreRows = Score::all();
        $expected = $criteria->count() * $alternatives->count();
        if ($scoreRows->count() < $expected) {
            return redirect()->route('scores.index')
                ->with('error', 'Matriks keputusan belum lengkap. Semua alternatif harus dinilai untuk semua kriteria.');
        }

        $scores = [];
        foreach ($scoreRows as $score) {
            $alternative = $alternatives->firstWhere('id', $score->alternative_id);
            $criterion = $criteria->firstWhere('id', $score->criterion_id);
            if ($alternative && $criterion) {
                $scores[$alternative->code][$criterion->code] = $score->value;
            }
        }

        $payload = [
            'criteria' => $criteria->map(fn (Criterion $c) => [
                'code' => $c->code,
                'weight' => $c->weight,
                'attribute' => $c->attribute,
            ])->all(),
            'alternatives' => $alternatives->map(fn (Alternative $a) => [
                'code' => $a->code,
                'name' => $a->name,
            ])->all(),
            'scores' => $scores,
        ];

        try {
            $result = $this->topsis->calculate($payload);
        } catch (RuntimeException $e) {
            return redirect()->route('scores.index')->with('error', $e->getMessage());
        }

        return view('topsis.result', compact('criteria', 'alternatives', 'result'));
    }
}
