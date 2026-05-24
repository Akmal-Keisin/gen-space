# Group — Spec

## 1. Overview

Manages groups within a Village. A Group belongs to one Village and contains multiple Users. Groups are soft-deleted and scoped per admin.

---

## 2. Permissions Required

| Operation | Permission String          |
| --------- | -------------------------- |
| View list | `master-data.group:view`   |
| Create    | `master-data.group:create` |
| Edit      | `master-data.group:edit`   |
| Delete    | `master-data.group:delete` |

---

## 3. Routes

Prefix: `/master-data/group`, name prefix: `master-data.group.`

| Method | URI                               | Route Name                  | Controller                    |
| ------ | --------------------------------- | --------------------------- | ----------------------------- |
| GET    | `/master-data/group`              | `master-data.group.index`   | `ViewGroupController@index`   |
| GET    | `/master-data/group/create`       | `master-data.group.create`  | `ViewGroupController@create`  |
| POST   | `/master-data/group`              | `master-data.group.store`   | `ActionStoreGroupController`  |
| GET    | `/master-data/group/{group}/edit` | `master-data.group.edit`    | `ViewGroupController@edit`    |
| PUT    | `/master-data/group/{group}`      | `master-data.group.update`  | `ActionUpdateGroupController` |
| DELETE | `/master-data/group/{group}`      | `master-data.group.destroy` | `ActionDeleteGroupController` |

---

## 4. Data Model

Table: `groups`

| Column                      | Type            | Notes                                 |
| --------------------------- | --------------- | ------------------------------------- |
| `id`                        | bigint unsigned | PK                                    |
| `village_id`                | bigint unsigned | FK → `villages.id`, cascade on delete |
| `name`                      | string          | Group name                            |
| `created_at` / `updated_at` | timestampTz     |                                       |
| `deleted_at`                | timestampTz     | Soft delete                           |

Full schema: [database_structure.md](../../../database/database_structure.md#groups)

---

## 5. Business Logic & Rules

**Validation** (`StoreGroupRequest` / `UpdateGroupRequest`):
- `name` — required, string
- `village_id` — required, must exist in `villages`

**Scope**: `GroupScope` filters results. An admin can only see groups within their assigned manageable entity.

**Soft Deletes**: Groups use `deleted_at`. Cascade deletes affect users via FK constraints.

---

## 6. Backend Components

| Type            | File                                                                     |
| --------------- | ------------------------------------------------------------------------ |
| View Controller | `app/Http/Controllers/Main/Master/Group/ViewGroupController.php`         |
| Store Action    | `app/Http/Controllers/Main/Master/Group/ActionStoreGroupController.php`  |
| Update Action   | `app/Http/Controllers/Main/Master/Group/ActionUpdateGroupController.php` |
| Delete Action   | `app/Http/Controllers/Main/Master/Group/ActionDeleteGroupController.php` |
| Store Request   | `app/Http/Requests/Master/StoreGroupRequest.php`                         |
| Update Request  | `app/Http/Requests/Master/UpdateGroupRequest.php`                        |
| API Resource    | `app/Http/Resources/GroupResource.php`                                   |
| Model           | `app/Models/Group.php`                                                   |
| Query Scope     | `app/Scope/GroupScope.php`                                               |

---

## 7. Frontend Pages

| Vue Page                                          | Route                                 |
| ------------------------------------------------- | ------------------------------------- |
| `resources/js/pages/Main/Master/Group/Index.vue`  | `GET /master-data/group`              |
| `resources/js/pages/Main/Master/Group/Create.vue` | `GET /master-data/group/create`       |
| `resources/js/pages/Main/Master/Group/Edit.vue`   | `GET /master-data/group/{group}/edit` |

**Index props**: `groups` (paginated `GroupResource` collection), `can` (create/edit/delete booleans)

**Create props**: `villages` (list of `{id, name, region_id}`)

**Edit props**: `group` (`GroupResource`), `villages` (list of `{id, name, region_id}`)
