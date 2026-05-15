<?php

namespace App\Constant;

use ReflectionClass;

class UserCategory
{
    public const PRE_SCHOOLER = [
        'label' => 'Pre Schooler',
        'value' => 'pre-schooler',
    ];

    public const GRADE_SCHOOLER = [
        'label' => 'Grade Schooler',
        'value' => 'grade-schooler',
    ];

    public const PRE_TEENAGER = [
        'label' => 'Pre Teenager',
        'value' => 'pre-teenager',
    ];

    public const TEENAGER = [
        'label' => 'Teenager',
        'value' => 'teenager',
    ];

    public const ADULT = [
        'label' => 'Adult',
        'value' => 'adult',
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
