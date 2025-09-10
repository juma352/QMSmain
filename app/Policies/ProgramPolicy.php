<?php

namespace App\Policies;

use App\Models\Program;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProgramPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    protected $permissionService;

    public function __construct(\App\Services\PermissionService $permissionService)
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
        return $this->permissionService->can($user, 'programs', 'view');
    }

    public function view(User $user, Program $program)
    {
        return $this->permissionService->can($user, 'programs', 'view');
    }

    public function create(User $user)
    {
        return $this->permissionService->can($user, 'programs', 'create');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Program  $program
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Program $program)
    {
        return $this->permissionService->can($user, 'programs', 'edit');
    }

    public function delete(User $user, Program $program)
    {
        return $this->permissionService->can($user, 'programs', 'delete');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Program  $program
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Program $program)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Program  $program
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Program $program)
    {
        //
    }
}
