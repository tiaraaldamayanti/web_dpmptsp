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

    public function create()
    {
        return view('admin.struktur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $filename = time() . '.' . $request->file->extension();
        $request->file->move(public_path('uploads'), $filename);

        StrukturOrganisasi::create(['file' => $filename]);

        return redirect()->route('admin.struktur.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(StrukturOrganisasi $struktur)
    {
        return view('admin.struktur.edit', compact('struktur'));
    }

    public function update(Request $request, StrukturOrganisasi $struktur)
    {
        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $filename = time() . '.' . $request->file->extension();
            $request->file->move(public_path('uploads'), $filename);
            $struktur->file = $filename;
        }

        $struktur->save();

        return redirect()->route('admin.struktur.index')->with('success', 'Data berhasil diupdate');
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
