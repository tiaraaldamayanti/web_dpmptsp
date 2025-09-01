<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Header;
use App\Models\Hero;
use Illuminate\Support\Facades\Storage;

class HeaderHeroController extends Controller
{
    /**
     * Tampilkan halaman index Header & Hero
     */
    public function index()
    {
        $header = Header::all();
        $hero = Hero::all(); 
        return view('admin.header.index', compact('header', 'hero'));
    }

    /**
     * Form Tambah Header
     */
    public function createHeader()
    {
        return view('admin.header.create_header');
    }

    /**
     * Simpan data Header baru
     */
    public function storeHeader(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|image|max:2048', // gambar max 2MB
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('headers', 'public');
        }

        Header::create($data);

        return redirect()->route('admin.header.index')
            ->with('success', 'Header berhasil ditambahkan');
    }

    /**
     * Form Edit Header
     */
    public function editHeader($id)
    {
        $header = Header::findOrFail($id);
        return view('admin.header.edit_header', compact('header'));
    }

    /**
     * Update data Header
     */
    public function updateHeader(Request $request, $id)
    {
        $header = Header::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|in:logo_kiri,logo_kanan',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Kalau pilih logo kanan, hapus deskripsi
        if ($validated['judul'] === 'logo_kanan') {
            $validated['deskripsi'] = null;
        }

        // Upload file jika ada
        if ($request->hasFile('file')) {
            if ($header->file && Storage::disk('public')->exists($header->file)) {
                Storage::disk('public')->delete($header->file);
            }

            $validated['file'] = $request->file('file')->store('headers', 'public');
        }

        $header->update($validated);

        return redirect()->route('admin.header.index')->with('success', 'Header berhasil diperbarui');
    }

    /**
     * Hapus data Header
     */
    public function destroyHeader($id)
    {
        $header = Header::findOrFail($id);

        if ($header->file) {
            Storage::disk('public')->delete($header->file);
        }

        $header->delete();

        return back()->with('success', 'Header berhasil dihapus');
    }


//Hero//
public function createHero()
{
    return view('admin.header.create_hero');
}

public function storeHero(Request $request)
{
    $data = $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'file' => 'nullable|image|max:2048',
    ]);
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('heroes', 'public');
        }

        Hero::create($data);

        return redirect()->route('admin.header.index')->with('success', 'Hero berhasil ditambahkan');
    }

    public function editHero($id)
    {
        $hero = Hero::findOrFail($id);
        return view('admin.header.edit_hero', compact('hero'));
    }

    public function updateHero(Request $request, $id)
    {
        $hero = Hero::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('file')) {
            if ($hero->file) {
                Storage::disk('public')->delete($hero->file);
            }
            $data['file'] = $request->file('file')->store('heroes', 'public');
        }

        $hero->update($data);

        return redirect()->route('admin.header.index')->with('success', 'Hero berhasil diupdate');
    }

    public function destroyHero($id)
    {
        $hero = Hero::findOrFail($id);

        if ($hero->file) {
            Storage::disk('public')->delete($hero->file);
        }

        $hero->delete();

        return back()->with('success', 'Hero berhasil dihapus');
    }
}