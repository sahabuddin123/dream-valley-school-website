<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\LocalizedTrait;

class Event extends Model
{
    use HasFactory, LocalizedTrait;

    protected $fillable = [
        'category_id',
        'iconName',
        'title',
        'title_bn',
        'title_en',
        'eventDate',
        'msg',
        'msg_bn',
        'msg_en',
        'eventImage',
        'isActive',
        'isHomepage',
    ];

    protected $casts = [
        'isActive' => 'boolean',
        'isHomepage' => 'boolean',
        'eventDate' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }
}
