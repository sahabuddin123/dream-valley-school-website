<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form - {{ $admission->reference_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            width: 100%;
            height: 100%;
        }
        body {
            font-family: 'Arial', 'Calibri', sans-serif;
            line-height: 1.5;
            color: #333;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .page {
            width: 210mm;
            height: 297mm;
            margin: 10mm auto 15mm;
            background: white;
            padding: 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
            page-break-after: always;
        }
        .page:last-child {
            margin-bottom: 10mm;
        }
        .container {
            padding: 15mm 12mm;
            height: 100%;
            display: flex;
            flex-direction: column;
            font-size: 10px;
        }

        /* Header Section */
        .header {
            text-align: center;
            border-bottom: 3px solid #1a5490;
            padding-bottom: 8mm;
            margin-bottom: 6mm;
        }
        .school-logo {
            width: 18mm;
            height: 18mm;
            margin: 0 auto 3mm;
            background: linear-gradient(135deg, #1a5490 0%, #2a75c5 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        .header h1 {
            font-size: 16px;
            color: #1a5490;
            margin-bottom: 2mm;
            font-weight: bold;
        }
        .header p {
            font-size: 9px;
            color: #666;
            margin: 1mm 0;
        }
        .header-subtitle {
            font-size: 11px;
            color: #1a5490;
            font-weight: bold;
            margin-top: 2mm;
        }

        /* Two Column Layout */
        .form-content {
            display: grid;
            grid-template-columns: 1fr 0.6fr;
            gap: 6mm;
            flex: 1;
            overflow-y: auto;
        }

        .main-form {
            flex: 1;
        }

        .sidebar-section {
            display: flex;
            flex-direction: column;
            gap: 5mm;
        }

        /* Section Styling */
        .section {
            margin-bottom: 6mm;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            background: linear-gradient(90deg, #1a5490 0%, #2a75c5 100%);
            color: white;
            padding: 2mm 4mm;
            margin-bottom: 3mm;
            border-radius: 2px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Field Grid */
        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4mm;
            margin-bottom: 3mm;
        }
        .field-row.three {
            grid-template-columns: 1fr 1fr 1fr;
        }
        .field-row.full {
            grid-template-columns: 1fr;
        }

        .field {
            display: flex;
            flex-direction: column;
        }
        .field label {
            font-weight: 600;
            color: #1a5490;
            margin-bottom: 1mm;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }
        .field value {
            color: #333;
            padding: 2mm 3mm;
            background: #f9f9f9;
            border: 0.5px solid #ddd;
            border-radius: 1px;
            font-size: 9px;
            word-break: break-word;
            min-height: 5mm;
            display: flex;
            align-items: center;
        }

        /* Photo Section */
        .photo-section {
            border: 2px solid #1a5490;
            border-radius: 2px;
            padding: 4mm;
            background: #f9f9f9;
        }
        .photo-title {
            font-size: 9px;
            font-weight: bold;
            color: #1a5490;
            text-align: center;
            margin-bottom: 3mm;
            text-transform: uppercase;
        }
        .photo-placeholder {
            width: 100%;
            aspect-ratio: 1.5 / 1.9;
            border: 2px dashed #1a5490;
            border-radius: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #1a5490;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 2mm;
            overflow: hidden;
        }
        .photo-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Status Box */
        .status-box {
            background: #f0f0f0;
            padding: 3mm;
            border-radius: 1px;
            text-align: center;
            margin-bottom: 2mm;
        }
        .status-label {
            font-size: 8px;
            color: #666;
            text-transform: uppercase;
        }
        .status-value {
            font-size: 9px;
            margin-top: 1.5mm;
        }

        .divider {
            height: 0.5mm;
            background: #ddd;
            margin: 4mm 0;
        }

        /* Reference Number Box */
        .ref-box {
            background: linear-gradient(135deg, #1a5490 0%, #2a75c5 100%);
            color: white;
            padding: 3mm;
            border-radius: 1px;
            margin-bottom: 5mm;
        }
        .ref-box .label {
            font-size: 8px;
            text-transform: uppercase;
        }
        .ref-box .value {
            font-size: 13px;
            font-weight: bold;
            color: white;
        }

        /* Print Button */
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
        }
        .print-btn button {
            padding: 8px 16px;
            background: #1a5490;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .print-btn button:hover {
            background: #0f3860;
        }

        /* Signature Line */
        .signature-line {
            border-top: 0.5px solid #333;
            height: 8mm;
        }

        /* Responsive */
        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }
            .page {
                box-shadow: none;
                margin: 0;
                width: 210mm;
                height: 297mm;
            }
            .print-btn {
                display: none;
            }
            .form-content {
                overflow-y: visible;
            }
        }
    </style>
</head>
<body>
    <div class="print-btn">
        <button onclick="window.print()">🖨️ Print / Save as PDF</button>
    </div>

    <!-- PAGE 1 -->
    <div class="page">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <div class="school-logo">GF</div>
                <h1>GREEN FUTURE INSTITUTION</h1>
                <p>Quality Education for Bright Future</p>
                <p style="font-size: 9px; color: #999;">Admission Office</p>
                <div class="header-subtitle">STUDENT ADMISSION FORM</div>
            </div>

            <!-- Reference Number Box -->
            <div class="ref-box">
                <div class="label">Application Reference Number</div>
                <div class="value">{{ $admission->reference_number }}</div>
            </div>

            <!-- Main Content -->
            <div class="form-content">
                <!-- Left Column - Main Form -->
                <div class="main-form">
                    <!-- Academic Details -->
                    <div class="section">
                        <div class="section-title">Academic Information</div>
                        <div class="field-row three">
                            <div class="field">
                                <label>Class</label>
                                <value>{{ $admission->class ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Section</label>
                                <value>{{ $admission->section ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Category</label>
                                <value>{{ $admission->category ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label>Admission Date</label>
                                <value>{{ $admission->admission_date?->format('d-m-Y') ?? '-' }}</value>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="section">
                        <div class="section-title">Personal Information</div>
                        <div class="field-row">
                            <div class="field">
                                <label>First Name</label>
                                <value>{{ $admission->first_name ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Last Name</label>
                                <value>{{ $admission->last_name ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row full">
                            <div class="field">
                                <label>Full Name in Bangla</label>
                                <value>{{ $admission->full_name_bn ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row three">
                            <div class="field">
                                <label>Gender</label>
                                <value>{{ $admission->gender ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Date of Birth</label>
                                <value>{{ $admission->birthday?->format('d-m-Y') ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Blood Group</label>
                                <value>{{ $admission->blood_group ?? '-' }}</value>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="section">
                        <div class="section-title">Contact Information</div>
                        <div class="field-row">
                            <div class="field">
                                <label>Mobile Number</label>
                                <value>{{ $admission->student_mobile ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Email Address</label>
                                <value>{{ $admission->student_email ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row full">
                            <div class="field">
                                <label>Present Address</label>
                                <value>{{ $admission->present_address ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row full">
                            <div class="field">
                                <label>Permanent Address</label>
                                <value>{{ $admission->permanent_address ?? '-' }}</value>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="sidebar-section">
                    <!-- Student Photo -->
                    <div class="photo-section">
                        <div class="photo-title">Student Photo</div>
                        <div class="photo-placeholder">
                            @php
                                $resolvedStudentPhoto = $studentPhotoUrl ?? ($admission->student_photo && auth()->check() ? route('admin.admissions.file', [$admission, basename($admission->student_photo)]) : null);
                            @endphp
                            @if($resolvedStudentPhoto)
                                <img src="{{ $resolvedStudentPhoto }}" alt="Student Photo">
                            @else
                                <div style="color: #ccc; font-size: 8px;">NO PHOTO</div>
                            @endif
                        </div>
                        <div style="text-align: center; font-size: 7px; color: #999;">1.5" × 1.9"</div>
                    </div>

                    <!-- Personal Details Sidebar -->
                    <div class="status-box">
                        <div class="status-label">Mother Tongue</div>
                        <div class="status-value">
                            <value>{{ $admission->mother_tongue ?? '-' }}</value>
                        </div>
                    </div>

                    <div class="status-box">
                        <div class="status-label">Religion</div>
                        <div class="status-value">
                            <value>{{ $admission->religion ?? '-' }}</value>
                        </div>
                    </div>

                    <div class="status-box">
                        <div class="status-label">Caste</div>
                        <div class="status-value">
                            <value>{{ $admission->caste ?? '-' }}</value>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PAGE 2 -->
    <div class="page">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <h1 style="font-size: 14px; margin-bottom: 2mm;">GREEN FUTURE INSTITUTION</h1>
                <div class="header-subtitle">ADMISSION FORM - PAGE 2</div>
            </div>

            <div class="form-content">
                <!-- Left Column -->
                <div class="main-form">
                    <!-- Identity Details -->
                    <div class="section">
                        <div class="section-title">Identity Details</div>
                        <div class="field-row">
                            <div class="field">
                                <label>Birth Registration No</label>
                                <value>{{ $admission->birth_registration_no ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>National ID / NID</label>
                                <value>{{ $admission->national_id ?? '-' }}</value>
                            </div>
                        </div>
                    </div>

                    <!-- Previous Education -->
                    <div class="section">
                        <div class="section-title">Previous Education</div>
                        <div class="field-row full">
                            <div class="field">
                                <label>School Name</label>
                                <value>{{ $admission->previous_school_name ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label>Qualification</label>
                                <value>{{ $admission->previous_school_qualification ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Board/Exam</label>
                                <value>-</value>
                            </div>
                        </div>
                        <div class="field-row full">
                            <div class="field">
                                <label>Remarks</label>
                                <value>{{ $admission->previous_school_remarks ?? '-' }}</value>
                            </div>
                        </div>
                    </div>

                    <!-- Guardian Information -->
                    <div class="section">
                        <div class="section-title">Guardian / Parent Information</div>
                        <div class="field-row">
                            <div class="field">
                                <label>Guardian Name</label>
                                <value>{{ $admission->guardian_name ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Relation</label>
                                <value>{{ $admission->guardian_relation ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label>Father Name</label>
                                <value>{{ $admission->father_name ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Mother Name</label>
                                <value>{{ $admission->mother_name ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label>Occupation</label>
                                <value>{{ $admission->occupation ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Annual Income</label>
                                <value>{{ $admission->income ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label>Education Level</label>
                                <value>{{ $admission->education ?? '-' }}</value>
                            </div>
                            <div class="field">
                                <label>Mobile</label>
                                <value>{{ $admission->guardian_mobile ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row full">
                            <div class="field">
                                <label>Email</label>
                                <value>{{ $admission->guardian_email ?? '-' }}</value>
                            </div>
                        </div>
                        <div class="field-row full">
                            <div class="field">
                                <label>Address</label>
                                <value>{{ $admission->guardian_address ?? '-' }}</value>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="sidebar-section">
                    <!-- Guardian Photo -->
                    <div class="photo-section">
                        <div class="photo-title">Guardian Photo</div>
                        <div class="photo-placeholder">
                            @php
                                $resolvedGuardianPhoto = $guardianPhotoUrl ?? ($admission->guardian_photo && auth()->check() ? route('admin.admissions.file', [$admission, basename($admission->guardian_photo)]) : null);
                            @endphp
                            @if($resolvedGuardianPhoto)
                                <img src="{{ $resolvedGuardianPhoto }}" alt="Guardian Photo">
                            @else
                                <div style="color: #ccc; font-size: 8px;">NO PHOTO</div>
                            @endif
                        </div>
                        <div style="text-align: center; font-size: 7px; color: #999;">1.5" × 1.9"</div>
                    </div>

                    {{-- <div style="flex: 1;"></div> --}}

                    <!-- Signature Section -->
                    <div class="status-box" style="background: white; border: 1px solid #ddd; padding: 3mm;">
                        <div style="font-size: 8px; margin-bottom: 12mm; font-weight: bold; text-align: center;">SIGNATURES</div>
                        <div style="margin-bottom: 10mm;">
                            <div style="font-size: 8px; margin-bottom: 1mm;">Applicant's Signature</div>
                            <div class="signature-line"></div>
                        </div>
                        <div style="margin-bottom: 10mm;">
                            <div style="font-size: 8px; margin-bottom: 1mm;">Guardian's Signature</div>
                            <div class="signature-line"></div>
                        </div>
                        <div>
                            <div style="font-size: 8px; margin-bottom: 1mm;">Authority Officer</div>
                            <div class="signature-line"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="text-align: center; font-size: 7px; color: #999; margin-top: 4mm;">
                Ref: {{ $admission->reference_number }} | Generated: {{ now()->format('d-m-Y H:i:s') }}
            </div>
        </div>
    </div>
</body>
</html>
