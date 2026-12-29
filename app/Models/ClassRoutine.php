<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Traits\LocalizedTrait;

class ClassRoutine extends Model
{
    use HasFactory, LocalizedTrait;

    protected $fillable = [
        'title',
        'title_en',
        'title_bn',
        'excerpt',
        'excerpt_en',
        'excerpt_bn',
        'content',
        'content_en',
        'content_bn',
        'file_path',
        'file_original_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function hasFile()
    {
        return !empty($this->file_path) && Storage::disk('public')->exists($this->file_path);
    }

    public function getFileUrl()
    {
        if ($this->hasFile()) {
            return asset('storage/' . $this->file_path);
        }

        return null;
    }

    public function deleteFile()
    {
        if ($this->hasFile()) {
            Storage::disk('public')->delete($this->file_path);
            $this->file_path = null;
            $this->file_original_name = null;
            $this->save();
        }
    }
}
