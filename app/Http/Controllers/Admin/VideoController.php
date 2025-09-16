<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 10); // default 10
        $video = Video::latest()->paginate($perPage);

        return view('admin.video.index', compact('video'));
    }

    public function create()
    {
        return view('admin.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'required',
            'link_youtube' => 'required|url'
        ]);

        $data = $request->only(['judul', 'deskripsi', 'link_youtube']);
        $data['created_by'] = Auth::guard('admin')->id();
        $data['is_published'] = 0;

        Video::create($data);

        return redirect()->route('admin.video.index')
                         ->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit(Video $video)
    {
        return view('admin.video.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'required',
            'link_youtube' => 'required|url'
        ]);

        $data = $request->only(['judul', 'deskripsi', 'link_youtube']);
        $data['updated_by'] = Auth::guard('admin')->id(); // set admin yang mengubah

        $video->update($data);

        return redirect()->route('admin.video.index')
                         ->with('success', 'Video berhasil diperbarui.');
    }

    public function publish($id)
    {
        $video = Video::findOrFail($id);

        // Toggle status publish
        $video->is_published = !$video->is_published;
        $video->updated_by   = Auth::guard('admin')->id();
        $video->save();

        // Catat log aktivitas
        ActivityLog::create([
            'admin_id'    => Auth::guard('admin')->id(),
            'action'      => $video->is_published ? 'publish' : 'unpublish',
            'model'       => 'Video',
            'model_id'    => $video->id,
            'description' => ($video->is_published ? 'Publish' : 'Unpublish') .
                             ' video: ' . $video->judul,
        ]);

        return redirect()->back()->with(
            'success',
            $video->is_published 
                ? 'Video berhasil dipublish!' 
                : 'Video berhasil di-unpublish!'
        );
    }

    public function destroy(Video $video)
        {
            $video->deleted_by = Auth::guard('admin')->id(); // set admin yang menghapus
            $video->save();
            $video->delete();

            return redirect()->route('admin.video.index')->with('success', 'Video berhasil dihapus.');
        }

        public function userIndex(Request $request)
    {
        $perPage = 6;
        $query = Video::query();

        if ($request->filled('bulan')) {
            $bulan = $request->bulan;
            $query->whereMonth('created_at', date('m', strtotime($bulan)))
                ->whereYear('created_at', date('Y', strtotime($bulan)));
        }

        $video = $query->latest()->paginate($perPage);

        return view('user.informasi.video', compact('video'));
    }
}
