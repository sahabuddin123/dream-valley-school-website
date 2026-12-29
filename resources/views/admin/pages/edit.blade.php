@extends('admin.layouts.vali')

@section('content')
    <h1>Edit Page</h1>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if($page->is_default)
            <div class="alert alert-info">This is a default page. Title and slug are fixed; only content may be updated.</div>
        @endif

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" {{ $page->is_default ? 'readonly' : '' }} required>
        </div>
        <div class="form-group">
            <label>Title (English)</label>
            <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $page->title_en) }}" {{ $page->is_default ? 'readonly' : '' }}>
        </div>
        <div class="form-group">
            <label>Title (Bangla)</label>
            <input type="text" name="title_bn" class="form-control" value="{{ old('title_bn', $page->title_bn) }}" {{ $page->is_default ? 'readonly' : '' }}>
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}" {{ $page->is_default ? 'readonly' : '' }}>
        </div>

        <div class="form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" class="form-control">{{ old('excerpt', $page->excerpt) }}</textarea>
        </div>
        <div class="form-group">
            <label>Excerpt (English)</label>
            <textarea name="excerpt_en" class="form-control">{{ old('excerpt_en', $page->excerpt_en) }}</textarea>
        </div>
        <div class="form-group">
            <label>Excerpt (Bangla)</label>
            <textarea name="excerpt_bn" class="form-control">{{ old('excerpt_bn', $page->excerpt_bn) }}</textarea>
        </div>

        <div class="form-group">
            <label>Content</label>
            <textarea name="content" id="content" class="form-control" rows="12">{{ old('content', $page->content) }}</textarea>
        </div>
        <div class="form-group">
            <label>Content (English)</label>
            <textarea name="content_en" id="content_en" class="form-control" rows="12">{{ old('content_en', $page->content_en) }}</textarea>
        </div>
        <div class="form-group">
            <label>Content (Bangla)</label>
            <textarea name="content_bn" id="content_bn" class="form-control" rows="12">{{ old('content_bn', $page->content_bn) }}</textarea>
        </div>

        <div class="form-group">
            <label>Cover Image</label>
            @php $coverImgUrl = publicStorageImageUrl($page->cover_image); @endphp
            @if($coverImgUrl)
                <div class="mb-2"><img src="{{ $coverImgUrl }}" style="max-width:200px" class="rounded"></div>
            @endif
            <input type="file" name="cover_image" class="form-control">
        </div>

        <div class="form-group form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ $page->is_active ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active</label>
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
