<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Traits\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use BelongsToAgency;

    public const STATUS_DRAFT               = 'draft';
    public const STATUS_SUBMITTED           = 'submitted';
    public const STATUS_PAID                = 'paid';
    public const STATUS_APPOINTMENT         = 'appointment_scheduled';
    public const STATUS_SENT_TO_EMBASSY     = 'sent_to_embassy';
    public const STATUS_APPROVED            = 'approved';
    public const STATUS_REJECTED            = 'rejected';
    public const STATUS_CANCELLED           = 'cancelled';

	protected $guarded = [];

    protected $fillable = [
        'agency_id',
        'user_id',
        'country_id',
        'visa_type_id',
        'applicant_full_name',
        'applicant_passport_number',
        'applicant_passport_expiry_date',
        'applicant_email',
        'applicant_phone',
        'travel_date',
        'stay_duration_days',
        'reference',
        'status',
        'payment_status',
        'total_amount',
        'currency',
        'metadata',
        'internal_notes',
    ];

    protected $casts = [
        'applicant_passport_expiry_date' => 'date',
        'travel_date'                    => 'date',
        'metadata'                       => 'array',
		'total_amount' 					 => 'decimal:2',
    ];

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_DRAFT           => 'Brouillon',
            self::STATUS_SUBMITTED       => 'Soumis',
            self::STATUS_PAID            => 'Payé',
            self::STATUS_APPOINTMENT     => 'RDV planifié',
            self::STATUS_SENT_TO_EMBASSY => 'Transmis à l’ambassade',
            self::STATUS_APPROVED        => 'Approuvé',
            self::STATUS_REJECTED        => 'Refusé',
            self::STATUS_CANCELLED       => 'Annulé',
        ];
    }

	public function user(): BelongsTo 
	{ 
		return $this->belongsTo(User::class); 
	}

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function visaType(): BelongsTo
    {
        return $this->belongsTo(VisaType::class);
    }
	
	public function steps(): HasMany
    {
        return $this->hasMany(ApplicationStep::class)->orderBy('sort_order');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class)->orderBy('id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ApplicationMessage::class)->latest();
    }
	
	public function publicTimeline(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)
            ->where('is_public', true)
            ->orderBy('changed_at')
            ->orderBy('id');
    }
}
