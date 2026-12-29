@extends('admin.layouts.vali')

@section('title', 'Event Categories')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="fas fa-folder-open"></i> Event Categories</h2>
        <a href="{{ route('admin.event-categories.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Category</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($categories as $category)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    @php $catImgUrl = publicStorageImageUrl($category->featuredImage); @endphp
                    @if($catImgUrl)
                        <img src="{{ $catImgUrl }}" alt="{{ $category->categoryName }}" style="height:64px; width:64px; object-fit:cover;" class="rounded">
                    @else
                        <i class="fas fa-folder fa-2x text-muted"></i>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <h5 class="mb-0">{{ $category->categoryName }}</h5>
                    <small class="text-muted">{{ $category->iconName }}</small>
                </div>
                <div class="text-end">
                    @if($category->isActive)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                    <div class="mt-2">
                        <a href="{{ route('admin.event-categories.edit', $category) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.event-categories.destroy', $category) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No categories found. <a href="{{ route('admin.event-categories.create') }}">Create one</a></div>
    @endforelse

    <div class="d-flex justify-content-center">{{ $categories->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
