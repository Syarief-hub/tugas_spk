<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Score;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScoreController extends Controller
{
    /** Tampilkan form matriks keputusan. */
    public function index(): View
    {
        $criteria = Criterion::orderBy('code')->get();
        $alternatives = Alternative::orderBy('code')->get();

        $scores = Score::all()
            ->mapWithKeys(fn (Score $s) => ["{$s->alternative_id}-{$s->criterion_id}" => $s->value]);

        return view('scores.matrix', compact('criteria', 'alternatives', 'scores'));
    }

    /** Simpan seluruh matriks keputusan sekaligus. */
    public function store(Request $request): RedirectResponse
    {
        $criteria = Criterion::all();
        $alternatives = Alternative::all();

        $rules = [];
        foreach ($alternatives as $alternative) {
            foreach ($criteria as $criterion) {
                $rules["scores.{$alternative->id}.{$criterion->id}"] =
                    ['required', 'numeric', 'min:0'];
            }
        }

        $validated = $request->validate($rules, [
            '*.required' => 'Semua nilai pada matriks keputusan wajib diisi.',
            '*.numeric' => 'Nilai harus berupa angka.',
            '*.min' => 'Nilai tidak boleh negatif.',
        ]);

        foreach (($validated['scores'] ?? []) as $alternativeId => $perCriterion) {
            foreach ($perCriterion as $criterionId => $value) {
                Score::updateOrCreate(
                    ['alternative_id' => $alternativeId, 'criterion_id' => $criterionId],
                    ['value' => $value],
                );
            }
        }

        return redirect()->route('scores.index')
            ->with('success', 'Matriks keputusan berhasil disimpan.');
    }
}
