<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaType extends Model
{
    use HasFactory;

    protected $table = 'visa_types';

    protected $fillable = [
        'country_id',
        'code',
        'name_fr',
        'name_en',
        'description_fr',
        'description_en',
        'processing_time_days',
        'base_fee',
        'is_active',
        'meta',
    ];

    protected $casts = [
        'processing_time_days' => 'integer',
        'base_fee'             => 'float',
        'is_active'            => 'boolean',
        'meta'                 => 'array',
    ];

    // Relations
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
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

        return $this->name_fr ?? $this->name_en ?? '';
    }
}
