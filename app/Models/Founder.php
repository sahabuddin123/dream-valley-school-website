<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\LocalizedTrait;

class Founder extends Model
{
    use HasFactory, LocalizedTrait;

    protected $fillable = [
        'name',
        'name_bn',
        'name_en',
        'title',
        'title_bn',
        'title_en',
        'designation',
        'designation_bn',
        'designation_en',
        'position',
        'msg',
        'msg_bn',
        'msg_en',
        'image',
        'isActive',
    ];

    protected $casts = [
        'isActive' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
