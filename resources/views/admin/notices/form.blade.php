@extends('admin.layouts.vali')

@section('title', $notice ? 'Edit Notice' : 'Create Notice')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <h2 class="mb-4">
                <i class="fas fa-bullhorn"></i> {{ $notice ? 'Edit Notice' : 'Create New Notice' }}
            </h2>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $notice ? 'Update Notice Details' : 'Create New Notice' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ $notice ? route('admin.notices.update', $notice) : route('admin.notices.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($notice)
                            @method('PUT')
                        @endif

                        <!-- Title Field -->
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $notice?->title ?? '') }}" 
                                   placeholder="Enter notice title"
                                   required>
                            @error('title')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Content Field -->
                        <div class="mb-3">
                            <label for="content" class="form-label">
                                Content <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="8" 
                                      placeholder="Enter notice content"
                                      required>{{ old('content', $notice?->content ?? '') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Publish Date Field -->
                        <div class="mb-3">
                            <label for="published_at" class="form-label">Publish Date (Optional)</label>
                            <input type="datetime-local" 
                                   class="form-control @error('published_at') is-invalid @enderror" 
                                   id="published_at" 
                                   name="published_at" 
                                   value="{{ old('published_at', $notice?->published_at?->format('Y-m-d\TH:i') ?? '') }}">
                            @error('published_at')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted d-block mt-1">Leave empty to save as draft</small>
                        </div>

                        <!-- File Upload Field -->
                        <div class="mb-3">
                            <label for="attachment" class="form-label">
                                <i class="fas fa-paperclip"></i> Attachment (Optional)
                            </label>
                            <div class="input-group">
                                <input type="file" 
                                       class="form-control @error('attachment') is-invalid @enderror" 
                                       id="attachment" 
                                       name="attachment"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip">
                                <span class="input-group-text">
                                    <i class="fas fa-upload"></i>
                                </span>
                            </div>
                            @error('attachment')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted d-block mt-1">
                                <i class="fas fa-info-circle"></i> Supported formats: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG, ZIP (Max: 10MB)
                            </small>
                        </div>

                        <!-- Current Attachment Display -->
                        @if($notice && $notice->hasAttachment())
                            <div class="alert alert-info mb-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <strong><i class="fas fa-file"></i> Current Attachment:</strong><br>
                                        <small>{{ $notice->attachment_original_name }} ({{ $notice->getFormattedAttachmentSize() }})</small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ $notice->getAttachmentUrl() }}" class="btn btn-sm btn-info" target="_blank">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                        <label class="form-check-label">
                                            <input type="checkbox" name="remove_attachment" value="1" class="form-check-input">
                                            Remove
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-between">
                            <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary order-2 order-sm-1">
                                <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Back</span>
                            </a>
                            <button type="submit" class="btn btn-primary order-1 order-sm-2">
                                <i class="fas fa-save"></i> {{ $notice ? 'Update Notice' : 'Create Notice' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
