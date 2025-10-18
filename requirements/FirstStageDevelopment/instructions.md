# First Stage Development — Instructions

## Overview
This stage delivers the core foundations: authentication/authorization, admin management, master data, and user management (including optional user sub-modules). Build these first to establish the project hierarchy and conventions.

## Read Before You Build
You must read all stage requirements before starting any code:
- Admin Management & Auth: `requirements/FirstStageDevelopment/module_requirements_admin_management.md`
- Master Data: `requirements/FirstStageDevelopment/module_requirements_master_data.md`
- User Management (CRUD + Details + Sub Modules): `requirements/FirstStageDevelopment/module_requirements_user_management.md`
- Frontend Guide (patterns/components): `requirements/frontend_development_instructions.md`
- Backend Guide (routes/controllers/requests/permissions): `requirements/backend_development_instructions.md`

## Build Scope (Summary)
- Admin: auth flows, role/permission management, admin listing
- Master Data: Province/Regency/Region/Village/Group listing and CRUD per requirements
- Users: list/create/edit/delete; details view; additional data sub-modules hub and manage views

## Implementation Notes
- Use naming and permissions exactly as defined in requirement docs
- Use Inertia responses and resources; keep controllers thin with Form Requests
- Frontend uses shadcn-vue + Tailwind with consistent spacing and layout patterns

## Setup & Run (Quickstart)
1) Install and configure app (env, key, DB)
2) Run migrations
3) Sync permissions from constants

Commands (reference):
```bash
php artisan migrate
php artisan permissions:sync
```

## Acceptance (Done Criteria)
- Routes, permissions, and UI flows match requirement docs
- Lists paginate and filter; forms validate with clear errors; success toasts
- User Details page renders segmented optional data sections
- Sub Modules support create-or-edit (single record per user)

## Checklist
- [ ] Read all module requirement files in this stage
- [ ] Follow backend/frontend guides for code structure and UI patterns
- [ ] Update database_structure.md with any schema changes
- [ ] Run migrations and permission sync
- [ ] Add/adjust tests where applicable
