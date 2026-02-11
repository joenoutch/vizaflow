<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;

trait BelongsToAgency
{
    public static function bootBelongsToAgency(): void
    {
        static::addGlobalScope(new AgencyScope());

        static::creating(function (Model $model): void {
            $user = auth()->user();

            if ($user && !$user->isSuperAdmin() && empty($model->agency_id)) {
                $model->agency_id = $user->agency_id;
            }
        });
    }
}
