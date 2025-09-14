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
        $pengumuman = Pengumuman::with(['creator', 'updater', 'deleter'])
                        ->latest()
                        ->paginate($perPage);

        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function userIndex(Request $request)
    {
        $query = Pengumuman::where('is_published', true);

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('tanggal', $year)
                  ->whereMonth('tanggal', $month);
        }

        $pengumuman = $query->orderBy('tanggal', 'desc')->paginate(6);

        return view('user.informasi.pengumuman', compact('pengumuman'));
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
            'gambar'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $pengumuman = new Pengumuman($request->only(['judul','isi','tanggal']));
        $pengumuman->created_by = Auth::guard('admin')->id();

        // upload gambar kalau ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/pengumuman'), $filename);
            $pengumuman->gambar = $filename;
        }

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

    public function publish($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $pengumuman->is_published = !$pengumuman->is_published;
        $pengumuman->updated_by   = Auth::guard('admin')->id();
        $pengumuman->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $pengumuman->is_published ? 'publish' : 'unpublish',
            'model'       => 'Pengumuman',
            'model_id'    => $pengumuman->id,
            'description' => ($pengumuman->is_published ? 'Publish' : 'Unpublish') .
                             ' pengumuman: ' . $pengumuman->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $pengumuman->is_published ? 'Pengumuman berhasil dipublish!' : 'Pengumuman berhasil di-unpublish!'
        );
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
            'gambar'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $item = Pengumuman::findOrFail($id);
        $item->judul      = $request->judul;
        $item->isi        = $request->isi;
        $item->tanggal    = $request->tanggal;
        $item->updated_by = Auth::guard('admin')->id();

        if ($request->hasFile('gambar')) {
            // hapus lama
            if ($item->gambar && file_exists(public_path('uploads/pengumuman/'.$item->gambar))) {
                unlink(public_path('uploads/pengumuman/'.$item->gambar));
            }

            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/pengumuman'), $filename);
            $item->gambar = $filename;
        }

        $item->save();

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

    public function popup($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        // toggle is_popup
        $pengumuman->is_popup = !$pengumuman->is_popup;
        $pengumuman->updated_by = Auth::guard('admin')->id();
        $pengumuman->save();

        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $pengumuman->is_popup ? 'set_popup' : 'unset_popup',
            'model'       => 'Pengumuman',
            'model_id'    => $pengumuman->id,
            'description' => ($pengumuman->is_popup ? 'Set sebagai popup' : 'Hapus dari popup') .
                             ' pengumuman: ' . $pengumuman->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $pengumuman->is_popup ? 'Pengumuman berhasil dijadikan popup!' : 'Pengumuman dihapus dari popup!'
        );
    }

    public function destroy($id)
    {
        $item  = Pengumuman::findOrFail($id);
        $judul = $item->judul;

        // hapus file gambar juga
        if ($item->gambar && file_exists(public_path('uploads/pengumuman/'.$item->gambar))) {
            unlink(public_path('uploads/pengumuman/'.$item->gambar));
        }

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
