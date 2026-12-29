@extends('admin.layouts.vali')

@section('title', 'Create Teacher')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0"><i class="fas fa-plus-circle"></i> Create New Teacher</h2>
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
            <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label"><i class="fas fa-user"></i> Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" 
                                value="{{ old('name') }}" placeholder="Enter teacher name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label"><i class="fas fa-heading"></i> Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" 
                                value="{{ old('title') }}" placeholder="Enter title (e.g., Senior Teacher)" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="designation" class="form-label"><i class="fas fa-id-badge"></i> Designation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" 
                                value="{{ old('designation') }}" placeholder="Enter designation" required>
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="subject" class="form-label"><i class="fas fa-book"></i> Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" 
                                value="{{ old('subject') }}" placeholder="Enter subject (e.g., Mathematics)" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="mb-3">
                            <label for="position" class="form-label"><i class="fas fa-sort"></i> Position <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('position') is-invalid @enderror" id="position" name="position" 
                                value="{{ old('position') }}" placeholder="Enter display position" min="1" required>
                            <small class="form-text text-muted">Display order</small>
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-3">
                        <div class="mb-3">
                            <label for="phone" class="form-label"><i class="fas fa-phone"></i> Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" 
                                value="{{ old('phone') }}" placeholder="Enter phone number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" 
                                value="{{ old('email') }}" placeholder="Enter email address">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="msg" class="form-label"><i class="fas fa-message"></i> Message/Bio</label>
                    <textarea class="form-control @error('msg') is-invalid @enderror" id="msg" name="msg" rows="4" 
                        placeholder="Enter teacher message or bio">{{ old('msg') }}</textarea>
                    @error('msg')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label"><i class="fas fa-image"></i> Image <span class="text-danger">*</span></label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" 
                        accept="image/jpeg,image/png,image/jpg,image/gif" required onchange="previewImage(this)">
                    <small class="form-text text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> Accepted formats: JPEG, PNG, JPG, GIF (Max 2MB)
                    </small>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded-circle" style="max-height: 250px; max-width: 250px; object-fit: cover;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="hidden" name="isHomepage" value="0">
                                <input type="checkbox" class="form-check-input" id="isHomepage" name="isHomepage" value="1" 
                                    {{ old('isHomepage') ? 'checked' : '' }}>
                                <label class="form-check-label" for="isHomepage">
                                    <i class="fas fa-home"></i> Show on Homepage
                                </label>
                            </div>
                            <small class="form-text text-muted d-block">
                                Check to display teacher on the homepage
                            </small>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="hidden" name="isActive" value="0">
                                <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" 
                                    {{ old('isActive', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">
                                    <i class="fas fa-toggle-on"></i> Active
                                </label>
                            </div>
                            <small class="form-text text-muted d-block">
                                Check this to make the teacher visible in the system
                            </small>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4">
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Teacher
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
