@extends('admin.layouts.vali')

@section('content')
    <h1>{{ $title ?? 'Edit Page' }}</h1>

    <form action="{{ $route }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Title</label>
                <input name="title" class="form-control" value="{{ old('title', $page->title) }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Title (EN)</label>
                <input name="title_en" class="form-control" value="{{ old('title_en', $page->title_en) }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Title (BN)</label>
                <input name="title_bn" class="form-control" value="{{ old('title_bn', $page->title_bn) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" id="content" class="form-control" rows="8">{{ old('content', $page->content) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Content (EN)</label>
            <textarea name="content_en" id="content_en" class="form-control" rows="8">{{ old('content_en', $page->content_en) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Content (BN)</label>
            <textarea name="content_bn" id="content_bn" class="form-control" rows="8">{{ old('content_bn', $page->content_bn) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover Image</label>
            @php $coverImgUrl = publicStorageImageUrl($page->cover_image); @endphp
            @if($coverImgUrl)
                <div class="mb-2"><img src="{{ $coverImgUrl }}" style="max-width:200px" class="rounded"></div>
            @endif
            <input type="file" name="cover_image" class="form-control">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ $page->is_active ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <button class="btn btn-primary mt-3">Save</button>
    </form>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/4.25.1/full/ckeditor.js"></script>
        <script>
            (function(){
                if (typeof CKEDITOR === 'undefined') return;
                ['content','content_en','content_bn'].forEach(function(id){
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
