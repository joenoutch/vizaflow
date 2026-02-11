<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            static::createActivityLogEntry($model, 'created');
        });

        static::updated(function (Model $model) {
            // On ne log que s’il y a de vrais changements
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            static::createActivityLogEntry($model, 'updated', $changes);
        });

        static::deleted(function (Model $model) {
            static::createActivityLogEntry($model, 'deleted');
        });
    }

    protected static function createActivityLogEntry(
        Model $model,
        string $event,
        array $changes = []
    ): void {
        // Pas de log pendant les commandes artisan (migrations, seed, etc.)
        if (app()->runningInConsole()) {
            return;
        }

        $request = request();
        $authUser = Auth::user();

        ActivityLog::create([
            'user_id'     => $authUser?->id,
            'agency_id'   => $authUser?->agency_id ?? ($model->agency_id ?? null),
            'action'      => class_basename($model) . '.' . $event,
            'target_type' => get_class($model),
            'target_id'   => $model->getKey(),
            'changes'     => ! empty($changes) ? $changes : null,
            'ip_address'  => $request?->ip(),
            'user_agent'  => $request?->userAgent(),
            'url'         => $request?->fullUrl(),
            'method'      => $request?->method(),
        ]);
    }
}
