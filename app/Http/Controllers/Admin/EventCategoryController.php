<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventCategoryController extends Controller
{
    public function index()
    {
        $categories = EventCategory::orderBy('id', 'desc')->paginate(15);
        return view('admin.event-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.event-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'iconName' => 'nullable|string|max:255',
            'categoryName_bn' => 'required|string|max:255',
            'categoryName_en' => 'required|string|max:255',
            'featuredImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'isActive' => 'nullable|boolean',
        ]);

        $validated['categoryName'] = $validated['categoryName_en'];

        if ($request->hasFile('featuredImage')) {
            $path = $request->file('featuredImage')->store('event-categories', 'public');
            $validated['featuredImage'] = $path;
        }

        EventCategory::create($validated);

        return redirect()->route('admin.event-categories.index')->with('success', 'Event category created successfully.');
    }

    public function edit(EventCategory $eventCategory)
    {
        return view('admin.event-categories.edit', ['category' => $eventCategory]);
    }

    public function update(Request $request, EventCategory $eventCategory)
    {
        $validated = $request->validate([
            'iconName' => 'nullable|string|max:255',
            'categoryName_bn' => 'required|string|max:255',
            'categoryName_en' => 'required|string|max:255',
            'featuredImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'isActive' => 'nullable|boolean',
        ]);

        $validated['categoryName'] = $validated['categoryName_en'];

        if ($request->hasFile('featuredImage')) {
            if ($eventCategory->featuredImage && Storage::disk('public')->exists($eventCategory->featuredImage)) {
                Storage::disk('public')->delete($eventCategory->featuredImage);
            }
            $path = $request->file('featuredImage')->store('event-categories', 'public');
            $validated['featuredImage'] = $path;
        }

        $eventCategory->update($validated);

        return redirect()->route('admin.event-categories.index')->with('success', 'Event category updated successfully.');
    }

    public function destroy(EventCategory $eventCategory)
    {
        if ($eventCategory->featuredImage && Storage::disk('public')->exists($eventCategory->featuredImage)) {
            Storage::disk('public')->delete($eventCategory->featuredImage);
        }

        $eventCategory->delete();

        return redirect()->route('admin.event-categories.index')->with('success', 'Event category deleted successfully.');
    }
}
