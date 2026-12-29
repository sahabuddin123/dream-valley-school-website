@extends('admin.layouts.vali')

@section('title', 'Assign Permissions to Roles')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="fas fa-tasks"></i> Assign Permissions to Roles</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    @foreach($roles as $role)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <span class="badge-role badge-{{ strtolower($role->name) }}">{{ ucfirst($role->name) }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.permissions.updateRolePermissions') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role_id" value="{{ $role->id }}">

                        @forelse($permissions as $group => $perms)
                            <div class="mb-3">
                                <h6 class="text-uppercase text-muted fw-bold small">{{ ucfirst($group) }}</h6>
                                <div class="permission-checkboxes">
                                    @foreach($perms as $permission)
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="perm_{{ $role->id }}_{{ $permission->id }}" 
                                                   name="permissions[]" value="{{ $permission->id }}"
                                                   @if($role->permissions->contains($permission->id)) checked @endif>
                                            <label class="form-check-label" for="perm_{{ $role->id }}_{{ $permission->id }}">
                                                <strong>{{ $permission->display_name ?? $permission->name }}</strong>
                                                @if($permission->description)
                                                    <br><small class="text-muted">{{ $permission->description }}</small>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No permissions available</p>
                        @endforelse

                        <div class="mt-3 pt-3 border-top">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-save"></i> Save Permissions
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
