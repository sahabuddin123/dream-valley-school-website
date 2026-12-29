@extends('admin.layouts.vali')

@section('title', 'Edit Slider')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0"><i class="fas fa-edit"></i> Edit Slider</h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label"><i class="fas fa-heading"></i> Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" 
                        value="{{ old('title', $slider->title) }}" placeholder="Enter slider title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label"><i class="fas fa-image"></i> Image <span class="text-danger">*</span></label>
                    
                    @php $sliderImgUrl = publicStorageImageUrl($slider->image); @endphp
                    @if($sliderImgUrl)
                        <div class="mb-3">
                            <p class="form-text text-muted"><i class="fas fa-info-circle"></i> Current Image:</p>
                            <img src="{{ $sliderImgUrl }}" alt="{{ $slider->title }}" class="img-fluid rounded" style="max-height: 250px; object-fit: cover;">
                        </div>
                    @endif

                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" 
                        accept="image/jpeg,image/png,image/jpg,image/gif" onchange="previewImage(this)">
                    <small class="form-text text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> Accepted formats: JPEG, PNG, JPG, GIF (Max 2MB). Leave blank to keep current image.
                    </small>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <p class="form-text text-muted"><i class="fas fa-info-circle"></i> New Image Preview:</p>
                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="hidden" name="isActive" value="0">
                        <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" 
                            {{ old('isActive', $slider->isActive) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">
                            <i class="fas fa-toggle-on"></i> Active
                        </label>
                    </div>
                    <small class="form-text text-muted d-block">
                        Check this to make the slider visible on the frontend
                    </small>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4">
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Slider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
