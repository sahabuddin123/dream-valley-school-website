@extends('admin.layouts.vali')

@section('title', 'Edit Album Item')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Edit Album Item</h2>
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
            <form action="{{ route('admin.albums.update', $album) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Gallery</label>
                    <select name="gallery_id" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach($galleries as $g)
                            <option value="{{ $g->id }}" {{ old('gallery_id', $album->gallery_id) == $g->id ? 'selected' : '' }}>{{ $g->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $album->title) }}" required>
                </div>

                @php $albumImgUrl = publicStorageImageUrl($album->image); @endphp
                @if($albumImgUrl)
                    <div class="mb-3">
                        <p>Current Image:</p>
                        <img src="{{ $albumImgUrl }}" alt="{{ $album->title }}" style="max-width:200px; max-height:200px; object-fit:cover;" class="rounded">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $album->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
