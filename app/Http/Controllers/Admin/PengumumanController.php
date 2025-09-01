<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengumuman;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $pengumuman = Pengumuman::with(['creator', 'updater', 'deleter']) // eager load
                        ->latest()
                        ->paginate($perPage);

        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $pengumuman = new Pengumuman($request->all());
        $pengumuman->created_by = Auth::guard('admin')->id(); // simpan admin yg buat
        $pengumuman->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => 'create',
            'model'       => 'Pengumuman',
            'model_id'    => $pengumuman->id,
            'description' => 'Menambahkan pengumuman: ' . $pengumuman->judul,
        ]);

        return redirect()->route('admin.pengumuman.index')
                         ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = Pengumuman::with(['creator', 'updater', 'deleter'])->findOrFail($id);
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
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $item = Pengumuman::findOrFail($id);
        $item->update(array_merge(
            $request->all(),
            ['updated_by' => Auth::guard('admin')->id()]
        ));

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => 'update',
            'model'       => 'Pengumuman',
            'model_id'    => $item->id,
            'description' => 'Mengedit pengumuman: ' . $item->judul,
        ]);

        return redirect()->route('admin.pengumuman.index')
                         ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item  = Pengumuman::findOrFail($id);
        $judul = $item->judul;

        // catat siapa yg hapus
        $item->deleted_by = Auth::guard('admin')->id();
        $item->save();
        $item->delete();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => 'delete',
            'model'       => 'Pengumuman',
            'model_id'    => $id,
            'description' => 'Menghapus pengumuman: ' . $judul,
        ]);

        return redirect()->route('admin.pengumuman.index')
                         ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
