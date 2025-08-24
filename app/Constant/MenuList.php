<?php

namespace App\Constant;

use ReflectionClass;

class MenuList
{
    public const MAIN = [
        [
            'title' => 'Dashboard',
            'icon' => 'dashboard',
            'route' => 'dashboard',
        ],
    ];

    public const MASTER_DATA = [
        [
            'title' => 'Master Data Users',
            'icon' => 'users',
            'route' => 'master-data.users.index',
            'permissions' => Permissions::MASTER_DATA_USERS['permissions'],
        ],
        [
            'title' => 'Master Data Region',
            'icon' => 'map',
            'route' => 'master-data.region.index',
            'permissions' => Permissions::MASTER_DATA_REGION['permissions'],
        ],
        [
            'title' => 'Master Data Village',
            'icon' => 'home',
            'route' => 'master-data.village.index',
            'permissions' => Permissions::MASTER_DATA_VILLAGE['permissions'],
        ],
        [
            'title' => 'Master Data Group',
            'icon' => 'group',
            'route' => 'master-data.group.index',
            'permissions' => Permissions::MASTER_DATA_GROUP['permissions'],
        ],
    ];

    public const SUPERADMIN_AUTHORITY = [
        [
            'title' => 'Master Data Region',
            'icon' => 'map',
            'route' => 'master-data.region.index',
            'permissions' => Permissions::MASTER_DATA_REGION['permissions'],
        ],
        [
            'title' => 'Master Data Village',
            'icon' => 'home',
            'route' => 'master-data.village.index',
            'permissions' => Permissions::MASTER_DATA_VILLAGE['permissions'],
        ],
        [
            'title' => 'Master Data Group',
            'icon' => 'group',
            'route' => 'master-data.group.index',
            'permissions' => Permissions::MASTER_DATA_GROUP['permissions'],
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
}
