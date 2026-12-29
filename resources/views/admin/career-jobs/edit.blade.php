@extends('admin.layouts.vali')

@section('title', 'Edit Job Posting')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="mb-4">
        <h2 class="mb-0">Edit Job Posting</h2>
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
            <!-- novalidate to avoid browser trying to focus hidden textareas -->
            <form id="jobForm" action="{{ route('admin.career-jobs.update', $careerJob) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $careerJob->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Description</label>
                    <!-- removed required attribute -->
                    <textarea id="description" name="description" class="form-control" rows="5">{!! old('description', $careerJob->description) !!}</textarea>
                    <div class="invalid-feedback d-none" id="descriptionError">Job Description is required.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Requirements</label>
                    <!-- removed required attribute -->
                    <textarea id="requirements" name="requirements" class="form-control" rows="5">{!! old('requirements', $careerJob->requirements) !!}</textarea>
                    <div class="invalid-feedback d-none" id="requirementsError">Requirements are required.</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Salary Range</label>
                        <input type="text" name="salary_range" class="form-control" placeholder="e.g. $30,000 - $50,000" value="{{ old('salary_range', $careerJob->salary_range) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Job Type</label>
                        <select name="job_type" class="form-control" required>
                            <option value="">-- Select --</option>
                            <option value="Full-time" {{ old('job_type', $careerJob->job_type) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                            <option value="Part-time" {{ old('job_type', $careerJob->job_type) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                            <option value="Contract" {{ old('job_type', $careerJob->job_type) == 'Contract' ? 'selected' : '' }}>Contract</option>
                            <option value="Temporary" {{ old('job_type', $careerJob->job_type) == 'Temporary' ? 'selected' : '' }}>Temporary</option>
                            <option value="Internship" {{ old('job_type', $careerJob->job_type) == 'Internship' ? 'selected' : '' }}>Internship</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Application Deadline</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $careerJob->deadline?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6 mb-3 form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $careerJob->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('admin.career-jobs.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Update Job Posting</button>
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

    ClassicEditor
        .create(document.querySelector('#description'))
        .then(editor => { descriptionEditor = editor; })
        .catch(error => console.error(error));

    ClassicEditor
        .create(document.querySelector('#requirements'))
        .then(editor => { requirementsEditor = editor; })
        .catch(error => console.error(error));

    function showInlineError(id, show) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('d-none', !show);
    }

    document.getElementById('jobForm').addEventListener('submit', function(e) {
        // Wait for editors to be ready
        if (!descriptionEditor || !requirementsEditor) {
            e.preventDefault();
            alert('Editor is still loading — please wait a moment and try again.');
            return;
        }

        const descHtml = descriptionEditor.getData() ? descriptionEditor.getData().trim() : '';
        const reqHtml = requirementsEditor.getData() ? requirementsEditor.getData().trim() : '';

        function isEmptyHtml(html) {
            const tmp = document.createElement('div');
            tmp.innerHTML = html;
            return tmp.textContent.trim().length === 0;
        }

        let hasError = false;

        if (!descHtml || isEmptyHtml(descHtml)) {
            e.preventDefault();
            showInlineError('descriptionError', true);
            descriptionEditor.editing.view.focus();
            hasError = true;
        } else {
            showInlineError('descriptionError', false);
        }

        if (!reqHtml || isEmptyHtml(reqHtml)) {
            e.preventDefault();
            showInlineError('requirementsError', true);
            if (!hasError) requirementsEditor.editing.view.focus();
            hasError = true;
        } else {
            showInlineError('requirementsError', false);
        }

        if (hasError) return false;

        // Inject editor HTML content into the textarea so server receives it
        document.querySelector('#description').value = descHtml;
        document.querySelector('#requirements').value = reqHtml;
        // allow form to submit normally
    });
</script>
@endpush
