<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $video = Video::latest()->get();
    return view('admin.video.index', compact('video'));
}

public function create()
{
    return view('admin.video.create');
}

public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required',
        'link_youtube' => 'required|url'
    ]);

    Video::create($request->only(['judul', 'deskripsi', 'link_youtube']));

    return redirect()->route('admin.video.index')->with('success', 'Video berhasil ditambahkan.');
}

public function edit(Video $video)
{
    return view('admin.video.edit', compact('video'));
}

public function update(Request $request, Video $video)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'required',
        'link_youtube' => 'required|url'
    ]);

    $video->update($request->only(['judul', 'deskripsi', 'link_youtube']));

    return redirect()->route('admin.video.index')->with('success', 'Video berhasil diperbarui.');
}

public function destroy(Video $video)
{
    $video->delete();
    return redirect()->route('admin.video.index')->with('success', 'Video berhasil dihapus.');
}
}
