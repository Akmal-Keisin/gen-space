<?php

use App\Console\Commands\SyncPermissionsCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('permission:sync', function () {
    $this->call(SyncPermissionsCommand::class);
})->purpose('Sync permissions from Permissions constant class to database');

// Commands are auto-discovered in app/Console/Commands
