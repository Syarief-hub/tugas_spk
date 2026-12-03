<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CriterionController extends Controller
{
    public function index(): View
    {
        return view('criteria.index', [
            'criteria' => Criterion::orderBy('code')->get(),
            'totalWeight' => (float) Criterion::sum('weight'),
        ]);
    }

    public function create(): View
    {
        return view('criteria.create', ['criterion' => new Criterion]);
    }

    public function store(Request $request): RedirectResponse
    {
        Criterion::create($this->validated($request));

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criterion $criterion): View
    {
        return view('criteria.edit', ['criterion' => $criterion]);
    }

    public function update(Request $request, Criterion $criterion): RedirectResponse
    {
        $criterion->update($this->validated($request, $criterion));

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil diubah.');
    }

    public function destroy(Criterion $criterion): RedirectResponse
    {
        $criterion->delete();

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }

    private function validated(Request $request, ?Criterion $criterion = null): array
    {
        return $request->validate([
            'code' => [
                'required', 'string', 'max:10',
                Rule::unique('criteria', 'code')->ignore($criterion?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'weight' => ['required', 'numeric', 'gt:0', 'max:100'],
            'attribute' => ['required', Rule::in([Criterion::ATTRIBUTE_BENEFIT, Criterion::ATTRIBUTE_COST])],
            'description' => ['nullable', 'string'],
        ], [
            'code.required' => 'Kode kriteria wajib diisi.',
            'code.unique' => 'Kode kriteria sudah digunakan.',
            'name.required' => 'Nama kriteria wajib diisi.',
            'weight.required' => 'Bobot kriteria wajib diisi.',
            'weight.gt' => 'Bobot kriteria harus lebih besar dari 0.',
            'attribute.in' => 'Atribut harus benefit atau cost.',
        ]);
    }
}
