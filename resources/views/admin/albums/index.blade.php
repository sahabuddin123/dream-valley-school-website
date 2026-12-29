@extends('admin.layouts.vali')

@section('title', 'Album Items')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Album Items</h2>
        <a href="{{ route('admin.albums.create') }}" class="btn btn-primary">New Album Item</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($albums as $album)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    @php $albumImgUrl = publicStorageImageUrl($album->image); @endphp
                    @if($albumImgUrl)
                        <img src="{{ $albumImgUrl }}" alt="{{ $album->title }}" style="height:64px; width:64px; object-fit:cover;" class="rounded">
                    @else
                        <i class="fas fa-image fa-2x text-muted"></i>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <h5 class="mb-0">{{ $album->title }}</h5>
                    <small class="text-muted">{{ optional($album->gallery)->title }}</small>
                </div>
                <div class="text-end">
                    <span class="badge album-status {{ $album->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $album->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="mt-2">
                        <button class="btn btn-sm btn-outline-secondary js-toggle-active" data-url="{{ route('admin.albums.toggleActive', $album) }}" data-id="{{ $album->id }}" title="Toggle Active">@if($album->is_active)<i class="fas fa-eye-slash"></i>@else<i class="fas fa-eye"></i>@endif</button>
                        <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.albums.destroy', $album) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No album items found. <a href="{{ route('admin.albums.create') }}">Create one</a></div>
    @endforelse

    <div class="d-flex justify-content-center">{{ $albums->links('pagination::bootstrap-4') }}</div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const token = '{{ csrf_token() }}';

    function findCard(el) {
        return el.closest('.card');
    }

    document.querySelectorAll('.js-toggle-active').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            const url = btn.getAttribute('data-url');
            const card = findCard(btn);
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(function(res){
                return res.json();
            }).then(function(json){
                if (json && json.success) {
                    // Update badge and button icon
                    const badge = card.querySelector('.album-status');
                    if (json.is_active) {
                        badge.classList.remove('bg-secondary');
                        badge.classList.add('bg-success');
                        badge.textContent = 'Active';
                        btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    } else {
                        badge.classList.remove('bg-success');
                        badge.classList.add('bg-secondary');
                        badge.textContent = 'Inactive';
                        btn.innerHTML = '<i class="fas fa-eye"></i>';
                    }
                } else {
                    alert('Unable to toggle.');
                }
            }).catch(function(){
                alert('Request failed.');
            });
        });
    });
});
</script>
</script>
@endpush
