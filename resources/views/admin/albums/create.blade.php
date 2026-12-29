@extends('admin.layouts.vali')

@section('title', 'Create Album Item')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Create Album Item</h2>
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
            <form action="{{ route('admin.albums.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Gallery</label>
                    <select name="gallery_id" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach($galleries as $g)
                            <option value="{{ $g->id }}" {{ (old('gallery_id') == $g->id || request('gallery_id') == $g->id) ? 'selected' : '' }}>{{ $g->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Title (optional)</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                    <small class="form-text text-muted">If you upload multiple images the title will be taken from each image filename.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title Prefix (optional)</label>
                        <input type="text" name="title_prefix" class="form-control" value="{{ old('title_prefix') }}" placeholder="e.g. Cultural Event">
                        <small class="form-text text-muted">This text will be prepended to each image title.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title Suffix (optional)</label>
                        <input type="text" name="title_suffix" class="form-control" value="{{ old('title_suffix') }}" placeholder="e.g. 2025">
                        <small class="form-text text-muted">This text will be appended to each image title.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Images</label>

                    <div id="drop-area" class="border rounded p-3" style="min-height:120px; background:#fbfbfd; cursor:pointer;">
                        <div id="drop-instructions" class="text-muted">Drag & drop images here or click to choose files</div>
                        <input type="file" id="images-input" name="images[]" accept="image/*" multiple style="display:none;">
                        <div id="preview-area" class="d-flex flex-wrap gap-2 mt-3"></div>
                    </div>
                    <small class="form-text text-muted">You can upload one or more images. Filenames will be used as titles by default. Click a preview's × to remove before upload.</small>
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    .preview-thumb { position:relative; width:96px; height:72px; border-radius:6px; overflow:hidden; background:#f4f5f7; display:flex; align-items:center; justify-content:center; }
    .preview-thumb img{ width:100%; height:100%; object-fit:cover; }
    .preview-remove{ position:absolute; top:2px; right:2px; background:rgba(0,0,0,0.5); color:#fff; border:none; width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; }
    #drop-area.dragover{ background:#eef6ff; border:2px dashed #7aa7ff; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const dropArea = document.getElementById('drop-area');
    const input = document.getElementById('images-input');
    const preview = document.getElementById('preview-area');

    // Use a DataTransfer object to manage files programmatically
    const dataTransfer = new DataTransfer();

    function updateInputFiles(){
        input.files = dataTransfer.files;
    }

    function addFiles(files){
        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')) return;
            // append to datatransfer
            dataTransfer.items.add(file);
            // create preview
            const url = URL.createObjectURL(file);
            const thumb = document.createElement('div');
            thumb.className = 'preview-thumb';
            thumb.innerHTML = '<button type="button" class="preview-remove" title="Remove">&times;</button>';
            const img = document.createElement('img');
            img.src = url;
            thumb.appendChild(img);
            preview.appendChild(thumb);

            // remove handler
            thumb.querySelector('.preview-remove').addEventListener('click', function(){
                // find index of file in dataTransfer
                let idx = -1;
                for (let i=0;i<dataTransfer.files.length;i++){
                    if (dataTransfer.files[i].name === file.name && dataTransfer.files[i].size === file.size && dataTransfer.files[i].type === file.type){ idx = i; break; }
                }
                if (idx > -1){
                    // rebuild DataTransfer without this file
                    const dt2 = new DataTransfer();
                    for (let j=0;j<dataTransfer.files.length;j++){
                        if (j === idx) continue;
                        dt2.items.add(dataTransfer.files[j]);
                    }
                    // replace
                    while (dataTransfer.items.length) dataTransfer.items.remove(0);
                    for (let j=0;j<dt2.files.length;j++) dataTransfer.items.add(dt2.files[j]);
                    // remove preview
                    thumb.remove();
                    updateInputFiles();
                }
            });
            updateInputFiles();
        });
    }

    // Click to open file picker
    dropArea.addEventListener('click', function(){ input.click(); });

    // Handle input change
    input.addEventListener('change', function(e){
        addFiles(e.target.files);
    });

    // Drag over
    dropArea.addEventListener('dragover', function(e){ e.preventDefault(); dropArea.classList.add('dragover'); });
    dropArea.addEventListener('dragleave', function(e){ dropArea.classList.remove('dragover'); });
    dropArea.addEventListener('drop', function(e){
        e.preventDefault(); dropArea.classList.remove('dragover');
        if (e.dataTransfer && e.dataTransfer.files) addFiles(e.dataTransfer.files);
    });

});
</script>
@endpush
