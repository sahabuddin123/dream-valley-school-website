@extends('admin.layouts.vali')

@section('content')
    <h1>File Manager</h1>

    <div class="mb-3">
        <form action="{{ route('admin.filemanager.upload') }}" method="POST" enctype="multipart/form-data" class="d-flex">
            @csrf
            <input type="file" name="upload" class="form-control me-2" required>
            <button class="btn btn-primary me-3">Upload</button>

            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search files..." class="form-control me-2" formmethod="get" formaction="{{ route('admin.filemanager.browse') }}">
            <button class="btn btn-outline-secondary" formmethod="get" formaction="{{ route('admin.filemanager.browse') }}">Search</button>
        </form>
    </div>

    <div class="row">
        @foreach($files as $file)
            @php
                $url = publicStorageImageUrl($file, asset('storage/'.$file));
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $size = number_format(Storage::disk('public')->size($file) / 1024, 1); // KB
            @endphp
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp','svg']))
                        <div style="height:160px; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                            <img src="{{ $url }}" class="img-fluid" style="max-height:160px; object-fit:cover;">
                        </div>
                    @else
                        <div class="card-body d-flex align-items-center justify-content-center" style="height:160px;">
                            <div class="text-center">
                                <i class="fa fa-file fa-2x"></i>
                                <div style="font-size:12px">{{ strtoupper($ext) }}</div>
                            </div>
                        </div>
                    @endif
                    <div class="card-body pt-2 pb-2">
                        <div class="small text-truncate">{{ basename($file) }}</div>
                        <div class="text-muted small">{{ $size }} KB</div>
                    </div>
                    <div class="card-footer text-center">
                        <button class="btn btn-sm btn-success me-2" onclick="selectFile('{{ $url }}')">Select</button>
                        <form action="{{ route('admin.filemanager.delete') }}" method="POST" style="display:inline-block">
                            @csrf
                            <input type="hidden" name="file" value="{{ $file }}">
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        {{ $files->appends(request()->query())->links() }}
    </div>

    <script>
        function selectFile(url) {
            // CKEditor callback
            var funcNum = '{{ $funcNum ?? '' }}';
            if (window.opener && funcNum) {
                window.opener.CKEDITOR.tools.callFunction(funcNum, url);
                window.close();
            } else {
                // fallback: open url in new tab
                window.open(url, '_blank');
            }
        }
    </script>
@endsection
