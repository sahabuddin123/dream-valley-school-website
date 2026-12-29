@extends('frontend.app')

@section('title', 'অধ্যক্ষের বার্তা - ড্রিম ভ্যালি স্কুল')

@section('content')
@section('page_header_title', 'অধ্যক্ষের বার্তা')
@section('page_header_subtitle', 'অধ্যক্ষ,')
@section('page_header_icon', 'fas fa-envelope-open')
 <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm mb-5">
                    <div class="card-body p-5">
                        @if($founder)
                            <div class="row">
                                <div class="col-md-4 mb-4 mb-md-0 text-center">
                                    <img src="{{ publicStorageImageUrl($founder->image, asset('frontend/assets/img/placeholders/profile-avatar.svg')) }}" alt="{{ $founder->name }}"
                                        class="img-fluid rounded profile-image mb-3"
                                        style="max-width: 200px;object-fit:cover;height:auto;">
                                    <h4>{{ $founder->name }}</h4>
                                    <p class="text-muted">{{ $founder->title }}</p>
                                    <p class="text-muted">{{ strip_tags($founder->designation) }}</p>
                                </div>
                                <div class="col-md-8">
                                    <div class="message-content">
                                        <div class="mb-4 text-md-start text-center">
                                            <h2>বাণী</h2>
                                        </div>

                                        @php $locale = app()->getLocale(); @endphp
                                        <div class="mb-4 text-md-start text-center">
                                            <h2>{{ $locale === 'bn' ? 'বাণী' : 'Message' }}</h2>
                                        </div>

                                        @if($locale === 'bn')
                                            @if(!empty($founder->msg_bn))
                                                <p class="text-justify">{!! sanitizeRichHtml($founder->msg_bn) !!}</p>
                                            @elseif(!empty($founder->msg))
                                                <p class="text-justify">{!! sanitizeRichHtml($founder->msg) !!}</p>
                                            @endif
                                        @else
                                            @if(!empty($founder->msg_en))
                                                <p class="text-justify">{!! sanitizeRichHtml($founder->msg_en) !!}</p>
                                            @elseif(!empty($founder->msg))
                                                <p class="text-justify">{!! sanitizeRichHtml($founder->msg) !!}</p>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <h4 class="mb-3">Message not available</h4>
                                <p class="text-muted">The principal's message is not published yet. Please check back later.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
