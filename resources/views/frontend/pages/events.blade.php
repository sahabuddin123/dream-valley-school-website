@extends('frontend.app')

@section('title', 'ইভেন্ট - Green Future School & College')

@section('page_header_title', 'ইভেন্ট')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-calendar')

@section('content')

    {{-- ইভেন্ট --}}
    <section class="section bg-light pt-5">
        <div class="container">
            <div class="section-title">
                <h2><i class="fas fa-newspaper"></i> Latest Events</h2>
                <p>Stay updated with the latest happenings at our school</p>
            </div>
            <div class="category-filter">
                <button class="btn btn-primary filter-btn" data-category="all"
                    style="background-color: var(--primary-color); border: none;">All</button>
                @foreach ($events as $items)
                    <button class="btn btn-outline-secondary filter-btn"
                        data-category="eventdata{{ $items->category_id }}">{{ $items->category->localized('categoryName') }}</button>
                @endforeach

            </div>

            <div class="row" id="newsCardsContainer">
                @foreach ($events as $event)
                    <div class="col-md-6 col-lg-4 mb-4 news-item" data-category="eventdata{{ $event->category_id }}">
                        <div class="news-card">
                            <img src="{{ publicStorageImageUrl($event->eventImage, asset('frontend/assets/img/placeholders/event-placeholder.svg')) }}" alt="{{ $event->title }}">
                            <div class="news-card-body">
                                <span class="news-category"><i class="{{ $event->category->iconName }}"></i>
                                    {{ $event->category->localized('categoryName') }}</span>
                                <h4><i class="{{ $event->iconName }}"></i> {{ $event->title }}</h4>
                                <small class="text-muted"><i class="fas fa-calendar"></i>
                                    {{ date('F d, Y h:i A', strtotime($event->eventDate)) }}</small>
                                <br><br>
                                <a href="{{ route('event-details', $event->id) }}" class="read-more"><i
                                        class="fas fa-arrow-right"></i> ইভেন্ট বিস্তারিত</a>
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
