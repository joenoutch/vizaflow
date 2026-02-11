<?php

// app/Models/VisaApplication.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VisaApplication extends Model
{
    use HasFactory;

    protected $table = 'visa_applications'; // adapte si ton nom diffère

    protected $fillable = [
        'user_id',
        'reference',
        'country',
        'embassy',
        'visa_type',
        'status',
        'submitted_at',
        'appointment_at',
        'decision_at',
        'meta',
		'data',      // JSON des réponses au formulaire
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'appointment_at'=> 'datetime',
        'decision_at'   => 'datetime',
        'meta'          => 'array',
    ];

    public const STATUS_DRAFT      = 'draft';
    public const STATUS_SUBMITTED  = 'submitted';
    public const STATUS_IN_REVIEW  = 'in_review';
    public const STATUS_APPROVED   = 'approved';
    public const STATUS_REJECTED   = 'rejected';

	/**
     * Relation avec l'utilisateur propriétaire du dossier.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
	
	/**
     * Helpers pratiques pour les statuts (optionnel, mais agréable à utiliser plus tard).
     */
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isSubmitted(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function isInReview(): bool
    {
        return $this->status === self::STATUS_IN_REVIEW;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }
}
