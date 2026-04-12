<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:super-admin {--default : Create a super admin with default credentials} {--force-default : Force the use of default credentials without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a super admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Super Admin User.');
        $this->newLine();

        $useDefault = $this->option('default');
        $autoConfirmUseDefault = $this->option('force-default');
        $name = '';
        $username = '';
        $password = '';
        $passwordConfirmation = '';

        if ($useDefault) {
            $defaultName = config('app.default_super_admin.name', 'Super Admin');
            $defaultUsername = config('app.default_super_admin.username', 'superadmin');
            $defaultPassword = config('app.default_super_admin.password', 'password');

            $this->warn('Creating super admin using default credentials!');
            $this->line('Name: ' . $defaultName);
            $this->line('Username: ' . $defaultUsername);
            $this->line('Password: ' . $defaultPassword);
            $this->newLine();

            if (!$this->confirm('Do you want to proceed with this credentials?', true) && !$autoConfirmUseDefault) {
                $this->info('Operation cancelled.');
                return;
            }

            $name = $defaultName;;
            $username = $defaultUsername;
            $password = $defaultPassword;
            $passwordConfirmation = $defaultPassword;
        } else {
            $name = $this->ask('name');
            $username = $this->ask('username');
            $password = $this->secret('password');
            $passwordConfirmation = $this->secret('password confirmation');
        }

        $validator = Validator::make([
            'name' => $name,
            'username' => $username,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'username', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8', 'same:password'],
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->line('- ' . $error);
            }
            return;
        }

        try {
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
            $this->newLine();
            $this->info('Super admin created successfully!');

            if ($useDefault) {
                $this->warn('⚠️ IMPORTANT: You are using default credentials! ⚠️');
                $this->warn('Please change the password after logging in.');
            }

            $this->line('Name: ' . $admin->name);
            $this->line('Username: ' . $admin->username);

            return;
        } catch (\Exception $e) {
            $this->error('An error occurred while creating the super admin: ' . $e->getMessage());
            return;
        }
    }
}
