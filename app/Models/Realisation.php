<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Realisation extends Model
{
    protected $fillable = [
        'title', 'slug', 'client_name', 'category', 'description',
        'cover_image', 'project_url', 'completion_date',
        'is_featured', 'is_published', 'order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'completion_date' => 'date',
    ];

    protected static function booted()
    {
        static::saving(function (Realisation $r) {
            if (empty($r->slug)) {
                $r->slug = Str::slug($r->title) . '-' . Str::random(4);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('order');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}