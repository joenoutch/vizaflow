<?php

namespace App\Policies;

use App\Models\Agency;
use App\Models\User;

class AgencyPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        // Les super admin ont tous les droits sur les agences
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Agency $agency): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Agency $agency): bool
    {
        return false;
    }

    public function delete(User $user, Agency $agency): bool
    {
        return false;
    }
}
