@extends('frontend.app')

@section('title', 'নোটিশ বোর্ড - ড্রিম ভ্যালি স্কুল')

@section('content')
    @include('frontend.partials.pageheader', ['title' => 'নোটিশ', 'subtitle' => '', 'icon' => 'fas fa-bullhorn'])
    <!-- History Section -->
    <section class="section bg-light pt-5">
        <div class="container">
            <!-- Search and Filter -->
            <div class="card shadow-sm mb-5">
                <div class="card-body p-4">
                    <h4 class="mb-4">Search &amp; Filter Notices</h4>
                    <form action="{{ route('notice-search') }}" method="post">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-10">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="notice-search" name="search"
                                        placeholder="Search notices..." value="">
                                </div>
                            </div>
                          
                            <div class="col-md-2">
                                <button type="submit" class="btn w-100"
                                    style="background-color: var(--dark-color); color: #f1f1f1;">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Notices List -->
            <div class="notice-boards">
                <ul class="notice-list list-unstyled">
                    @foreach ($notices as $notice)
                    <li class="notice-items mb-4" data-category="noticeboard">
                        
                            <div class="d-md-flex justify-content-between align-items-center mb-3">
                                <h4 class="notice-title">{{ $notice->title }}</h4>
                                <span class="notice-dates"><i class="far fa-calendar-alt me-2"></i>
                                    @php
                                        $publish = date('M d, Y', strtotime($notice->published_at));

                                    @endphp
                                    {{ $publish }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="notice-category">
                                    <i class="fas fa-info-circle me-1"></i> {{ app()->getLocale() === 'bn' ? 'নোটিশবোর্ড' : 'Noticeboard' }}
                                </span>
                                <a href="{{ route('notice-details', $notice->id) }}"
                                    class="btn btn-sm btn-outline-primary">{{ app()->getLocale() === 'bn' ? 'বিস্তারিত পড়ুন' : 'Read More' }}</a>
                            </div>
                    </li>
                    @endforeach
                </ul>
                <div class="pagination-wrapper mt-4">
                    {{ $notices->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
