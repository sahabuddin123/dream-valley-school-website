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
        'date_text_bn',
        'date_text_en',
        'msg',
        'msg_bn',
        'msg_en',
        'eventImage',
        'isActive',
        'isHomepage',
        'show_in_calendar',
        'calendar_year',
        'sort_order',
    ];

    protected $casts = [
        'isActive' => 'boolean',
        'isHomepage' => 'boolean',
        'show_in_calendar' => 'boolean',
        'calendar_year' => 'integer',
        'sort_order' => 'integer',
        'eventDate' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }
}
