<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JangkaPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JangkaPengaduanController extends Controller
{
    public function index()
    {
        $data = JangkaPengaduan::all();
        return view('admin.pengaduan.jangka.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pengaduan.jangka.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $path = $request->file('file')->store('pengaduan/jangka', 'public');

        JangkaPengaduan::create([
            'file' => $path
        ]);

        return redirect()->route('admin.pengaduan.jangka.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(JangkaPengaduan $jangka)
    {
        return view('admin.pengaduan.jangka.edit', compact('jangka'));
    }

    public function update(Request $request, JangkaPengaduan $jangka)
    {
        $request->validate([
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($jangka->file);
            $path = $request->file('file')->store('pengaduan/jangka', 'public');
            $jangka->file = $path;
        }

        $jangka->save();

        return redirect()->route('admin.pengaduan.jangka.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(JangkaPengaduan $jangka)
    {
        Storage::disk('public')->delete($jangka->file);
        $jangka->delete();

        return redirect()->route('admin.pengaduan.jangka.index')->with('success', 'Data berhasil dihapus');
    }
}
