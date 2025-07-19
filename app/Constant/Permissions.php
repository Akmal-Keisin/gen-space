<?php

namespace App\Constant;

use ReflectionClass;

class Permissions
{
    const MASTER_DATA_USERS = [
        'moduleName' => 'Master Data Users',
        'permissions' => [
            'master-data.users:view',
            'master-data.users:detail',
            'master-data.users:create',
            'master-data.users:edit',
            'master-data.users:delete',
        ]
    ];
    const MASTER_DATA_REGION = [
        'moduleName' => 'Master Data Region',
        'permissions' => [
            'master-data.region:view',
            'master-data.region:detail',
            'master-data.region:create',
            'master-data.region:edit',
            'master-data.region:delete',
        ]
    ];
    const MASTER_DATA_VILLAGE = [
        'moduleName' => 'Master Data Village',
        'permissions' => [
            'master-data.village:view',
            'master-data.village:detail',
            'master-data.village:create',
            'master-data.village:edit',
            'master-data.village:delete',
        ]
    ];
    const MASTER_DATA_GROUP = [
        'moduleName' => 'Master Data Group',
        'permissions' => [
            'master-data.group:view',
            'master-data.group:detail',
            'master-data.group:create',
            'master-data.group:edit',
            'master-data.group:delete',
        ]
    ];

    /**
     * Return all contant value list as array
     */
    public static function list()
    {
        $reflectionClass = new ReflectionClass(__CLASS__);
        return array_values($reflectionClass->getConstants());
    }
}
