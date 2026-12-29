<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->orderBy('eventDate', 'desc')->paginate(15);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $categories = EventCategory::where('isActive', 1)->orderBy('categoryName')->get();
        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:event_categories,id',
            'iconName' => 'nullable|string|max:255',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'eventDate' => 'nullable|date',
            'date_text_bn' => 'nullable|string|max:255',
            'date_text_en' => 'nullable|string|max:255',
            'msg' => 'nullable|string',
            'msg_bn' => 'nullable|string',
            'msg_en' => 'nullable|string',
            'eventImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'isActive' => 'nullable|boolean',
            'isHomepage' => 'nullable|boolean',
            'show_in_calendar' => 'nullable|boolean',
            'calendar_year' => 'nullable|integer|min:2020|max:2100',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        // populate legacy fields for backward compatibility
        $validated['title'] = $validated['title_en'];
        $validated['msg'] = $validated['msg_en'] ?? ($validated['msg'] ?? null);
        $validated['show_in_calendar'] = (bool) $request->input('show_in_calendar', 0);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->hasFile('eventImage')) {
            $path = $request->file('eventImage')->store('events', 'public');
            $validated['eventImage'] = $path;
        }

        Event::create($validated);
        Cache::forget('seo.sitemap.xml');
        Cache::forget('seo.llms.txt');

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        $categories = EventCategory::where('isActive', 1)->orderBy('categoryName')->get();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:event_categories,id',
            'iconName' => 'nullable|string|max:255',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'eventDate' => 'nullable|date',
            'date_text_bn' => 'nullable|string|max:255',
            'date_text_en' => 'nullable|string|max:255',
            'msg' => 'nullable|string',
            'msg_bn' => 'nullable|string',
            'msg_en' => 'nullable|string',
            'eventImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'isActive' => 'nullable|boolean',
            'isHomepage' => 'nullable|boolean',
            'show_in_calendar' => 'nullable|boolean',
            'calendar_year' => 'nullable|integer|min:2020|max:2100',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        // populate legacy fields for backward compatibility
        $validated['title'] = $validated['title_en'];
        $validated['msg'] = $validated['msg_en'] ?? ($validated['msg'] ?? null);
        $validated['show_in_calendar'] = (bool) $request->input('show_in_calendar', 0);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->hasFile('eventImage')) {
            if ($event->eventImage && Storage::disk('public')->exists($event->eventImage)) {
                Storage::disk('public')->delete($event->eventImage);
            }
            $path = $request->file('eventImage')->store('events', 'public');
            $validated['eventImage'] = $path;
        }

        $event->update($validated);
        Cache::forget('seo.sitemap.xml');
        Cache::forget('seo.llms.txt');

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->eventImage && Storage::disk('public')->exists($event->eventImage)) {
            Storage::disk('public')->delete($event->eventImage);
        }

        $event->delete();
        Cache::forget('seo.sitemap.xml');
        Cache::forget('seo.llms.txt');

        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }
}
