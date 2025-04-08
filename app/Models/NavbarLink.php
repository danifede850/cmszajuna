<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarLink extends Model
{
    //
    protected $fillable = [
        'name', 
        'url', 
        'notification', 
        'target', 
        'active', 
        'order'
    ];
    
    protected $casts = [
        'active' => 'boolean',
        'notification' => 'boolean',
    ];
}
