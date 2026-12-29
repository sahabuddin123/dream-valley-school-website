@extends('admin.layouts.vali')

@section('title', 'Notices')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <h2 class="mb-0"><i class="fas fa-bullhorn"></i> School Notices</h2>
        @if(auth()->user()->hasRole(['superadmin', 'admin']))
            <a href="{{ route('admin.notices.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> <span class="d-none d-sm-inline">New Notice</span>
            </a>
        @endif
    </div>

    @forelse($notices as $notice)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-lg-8">
                        <h5 class="card-title mb-2">{{ $notice->title }}</h5>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-user"></i> {{ $notice->author->name }} • 
                            <i class="fas fa-calendar"></i> {{ $notice->created_at->format('M d, Y H:i') }}
                        </p>
                        <p class="card-text">{{ Str::limit($notice->content, 200) }}</p>
                        
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if($notice->published_at)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Published: {{ $notice->published_at->format('M d, Y') }}
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="fas fa-pencil-alt"></i> Draft
                                </span>
                            @endif
                            
                            @if($notice->hasAttachment())
                                <span class="badge bg-info">
                                    <i class="fas fa-paperclip"></i> {{ $notice->getFormattedAttachmentSize() }}
                                </span>
                            @endif
                        </div>

                        @if($notice->hasAttachment())
                            <div class="alert alert-light border border-info p-2 d-flex align-items-center gap-2">
                                <i class="fas fa-file text-info"></i>
                                <div>
                                    <small class="d-block">{{ $notice->attachment_original_name }}</small>
                                </div>
                                <a href="{{ $notice->getAttachmentUrl() }}" class="btn btn-sm btn-outline-info ms-auto">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif
                    </div>

                    @if(auth()->user()->hasRole(['superadmin', 'admin']))
                        <div class="col-12 col-lg-4">
                            <div class="d-grid gap-2 d-sm-flex justify-content-lg-end">
                                <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-sm btn-warning flex-grow-1 flex-sm-grow-0">
                                    <i class="fas fa-edit"></i> <span class="d-none d-sm-inline">Edit</span>
                                </a>
                                <form action="{{ route('admin.notices.destroy', $notice) }}" method="POST" style="display:inline;" class="w-100 w-sm-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100 w-sm-auto" onclick="return confirm('Are you sure you want to delete this notice?')">
                                        <i class="fas fa-trash"></i> <span class="d-none d-sm-inline">Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd;"></i>
                <p class="text-muted mt-3">No notices available yet.</p>
                @if(auth()->user()->hasRole(['superadmin', 'admin']))
                    <a href="{{ route('admin.notices.create') }}" class="btn btn-primary mt-2">
                        <i class="fas fa-plus"></i> Create First Notice
                    </a>
                @endif
            </div>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($notices->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $notices->links() }}
        </div>
    @endif
</div>
@endsection
