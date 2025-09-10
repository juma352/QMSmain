<?php

namespace App\Policies;

use App\Models\CqiProject;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Auth\Access\HandlesAuthorization;

class CqiProjectPolicy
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
        return $this->permissionService->can($user, 'cqi-projects', 'view');
    }

    public function view(User $user, CqiProject $cqiProject)
    {
        return $this->permissionService->can($user, 'cqi-projects', 'view');
    }

    public function create(User $user)
    {
        return $this->permissionService->can($user, 'cqi-projects', 'create');
    }

    public function update(User $user, CqiProject $cqiProject)
    {
        return $this->permissionService->can($user, 'cqi-projects', 'edit');
    }

    public function delete(User $user, CqiProject $cqiProject)
    {
        return $this->permissionService->can($user, 'cqi-projects', 'delete');
    }
}
