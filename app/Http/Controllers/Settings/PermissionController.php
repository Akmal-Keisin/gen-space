<?php

namespace App\Http\Controllers\Settings;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PermissionController extends Controller
{
	public function index(): Response
	{
		$permissionGroups = Permissions::list();

		return Inertia::render('Settings/Permission/Index', [
			'permissionGroups' => $permissionGroups,
			'can' => [
				'view' => Gate::allows('settings.permissions:view'),
			],
		]);
	}
}
