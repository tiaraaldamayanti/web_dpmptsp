<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AsnTeladan;
use Illuminate\Http\Request;

class AsnTeladanController extends Controller
{
    public function index()
    {
        // Grouping by tahun
        $asnByYear = AsnTeladan::orderBy('tahun', 'desc')->get()->groupBy('tahun');
        return view('admin.asn_teladan.index', compact('asnByYear'));
    }

    public function userIndex()
    {
        $asnByYear = \App\Models\AsnTeladan::orderBy('tahun', 'asc')->get()->groupBy('tahun');
        return view('user.perizinan.asnteladan', compact('asnByYear'));
    }

    public function create()
    {
        return view('admin.asn_teladan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'file'  => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ], [
            'file.image' => 'File harus berupa gambar.',
            'file.mimes' => 'Format gambar harus JPG atau PNG.',
            'file.max'   => 'Ukuran gambar maksimal 4MB.',
        ]);

        $filename = time() . '.' . $request->file->extension();
        $request->file->move(public_path('uploads'), $filename);

        AsnTeladan::create([
            'tahun' => $request->tahun,
            'file' => $filename
        ]);

        return redirect()->route('admin.asn_teladan.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = AsnTeladan::findOrFail($id);
        return view('admin.asn_teladan.edit', compact('data'));
    }

    public function update(Request $request, AsnTeladan $asn_teladan)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'file'  => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ], [
            'file.image' => 'File harus berupa gambar.',
            'file.mimes' => 'Format gambar harus JPG atau PNG.',
            'file.max'   => 'Ukuran gambar maksimal 4MB.',
        ]);

        $data = ['tahun' => $request->tahun];

        if ($request->hasFile('file')) {
            $filename = time() . '.' . $request->file->extension();
            $request->file->move(public_path('uploads'), $filename);
            $data['file'] = $filename;
        }

        $asn_teladan->update($data);

        return redirect()->route('admin.asn_teladan.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(AsnTeladan $asn_teladan)
    {
        if ($asn_teladan->file && file_exists(public_path('uploads/'.$asn_teladan->file))) {
            unlink(public_path('uploads/'.$asn_teladan->file));
        }
        $asn_teladan->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
