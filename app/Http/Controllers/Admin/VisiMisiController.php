<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Visi;
use App\Models\Misi;

class VisiMisiController extends Controller
{
    public function index()
    {
        return view('admin.visi_misi.index', [
            'visi' => Visi::all(),
            'misi' => Misi::all()
        ]);
    }

    // === VISI ===
    public function createVisi()
    {
        return view('admin.visi_misi.create_visi');
    }

    public function storeVisi(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
        ]);

        Visi::create([
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.visi_misi.index')->with('success', 'Visi berhasil ditambahkan!');
    }

    public function editVisi($id)
    {
        return view('admin.visi_misi.edit_visi', [
            'visi' => Visi::findOrFail($id)
        ]);
    }

    public function updateVisi(Request $request, $id)
    {
        $request->validate(['deskripsi' => 'required']);
        Visi::findOrFail($id)->update($request->only('deskripsi'));
        return redirect()->route('admin.visi_misi.index')->with('success', 'Visi berhasil diperbarui');
    }

    public function destroyVisi($id)
    {
        Visi::destroy($id);
        return back()->with('success', 'Visi dihapus');
    }

    // === MISI ===
    public function createMisi()
    {
        return view('admin.visi_misi.create_misi');
    }

    public function storeMisi(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
        ]);

        Misi::create([
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.visi_misi.index')->with('success', 'Misi berhasil ditambahkan.');
    }

    public function editMisi($id)
    {
        return view('admin.visi_misi.edit_misi', [
            'misi' => Misi::findOrFail($id)
        ]);
    }

    public function updateMisi(Request $request, $id)
    {
        $request->validate(['deskripsi' => 'required']);
        Misi::findOrFail($id)->update($request->only('deskripsi'));
        return redirect()->route('admin.visi_misi.index')->with('success', 'Misi berhasil diperbarui');
    }

    public function destroyMisi($id)
    {
        Misi::destroy($id);
        return back()->with('success', 'Misi dihapus');
    }
}
