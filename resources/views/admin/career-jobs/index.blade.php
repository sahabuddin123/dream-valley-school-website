@extends('admin.layouts.vali')

@section('title', 'Career Job Postings')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Career Job Postings</h2>
        <a href="{{ route('admin.career-jobs.create') }}" class="btn btn-primary">New Job Posting</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($jobs as $job)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="card-title mb-1">{{ $job->title }}</h5>
                        <p class="text-muted mb-1"><strong>Type:</strong> {{ $job->job_type }}</p>
                        <p class="text-muted mb-1"><strong>Salary:</strong> {{ $job->salary_range ?? 'Not specified' }}</p>
                        @if($job->deadline)
                            <p class="text-muted mb-0"><strong>Deadline:</strong> {{ $job->deadline->format('M d, Y') }}</p>
                        @endif
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge {{ $job->is_active ? 'bg-success' : 'bg-secondary' }} me-2">
                            {{ $job->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <span class="badge bg-info">{{ $job->applications()->count() }} Applications</span>
                        <div class="mt-2">
                            <a href="{{ route('admin.career-jobs.show', $job) }}" class="btn btn-sm btn-info" title="View Applications"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.career-jobs.edit', $job) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.career-jobs.destroy', $job) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No job postings found. <a href="{{ route('admin.career-jobs.create') }}">Create one</a></div>
    @endforelse

    <div class="d-flex justify-content-center">{{ $jobs->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
