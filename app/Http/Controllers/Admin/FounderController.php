<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Founder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FounderController extends Controller
{
    /**
     * Display a listing of founders.
     */
    public function index()
    {
        $founders = Founder::orderBy('position')->paginate(15);
        return view('admin.founders.index', compact('founders'));
    }

    /**
     * Show the form for creating a new founder.
     */
    public function create()
    {
        return view('admin.founders.create');
    }

    /**
     * Store a newly created founder in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'designation_bn' => 'required|string|max:255',
            'designation_en' => 'required|string|max:255',
            'position' => 'required|integer|min:1',
            'msg_bn' => 'required|string',
            'msg_en' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'isActive' => 'nullable|boolean',
        ]);

        $validated['name'] = $validated['name_en'];
        $validated['title'] = $validated['title_en'];
        $validated['designation'] = $validated['designation_en'];

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('founders', 'public');
            $validated['image'] = $imagePath;
        }

        // Keep legacy 'msg' column populated for backward-compatibility (set to English message)
        $validated['msg'] = $validated['msg_en'] ?? '';
        Founder::create($validated);

        return redirect()->route('admin.founders.index')
            ->with('success', 'Founder created successfully.');
    }

    /**
     * Show the form for editing the specified founder.
     */
    public function edit(Founder $founder)
    {
        return view('admin.founders.edit', compact('founder'));
    }

    /**
     * Update the specified founder in storage.
     */
    public function update(Request $request, Founder $founder)
    {
        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'designation_bn' => 'required|string|max:255',
            'designation_en' => 'required|string|max:255',
            'position' => 'required|integer|min:1',
            'msg_bn' => 'required|string',
            'msg_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'isActive' => 'nullable|boolean',
        ]);

        $validated['name'] = $validated['name_en'];
        $validated['title'] = $validated['title_en'];
        $validated['designation'] = $validated['designation_en'];

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($founder->image && Storage::disk('public')->exists($founder->image)) {
                Storage::disk('public')->delete($founder->image);
            }
            
            $imagePath = $request->file('image')->store('founders', 'public');
            $validated['image'] = $imagePath;
        }

        // Populate legacy 'msg' for compatibility
        $validated['msg'] = $validated['msg_en'] ?? $founder->msg;
        $founder->update($validated);

        return redirect()->route('admin.founders.index')
            ->with('success', 'Founder updated successfully.');
    }

    /**
     * Remove the specified founder from storage.
     */
    public function destroy(Founder $founder)
    {
        // Delete image from storage
        if ($founder->image && Storage::disk('public')->exists($founder->image)) {
            Storage::disk('public')->delete($founder->image);
        }

        $founder->delete();

        return redirect()->route('admin.founders.index')
            ->with('success', 'Founder deleted successfully.');
    }
}
