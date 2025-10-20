<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\PermissionSyncService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('permissions:sync {--prune}', function () {
    /** @var PermissionSyncService $service */
    $service = app(PermissionSyncService::class);
    $result = $service->sync((bool) $this->option('prune'));

    $this->info('Permissions synced.');
    $this->line('Defined count: ' . count($result['created_or_existing']));
    if (!empty($result['pruned'])) {
        $this->warn('Pruned: ' . implode(', ', $result['pruned']));
    }
})->purpose('Sync Spatie permissions from App\Constant\Permissions constants');

// Commands are auto-discovered in app/Console/Commands
