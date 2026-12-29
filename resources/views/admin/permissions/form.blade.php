@extends('admin.layouts.vali')

@section('title', $permission ? 'Edit Permission' : 'Create Permission')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>
            <i class="fas fa-{{ $permission ? 'edit' : 'plus' }}"></i>
            {{ $permission ? 'Edit Permission' : 'Create New Permission' }}
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ $permission ? 'Edit Permission Details' : 'New Permission Details' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ $permission ? route('admin.permissions.update', $permission) : route('admin.permissions.store') }}" method="POST">
                    @csrf
                    @if($permission)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $permission?->name) }}" 
                               placeholder="e.g. create-user" required>
                        <small class="text-muted">Unique identifier (lowercase, hyphen-separated)</small>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="display_name" class="form-label">Display Name</label>
                        <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                               id="display_name" name="display_name" value="{{ old('display_name', $permission?->display_name) }}" 
                               placeholder="e.g. Create User">
                        <small class="text-muted">Human-readable name</small>
                        @error('display_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="group" class="form-label">Group</label>
                        <input type="text" class="form-control @error('group') is-invalid @enderror" 
                               id="group" name="group" value="{{ old('group', $permission?->group) }}" 
                               placeholder="e.g. user, role, course">
                        <small class="text-muted">For organizing permissions</small>
                        @error('group')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="What does this permission allow?">{{ old('description', $permission?->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> {{ $permission ? 'Update Permission' : 'Create Permission' }}
                        </button>
                        <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Information</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    @if($permission)
                        <strong>Permission ID:</strong> #{{ $permission->id }}<br>
                        <strong>Created:</strong> {{ $permission->created_at->format('M d, Y H:i') }}<br>
                        <strong>Updated:</strong> {{ $permission->updated_at->format('M d, Y H:i') }}
                    @else
                        Create a new permission that can be assigned to roles.
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
