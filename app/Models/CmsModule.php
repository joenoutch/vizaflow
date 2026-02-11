<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CmsModule extends Model
{
    protected $table = 'cms_modules';

    protected $fillable = [
        'title',
        'position',
        'type',
        'content',
        'is_published',
        'ordering',
        'visibility_rules',
    ];

    protected $casts = [
        'is_published'    => 'boolean',
        'visibility_rules' => 'array',
		'config' => 'array', // Cast JSON en array PHP
		'ordering'     => 'integer',
    ];

    /**
     * Scope: modules publiés.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }

    /**
     * Si tu utilises le pivot cms_module_menu_item
     */
    public function menuItems(): BelongsToMany
    {
        return $this->belongsToMany(
            CmsMenuItem::class,
            'cms_module_menu_item',
            'cms_module_id',
            'cms_menu_item_id'
        )->withTimestamps();
    }
}
