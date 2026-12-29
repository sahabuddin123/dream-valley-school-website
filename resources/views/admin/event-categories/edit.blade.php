@extends('admin.layouts.vali')

@section('title', 'Edit Event Category')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Edit Event Category</h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.event-categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="categoryName_bn" class="form-control mb-2" value="{{ old('categoryName_bn', $category->categoryName_bn) }}" placeholder="Category Name (Bangla)" required>
                    <input type="text" name="categoryName_en" class="form-control" value="{{ old('categoryName_en', $category->categoryName_en) }}" placeholder="Category Name (English)" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Name</label>
                    <input type="text" name="iconName" class="form-control" value="{{ old('iconName', $category->iconName) }}">
                </div>

                @php $catImgUrl = publicStorageImageUrl($category->featuredImage); @endphp
                @if($catImgUrl)
                    <div class="mb-3">
                        <p>Current Image:</p>
                        <img src="{{ $catImgUrl }}" alt="{{ $category->categoryName }}" style="max-width:200px; max-height:200px; object-fit:cover;" class="rounded">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Featured Image</label>
                    <input type="file" name="featuredImage" class="form-control" accept="image/*">
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="isActive" value="0">
                    <input type="checkbox" name="isActive" value="1" class="form-check-input" id="isActive" {{ $category->isActive ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.event-categories.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
