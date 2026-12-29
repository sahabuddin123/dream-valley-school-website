<?php

namespace App\Models;

use App\Models\Traits\LocalizedTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicHoliday extends Model
{
    use HasFactory, LocalizedTrait;

    protected $table = 'academic_holidays';

    protected $fillable = [
        'year',
        'title_bn',
        'title_en',
        'date_text_bn',
        'date_text_en',
        'days',
        'is_reserved',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'year' => 'integer',
        'days' => 'integer',
        'is_reserved' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
