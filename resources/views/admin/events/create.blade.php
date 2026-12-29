@extends('admin.layouts.vali')

@section('title', 'Create Event')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Create Event</h2>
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
            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->categoryName }}</option>
                            {{-- Use English category name in admin event selectors; localized display is handled in frontend --}}
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Title (Bangla)</label>
                            <input type="text" name="title_bn" class="form-control" value="{{ old('title_bn') }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Title (English)</label>
                            <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Name</label>
                    <input type="text" name="iconName" class="form-control" value="{{ old('iconName') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="datetime-local" name="eventDate" class="form-control" value="{{ old('eventDate') }}">
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Message (Bangla)</label>
                            <textarea name="msg_bn" class="form-control" rows="4">{{ old('msg_bn') }}</textarea>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Message (English)</label>
                            <textarea name="msg_en" class="form-control" rows="4">{{ old('msg_en') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Image</label>
                    <input type="file" name="eventImage" class="form-control" accept="image/*">
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="isHomepage" value="0">
                    <input type="checkbox" name="isHomepage" value="1" class="form-check-input" id="isHomepage" {{ old('isHomepage') ? 'checked' : '' }}>
                    <label class="form-check-label" for="isHomepage">Show on Homepage</label>
                </div>

                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="form-check mb-2">
                        <input type="hidden" name="show_in_calendar" value="0">
                        <input type="checkbox" name="show_in_calendar" value="1" class="form-check-input" id="show_in_calendar" {{ old('show_in_calendar') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="show_in_calendar">Show in Academic Calendar (/calendar-school)</label>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-2">
                            <label class="form-label small">Calendar Year</label>
                            <input type="number" name="calendar_year" class="form-control form-control-sm" value="{{ old('calendar_year', setting('academic_calendar_year', 2027)) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="{{ old('sort_order', 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Calendar Date Label (Bangla)</label>
                            <input type="text" name="date_text_bn" class="form-control form-control-sm" value="{{ old('date_text_bn') }}" placeholder="যেমন: ৫ জানুয়ারি (মঙ্গলবার)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Calendar Date Label (English)</label>
                            <input type="text" name="date_text_en" class="form-control form-control-sm" value="{{ old('date_text_en') }}" placeholder="e.g., 05 January (Tuesday)">
                        </div>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="isActive" value="0">
                    <input type="checkbox" name="isActive" value="1" class="form-check-input" id="isActive" {{ old('isActive', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Active</label>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
