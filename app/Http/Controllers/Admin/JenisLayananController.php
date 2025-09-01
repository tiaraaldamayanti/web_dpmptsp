<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use Illuminate\Http\Request;

class JenisLayananController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $layanan = JenisLayanan::latest()->paginate($perPage);

        return view('admin.jenis_layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('admin.jenis_layanan.create');
    }

    public function edit(JenisLayanan $jenisLayanan)
    {
        return view('admin.jenis_layanan.edit', [
            'layanan' => $jenisLayanan, // alias biar di blade bisa pakai $layanan
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        JenisLayanan::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.jenis_layanan.index')
                         ->with('success', 'Jenis layanan berhasil ditambahkan.');
    }

    public function update(Request $request, JenisLayanan $jenisLayanan)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $jenisLayanan->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.jenis_layanan.index')
                         ->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy(JenisLayanan $jenisLayanan)
    {
        $jenisLayanan->delete();

        return redirect()->back()->with('success', 'Jenis layanan berhasil dihapus.');
    }
}
