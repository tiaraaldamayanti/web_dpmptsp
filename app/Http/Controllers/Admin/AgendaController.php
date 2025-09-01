<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $agendas = Agenda::latest()->get();
        $perPage = $request->input('perPage', 10);
        $agendas = Agenda::with(['creator', 'updater', 'deleter'])
                        ->latest()
                        ->paginate($perPage);

        return view('admin.agenda.index', compact('agendas'));
    }

    public function create()
    {
        return view('admin.agenda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
        ]);

        Agenda::create([
            'judul'      => $request->judul,
            'isi'        => $request->isi,
            'tanggal'    => $request->tanggal,
            'created_by' => auth('admin')->id(), // ✅ pakai guard admin
        ]);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $agenda->update([
            'judul'      => $request->judul,
            'isi'        => $request->isi,
            'tanggal'    => $request->tanggal,
            'updated_by' => auth('admin')->id(), // ✅ pakai guard admin
        ]);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->update([
            'deleted_by' => auth('admin')->id(), // ✅ pakai guard admin
        ]);

        $agenda->delete();

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }


}

