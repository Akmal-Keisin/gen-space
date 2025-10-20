- [NS Project Development Instructions](#ns-project-development-instructions)
  - [Purpose](#purpose)
  - [Read This First](#read-this-first)
  - [Development Stages](#development-stages)
  - [How We Work](#how-we-work)
  - [Backend Standards](#backend-standards)
  - [Frontend Standards](#frontend-standards)
  - [Database \& Migrations](#database--migrations)
  - [Permissions \& Roles](#permissions--roles)
  - [Testing \& QA](#testing--qa)
  - [Git \& PR Process](#git--pr-process)
  - [Checklist Before You Commit](#checklist-before-you-commit)

# NS Project Development Instructions

## Purpose
This is the starting gate for anyone developing on this project. It ensures we build with a consistent, simple, and organized style across backend and frontend.

## Read This First
Before writing code, read the requirement docs under `requirements/`:
- First Stage modules: `requirements/FirstStageDevelopment/*`
- Frontend guide: `requirements/frontend_development_instructions.md`
- Backend guide: `requirements/backend_development_instructions.md`
- Module-specific requirements: e.g., master data, user management

Decisions and naming (routes, permissions, data shapes) must follow these docs.

## Development Stages
We work in stages (First, Second, Third, ...). Each stage ships focused modules and conventions.
- Always consult the current stage folder under `requirements/`
- If a future stage adds/changes behavior, document it under the relevant stage folder and update the guides when merging
- Keep backward compatibility where possible; note any intentional breaking change

Stage template
- To create a new stage, copy `requirements/StageTemplate/instructions.md` into `requirements/<YourStageName>/instructions.md`, then fill in the placeholders and add your stage’s module requirement files.

## How We Work
- Keep it simple: no unnecessary abstractions; prefer readable, conventional Laravel + Vue code
- Consistency over cleverness: follow the guides for route names, file locations, components, and spacing
- One responsibility per file/component; reuse shared building blocks
- Document any deviation in the MR/PR description

## Backend Standards
See `requirements/backend_development_instructions.md` for details. Highlights:
- Laravel 12, PHP 8.4, Spatie Permissions
- Routes match requirement names (e.g., `master-data.users.*`); use permission middleware
- Thin controllers with Form Requests; Inertia responses with Resources
- Models: explicit `$fillable`, relations, scopes; optional policies for complex cases
- Services for cross-cutting logic (e.g., permission sync)

## Frontend Standards
See `requirements/frontend_development_instructions.md` for details. Highlights:
- Vue 3 + Inertia + Tailwind + shadcn-vue
- Consistent layout: App shell, List, Create/Edit, Details, Sub Modules Hub
- Reusable components: FormField, Table + Toolbar, Toast/Dialogs
- Spacing and grid conventions; pass server-provided `can` flags to toggle UI

## Database & Migrations
- Schema source of truth: `database/database_structure.md`
- Write migrations per change; keep them idempotent and reversible
- Use timezone-aware timestamps; soft deletes on master data where specified
- Ensure single-record tables use `user_id` unique index (per User sub-module)
- After adding tables/columns, update `database_structure.md`

## Permissions & Roles
	- `php artisan permissions:sync` (create/update)
	- `php artisan permissions:sync --prune` (optional prune)

## Super Admin Role & Authentication

- We use Spatie Permission. A global bypass is configured via Gate::before in `App\Providers\AppServiceProvider` for admins with the `Super Admin` role.
- Authentication uses the `Admin` model (stored in `admins` table) with username as the login identifier.
- Create the Super Admin interactively:
  - Run the artisan command and follow prompts to set username, name, and password.
  - Command: `php artisan make:super-admin [username] --name="Your Name"`
  - Username must be alphanumeric (can include underscore and hyphen)
  - The role `Super Admin` will be created if missing and assigned.
  - You can re-run to update the same admin (matched by username).
- Users table remains for application users (members); Admins table is for authenticated staff/administrators.
## Testing & QA
- Backend: feature tests for routes/permissions, request validation, and model relations
## Git & PR Process
- Branch from `main`, use descriptive names: `feature/<module>-<short-description>` or `fix/<issue>`
- Keep PRs small and focused; link to the requirement module you’re implementing
- Ensure migrations, docs, and guides are updated in the same PR when behavior changes
- CI checks must pass (lint/build/tests if configured)

## Checklist Before You Commit
- Requirements read and followed (routes, permissions, UI/UX patterns)
- Code in correct folders with consistent names
- Migrations and `database_structure.md` updated
- Permissions synced (and cache cleared by the command)
- Inertia props and resources match frontend expectations
- Tests updated/added where relevant; manual QA done for impacted pages

---

## Current Progress (Oct 19, 2025)

Implemented
- Master Data: Region, Village, Group (list/create/edit/delete) with Resources and Form Requests
- Users: list/create/edit/delete, Details view, Additional Data hub
- User Additional Data sub-modules: Bio, Foreigner, Education (Elementary/Junior/Senior/College), Job, Marriage with single-record upsert
- Permissions: Constants defined; sync command available via `php artisan permissions:sync` (see routes/console.php). Controllers guarded via middleware; UI now consumes `can` flags to gate buttons.
- Database: Migrations for core and sub-module tables with `user_id` unique constraints; schema documented in `database/database_structure.md`.

Pending / Follow-ups
- Master Data filters and cascading selects (Province→Regency→Region for Region/Village/Group forms). Currently lists are provided; client-side filtering logic can be added.
- Province/Regency list pages (optional this stage); they are used as selects in other modules per requirements.
- Tests: add minimal feature tests for route permissions and request validation.
- Optional: expose per-page `can` flags more broadly (e.g., create/edit views) for disabling submit when lacking permission.

How to Verify
- Run `php artisan migrate` and `php artisan permissions:sync`.
- Verify Master Data pages under `/master-data/*` and Users under `/master-data/user*` render and respect permissions.
- Use Hub under `/master-data/user/{id}/data` to manage sub-modules; saving redirects back with a success flash.

