<?php

namespace App\Services;

use App\Constant\Permissions;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionService
{
    /**
     * Sync all permissions from the Permissions constant class to the database
     */
    public function syncPermissions(): void
    {
        DB::transaction(function () {
            $permissionsList = Permissions::list();

            foreach ($permissionsList as $module) {
                if (isset($module['permissions'])) {
                    foreach ($module['permissions'] as $permission) {
                        Permission::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => 'web',
                        ]);
                    }
                }
            }
        });
    }

    /**
     * Create a Super Admin role with all permissions
     */
    public function createSuperAdminRole(): Role
    {
        $role = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        // Give Super Admin all permissions
        $allPermissions = Permission::where('guard_name', 'web')->get();
        $role->syncPermissions($allPermissions);

        return $role;
    }
}
