<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medsos;
use Illuminate\Http\Request;

class MedsosController extends Controller
{
    public function index()
    {
        $medsos = Medsos::latest()->get();
        return view('admin.footer.medsos.index', compact('medsos'));
    }

    public function create()
    {
        return view('admin.footer.medsos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|string|max:255',
            'link' => 'required|url',
        ]);

        Medsos::create($request->only('tipe', 'link'));

        return redirect()->route('admin.medsos.index')->with('success', 'Media Sosial berhasil ditambahkan!');
    }

    public function edit(Medsos $medsos)
    {
        return view('admin.footer.medsos.edit', compact('medsos'));
    }

    public function update(Request $request, Medsos $medsos)
    {
        $request->validate([
            'tipe' => 'required|string|max:255',
            'link' => 'required|url',
        ]);

        $medsos->update($request->only('tipe', 'link'));

        return redirect()->route('admin.medsos.index')->with('success', 'Media Sosial berhasil diperbarui!');
    }

    public function destroy(Medsos $medsos)
    {
        $medsos->delete();
        return redirect()->route('admin.medsos.index')->with('success', 'Media Sosial berhasil dihapus!');
    }
}
