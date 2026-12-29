@extends('admin.layouts.vali')

@section('title', 'Events')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Events</h2>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">New Event</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($events as $event)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        @php $eventImgUrl = publicStorageImageUrl($event->eventImage); @endphp
                        @if($eventImgUrl)
                            <img src="{{ $eventImgUrl }}" alt="{{ $event->title }}" style="width:96px;height:64px;object-fit:cover;" class="rounded">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:96px;height:64px;">
                                <i class="fas fa-calendar fa-2x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-0">{{ $event->title }}</h5>
                        <small class="text-muted">{{ optional($event->category)->categoryName }} • {{ $event->eventDate ? $event->eventDate->format('M d, Y') : 'No date' }}</small>
                    </div>
                    <div class="text-end">
                        @if($event->show_in_calendar)
                            <span class="badge bg-info text-dark">Calendar {{ $event->calendar_year ?: '' }}</span>
                        @endif
                        @if($event->isHomepage)
                            <span class="badge bg-warning">Homepage</span>
                        @endif
                        @if($event->isActive)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                        <div class="mt-2">
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No events found. <a href="{{ route('admin.events.create') }}">Create one</a></div>
    @endforelse

    <div class="d-flex justify-content-center">{{ $events->links('pagination::bootstrap-4') }}</div>
</div>
@endsection
