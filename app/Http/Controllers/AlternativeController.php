<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlternativeController extends Controller
{
    public function index(): View
    {
        return view('alternatives.index', [
            'alternatives' => Alternative::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request, null, 'modal-create-alternative');
        if ($validated instanceof RedirectResponse) {
            return $validated;
        }
        Alternative::create($validated);

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function update(Request $request, Alternative $alternative): RedirectResponse
    {
        $validated = $this->validated($request, $alternative, 'modal-edit-alternative-'.$alternative->id);
        if ($validated instanceof RedirectResponse) {
            return $validated;
        }
        $alternative->update($validated);

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil diubah.');
    }

    public function destroy(Alternative $alternative): RedirectResponse
    {
        $alternative->delete();

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil dihapus.');
    }

    /**
     * Validasi isian modal. Bila gagal, kembali ke halaman indeks dengan
     * modal yang sama dibuka kembali (lewat session 'modal') dan isian
     * sebelumnya dipertahankan, supaya pengguna bisa langsung memperbaiki.
     */
    private function validated(Request $request, ?Alternative $alternative, string $modal): array|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => [
                'required', 'string', 'max:10',
                Rule::unique('alternatives', 'code')->ignore($alternative?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'code.required' => 'Kode alternatif wajib diisi.',
            'code.unique' => 'Kode alternatif sudah digunakan.',
            'name.required' => 'Nama alternatif wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('alternatives.index')
                ->withErrors($validator)
                ->withInput()
                ->with('modal', $modal);
        }

        return $validator->validated();
    }
}
