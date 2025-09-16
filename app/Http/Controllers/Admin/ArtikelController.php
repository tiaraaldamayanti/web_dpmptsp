<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $artikel = Artikel::with(['creator', 'updater', 'deleter'])
                          ->latest()
                          ->paginate($perPage);

        return view('admin.artikel.index', compact('artikel'));
    }

    public function userIndex(Request $request)
    {
        // Query dasar artikel yang dipublish
        $query = Artikel::where('is_published', true);

        // Filter bulan
        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('tanggal', $year)
                  ->whereMonth('tanggal', $month);
        }

        // Artikel utama
        $artikel_utama = $query->first();

        // Artikel populer
        $artikel_populer = Artikel::where('is_published', true)
                                  ->orderBy('tanggal', 'desc')
                                  ->take(4)
                                  ->get();

        // Artikel lainnya (paginasi)
        $artikel_lainnya = $query->when($artikel_utama, function ($q) use ($artikel_utama) {
                                        $q->where('id', '!=', $artikel_utama->id);
                                    })
                                  ->orderBy('tanggal', 'desc')
                                  ->paginate(6);

        return view('user.informasi.artikel', compact(
            'artikel_utama',
            'artikel_populer',
            'artikel_lainnya'
        ));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string',
            'isi'     => 'required',
            'tanggal' => 'required|date',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $data = $request->only(['judul', 'isi', 'tanggal']);
        $data['created_by'] = Auth::guard('admin')->id();
        $data['is_published'] = 0;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul'   => 'required|string',
            'isi'     => 'required',
            'tanggal' => 'required|date',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $data = $request->only(['judul', 'isi', 'tanggal']);
        $data['updated_by'] = Auth::guard('admin')->id();

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && Storage::disk('public')->exists($artikel->gambar)) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function publish($id)
    {
        $artikel = Artikel::findOrFail($id);

        $artikel->is_published = !$artikel->is_published;
        $artikel->updated_by   = Auth::guard('admin')->id();
        $artikel->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $artikel->is_published ? 'publish' : 'unpublish',
            'model'       => 'Artikel',
            'model_id'    => $artikel->id,
            'description' => ($artikel->is_published ? 'Publish' : 'Unpublish') .
                             ' artikel: ' . $artikel->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $artikel->is_published ? 'Artikel berhasil dipublish!' : 'Artikel berhasil di-unpublish!'
        );
    }

    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->deleted_by = Auth::guard('admin')->id();
        $artikel->save();

        if ($artikel->gambar && Storage::disk('public')->exists($artikel->gambar)) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    public function show($id)
    {
        $artikel = \App\Models\Artikel::findOrFail($id);

        return view('user.content.artikel-show', compact('artikel'));
    }
}
