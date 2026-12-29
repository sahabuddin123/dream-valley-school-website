<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\LocalizedTrait;

class EventCategory extends Model
{
    use HasFactory, LocalizedTrait;

    protected $fillable = [
        'iconName',
        'categoryName',
        'categoryName_bn',
        'categoryName_en',
        'featuredImage',
        'isActive',
    ];

    protected $casts = [
        'isActive' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function events()
    {
        return $this->hasMany(Event::class, 'category_id');
    }
}
