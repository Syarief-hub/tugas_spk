<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function create(): View
    {
        return view('alternatives.create', ['alternative' => new Alternative]);
    }

    public function store(Request $request): RedirectResponse
    {
        Alternative::create($this->validated($request));

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function edit(Alternative $alternative): View
    {
        return view('alternatives.edit', ['alternative' => $alternative]);
    }

    public function update(Request $request, Alternative $alternative): RedirectResponse
    {
        $alternative->update($this->validated($request, $alternative));

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil diubah.');
    }

    public function destroy(Alternative $alternative): RedirectResponse
    {
        $alternative->delete();

        return redirect()->route('alternatives.index')
            ->with('success', 'Alternatif berhasil dihapus.');
    }

    private function validated(Request $request, ?Alternative $alternative = null): array
    {
        return $request->validate([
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
    }
}
