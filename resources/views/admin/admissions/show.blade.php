@extends('admin.layouts.vali')

@section('title', 'Admission #' . $admission->reference_number)

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary btn-sm">← Back</a>
        <div>
            <a href="{{ route('admin.admissions.edit', $admission) }}" class="btn btn-primary btn-sm">✎ Edit</a>
            <a href="{{ route('admin.admissions.pdf', $admission) }}" class="btn btn-info btn-sm" target="_blank">📄 Download PDF</a>
        </div>
    </div>

    <!-- Academic Details -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Academic Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3"><strong>Class:</strong> {{ $admission->class ?? '-' }}</div>
                <div class="col-md-3"><strong>Section:</strong> {{ $admission->section ?? '-' }}</div>
                <div class="col-md-3"><strong>Category:</strong> {{ $admission->category ?? '-' }}</div>
                <div class="col-md-3"><strong>Admission Date:</strong> {{ $admission->admission_date?->format('M d, Y') ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Student Details -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Student Details</h5>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-4"><strong>First Name:</strong> {{ $admission->first_name ?? '-' }}</div>
                <div class="col-md-4"><strong>Last Name:</strong> {{ $admission->last_name ?? '-' }}</div>
                <div class="col-md-4"><strong>Full Name (Bangla):</strong> {{ $admission->full_name_bn ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3"><strong>Gender:</strong> {{ $admission->gender ?? '-' }}</div>
                <div class="col-md-3"><strong>Birthday:</strong> {{ $admission->birthday?->format('M d, Y') ?? '-' }}</div>
                <div class="col-md-3"><strong>Blood Group:</strong> {{ $admission->blood_group ?? '-' }}</div>
                <div class="col-md-3"><strong>Mother Tongue:</strong> {{ $admission->mother_tongue ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-4"><strong>Student Mobile:</strong> {{ $admission->student_mobile ?? '-' }}</div>
                <div class="col-md-4"><strong>Student Email:</strong> {{ $admission->student_email ?? '-' }}</div>
                <div class="col-md-4"><strong>Religion/Caste:</strong> {{ $admission->religion ?? '-' }} / {{ $admission->caste ?? '-' }}</div>
            </div>
            <div class="row">
                <div class="col-md-6"><strong>Present Address:</strong> {{ $admission->present_address ?? '-' }}</div>
                <div class="col-md-6"><strong>Permanent Address:</strong> {{ $admission->permanent_address ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Identity Details -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Identity Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6"><strong>Birth Registration Number:</strong> {{ $admission->birth_registration_no ?? '-' }}</div>
                <div class="col-md-6"><strong>National ID:</strong> {{ $admission->national_id ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Previous School Details -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Previous School Details</h5>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-6"><strong>School Name:</strong> {{ $admission->previous_school_name ?? '-' }}</div>
                <div class="col-md-6"><strong>Qualification:</strong> {{ $admission->previous_school_qualification ?? '-' }}</div>
            </div>
            <div class="row">
                <div class="col-md-12"><strong>Remarks:</strong> {{ $admission->previous_school_remarks ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Guardian Details -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Guardian Details</h5>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-4"><strong>Guardian Name:</strong> {{ $admission->guardian_name ?? '-' }}</div>
                <div class="col-md-4"><strong>Relation:</strong> {{ $admission->guardian_relation ?? '-' }}</div>
                <div class="col-md-4"><strong>Guardian Email:</strong> {{ $admission->guardian_email ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-4"><strong>Father Name:</strong> {{ $admission->father_name ?? '-' }}</div>
                <div class="col-md-4"><strong>Mother Name:</strong> {{ $admission->mother_name ?? '-' }}</div>
                <div class="col-md-4"><strong>Guardian Mobile:</strong> {{ $admission->guardian_mobile ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-4"><strong>Occupation:</strong> {{ $admission->occupation ?? '-' }}</div>
                <div class="col-md-4"><strong>Income:</strong> {{ $admission->income ?? '-' }}</div>
                <div class="col-md-4"><strong>Education:</strong> {{ $admission->education ?? '-' }}</div>
            </div>
            <div class="row">
                <div class="col-md-12"><strong>Guardian Address:</strong> {{ $admission->guardian_address ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Photos & Documents -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Photos & Documents</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h6>Student Photo</h6>
                    @php $studentPhotoUrl = $admission->student_photo ? publicStorageImageUrl('uploads/admissions/' . $admission->student_photo) : null; @endphp
                    @if($studentPhotoUrl)
                        <img src="{{ $studentPhotoUrl }}" class="img-thumbnail img-fluid" alt="student photo">
                    @else
                        <p class="text-muted">No photo uploaded</p>
                    @endif
                </div>
                <div class="col-md-4">
                    <h6>Guardian Photo</h6>
                    @php $guardianPhotoUrl = $admission->guardian_photo ? publicStorageImageUrl('uploads/admissions/' . $admission->guardian_photo) : null; @endphp
                    @if($guardianPhotoUrl)
                        <img src="{{ $guardianPhotoUrl }}" class="img-thumbnail img-fluid" alt="guardian photo">
                    @else
                        <p class="text-muted">No photo uploaded</p>
                    @endif
                </div>
                <div class="col-md-4">
                    <h6>Uploaded Documents</h6>
                    @if($admission->documents && count($admission->documents) > 0)
                        <ul>
                            @foreach($admission->documents as $doc)
                                <li><a href="{{ Storage::url('uploads/admissions/' . $doc) }}" target="_blank" class="text-decoration-none">📄 {{ $doc }}</a></li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No documents uploaded</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Application Status & Actions -->
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Application Status</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Current Status:</strong> <span class="badge bg-info">{{ ucfirst($admission->status) }}</span>
            </div>
            <div class="mb-3">
                <strong>Applied On:</strong> {{ $admission->created_at->format('M d, Y - H:i A') }}
            </div>
            <div class="mb-3">
                <strong>Reference Number:</strong> <strong>{{ $admission->reference_number }}</strong>
            </div>
            <div class="text-end">
                @if($admission->status !== 'accepted')
                    <form action="{{ route('admin.admissions.accept', $admission) }}" method="POST" style="display:inline-block">
                        @csrf
                        <button class="btn btn-success" onclick="return confirm('Accept this application?')">✓ Accept</button>
                    </form>
                @endif

                @if($admission->status !== 'rejected')
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">✗ Reject</button>
                @endif

                <a href="{{ route('admin.admissions.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
</div>

@include('admin.admissions.reject_modal')
@endsection
