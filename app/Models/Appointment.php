<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Traits\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use BelongsToAgency;

    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_MISSED    = 'missed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'agency_id',
        'application_id',
        'date',
        'time',
        'location',
        'status',
        'slot_capacity',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i',
    ];

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_SCHEDULED => 'Planifié',
            self::STATUS_COMPLETED => 'Réalisé',
            self::STATUS_MISSED    => 'Absent',
            self::STATUS_CANCELLED => 'Annulé',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
