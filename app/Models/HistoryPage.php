<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\LocalizedTrait;

class HistoryPage extends Model
{
    use HasFactory, LocalizedTrait;

    protected $table = 'history_pages';

    protected $fillable = [
        'title','title_en','title_bn','excerpt','excerpt_en','excerpt_bn','content','content_en','content_bn','cover_image','meta_title','meta_description','meta_keywords','is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
