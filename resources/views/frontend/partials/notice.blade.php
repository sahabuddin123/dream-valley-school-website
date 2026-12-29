    @php
        // Use published_at instead of non-existent isActive column
        $newses = $newses ?? \App\Models\Notice::whereNotNull('published_at')->orderBy('published_at', 'desc')->take(10)->get();
    @endphp
    <div class="notice-bar" style="background: var(--primary-color)">
        <div class="container">
            <div class="d-flex align-items-center">
                <div class="notice-label">🔔 {{ app()->getLocale() === 'bn' ? 'নোটিশ' : 'Notice' }}:</div>
                <div class="marquee-container">
                    <div class="marquee">
                        @forelse ($newses as $notice)
                            <span class="marquee-item"><a href="{{ route('notice-details', $notice->id) }}" class="text-light" style="text-decoration: none">{{ $notice->title }}</a></span>
                        @empty
                            <span class="marquee-item text-light">কোনো নোটিশ নেই</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
