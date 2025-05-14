<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageActivity extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'page_id',
        'action_type',
        'section_name',
        'components_used',
        'description',
        'details',
    ];
    
    protected $casts = [
        'components_used' => 'array',
        'details' => 'array',
    ];
    
    /**
     * Get the user that performed the activity.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the page that was modified.
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
