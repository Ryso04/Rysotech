<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'icon', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    // Services visibles sur le site public
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
