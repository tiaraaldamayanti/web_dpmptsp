<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tautan;
use Illuminate\Support\Facades\Storage; // <-- penting untuk hapus file

class TautanController extends Controller
{
    public function index()
    {
        // Ambil semua data tautan dari database
        $tautans = Tautan::all();

        // Kirim ke view admin/tautan/index.blade.php
        return view('admin.tautan.index', compact('tautans'));
    }

    public function create()
    {
        return view('admin.tautan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'link' => 'required|url',
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('tautan', 'public');
        }

        Tautan::create($data);

        return redirect()->route('admin.tautan.index')->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(Tautan $tautan)
    {
        return view('admin.tautan.edit', compact('tautan'));
    }

    public function update(Request $request, Tautan $tautan)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'link' => 'required|url',
        ]);

        if ($request->hasFile('file')) {
            if ($tautan->file) {
                Storage::disk('public')->delete($tautan->file);
            }
            $data['file'] = $request->file('file')->store('tautan', 'public');
        }

        $tautan->update($data);

        return redirect()->route('admin.tautan.index')->with('success', 'Tautan berhasil diupdate.');
    }

    public function destroy(Tautan $tautan)
    {
        if ($tautan->file) {
            Storage::disk('public')->delete($tautan->file);
        }

        $tautan->delete();

        return redirect()->route('admin.tautan.index')->with('success', 'Tautan berhasil dihapus.');
    }
}
