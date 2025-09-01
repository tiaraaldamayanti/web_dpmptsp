<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $struktur = StrukturOrganisasi::all();
        return view('admin.struktur.index', compact('struktur'));
    }

    public function userStruktur()
    {
        // Ambil satu data terbaru untuk user
        $struktur = StrukturOrganisasi::all();
        return view('user.profil.struktur', compact('struktur'));
    }

    public function create()
    {
        return view('admin.struktur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext  = strtolower($file->getClientOriginalExtension());
            $size = $file->getSize();

            // Batas ukuran gambar diubah menjadi 2MB
            if (in_array($ext, ['jpg', 'jpeg', 'png']) && $size > 2 * 1024 * 1024) {
                return back()->withErrors(['file' => 'Ukuran file gambar maksimal 2MB.'])
                             ->withInput();
            }

            if ($ext === 'pdf' && $size > 2 * 1024 * 1024) {
                return back()->withErrors(['file' => 'Ukuran file PDF maksimal 2MB.'])
                             ->withInput();
            }

            $filename = time().'.'.$file->extension();
            $file->move(public_path('uploads'), $filename);

            StrukturOrganisasi::create(['file' => $filename]);
        }

        return redirect()->route('admin.struktur.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(StrukturOrganisasi $struktur)
    {
        return view('admin.struktur.edit', compact('struktur'));
    }

    public function update(Request $request, StrukturOrganisasi $struktur)
    {
        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf',
        ], [
            'file.mimes' => 'Format file harus JPG, PNG, atau PDF.',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext  = strtolower($file->getClientOriginalExtension());
            $size = $file->getSize();

            if (in_array($ext, ['jpg', 'jpeg', 'png']) && $size > 2 * 1024 * 1024) {
                return back()->withErrors(['file' => 'Ukuran file gambar maksimal 2MB.'])
                             ->withInput();
            }

            if ($ext === 'pdf' && $size > 2 * 1024 * 1024) {
                return back()->withErrors(['file' => 'Ukuran file PDF maksimal 2MB.'])
                             ->withInput();
            }

            // Hapus file lama
            if ($struktur->file && file_exists(public_path('uploads/'.$struktur->file))) {
                unlink(public_path('uploads/'.$struktur->file));
            }

            // Simpan file baru
            $filename = time().'.'.$file->extension();
            $file->move(public_path('uploads'), $filename);
            $struktur->file = $filename;
        }

        $struktur->save();

        return redirect()->route('admin.struktur.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(StrukturOrganisasi $struktur)
    {
        if ($struktur->file && file_exists(public_path('uploads/'.$struktur->file))) {
            unlink(public_path('uploads/'.$struktur->file));
        }

        $struktur->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}
