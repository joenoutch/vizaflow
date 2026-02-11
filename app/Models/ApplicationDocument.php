<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    protected $fillable = [
        'application_id','doc_key','name','is_required','status',
        'file_path','mime_type','file_size','uploaded_at',
        'validated_by_user_id','validated_at','rejection_reason',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'uploaded_at' => 'datetime',
        'validated_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by_user_id');
    }
}
