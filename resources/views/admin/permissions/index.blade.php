@extends('admin.layouts.vali')

@section('title', 'Permissions Management')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="fas fa-key"></i> Permissions Management</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Permission
        </a>
        <a href="{{ route('admin.permissions.assign') }}" class="btn btn-info">
            <i class="fas fa-tasks"></i> Assign to Roles
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        @if($permissions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Display Name</th>
                            <th>Group</th>
                            <th>Description</th>
                            <th>Roles</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $permission)
                            <tr>
                                <td>#{{ $permission->id }}</td>
                                <td>
                                    <code>{{ $permission->name }}</code>
                                </td>
                                <td>{{ $permission->display_name ?? '—' }}</td>
                                <td>
                                    @if($permission->group)
                                        <span class="badge bg-secondary">{{ $permission->group }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($permission->description, 50) ?? '—' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $permission->roles_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.permissions.edit', $permission) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if(($permission->roles_count ?? 0) == 0)
                                            <form action="{{ route('admin.permissions.destroy', $permission) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-outline-danger" disabled title="Cannot delete permission assigned to roles">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                {{ $permissions->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info text-center">
                <p>No permissions found. <a href="{{ route('admin.permissions.create') }}">Create one now</a></p>
            </div>
        @endif
    </div>
</div>
@endsection
