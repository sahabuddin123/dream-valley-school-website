@extends('admin.layouts.vali')

@section('title', 'Job Applications - ' . $careerJob->title)

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="mb-0">{{ $careerJob->title }}</h2>
            <small class="text-muted">{{ $careerJob->job_type }} | Deadline: {{ $careerJob->deadline?->format('M d, Y') ?? 'No deadline' }}</small>
        </div>
        <div class="col text-end">
            <a href="{{ route('admin.career-jobs.edit', $careerJob) }}" class="btn btn-primary btn-sm">Edit Job</a>
            <a href="{{ route('admin.career-jobs.index') }}" class="btn btn-secondary btn-sm">Back to Jobs</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ $careerJob->applications->count() }}</h3>
                    <small class="text-muted">Total Applications</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0" style="color: #ffc107;">{{ $careerJob->applications->where('status', 'pending')->count() }}</h3>
                    <small class="text-muted">Pending Review</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0" style="color: #17a2b8;">{{ $careerJob->applications->where('status', 'shortlisted')->count() }}</h3>
                    <small class="text-muted">Shortlisted</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0" style="color: #dc3545;">{{ $careerJob->applications->where('status', 'rejected')->count() }}</h3>
                    <small class="text-muted">Rejected</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Applications</h5>
        </div>
        <div class="card-body">
            @if($applications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Interview Date</th>
                                <th>Applied On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                <tr>
                                    <td><strong>{{ $application->name }}</strong></td>
                                    <td>{{ $application->email }}</td>
                                    <td>{{ $application->phone }}</td>
                                    <td>
                                        @if($application->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($application->status == 'shortlisted')
                                            <span class="badge bg-info">Shortlisted</span>
                                        @elseif($application->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($application->status == 'interview_scheduled')
                                            <span class="badge bg-success">Interview Scheduled</span>
                                        @endif
                                    </td>
                                    <td>{{ $application->interview_date?->format('M d, Y') ?? '-' }}</td>
                                    <td>{{ $application->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.job-applications.show', $application) }}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $applications->links('pagination::bootstrap-4') }}
                </div>
            @else
                <div class="alert alert-info">No applications yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection
