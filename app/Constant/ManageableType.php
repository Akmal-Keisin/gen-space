<?php

namespace App\Constant;

use ReflectionClass;

class ManageableType
{
    public const REGION = [
        'label' => 'Region',
        'value' => 'region'
    ];
    public const VILLAGE = [
        'label' => 'Village',
        'value' => 'village'
    ];
    public const GROUP = [
        'label' => 'Group',
        'value' => 'group'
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
        return array_map(fn($item) => $item['value'], array_values($reflectionClass->getConstants()));
    }
}
