<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    protected $resources = [
        'audits',
        'programs',
        'standards',
        'staff',
        'checklists',
        'cqi-projects',
        'users',
    ];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Setting::class);
        $users = User::with('settings')->get();
        $settings = Setting::all()->groupBy('user_id');

        return view('settings.index', [
            'users' => $users,
            'settings' => $settings,
            'resources' => $this->resources,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', Setting::class);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permissions' => 'required|array',
        ]);

        $userId = $request->input('user_id');
        $permissions = $request->input('permissions');

        foreach ($this->resources as $resource) {
            $can_view = isset($permissions[$resource]['can_view']);
            $can_create = isset($permissions[$resource]['can_create']);
            $can_edit = isset($permissions[$resource]['can_edit']);
            $can_delete = isset($permissions[$resource]['can_delete']);

            Setting::updateOrCreate(
                [
                    'user_id' => $userId,
                    'resource' => $resource,
                ],
                [
                    'can_view' => $can_view,
                    'can_create' => $can_create,
                    'can_edit' => $can_edit,
                    'can_delete' => $can_delete,
                ]
            );
        }

        return redirect()->route('settings.index')->with('success', 'Permissions updated successfully.');
    }
}
