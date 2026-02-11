<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CmsMenuItem extends Model
{
    protected $table = 'cms_menu_items';

    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
		'alias',
		'cms_article_id',
        'cms_section_id',
        'url',
        'route',
        'type',
        'reference_id',
        'url',
        'target',
        'ordering',
		'params',
		'is_published',
        'is_home',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
		'is_published' => 'bool',
        'is_home'      => 'bool',
        'params'       => 'array',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(CmsMenu::class, 'menu_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(CmsMenuItem::class, 'parent_id');
    }
	
	public function children(): HasMany
    {
        return $this->hasMany(CmsMenuItem::class, 'parent_id')
            ->orderBy('ordering');
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(CmsArticle::class, 'cms_article_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(CmsSection::class, 'cms_section_id');
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(CmsModule::class, 'cms_module_menu_item');
    }
}
