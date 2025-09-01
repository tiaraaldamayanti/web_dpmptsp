<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MekanismePengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MekanismePengaduanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $data = MekanismePengaduan::latest()->paginate($perPage);

        return view('admin.pengaduan.mekanisme.index', compact('data'));
    }

    public function userIndex()
    {
        // Ambil semua data mekanisme tanpa pagination agar mudah ditampilkan di user
        $mekanisme = \App\Models\SaranaPengaduan::latest()->get();

        return view('user.mekanisme.mekanisme', compact('mekanisme'));
    }

    public function create()
    {
        return view('admin.pengaduan.mekanisme.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ], [
            'file.mimes'    => 'Format file harus JPG, JPEG, PNG, atau PDF.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        $path = $request->file('file')->store('pengaduan/mekanisme', 'public');

        MekanismePengaduan::create([
            'file' => $path
        ]);

        return redirect()->route('admin.pengaduan.mekanisme.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(MekanismePengaduan $mekanisme)
    {
        return view('admin.pengaduan.mekanisme.edit', compact('mekanisme'));
    }

    public function update(Request $request, MekanismePengaduan $mekanisme)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ], [
            'file.mimes'    => 'Format file harus JPG, JPEG, PNG, atau PDF.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($mekanisme->file);
            $path = $request->file('file')->store('pengaduan/mekanisme', 'public');
            $mekanisme->file = $path;
        }

        $mekanisme->save();

        return redirect()->route('admin.pengaduan.mekanisme.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(MekanismePengaduan $mekanisme)
    {
        Storage::disk('public')->delete($mekanisme->file);
        $mekanisme->delete();

        return redirect()->route('admin.pengaduan.mekanisme.index')->with('success', 'Data berhasil dihapus');
    }
}
