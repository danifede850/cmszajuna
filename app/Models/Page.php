<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = ['name', 'slug', 'view', 'order'];

    protected $casts = [
        'view' => 'array',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::saving(function ($page) {
            if ($page->isDirty('name') || empty($page->slug)) {
                $page->slug = Str::slug($page->name);
            }
        });
    }
}
