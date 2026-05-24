# Permissions — Spec

## 1. Overview

Provides a **read-only** listing of all defined permission strings. Permissions are managed via code (seeded from `app/Constant/Permissions.php`) and cannot be created or deleted through the UI.

---

## 2. Permission Required

| Operation | Permission String           |
| --------- | --------------------------- |
| View list | `security.permissions:view` |

---

## 3. Routes

Prefix: `/security/permissions`, name prefix: `security.permissions.`

| Method | URI                     | Route Name                   | Controller                       |
| ------ | ----------------------- | ---------------------------- | -------------------------------- |
| GET    | `/security/permissions` | `security.permissions.index` | `ViewPermissionController@index` |

---

## 4. Data Model

Table: `permissions` (Spatie)

| Column                      | Type            | Notes                                               |
| --------------------------- | --------------- | --------------------------------------------------- |
| `id`                        | bigint unsigned | PK                                                  |
| `name`                      | string          | Permission string (e.g., `master-data.region:view`) |
| `guard_name`                | string          | `admin`                                             |
| `created_at` / `updated_at` | timestamp       |                                                     |

Full schema: [database_structure.md](../../../database/database_structure.md#permissions)

---

## 5. All Permission Strings

All permission strings are defined in `app/Constant/Permissions.php`. They are grouped by module constant.

For the full reference, see: [auth-and-security.md — All Permission Strings](../../auth-and-security.md#all-permission-strings)

---

## 6. Backend Components

| Type            | File                                                                    |
| --------------- | ----------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Security/Permission/ViewPermissionController.php` |

---

## 7. Frontend Page

| Vue Page                                           | Route                       |
| -------------------------------------------------- | --------------------------- |
| `resources/js/pages/Security/Permission/Index.vue` | `GET /security/permissions` |

**Props**: `permissions` (all permissions, grouped by module)
