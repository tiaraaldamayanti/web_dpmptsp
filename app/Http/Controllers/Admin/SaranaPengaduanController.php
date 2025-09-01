<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SaranaPengaduan;
use Illuminate\Http\Request;

class SaranaPengaduanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $data    = SaranaPengaduan::latest()->paginate($perPage);

        return view('admin.pengaduan.sarana.index', compact('data'));
    }

    public function userIndex()
    {
        // ambil semua data tanpa pagination
        $sarana = SaranaPengaduan::all();

        return view('user.mekanisme.mekanisme', compact('sarana'));
    }

    public function create()
    {
        return view('admin.pengaduan.sarana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis'     => 'required|string|max:255',
            'deskripsi' => 'required|string'
        ]);

        SaranaPengaduan::create($request->only('jenis', 'deskripsi'));

        return redirect()->route('admin.pengaduan.sarana.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = SaranaPengaduan::findOrFail($id);
        return view('admin.pengaduan.sarana.edit', compact('data'));
    }

    public function update(Request $request, SaranaPengaduan $sarana)
    {
        $request->validate([
            'jenis'     => 'required|string|max:255',
            'deskripsi' => 'required|string'
        ]);

        $sarana->update($request->only('jenis', 'deskripsi'));

        return redirect()->route('admin.pengaduan.sarana.index')
                         ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(SaranaPengaduan $sarana)
    {
        $sarana->delete();
        return redirect()->route('admin.pengaduan.sarana.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
