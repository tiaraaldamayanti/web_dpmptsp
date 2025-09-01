<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tupoksi;

class TupoksiController extends Controller
{
    public function index()
    {
        $tupoksi = Tupoksi::all(); 
        return view('admin.tupoksi.index', compact('tupoksi'));
    }

    public function create()
    {
        return view('admin.tupoksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file'      => 'required|mimes:pdf,doc,docx|max:2048',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.mimes'    => 'Format file harus PDF atau DOC/DOCX.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        $filename = null;
        if ($request->hasFile('file')) {
            $filename = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads'), $filename);
        }

        Tupoksi::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file'      => $filename,
        ]);

        return redirect()->route('admin.tupoksi.index')->with('success', 'Tupoksi berhasil ditambahkan.');
    }

    public function edit(Tupoksi $tupoksi)
    {
        return view('admin.tupoksi.edit', compact('tupoksi'));
    }

    public function update(Request $request, Tupoksi $tupoksi)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file'      => 'nullable|mimes:pdf,doc,docx|max:2048',
        ], [
            'file.mimes' => 'Format file harus PDF atau DOC/DOCX.',
            'file.max'   => 'Ukuran file maksimal 2MB.',
        ]);

        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($tupoksi->file && file_exists(public_path('uploads'.$tupoksi->file))) {
                unlink(public_path('uploads'.$tupoksi->file));
            }

            // Simpan file baru
            $filename = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads'), $filename);
            $tupoksi->file = $filename;
        }

        $tupoksi->judul = $request->judul;
        $tupoksi->deskripsi = $request->deskripsi;
        $tupoksi->save();

        return redirect()->route('admin.tupoksi.index')->with('success', 'Tupoksi berhasil diperbarui.');
    }

    public function destroy(Tupoksi $tupoksi)
    {
        if ($tupoksi->file && file_exists(public_path('uploads/'.$tupoksi->file))) {
            unlink(public_path('uploads/'.$tupoksi->file));
        }

        $tupoksi->delete();

        return redirect()->route('admin.tupoksi.index')->with('success', 'Tupoksi berhasil dihapus.');
    }
}
