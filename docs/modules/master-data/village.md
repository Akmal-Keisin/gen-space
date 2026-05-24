# Village — Spec

## 1. Overview

Manages villages within a Region. A Village belongs to one Region and contains multiple Groups. Villages are soft-deleted and are scoped per admin.

---

## 2. Permissions Required

| Operation | Permission String            |
| --------- | ---------------------------- |
| View list | `master-data.village:view`   |
| Create    | `master-data.village:create` |
| Edit      | `master-data.village:edit`   |
| Delete    | `master-data.village:delete` |

---

## 3. Routes

Prefix: `/master-data/village`, name prefix: `master-data.village.`

| Method | URI                                   | Route Name                    | Controller                      |
| ------ | ------------------------------------- | ----------------------------- | ------------------------------- |
| GET    | `/master-data/village`                | `master-data.village.index`   | `ViewVillageController@index`   |
| GET    | `/master-data/village/create`         | `master-data.village.create`  | `ViewVillageController@create`  |
| POST   | `/master-data/village`                | `master-data.village.store`   | `ActionStoreVillageController`  |
| GET    | `/master-data/village/{village}/edit` | `master-data.village.edit`    | `ViewVillageController@edit`    |
| PUT    | `/master-data/village/{village}`      | `master-data.village.update`  | `ActionUpdateVillageController` |
| DELETE | `/master-data/village/{village}`      | `master-data.village.destroy` | `ActionDeleteVillageController` |

---

## 4. Data Model

Table: `villages`

| Column                      | Type            | Notes                                |
| --------------------------- | --------------- | ------------------------------------ |
| `id`                        | bigint unsigned | PK                                   |
| `region_id`                 | bigint unsigned | FK → `regions.id`, cascade on delete |
| `name`                      | string          | Village name                         |
| `created_at` / `updated_at` | timestampTz     |                                      |
| `deleted_at`                | timestampTz     | Soft delete                          |

Full schema: [database_structure.md](../../../database/database_structure.md#villages)

---

## 5. Business Logic & Rules

**Validation** (`StoreVillageRequest` / `UpdateVillageRequest`):
- `name` — required, string
- `region_id` — required, must exist in `regions`

**Scope**: `VillageScope` filters results by the admin's manageable entity. An admin can only see villages within their assigned region/village.

**Soft Deletes**: Villages use `deleted_at`. Cascade to groups and users via DB foreign key constraints.

---

## 6. Backend Components

| Type            | File                                                                         |
| --------------- | ---------------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Main/Master/Village/ViewVillageController.php`         |
| Store Action    | `app/Http/Controllers/Main/Master/Village/ActionStoreVillageController.php`  |
| Update Action   | `app/Http/Controllers/Main/Master/Village/ActionUpdateVillageController.php` |
| Delete Action   | `app/Http/Controllers/Main/Master/Village/ActionDeleteVillageController.php` |
| Store Request   | `app/Http/Requests/Master/StoreVillageRequest.php`                           |
| Update Request  | `app/Http/Requests/Master/UpdateVillageRequest.php`                          |
| API Resource    | `app/Http/Resources/VillageResource.php`                                     |
| Model           | `app/Models/Village.php`                                                     |
| Query Scope     | `app/Scope/VillageScope.php`                                                 |

---

## 7. Frontend Pages

| Vue Page                                            | Route                                     |
| --------------------------------------------------- | ----------------------------------------- |
| `resources/js/pages/Main/Master/Village/Index.vue`  | `GET /master-data/village`                |
| `resources/js/pages/Main/Master/Village/Create.vue` | `GET /master-data/village/create`         |
| `resources/js/pages/Main/Master/Village/Edit.vue`   | `GET /master-data/village/{village}/edit` |

**Index props**: `villages` (paginated `VillageResource` collection), `can` (create/edit/delete booleans)

**Create props**: `regions` (list of `{id, name}`)

**Edit props**: `village` (`VillageResource`), `regions` (list of `{id, name}`)
