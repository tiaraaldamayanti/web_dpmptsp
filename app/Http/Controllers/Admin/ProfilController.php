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
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar'    => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'file'      => 'nullable|mimes:jpg,jpeg,png,pdf,xlsx,xls,csv|max:2048',
        ], [
            'gambar.mimes' => 'Gambar harus berformat JPG atau PNG.',
            'gambar.max'   => 'Ukuran gambar maksimal 2MB.',
            'file.mimes'   => 'File harus JPG, PNG, PDF, atau Excel.',
            'file.max'     => 'Ukuran file maksimal 2MB.',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = time() . '_gambar.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $gambar);
        }

        $file = null;
        if ($request->hasFile('file')) {
            $file = time() . '_file.' . $request->file->extension();
            $request->file->move(public_path('uploads'), $file);
        }

        Profil::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $gambar,
            'file'      => $file,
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
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar'    => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'file'      => 'nullable|mimes:jpg,jpeg,png,pdf,xlsx,xls,csv|max:2048',
        ]);

        $gambar = $profil->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambar && file_exists(public_path('uploads/' . $gambar))) {
                unlink(public_path('uploads/' . $gambar));
            }
            $gambar = time() . '_gambar.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $gambar);
        }

        $file = $profil->file;
        if ($request->hasFile('file')) {
            if ($file && file_exists(public_path('uploads/' . $file))) {
                unlink(public_path('uploads/' . $file));
            }
            $file = time() . '_file.' . $request->file->extension();
            $request->file->move(public_path('uploads'), $file);
        }

        $profil->update([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $gambar,
            'file'      => $file,
        ]);

        return redirect()->route('admin.profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profil = Profil::findOrFail($id);

        if ($profil->gambar && file_exists(public_path('uploads/' . $profil->gambar))) {
            unlink(public_path('uploads/' . $profil->gambar));
        }

        if ($profil->file && file_exists(public_path('uploads/' . $profil->file))) {
            unlink(public_path('uploads/' . $profil->file));
        }

        $profil->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil berhasil dihapus.');
    }
}
