<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IKM;
use Illuminate\Http\Request;

class IKMController extends Controller
{
    // Menampilkan semua data
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $ikm = IKM::orderBy('tahun', 'desc')->paginate($perPage);

        return view('admin.ikm.index', compact('ikm'));
    }

    // Form tambah data
    public function create()
    {
        return view('admin.ikm.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|unique:ikm,tahun',
            'nilai' => 'required|numeric|min:0|max:100',
        ], [
            'tahun.unique' => 'Tahun ini sudah ada di data IKM.',
            'tahun.required' => 'Tahun wajib diisi.',
            'nilai.required' => 'Nilai IKM wajib diisi.',
        ]);

        \App\Models\IKM::create($request->all());

        return redirect()->route('admin.ikm.index')->with('success', 'Data IKM berhasil ditambahkan.');
    }

    // Form edit
    public function edit(IKM $ikm)
    {
        return view('admin.ikm.edit', compact('ikm'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|integer|unique:ikm,tahun,' . $id,
            'nilai' => 'required|numeric|min:0|max:100',
        ], [
            'tahun.unique' => 'Tahun ini sudah ada di data IKM.',
            'tahun.required' => 'Tahun wajib diisi.',
            'nilai.required' => 'Nilai IKM wajib diisi.',
        ]);

        $ikm = \App\Models\IKM::findOrFail($id);
        $ikm->update($request->all());

        return redirect()->route('admin.ikm.index')->with('success', 'Data IKM berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(IKM $ikm)
    {
        $ikm->delete();
        return redirect()->route('admin.ikm.index')->with('success', 'Nilai IKM berhasil dihapus!');
    }
}
