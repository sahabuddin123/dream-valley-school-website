@extends('frontend.app')

@section('title', isset($founder) ? $founder->localized('name') . ' - Dream Valley School' : 'Chairman Message - Dream Valley School')

@section('page_header_title', isset($founder) ? $founder->localized('name') : (app()->getLocale() === 'bn' ? 'চেয়ারম্যানের বার্তা' : 'Chairman\'s Message'))
@section('page_header_subtitle', isset($founder) ? $founder->localized('designation') : (app()->getLocale() === 'bn' ? 'চেয়ারম্যান, গোল্ডেন মিডিয়া কর্পোরেশন। প্রতিষ্ঠাতা, ড্রিম ভ্যালি স্কুল।' : 'Chairman, Golden Media Corporation. Founder, Dream Valley School.'))
@section('page_header_icon', 'fas fa-envelope-open')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm mb-5">
                <div class="card-body p-5">
                    @if ($founder)
                        <div class="row">
                            <div class="col-md-4 mb-4 mb-md-0 text-center">
                                <div class="text-center shadow">
                                    <img src="{{ publicStorageImageUrl($founder->image, asset('frontend/assets/img/placeholders/profile-avatar.svg')) }}" alt="{{ $founder->localized('name') }}"
                                        class="img-fluid rounded profile-image mb-3"
                                        style="max-width: 200px;object-fit:cover;height:auto;">
                                    <h4>{{ $founder->localized('name') }}</h4>
                                    @if($founder->localized('title'))
                                        {{-- <p class="text-muted">{{ $founder->localized('title') }}</p> --}}
                                    @endif
                                    <p class="text-muted mt-1" style="padding-bottom: 2rem">{{ strip_tags($founder->localized('designation')) }} <br>
                                        {{ app()->getLocale() === 'bn' ? 'ড্রিম ভ্যালি স্কুল' : 'Dream Valley School' }}
                                        <br>

                                        {{ app()->getLocale() === 'bn' ? 'চারবাটা, সুবর্ণচর, নোয়াখালী.' : 'Charbata, Subarnachar, Noakhali.' }}

                                    </p>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="message-content">
                                    {{-- <div class="mb-4 text-md-start text-center">
                                            <h2>বাণী</h2>
                                        </div> --}}

                                    @php $locale = app()->getLocale(); @endphp
                                    <div class="mb-4 text-md-start text-center">
                                        <h2>{{ $locale === 'bn' ? 'বাণী' : 'Message' }}</h2>
                                    </div>

                                    @if ($locale === 'bn')
                                        @if (!empty($founder->msg_bn))
                                            <p class="text-justify">{!! sanitizeRichHtml($founder->msg_bn) !!}</p>
                                        @elseif(!empty($founder->msg))
                                            <p class="text-justify">{!! sanitizeRichHtml($founder->msg) !!}</p>
                                        @endif
                                    @else
                                        @if (!empty($founder->msg_en))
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
                            <p class="text-muted">The chairman's message is not published yet. Please check back later.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
