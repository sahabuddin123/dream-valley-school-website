@extends('admin.layouts.vali')

@section('title', 'Edit Event')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Edit Event</h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->categoryName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Title (Bangla)</label>
                            <input type="text" name="title_bn" class="form-control" value="{{ old('title_bn', $event->title_bn) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Title (English)</label>
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $event->title_en) }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Name</label>
                    <input type="text" name="iconName" class="form-control" value="{{ old('iconName', $event->iconName) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="datetime-local" name="eventDate" class="form-control" value="{{ old('eventDate', $event->eventDate ? $event->eventDate->format('Y-m-d\TH:i') : '') }}">
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Message (Bangla)</label>
                            <textarea name="msg_bn" class="form-control" rows="4">{{ old('msg_bn', $event->msg_bn) }}</textarea>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Message (English)</label>
                            <textarea name="msg_en" class="form-control" rows="4">{{ old('msg_en', $event->msg_en) }}</textarea>
                        </div>
                    </div>
                </div>

                @php $eventImgUrl = publicStorageImageUrl($event->eventImage); @endphp
                @if($eventImgUrl)
                    <div class="mb-3">
                        <p>Current Image:</p>
                        <img src="{{ $eventImgUrl }}" alt="{{ $event->title }}" style="max-width:200px; max-height:200px; object-fit:cover;" class="rounded">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Event Image</label>
                    <input type="file" name="eventImage" class="form-control" accept="image/*">
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="isHomepage" value="0">
                    <input type="checkbox" name="isHomepage" value="1" class="form-check-input" id="isHomepage" {{ old('isHomepage', $event->isHomepage) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isHomepage">Show on Homepage</label>
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="isActive" value="0">
                    <input type="checkbox" name="isActive" value="1" class="form-check-input" id="isActive" {{ old('isActive', $event->isActive) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
