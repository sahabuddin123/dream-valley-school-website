<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admission;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\AdmissionStatusChanged;

class AdmissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:superadmin,admin']);
    }

    public function index(Request $request)
    {
        $q = $request->get('reference_number');

        $query = Admission::orderByDesc('created_at');

        if ($q) {
            $query->where('reference_number', $q);
        }

        $admissions = $query->paginate(25)->withQueryString();
        return view('admin.admissions.index', compact('admissions'));
    }

    public function show(Admission $admission)
    {
        return view('admin.admissions.show', compact('admission'));
    }

    public function destroy(Admission $admission)
    {
        // delete uploaded files
        if ($admission->student_photo && Storage::disk('public')->exists('uploads/admissions/' . $admission->student_photo)) {
            Storage::disk('public')->delete('uploads/admissions/' . $admission->student_photo);
        }
        if ($admission->guardian_photo && Storage::disk('public')->exists('uploads/admissions/' . $admission->guardian_photo)) {
            Storage::disk('public')->delete('uploads/admissions/' . $admission->guardian_photo);
        }
        if ($admission->documents && is_array($admission->documents)) {
            foreach ($admission->documents as $doc) {
                if (Storage::disk('public')->exists('uploads/admissions/' . $doc)) {
                    Storage::disk('public')->delete('uploads/admissions/' . $doc);
                }
            }
        }

        $admission->delete();
        return redirect()->route('admin.admissions.index')->with('success', 'Admission deleted.');
    }

    public function accept(Request $request, Admission $admission)
    {
        $admission->update(['status' => 'accepted']);
        try {
            $to = $admission->student_email ?: $admission->guardian_email;
            Mail::to($to)->queue(new AdmissionStatusChanged($admission, 'accepted'));
        } catch (\Exception $e) {
            Log::error('Admission accept email failed: ' . $e->getMessage());
            return redirect()->back()->with('success', 'Admission accepted. (Email failed)');
        }

        return redirect()->back()->with('success', 'Admission accepted and applicant notified.');
    }

    public function reject(Request $request, Admission $admission)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string',
        ]);

        $reason = $request->rejection_reason ?? null;
        $admission->update(['status' => 'rejected']);
        try {
            $to = $admission->student_email ?: $admission->guardian_email;
            Mail::to($to)->queue(new AdmissionStatusChanged($admission, 'rejected', $reason));
        } catch (\Exception $e) {
            Log::error('Admission reject email failed: ' . $e->getMessage());
            return redirect()->back()->with('success', 'Admission rejected. (Email failed)');
        }

        return redirect()->back()->with('success', 'Admission rejected and applicant notified.');
    }

    public function downloadFile(Admission $admission, $file)
    {
        $safeFile = basename((string) $file);
        if ($safeFile === '' || $safeFile !== (string) $file || str_contains($safeFile, '..')) {
            abort(403, 'Invalid file path');
        }

        // Ensure the requested file actually belongs to this admission record
        $allowed = array_filter(array_merge(
            [$admission->student_photo, $admission->guardian_photo],
            is_array($admission->documents) ? $admission->documents : []
        ));
        if (! in_array($safeFile, $allowed, true)) {
            abort(404, 'File not found');
        }

        $path = 'uploads/admissions/' . $safeFile;
        if (! Storage::disk('public')->exists($path)) {
            return redirect()->back()->with('error', 'File not found');
        }
        $stream = Storage::disk('public')->readStream($path);
        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) fclose($stream);
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
            'Content-Disposition' => 'attachment; filename="' . $safeFile . '"',
        ]);
    }

    /**
     * Serve admission photo inline to authenticated admins (since /storage/uploads/admissions/ is blocked directly)
     */
    public function viewFile(Admission $admission, $file)
    {
        $safeFile = basename((string) $file);
        if ($safeFile === '' || $safeFile !== (string) $file || str_contains($safeFile, '..')) {
            abort(403, 'Invalid file path');
        }

        $allowed = array_filter([$admission->student_photo, $admission->guardian_photo]);
        if (! in_array($safeFile, $allowed, true)) {
            abort(404);
        }

        $path = 'uploads/admissions/' . $safeFile;
        if (! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);
        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
            abort(403);
        }

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function generatePdf(Admission $admission)
    {
        $studentPhotoUrl = $admission->student_photo
            ? route('admin.admissions.file', [$admission, basename($admission->student_photo)])
            : null;
        $guardianPhotoUrl = $admission->guardian_photo
            ? route('admin.admissions.file', [$admission, basename($admission->guardian_photo)])
            : null;

        return view('admin.admissions.pdf', compact('admission', 'studentPhotoUrl', 'guardianPhotoUrl'));
    }

    public function edit(Admission $admission)
    {
        return view('admin.admissions.edit', compact('admission'));
    }

    public function update(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'student_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'guardian_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'class' => 'nullable|string|max:50',
            'section' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:50',
            'admission_date' => 'nullable|date',
            'first_name' => 'nullable|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'full_name_bn' => 'nullable|string|max:200',
            'gender' => 'nullable|string|max:50',
            'birthday' => 'nullable|date',
            'blood_group' => 'nullable|string|max:10',
            'mother_tongue' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'caste' => 'nullable|string|max:100',
            'student_mobile' => 'nullable|string|max:20',
            'student_email' => 'nullable|email|max:100',
            'present_address' => 'nullable|string|max:500',
            'permanent_address' => 'nullable|string|max:500',
            'birth_registration_no' => 'nullable|string|max:100',
            'national_id' => 'nullable|string|max:100',
            'previous_school_name' => 'nullable|string|max:200',
            'previous_school_qualification' => 'nullable|string|max:100',
            'previous_school_remarks' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:100',
            'guardian_relation' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',
            'occupation' => 'nullable|string|max:100',
            'income' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:100',
            'guardian_email' => 'nullable|email|max:100',
            'guardian_mobile' => 'nullable|string|max:20',
            'guardian_address' => 'nullable|string|max:500',

        ]);

        // Handle file uploads
        if ($request->hasFile('student_photo')) {
            // Delete old photo if exists
            if ($admission->student_photo && Storage::disk('public')->exists('uploads/admissions/' . $admission->student_photo)) {
                Storage::disk('public')->delete('uploads/admissions/' . $admission->student_photo);
            }
            // Store new photo
            $file = $request->file('student_photo');
            $filename = 'student_' . $admission->id . '_' . time() . '.' . strtolower($file->extension() ?: 'jpg');
            $file->storeAs('uploads/admissions', $filename, 'public');
            $validated['student_photo'] = $filename;
        }

        if ($request->hasFile('guardian_photo')) {
            // Delete old photo if exists
            if ($admission->guardian_photo && Storage::disk('public')->exists('uploads/admissions/' . $admission->guardian_photo)) {
                Storage::disk('public')->delete('uploads/admissions/' . $admission->guardian_photo);
            }
            // Store new photo
            $file = $request->file('guardian_photo');
            $filename = 'guardian_' . $admission->id . '_' . time() . '.' . strtolower($file->extension() ?: 'jpg');
            $file->storeAs('uploads/admissions', $filename, 'public');
            $validated['guardian_photo'] = $filename;
        }

        $admission->update($validated);
        return redirect()->route('admin.admissions.show', $admission)->with('success', 'Admission updated successfully.');
    }
}
