<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request, null, 'modal-create-criteria');
        if ($validated instanceof RedirectResponse) {
            return $validated;
        }
        Criterion::create($validated);

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, Criterion $criterion): RedirectResponse
    {
        $validated = $this->validated($request, $criterion, 'modal-edit-criteria-'.$criterion->id);
        if ($validated instanceof RedirectResponse) {
            return $validated;
        }
        $criterion->update($validated);

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil diubah.');
    }

    public function destroy(Criterion $criterion): RedirectResponse
    {
        $criterion->delete();

        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }

    /**
     * Validasi isian modal. Bila gagal, kembali ke halaman indeks dengan
     * modal yang sama dibuka kembali (lewat session 'modal') dan isian
     * sebelumnya dipertahankan, supaya pengguna bisa langsung memperbaiki.
     */
    private function validated(Request $request, ?Criterion $criterion, string $modal): array|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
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

        if ($validator->fails()) {
            return redirect()->route('criteria.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', $modal);
        }

        return $validator->validated();
    }
}
