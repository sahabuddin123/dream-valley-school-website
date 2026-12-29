<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\CareerJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobApplicationController extends Controller
{
    /**
     * Store a new job application (frontend)
     */
    public function store(Request $request)
    {
        $rules = [
            'career_job_id' => 'required|exists:career_jobs,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'cover_letter' => 'required|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120', // 5MB max
        ];
        $messages = [];
        if (isTurnstileEnabled()) {
            $rules['cf-turnstile-response'] = 'required|string';
            $messages['cf-turnstile-response.required'] = 'Please complete the Cloudflare security check.';
        }

        $request->validate($rules, $messages);

        if (isTurnstileEnabled() && ! verifyTurnstileToken($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withErrors([
                'cf-turnstile-response' => 'Cloudflare Turnstile verification failed. Please try again.',
            ])->withInput();
        }

        $job = CareerJob::findOrFail($request->career_job_id);

        // Check if application deadline has passed
        if($job->deadline && $job->deadline->isPast()) {
            return redirect()->back()->with('error', 'Application deadline has passed.');
        }

        // Check if already applied
        $existingApp = JobApplication::where('career_job_id', $job->id)
            ->where('email', $request->email)
            ->first();

        if($existingApp) {
            return redirect()->back()->with('error', 'You have already applied for this job.');
        }

        // Store resume file
        $resumePath = null;
        if($request->hasFile('resume')) {
            $file = $request->file('resume');
            $safeName = Str::slug($request->name) ?: 'applicant';
            $ext = strtolower($file->extension() ?: 'pdf');
            $filename = time() . '_' . $safeName . '_' . Str::random(6) . '.' . $ext;
            $resumePath = $file->storeAs('uploads/resumes', $filename, 'public');
        }

        // Create application
        JobApplication::create([
            'career_job_id' => $job->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'cover_letter' => $request->cover_letter,
            'resume' => basename($resumePath),
            'status' => 'pending',
        ]);

        // Server-side Meta Conversions API + deduplicated browser SubmitApplication event
        $eventId = 'job_' . Str::uuid()->toString();
        $customData = [
            'content_name' => $job->title,
            'content_category' => 'Career Application',
        ];
        app(\App\Services\MetaConversionsApiService::class)->sendEvent(
            'SubmitApplication',
            $request,
            [
                'email' => $request->email,
                'phone' => $request->phone,
                'first_name' => $request->name,
            ],
            $customData,
            $eventId
        );

        return redirect()->back()->with([
            'success' => 'Your application has been submitted successfully. We will review it and contact you soon.',
            'tracking_conversion_event' => [
                'event_name' => 'SubmitApplication',
                'event_id' => $eventId,
                'custom_data' => $customData,
            ],
        ]);
    }
}
