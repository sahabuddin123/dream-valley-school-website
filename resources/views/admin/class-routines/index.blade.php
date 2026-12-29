@extends('admin.layouts.vali')

@section('title', 'Class Routines')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="row justify-content-between mb-4">
        <div class="col-auto">
            <h2><i class="fas fa-calendar-alt"></i> Class Routines</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.class-routines.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Routine
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($routines as $routine)
                            <tr>
                                <td>{{ $routine->id }}</td>
                                <td>{{ $routine->title ?? $routine->title_en ?? 'Untitled' }}</td>
                                <td>
                                    @if($routine->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($routine->hasFile())
                                        <a href="{{ $routine->getFileUrl() }}" target="_blank" class="text-decoration-none">View</a>
                                    @else
                                        <span class="text-muted">No file</span>
                                    @endif
                                </td>
                                <td>{{ $routine->created_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.class-routines.edit', $routine) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                                    <form action="{{ route('admin.class-routines.destroy', $routine) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this routine?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No routines found. Add a new class routine.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $routines->links() }}
    </div>
</div>
@endsection
