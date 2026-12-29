@extends('frontend.app')

@section('title', app()->getLocale() === 'bn' ? 'ইভেন্ট - ড্রিম ভ্যালি স্কুল' : 'Events - Dream Valley School')

@section('page_header_title', app()->getLocale() === 'bn' ? 'ইভেন্ট' : 'Events')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-calendar')

@section('content')
    @php
        $isBn = app()->getLocale() === 'bn';
        $eventCategories = $events->getCollection()->pluck('category')->filter()->unique('id');
    @endphp

    {{-- ইভেন্ট --}}
    <section class="section bg-light pt-5 pb-5">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-newspaper"></i> {{ $isBn ? 'স্কুলের ইভেন্টসমূহ' : 'Latest & Academic Events' }}</h2>
                <p>{{ $isBn ? 'ড্রিম ভ্যালি স্কুলের একাডেমিক ও সহশিক্ষা ইভেন্টসমূহ দেখুন।' : 'Stay updated with the latest and upcoming academic events at our school.' }}</p>
            </div>

            @php
                $monthlyNote = $isBn
                    ? setting('academic_calendar_note_bn', 'প্রত্যেক মাসের ১ম শনিবার — Teachers and Parents Collaboration।')
                    : setting('academic_calendar_note_en', 'Every 1st Saturday of the month — Teachers and Parents Collaboration.');
            @endphp
            @if(!empty($monthlyNote))
                <div class="alert alert-success border-start border-4 border-success mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <i class="fas fa-handshake me-2"></i>
                        <strong>{{ $isBn ? 'নিয়মিত মাসিক কার্যক্রম:' : 'Monthly Program:' }}</strong> {{ $monthlyNote }}
                    </div>
                    <a href="{{ route('calendar-school') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-calendar-alt me-1"></i> {{ $isBn ? 'একাডেমিক ক্যালেন্ডার দেখুন' : 'View Academic Calendar' }}
                    </a>
                </div>
            @endif

            <div class="category-filter">
                <button class="btn btn-primary filter-btn" data-category="all"
                    style="background-color: var(--primary-color); border: none;">{{ $isBn ? 'সব' : 'All' }}</button>
                @foreach ($eventCategories as $cat)
                    <button class="btn btn-outline-secondary filter-btn"
                        data-category="eventdata{{ $cat->id }}">{{ $cat->localized('categoryName') }}</button>
                @endforeach
            </div>

            <div class="row" id="newsCardsContainer">
                @foreach ($events as $event)
                    <div class="col-md-6 col-lg-4 mb-4 news-item" data-category="eventdata{{ $event->category_id }}">
                        <div class="news-card h-100">
                            <img src="{{ publicStorageImageUrl($event->eventImage, asset('frontend/assets/img/placeholders/event-placeholder.svg')) }}" alt="{{ $event->localized('title') }}">
                            <div class="news-card-body">
                                <span class="news-category"><i class="{{ optional($event->category)->iconName }}"></i>
                                    {{ optional($event->category)->localized('categoryName') }}</span>
                                <h4><i class="{{ $event->iconName }}"></i> {{ $event->localized('title') }}</h4>
                                <small class="text-muted"><i class="fas fa-calendar"></i>
                                    {{ date('F d, Y', strtotime($event->eventDate)) }}</small>
                                <br><br>
                                <a href="{{ route('event-details', $event->id) }}" class="read-more"><i
                                        class="fas fa-arrow-right"></i> {{ $isBn ? 'ইভেন্ট বিস্তারিত' : 'Event Details' }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination-wrapper mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </section>
@endsection
