<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penghargaan;

class PenghargaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage     = $request->input('perPage', 10); // default 10
        $penghargaan = Penghargaan::orderBy('id', 'desc')->paginate($perPage);

        return view('admin.penghargaan.index', compact('penghargaan'));
    }
    
    public function userIndex()
    {
        // ambil semua data tanpa pagination biar gampang looping di blade user
        $penghargaan = Penghargaan::orderBy('id', 'desc')->get();

        return view('user.perizinan.penghargaan', compact('penghargaan'));
    }

    public function create()
    {
        return view('admin.penghargaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal'   => 'required|date',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG atau PNG.',
            'gambar.max'   => 'Ukuran gambar maksimal 1MB.',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal']);

        if ($request->hasFile('gambar')) {
            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/penghargaan'), $filename);
            $data['gambar'] = $filename;
        }

        Penghargaan::create($data);

        return redirect()->route('admin.penghargaan.index')
                         ->with('success', 'Penghargaan berhasil ditambahkan.');
    }

    public function edit(Penghargaan $penghargaan)
    {
        return view('admin.penghargaan.edit', compact('penghargaan'));
    }

    public function update(Request $request, Penghargaan $penghargaan)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal'   => 'required|date',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG atau PNG.',
            'gambar.max'   => 'Ukuran gambar maksimal 1MB.',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal']);

        if ($request->hasFile('gambar')) {
            if (!empty($penghargaan->gambar) &&
                file_exists(public_path('uploads/penghargaan/' . $penghargaan->gambar))) {
                unlink(public_path('uploads/penghargaan/' . $penghargaan->gambar));
            }

            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/penghargaan'), $filename);
            $data['gambar'] = $filename;
        }

        $penghargaan->update($data);

        return redirect()->route('admin.penghargaan.index')
                         ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Penghargaan $penghargaan)
    {
        if (!empty($penghargaan->gambar) &&
            file_exists(public_path('uploads/penghargaan/' . $penghargaan->gambar))) {
            unlink(public_path('uploads/penghargaan/' . $penghargaan->gambar));
        }

        $penghargaan->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }
}
