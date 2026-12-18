<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::withCount('pekerjas')->orderBy('nama')->get();

        return view('jabatan.index', compact('jabatans'));
    }

    public function create()
    {
        return view('jabatan.create');
    }

    public function store(Request $request)
    {
        Jabatan::create($this->validasi($request));

        return redirect()->route('jabatan.index')
            ->with('sukses', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $jabatan->update($this->validasi($request, $jabatan));

        return redirect()->route('jabatan.index')
            ->with('sukses', 'Jabatan diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $dipakai = $jabatan->pekerjas()->count();

        if ($dipakai > 0) {
            return redirect()->route('jabatan.index')
                ->with('gagal', "Jabatan {$jabatan->nama} masih dipakai {$dipakai} pekerja. Ganti jabatan pekerja itu dulu.");
        }

        $jabatan->delete();

        return redirect()->route('jabatan.index')
            ->with('sukses', 'Jabatan dihapus.');
    }

    private function validasi(Request $request, ?Jabatan $jabatan = null): array
    {
        // Rapikan spasi sebelum divalidasi, supaya "Tukang " dan "Tukang" dianggap sama
        $request->merge(['nama' => trim((string) $request->input('nama'))]);

        return $request->validate([
            'nama' => [
                'required', 'string', 'max:50',
                Rule::unique('jabatans', 'nama')->ignore($jabatan),
            ],
        ], [
            'nama.required' => 'Nama jabatan wajib diisi.',
            'nama.max'      => 'Nama jabatan maksimal 50 karakter.',
            'nama.unique'   => 'Jabatan itu sudah ada.',
        ]);
    }
}