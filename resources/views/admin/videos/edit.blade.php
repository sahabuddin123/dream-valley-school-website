@extends('admin.layouts.vali')

@section('title', 'Edit Video')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <h2>Edit Video</h2>
    <form action="{{ route('admin.videos.update', $video->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $video->title }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ $video->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" value="{{ $video->youtube_url }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Thumbnail (optional)</label>
                    @php $videoThumbUrl = publicStorageImageUrl($video->thumbnail); @endphp
                    @if($videoThumbUrl)
                        <div class="mb-2"><img src="{{ $videoThumbUrl }}" style="max-height:80px;" class="rounded"></div>
                    @endif
                    <input type="file" name="thumbnail" class="form-control">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" {{ $video->is_published ? 'checked' : '' }}>
                    <label for="pub" class="form-check-label">Published</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="{{ $video->order }}">
                </div>
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</div>

@endsection
