@extends('admin.layouts.vali')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12 col-sm-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($students) }}</div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($teachers) }}</div>
            <div class="stat-label">Total Teachers</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($parents) }}</div>
            <div class="stat-label">Active Parents</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($courses) }}</div>
            <div class="stat-label">Courses</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Student Enrollment</h5>
            </div>
            <div class="card-body">
                <canvas id="enrollmentChart" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users"></i> User Roles</h5>
            </div>
            <div class="card-body">
                @php
                    $totalForPercent = max(array_sum($roles), 1);
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Superadmin</span>
                        <span class="badge bg-danger">{{ $roles['superadmin'] ?? 0 }}</span>
                    </div>
                    <div class="progress" role="progressbar">
                        <div class="progress-bar" style="width: {{ intval((($roles['superadmin'] ?? 0) / $totalForPercent) * 100) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Teachers</span>
                        <span class="badge bg-warning">{{ $roles['teacher'] ?? 0 }}</span>
                    </div>
                    <div class="progress" role="progressbar">
                        <div class="progress-bar bg-warning" style="width: {{ intval((($roles['teacher'] ?? 0) / $totalForPercent) * 100) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Students</span>
                        <span class="badge bg-success">{{ $roles['student'] ?? 0 }}</span>
                    </div>
                    <div class="progress" role="progressbar">
                        <div class="progress-bar bg-success" style="width: {{ intval((($roles['student'] ?? 0) / $totalForPercent) * 100) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Parents</span>
                        <span class="badge bg-info">{{ $roles['parent'] ?? 0 }}</span>
                    </div>
                    <div class="progress" role="progressbar">
                        <div class="progress-bar bg-info" style="width: {{ intval((($roles['parent'] ?? 0) / $totalForPercent) * 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list"></i> Recent Activities</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Activity</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>
                                        @php $r = $user->roles->first(); @endphp
                                        <span class="badge-role badge-{{ $r?->name ?? 'user' }}">{{ $r?->display_name ?? ($r?->name ?? 'User') }}</span>
                                    </td>
                                    <td>Registered</td>
                                    <td>{{ $user->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('enrollmentChart').getContext('2d');
    const labels = {!! json_encode($labels ?? ['Jan','Feb','Mar','Apr','May','Jun']) !!};
    const dataPoints = {!! json_encode($data ?? [0,0,0,0,0,0]) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Student Enrollment',
                data: dataPoints,
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
