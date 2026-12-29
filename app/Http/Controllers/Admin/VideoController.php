<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::orderBy('order')->paginate(20);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'youtube_url' => 'nullable|url',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'is_published' => 'nullable',
            'order' => 'nullable|integer'
        ]);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('uploads/videos', 'public');
            $data['thumbnail'] = $path;
        }

        $data['is_published'] = $request->has('is_published') ? 1 : 0;

        Video::create($data);
        return redirect()->route('admin.videos.index')->with('success', 'Video added successfully');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'youtube_url' => 'nullable|url',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'is_published' => 'nullable',
            'order' => 'nullable|integer'
        ]);

        if ($request->hasFile('thumbnail')) {
            // delete old
            if ($video->thumbnail) { Storage::disk('public')->delete($video->thumbnail); }
            $path = $request->file('thumbnail')->store('uploads/videos', 'public');
            $data['thumbnail'] = $path;
        }

        $data['is_published'] = $request->has('is_published') ? 1 : 0;

        $video->update($data);
        return redirect()->route('admin.videos.index')->with('success', 'Video updated successfully');
    }

    public function destroy(Video $video)
    {
        if ($video->thumbnail) { Storage::disk('public')->delete($video->thumbnail); }
        $video->delete();
        return back()->with('success', 'Video deleted');
    }
}
