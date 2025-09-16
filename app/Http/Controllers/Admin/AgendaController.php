<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $agendas = Agenda::latest()->get();
        $perPage  = $request->input('perPage', 10);
        $agendas  = Agenda::with(['creator', 'updater', 'deleter'])
                        ->latest()
                        ->paginate($perPage);

        return view('admin.agenda.index', compact('agendas'));
    }

    public function userIndex(Request $request)
    {
        $query = Agenda::where('is_published', true);

        if ($request->filled('month')) {
            [$year, $month] = explode('-', $request->month);
            $query->whereYear('tanggal', $year)
                  ->whereMonth('tanggal', $month);
        }

        $agenda = $query->orderBy('tanggal', 'desc')->paginate(6);

        return view('user.informasi.agenda', compact('agenda'));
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
            'is_published' => false,
            'created_by' => auth('admin')->id(), 
        ]);
        

        return redirect()->route('admin.agenda.index')
                         ->with('success', 'Agenda berhasil ditambahkan.');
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
            'updated_by' => auth('admin')->id(),
        ]);

        return redirect()->route('admin.agenda.index')
                         ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function publish($id)
    {
        $agenda = Agenda::findOrFail($id);

        // toggle publish
        $agenda->is_published = !$agenda->is_published;
        $agenda->updated_by   = Auth::guard('admin')->id();
        $agenda->save();

        // catat ke log
        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $agenda->is_published ? 'publish' : 'unpublish',
            'model'       => 'Agenda',
            'model_id'    => $agenda->id,
            'description' => ($agenda->is_published ? 'Publish' : 'Unpublish') .
                             ' agenda: ' . $agenda->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $agenda->is_published ? 'Agenda berhasil dipublish!' : 'Agenda berhasil di-unpublish!'
        );
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->update([
            'deleted_by' => auth('admin')->id(),
        ]);

        $agenda->delete();

        return redirect()->route('admin.agenda.index')
                         ->with('success', 'Agenda berhasil dihapus.');
    }
}
