@extends('frontend.app')

@section('title', $job->title . ' - ক্যারিয়ার - ড্রিম ভ্যালি স্কুল')
@section('meta_description', \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($job->description ?? $job->title))), 160, ''))
@php
    $jobSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'JobPosting',
        'title' => $job->title,
        'description' => trim(strip_tags((string) ($job->description ?? $job->title))),
        'datePosted' => optional($job->created_at)->toDateString(),
        'hiringOrganization' => [
            '@type' => 'EducationalOrganization',
            'name' => 'Dream Valley School',
            'sameAs' => url('/'),
        ],
        'jobLocation' => [
            '@type' => 'Place',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Subarnachar',
                'addressRegion' => 'Noakhali',
                'addressCountry' => 'BD',
            ],
        ],
    ];
    if (!empty($job->deadline)) {
        $jobSchema['validThrough'] = \Carbon\Carbon::parse($job->deadline)->toAtomString();
    }
@endphp
@section('json_ld')
<script type="application/ld+json">{!! json_encode($jobSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('content')
<style>
    .job-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 0;
        margin-bottom: 40px;
    }
    .job-details-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }
    .application-form {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .form-section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        border-bottom: 2px solid #007bff;
        padding-bottom: 10px;
    }
    .file-upload-area {
        border: 2px dashed #007bff;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .file-upload-area:hover {
        background: #f0f7ff;
        border-color: #0056b3;
    }
    .file-upload-area.dragging {
        background: #e7f3ff;
        border-color: #0056b3;
    }
    .requirement-item {
        padding: 10px 0;
        border-bottom: 1px solid #e0e0e0;
    }
    .requirement-item:last-child {
        border-bottom: none;
    }
    .requirement-item::before {
        content: "✓";
        color: #28a745;
        font-weight: bold;
        margin-right: 10px;
    }
</style>
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    {{-- <a href="{{ route('career') }}" class="text-white-50 text-decoration-none mb-2">← Back to Careers</a> --}}
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">{{ $job->title }}</h1>
                    <p>{{ $job->job_type }} | Salary: {{ $job->salary_range ?? 'Negotiable' }}</p>

                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Shape -->
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="#3D2316" fill-opacity="1"
                d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z">
            </path>
        </svg>
    </div>


<div class="container my-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Job Details -->
        <div class="col-lg-8 mb-4">
            <!-- Job Description -->
            <div class="job-details-section">
                <h4>Job Description</h4>
                <div>{!! sanitizeRichHtml($job->description) !!}</div>
            </div>

            <!-- Requirements -->
            <div class="job-details-section">
                <h4>Requirements</h4>
                <div>
                    @foreach(explode("\n", (string) $job->requirements) as $requirement)
                        @if(trim($requirement))
                            <div>{!! sanitizeRichHtml(trim($requirement)) !!}</div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Job Info -->
            <div class="job-details-section">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Job Type:</strong> {{ $job->job_type }}
                    </div>
                    <div class="col-md-6">
                        <strong>Posted On:</strong> {{ $job->created_at->format('M d, Y') }}
                    </div>
                </div>
                @if($job->deadline)
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <strong>Application Deadline:</strong>
                            <span class="{{ $job->deadline->isPast() ? 'text-danger' : '' }}">
                                {{ $job->deadline->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Application Form -->
        <div class="col-lg-4">
            @if($job->deadline && !$job->deadline->isPast())
                <div class="application-form">
                    <h4 class="mb-4">Apply Now</h4>

                    <form action="{{ route('job-applications.store') }}" method="POST" enctype="multipart/form-data" id="applicationForm">
                        @csrf
                        <input type="hidden" name="career_job_id" value="{{ $job->id }}">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required 
                                   value="{{ old('name') }}" placeholder="Your full name">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required 
                                   value="{{ old('email') }}" placeholder="your@email.com">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" required 
                                   value="{{ old('phone') }}" placeholder="+1234567890">
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Cover Letter -->
                        <div class="mb-3">
                            <label class="form-label">Cover Letter <span class="text-danger">*</span></label>
                            <textarea name="cover_letter" class="form-control" rows="4" required 
                                      placeholder="Tell us why you're interested in this position...">{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Resume Upload -->
                        <div class="mb-3">
                            <label class="form-label">Resume (PDF/DOC/DOCX) <span class="text-danger">*</span></label>
                            <div class="file-upload-area" id="resumeDropZone">
                                <input type="file" name="resume" id="resumeInput" class="d-none" accept=".pdf,.doc,.docx" required>
                                <div id="uploadPrompt">
                                    <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color: #007bff;"></i>
                                    <p class="mb-1"><strong>Drop your resume here</strong></p>
                                    <p class="text-muted small">or click to browse (Max 5MB)</p>
                                </div>
                                <div id="uploadSuccess" class="d-none">
                                    <i class="fas fa-check-circle fa-2x mb-2" style="color: #28a745;"></i>
                                    <p id="fileName" class="text-success"></p>
                                </div>
                            </div>
                            @error('resume')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @include('partials.turnstile')

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 mb-2" id="submitBtn">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>

                        <small class="text-muted d-block text-center">
                            By submitting this form, you agree to our terms and conditions.
                        </small>
                    </form>
                </div>
            @else
                <div class="alert alert-danger">
                    <h5>Application Closed</h5>
                    <p>The application deadline for this position has passed. Please check back for other opportunities.</p>
                    <a href="{{ route('career') }}" class="btn btn-secondary btn-sm mt-3">View Other Jobs</a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    // File upload drag & drop
    const resumeDropZone = document.getElementById('resumeDropZone');
    const resumeInput = document.getElementById('resumeInput');
    const uploadPrompt = document.getElementById('uploadPrompt');
    const uploadSuccess = document.getElementById('uploadSuccess');
    const fileNameSpan = document.getElementById('fileName');

    resumeDropZone.addEventListener('click', () => resumeInput.click());

    resumeDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        resumeDropZone.classList.add('dragging');
    });

    resumeDropZone.addEventListener('dragleave', () => {
        resumeDropZone.classList.remove('dragging');
    });

    resumeDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        resumeDropZone.classList.remove('dragging');
        const files = e.dataTransfer.files;
        if(files.length > 0) {
            resumeInput.files = files;
            updateFileDisplay();
        }
    });

    resumeInput.addEventListener('change', updateFileDisplay);

    function updateFileDisplay() {
        if(resumeInput.files.length > 0) {
            const fileName = resumeInput.files[0].name;
            const fileSize = (resumeInput.files[0].size / 1024 / 1024).toFixed(2);
            
            uploadPrompt.classList.add('d-none');
            uploadSuccess.classList.remove('d-none');
            fileNameSpan.textContent = `${fileName} (${fileSize}MB)`;
        } else {
            uploadPrompt.classList.remove('d-none');
            uploadSuccess.classList.add('d-none');
        }
    }

    // Form submission feedback
    document.getElementById('applicationForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    });
</script>

{{-- @include('partials.frontend.visitor-tracker', [
    'stats' => $stats,
    'recentVisitors' => $recentVisitors ?? []
]) --}}
@endsection
