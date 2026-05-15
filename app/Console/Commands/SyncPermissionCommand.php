<?php

namespace App\Console\Commands;

use App\Services\PermissionService;
use Illuminate\Console\Command;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'permission:sync';

    protected $description = 'Sync permissions from Permissions constant to database and optionally migrate legacy roles';

    public function __construct(
        private PermissionService $permissionService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Syncing permissions...');

        // Sync permissions from constant
        $this->permissionService->syncPermissions();
        $this->info('✓ Permissions synced successfully');

        // Create Super Admin role
        $superAdminRole = $this->permissionService->createSuperAdminRole();
        $this->info("✓ Super Admin role created/updated with {$superAdminRole->permissions()->count()} permissions");

        $this->info('All permissions synced successfully!');

        return Command::SUCCESS;
    }
}
