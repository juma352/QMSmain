<?php

namespace App\Policies;

use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    protected $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function before(User $user, $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return $this->permissionService->can($user, 'users', 'view');
    }

    public function view(User $user, User $model) // Renamed $user to $model to avoid conflict
    {
        return $this->permissionService->can($user, 'users', 'view');
    }

    public function create(User $user)
    {
        return $this->permissionService->can($user, 'users', 'create');
    }

    public function update(User $user, User $model) // Renamed $user to $model to avoid conflict
    {
        return $this->permissionService->can($user, 'users', 'edit');
    }

    public function delete(User $user, User $model) // Renamed $user to $model to avoid conflict
    {
        return $this->permissionService->can($user, 'users', 'delete');
    }
}
