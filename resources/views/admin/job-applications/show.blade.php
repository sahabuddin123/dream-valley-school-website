@extends('admin.layouts.vali')

@section('title', 'Review Application - ' . $jobApplication->name)

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <a href="{{ route('admin.job-applications.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Applicant Info -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Applicant Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Full Name</label>
                            <p><strong>{{ $jobApplication->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <p><strong><a href="mailto:{{ $jobApplication->email }}">{{ $jobApplication->email }}</a></strong></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Phone</label>
                            <p><strong>{{ $jobApplication->phone }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Applied For</label>
                            <p><strong>{{ $jobApplication->careerJob->title }}</strong></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Applied On</label>
                            <p><strong>{{ $jobApplication->created_at->format('M d, Y \a\t h:i A') }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Current Status</label>
                            <p>
                                @if($jobApplication->status == 'pending')
                                    <span class="badge bg-warning">Pending Review</span>
                                @elseif($jobApplication->status == 'shortlisted')
                                    <span class="badge bg-info">Shortlisted</span>
                                @elseif($jobApplication->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @elseif($jobApplication->status == 'interview_scheduled')
                                    <span class="badge bg-success">Interview Scheduled</span>
                                    <br><small class="mt-2">{{ $jobApplication->interview_date->format('M d, Y') }}</small>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Cover Letter</h5>
                </div>
                <div class="card-body">
                    <p>{{ $jobApplication->cover_letter ?? 'No cover letter provided.' }}</p>
                </div>
            </div>

            <!-- Resume -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Resume</h5>
                </div>
                <div class="card-body">
                    @if($jobApplication->resume)
                        <p>
                            <a href="{{ route('admin.job-applications.download-resume', $jobApplication) }}" 
                               target="_blank" class="btn btn-primary btn-sm">
                               📄 Download Resume
                            </a>
                        </p>
                    @else
                        <p class="text-muted">No resume uploaded.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if($jobApplication->status == 'pending')
                        <!-- Approve Button -->
                        <form action="{{ route('admin.job-applications.approve', $jobApplication) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                ✓ Shortlist Applicant
                            </button>
                        </form>

                        <!-- Reject Button -->
                        <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            ✕ Reject Application
                        </button>
                    @elseif($jobApplication->status == 'shortlisted')
                        <!-- Schedule Interview -->
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                            📅 Schedule Interview
                        </button>

                        <!-- Reject Button -->
                        <button class="btn btn-danger w-100 mt-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            ✕ Reject Application
                        </button>
                    @elseif($jobApplication->status == 'interview_scheduled')
                        <div class="alert alert-success">
                            <strong>Interview Scheduled</strong><br>
                            {{ $jobApplication->interview_date->format('M d, Y') }}
                        </div>

                        <!-- Reschedule -->
                        <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                            📅 Reschedule Interview
                        </button>

                        <!-- Reject -->
                        <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            ✕ Reject Application
                        </button>
                    @elseif($jobApplication->status == 'rejected')
                        <div class="alert alert-danger">
                            <strong>Application Rejected</strong>
                        </div>
                    @endif

                    <!-- Delete Button -->
                    <form action="{{ route('admin.job-applications.destroy', $jobApplication) }}" method="POST" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure?')">
                            🗑️ Delete Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Application</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.job-applications.reject', $jobApplication) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to reject this application?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Schedule Interview Modal -->
    <div class="modal fade" id="scheduleModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Schedule Interview</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.job-applications.schedule-interview', $jobApplication) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Interview Date <span class="text-danger">*</span></label>
                            <input type="date" name="interview_date" class="form-control" required 
                                   value="{{ $jobApplication->interview_date?->format('Y-m-d') }}">
                            <small class="text-muted">Must be a future date</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Interview Location (Optional)</label>
                            <input type="text" name="interview_location" class="form-control" 
                                   placeholder="e.g., Office Room 101 or Zoom Link">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Interview Notes (Optional)</label>
                            <textarea name="interview_notes" class="form-control" rows="3" 
                                      placeholder="Add any notes for the interview..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Schedule Interview</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
