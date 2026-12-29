@extends('admin.layouts.vali')

@section('title', 'Job Applications')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-3">Job Applications</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.job-applications.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Filter by Job</label>
                    <select name="job_id" class="form-control">
                        <option value="">-- All Jobs --</option>
                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                {{ $job->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Filter by Status</label>
                    <select name="status" class="form-control">
                        <option value="">-- All Statuses --</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="shortlisted" {{ request('status') == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="interview_scheduled" {{ request('status') == 'interview_scheduled' ? 'selected' : '' }}>Interview Scheduled</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.job-applications.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="mb-0">{{ $applications->total() }}</h3>
                    <small class="text-muted">Total Applications</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Applications</h5>
        </div>
        <div class="card-body">
            @if($applications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Applicant</th>
                                <th>Job Title</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Applied On</th>
                                <th>Interview Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $app)
                                <tr>
                                    <td><strong>{{ $app->name }}</strong></td>
                                    <td>{{ $app->careerJob->title }}</td>
                                    <td>{{ $app->email }}</td>
                                    <td>{{ $app->phone }}</td>
                                    <td>
                                        @if($app->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($app->status == 'shortlisted')
                                            <span class="badge bg-info">Shortlisted</span>
                                        @elseif($app->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($app->status == 'interview_scheduled')
                                            <span class="badge bg-success">Interview Scheduled</span>
                                        @endif
                                    </td>
                                    <td>{{ $app->created_at->format('M d, Y') }}</td>
                                    <td>{{ $app->interview_date?->format('M d, Y') ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.job-applications.show', $app) }}" class="btn btn-sm btn-info">Review</a>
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
                <div class="alert alert-info">No applications found.</div>
            @endif
        </div>
    </div>
</div>
@endsection
