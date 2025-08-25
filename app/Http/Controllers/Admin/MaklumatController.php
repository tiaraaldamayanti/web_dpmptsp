<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Maklumat;
use Illuminate\Http\Request;

class MaklumatController extends Controller
{
    public function index()
    {
        $maklumat = Maklumat::all();
        return view('admin.maklumat.index', compact('maklumat'));
    }

    public function create()
    {
        return view('admin.maklumat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $filename = time() . '.' . $request->file->extension();
        $request->file->move(public_path('uploads'), $filename);

        Maklumat::create(['file' => $filename]);

        return redirect()->route('admin.maklumat.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Maklumat $maklumat)
    {
        return view('admin.maklumat.edit', compact('maklumat'));
    }

    public function update(Request $request, Maklumat $maklumat)
    {
        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $filename = time() . '.' . $request->file->extension();
            $request->file->move(public_path('uploads'), $filename);
            $maklumat->file = $filename;
        }

        $maklumat->save();

        return redirect()->route('admin.maklumat.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Maklumat $maklumat)
    {
        if ($maklumat->file && file_exists(public_path('uploads/'.$maklumat->file))) {
            unlink(public_path('uploads/'.$maklumat->file));
        }
        $maklumat->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}
