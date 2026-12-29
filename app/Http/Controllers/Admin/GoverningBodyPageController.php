<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GoverningBodyPage;
use Illuminate\Support\Facades\Storage;

class GoverningBodyPageController extends Controller
{
    public function edit()
    {
        $page = GoverningBodyPage::first();
        if (! $page) {
            $page = GoverningBodyPage::create([]);
        }
        return view('admin.simple_pages.edit', ['page' => $page, 'title' => 'Governing Body Page', 'route' => route('admin.governing.update')]);
    }

    public function update(Request $request)
    {
        $page = GoverningBodyPage::first() ?? new GoverningBodyPage();

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'title_bn' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'content_bn' => 'nullable|string',
            'cover_image' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($page->cover_image && Storage::disk('public')->exists($page->cover_image)) {
                Storage::disk('public')->delete($page->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('uploads/pages', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $page->fill($data);
        $page->save();

        return redirect()->back()->with('success', 'Governing body page updated');
    }
}
