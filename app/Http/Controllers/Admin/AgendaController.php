<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index()
{
    $agendas = Agenda::latest()->get();
    return view('admin.agenda.index', compact('agendas'));
}

public function create()
{
    return view('admin.agenda.create');
}

public function edit(Agenda $agenda)
{
    return view('admin.agenda.edit', compact('agenda'));
}

public function update(Request $request, Agenda $agenda)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'tanggal' => 'required|date',
    ]);

    $agenda->update($request->only(['judul', 'isi', 'tanggal']));

    return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
}


public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'isi' => 'required',
        'tanggal' => 'required|date',
    ]);

    Agenda::create($request->all());

    return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
}

public function destroy(Agenda $agenda)
{
    $agenda->delete();

    return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus.');
}


}

