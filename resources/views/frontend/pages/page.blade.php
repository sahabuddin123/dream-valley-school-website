@extends('frontend.app')

@section('title', 'আমাদের ইতিহাস - ড্রিম ভ্যালি স্কুল')

@section('page_header_title', 'Our History')
@section('page_header_subtitle', '')
@section('page_header_icon', 'fas fa-info-circle')

@section('content')
    <!-- History Section -->
    <section class="section bg-light my-5 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm mb-5">
                        <div class="card-body p-5">
                            <div class="section-title mb-4 text-center">
                                <h2>{{ $page->localized('title') }}</h2>
                            </div>

                            <div class="row mb-5">

                                <div class="col-md-12" id="details">
                                    @if ($page->cover_image)
                                        <img src="{{ asset('storage/' . $page->cover_image) }}" class="img-fluid mb-3"
                                            alt="{{ $page->localized('title') }}">
                                    @endif
                                    <div class="history-content">{!! sanitizeRichHtml($page->localized('content')) !!}</div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
