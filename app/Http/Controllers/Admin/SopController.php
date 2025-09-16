<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sop;
use Illuminate\Http\Request;

class SopController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $sop = Sop::latest()->paginate($perPage);

        return view('admin.sop.index', compact('sop'));
    }

    public function userIndex(Request $request)
    {
        $sop = Sop::latest()->paginate(8);
        return view('user.perizinan.sop', compact('sop'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tentang'   => 'required',
            'deskripsi' => 'required',
            'file'      => 'nullable|mimes:pdf|max:2048',
        ]);

        $fileName = null;
        if ($request->hasFile('file')) {
            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads/sop'), $fileName);
        }

        Sop::create([
            'tentang'   => $request->tentang,
            'deskripsi' => $request->deskripsi,
            'file'      => $fileName,
        ]);

        return redirect()->route('admin.sop.index')->with('success', 'Data SOP berhasil ditambahkan');
    }

    public function create()
    {
        // Mengarahkan ke halaman form tambah SOP
        return view('admin.sop.create');
    }

    public function edit(Sop $sop)
    {
        return view('admin.sop.edit', compact('sop'));
    }

    public function update(Request $request, Sop $sop)
    {
        $request->validate([
            'tentang'   => 'required',
            'deskripsi' => 'required',
            'file'      => 'nullable|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads/sop'), $fileName);
            $sop->file = $fileName;
        }

        $sop->update([
            'tentang'   => $request->tentang,
            'deskripsi' => $request->deskripsi,
            'file'      => $sop->file,
        ]);

        return redirect()->route('admin.sop.index')->with('success', 'Data SOP berhasil diperbarui');
    }

    public function destroy(Sop $sop)
    {
        if ($sop->file && file_exists(public_path('uploads/' . $sop->file))) {
            unlink(public_path('uploads/' . $sop->file));
        }

        $sop->delete();

        return back()->with('success', 'Data SOP berhasil dihapus');
    }
}
