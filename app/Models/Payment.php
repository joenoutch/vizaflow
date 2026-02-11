<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Traits\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use BelongsToAgency;

    public const STATUS_PENDING  = 'pending';
    public const STATUS_SUCCESS  = 'success';
    public const STATUS_FAILED   = 'failed';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'agency_id',
        'application_id',
        'provider',
        'status',
        'amount',
        'currency',
        'internal_reference',
        'external_reference',
        'provider_payload',
        'paid_at',
    ];

    protected $casts = [
        'provider_payload' => 'array',
        'paid_at'          => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
	
	public function agency()
	{
		return $this->belongsTo(\App\Models\Agency::class);
	}

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_PENDING  => 'En attente',
            self::STATUS_SUCCESS  => 'Réussi',
            self::STATUS_FAILED   => 'Échoué',
            self::STATUS_REFUNDED => 'Remboursé',
        ];
    }
}
