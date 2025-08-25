<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\Sejarah;

class SejarahController extends Controller
{
    public function index()
    {
        $sejarah = Sejarah::all();
        return view('admin.sejarah.index', compact('sejarah'));
    }

    public function create()
    {
        return view('admin.sejarah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'narasi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['judul', 'narasi']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('sejarah', 'public');
        }

        Sejarah::create($data);

        return redirect()->route('admin.sejarah.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $sejarah = Sejarah::findOrFail($id);
        return view('admin.sejarah.edit', compact('sejarah'));
    }

public function update(Request $request, Sejarah $sejarah)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'narasi' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $sejarah->judul = $request->judul;
    $sejarah->narasi = $request->narasi;

    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('sejarah', 'public');
        $sejarah->gambar = $path;
    }

    $sejarah->save();

    return redirect()->route('admin.sejarah.index')->with('success', 'Sejarah berhasil diperbarui.');
}


    public function destroy($id)
    {
        $item = Sejarah::findOrFail($id);

        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->route('admin.sejarah.index')->with('success', 'Data berhasil dihapus');
    }
}
