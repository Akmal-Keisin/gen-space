# Admin Authentication Migration Summary

## Changes Made

### 1. Database Layer
- **Created Migration**: `database/migrations/2025_01_19_000000_create_admins_table.php`
  - Table: `admins`
  - Columns: id, name, username (unique), password, remember_token, timestamps
  - Username is the unique identifier for login
  - Matches structure from `database_structure.md` with username substitution

- **Updated Migration**: `database/migrations/0001_01_01_000000_create_users_table.php`
  - Added `admin_id` column to `sessions` table to support Admin authentication sessions
  - Kept `user_id` for backward compatibility with Users

### 2. Model Layer
- **Created Model**: `app/Models/Admin.php`
  - Extends `Authenticatable`
  - Uses `HasRoles` trait from Spatie Permission
  - Uses `HasFactory`, `Notifiable`
  - Fillable: name, username, password
  - Casts password to hashed
  - Hidden: password, remember_token
  - Overrides `getAuthIdentifierName()` to return 'username' for authentication

### 3. Configuration Layer
- **Updated**: `config/auth.php`
  - Changed default password broker from `users` to `admins`
  - Changed `web` guard provider from `users` to `admins`
  - Added `admins` provider using Admin model
  - Kept `users` provider for reference (still uses User model)
  - Added `admins` password broker configuration
  - Kept `users` password broker for backward compatibility

### 4. Application Layer
- **Updated**: `app/Console/Commands/CreateSuperAdmin.php`
  - Changed from `User` model to `Admin` model
  - Updated to use `username` instead of `phone_number`
  - Added username format validation (alphanumeric, underscore, hyphen only)
  - Updated description to reflect "Super Admin" instead of "Super Admin user"
  - Variable names changed from `$user` to `$admin`
  - Command now creates/updates records in `admins` table by username

- **Updated**: `app/Providers/AppServiceProvider.php`
  - Comment updated to reflect "admins" instead of "users"
  - Gate::before logic unchanged (still checks for 'Super Admin' role)

- **Updated**: `requirements/development_instructions.md`
  - Updated Super Admin section to reflect Admin model
  - Clarified that Users table is for application members
  - Clarified that Admins table is for authenticated staff

## How to Use

### Run Migrations
```bash
php artisan migrate
```

### Create Super Admin
```bash
# Interactive mode (prompts for all inputs)
php artisan make:super-admin

# With username provided
php artisan make:super-admin admin_user

# With username and name
php artisan make:super-admin admin_user --name="Jane Admin"
```

### Authentication Flow
- Admins log in using username and password
- Username must be alphanumeric (can include underscore and hyphen)
- Authentication uses the `web` guard (session-based)
- Super Admin role bypasses all permission checks via Gate::before
- Sessions are stored with `admin_id` reference

## Separation of Concerns

### Admins Table
- Purpose: Authenticated staff/administrators who manage the system
- Has roles and permissions (via Spatie)
- Uses username for login (alphanumeric, underscore, hyphen)
- Simplified structure focused on authentication and authorization

### Users Table
- Purpose: Application members/users being managed
- Has group_id for organizational structure
- Has extensive profile data tables (bio, education, job, etc.)
- May or may not have authentication (depends on future requirements)

## Testing Verification

✅ Model loads without syntax errors
✅ Migration preview shows correct structure
✅ Command help displays updated description
✅ Auth config references Admin model
✅ Gate::before hook works with Admin model (has HasRoles trait)

## Next Steps (Optional)

1. Update login forms/controllers to use username field instead of email
2. Create Admin-specific middleware if needed
3. Create AdminFactory for testing
4. Add feature tests for Admin authentication with username
5. Consider creating admin:list command to view all admins
6. Consider creating admin:remove-role command for demotion
7. Implement rate limiting on login attempts
