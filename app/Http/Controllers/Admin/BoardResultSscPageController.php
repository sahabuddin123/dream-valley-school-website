<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BoardResultSscPage;
use Illuminate\Support\Facades\Storage;

class BoardResultSscPageController extends Controller
{
    public function edit()
    {
        $page = BoardResultSscPage::first();
        if (! $page) {
            $page = BoardResultSscPage::create([]);
        }
        return view('admin.simple_pages.edit', ['page' => $page, 'title' => 'Board Result (SSC) Page', 'route' => route('admin.boardresult.update')]);
    }

    public function update(Request $request)
    {
        $page = BoardResultSscPage::first() ?? new BoardResultSscPage();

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

        return redirect()->back()->with('success', 'Board result (SSC) page updated');
    }
}
