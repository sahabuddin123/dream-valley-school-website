@extends('admin.layouts.vali')

@section('title', 'Edit Admission - ' . $admission->reference_number)

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit Admission - {{ $admission->reference_number }}</h2>
        <a href="{{ route('admin.admissions.show', $admission) }}" class="btn btn-secondary btn-sm">← Cancel</a>
    </div>

    @if(count($errors) > 0)
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors as $error)
                    <li>{{ $error[0] ?? $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.admissions.update', $admission) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Academic Details -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Academic Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Class</label>
                        @php
                            $classOptions = json_decode(setting('options_classes', json_encode(config('settings.classes'))), true) ?: config('settings.classes');
                            $selectedClass = old('class', $admission->class);
                        @endphp
                        <select name="class" class="form-select @error('class') is-invalid @enderror">
                            <option value="">-- Select Class --</option>
                            @foreach($classOptions as $opt)
                                <option value="{{ $opt }}" {{ (string)$selectedClass === (string)$opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Section</label>
                        @php
                            $sectionOptions = json_decode(setting('options_sections', json_encode(config('settings.sections'))), true) ?: config('settings.sections');
                            $selectedSection = old('section', $admission->section);
                        @endphp
                        <select name="section" class="form-select @error('section') is-invalid @enderror">
                            <option value="">-- Select Section --</option>
                            @foreach($sectionOptions as $sec)
                                <option value="{{ $sec }}" {{ $selectedSection === $sec ? 'selected' : '' }}>{{ $sec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Category</label>
                        @php
                            $categoryOptions = json_decode(setting('options_categories', json_encode(config('settings.categories'))), true) ?: config('settings.categories');
                            $selectedCategory = old('category', $admission->category);
                        @endphp
                        <select name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach($categoryOptions as $opt)
                                <option value="{{ $opt }}" {{ $selectedCategory === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Admission Date</label>
                        <input type="date" name="admission_date" class="form-control @error('admission_date') is-invalid @enderror" 
                               value="{{ old('admission_date', $admission->admission_date?->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                               value="{{ old('first_name', $admission->first_name) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                               value="{{ old('last_name', $admission->last_name) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Full Name (Bangla)</label>
                        <input type="text" name="full_name_bn" class="form-control @error('full_name_bn') is-invalid @enderror" 
                               value="{{ old('full_name_bn', $admission->full_name_bn) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                            <option value="">-- Select --</option>
                            <option value="Male" @selected(old('gender', $admission->gender) === 'Male')>Male</option>
                            <option value="Female" @selected(old('gender', $admission->gender) === 'Female')>Female</option>
                            <option value="Other" @selected(old('gender', $admission->gender) === 'Other')>Other</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="birthday" class="form-control @error('birthday') is-invalid @enderror" 
                               value="{{ old('birthday', $admission->birthday?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-control @error('blood_group') is-invalid @enderror">
                            <option value="">-- Select --</option>
                            <option value="A+" @selected(old('blood_group', $admission->blood_group) === 'A+')>A+</option>
                            <option value="A-" @selected(old('blood_group', $admission->blood_group) === 'A-')>A-</option>
                            <option value="B+" @selected(old('blood_group', $admission->blood_group) === 'B+')>B+</option>
                            <option value="B-" @selected(old('blood_group', $admission->blood_group) === 'B-')>B-</option>
                            <option value="AB+" @selected(old('blood_group', $admission->blood_group) === 'AB+')>AB+</option>
                            <option value="AB-" @selected(old('blood_group', $admission->blood_group) === 'AB-')>AB-</option>
                            <option value="O+" @selected(old('blood_group', $admission->blood_group) === 'O+')>O+</option>
                            <option value="O-" @selected(old('blood_group', $admission->blood_group) === 'O-')>O-</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Mother Tongue</label>
                        <input type="text" name="mother_tongue" class="form-control @error('mother_tongue') is-invalid @enderror" 
                               value="{{ old('mother_tongue', $admission->mother_tongue) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Religion</label>
                        <input type="text" name="religion" class="form-control @error('religion') is-invalid @enderror" 
                               value="{{ old('religion', $admission->religion) }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Caste</label>
                        <input type="text" name="caste" class="form-control @error('caste') is-invalid @enderror" 
                               value="{{ old('caste', $admission->caste) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Student Mobile</label>
                        <input type="text" name="student_mobile" class="form-control @error('student_mobile') is-invalid @enderror" 
                               value="{{ old('student_mobile', $admission->student_mobile) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Student Email</label>
                        <input type="email" name="student_email" class="form-control @error('student_email') is-invalid @enderror" 
                               value="{{ old('student_email', $admission->student_email) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Present Address</label>
                        <textarea name="present_address" class="form-control @error('present_address') is-invalid @enderror" rows="2">{{ old('present_address', $admission->present_address) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Permanent Address</label>
                        <textarea name="permanent_address" class="form-control @error('permanent_address') is-invalid @enderror" rows="2">{{ old('permanent_address', $admission->permanent_address) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Identity Details -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Identity Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Birth Registration Number</label>
                        <input type="text" name="birth_registration_no" class="form-control @error('birth_registration_no') is-invalid @enderror" 
                               value="{{ old('birth_registration_no', $admission->birth_registration_no) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">National ID / NID</label>
                        <input type="text" name="national_id" class="form-control @error('national_id') is-invalid @enderror" 
                               value="{{ old('national_id', $admission->national_id) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Previous Education -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Previous Education</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">School Name</label>
                        <input type="text" name="previous_school_name" class="form-control @error('previous_school_name') is-invalid @enderror" 
                               value="{{ old('previous_school_name', $admission->previous_school_name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Qualification</label>
                        <input type="text" name="previous_school_qualification" class="form-control @error('previous_school_qualification') is-invalid @enderror" 
                               value="{{ old('previous_school_qualification', $admission->previous_school_qualification) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="previous_school_remarks" class="form-control @error('previous_school_remarks') is-invalid @enderror" rows="2">{{ old('previous_school_remarks', $admission->previous_school_remarks) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guardian Information -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Guardian / Parent Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Guardian Name</label>
                        <input type="text" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" 
                               value="{{ old('guardian_name', $admission->guardian_name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Relation</label>
                        <input type="text" name="guardian_relation" class="form-control @error('guardian_relation') is-invalid @enderror" 
                               value="{{ old('guardian_relation', $admission->guardian_relation) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Father Name</label>
                        <input type="text" name="father_name" class="form-control @error('father_name') is-invalid @enderror" 
                               value="{{ old('father_name', $admission->father_name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mother Name</label>
                        <input type="text" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror" 
                               value="{{ old('mother_name', $admission->mother_name) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Occupation</label>
                        <input type="text" name="occupation" class="form-control @error('occupation') is-invalid @enderror" 
                               value="{{ old('occupation', $admission->occupation) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Annual Income</label>
                        <input type="text" name="income" class="form-control @error('income') is-invalid @enderror" 
                               value="{{ old('income', $admission->income) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Education Level</label>
                        <input type="text" name="education" class="form-control @error('education') is-invalid @enderror" 
                               value="{{ old('education', $admission->education) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Guardian Email</label>
                        <input type="email" name="guardian_email" class="form-control @error('guardian_email') is-invalid @enderror" 
                               value="{{ old('guardian_email', $admission->guardian_email) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Guardian Mobile</label>
                        <input type="text" name="guardian_mobile" class="form-control @error('guardian_mobile') is-invalid @enderror" 
                               value="{{ old('guardian_mobile', $admission->guardian_mobile) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Guardian Address</label>
                        <textarea name="guardian_address" class="form-control @error('guardian_address') is-invalid @enderror" rows="2">{{ old('guardian_address', $admission->guardian_address) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photos & Documents -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Photos & Documents</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Student Photo</label>
                        @php $studentPhotoUrl = $admission->student_photo ? publicStorageImageUrl('uploads/admissions/' . $admission->student_photo) : null; @endphp
                        @if($studentPhotoUrl)
                            <div class="mb-2">
                                <small class="text-muted d-block mb-2">Current Photo:</small>
                                <img src="{{ $studentPhotoUrl }}" 
                                     alt="Student Photo" style="max-width: 150px; max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        @endif
                        <input type="file" name="student_photo" class="form-control @error('student_photo') is-invalid @enderror" 
                               accept="image/*">
                        <small class="text-muted">Leave empty to keep current photo</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Guardian Photo</label>
                        @php $guardianPhotoUrl = $admission->guardian_photo ? publicStorageImageUrl('uploads/admissions/' . $admission->guardian_photo) : null; @endphp
                        @if($guardianPhotoUrl)
                            <div class="mb-2">
                                <small class="text-muted d-block mb-2">Current Photo:</small>
                                <img src="{{ $guardianPhotoUrl }}" 
                                     alt="Guardian Photo" style="max-width: 150px; max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        @endif
                        <input type="file" name="guardian_photo" class="form-control @error('guardian_photo') is-invalid @enderror" 
                               accept="image/*">
                        <small class="text-muted">Leave empty to keep current photo</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mb-3">
            <button type="submit" class="btn btn-success">💾 Save Changes</button>
            <a href="{{ route('admin.admissions.show', $admission) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
