<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengumuman;


class PengumumanController extends Controller
{

public function index()
{
    $pengumuman = Pengumuman::latest()->get();
    return view('admin.pengumuman.index', compact('pengumuman'));
}

public function create()
{
    return view('admin.pengumuman.create');
}

public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'isi' => 'required',
        'tanggal' => 'required|date',
    ]);

    Pengumuman::create($request->all());

    return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
}

public function show($id)
{
    $item = Pengumuman::findOrFail($id);
    return view('admin.pengumuman.show', compact('item'));
}

public function edit($id)
{
    $pengumuman = Pengumuman::findOrFail($id);
    return view('admin.pengumuman.edit', compact('pengumuman'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required',
        'isi' => 'required',
        'tanggal' => 'required|date',
    ]);

    $item = Pengumuman::findOrFail($id);
    $item->update($request->all());

    return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
}

public function destroy($id)
{
    Pengumuman::destroy($id);
    return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
}

}
