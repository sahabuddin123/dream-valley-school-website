<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'designation',
        'position',
        'isHomepage',
        'subject',
        'phone',
        'email',
        'msg',
        'image',
        'isActive',
    ];

    protected $casts = [
        'isHomepage' => 'boolean',
        'isActive' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
