<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Http\Controllers\PageController;

class Page extends Model
{
    protected $fillable = ['name', 'slug', 'is_homepage', 'view', 'order'];

    protected $casts = [
        'view' => 'array',
        'is_homepage' => 'boolean',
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

            if ($page->isDirty('is_homepage') && $page->is_homepage === true) {
                static::where('id', '!=', $page->id)->where('is_homepage', true)->update(['is_homepage' => false]);
            }
        });
        
        static::saved(function ($page) {
            // Invalidar cache cuando se guarda una página
            PageController::invalidatePageCache($page->slug);
            if ($page->is_homepage) {
                PageController::invalidatePageCache(); // También invalidar homepage
            }
        });
        
        static::deleted(function ($page) {
            // Invalidar cache cuando se elimina una página
            PageController::invalidatePageCache($page->slug);
            if ($page->is_homepage) {
                PageController::invalidatePageCache();
            }
        });
    }
    
    /**
     * Obtiene el enlace de navegación asociado a esta página.
     */
    public function navbarLink()
    {
        return $this->hasOne(NavbarLink::class, 'page_id');
    }
}
