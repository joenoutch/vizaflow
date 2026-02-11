<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CmsMenu extends Model
{
    use HasFactory;

    protected $table = 'cms_menus';
	
	protected $guarded = [];

    protected $fillable = [
        'name',
        'slug',
        'title',
        'location',
        'description',
        'is_active',
        'ordering',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ordering'  => 'integer',
    ];

    /**
     * Génération automatique du slug si vide.
     */
    protected static function booted(): void
    {
        static::creating(function (CmsMenu $menu): void {
            if (empty($menu->slug)) {
                // On privilégie "name" si rempli, sinon "title"
                $source = $menu->name ?: $menu->title ?: uniqid('menu-');
                $menu->slug = Str::slug($source);

                // Sécurité : si jamais ça donne une chaîne vide
                if ($menu->slug === '') {
                    $menu->slug = uniqid('menu-');
                }
            }
        });

        static::updating(function (CmsMenu $menu): void {
            if (empty($menu->slug)) {
                $source = $menu->name ?: $menu->title ?: uniqid('menu-');
                $menu->slug = Str::slug($source);

                if ($menu->slug === '') {
                    $menu->slug = uniqid('menu-');
                }
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(CmsMenuItem::class, 'menu_id')
            ->orderBy('ordering');
    }
	
	public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
