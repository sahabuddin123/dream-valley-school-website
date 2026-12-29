@extends('admin.layouts.vali')

@section('title', $role ? 'Edit Role' : 'Create Role')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>
            <i class="fas fa-{{ $role ? 'edit' : 'plus' }}"></i>
            {{ $role ? 'Edit Role' : 'Create New Role' }}
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ $role ? 'Edit Role Details' : 'New Role Details' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ $role ? route('admin.roles.update', $role) : route('admin.roles.store') }}" method="POST">
                    @csrf
                    @if($role)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $role?->name) }}" 
                               placeholder="e.g. teacher, student" required>
                        <small class="text-muted">Unique identifier (lowercase, no spaces)</small>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="display_name" class="form-label">Display Name</label>
                        <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                               id="display_name" name="display_name" value="{{ old('display_name', $role?->display_name) }}" 
                               placeholder="e.g. Teacher, Student">
                        <small class="text-muted">Human-readable name for the role</small>
                        @error('display_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> {{ $role ? 'Update Role' : 'Create Role' }}
                        </button>
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Information</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    @if($role)
                        <strong>Role ID:</strong> #{{ $role->id }}<br>
                        <strong>Created:</strong> {{ $role->created_at->format('M d, Y H:i') }}<br>
                        <strong>Updated:</strong> {{ $role->updated_at->format('M d, Y H:i') }}<br>
                        <strong>Users:</strong> {{ $role->users()->count() }}
                    @else
                        Create a new role and assign it to users for access control.
                    @endif
                </p>
            </div>
        </div>

        @if($role && $role->users()->count() > 0)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-users"></i> Assigned Users</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($role->users as $user)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $user->name }}
                                <span class="badge bg-primary">{{ $user->email }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
