<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaFile extends Model
{
    use HasFactory;

    protected $table = 'media_files';

    protected $fillable = [
        'name',
        'file_name',
        'path',
        'extension',
        'mime',
        'size',
        'folder_path',
        'uploaded_by',
    ];

    protected $appends = ['url'];

    /**
     * Get the full URL of the media file.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    /**
     * Get the user who uploaded this file.
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Scope: filter by folder path.
     */
    public function scopeByFolder($query, ?string $folderPath = null)
    {
        if ($folderPath === null) {
            return $query->whereNull('folder_path');
        }
        return $query->where('folder_path', $folderPath);
    }

    /**
     * Scope: filter by file extension.
     */
    public function scopeByExtension($query, string $extension)
    {
        return $query->where('extension', strtolower($extension));
    }

    /**
     * Scope: filter by MIME type (wildcard).
     */
    public function scopeByMimeType($query, string $mimeType)
    {
        return $query->where('mime', 'like', $mimeType . '%');
    }

    /**
     * Check if file is an image.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    /**
     * Check if file is a video.
     */
    public function isVideo(): bool
    {
        return str_starts_with($this->mime, 'video/');
    }

    /**
     * Check if file is an audio.
     */
    public function isAudio(): bool
    {
        return str_starts_with($this->mime, 'audio/');
    }

    /**
     * Check if file is a document.
     */
    public function isDocument(): bool
    {
        $docMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.ms-excel',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument',
            'text/plain',
        ];

        return collect($docMimes)->some(fn($mime) => str_starts_with($this->mime, $mime));
    }

    /**
     * Get human-readable file size.
     */
    public function getFormattedSizeAttribute(): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->size;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }
}
