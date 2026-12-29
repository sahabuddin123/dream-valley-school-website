<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:191',
            'title_en' => 'nullable|string|max:191',
            'title_bn' => 'nullable|string|max:191',
            'slug' => 'nullable|string|max:191|unique:pages,slug',
            'excerpt' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'excerpt_bn' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'content_bn' => 'nullable|string',
            'cover_image' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'is_active' => 'sometimes|boolean',
            'is_default' => 'nullable|boolean',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            // ensure unique
            $original = $data['slug'];
            $i = 1;
            while (Page::where('slug', $data['slug'])->exists()) {
                $data['slug'] = $original . '-' . $i++;
            }
        }

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('uploads/pages', 'public');
            $data['cover_image'] = $path;
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['is_default'] = $request->boolean('is_default');

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page created');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:191',
            'title_en' => 'nullable|string|max:191',
            'title_bn' => 'nullable|string|max:191',
            'slug' => 'nullable|string|max:191|unique:pages,slug,' . $page->id,
            'excerpt' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'excerpt_bn' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'content_bn' => 'nullable|string',
            'cover_image' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
        ]);

        if ($page->is_default) {
            unset($data['title'], $data['title_en'], $data['title_bn'], $data['slug']);
        }

        if (!empty($data['title']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('cover_image')) {
            // delete old
            if ($page->cover_image && Storage::disk('public')->exists($page->cover_image)) {
                Storage::disk('public')->delete($page->cover_image);
            }
            $path = $request->file('cover_image')->store('uploads/pages', 'public');
            $data['cover_image'] = $path;
        }

        $data['is_active'] = $request->boolean('is_active');

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated');
    }

    public function destroy(Page $page)
    {
        if ($page->is_default) {
            return redirect()->route('admin.pages.index')->with('error', 'Default pages cannot be deleted.');
        }

        if ($page->cover_image && Storage::disk('public')->exists($page->cover_image)) {
            Storage::disk('public')->delete($page->cover_image);
        }
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted');
    }

    /**
     * CKEditor image upload handler
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'upload' => 'required|file|image|mimes:jpeg,jpg,png,gif,webp|max:5120'
        ]);

        $file = $request->file('upload');
        $path = $file->store('uploads/pages/content', 'public');

        $url = Storage::url($path);

        // CKEditor 4 expects: { "uploaded": 1, "fileName": "...", "url": "..." }
        return response()->json([
            'uploaded' => 1,
            'fileName' => basename($path),
            'url' => $url
        ]);
    }
}
