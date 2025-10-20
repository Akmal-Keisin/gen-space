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

	// Master Data: Province
	const MASTER_DATA_PROVINCE = [
		'moduleName' => 'Master Data Province',
		'permissions' => [
			'master-data.province:view',
		],
	];

	// Master Data: Regency
	const MASTER_DATA_REGENCY = [
		'moduleName' => 'Master Data Regency',
		'permissions' => [
			'master-data.regency:view',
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
	const SETTINGS_ROLES = [
		'moduleName' => 'Settings Roles',
		'permissions' => [
			'settings.roles:view',
			'settings.roles:create',
			'settings.roles:edit',
			'settings.roles:delete',
		],
	];

	// Settings: Permissions
	const SETTINGS_PERMISSIONS = [
		'moduleName' => 'Settings Permissions',
		'permissions' => [
			'settings.permissions:view',
			'settings.permissions:create',
			'settings.permissions:edit',
			'settings.permissions:delete',
		],
	];

	// Admin Management
	const ADMIN_MANAGEMENT = [
		'moduleName' => 'Admin Management',
		'permissions' => [
			'admin-management:view',
			'admin-management:create',
			'admin-management:edit',
			'admin-management:delete',
			'admin-management:detail',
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
