<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarLink extends Model
{
    //
    protected $fillable = [
        'name', 
        'element_type',
        'category',
        'url', 
        'notification', 
        'target', 
        'active', 
        'order',
        'page_id'
    ];
    
    protected $casts = [
        'active' => 'boolean',
        'notification' => 'boolean',
    ];
    
    protected $attributes = [
        'notification' => false,
        'active' => false,
        'element_type' => 'element',
        'category' => 'button',
    ];
    
    /**
     * Obtiene la página asociada a este enlace de navegación.
     */
    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
