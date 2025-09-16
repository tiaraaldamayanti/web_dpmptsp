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
        'link' => 'nullable|string',
        'jam' => 'nullable|string'
    ]);

    $data = $request->all();

    // kalau tipe jam, pakai input jam untuk kolom deskripsi
    if ($request->tipe === 'jam') {
        $data['deskripsi'] = $request->jam;
    }

    Kontak::create($data);

    return redirect()->route('admin.kontak.index')
                     ->with('success', 'Kontak berhasil ditambahkan.');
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
        'jam' => 'nullable|string'
    ]);

    $data = $request->all();

    if ($request->tipe === 'jam') {
        $data['deskripsi'] = $request->jam;
    }

    $kontak->update($data);

    return redirect()->route('admin.kontak.index')
                     ->with('success', 'Kontak berhasil diupdate.');
}

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();
        return redirect()->route('admin.kontak.index')->with('success', 'Kontak berhasil dihapus.');
    }
}