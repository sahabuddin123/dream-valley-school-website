@extends('admin.layouts.vali')

@section('title', $user ? 'Edit User' : 'Create User')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>
            <i class="fas fa-{{ $user ? 'edit' : 'plus' }}"></i>
            {{ $user ? 'Edit User' : 'Create New User' }}
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ $user ? 'Edit User Details' : 'New User Details' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
                    @csrf
                    @if($user)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $user?->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user?->email) }}" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password 
                            @if(!$user)
                                <span class="text-danger">*</span>
                            @else
                                <small class="text-muted">(leave blank to keep current)</small>
                            @endif
                        </label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" {{ !$user ? 'required' : '' }}>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Roles <span class="text-danger">*</span></label>
                        <div class="role-checkboxes" style="max-height: 200px; overflow-y: auto; border: 1px solid #dee2e6; padding: 1rem; border-radius: 4px;">
                            @forelse($roles as $role)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="role_{{ $role->id }}" 
                                           name="roles[]" value="{{ $role->id }}"
                                           @if($user && $user->roles->contains($role->id)) checked @endif>
                                    <label class="form-check-label" for="role_{{ $role->id }}">
                                        <span class="badge-role badge-{{ strtolower($role->name) }}">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                        <small class="text-muted">{{ $role->display_name }}</small>
                                    </label>
                                </div>
                            @empty
                                <p class="text-muted">No roles available</p>
                            @endforelse
                        </div>
                        @error('roles')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> {{ $user ? 'Update User' : 'Create User' }}
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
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
                    @if($user)
                        <strong>User ID:</strong> #{{ $user->id }}<br>
                        <strong>Created:</strong> {{ $user->created_at->format('M d, Y H:i') }}<br>
                        <strong>Updated:</strong> {{ $user->updated_at->format('M d, Y H:i') }}
                    @else
                        Create a new user account and assign one or more roles.
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
