<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log(
        string $action,
        ?Model $target = null,
        ?array $changes = null,
        ?Request $request = null
    ): void {
        $user = Auth::user();

        $log = new ActivityLog();
        $log->user_id = $user?->id;
        $log->agency_id = $user?->agency_id;
        $log->action = $action;

        if ($target !== null) {
            $log->target()->associate($target);
        }

        $log->changes = $changes;

        $r = $request ?? request();

        if ($r) {
            $log->ip_address = $r->ip();
            $log->user_agent = (string) $r->userAgent();
            $log->url = (string) $r->fullUrl();
            $log->method = (string) $r->method();
        }

        $log->save();
    }
}
