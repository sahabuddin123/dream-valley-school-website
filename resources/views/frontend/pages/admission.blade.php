@extends('frontend.app')

@section('title', 'অনলাইন ভর্তি')

@section('content')
{{-- @section('page_header_title', 'Online Admission')
@section('page_header_subtitle', 'To apply online for admission, you need to fill up the form')
@section('page_header_icon', 'fa-solid fa-file') --}}
 <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">অনলাইন ভর্তি (স্কুল)</h1>

                    <p class="page-header-subtitle aos-init aos-animate" data-aos="fade-right" data-aos-delay="100">
                        To apply online for admission, you need to fill up the form
                    </p>
                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fa-solid fa-file"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave Shape -->
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70"
            preserveAspectRatio="none">
            <path fill="#3D2316" fill-opacity="1"
                d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z">
            </path>
        </svg>
    </div>
{{-- @include('frontend.partials.pageheader', ['title' => $phTitle, 'subtitle' => $phSubtitle, 'icon' => $phIcon]) --}}
    <div class="container my-5">
        <div class="card px-5 pt-3">
        <div class="row mb-4">
            <div class="col text-end">
                <button class="btn text-light" style="background: var(--primary-color)" data-bs-toggle="modal" data-bs-target="#checkStatusModal">
                Check Admission Status
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('reference_number'))
            <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>Reference Number:</strong> {{ session('reference_number') }} — please save this for future status checks.
                </div>
                @if (session('download_url'))
                    <a href="{{ session('download_url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success">
                        ⬇️ Download Application
                    </a>
                @endif
            </div>
        @endif

        <form action="{{ route('admission.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Academic Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Class</label>
                            @php
                                $classes = json_decode(setting('options_classes', json_encode(config('settings.classes'))), true) ?: config('settings.classes');
                                $selClass = old('class');
                            @endphp
                            <select name="class" class="form-control" required>
                                <option value="">-- Select Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c }}" {{ $selClass === $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Section</label>
                            @php
                                $sections = json_decode(setting('options_sections', json_encode(config('settings.sections'))), true) ?: config('settings.sections');
                                $selSection = old('section');
                            @endphp
                            <select name="section" class="form-control" required>
                                <option value="">-- Select Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s }}" {{ $selSection === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Admission Date</label>
                            <input type="date" name="admission_date" class="form-control"
                                value="{{ old('admission_date', date('Y-m-d')) }}" disabled>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Student Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">First Name</label>
                            <input name="first_name" class="form-control form-control-lg" value="{{ old('first_name') }}"
                                placeholder="Given name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Last Name</label>
                            <input name="last_name" class="form-control form-control-lg" value="{{ old('last_name') }}"
                                placeholder="Family name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Full Name (Bangla)</label>
                            <input name="full_name_bn" class="form-control" value="{{ old('full_name_bn') }}"
                                placeholder="পূর্ণ নাম (বাংলা)">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <option value="General">General</option>
                                <option value="Minority">Minority</option>
                                <option value="Tribal">Tribal</option>
                                <option value="OBC">OBC</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Birthday</label>
                            <input type="date" name="birthday" class="form-control" value="{{ old('birthday') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Blood Group <span class="text-danger">*</span></label>
                            <select name="blood_group" class="form-control" required>
                                <option value="">-- Select Blood Group --</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Student Mobile</label>
                            <input name="student_mobile" class="form-control" value="{{ old('student_mobile') }}"
                                placeholder="01XXXXXXXXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Email</label>
                            <input name="student_email" class="form-control" value="{{ old('student_email') }}"
                                placeholder="email@example.com">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mother Tongue</label>
                            <input name="mother_tongue" class="form-control" value="{{ old('mother_tongue') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Religion</label>
                            <select name="religion" class="form-control">
                                @php $selReligion = old('religion'); @endphp
                                <option value="">-- Select Religion --</option>
                                <option value="Islam" {{ $selReligion === 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Hindu" {{ $selReligion === 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Christian" {{ $selReligion === 'Christian' ? 'selected' : '' }}>Christian</option>
                                <option value="Buddhist" {{ $selReligion === 'Buddhist' ? 'selected' : '' }}>Buddhist</option>
                                <option value="Other" {{ $selReligion === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Caste</label>
                            <select name="caste" class="form-control">
                                @php $selCaste = old('caste'); @endphp
                                <option value="">-- Select Caste --</option>
                                <option value="General" {{ $selCaste === 'General' ? 'selected' : '' }}>General</option>
                                <option value="OBC" {{ $selCaste === 'OBC' ? 'selected' : '' }}>OBC</option>
                                <option value="SC" {{ $selCaste === 'SC' ? 'selected' : '' }}>SC</option>
                                <option value="ST" {{ $selCaste === 'ST' ? 'selected' : '' }}>ST</option>
                                <option value="Other" {{ $selCaste === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Present Address</label>
                            <textarea name="present_address" class="form-control">{{ old('present_address') }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Permanent Address</label>
                            <textarea name="permanent_address" class="form-control">{{ old('permanent_address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Identity Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Birth Registration Number</label>
                            <input name="birth_registration_no" class="form-control"
                                value="{{ old('birth_registration_no') }}" placeholder="e.g., 123456789">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">National ID / NID</label>
                            <input name="national_id" class="form-control" value="{{ old('national_id') }}"
                                placeholder="e.g., 12345678901234567">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Previous School Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">School Name</label>
                            <input name="previous_school_name" class="form-control"
                                value="{{ old('previous_school_name') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Qualification</label>
                            <input name="previous_school_qualification" class="form-control"
                                value="{{ old('previous_school_qualification') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="previous_school_remarks" class="form-control">{{ old('previous_school_remarks') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Guardian Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Guardian Name</label>
                            <input name="guardian_name" class="form-control" value="{{ old('guardian_name') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Relation</label>
                            <input name="guardian_relation" class="form-control" value="{{ old('guardian_relation') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Father Name</label>
                            <input name="father_name" class="form-control" value="{{ old('father_name') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mother Name</label>
                            <input name="mother_name" class="form-control" value="{{ old('mother_name') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Occupation</label>
                            <input name="occupation" class="form-control" value="{{ old('occupation') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Income</label>
                            <input name="income" class="form-control" value="{{ old('income') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Education</label>
                            <input name="education" class="form-control" value="{{ old('education') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Guardian Email</label>
                            <input name="guardian_email" class="form-control" value="{{ old('guardian_email') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Guardian Mobile</label>
                            <input name="guardian_mobile" class="form-control" value="{{ old('guardian_mobile') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Guardian Address</label>
                            <textarea name="guardian_address" class="form-control">{{ old('guardian_address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Photos & Documents</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Student Photo</label>
                            <input type="file" name="student_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Guardian Photo</label>
                            <input type="file" name="guardian_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Upload Documents (multiple)</label>
                            <input type="file" name="documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" multiple>
                        </div>
                    </div>
                </div>
            </div>

            @include('partials.turnstile')

            <div class="d-flex justify-content-start mb-5">
                <button class="btn btn-lg text-light" style="background:var(--primary-color);">Submit Application</button>
            </div>
        </form>
    </div>
</div>
    <!-- Check Status Modal -->
    <div class="modal fade" id="checkStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Check Admission Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reference Number (Application ID)</label>
                        <input type="text" id="referenceNumber" class="form-control"
                            placeholder="e.g., DVS-2026-XXXXXXXX" maxlength="40">
                    </div>
                    <div id="statusResult" style="display:none;">
                        <div class="card mt-3">
                            <div class="card-body">
                                <h6><strong>Name:</strong> <span id="resultName"></span></h6>
                                <h6><strong>Class:</strong> <span id="resultClass"></span></h6>
                                <h6><strong>Applied On:</strong> <span id="resultDate"></span></h6>
                                <h6 class="mt-2"><strong>Status:</strong> <span id="resultStatus"></span></h6>
                                <div class="mt-3">
                                    <a id="downloadApplicationBtn" class="btn btn-outline-primary" href="#"
                                        target="_blank" style="display:none;">⬇️ Download Application</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="errorMessage" class="alert alert-danger mt-3" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="checkAdmissionStatus()">Check Now</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkAdmissionStatus() {
            const refNum = document.getElementById('referenceNumber').value;
            const statusResult = document.getElementById('statusResult');
            const errorMessage = document.getElementById('errorMessage');

            if (!refNum) {
                errorMessage.textContent = 'Please enter a reference number';
                errorMessage.style.display = 'block';
                statusResult.style.display = 'none';
                return;
            }

            fetch('{{ route('admission.check-status') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        reference_number: refNum
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        errorMessage.textContent = data.error;
                        errorMessage.style.display = 'block';
                        statusResult.style.display = 'none';
                    } else {
                        document.getElementById('resultName').textContent = data.name;
                        document.getElementById('resultClass').textContent = data.class;
                        document.getElementById('resultDate').textContent = data.applied_on;
                        const statusEl = document.getElementById('resultStatus');
                        statusEl.textContent = '';
                        const badge = document.createElement('span');
                        const statusMap = {
                            'Submitted': 'bg-warning',
                            'Reviewed': 'bg-info',
                            'Accepted': 'bg-success',
                            'Rejected': 'bg-danger'
                        };
                        badge.className = 'badge ' + (statusMap[data.status] || 'bg-secondary');
                        badge.textContent = data.status || 'Unknown';
                        statusEl.appendChild(badge);
                        // Show download button when available
                        const downloadBtn = document.getElementById('downloadApplicationBtn');
                        if (data.download_url) {
                            downloadBtn.href = data.download_url;
                            downloadBtn.style.display = 'inline-block';
                        } else {
                            downloadBtn.style.display = 'none';
                        }
                        statusResult.style.display = 'block';
                        errorMessage.style.display = 'none';
                    }
                })
                .catch(error => {
                    errorMessage.textContent = 'Error checking status. Please try again.';
                    errorMessage.style.display = 'block';
                    statusResult.style.display = 'none';
                });
        }

        // Clear error when typing
        document.getElementById('referenceNumber').addEventListener('input', function() {
            document.getElementById('errorMessage').style.display = 'none';
        });
    </script>
@endsection
