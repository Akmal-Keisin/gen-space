<?php

namespace App\Services;

use App\Constant\Permissions as PermissionConstants;
use Illuminate\Support\Arr;

class PermissionSyncService
{
    /**
     * Sync all permissions defined in constants into the database.
     * Optionally prune permissions that are no longer in constants.
     */
    public function sync(bool $prune = false): array
    {
        $defined = $this->gather();

        // Resolve Permission model class from config (fallback to Spatie default FQCN string)
        $permissionModelClass = config('permission.models.permission', 'Spatie\\Permission\\Models\\Permission');
        if (!class_exists($permissionModelClass)) {
            throw new \RuntimeException('Spatie Permission package not installed or configured.');
        }

        // Ensure all defined permissions exist
        foreach ($defined as $perm) {
            \call_user_func([$permissionModelClass, 'findOrCreate'], $perm);
        }

        $pruned = [];
        if ($prune) {
            /** @var \Illuminate\Database\Eloquent\Builder $qb */
            $qb = \call_user_func([$permissionModelClass, 'query']);
            $existing = $qb->pluck('name')->all();
            $toDelete = array_diff($existing, $defined);
            if (!empty($toDelete)) {
                \call_user_func([$permissionModelClass, 'whereIn'], 'name', $toDelete)->delete();
                $pruned = array_values($toDelete);
            }
        }

        // refresh Spatie cache (use string to avoid hard dependency during static analysis)
        $registrarClass = 'Spatie\\Permission\\PermissionRegistrar';
        if (class_exists($registrarClass)) {
            app($registrarClass)->forgetCachedPermissions();
        }

        return [
            'created_or_existing' => $defined,
            'pruned' => $pruned,
        ];
    }

    /**
     * Flatten permissions from constants.
     */
    private function gather(): array
    {
        $modules = PermissionConstants::list();
        $perms = [];
        foreach ($modules as $module) {
            $perms = array_merge($perms, Arr::get($module, 'permissions', []));
        }
        // de-duplicate and sort for stable output
        $perms = array_values(array_unique($perms));
        sort($perms);
        return $perms;
    }
}
