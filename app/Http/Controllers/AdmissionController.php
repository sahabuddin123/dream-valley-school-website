<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;
use Illuminate\Support\Facades\Storage;

class AdmissionController extends Controller
{
    public function showForm()
    {
        return view('frontend.pages.admission');
    }

    public function store(Request $request)
    {
        // Validate and enforce allowed lists when available
        $allowedClasses = json_decode(\App\Models\Setting::get('options_classes', json_encode(config('settings.classes'))), true) ?: config('settings.classes');
        $allowedSections = json_decode(\App\Models\Setting::get('options_sections', json_encode(config('settings.sections'))), true) ?: config('settings.sections');
        $allowedCategories = json_decode(\App\Models\Setting::get('options_categories', json_encode(config('settings.categories'))), true) ?: config('settings.categories');

        $rules = [
            'class' => ['nullable','string','max:255'],
            'section' => ['nullable','string','max:255'],
            'admission_date' => ['nullable','date'],
            'category' => ['nullable','string','max:255'],

            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'full_name_bn' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
            'birthday' => 'nullable|date',
            'blood_group' => 'nullable|string|max:10',
            'student_mobile' => 'nullable|string|max:30',
            'student_email' => 'nullable|email|max:255',
            'mother_tongue' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:255',
            'caste' => 'nullable|string|max:255',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',

            'birth_registration_no' => 'nullable|string|max:255',
            'national_id' => 'nullable|string|max:255',

            'previous_school_name' => 'nullable|string|max:255',
            'previous_school_qualification' => 'nullable|string|max:255',
            'previous_school_remarks' => 'nullable|string',

            'guardian_name' => 'nullable|string|max:255',
            'guardian_relation' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'income' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'guardian_email' => 'nullable|email|max:255',
            'guardian_mobile' => 'nullable|string|max:30',
            'guardian_address' => 'nullable|string',

            'student_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'guardian_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx|max:10240',
        ];

        // apply Rule::in if arrays present
        if (!empty($allowedClasses)) {
            $rules['class'][] = \Illuminate\Validation\Rule::in($allowedClasses);
        }
        if (!empty($allowedSections)) {
            $rules['section'][] = \Illuminate\Validation\Rule::in($allowedSections);
        }
        if (!empty($allowedCategories)) {
            $rules['category'][] = \Illuminate\Validation\Rule::in($allowedCategories);
        }

        $messages = [];
        if (isTurnstileEnabled()) {
            $rules['cf-turnstile-response'] = 'required|string';
            $messages['cf-turnstile-response.required'] = 'Please complete the Cloudflare security check.';
        }

        $data = $request->validate($rules, $messages);

        if (isTurnstileEnabled() && ! verifyTurnstileToken($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withErrors([
                'cf-turnstile-response' => 'Cloudflare Turnstile verification failed. Please try again.',
            ])->withInput();
        }
        unset($data['cf-turnstile-response']);

        // Handle files
        if ($request->hasFile('student_photo')) {
            $file = $request->file('student_photo');
            $ext = strtolower($file->extension() ?: 'jpg');
            $name = time() . '_student.' . $ext;
            $file->storeAs('uploads/admissions', $name, 'public');
            $data['student_photo'] = $name;
        }

        if ($request->hasFile('guardian_photo')) {
            $file = $request->file('guardian_photo');
            $ext = strtolower($file->extension() ?: 'jpg');
            $name = time() . '_guardian.' . $ext;
            $file->storeAs('uploads/admissions', $name, 'public');
            $data['guardian_photo'] = $name;
        }

        $docs = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $f) {
                $ext = strtolower($f->extension() ?: 'pdf');
                $n = time() . '_' . uniqid() . '.' . $ext;
                $f->storeAs('uploads/admissions', $n, 'public');
                $docs[] = $n;
            }
        }
        if (!empty($docs)) {
            $data['documents'] = $docs;
        }

        // generate unique 6-digit reference number (string, padded)
        $generateRef = function () {
            do {
                $ref = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);
            } while (\App\Models\Admission::where('reference_number', $ref)->exists());
            return $ref;
        };

        $data['reference_number'] = $generateRef();

        $admission = Admission::create($data);

        // Server-side Meta Conversions API + deduplicated browser Lead event
        $eventId = 'lead_' . \Illuminate\Support\Str::uuid()->toString();
        $customData = [
            'content_name' => 'Online Admission Application',
            'content_category' => $data['class'] ?? 'Admission',
        ];
        app(\App\Services\MetaConversionsApiService::class)->sendEvent(
            'Lead',
            $request,
            [
                'email' => $data['guardian_email'] ?? $data['student_email'] ?? null,
                'phone' => $data['guardian_mobile'] ?? $data['student_mobile'] ?? null,
                'first_name' => $data['first_name'] ?? $data['guardian_name'] ?? null,
                'last_name' => $data['last_name'] ?? null,
            ],
            $customData,
            $eventId
        );

        return redirect()->back()->with([
            'success' => 'Application submitted successfully.',
            'reference_number' => $data['reference_number'],
            'tracking_conversion_event' => [
                'event_name' => 'Lead',
                'event_id' => $eventId,
                'custom_data' => $customData,
            ],
        ]);
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'reference_number' => 'required|string|exists:admissions,reference_number',
        ]);

        $admission = Admission::where('reference_number', $request->reference_number)->first();
        if (!$admission) {
            return response()->json(['error' => 'Application not found.'], 404);
        }

        return response()->json([
            'found' => true,
            'name' => $admission->first_name . ' ' . $admission->last_name,
            'class' => $admission->class,
            'status' => ucfirst($admission->status),
            'status_badge' => $this->getStatusBadge($admission->status),
            'applied_on' => $admission->created_at->format('M d, Y'),
            'download_url' => route('admission.download', $admission->reference_number),
        ]);
    }

    /**
     * Download printable application form by reference number (frontend)
     */
    public function downloadApplication($reference)
    {
        $admission = Admission::where('reference_number', $reference)->firstOrFail();
        return view('admin.admissions.pdf', compact('admission'));
    }

    private function getStatusBadge($status)
    {
        $badges = [
            'submitted' => '<span class="badge bg-warning">Submitted</span>',
            'reviewed' => '<span class="badge bg-info">Reviewed</span>',
            'accepted' => '<span class="badge bg-success">Accepted</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
        ];
        return $badges[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }
}
