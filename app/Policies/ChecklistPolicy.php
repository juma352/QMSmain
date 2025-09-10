<?php

namespace App\Policies;

use App\Models\Checklist;
use App\Models\User;
use App\Services\PermissionService;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChecklistPolicy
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
        return $this->permissionService->can($user, 'checklists', 'view');
    }

    public function view(User $user, Checklist $checklist)
    {
        return $this->permissionService->can($user, 'checklists', 'view');
    }

    public function create(User $user)
    {
        return $this->permissionService->can($user, 'checklists', 'create');
    }

    public function update(User $user, Checklist $checklist)
    {
        return $this->permissionService->can($user, 'checklists', 'edit');
    }

    public function delete(User $user, Checklist $checklist)
    {
        return $this->permissionService->can($user, 'checklists', 'delete');
    }
}
