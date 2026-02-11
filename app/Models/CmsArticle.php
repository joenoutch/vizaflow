<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsArticle extends Model
{
    protected $table = 'cms_articles';

    protected $fillable = [
        'section_id',
        'title',
        'slug',
        'intro_text',
        'content',
        'status',
        'published_at',
        'created_by',
        'updated_by',
        'ordering',
        'is_featured',
        'meta',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured'  => 'boolean',
        'meta'         => 'array',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(CmsSection::class, 'section_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
