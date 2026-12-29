@extends('admin.layouts.vali')

@section('title', 'Academic Calendar')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
        <div>
            <h2 class="mb-1"><i class="fas fa-calendar-alt"></i> Academic Calendar (Holiday List)</h2>
            <p class="text-muted small mb-0">Manage the DB-driven Holiday List shown on <a href="{{ route('calendar-school') }}" target="_blank">/calendar-school</a>. School events are managed separately in <a href="{{ route('admin.events.index') }}">Events</a>.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.academic-holidays.create', ['year' => $year]) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Holiday
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Active Academic Year Setting --}}
    <div class="card mb-4">
        <div class="card-header bg-light fw-semibold">
            <i class="fas fa-sliders-h me-1"></i> Active Academic Calendar Year
        </div>
        <div class="card-body">
            <form action="{{ route('admin.academic-holidays.settings') }}" method="POST" class="row g-2 align-items-end">
                @csrf
                @method('PUT')
                <div class="col-md-3">
                    <label class="form-label">Active Year</label>
                    <input type="number" name="academic_calendar_year" class="form-control" min="2020" max="2100" value="{{ old('academic_calendar_year', $calSettings['academic_calendar_year']) }}" required>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Active Year</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Holidays Table --}}
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 d-inline"><i class="fas fa-umbrella-beach me-1 text-primary"></i> Holiday List ({{ $year }})</h5>
                <span class="badge bg-success ms-2">Total: {{ $totalHolidayDays }} Days (Excl. Reserved)</span>
                @if($reservedDays > 0)
                    <span class="badge bg-secondary ms-1">Reserved: {{ $reservedDays }} Days</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2">
                <form method="GET" action="{{ route('admin.academic-holidays.index') }}" class="d-flex align-items-center gap-2">
                    <label class="small text-muted mb-0">Filter Year:</label>
                    <select name="year" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        @foreach($availableYears as $y)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;" class="text-center">Order</th>
                            <th>Holiday (Bangla / English)</th>
                            <th>Date &amp; Day (Bangla / English)</th>
                            <th class="text-center" style="width: 90px;">Days</th>
                            <th class="text-center" style="width: 120px;">Status</th>
                            <th class="text-end" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidays as $h)
                            <tr>
                                <td class="text-center fw-semibold">{{ $h->sort_order }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $h->title_bn }}</div>
                                    <small class="text-muted">{{ $h->title_en }}</small>
                                    @if($h->is_reserved)
                                        <span class="badge bg-warning text-dark ms-1">Reserved</span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $h->date_text_bn }}</div>
                                    <small class="text-muted">{{ $h->date_text_en }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ $h->days }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $h->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $h->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.academic-holidays.edit', $h) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.academic-holidays.destroy', $h) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this holiday?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No holidays added for {{ $year }} yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
