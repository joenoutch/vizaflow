<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsSection extends Model
{
    protected $table = 'cms_sections';

    protected $fillable = [
        'parent_id',
        'title',
        'slug',
        'description',
        'is_published',
        'ordering',
        'meta',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'meta' => 'array',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(CmsSection::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(CmsSection::class, 'parent_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(CmsArticle::class, 'section_id');
    }
}
