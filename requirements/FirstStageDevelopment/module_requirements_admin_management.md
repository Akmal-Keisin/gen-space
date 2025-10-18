- [NS Project Module Requirements - Admin Management \& Auth](#ns-project-module-requirements---admin-management--auth)
  - [Overview](#overview)
  - [Module: Authentication](#module-authentication)
    - [UI: Login View](#ui-login-view)
    - [UI: Logout Action](#ui-logout-action)
    - [UI: Forgot Password](#ui-forgot-password)
    - [UI: Reset Password](#ui-reset-password)
  - [Module: Authorization](#module-authorization)
  - [Module: Role Management](#module-role-management)
    - [UI: List View](#ui-list-view)
    - [UI: Create View](#ui-create-view)
    - [UI: Edit View](#ui-edit-view)
  - [Module: Permission Management](#module-permission-management)
    - [UI: List View](#ui-list-view-1)
  - [Module: Admin Management](#module-admin-management)
    - [UI: List View](#ui-list-view-2)
    - [UI: Create View](#ui-create-view-1)
    - [UI: Edit View](#ui-edit-view-1)
  - [Cross-cutting Requirements](#cross-cutting-requirements)
    - [Permissions \& Routes](#permissions--routes)
    - [Validation](#validation)
    - [Performance](#performance)
    - [Audit \& Logging](#audit--logging)

# NS Project Module Requirements - Admin Management & Auth

## Overview
This document defines the requirements for admin management, authentication, authorization, and role/permission management, using Spatie Laravel Permission.

Out of scope for now: SSO/OAuth, MFA, and user self-registration flows.

---

## Module: Authentication

Purpose
- Provide secure login/logout and password reset flows.

Data Source
- Tables: `users`, `password_reset_tokens`, `sessions` (see database_structure.md)

Permissions
- Public endpoints (login/forgot/reset) are accessible without auth.
- Logout requires authenticated session.

### UI: Login View

View Action
Navigation & Route (GET)
- Path: `/login`
- Named route: `login`

Form fields:
- Email (required)
- Password (required)
- Remember me (checkbox, optional)

Submit Action
Navigation & Route (POST)
- Path: `/login`
- Named route: `login.attempt` (or use Laravel default)

Validation (server-side):
- Email required, valid email.
- Password required.
- Credentials must match an active user.

UX
- Show generic error on invalid credentials.
- Redirect to intended URL after login.

### UI: Logout Action

Action
Navigation & Route (POST)
- Path: `/logout`
- Named route: `logout`

Behavior
- Invalidate session, regenerate token, redirect to `/login`.

### UI: Forgot Password

View Action
Navigation & Route (GET)
- Path: `/forgot-password`
- Named route: `password.request`

Submit Action
Navigation & Route (POST)
- Path: `/forgot-password`
- Named route: `password.email`

Validation
- Email required, exists in users.
- Send reset link via mail.

### UI: Reset Password

View Action
Navigation & Route (GET)
- Path: `/reset-password/{token}`
- Named route: `password.reset`

Submit Action
Navigation & Route (POST)
- Path: `/reset-password`
- Named route: `password.update`

Validation
- Token valid and not expired.
- Password required, confirmed, meets policy.

---

## Module: Authorization

Purpose
- Enforce access control based on roles and permissions using Spatie Laravel Permission.

Concepts
- Roles are collections of permissions.
- Permissions are fine-grained and can be assigned to roles and/or directly to users.
- Use Laravel gates/policies in addition to middleware for granular control when needed.

Guardrails
- Use named permissions consistent with existing pattern: `module:action` (e.g., `master-data.region:view`).
- Use middleware: `->middleware(['auth','verified','permission:module:action'])`.
- Cache permissions (Spatie’s built-in cache) and clear when modifying roles/permissions.

---

## Module: Role Management

Purpose
- Create and manage roles and assign permissions to roles.

Navigation & Route
- Path: `/settings/roles`
- Named routes: `settings.roles.*`

Data Source
- Spatie tables: `roles`, `role_has_permissions`, `permissions`

Permissions
- View (index): `settings.roles:view`
- Create (GET create view + POST store): `settings.roles:create`
- Edit (GET edit view + PUT/PATCH update): `settings.roles:edit`
- Delete (row action in list): `settings.roles:delete`

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/settings/roles`
- Named route: `settings.roles.index`

Columns
- Role Name
- Permissions (count/chips)
- Users (count)

Row Actions (per-item)
- Edit → `settings.roles.edit` (requires `settings.roles:edit`)
- Delete → button in-row, confirm dialog, DELETE `settings.roles.destroy` (requires `settings.roles:delete`)
  - Prevent delete if role is protected (e.g., `Admin`).

Filtering/Sorting
- Search by name; sort by name.

### UI: Create View

View Action
Navigation & Route (GET)
- Path: `/settings/roles/create`
- Named route: `settings.roles.create`
Permission
- Requires `settings.roles:create`.

Form fields
- Role Name (required, unique)
- Permissions (multi-select checklist)

Store Action
Navigation & Route (POST)
- Path: `/settings/roles`
- Named route: `settings.roles.store`
Permission
- Requires `settings.roles:create` (same as Create view).

Validation
- `name` required, string, unique in `roles`.
- `permissions` array of existing permission names/ids.

### UI: Edit View

View Action
Navigation & Route (GET)
- Path: `/settings/roles/{id}/edit`
- Named route: `settings.roles.edit`
Permission
- Requires `settings.roles:edit`.

Update Action
Navigation & Route (PUT/PATCH)
- Path: `/settings/roles/{id}`
- Named route: `settings.roles.update`
Permission
- Requires `settings.roles:edit` (same as Edit view).

---

## Module: Permission Management

Purpose
- Create and manage discrete permissions.

Navigation & Route
- Path: `/settings/permissions`
- Named routes: `settings.permissions.*`

Data Source
- Spatie tables: `permissions`

Permissions
- View (index): `settings.permissions:view`
- Create (GET create view + POST store): `settings.permissions:create`
- Edit (GET edit view + PUT/PATCH update): `settings.permissions:edit`
- Delete (row action in list): `settings.permissions:delete`

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/settings/permissions`
- Named route: `settings.permissions.index`

Columns
- Permission Name
- Assigned To (roles count)

Row Actions (per-item)
- Edit → `settings.permissions.edit` (requires `settings.permissions:edit`)
- Delete → button in-row, confirm dialog, DELETE `settings.permissions.destroy` (requires `settings.permissions:delete`)

Filtering/Sorting
- Search by name; sort by name.
---

## Module: Admin Management

Purpose
- Manage admins, their roles, and direct permissions.

Navigation & Route
- Path: `/admin-management`
- Named route: `admin.*`

Data Source
- Tables: `users` (app), `model_has_roles`, `model_has_permissions`, `roles`, `permissions` (Spatie)
  - Note: The domain term “admin” maps to the application `users` table.

Permissions
- View (index): `admin-management:view`
- Create (GET create view + POST store): `admin-management:create`
- Edit (GET edit view + PUT/PATCH update): `admin-management:edit`
- Delete (row action in list): `admin-management:delete`
- Detail: `admin-management:detail` (view a single admin’s profile & assignments)

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/admin-management`
- Named route: `admin.index`

Columns
- Name
- Email
- Roles (comma-separated; up to N)
- Status (Active/Inactive)

Row Actions (per-item)
- Detail → `admin.show` (optional; requires `admin-management:detail`)
- Edit → `admin.edit` (requires `admin-management:edit`)
- Delete → button in-row, confirm dialog, DELETE `admin.destroy` (requires `admin-management:delete`)

Filtering/Sorting
- Search by name/email; filter by role; sort by name/email.

### UI: Create View

View Action
Navigation & Route (GET)
- Path: `/admin-management/create`
- Named route: `admin.create`
Permission
- Requires `admin-management:create`.

Form fields
- Name (required)
- Email (required, unique)
- Phone Number (required, unique)
- Password & Confirm Password (required, policy)
- Roles (multi-select)
- Direct Permissions (multi-select, advanced)

Store Action
Navigation & Route (POST)
- Path: `/admin-management`
- Named route: `admin.store`
Permission
- Requires `admin-management:create` (same as Create view).

Validation
- Name required, string, max length.
- Email required, email, unique.
- Phone number required, unique.
- Password required, confirmed, meets policy.

### UI: Edit View

View Action
Navigation & Route (GET)
- Path: `/admin-management/{id}/edit`
- Named route: `admin.edit`
Permission
- Requires `admin-management:edit`.

Update Action
Navigation & Route (PUT/PATCH)
- Path: `/admin-management/{id}`
- Named route: `admin.update`
Permission
- Requires `admin-management:edit` (same as Edit view).

Advanced
- Assign/Sync roles and direct permissions.
- Optional: reset password (separate permission key if desired: `admin-management:reset-password`).

---

## Cross-cutting Requirements

### Permissions & Routes
- All create views share the same permission with their store action (create).
- All edit views share the same permission with their update action (edit).
- Delete is a row-level action in list views.
- Use Spatie middleware `permission:` on routes and/or policies for UI checks.

### Validation
- Enforce uniqueness for names where required (roles, permissions, users.email/phone).
- Guard protected roles/permissions from deletion.

### Performance
- Cache roles/permissions (Spatie); eager load relationships when listing admins.

### Audit & Logging
- Log changes to roles/permissions and admin role/permission assignments.
- Optional: maintain an audit trail table for critical changes (who, what, when).
