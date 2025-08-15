<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    // Champs autorisés en assignation de masse (mass assignment)
    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'image',
        'is_published',
        'published_at',
        'user_id',
    ];

    // Casts automatiques des colonnes en types PHP
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Scope local "published" pour récupérer uniquement les posts publiés
     * et dont la date de publication est passée
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /**
     * Relation Eloquent "Post appartient à User"
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
