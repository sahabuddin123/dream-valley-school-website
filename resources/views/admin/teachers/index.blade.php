@extends('admin.layouts.vali')

@section('title', 'Teachers')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <h2 class="mb-0"><i class="fas fa-chalkboard-user"></i> Manage Teachers</h2>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> <span class="d-none d-sm-inline">New Teacher</span>
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($teachers as $teacher)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-lg-2 text-center">
                        @php $teacherPhotoUrl = publicStorageImageUrl($teacher->image); @endphp
                        @if($teacherPhotoUrl)
                            <img src="{{ $teacherPhotoUrl }}" alt="{{ $teacher->name }}" class="img-fluid rounded-3 shadow-sm" style="width: 135px; height: 150px; object-fit: cover; object-position: top;">
                        @else
                            <div class="bg-light rounded-3 p-4 d-inline-flex align-items-center justify-content-center" style="width: 135px; height: 150px;">
                                <i class="fas fa-user fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-12 col-lg-7">
                        <h5 class="card-title mb-1">{{ $teacher->name }}</h5>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-briefcase"></i> {{ $teacher->title }}
                        </p>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-id-badge"></i> {{ $teacher->designation }} | 
                            <i class="fas fa-book"></i> {{ $teacher->subject }}
                        </p>
                        @if($teacher->email)
                            <p class="card-text text-muted small mb-2">
                                <i class="fas fa-envelope"></i> {{ $teacher->email }}
                            </p>
                        @endif
                        @if($teacher->phone)
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-phone"></i> {{ $teacher->phone }}
                            </p>
                        @endif
                        
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-info">
                                <i class="fas fa-sort"></i> Position: {{ $teacher->position }}
                            </span>
                            @if($teacher->isHomepage)
                                <span class="badge bg-warning">
                                    <i class="fas fa-home"></i> Homepage
                                </span>
                            @endif
                            @if($teacher->isActive)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-times-circle"></i> Inactive
                                </span>
                            @endif
                            <span class="badge bg-secondary">
                                <i class="fas fa-calendar"></i> {{ $teacher->created_at->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> <span class="d-none d-sm-inline">Edit</span>
                            </a>
                            <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> <span class="d-none d-sm-inline">Delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
            <p class="mb-0">No teachers found. <a href="{{ route('admin.teachers.create') }}">Create one now</a></p>
        </div>
    @endforelse

    <div class="d-flex justify-content-center">
        {{ $teachers->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
