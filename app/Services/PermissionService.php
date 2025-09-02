<?php

namespace App\Services;

use App\Models\User;
use App\Models\Setting;

class PermissionService
{
    public function can(User $user, string $resource, string $action): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        $permission = Setting::where('user_id', $user->id)
                             ->where('resource', $resource)
                             ->first();

        if (!$permission) {
            return false;
        }

        $column = 'can_' . $action;

        return $permission->$column ?? false;
    }
}
