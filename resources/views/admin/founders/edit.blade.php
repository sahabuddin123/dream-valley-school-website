@extends('admin.layouts.vali')

@section('title', 'Edit Founder')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0"><i class="fas fa-edit"></i> Edit Founder</h2>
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
            <form action="{{ route('admin.founders.update', $founder) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="name_bn" class="form-label"><i class="fas fa-user"></i> Name (Bangla) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name_bn') is-invalid @enderror" id="name_bn" name="name_bn" 
                                value="{{ old('name_bn', $founder->name_bn) }}" placeholder="প্রতিষ্ঠাতার নাম (বাংলা)" required>
                            @error('name_bn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="name_en" class="form-label"><i class="fas fa-user"></i> Name (English) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name_en') is-invalid @enderror" id="name_en" name="name_en" 
                                value="{{ old('name_en', $founder->name_en) }}" placeholder="Enter founder name (English)" required>
                            @error('name_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="title_bn" class="form-label"><i class="fas fa-heading"></i> Title (Bangla) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title_bn') is-invalid @enderror" id="title_bn" name="title_bn" 
                                value="{{ old('title_bn', $founder->title_bn) }}" placeholder="টাইটেল (বাংলা লিখুন)" required>
                            @error('title_bn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="title_en" class="form-label"><i class="fas fa-heading"></i> Title (English) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title_en') is-invalid @enderror" id="title_en" name="title_en" 
                                value="{{ old('title_en', $founder->title_en) }}" placeholder="Enter title (English)" required>
                            @error('title_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="designation_bn" class="form-label"><i class="fas fa-id-badge"></i> Designation (Bangla) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('designation_bn') is-invalid @enderror" id="designation_bn" name="designation_bn" 
                                value="{{ old('designation_bn', $founder->designation_bn) }}" placeholder="উপাধি (বাংলা)" required>
                            @error('designation_bn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="designation_en" class="form-label"><i class="fas fa-id-badge"></i> Designation (English) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('designation_en') is-invalid @enderror" id="designation_en" name="designation_en" 
                                value="{{ old('designation_en', $founder->designation_en) }}" placeholder="Enter designation (English)" required>
                            @error('designation_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="position" class="form-label"><i class="fas fa-sort"></i> Position <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('position') is-invalid @enderror" id="position" name="position" 
                                value="{{ old('position', $founder->position) }}" placeholder="Enter display position" min="1" required>
                            <small class="form-text text-muted">Display order on frontend</small>
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="msg_bn" class="form-label"><i class="fas fa-language"></i> Message (Bangla) <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('msg_bn') is-invalid @enderror" id="msg_bn" name="msg_bn" rows="5" 
                        placeholder="বাংলায় প্রতিষ্ঠাতার বার্তা লিখুন" required>{{ old('msg_bn', $founder->msg_bn) }}</textarea>
                    @error('msg_bn')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="msg_en" class="form-label"><i class="fas fa-language"></i> Message (English) <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('msg_en') is-invalid @enderror" id="msg_en" name="msg_en" rows="5" 
                        placeholder="Enter founder message in English" required>{{ old('msg_en', $founder->msg_en) }}</textarea>
                    @error('msg_en')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label"><i class="fas fa-image"></i> Image <span class="text-danger">*</span></label>
                    
                    @php $founderPhotoUrl = publicStorageImageUrl($founder->image); @endphp
                    @if($founderPhotoUrl)
                        <div class="mb-3">
                            <p class="form-text text-muted"><i class="fas fa-info-circle"></i> Current Image:</p>
                            <img src="{{ $founderPhotoUrl }}" alt="{{ $founder->name }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 200px; max-width: 200px; object-fit: cover; object-position: top;">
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
                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded-circle" style="max-height: 250px; max-width: 250px; object-fit: cover;">
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="hidden" name="isActive" value="0">
                        <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" 
                            {{ old('isActive', $founder->isActive) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">
                            <i class="fas fa-toggle-on"></i> Active
                        </label>
                    </div>
                    <small class="form-text text-muted d-block">
                        Check this to make the founder visible on the frontend
                    </small>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4">
                    <a href="{{ route('admin.founders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Founder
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
