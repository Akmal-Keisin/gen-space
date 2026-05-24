# Roles — Spec

## 1. Overview

Manages Spatie permission roles. Roles are named groups of permissions. Each admin is assigned one role. Updating a role syncs the associated permissions.

---

## 2. Permissions Required

| Operation               | Permission String       |
| ----------------------- | ----------------------- |
| View list               | `security.roles:view`   |
| Create                  | `security.roles:create` |
| Edit + sync permissions | `security.roles:edit`   |
| Delete                  | `security.roles:delete` |

---

## 3. Routes

Prefix: `/security/roles`, name prefix: `security.roles.`

| Method | URI                           | Route Name               | Controller                   |
| ------ | ----------------------------- | ------------------------ | ---------------------------- |
| GET    | `/security/roles`             | `security.roles.index`   | `ViewRoleController@index`   |
| GET    | `/security/roles/create`      | `security.roles.create`  | `ViewRoleController@create`  |
| POST   | `/security/roles`             | `security.roles.store`   | `ActionStoreRoleController`  |
| GET    | `/security/roles/{role}/edit` | `security.roles.edit`    | `ViewRoleController@edit`    |
| PUT    | `/security/roles/{role}`      | `security.roles.update`  | `ActionUpdateRoleController` |
| DELETE | `/security/roles/{role}`      | `security.roles.destroy` | `ActionDeleteRoleController` |

---

## 4. Data Model

Table: `roles` (Spatie)

| Column                      | Type            | Notes                                  |
| --------------------------- | --------------- | -------------------------------------- |
| `id`                        | bigint unsigned | PK                                     |
| `name`                      | string          | Unique role name (e.g., `Super Admin`) |
| `guard_name`                | string          | `admin` guard                          |
| `created_at` / `updated_at` | timestamp       |                                        |

Full schema: [database_structure.md](../../../database/database_structure.md#roles)

---

## 5. Business Logic & Rules

**Validation** (`StoreRoleRequest`):
- `name` — required, unique in `roles`
- `permissions` — optional array; each must exist in `permissions` table

**Validation** (`UpdateRoleRequest`):
- Same; `name` uniqueness ignores current role

**Permission sync**: On update, `syncPermissions($request->permissions)` replaces all existing permissions on the role.

**Guard**: All roles are created with `guard_name = admin`.

**Super Admin**: The `Super Admin` role bypasses all geo-scopes. It should not be deleted.

---

## 6. Backend Components

| Type            | File                                                                |
| --------------- | ------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Security/Role/ViewRoleController.php`         |
| Store Action    | `app/Http/Controllers/Security/Role/ActionStoreRoleController.php`  |
| Update Action   | `app/Http/Controllers/Security/Role/ActionUpdateRoleController.php` |
| Delete Action   | `app/Http/Controllers/Security/Role/ActionDeleteRoleController.php` |
| Store Request   | `app/Http/Requests/Security/StoreRoleRequest.php`                   |
| Update Request  | `app/Http/Requests/Security/UpdateRoleRequest.php`                  |
| API Resource    | `app/Http/Resources/RoleResource.php`                               |
| Service         | `app/Services/PermissionService.php`                                |

---

## 7. Frontend Pages

| Vue Page                                      | Route                             |
| --------------------------------------------- | --------------------------------- |
| `resources/js/pages/Security/Role/Index.vue`  | `GET /security/roles`             |
| `resources/js/pages/Security/Role/Create.vue` | `GET /security/roles/create`      |
| `resources/js/pages/Security/Role/Edit.vue`   | `GET /security/roles/{role}/edit` |

**Index props**: `roles` (paginated `RoleResource`), `can {create, edit, delete}`

**Create/Edit props**: `permissions` (all available permission strings grouped by module), `role` (on edit)
