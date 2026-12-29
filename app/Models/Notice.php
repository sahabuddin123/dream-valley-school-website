<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'author_id', 'published_at', 'attachment_path', 'attachment_original_name', 'attachment_size'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Get the author of the notice.
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Check if notice has an attachment
     */
    public function hasAttachment()
    {
        return !is_null($this->attachment_path);
    }

    /**
     * Get the download URL for the attachment
     */
    public function getAttachmentUrl()
    {
        if ($this->hasAttachment()) {
            return route('admin.notices.download', $this->id);
        }
        return null;
    }

    /**
     * Delete the attachment file
     */
    public function deleteAttachment()
    {
        if ($this->hasAttachment() && Storage::disk('public')->exists($this->attachment_path)) {
            Storage::disk('public')->delete($this->attachment_path);
        }
    }

    /**
     * Get formatted attachment size
     */
    public function getFormattedAttachmentSize()
    {
        if (!$this->attachment_size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->attachment_size;
        $i = 0;

        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2) . ' ' . $units[$i];
    }
}
