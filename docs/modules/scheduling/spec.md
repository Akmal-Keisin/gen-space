# Scheduling — Spec

## 1. Overview

Manages scheduled events/activities within GenSpace. Each schedule targets specific `user_categories` and can optionally be scoped to a geo-entity (Region, Village, or Group) via the polymorphic `manageable` relationship.

---

## 2. Permissions Required

| Operation       | Permission String   |
| --------------- | ------------------- |
| View list       | `scheduling:view`   |
| View detail     | `scheduling:detail` |
| Create          | `scheduling:create` |
| Edit            | `scheduling:edit`   |
| Delete          | `scheduling:delete` |

---

## 3. Routes

Prefix: `/scheduling`, name prefix: `scheduling.`
Middleware: `auth`, `verified`

| Method | URI                           | Route Name              | Controller                       |
| ------ | ----------------------------- | ----------------------- | -------------------------------- |
| GET    | `/scheduling`                 | `scheduling.index`      | `ViewScheduleController@index`   |
| GET    | `/scheduling/create`          | `scheduling.create`     | `ViewScheduleController@create`  |
| POST   | `/scheduling`                 | `scheduling.store`      | `ActionStoreScheduleController`  |
| GET    | `/scheduling/{schedule}/edit` | `scheduling.edit`       | `ViewScheduleController@edit`    |
| PUT    | `/scheduling/{schedule}`      | `scheduling.update`     | `ActionUpdateScheduleController` |
| GET    | `/scheduling/{schedule}`      | `scheduling.show`       | `ViewScheduleController@show`    |
| DELETE | `/scheduling/{schedule}`      | `scheduling.destroy`    | `ActionDeleteScheduleController` |

---

## 4. Data Model

Table: `schedules`

| Column                      | Type            | Notes                                      |
| --------------------------- | --------------- | ------------------------------------------ |
| `id`                        | bigint unsigned | PK                                         |
| `name`                      | string          | Event name                                 |
| `date`                      | date            | Event date                                 |
| `clock_in`                  | time            | Clock-in deadline                          |
| `clock_out`                 | time            | Clock-out time                             |
| `user_categories`           | jsonb           | Array of `UserCategory` values to target   |
| `manageable_id`             | bigint unsigned | Polymorphic geo-entity ID (nullable)       |
| `manageable_type`           | string          | `region`, `village`, or `group` (nullable) |
| `created_at` / `updated_at` | timestampTz     |                                            |
| `deleted_at`                | timestampTz     | Soft delete                                |

Full schema: [database_structure.md](../../../database/database_structure.md#schedules)

---

## 5. Business Logic & Rules

**Validation** (`StoreScheduleRequest` / `UpdateScheduleRequest`):
- `name` — required, string
- `date` — required, date
- `clock_in`, `clock_out` — required, time values
- `user_categories` — required, array; each value must be a valid `UserCategory` value (`pre-teenager`, `teenager`, `adult`)
- `manageable_type` — optional; if provided, must be a valid `ManageableType` value
- `manageable_id` — required if `manageable_type` is set; must exist in the corresponding table

**Geo-scoping on schedules**: The `manageable_id`/`manageable_type` pair restricts which users the schedule applies to. When set:
- `region` → schedule applies to all users in that region
- `village` → schedule applies to all users in that village
- `group` → schedule applies to all users in that group
- If null → schedule is global (applies to all users matching `user_categories`)

**Index search**: Filters by `name` (ilike), paginated 10 per page.

**Edit scoping**: When editing, the controller resolves the manageable back into `region_id`, `village_id`, `group_id` for the frontend to pre-populate cascading selects.

---

## 6. Backend Components

| Type            | File                                                                      |
| --------------- | ------------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Main/Scheduling/ViewScheduleController.php`         |
| Store Action    | `app/Http/Controllers/Main/Scheduling/ActionStoreScheduleController.php`  |
| Update Action   | `app/Http/Controllers/Main/Scheduling/ActionUpdateScheduleController.php` |
| Delete Action   | `app/Http/Controllers/Main/Scheduling/ActionDeleteScheduleController.php` |
| Store Request   | `app/Http/Requests/Main/Scheduling/StoreScheduleRequest.php`              |
| Update Request  | `app/Http/Requests/Main/Scheduling/UpdateScheduleRequest.php`             |
| API Resource    | `app/Http/Resources/ScheduleResource.php`                                 |
| Model           | `app/Models/Schedule.php`                                                 |

---

## 7. Frontend Pages

| Vue Page                                        | Route                             |
| ----------------------------------------------- | --------------------------------- |
| `resources/js/pages/Main/Scheduling/Index.vue`  | `GET /scheduling`                 |
| `resources/js/pages/Main/Scheduling/Create.vue` | `GET /scheduling/create`          |
| `resources/js/pages/Main/Scheduling/Edit.vue`   | `GET /scheduling/{schedule}/edit` |
| `resources/js/pages/Main/Scheduling/Show.vue`   | `GET /scheduling/{schedule}`      |

**Index props**: `schedules` (paginated `ScheduleResource`), `filters {search}`, `can {create, edit, delete, detail}`

**Create props**: `userCategories`, `regions [{id, name}]`, `villages [{id, name, region_id}]`, `groups [{id, name, village_id}]`, `manageableTypes`

**Edit props**: `schedule` (`ScheduleResource`), `userCategories`, `scoping {region_id, village_id, group_id}`, `regions`, `villages`, `groups`, `manageableTypes`

**Show props**: `schedule` (`ScheduleResource` with `manageable` loaded), `can {edit}`

---

## 8. Constants Used

- `UserCategory` — defines valid `user_categories` values
- `ManageableType` — defines valid `manageable_type` values and their model mapping
