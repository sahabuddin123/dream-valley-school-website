<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\LocalizedTrait;

class BoardResultSscPage extends Model
{
    use HasFactory, LocalizedTrait;

    protected $table = 'board_result_ssc_pages';

    protected $fillable = [
        'title','title_en','title_bn','content','content_en','content_bn','cover_image','is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
