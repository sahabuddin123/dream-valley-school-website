@extends('admin.layouts.vali')

@section('content')
    <div class="page-title">
        <div class="row">
            <div class="col-md-6">
                <h1>Pages</h1>
            </div>
            <div class="col-md-6 text-right">
                <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">Create Page</a>
            </div>
        </div>
    </div>

    <div class="tile">
        <div class="tile-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Active</th>
                        <th>Default</th>
                        <th>Created</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pages as $p)
                        <tr>
                            <td>{{ $p->title }}</td>
                            <td>{{ $p->slug }}</td>
                            <td>{{ $p->is_active ? 'Yes' : 'No' }}</td>
                            <td>{!! $p->is_default ? '<span class="badge bg-success">Default</span>' : '<span class="badge bg-secondary">Custom</span>' !!}</td>
                            <td>{{ $p->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                                @unless($p->is_default)
                                    <form action="{{ route('admin.pages.destroy', $p) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete page?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $pages->links() }}
        </div>
    </div>
@endsection
