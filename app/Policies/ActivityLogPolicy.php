<?php

namespace App\Policies;

use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogPolicy
{
    public function viewAny(User $user): bool
    {
        // super_admin : tout voir
        // agency_admin : journal de son agence (scope déjà appliqué par BelongsToAgency sur les modèles métier)
        return $user->isSuperAdmin() || $user->isAgencyAdmin();
    }

    public function view(User $user, ActivityLog $activityLog): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        // L’admin d’agence ne voit que son agence
        return $user->isAgencyAdmin()
            && $activityLog->agency_id === $user->agency_id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ActivityLog $activityLog): bool
    {
        return false;
    }

    public function delete(User $user, ActivityLog $activityLog): bool
    {
        return false;
    }
}
