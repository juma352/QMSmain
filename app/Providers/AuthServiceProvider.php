<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
                                'App\Models\ChecklistSubmission' => 'App\Policies\ChecklistSubmissionPolicy',
        'App\Models\Setting' => 'App\Policies\SettingPolicy',
        'App\Models\Audit' => 'App\Policies\AuditPolicy',
        'App\Models\Standard' => 'App\Policies\StandardPolicy',
        'App\Models\Staff' => 'App\Policies\StaffPolicy',
        'App\Models\Checklist' => 'App\Policies\ChecklistPolicy',
        'App\Models\CqiProject' => 'App\Policies\CqiProjectPolicy',
        'App\Models\User' => 'App\Policies\UserPolicy',



    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Internal Audit permissions
        Gate::define('view-internal-audits', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });
        Gate::define('create-internal-audit', function ($user) {
            return in_array($user->role, ['admin']);
        });
        Gate::define('edit-internal-audit', function ($user) {
            return in_array($user->role, ['admin']);
        });

        // External Audit permissions
        Gate::define('view-external-audits', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });
        Gate::define('create-external-audit', function ($user) {
            return in_array($user->role, ['admin']);
        });
        Gate::define('edit-external-audit', function ($user) {
            return in_array($user->role, ['admin']);
        });

        // Checklist permissions
        Gate::define('view-checklists', function ($user) {
            return in_array($user->role, ['admin', 'HOD', 'Staff']);
        });
        Gate::define('create-checklist', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });
        Gate::define('edit-checklist', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });

        // Submission permissions
        Gate::define('view-submissions', function ($user) {
            return in_array($user->role, ['admin', 'HOD', 'Staff']);
        });
        Gate::define('create-submission', function ($user) {
            return in_array($user->role, ['admin', 'HOD', 'Staff']);
        });
        Gate::define('edit-own-submission', function ($user, $submission) {
            return $user->id === $submission->user_id;
        });

        // Report permissions
        Gate::define('view-reports', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });
        Gate::define('generate-reports', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });

        // Settings permissions
        Gate::define('manage-settings', function ($user) {
            return $user->role === 'admin';
        });

        // Staff permissions
        Gate::define('view-staff-list', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });

        Gate::define('view-own-staff-details', function ($user, $staff) {
            return $user->email === $staff->email || in_array($user->role, ['admin', 'HOD']);
        });

        Gate::define('edit-own-staff-details', function ($user, $staff) {
            return $user->email === $staff->email || $user->role === 'admin';
        });

        Gate::define('manage-staff', function ($user) {
            return in_array($user->role, ['admin', 'HOD']);
        });
    }
}
