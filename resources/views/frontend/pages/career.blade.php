@extends('frontend.app')

@section('title', 'Career Opportunities')

@section('page_header_title', 'ক্যারিয়ার সুযোগ')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-briefcase')

@section('content')
    <style>
        .job-card {
            transition: all 0.3s ease;
            border-left: 4px solid #81c244;
        }

        .job-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .job-type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .job-type-full-time {
            background-color: #d4edda;
            color: #155724;
        }

        .job-type-part-time {
            background-color: #cce5ff;
            color: #004085;
        }

        .job-type-contract {
            background-color: #fff3cd;
            color: #856404;
        }

        .job-type-internship {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .no-jobs {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .job-meta {
            font-size: 14px;
            color: #666;
            margin-top: 10px;
        }
    </style>

    {{-- <div class="container my-5"> --}}
    <!-- page-header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="page-header-title aos-init aos-animate" data-aos="fade-right">Career Opportunities</h1>
                    <p>Join our growing team</p>

                </div>

                <div class="col-lg-5 d-none d-lg-block text-end aos-init aos-animate" data-aos="fade-left"
                    data-aos-delay="300">
                    <div class="display-1 opacity-80 page-header-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Shape -->
        <svg class="page-header-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none">
            <path fill="#3D2316" fill-opacity="1"
                d="M0,32L60,42.7C120,53,240,75,360,69.3C480,64,600,32,720,21.3C840,11,960,21,1080,26.7C1200,32,1320,32,1380,32L1440,32L1440,70L1380,70C1320,70,1200,70,1080,70C960,70,840,70,720,70C600,70,480,70,360,70C240,70,120,70,60,70L0,70Z">
            </path>
        </svg>
    </div>

    <section class="section bg-light pt-5">
        <div class="container">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                @forelse($jobs as $job)
                    <div class="col-md-6 mb-4">
                        <div class="card job-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0" style="color: var(--dark-color)">{{ $job->title }}</h5>
                                    <span
                                        class="job-type-badge job-type-{{ strtolower(str_replace('-', '', $job->job_type)) }}">
                                        {{ $job->job_type }}
                                    </span>
                                </div>

                                <p class="text-muted mb-3" style="font-size: 14px;">{{ Str::limit(strip_tags($job->description), 100) }}</p>

                                @if ($job->salary_range)
                                    <p class="mb-2"><strong>Salary {{ $job->salary_range }} BDT</strong></p>
                                @endif

                                <div class="job-meta">
                                    @if ($job->deadline)
                                        @if ($job->deadline->isPast())
                                            <p class="text-danger"><i class="fas fa-calendar-times"></i> Deadline Passed</p>
                                        @else
                                            <p><i class="fas fa-calendar"></i> Deadline:
                                                {{ $job->deadline->format('M d, Y') }}</p>
                                        @endif
                                    @else
                                        <p><i class="fas fa-calendar"></i> No Deadline</p>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top">
                                @if ($job->deadline && !$job->deadline->isPast())
                                    <a href="{{ route('career-details', $job->id) }}" class="btn w-100" style="background: var(--primary-color); color: #fff;">
                                        View & Apply
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm w-100" disabled>
                                        Deadline Passed
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="no-jobs">
                            <h4>No Job Openings</h4>
                            <p class="text-muted">Check back soon for new opportunities!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- @include('frontend.visitor-tracker', [
    'stats' => $stats,
    'recentVisitors' => $recentVisitors ?? []
]) --}}
@endsection
