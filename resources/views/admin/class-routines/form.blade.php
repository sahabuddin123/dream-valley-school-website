@extends('admin.layouts.vali')

@section('title', $routine ? 'Edit Class Routine' : 'Create Class Routine')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <h2 class="mb-4">
                <i class="fas fa-calendar-alt"></i> {{ $routine ? 'Edit Class Routine' : 'Create Class Routine' }}
            </h2>

            <div class="card">
                <div class="card-body">
                    <form action="{{ $routine ? route('admin.class-routines.update', $routine) : route('admin.class-routines.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($routine)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" value="{{ old('title', $routine?->title ?? '') }}">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title_en" class="form-label">Title (EN)</label>
                                <input type="text" class="form-control @error('title_en') is-invalid @enderror" name="title_en" id="title_en" value="{{ old('title_en', $routine?->title_en ?? '') }}">
                                @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="title_bn" class="form-label">Title (BN)</label>
                                <input type="text" class="form-control @error('title_bn') is-invalid @enderror" name="title_bn" id="title_bn" value="{{ old('title_bn', $routine?->title_bn ?? '') }}">
                                @error('title_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Excerpt</label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror" name="excerpt" id="excerpt" rows="3">{{ old('excerpt', $routine?->excerpt ?? '') }}</textarea>
                            @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="excerpt_en" class="form-label">Excerpt (EN)</label>
                            <textarea class="form-control @error('excerpt_en') is-invalid @enderror" name="excerpt_en" id="excerpt_en" rows="3">{{ old('excerpt_en', $routine?->excerpt_en ?? '') }}</textarea>
                            @error('excerpt_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="excerpt_bn" class="form-label">Excerpt (BN)</label>
                            <textarea class="form-control @error('excerpt_bn') is-invalid @enderror" name="excerpt_bn" id="excerpt_bn" rows="3">{{ old('excerpt_bn', $routine?->excerpt_bn ?? '') }}</textarea>
                            @error('excerpt_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" name="content" id="content" rows="6">{{ old('content', $routine?->content ?? '') }}</textarea>
                            @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="content_en" class="form-label">Content (EN)</label>
                            <textarea class="form-control @error('content_en') is-invalid @enderror" name="content_en" id="content_en" rows="6">{{ old('content_en', $routine?->content_en ?? '') }}</textarea>
                            @error('content_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="content_bn" class="form-label">Content (BN)</label>
                            <textarea class="form-control @error('content_bn') is-invalid @enderror" name="content_bn" id="content_bn" rows="6">{{ old('content_bn', $routine?->content_bn ?? '') }}</textarea>
                            @error('content_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Routine File</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png">
                            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="form-text text-muted">Upload a PDF or image file for the routine.</small>
                        </div>

                        @if($routine?->hasFile())
                            <div class="mb-3 alert alert-info">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Current file:</strong> {{ $routine->file_original_name }}
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_file" value="1" id="remove_file">
                                        <label class="form-check-label" for="remove_file">Remove file</label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $routine?->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.class-routines.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ $routine ? 'Update' : 'Create' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
