@extends('admin.layouts.vali')

@section('title', 'Add Video')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <h2>Add Video</h2>
    <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                </div>
                <div class="mb-3">
                    <label class="form-label">Thumbnail (optional)</label>
                    <input type="file" name="thumbnail" class="form-control">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_published" value="1" class="form-check-input" id="pub" checked>
                    <label for="pub" class="form-check-label">Published</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="0">
                </div>
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</div>

@endsection
