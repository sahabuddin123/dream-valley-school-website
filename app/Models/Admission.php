<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number','class','section','admission_date','category',
        'first_name','last_name','full_name_bn','gender','birthday','blood_group','student_mobile','student_email','mother_tongue','religion','caste','present_address','permanent_address',
        'birth_registration_no','national_id',
        'previous_school_name','previous_school_qualification','previous_school_remarks',
        'guardian_name','guardian_relation','father_name','mother_name','occupation','income','education','guardian_email','guardian_mobile','guardian_address',
        'student_photo','guardian_photo','documents','status'
    ];

    protected $casts = [
        'documents' => 'array',
        'admission_date' => 'date',
        'birthday' => 'date',
    ];
}
