@extends('admin.layouts.vali')

@section('title', 'Sliders')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <h2 class="mb-0"><i class="fas fa-image"></i> Manage Sliders</h2>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> <span class="d-none d-sm-inline">New Slider</span>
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

    @forelse($sliders as $slider)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-lg-2 text-center">
                        @php $sliderImgUrl = publicStorageImageUrl($slider->image); @endphp
                        @if($sliderImgUrl)
                            <img src="{{ $sliderImgUrl }}" alt="{{ $slider->title }}" class="img-fluid rounded" style="max-height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded p-4">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-12 col-lg-7">
                        <h5 class="card-title mb-2">{{ $slider->title }}</h5>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-calendar"></i> Created: {{ $slider->created_at->format('M d, Y H:i') }}
                        </p>
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-sync"></i> Updated: {{ $slider->updated_at->format('M d, Y H:i') }}
                        </p>
                        
                        <div class="d-flex flex-wrap gap-2">
                            @if($slider->isActive)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-times-circle"></i> Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-lg-3">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> <span class="d-none d-sm-inline">Edit</span>
                            </a>
                            <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" style="display:inline;">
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
            <p class="mb-0">No sliders found. <a href="{{ route('admin.sliders.create') }}">Create one now</a></p>
        </div>
    @endforelse

    <div class="d-flex justify-content-center">
        {{ $sliders->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
