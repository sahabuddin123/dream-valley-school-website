<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'title_en', 'title_bn', 'slug', 'excerpt', 'excerpt_en', 'excerpt_bn', 'content', 'content_en', 'content_bn', 'cover_image', 'meta_title', 'meta_title_en', 'meta_title_bn', 'meta_description', 'meta_description_en', 'meta_description_bn', 'meta_keywords', 'meta_keywords_en', 'meta_keywords_bn', 'is_active', 'is_default'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function localized(string $field, $default = null)
    {
        $locale = app()->getLocale() ?: config('app.locale', 'en');
        if (! in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }
        $localeField = $field . '_' . $locale;
        if ($this->{$localeField}) {
            return $this->{$localeField};
        }
        return $this->{$field} ?? $default;
    }
}
