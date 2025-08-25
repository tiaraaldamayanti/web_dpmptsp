<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penghargaan;

class PenghargaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penghargaan = Penghargaan::latest()->get();
        return view('admin.penghargaan.index', compact('penghargaan'));
    }

    public function create()
    {
        return view('admin.penghargaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal']);

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/penghargaan'), $filename);
            $data['gambar'] = $filename;
        }

        Penghargaan::create($data);

        return redirect()->route('admin.penghargaan.index')
                         ->with('success', 'Penghargaan berhasil ditambahkan.');
    }

    public function edit(Penghargaan $penghargaan)
    {
        return view('admin.penghargaan.edit', compact('penghargaan'));
    }

    public function update(Request $request, Penghargaan $penghargaan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ambil data dasar
        $data = $request->only(['judul', 'deskripsi', 'tanggal']);

        // Jika ada gambar baru diupload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if (!empty($penghargaan->gambar) &&
                file_exists(public_path('uploads/penghargaan/' . $penghargaan->gambar))) {
                unlink(public_path('uploads/penghargaan/' . $penghargaan->gambar));
            }

            // Simpan gambar baru
            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/penghargaan'), $filename);
            $data['gambar'] = $filename;
        }

        // Update data
        $penghargaan->update($data);

        return redirect()->route('admin.penghargaan.index')
                         ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Penghargaan $penghargaan)
    {
        $penghargaan->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}
