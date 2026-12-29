@extends('admin.layouts.vali')

@section('title', 'Admissions')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Admissions</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-auto">
                    <input type="text" name="reference_number" class="form-control" placeholder="Search by Ref#" value="{{ request('reference_number') }}">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
                <div class="col-auto">
                    <a href="{{ route('admin.admissions.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
            @if($admissions->count())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ref#</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Applied On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($admissions as $a)
                                <tr>
                                    <td>{{ $a->id }}</td>
                                    <td><strong>{{ $a->reference_number }}</strong></td>
                                    <td>{{ $a->first_name }} {{ $a->last_name }}</td>
                                    <td>{{ $a->class }}</td>
                                    <td>{{ $a->student_mobile }}</td>
                                    <td>{{ $a->student_email }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($a->status) }}</span></td>
                                    <td>{{ $a->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.admissions.show', $a) }}" class="btn btn-sm btn-info">View</a>

                                        <form action="{{ route('admin.admissions.accept', $a) }}" method="POST" style="display:inline-block">
                                            @csrf
                                            <button class="btn btn-sm btn-success" onclick="return confirm('Accept this application?')">Accept</button>
                                        </form>

                                        <form action="{{ route('admin.admissions.reject', $a) }}" method="POST" style="display:inline-block; margin-left:4px;">
                                            @csrf
                                            <input type="hidden" name="rejection_reason" value="Rejected via list">
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Reject this application?')">Reject</button>
                                        </form>

                                        <form action="{{ route('admin.admissions.destroy', $a) }}" method="POST" style="display:inline-block; margin-left:4px;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-secondary" onclick="return confirm('Delete?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $admissions->links('pagination::bootstrap-4') }}
            @else
                <div class="alert alert-info">No admissions submitted yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection
