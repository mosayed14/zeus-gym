<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiResponse extends Model
{
    protected $table = 'ai_responses';

    protected $fillable = [
        'keywords', 'response', 'needs_admin', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'needs_admin' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
