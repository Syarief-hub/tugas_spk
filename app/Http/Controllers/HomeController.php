<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Score;
use App\Services\TopsisService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly TopsisService $topsis) {}

    public function index(): View
    {
        $criteria = Criterion::orderBy('code')->get();
        $alternatives = Alternative::orderBy('code')->get();
        $totalWeight = (float) $criteria->sum('weight');
        $scoresCount = Score::count();
        $expected = $criteria->count() * $alternatives->count();

        // Cuplikan peringkat untuk pratinjau di hero: dihitung langsung dari
        // data yang ada, dan disembunyikan bila data belum lengkap atau
        // Python gagal dijalankan (beranda tetap tampil normal).
        $topRanking = [];
        if ($expected > 0 && $scoresCount >= $expected && abs($totalWeight - 100.0) <= 0.001) {
            $scores = [];
            foreach (Score::all() as $score) {
                $alternative = $alternatives->firstWhere('id', $score->alternative_id);
                $criterion = $criteria->firstWhere('id', $score->criterion_id);
                if ($alternative && $criterion) {
                    $scores[$alternative->code][$criterion->code] = $score->value;
                }
            }
            try {
                $result = $this->topsis->calculate([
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
                ]);
                $topRanking = array_slice($result['ranking'] ?? [], 0, 3);
            } catch (\Throwable) {
                $topRanking = [];
            }
        }

        return view('home', [
            'criteriaCount' => $criteria->count(),
            'alternativesCount' => $alternatives->count(),
            'scoresCount' => $scoresCount,
            'totalWeight' => $totalWeight,
            'criteria' => $criteria,
            'alternatives' => $alternatives,
            'topRanking' => $topRanking,
        ]);
    }
}
