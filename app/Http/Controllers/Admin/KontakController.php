<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::all();
        return view('admin.footer.kontak.index', compact('kontak'));

    }

    public function create()
    {
        $options = ['lokasi','telepon','web','email','jam'];
        return view('admin.footer.kontak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:lokasi,telepon,web,email,jam',
            'deskripsi' => 'nullable|string',
            'link' => 'nullable|string', // tambahin validasi link
        ]);

        Kontak::create($request->only(['tipe', 'deskripsi', 'link']));

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Kontak $kontak)
    {
        $options = ['lokasi','telepon','web','email','jam'];
        return view('admin.footer.kontak.edit', compact('kontak'));

    }

    public function update(Request $request, Kontak $kontak)
    {
        $request->validate([
            'tipe' => 'required|in:lokasi,telepon,web,email,jam',
            'deskripsi' => 'nullable|string',
            'link' => 'nullable|string', 
        ]);

        $kontak->update($request->only(['tipe', 'deskripsi', 'link']));

        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil diupdate.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();
        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil dihapus.');
    }
}
