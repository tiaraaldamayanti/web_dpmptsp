<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profil;

class ProfilController extends Controller
{
    public function index()
{
    $profil = Profil::all();
    return view('admin.profil.index', compact('profil'));
}


    public function create()
{
    return view('admin.profil.create');
}

public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    $filename = null;
    if ($request->hasFile('gambar')) {
        $filename = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('uploads'), $filename);
    }

    Profil::create([
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'gambar' => $filename
    ]);

    return redirect()->route('admin.profil.index')->with('success', 'Profil berhasil ditambahkan.');
}

public function edit($id)
{
    $profil = Profil::findOrFail($id);
    return view('admin.profil.edit', compact('profil'));
}

public function update(Request $request, $id)
{
    $profil = Profil::findOrFail($id);

    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    $profil->judul = $request->judul;
    $profil->deskripsi = $request->deskripsi;

    if ($request->hasFile('gambar')) {
        $filename = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('uploads'), $filename);

        if ($profil->gambar && file_exists(public_path('uploads/' . $profil->gambar))) {
            unlink(public_path('uploads/' . $profil->gambar));
        }

        $profil->gambar = $filename;
    }

    $profil->save();

    return redirect()->route('admin.profil.index')->with('success', 'Profil berhasil diperbarui.');
}

public function destroy($id)
{
    $profil = Profil::findOrFail($id);

    // Hapus file gambar kalau ada
    if ($profil->gambar && file_exists(public_path('uploads/' . $profil->gambar))) {
        unlink(public_path('uploads/' . $profil->gambar));
    }

    $profil->delete();

    return redirect()->route('admin.profil.index')
        ->with('success', 'Profil berhasil dihapus.');
}

}
