<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with('gallery')->orderBy('id', 'desc')->paginate(20);
        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        $galleries = Gallery::where('is_active', 1)->orderBy('title')->get();
        return view('admin.albums.create', compact('galleries'));
    }

    public function store(Request $request)
    {
        // Support single file (name="image") or multiple files (name="images[]").
        $request->validate([
            'gallery_id' => 'nullable|exists:galleries,id',
            'title' => 'nullable|string|max:255',
            'title_prefix' => 'nullable|string|max:100',
            'title_suffix' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        $created = 0;

        // Handle multiple files
        $prefix = trim((string) $request->input('title_prefix', ''));
        $suffix = trim((string) $request->input('title_suffix', ''));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('albums', 'public');
                $original = $file->getClientOriginalName();
                $base = pathinfo($original, PATHINFO_FILENAME);
                // humanize filename: replace - and _ with spaces and capitalize words
                $base = ucwords(str_replace(['-', '_'], ' ', $base));
                $title = trim(($prefix ? $prefix . ' ' : '') . $base . ($suffix ? ' ' . $suffix : ''));

                Album::create([
                    'gallery_id' => $request->input('gallery_id'),
                    'title' => $title,
                    'image' => $path,
                    'is_active' => $request->boolean('is_active', true),
                ]);
                $created++;
            }
        } else {
            // Single file or single record
            $data = $request->only(['gallery_id', 'title']);
            $data['is_active'] = $request->boolean('is_active', true);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $path = $file->store('albums', 'public');
                $data['image'] = $path;
                if (empty($data['title'])) {
                    $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $base = ucwords(str_replace(['-', '_'], ' ', $base));
                    $data['title'] = $base;
                }
            }

            // Ensure title exists
            if (empty($data['title'])) {
                $data['title'] = 'Untitled';
            }

            // Apply prefix/suffix to final title
            $data['title'] = trim(($prefix ? $prefix . ' ' : '') . $data['title'] . ($suffix ? ' ' . $suffix : ''));

            Album::create($data);
            $created = 1;
        }

        return redirect()->route('admin.albums.index')->with('success', $created . ' album item(s) created successfully.');
    }

    public function edit(Album $album)
    {
        $galleries = Gallery::where('is_active', 1)->orderBy('title')->get();
        return view('admin.albums.edit', compact('album', 'galleries'));
    }

    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'gallery_id' => 'nullable|exists:galleries,id',
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($album->image && Storage::disk('public')->exists($album->image)) {
                Storage::disk('public')->delete($album->image);
            }
            $path = $request->file('image')->store('albums', 'public');
            $validated['image'] = $path;
        }

        $album->update($validated);

        return redirect()->route('admin.albums.index')->with('success', 'Album item updated successfully.');
    }

    public function destroy(Album $album)
    {
        if ($album->image && Storage::disk('public')->exists($album->image)) {
            Storage::disk('public')->delete($album->image);
        }

        $album->delete();

        return redirect()->route('admin.albums.index')->with('success', 'Album item deleted successfully.');
    }

    /**
     * Toggle active state for an album (quick action from list)
     */
    public function toggleActive(Request $request, Album $album)
    {
        $album->is_active = ! $album->is_active;
        $album->save();

        // If AJAX/JSON requested, return JSON response
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'id' => $album->id,
                'is_active' => (bool) $album->is_active,
                'message' => 'Album "' . $album->title . '" ' . ($album->is_active ? 'activated' : 'deactivated') . '.',
            ]);
        }

        return redirect()->back()->with('success', 'Album "' . $album->title . '" ' . ($album->is_active ? 'activated' : 'deactivated') . '.');
    }
}
