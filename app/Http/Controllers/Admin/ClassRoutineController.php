<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoutine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClassRoutineController extends Controller
{
    public function index()
    {
        $routines = ClassRoutine::latest()->paginate(15);
        return view('admin.class-routines.index', compact('routines'));
    }

    public function create()
    {
        return view('admin.class-routines.form', ['routine' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'title_bn' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'excerpt_bn' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'content_bn' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext = strtolower($file->extension() ?: 'pdf');
            $base = \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'routine';
            $filename = time() . '_' . $base . '.' . $ext;
            $validated['file_path'] = $file->storeAs('class-routines', $filename, 'public');
            $validated['file_original_name'] = basename($file->getClientOriginalName());
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        ClassRoutine::create($validated);

        return redirect()->route('admin.class-routines.index')->with('success', 'Class routine created successfully.');
    }

    public function edit(ClassRoutine $class_routine)
    {
        return view('admin.class-routines.form', ['routine' => $class_routine]);
    }

    public function update(Request $request, ClassRoutine $class_routine)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'title_bn' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'excerpt_bn' => 'nullable|string',
            'content' => 'nullable|string',
            'content_en' => 'nullable|string',
            'content_bn' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'remove_file' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->has('remove_file') && $request->boolean('remove_file')) {
            $class_routine->deleteFile();
            $validated['file_path'] = null;
            $validated['file_original_name'] = null;
        }

        if ($request->hasFile('file')) {
            $class_routine->deleteFile();
            $file = $request->file('file');
            $ext = strtolower($file->extension() ?: 'pdf');
            $base = \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'routine';
            $filename = time() . '_' . $base . '.' . $ext;
            $validated['file_path'] = $file->storeAs('class-routines', $filename, 'public');
            $validated['file_original_name'] = basename($file->getClientOriginalName());
        }

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $class_routine->update($validated);

        return redirect()->route('admin.class-routines.index')->with('success', 'Class routine updated successfully.');
    }

    public function destroy(ClassRoutine $class_routine)
    {
        $class_routine->deleteFile();
        $class_routine->delete();

        return redirect()->route('admin.class-routines.index')->with('success', 'Class routine deleted successfully.');
    }
}
