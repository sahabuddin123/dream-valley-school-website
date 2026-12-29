@extends('admin.layouts.vali')

@section('title', $holiday->exists ? 'Edit Holiday' : 'Add Holiday')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0"><i class="fas fa-calendar-day me-1"></i> {{ $holiday->exists ? 'Edit Holiday' : 'Add Holiday' }}</h2>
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
            <form action="{{ $holiday->exists ? route('admin.academic-holidays.update', $holiday) : route('admin.academic-holidays.store') }}" method="POST">
                @csrf
                @if($holiday->exists)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                        <input type="number" name="year" class="form-control" min="2020" max="2100" value="{{ old('year', $holiday->year ?? 2027) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Number of Days <span class="text-danger">*</span></label>
                        <input type="number" name="days" class="form-control" min="1" max="365" value="{{ old('days', $holiday->days ?? 1) }}" required>
                        <small class="text-muted">Automatically summed in the Total Holidays footer.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Sort Order <span class="text-danger">*</span></label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $holiday->sort_order ?? 1) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Holiday Name (Bangla) <span class="text-danger">*</span></label>
                        <input type="text" name="title_bn" class="form-control" value="{{ old('title_bn', $holiday->title_bn) }}" placeholder="যেমন: শবে মেরাজ" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Holiday Name (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $holiday->title_en) }}" placeholder="e.g., Shab-e-Miraj" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date &amp; Day (Bangla) <span class="text-danger">*</span></label>
                        <input type="text" name="date_text_bn" class="form-control" value="{{ old('date_text_bn', $holiday->date_text_bn) }}" placeholder="যেমন: ০৬ জানুয়ারি, বুধবার" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date &amp; Day (English) <span class="text-danger">*</span></label>
                        <input type="text" name="date_text_en" class="form-control" value="{{ old('date_text_en', $holiday->date_text_en) }}" placeholder="e.g., 06 January, Wednesday" required>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="is_reserved" value="0">
                    <input type="checkbox" name="is_reserved" value="1" class="form-check-input" id="is_reserved" {{ old('is_reserved', $holiday->is_reserved) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_reserved">Reserved Holiday (excluded from main total count, e.g., Head of Institution's Reserved Holidays)</label>
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $holiday->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active (Show on website)</label>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.academic-holidays.index', ['year' => $holiday->year ?? 2027]) }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">{{ $holiday->exists ? 'Update Holiday' : 'Add Holiday' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
