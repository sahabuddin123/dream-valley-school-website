@extends('admin.layouts.vali')

@section('title', 'Create Job Posting')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Create Job Posting</h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <!-- NOTE: novalidate so browser doesn't try to validate hidden textareas -->
            <form id="jobForm" action="{{ route('admin.career-jobs.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Description</label>
                    <!-- removed required attribute from textarea -->
                    <textarea id="description" name="description" class="form-control" rows="5">{!! old('description') !!}</textarea>
                    <div class="invalid-feedback d-none" id="descriptionError">Job Description is required.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Requirements</label>
                    <!-- removed required attribute from textarea -->
                    <textarea id="requirements" name="requirements" class="form-control" rows="5">{!! old('requirements') !!}</textarea>
                    <div class="invalid-feedback d-none" id="requirementsError">Requirements are required.</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Salary Range</label>
                        <input type="text" name="salary_range" class="form-control" placeholder="e.g. $30,000 - $50,000" value="{{ old('salary_range') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Job Type</label>
                        <select name="job_type" class="form-control" required>
                            <option value="">-- Select --</option>
                            <option value="Full-time" {{ old('job_type') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                            <option value="Part-time" {{ old('job_type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                            <option value="Contract" {{ old('job_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                            <option value="Temporary" {{ old('job_type') == 'Temporary' ? 'selected' : '' }}>Temporary</option>
                            <option value="Internship" {{ old('job_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Application Deadline</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>

                    <div class="col-md-6 mb-3 form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.career-jobs.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Job Posting</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    let descriptionEditor = null;
    let requirementsEditor = null;

    // Create editors and keep references
    ClassicEditor
        .create(document.querySelector('#description'))
        .then(editor => { descriptionEditor = editor; })
        .catch(error => console.error(error));

    ClassicEditor
        .create(document.querySelector('#requirements'))
        .then(editor => { requirementsEditor = editor; })
        .catch(error => console.error(error));

    // Helper to show inline error
    function showInlineError(id, show) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('d-none', !show);
    }

    document.getElementById('jobForm').addEventListener('submit', function(e) {
        // Ensure editors are ready
        const descReady = Boolean(descriptionEditor);
        const reqReady = Boolean(requirementsEditor);

        // If editors not yet initialized, prevent submit
        if (!descReady || !reqReady) {
            e.preventDefault();
            alert('Editor is still loading — please wait a moment and try again.');
            return;
        }

        // Get editor HTML and trimmed text (strip HTML tags for emptiness check)
        const descData = descriptionEditor.getData() ? descriptionEditor.getData().trim() : '';
        const reqData = requirementsEditor.getData() ? requirementsEditor.getData().trim() : '';

        // Simple emptiness check: remove HTML tags & whitespace
        function isEmptyHtml(html) {
            const tmp = document.createElement('div');
            tmp.innerHTML = html;
            return tmp.textContent.trim().length === 0;
        }

        let hasError = false;

        if (!descData || isEmptyHtml(descData)) {
            e.preventDefault();
            showInlineError('descriptionError', true);
            // focus editor
            descriptionEditor.editing.view.focus();
            hasError = true;
        } else {
            showInlineError('descriptionError', false);
        }

        if (!reqData || isEmptyHtml(reqData)) {
            e.preventDefault();
            showInlineError('requirementsError', true);
            if (!hasError) {
                // focus requirements only if description was OK
                requirementsEditor.editing.view.focus();
            }
            hasError = true;
        } else {
            showInlineError('requirementsError', false);
        }

        if (hasError) {
            return false;
        }

        // Inject editor HTML into the textarea so the server receives it
        document.querySelector('#description').value = descData;
        document.querySelector('#requirements').value = reqData;

        // allow normal submit
    });
</script>
@endpush
