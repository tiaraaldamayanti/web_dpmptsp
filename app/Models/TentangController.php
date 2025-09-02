<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tentang;
use Illuminate\Http\Request;

class TentangController extends Controller
{
    public function index()
    {
        $tentang = Tentang::latest()->get();
        return view('admin.footer.tentang.index', compact('tentang'));
    }

    public function create()
    {
        return view('admin.footer.tentang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
        ]);

        Tentang::create($request->only('deskripsi'));

        return redirect()->route('admin.tentang.index')->with('success', 'Tentang Kami berhasil ditambahkan!');
    }

    public function edit(Tentang $tentang)
    {
        return view('admin.footer.tentang.edit', compact('tentang'));
    }

    public function update(Request $request, Tentang $tentang)
    {
        $request->validate([
            'deskripsi' => 'required|string',
        ]);

        $tentang->update($request->only('deskripsi'));

        return redirect()->route('admin.tentang.index')->with('success', 'Tentang Kami berhasil diperbarui!');
    }

    public function destroy(Tentang $tentang)
    {
        $tentang->delete();
        return redirect()->route('admin.tentang.index')->with('success', 'Tentang Kami berhasil dihapus!');
    }
}