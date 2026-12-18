<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pekerja;
use Illuminate\Http\Request;

class PekerjaController extends Controller
{
    public function index()
    {
        $pekerjas = Pekerja::with('jabatan')->orderBy('nama')->get();

        return view('pekerja.index', compact('pekerjas'));
    }

    public function create()
    {
        $jabatans = Jabatan::orderBy('nama')->get();

        return view('pekerja.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        Pekerja::create($this->validasi($request));

        return redirect()->route('pekerja.index')
            ->with('sukses', 'Pekerja berhasil ditambahkan.');
    }

    public function edit(Pekerja $pekerja)
    {
        $jabatans = Jabatan::orderBy('nama')->get();

        return view('pekerja.edit', compact('pekerja', 'jabatans'));
    }

    public function update(Request $request, Pekerja $pekerja)
    {
        $pekerja->update($this->validasi($request));

        return redirect()->route('pekerja.index')
            ->with('sukses', 'Data pekerja diperbarui.');
    }

    public function destroy(Pekerja $pekerja)
    {
        $pekerja->delete();

        return redirect()->route('pekerja.index')
            ->with('sukses', 'Pekerja dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama'        => ['required', 'string', 'max:100'],
            'jabatan_id'  => ['required', 'exists:jabatans,id'],
            'gaji_harian' => ['nullable', 'integer', 'min:1', 'max:100000000'],
        ], [
            'nama.required'       => 'Nama wajib diisi.',
            'nama.max'            => 'Nama maksimal 100 karakter.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'jabatan_id.exists'   => 'Jabatan tidak valid.',
            'gaji_harian.integer' => 'Gaji harian harus berupa angka bulat.',
            'gaji_harian.min'     => 'Gaji harian minimal 1.',
        ]);

        $data['nama'] = trim($data['nama']);

        return $data;
    }
}