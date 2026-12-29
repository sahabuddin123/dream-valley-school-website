<?php

namespace App\Http\Controllers\Admin;

use App\Models\JobApplication;
use App\Models\CareerJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\InterviewScheduled;

class JobApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:superadmin,admin']);
    }

    /**
     * Display all applications (paginated)
     */
    public function index(Request $request)
    {
        $query = JobApplication::with('careerJob');

        // Filter by status if provided
        if($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by job if provided
        if($request->job_id) {
            $query->where('career_job_id', $request->job_id);
        }

        $applications = $query->orderByDesc('created_at')->paginate(20);
        $jobs = CareerJob::all();
        $statuses = ['pending', 'shortlisted', 'rejected', 'interview_scheduled'];

        return view('admin.job-applications.index', compact('applications', 'jobs', 'statuses'));
    }

    /**
     * Show single application with options to approve/reject/schedule
     */
    public function show(JobApplication $jobApplication)
    {
        $jobApplication->load('careerJob');
        return view('admin.job-applications.show', compact('jobApplication'));
    }

    /**
     * Download applicant resume
     */
    public function downloadResume(JobApplication $jobApplication)
    {
        if (! $jobApplication->resume) {
            return redirect()->back()->with('error', 'No resume available for download.');
        }

        $safeFile = basename((string) $jobApplication->resume);
        if ($safeFile === '' || str_contains($safeFile, '..')) {
            abort(403, 'Invalid resume path.');
        }

        $path = 'uploads/resumes/' . $safeFile;
        if (! Storage::disk('public')->exists($path)) {
            return redirect()->back()->with('error', 'Resume file not found.');
        }

        $stream = Storage::disk('public')->readStream($path);
        if (! $stream) {
            return redirect()->back()->with('error', 'Could not open resume file.');
        }

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Content-Disposition' => 'attachment; filename="' . str_replace(['"', "\r", "\n"], '', $safeFile) . '"',
        ]);
    }

    /**
     * Shortlist/approve an application
     */
    public function approve(JobApplication $jobApplication)
    {
        $jobApplication->update(['status' => 'shortlisted']);
        return redirect()->back()->with('success', 'Application shortlisted successfully.');
    }

    /**
     * Reject an application
     */
    public function reject(Request $request, JobApplication $jobApplication)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string',
        ]);

        $jobApplication->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Application rejected.');
    }

    /**
     * Schedule interview for applicant
     */
    public function scheduleInterview(Request $request, JobApplication $jobApplication)
    {
        $request->validate([
            'interview_date' => 'required|date|after:today',
            'interview_location' => 'nullable|string|max:255',
            'interview_notes' => 'nullable|string',
        ]);

        $jobApplication->update([
            'status' => 'interview_scheduled',
            'interview_date' => $request->interview_date,
        ]);

        // Send interview notification email to the applicant (best-effort)
        try {
            // Queue the mailable so it is handled by the queue worker
            Mail::to($jobApplication->email)
                ->queue(new InterviewScheduled($jobApplication, $request->interview_location ?? null, $request->interview_notes ?? null));
        } catch (\Exception $e) {
            // Log or ignore - we still want to continue
            Log::error('Failed to send interview notification: ' . $e->getMessage());
            return redirect()->back()->with('success', 'Interview scheduled successfully. (Email notification failed to send)');
        }

        return redirect()->back()->with('success', 'Interview scheduled successfully. Notification sent to applicant.');
    }

    /**
     * Delete an application
     */
    public function destroy(JobApplication $jobApplication)
    {
        if ($jobApplication->resume) {
            $safeFile = basename((string) $jobApplication->resume);
            if ($safeFile !== '' && ! str_contains($safeFile, '..')) {
                $path = 'uploads/resumes/' . $safeFile;
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }
        $jobApplication->delete();
        return redirect()->back()->with('success', 'Application deleted.');
    }
}
