@extends('admin.layouts.vali')

@section('title', 'Galleries')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Photo Galleries</h2>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">New Gallery</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($galleries as $gallery)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    @php $galleryImgUrl = publicStorageImageUrl($gallery->featured_image); @endphp
                    @if($galleryImgUrl)
                        <img src="{{ $galleryImgUrl }}" alt="{{ $gallery->title }}" style="height:64px; width:64px; object-fit:cover;" class="rounded">
                    @else
                        <i class="fas fa-images fa-2x text-muted"></i>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <h5 class="mb-0">{{ $gallery->title }}</h5>
                    <small class="text-muted">{{ $gallery->albums()->count() }} items</small>
                </div>
                <div class="text-end">
                    @if($gallery->is_featured)
                        <span class="badge bg-warning">Featured</span>
                    @endif
                    @if($gallery->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                    <div class="mt-2">
                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="{{ route('admin.albums.create', ['gallery_id' => $gallery->id]) }}" class="btn btn-sm btn-primary" title="Add Images"><i class="fas fa-plus"></i></a>
                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No galleries found. <a href="{{ route('admin.galleries.create') }}">Create one</a></div>
    @endforelse

    <div class="d-flex justify-content-center">{{ $galleries->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
