<?php

namespace App\Constant;

use ReflectionClass;

class Permissions
{
    // Master Data: Users
    const MASTER_DATA_USERS = [
        'moduleName' => 'Master Data Users',
        'permissions' => [
            'master-data.users:view',
            'master-data.users:create',
            'master-data.users:edit',
            'master-data.users:delete',
            'master-data.users:detail',
            // Sub Modules (manage)
            'master-data.users.bio:edit',
            'master-data.users.foreigner:edit',
            'master-data.users.education-elementary:edit',
            'master-data.users.education-junior:edit',
            'master-data.users.education-senior:edit',
            'master-data.users.education-college:edit',
            'master-data.users.job:edit',
            'master-data.users.marriage:edit',
        ],
    ];

    // Master Data: Region
    const MASTER_DATA_REGION = [
        'moduleName' => 'Master Data Region',
        'permissions' => [
            'master-data.region:view',
            'master-data.region:create',
            'master-data.region:edit',
            'master-data.region:delete',
        ],
    ];

    // Master Data: Village
    const MASTER_DATA_VILLAGE = [
        'moduleName' => 'Master Data Village',
        'permissions' => [
            'master-data.village:view',
            'master-data.village:create',
            'master-data.village:edit',
            'master-data.village:delete',
        ],
    ];

    // Master Data: Group
    const MASTER_DATA_GROUP = [
        'moduleName' => 'Master Data Group',
        'permissions' => [
            'master-data.group:view',
            'master-data.group:create',
            'master-data.group:edit',
            'master-data.group:delete',
        ],
    ];

    // Settings: Roles
    const SECURITY_ROLES = [
        'moduleName' => 'Settings Roles',
        'permissions' => [
            'security.roles:view',
            'security.roles:create',
            'security.roles:edit',
            'security.roles:delete',
        ],
    ];

    // Settings: Permissions
    const SECURITY_PERMISSIONS = [
        'moduleName' => 'Settings Permissions',
        'permissions' => [
            'security.permissions:view',
            'security.permissions:create',
            'security.permissions:edit',
            'security.permissions:delete',
        ],
    ];

    // Admin Management
    const SECURITY_ADMINS = [
        'moduleName' => 'Admin Management',
        'permissions' => [
            'security.admins:view',
            'security.admins:create',
            'security.admins:edit',
            'security.admins:delete',
            'security.admins:detail',
        ],
    ];

    // Main: Scheduling
    const MAIN_SCHEDULING = [
        'moduleName' => 'Scheduling',
        'permissions' => [
            'scheduling:view',
            'scheduling:create',
            'scheduling:edit',
            'scheduling:delete',
            'scheduling:detail',
        ],
    ];

    // Main: Attendance
    const MAIN_ATTENDANCE = [
        'moduleName' => 'Attendance',
        'permissions' => [
            'attendance:view',
            'attendance:create',
            'attendance:edit',
            'attendance:delete',
            'attendance:detail',
            'attendance:scan',
            'attendance.dashboard:view',
        ],
    ];

    /**
     * Return all contant value list as array
     */
    public static function list()
    {
        $reflectionClass = new ReflectionClass(__CLASS__);

        return array_values($reflectionClass->getConstants());
    }

    /**
     * Filter permissions based on the view permission policy.
     * If the view permission of a module is not present in the input array,
     * all other permissions of that module are removed.
     */
    public static function filterByViewPolicy(array $permissions): array
    {
        $groups = self::list();
        $inputPermissions = array_values($permissions);
        $filteredPermissions = [];

        foreach ($groups as $group) {
            if (! is_array($group) || ! isset($group['permissions'])) {
                continue;
            }

            $groupPermissions = $group['permissions'];

            // Find the view permission in this group
            $viewPermission = null;
            foreach ($groupPermissions as $permission) {
                if (str_ends_with($permission, ':view')) {
                    $viewPermission = $permission;
                    break;
                }
            }

            if ($viewPermission) {
                $hasView = in_array($viewPermission, $inputPermissions);
                foreach ($groupPermissions as $permission) {
                    if (in_array($permission, $inputPermissions)) {
                        if ($permission === $viewPermission || $hasView) {
                            $filteredPermissions[] = $permission;
                        }
                    }
                }
            } else {
                // If there's no view permission defined for this group, keep existing selected permissions
                foreach ($groupPermissions as $permission) {
                    if (in_array($permission, $inputPermissions)) {
                        $filteredPermissions[] = $permission;
                    }
                }
            }
        }

        // Also keep any input permissions that might not belong to any defined group,
        // though in practice all should belong to a group.
        $allGroupPermissions = [];
        foreach ($groups as $group) {
            if (is_array($group) && isset($group['permissions'])) {
                $allGroupPermissions = array_merge($allGroupPermissions, $group['permissions']);
            }
        }

        foreach ($inputPermissions as $permission) {
            if (! in_array($permission, $allGroupPermissions)) {
                $filteredPermissions[] = $permission;
            }
        }

        return array_values(array_unique($filteredPermissions));
    }
}
