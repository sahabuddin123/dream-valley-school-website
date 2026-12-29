@extends('admin.layouts.vali')

@section('content')
    <h1>Create Page</h1>

    <form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="form-group">
            <label>Title (English)</label>
            <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}">
        </div>
        <div class="form-group">
            <label>Title (Bangla)</label>
            <input type="text" name="title_bn" class="form-control" value="{{ old('title_bn') }}">
        </div>

        <div class="form-group">
            <label>Slug (optional)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
        </div>

        <div class="form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" class="form-control">{{ old('excerpt') }}</textarea>
        </div>
        <div class="form-group">
            <label>Excerpt (English)</label>
            <textarea name="excerpt_en" class="form-control">{{ old('excerpt_en') }}</textarea>
        </div>
        <div class="form-group">
            <label>Excerpt (Bangla)</label>
            <textarea name="excerpt_bn" class="form-control">{{ old('excerpt_bn') }}</textarea>
        </div>

        <div class="form-group">
            <label>Content</label>
            <textarea name="content" id="content" class="form-control" rows="12">{{ old('content') }}</textarea>
        </div>
        <div class="form-group">
            <label>Content (English)</label>
            <textarea name="content_en" id="content_en" class="form-control" rows="12">{{ old('content_en') }}</textarea>
        </div>
        <div class="form-group">
            <label>Content (Bangla)</label>
            <textarea name="content_bn" id="content_bn" class="form-control" rows="12">{{ old('content_bn') }}</textarea>
        </div>

        <div class="form-group">
            <label>Cover Image</label>
            <input type="file" name="cover_image" class="form-control">
        </div>

        <div class="form-group form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
        <div class="form-group form-check mt-3">
            <input type="checkbox" name="is_default" class="form-check-input" id="is_default">
            <label class="form-check-label" for="is_default">Default page</label>
            <small class="form-text text-muted">Default pages are preserved and cannot be deleted.</small>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/4.25.1/full/ckeditor.js"></script>
        <script>
            (function(){
                if (typeof CKEDITOR === 'undefined') return;
                ['content', 'content_en', 'content_bn'].forEach(function(id) {
                    if (CKEDITOR.instances && CKEDITOR.instances[id]) {
                        try { CKEDITOR.instances[id].destroy(true); } catch(e) { }
                    }
                    CKEDITOR.replace(id, {
                        filebrowserBrowseUrl: '{{ route('admin.filemanager.browse') }}',
                        filebrowserUploadUrl: '{{ route('admin.filemanager.upload') }}?_token={{ csrf_token() }}',
                        uploadUrl: '{{ route('admin.filemanager.upload') }}?_token={{ csrf_token() }}',
                        filebrowserUploadMethod: 'form'
                    });
                });
            })();
        </script>
    @endpush
@endsection
