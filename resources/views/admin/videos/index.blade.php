@extends('admin.layouts.vali')

@section('title', 'Video Gallery')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Video Gallery</h2>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">Add Video</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Youtube URL</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($videos as $video)
                        <tr>
                            <td>{{ $video->id }}</td>
                            <td>{{ $video->title }}</td>
                            <td style="max-width:320px; overflow:hidden">{{ $video->youtube_url }}</td>
                            <td>{{ $video->is_published ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $videos->links() }}
        </div>
    </div>
</div>

@endsection
