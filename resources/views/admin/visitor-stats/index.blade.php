@extends('admin.layouts.vali')

@section('title', 'Visitor Statistics')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Visitor Statistics</h2>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-2">Total Visitors</h6>
                            <h3 class="mb-0">{{ $stats['total_visitors'] }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-2">This Month</h6>
                            <h3 class="mb-0">{{ $stats['this_month'] }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-calendar fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-2">Today</h6>
                            <h3 class="mb-0">{{ $stats['today'] }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-sun fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Visitors -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Visitors (Last 50)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>IP Address</th>
                            <th>Page Path</th>
                            <th>User Agent</th>
                            <th>Visited At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentVisitors as $visitor)
                            <tr>
                                <td><code>{{ $visitor->ip_address }}</code></td>
                                <td>{{ $visitor->page_path ?? '/' }}</td>
                                <td><small>{{ Str::limit($visitor->user_agent, 50) }}</small></td>
                                <td><small>{{ $visitor->visited_at->format('M d, Y H:i:s') }}</small></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No visitors recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
