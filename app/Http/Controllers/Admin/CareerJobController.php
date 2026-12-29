<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerJob;
use Illuminate\Http\Request;

class CareerJobController extends Controller
{
    public function index()
    {
        $jobs = CareerJob::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.career-jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.career-jobs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary_range' => 'nullable|string|max:255',
            'job_type' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        CareerJob::create($validated);

        return redirect()->route('admin.career-jobs.index')->with('success', 'Job posting created successfully.');
    }

    public function edit(CareerJob $careerJob)
    {
        return view('admin.career-jobs.edit', compact('careerJob'));
    }

    public function update(Request $request, CareerJob $careerJob)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary_range' => 'nullable|string|max:255',
            'job_type' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $careerJob->update($validated);

        return redirect()->route('admin.career-jobs.index')->with('success', 'Job posting updated successfully.');
    }

    public function show(CareerJob $careerJob)
    {
        $applications = $careerJob->applications()->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.career-jobs.show', compact('careerJob', 'applications'));
    }

    public function destroy(CareerJob $careerJob)
    {
        $careerJob->delete();
        return redirect()->route('admin.career-jobs.index')->with('success', 'Job posting deleted successfully.');
    }
}
