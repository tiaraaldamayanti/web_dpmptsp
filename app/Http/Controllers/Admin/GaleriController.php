<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);

        $galeri = Galeri::with(['creator', 'updater', 'deleter'])
                        ->latest()
                        ->paginate($perPage);

        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal'   => 'nullable|date', // opsional, bisa kosong → fallback created_at
            'foto'      => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal']);
        $data['created_by'] = Auth::guard('admin')->id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Data galeri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal'   => 'nullable|date',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'tanggal']);
        $data['updated_by'] = Auth::guard('admin')->id();

        if ($request->hasFile('foto')) {
            if ($galeri->foto && Storage::disk('public')->exists($galeri->foto)) {
                Storage::disk('public')->delete($galeri->foto);
            }
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Foto berhasil diperbarui.');
    }

    public function publish($id)
    {
        $galeri = Galeri::findOrFail($id);

        $galeri->is_published = !$galeri->is_published;
        $galeri->updated_by   = Auth::guard('admin')->id();
        $galeri->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $galeri->is_published ? 'publish' : 'unpublish',
            'model'       => 'Galeri',
            'model_id'    => $galeri->id,
            'description' => ($galeri->is_published ? 'Publish' : 'Unpublish') .
                             ' galeri: ' . $galeri->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $galeri->is_published ? 'Galeri berhasil dipublish!' : 'Galeri berhasil di-unpublish!'
        );
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        $galeri->deleted_by = Auth::guard('admin')->id();
        $galeri->save();

        if ($galeri->foto && Storage::disk('public')->exists($galeri->foto)) {
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Foto berhasil dihapus.');
    }

}
