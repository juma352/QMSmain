<?php

namespace App\Policies;

use App\Models\Standard;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Auth\Access\HandlesAuthorization;

class StandardPolicy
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
        return $this->permissionService->can($user, 'standards', 'view');
    }

    public function view(User $user, Standard $standard)
    {
        return $this->permissionService->can($user, 'standards', 'view');
    }

    public function create(User $user)
    {
        return $this->permissionService->can($user, 'standards', 'create');
    }

    public function update(User $user, Standard $standard)
    {
        return $this->permissionService->can($user, 'standards', 'edit');
    }

    public function delete(User $user, Standard $standard)
    {
        return $this->permissionService->can($user, 'standards', 'delete');
    }
}
