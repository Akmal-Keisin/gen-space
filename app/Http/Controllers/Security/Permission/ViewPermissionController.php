<?php

namespace App\Http\Controllers\Security\Permission;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewPermissionController extends Controller
{
    public function index(): Response
    {
        $permissionGroups = Permissions::list();

        return Inertia::render('Security/Permission/Index', [
            'permissionGroups' => $permissionGroups,
            'can' => [
                'view' => Gate::allows('security.permissions:view'),
            ],
        ]);
    }
}
