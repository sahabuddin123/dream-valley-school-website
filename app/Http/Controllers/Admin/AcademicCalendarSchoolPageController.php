<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AcademicCalendarSchoolPage;
use Illuminate\Support\Facades\Storage;

class AcademicCalendarSchoolPageController extends Controller
{
    public function edit()
    {
        $page = AcademicCalendarSchoolPage::first();
        if (! $page) {
            $page = AcademicCalendarSchoolPage::create([]);
        }
        return view('admin.simple_pages.edit', ['page' => $page, 'title' => 'Academic Calendar (School) Page', 'route' => route('admin.academiccalendar.update')]);
    }

    public function update(Request $request)
    {
        $page = AcademicCalendarSchoolPage::first() ?? new AcademicCalendarSchoolPage();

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

        // Sync generic CMS Page row so /calendar-school reflects edits immediately
        \App\Models\Page::where('slug', 'academic-calendar-school')->update([
            'title' => $page->title,
            'title_en' => $page->title_en,
            'title_bn' => $page->title_bn,
            'content' => $page->content,
            'content_en' => $page->content_en,
            'content_bn' => $page->content_bn,
            'cover_image' => $page->cover_image,
            'is_active' => $page->is_active,
        ]);

        return redirect()->back()->with('success', 'Academic calendar (school) page updated');
    }
}
