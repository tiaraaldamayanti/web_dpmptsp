<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $berita = Berita::with(['creator', 'updater', 'deleter'])
                        ->latest()
                        ->paginate($perPage);

        return view('admin.berita.index', compact('berita'));
    }

    public function userIndex(Request $request)
    {
        $query = Berita::where('is_published', true);

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('tanggal', $year)
                  ->whereMonth('tanggal', $month);
        }

        // Berita utama
        $berita_utama = $query->first();

        // Berita populer (ambil 4 berita terbaru atau berdasarkan views jika ada kolom views)
        $berita_populer = Berita::where('is_published', true)
                                ->orderBy('tanggal', 'desc')
                                ->take(4)
                                ->get();

        // Berita lainnya untuk paginasi (kecuali berita utama jika ada)
        $berita_lainnya = $query->when($berita_utama, function ($q) use ($berita_utama) {
                                    $q->where('id', '!=', $berita_utama->id);
                                })
                                ->orderBy('tanggal', 'desc')
                                ->paginate(6);

        return view('user.informasi.berita', compact(
            'berita_utama',
            'berita_populer',
            'berita_lainnya'
        ));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
            'gambar'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $item = new Berita($request->only(['judul','isi','tanggal']));
        $item->created_by = Auth::guard('admin')->id();
        $item->is_published = 0;
        


        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/berita'), $filename);
            $item->gambar = $filename;
        }

        $item->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => 'create',
            'model'       => 'Berita',
            'model_id'    => $item->id,
            'description' => 'Menambahkan berita: ' . $item->judul,
        ]);

        return redirect()->route('admin.berita.index')
                         ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function publish($id)
    {
        $item = Berita::findOrFail($id);

        $item->is_published = !$item->is_published;
        $item->updated_by   = Auth::guard('admin')->id();
        $item->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $item->is_published ? 'publish' : 'unpublish',
            'model'       => 'Berita',
            'model_id'    => $item->id,
            'description' => ($item->is_published ? 'Publish' : 'Unpublish') .
                             ' berita: ' . $item->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $item->is_published ? 'Berita berhasil dipublish!' : 'Berita berhasil di-unpublish!'
        );
    }

    public function edit($id)
    {
        $item = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
            'gambar'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $item = Berita::findOrFail($id);
        $item->judul = $request->judul;
        $item->isi = $request->isi;
        $item->tanggal = $request->tanggal;
        $item->updated_by = Auth::guard('admin')->id();

        if ($request->hasFile('gambar')) {
            if ($item->gambar && file_exists(public_path('uploads/berita/'.$item->gambar))) {
                unlink(public_path('uploads/berita/'.$item->gambar));
            }

            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/berita'), $filename);
            $item->gambar = $filename;
        }

        $item->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => 'update',
            'model'       => 'Berita',
            'model_id'    => $item->id,
            'description' => 'Mengedit berita: ' . $item->judul,
        ]);

        return redirect()->route('admin.berita.index')
                         ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item  = Berita::findOrFail($id);
        $judul = $item->judul;

        if ($item->gambar && file_exists(public_path('uploads/berita/'.$item->gambar))) {
            unlink(public_path('uploads/berita/'.$item->gambar));
        }

        $item->deleted_by = Auth::guard('admin')->id();
        $item->save();
        $item->delete();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => 'delete',
            'model'       => 'Berita',
            'model_id'    => $id,
            'description' => 'Menghapus berita: ' . $judul,
        ]);

        return redirect()->route('admin.berita.index')
                         ->with('success', 'Berita berhasil dihapus.');
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('user.content.berita-show', compact('berita'));
    }

   
}
