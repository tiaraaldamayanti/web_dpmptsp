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
            'judul'  => 'required|string|max:255',
            'narasi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:1024', // max:1024 = 1MB
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar hanya boleh JPG atau PNG.',
            'gambar.max'   => 'Ukuran gambar maksimal 1MB.',
        ]);

        $path = $request->hasFile('gambar')
            ? $request->file('gambar')->store('sejarah', 'public')
            : null;

        Sejarah::create([
            'judul'  => $request->judul,
            'narasi' => $request->narasi,
            'gambar' => $path,
        ]);

        return redirect()->route('admin.sejarah.index')
                         ->with('success', 'Sejarah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $sejarah = Sejarah::findOrFail($id);
        return view('admin.sejarah.edit', compact('sejarah'));
    }

    public function update(Request $request, Sejarah $sejarah)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'narasi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar hanya boleh JPG atau PNG.',
            'gambar.max'   => 'Ukuran gambar maksimal 1MB.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($sejarah->gambar) {
                Storage::disk('public')->delete($sejarah->gambar);
            }
            $path = $request->file('gambar')->store('sejarah', 'public');
            $sejarah->gambar = $path;
        }

        $sejarah->update([
            'judul'  => $request->judul,
            'narasi' => $request->narasi,
            'gambar' => $sejarah->gambar,
        ]);

        return redirect()->route('admin.sejarah.index')
                         ->with('success', 'Sejarah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Sejarah::findOrFail($id);

        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->route('admin.sejarah.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
