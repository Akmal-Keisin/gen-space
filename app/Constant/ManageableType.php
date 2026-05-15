<?php

namespace App\Constant;

use ReflectionClass;

class ManageableType
{
    public const REGION = [
        'label' => 'Region',
        'value' => 'region',
        'model' => 'App\Models\Region',
    ];

    public const VILLAGE = [
        'label' => 'Village',
        'value' => 'village',
        'model' => 'App\Models\Village',
    ];

    public const GROUP = [
        'label' => 'Group',
        'value' => 'group',
        'model' => 'App\Models\Group',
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
     * Return all constant values only as array
     */
    public static function values()
    {
        $reflectionClass = new ReflectionClass(__CLASS__);

        return array_map(fn ($item) => $item['value'], array_values($reflectionClass->getConstants()));
    }
}
