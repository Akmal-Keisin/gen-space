<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:super-admin {username? : Username (used as unique login)} {--name= : Name of the admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update a Super Admin with full access. Prompts for password securely.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $username = $this->argument('username') ?? $this->ask('Enter username for Super Admin (will be used to login)');
        if (!$username) {
            $this->error('Username is required.');
            return self::FAILURE;
        }

        // Validate username format (alphanumeric, underscore, hyphen)
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
            $this->error('Username can only contain letters, numbers, underscores, and hyphens.');
            return self::FAILURE;
        }

        $name = $this->option('name') ?? $this->ask('Enter name for Super Admin', 'Super Admin');

        $password = $this->secret('Enter password');
        if (!$password) {
            $this->error('Password cannot be empty.');
            return self::FAILURE;
        }
        $confirm = $this->secret('Confirm password');
        if ($password !== $confirm) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        // Ensure Super Admin role exists
        $role = Role::firstOrCreate(['name' => 'Super Admin']);

        // Create or update admin
        $admin = Admin::updateOrCreate(
            ['username' => $username],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        // Assign role if not already assigned
        if (!$admin->hasRole($role->name)) {
            $admin->assignRole($role);
        }

        $this->info('Super Admin is ready.');
        $this->line('Username: ' . $admin->username);
        $this->line('Name: ' . $admin->name);
        $this->line('Role: ' . $role->name);
        return self::SUCCESS;
    }
}
