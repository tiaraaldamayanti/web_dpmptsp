<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tupoksi;
use Illuminate\Support\Facades\Storage;

class TupoksiController extends Controller
{
    public function index()
{
    $tupoksi = Tupoksi::all(); // ambil semua data tupoksi
    return view('admin.tupoksi.index', compact('tupoksi'));
}

    public function create()
    {
        return view('admin.tupoksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:2048',
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        // Upload file jika ada
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('tupoksi', 'public');
            $data['file'] = $filePath;
        }

        Tupoksi::create($data);

        return redirect()->route('admin.tupoksi.index')->with('success', 'Tupoksi berhasil ditambahkan.');
    }

    public function edit($id)
{
    $tupoksi = Tupoksi::findOrFail($id);
    return view('admin.tupoksi.edit', compact('tupoksi'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:2048',
    ]);

    $tupoksi = Tupoksi::findOrFail($id);

    $data = [
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('file')) {
        if ($tupoksi->file && Storage::disk('public')->exists($tupoksi->file)) {
            Storage::disk('public')->delete($tupoksi->file);
        }
        $filePath = $request->file('file')->store('tupoksi', 'public');
        $data['file'] = $filePath;
    }

    $tupoksi->update($data);

    return redirect()->route('admin.tupoksi.index')->with('success', 'Tupoksi berhasil diperbarui.');
}

public function destroy($id)
{
    $tupoksi = Tupoksi::findOrFail($id);

    // Hapus file jika ada
    if ($tupoksi->file && \Storage::disk('public')->exists($tupoksi->file)) {
        \Storage::disk('public')->delete($tupoksi->file);
    }

    $tupoksi->delete();

    return redirect()->route('admin.tupoksi.index')->with('success', 'Tupoksi berhasil dihapus.');
}

}
