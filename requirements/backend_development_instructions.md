- [NS Project Backend Development Guide](#ns-project-backend-development-guide)
  - [Overview](#overview)
  - [Tech \& Libraries](#tech--libraries)
  - [Folder Structure](#folder-structure)
  - [Routing](#routing)
  - [Controllers](#controllers)
  - [Form Requests](#form-requests)
  - [Models \& Eloquent](#models--eloquent)
  - [Policies \& Permissions](#policies--permissions)
  - [Resources \& Transformers](#resources--transformers)
  - [Inertia Responses](#inertia-responses)
  - [Validation \& Errors](#validation--errors)
  - [Middlewares](#middlewares)
  - [Testing](#testing)
  - [Conventions](#conventions)

# NS Project Backend Development Guide

## Overview
This guide describes how we structure backend code (Laravel 12, PHP 8.4) so it’s consistent and easy to extend. It mirrors the FirstStageDevelopment requirements and coordinates with the frontend guide for route names and data shapes.

## Tech & Libraries
- Laravel 12 (Inertia stack, Vue 3 frontend)
- PHP 8.4 (strict types where helpful)
- Spatie Laravel Permission for roles/permissions
- Laravel Pint (format), Psalm or PHPStan (optional static analysis)

## Folder Structure
- `app/Http/Controllers/*` — controllers by domain
- `app/Http/Requests/*` — form requests per action
- `app/Http/Middleware/*` — custom middlewares
- `app/Models/*` — Eloquent models, relations, scopes
- `app/Policies/*` — authorization policies (optional; Spatie perms primary)
- `app/Http/Resources/*` — API resources/transformers for Inertia props
- `routes/*.php` — route groups per domain (see routes files in repo)
- `resources/js/*` — frontend (see frontend guide)

Naming:
- Controllers: `UsersController`, `RegionsController`, `VillagesController`, `GroupsController`
- Sub-modules: `UserData/BioController`, `UserData/ForeignerController`, etc.
- Requests: `StoreRegionRequest`, `UpdateRegionRequest`, `UpsertUserBioRequest`
- Resources: `UserResource`, `UserBioResource`, etc.

## Routing
Use named routes consistent with requirements and frontend.

Conventions:
- Middleware: `auth`, `verified`, `permission:<key>` on route definitions
- Prefixes: `/master-data/...`, `/settings/...`, `/admin-management`
- Route files: `routes/master-data.php`, `routes/settings.php`, `routes/web.php` glue

Examples (pseudocode):
```php
Route::middleware(['auth','verified'])
	->prefix('master-data')
	->group(function () {
		Route::get('user', [UsersController::class, 'index'])->name('master-data.users.index')->middleware('permission:master-data.users:view');
		Route::get('user/create', [UsersController::class, 'create'])->name('master-data.users.create')->middleware('permission:master-data.users:create');
		Route::post('user', [UsersController::class, 'store'])->name('master-data.users.store')->middleware('permission:master-data.users:create');
		Route::get('user/{user}/edit', [UsersController::class, 'edit'])->name('master-data.users.edit')->middleware('permission:master-data.users:edit');
		Route::put('user/{user}', [UsersController::class, 'update'])->name('master-data.users.update')->middleware('permission:master-data.users:edit');
		Route::get('user/{user}', [UsersController::class, 'show'])->name('master-data.users.show')->middleware('permission:master-data.users:detail');
		Route::delete('user/{user}', [UsersController::class, 'destroy'])->name('master-data.users.destroy')->middleware('permission:master-data.users:delete');

		// Sub Modules hub
		Route::get('user/{user}/data', [UserData\HubController::class, 'index'])->name('master-data.users.data')->middleware('permission:master-data.users:edit');

		// Sub Modules manage (create-or-edit)
		Route::prefix('user/{user}/data')->group(function () {
			Route::get('bio', [UserData\BioController::class, 'edit'])->name('master-data.users.data.bio.edit')->middleware('permission:master-data.users.bio:edit');
			Route::match(['post','put','patch'], 'bio', [UserData\BioController::class, 'upsert'])->name('master-data.users.data.bio.upsert')->middleware('permission:master-data.users.bio:edit');

			Route::get('foreigner', [UserData\ForeignerController::class, 'edit'])->name('master-data.users.data.foreigner.edit')->middleware('permission:master-data.users.foreigner:edit');
			Route::match(['post','put','patch'], 'foreigner', [UserData\ForeignerController::class, 'upsert'])->name('master-data.users.data.foreigner.upsert')->middleware('permission:master-data.users.foreigner:edit');

			// ... education (elementary, junior, senior, college), job, marriage
		});
	});
```

## Controllers
Pattern:
- Keep actions thin: delegate to Form Requests for validation, to models/services for data work
- Return `Inertia::render()` with Resources for props
- Use `->with()` flash for toasts

UsersController actions:
- `index()` — list with filters/search/sort; eager load `group`
- `create()` — data for selects (groups)
- `store(StoreUserRequest)` — hash password, create
- `edit(User $user)` — load for edit, plus groups
- `update(UpdateUserRequest, User $user)` — update, password optional
- `show(User $user)` — eager load all optional sub-module relations for Details view
- `destroy(User $user)` — soft delete; flash success

UserData controllers (per sub module):
- `edit(User $user)` — load existing or empty DTO; return manage page
- `upsert(Upsert<Sub>Request, User $user)` — create or update single-record table

## Form Requests
Create requests per action to centralize rules and authorize.
- `StoreUserRequest`, `UpdateUserRequest`
- `UpsertUserBioRequest`, `UpsertUserForeignerRequest`, `UpsertUserEducationElementaryRequest`, ...

Conventions:
- `authorize()` via permission check or rely on route middleware
- Rules mirror requirements (unique phone, dependent selects chain checks, enum values)
- Use custom `Rule::unique(...)->ignore($user->id)` for edits

## Models & Eloquent
Models: `User`, `Group`, `Province`, `Regency`, `Region`, `Village`, and sub-module models: `UserBio`, `UserForeigner`, `UserEducationElementary`, `UserEducationJuniorHigh`, `UserEducationSeniorHigh`, `UserEducationCollege`, `UserJob`, `UserMarriage`.

Conventions:
- Fillable/guarded: prefer explicit `$fillable`
- Casting: enums and dates (`date_of_birth`, enum-like fields)
- Relations:
	- `User` belongsTo `Group`
	- Optional hasOne relations to each sub module model
	- Foreigner data has nullable FKs to location hierarchy
- Scopes: `scopeSearch($q, $term)`, `scopeFilterByGroup($q, $groupId)`

## Policies & Permissions

Spatie Laravel Permission is the primary authorization mechanism. Keep naming consistent and pair route middleware with server-side checks when rendering UI.

Naming
- Permissions: `module:action` or `module.section:action`
  - Users: `master-data.users:view|create|edit|delete|detail`
  - Sub modules manage: `master-data.users.<key>:edit` (e.g., `master-data.users.bio:edit`)
- Roles: semantic (e.g., `Admin`, `Staff`, `Viewer`)

Applying permissions
- On routes: `->middleware(['permission:master-data.users:edit'])`
- In controllers/services: `Gate::authorize('permission-name')` is not used directly; instead check via `auth()->user()->can('permission-name')` when needed (e.g., conditional eager loading/branching)
- In Blade/Inertia (server-provided flags): pass `can` map in Inertia props, e.g., `['create' => $request->user()->can('master-data.users:create'), ...]` to toggle UI actions

Seeding roles/permissions
- Define canonical permissions in a seeder (e.g., `Database\Seeders\PermissionSeeder`)
- Use `Permission::findOrCreate($name)` and `Role::findOrCreate($name)`
- Assign permissions to roles via `$role->syncPermissions([...])`
- Assign roles to users in admin management module

Caching
- Spatie caches permissions; after seeding or changing permissions/roles, call `app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions()`

Policies interplay
- Prefer Spatie permissions for most checks
- Use Laravel Policies only for object-level checks or complex conditions beyond simple permission names
- When policies exist, register them in `AuthServiceProvider` and call `$this->authorize('update', $model)` alongside permission middleware

Testing
- Feature tests should assert 403 when permission is missing
- Ensure seeded roles/permissions exist in test setup
- Assert `can` flags in Inertia props reflect user permissions

## Resources & Transformers
Use Laravel API Resources to shape props sent to Inertia pages.
- `UserResource` with nested `GroupResource`
- Optional data resources loaded only when needed (Details view or manage page)
- Keep shapes stable for frontend predictability

## Inertia Responses
- `Inertia::render('Users/Index', [ ...props ])`
- Use pagination for Index
- Flash messages on successful store/update/delete: `session()->flash('success', '...')`

## Validation & Errors
- Return 422 with error bag from Form Requests
- For dependent selects, validate hierarchical consistency (province→regency→region→village)
- Ensure single-record per user using DB unique index and `updateOrCreate`

## Middlewares
- `EnsureHasPermission` (use Spatie middleware), `HandleInertiaRequests` standard
- Consider `TrimStrings`, `ConvertEmptyStringsToNull`, and rate limiting for store/update

## Testing
- Feature tests for each controller action (happy path + auth/permission guards)
- Form Request tests for validation rules (unique, enums, relations)
- Model tests for relations and scopes

## Conventions
- Use route model binding (`User $user`)
- Transactions for multi-write operations
- Use `AppServiceProvider` to share globals (e.g., toast messages keys)
- Logging: info on major changes; avoid sensitive data

