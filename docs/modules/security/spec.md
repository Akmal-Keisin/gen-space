# Security — Module Overview

## 1. Overview

The **Security** module manages the admin panel's access control infrastructure:

- **Admins** — who can log into the admin panel and what geo-scope they manage
- **Roles** — named groups of permissions assigned to admins
- **Permissions** — atomic capability strings, read-only listing

All security routes live under `/security/` and require the relevant `security.*` permissions.

---

## 2. Sub-modules

| Sub-module  | Spec                               | Description                                |
| ----------- | ---------------------------------- | ------------------------------------------ |
| Admins      | [admins.md](./admins.md)           | Admin account CRUD + manageable assignment |
| Roles       | [roles.md](./roles.md)             | Role CRUD + permission sync                |
| Permissions | [permissions.md](./permissions.md) | Read-only permission listing               |

---

## 3. Route Files

Defined in `routes/security.php`. No shared prefix middleware beyond auth — each route has individual `permission:` middleware.

---

## 4. Underlying Package

Roles and permissions are managed by **Spatie Laravel Permission v6**. Tables: `permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions`.

Full schema: [database_structure.md](../../../database/database_structure.md#authorization-tables-spatie-laravel-permission)

---

## 5. Permission Seeding

All available permission strings are defined in `app/Constant/Permissions.php` as class constants. They should be seeded into the `permissions` table on setup. See [auth-and-security.md](../../auth-and-security.md#all-permission-strings) for the full list.
