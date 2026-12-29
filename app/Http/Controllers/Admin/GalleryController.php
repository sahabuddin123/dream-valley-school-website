<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('id', 'desc')->paginate(15);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_featured' => 'nullable|boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('galleries', 'public');
            $validated['featured_image'] = $path;
        }

        $gallery = Gallery::create($validated);

        // After creating a gallery, redirect to album image add screen for convenience
        return redirect()->route('admin.albums.create', ['gallery_id' => $gallery->id])->with('success', 'Gallery created successfully. You can add images to the gallery now.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_featured' => 'nullable|boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            if ($gallery->featured_image && Storage::disk('public')->exists($gallery->featured_image)) {
                Storage::disk('public')->delete($gallery->featured_image);
            }
            $path = $request->file('featured_image')->store('galleries', 'public');
            $validated['featured_image'] = $path;
        }

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery updated successfully.');
    }

    public function destroy(Gallery $gallery)
    {
        // Delete featured image
        if ($gallery->featured_image && Storage::disk('public')->exists($gallery->featured_image)) {
            Storage::disk('public')->delete($gallery->featured_image);
        }

        // Delete all album images belonging to this gallery to avoid orphaned files
        foreach ($gallery->albums as $album) {
            if ($album->image && Storage::disk('public')->exists($album->image)) {
                Storage::disk('public')->delete($album->image);
            }
        }

        // Now delete the gallery (will cascade DB records if configured)
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery and its images deleted successfully.');
    }
}
