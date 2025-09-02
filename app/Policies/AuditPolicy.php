<?php

namespace App\Policies;

use App\Models\Audit;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Auth\Access\HandlesAuthorization;

class AuditPolicy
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
        return $this->permissionService->can($user, 'audits', 'view');
    }

    public function view(User $user, Audit $audit)
    {
        return $this->permissionService->can($user, 'audits', 'view');
    }

    public function create(User $user)
    {
        return $this->permissionService->can($user, 'audits', 'create');
    }

    public function update(User $user, Audit $audit)
    {
        return $this->permissionService->can($user, 'audits', 'edit');
    }

    public function delete(User $user, Audit $audit)
    {
        return $this->permissionService->can($user, 'audits', 'delete');
    }

    public function restore(User $user, Audit $audit)
    {
        //
    }

    public function forceDelete(User $user, Audit $audit)
    {
        //
    }
}