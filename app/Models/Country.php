<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $table = 'countries';

    protected $fillable = [
        'code',
        'name_fr',
        'name_en',
        'is_active',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta'      => 'array',
    ];

    // Relations
    public function visaTypes()
    {
        return $this->hasMany(VisaType::class);
    }

    /**
     * Accessor dynamique pour name (FR/EN selon locale admin).
     */
    public function getNameAttribute(): string
    {
        $locale = app()->getLocale();

        if ($locale === 'en' && ! empty($this->name_en)) {
            return $this->name_en;
        }

        // Fallback FR → EN → vide
        return $this->name_fr ?? $this->name_en ?? '';
    }
	
	// Scope pour les pays actifs
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
