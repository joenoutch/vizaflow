<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'application_status_histories';

    protected $fillable = [
        'application_id',
        'status',
        'label',
        'comment',
        'changed_by',
        'changed_at',
        'is_public',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
        'is_public' => 'boolean',
    ];

    // Relation with application
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}