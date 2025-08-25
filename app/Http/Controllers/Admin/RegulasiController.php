<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Regulasi;
use Illuminate\Http\Request;

class RegulasiController extends Controller
{
    public function index()
    {
        $regulasi = Regulasi::latest()->get();
        return view('admin.regulasi.index', compact('regulasi'));
    }

    public function create()
    {
        return view('admin.regulasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tentang' => 'required',
            'deskripsi' => 'nullable',
            'file' => 'nullable|mimes:pdf|max:2048',
        ]);

        $filename = null;
        if ($request->hasFile('file')) {
            $filename = time().'_'.$request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads'), $filename);
        }

        Regulasi::create([
            'tentang' => $request->tentang,
            'deskripsi' => $request->deskripsi,
            'file' => $filename
        ]);

        return redirect()->route('admin.regulasi.index')->with('success', 'Data regulasi berhasil ditambahkan.');
    }

    public function edit(Regulasi $regulasi)
    {
        return view('admin.regulasi.edit', compact('regulasi'));
    }

public function update(Request $request, Regulasi $regulasi)
{
    $request->validate([
        'tentang' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'file' => 'nullable|file|mimes:pdf|max:2048',
    ]);

    // Update data teks dulu
    $regulasi->tentang = $request->tentang;
    $regulasi->deskripsi = $request->deskripsi;

    // Cek jika ada file baru diupload
    if ($request->hasFile('file')) {
        // Hapus file lama jika ada
        if ($regulasi->file && file_exists(public_path('uploads/regulasi/'.$regulasi->file))) {
            unlink(public_path('uploads/regulasi/'.$regulasi->file));
        }

        // Simpan file baru
        $filename = time().'.'.$request->file->extension();
        $request->file->move(public_path('uploads/regulasi'), $filename);
        $regulasi->file = $filename;
    }

    $regulasi->save();

    return redirect()->route('admin.regulasi.index')->with('success', 'Regulasi berhasil diperbarui.');
}

    public function destroy(Regulasi $regulasi)
    {
        if ($regulasi->file && file_exists(public_path('uploads/'.$regulasi->file))) {
            unlink(public_path('uploads/'.$regulasi->file));
        }
        $regulasi->delete();
        return back()->with('success', 'Data regulasi berhasil dihapus.');
    }
}
