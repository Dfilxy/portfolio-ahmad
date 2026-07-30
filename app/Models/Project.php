<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'description',
        'overview',
        'problem',
        'solution',
        'features',
        'tech_stack',
        'architecture_details',
        'development_process',
        'challenges',
        'lessons_learned',
        'github_url',
        'demo_url',
        'status',
        'completion_date',
        'is_featured',
        'views_count',
        'thumbnail',
        'order',
    ];

    protected $casts = [
        'features' => 'array',
        'tech_stack' => 'array',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'order' => 'integer',
    ];

    public function images(): HasMany
    {
        return $table = $this->hasMany(ProjectImage::class)->orderBy('order', 'asc');
    }
}
