<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PetaInvestasi;
use Illuminate\Http\Request;

class PetaInvestasiController extends Controller
{
    public function index()
    {
        $lokasi = PetaInvestasi::all();
        return view('admin.peta_investasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('admin.peta_investasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'koordinat' => 'required',
        ]);

        PetaInvestasi::create($request->all());
        return redirect()->route('admin.peta_investasi.index')
                         ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(PetaInvestasi $peta_investasi)
    {
        return view('admin.peta_investasi.edit', compact('peta_investasi'));
    }

    public function update(Request $request, PetaInvestasi $peta_investasi)
    {
        $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'koordinat' => 'required',
        ]);

        $peta_investasi->update($request->all());
        return redirect()->route('admin.peta_investasi.index')
                         ->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(PetaInvestasi $peta_investasi)
    {
        $peta_investasi->delete();
        return redirect()->route('admin.peta_investasi.index')
                         ->with('success', 'Lokasi berhasil dihapus.');
    }
}
