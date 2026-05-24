# Admins — Spec

## 1. Overview

Manages admin accounts for the GenSpace admin panel. Each admin can be assigned a role and optionally scoped to a geo-entity (Region, Village, or Group) via the polymorphic `manageable` relationship. The `is_region_admin` flag distinguishes geo-scoped admins from global ones.

---

## 2. Permissions Required

| Operation   | Permission String        |
| ----------- | ------------------------ |
| View list   | `security.admins:view`   |
| View detail | `security.admins:detail` |
| Create      | `security.admins:create` |
| Edit        | `security.admins:edit`   |
| Delete      | `security.admins:delete` |

---

## 3. Routes

Prefix: `/security/admins`, name prefix: `security.admins.`

| Method | URI                             | Route Name                | Controller                    |
| ------ | ------------------------------- | ------------------------- | ----------------------------- |
| GET    | `/security/admins`              | `security.admins.index`   | `ViewAdminController@index`   |
| GET    | `/security/admins/create`       | `security.admins.create`  | `ViewAdminController@create`  |
| POST   | `/security/admins`              | `security.admins.store`   | `ActionStoreAdminController`  |
| GET    | `/security/admins/{admin}/edit` | `security.admins.edit`    | `ViewAdminController@edit`    |
| PUT    | `/security/admins/{admin}`      | `security.admins.update`  | `ActionUpdateAdminController` |
| GET    | `/security/admins/{admin}`      | `security.admins.show`    | `ViewAdminController@show`    |
| DELETE | `/security/admins/{admin}`      | `security.admins.destroy` | `ActionDeleteAdminController` |

---

## 4. Data Model

Table: `admins`

| Column                      | Type            | Notes                                        |
| --------------------------- | --------------- | -------------------------------------------- |
| `id`                        | bigint unsigned | PK                                           |
| `name`                      | string          | Display name                                 |
| `username`                  | string          | Unique login credential                      |
| `password`                  | string          | Hashed                                       |
| `is_region_admin`           | boolean         | `true` = geo-scoped admin (default: `false`) |
| `manageable_id`             | bigint unsigned | FK to geo-entity (nullable)                  |
| `manageable_type`           | string          | `region`, `village`, or `group` (nullable)   |
| `remember_token`            | string          | Session token                                |
| `created_at` / `updated_at` | timestampTz     |                                              |

Full schema: [database_structure.md](../../../database/database_structure.md#admins)

---

## 5. Business Logic & Rules

**Validation** (`StoreAdminRequest`):
- `name` — required, string
- `username` — required, unique in `admins`
- `password` — required, confirmed
- `role` — required; must exist in `roles` table
- `is_region_admin` — boolean
- `manageable_type` — required if `is_region_admin = true`; must be valid `ManageableType` value
- `manageable_id` — required if `manageable_type` is set

**Validation** (`UpdateAdminRequest`):
- Same as store; `username` uniqueness ignores current admin; `password` is optional

**Role assignment**: Each admin is assigned exactly one role via Spatie's `syncRoles()`.

**Manageable assignment**: When `is_region_admin = true`, the admin's data visibility is restricted by `manageable_type` + `manageable_id` via the global query scopes.

**Self-delete protection**: An admin cannot delete their own account (enforced in `ActionDeleteAdminController`).

**Index search**: Filters by `name` or `username` (LIKE), paginated 15 per page.

---

## 6. Backend Components

| Type            | File                                                                  |
| --------------- | --------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Security/Admin/ViewAdminController.php`         |
| Store Action    | `app/Http/Controllers/Security/Admin/ActionStoreAdminController.php`  |
| Update Action   | `app/Http/Controllers/Security/Admin/ActionUpdateAdminController.php` |
| Delete Action   | `app/Http/Controllers/Security/Admin/ActionDeleteAdminController.php` |
| Store Request   | `app/Http/Requests/Security/StoreAdminRequest.php`                    |
| Update Request  | `app/Http/Requests/Security/UpdateAdminRequest.php`                   |
| API Resource    | `app/Http/Resources/AdminResource.php`                                |
| Model           | `app/Models/Admin.php`                                                |

---

## 7. Frontend Pages

| Vue Page                                       | Route                               |
| ---------------------------------------------- | ----------------------------------- |
| `resources/js/pages/Security/Admin/Index.vue`  | `GET /security/admins`              |
| `resources/js/pages/Security/Admin/Create.vue` | `GET /security/admins/create`       |
| `resources/js/pages/Security/Admin/Edit.vue`   | `GET /security/admins/{admin}/edit` |
| `resources/js/pages/Security/Admin/Show.vue`   | `GET /security/admins/{admin}`      |

**Index props**: `admins` (paginated `AdminResource`), `can {create, edit, delete, detail}`

**Create props**: `roles [{id, name}]`, `regions [{id, name}]`, `villages [{id, name}]`, `groups [{id, name, village_id}]`, `manageable_types`

**Edit props**: `admin` (`AdminResource` with roles), `manageable_types`, `regions`, `villages`, `groups`, `roles`

**Show props**: `admin` (`AdminResource` with `roles` and `manageable`), `can {edit}`

---

## 8. Constants Used

- `ManageableType` — for `manageable_type` values and geo-entity resolution
