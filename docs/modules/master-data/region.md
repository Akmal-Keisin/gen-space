# Region — Spec

## 1. Overview

Manages the top-level geographic entities. A Region contains Villages, which contain Groups, which contain Users. All other geo-entities are scoped to their parent Region.

---

## 2. Permissions Required

| Operation | Permission String           |
| --------- | --------------------------- |
| View list | `master-data.region:view`   |
| Create    | `master-data.region:create` |
| Edit      | `master-data.region:edit`   |
| Delete    | `master-data.region:delete` |

---

## 3. Routes

Prefix: `/master-data/region`, name prefix: `master-data.region.`

| Method | URI                                 | Route Name                   | Controller                     |
| ------ | ----------------------------------- | ---------------------------- | ------------------------------ |
| GET    | `/master-data/region`               | `master-data.region.index`   | `ViewRegionController@index`   |
| GET    | `/master-data/region/create`        | `master-data.region.create`  | `ViewRegionController@create`  |
| POST   | `/master-data/region`               | `master-data.region.store`   | `ActionStoreRegionController`  |
| GET    | `/master-data/region/{region}/edit` | `master-data.region.edit`    | `ViewRegionController@edit`    |
| PUT    | `/master-data/region/{region}`      | `master-data.region.update`  | `ActionUpdateRegionController` |
| DELETE | `/master-data/region/{region}`      | `master-data.region.destroy` | `ActionDeleteRegionController` |

---

## 4. Data Model

Table: `regions`

| Column                      | Type            | Notes       |
| --------------------------- | --------------- | ----------- |
| `id`                        | bigint unsigned | PK          |
| `name`                      | string          | Region name |
| `created_at` / `updated_at` | timestampTz     |             |
| `deleted_at`                | timestampTz     | Soft delete |

Full schema: [database_structure.md](../../../database/database_structure.md#regions)

---

## 5. Business Logic & Rules

**Validation** (`StoreRegionRequest` / `UpdateRegionRequest`):
- `name` — required, string

**Scope**: `RegionScope` is applied globally. Admins only see regions within their manageable scope.

**Soft Deletes**: Regions use soft deletes (`deleted_at`). Deleted regions are excluded from all queries by default.

**Cascade**: Deleting a region cascades to villages (via DB constraint), which cascades to groups, then users.

---

## 6. Backend Components

| Type            | File                                                                       |
| --------------- | -------------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Main/Master/Region/ViewRegionController.php`         |
| Store Action    | `app/Http/Controllers/Main/Master/Region/ActionStoreRegionController.php`  |
| Update Action   | `app/Http/Controllers/Main/Master/Region/ActionUpdateRegionController.php` |
| Delete Action   | `app/Http/Controllers/Main/Master/Region/ActionDeleteRegionController.php` |
| Store Request   | `app/Http/Requests/Master/StoreRegionRequest.php`                          |
| Update Request  | `app/Http/Requests/Master/UpdateRegionRequest.php`                         |
| API Resource    | `app/Http/Resources/RegionResource.php`                                    |
| Model           | `app/Models/Region.php`                                                    |
| Query Scope     | `app/Scope/RegionScope.php`                                                |

---

## 7. Frontend Pages

| Vue Page                                           | Route                                   |
| -------------------------------------------------- | --------------------------------------- |
| `resources/js/pages/Main/Master/Region/Index.vue`  | `GET /master-data/region`               |
| `resources/js/pages/Main/Master/Region/Create.vue` | `GET /master-data/region/create`        |
| `resources/js/pages/Main/Master/Region/Edit.vue`   | `GET /master-data/region/{region}/edit` |

**Index props**: `regions` (paginated `RegionResource` collection), `can` (create/edit/delete booleans)

**Create props**: *(none)*

**Edit props**: `region` (`RegionResource`)
