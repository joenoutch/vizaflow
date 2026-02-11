<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'source',
        'status',
        'read_at',
        'handled_at',
        'handled_by_user_id',
    ];

    protected $casts = [
        'read_at'    => 'datetime',
        'handled_at' => 'datetime',
    ];

    public function handler()
    {
        return $this->belongsTo(\App\Models\User::class, 'handled_by_user_id');
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
