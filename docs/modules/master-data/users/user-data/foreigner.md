# Foreigner Data — Spec

## 1. Overview

Stores a user's origin/address information as **free-text strings**. Originally designed with FK references to provinces/regencies/regions/villages, but these were dropped in migration `2026_04_09_145213` in favor of plain text fields to support non-normalized or foreign input.

---

## 2. Permission Required

| Operation | Permission String |
|---|---|
| View form | `master-data.users.foreigner:edit` |
| Save (upsert) | `master-data.users.foreigner:edit` |

---

## 3. Routes

Prefix: `/master-data/user/{user}/data`, name prefix: `master-data.users.data.`

| Method | URI | Route Name | Controller |
|---|---|---|---|
| GET | `/master-data/user/{user}/data/foreigner` | `master-data.users.data.foreigner.edit` | `ViewUserDataController@foreigner` |
| POST/PUT/PATCH | `/master-data/user/{user}/data/foreigner` | `master-data.users.data.foreigner.upsert` | `ActionUpsertForeignerController` |

---

## 4. Data Model

Table: `user_foreigner_data`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint unsigned | PK |
| `user_id` | bigint unsigned | FK → `users.id`, cascade, unique |
| `province` | string | Free-text province name |
| `regency` | string | Free-text regency/city name |
| `region` | string | Free-text sub-district/region name |
| `village` | string | Free-text village/ward name |
| `group` | string | Free-text group name |
| `created_at` / `updated_at` | timestampTz | |

Full schema: [database_structure.md](../../../../../database/database_structure.md#user_foreigner_data)

> **Design note**: The FK-based columns (`province_id`, `regency_id`, `region_id`, `village_id`, `group_id`) were removed in migration `2026_04_09_145213_drop_provinces_regencies_regions_table.php`. The replacement plain-text columns were added in `2026_04_09_150409_alter_user_foreigner_data_table.php`.

---

## 5. Business Logic & Rules

- All fields are nullable
- Uses upsert pattern (`updateOrCreate`)
- No FK validation on the text fields — any string is accepted

---

## 6. Backend Components

| Type | File |
|---|---|
| View Controller | `app/Http/Controllers/Main/UserManagement/User/UserData/ViewUserDataController.php` |
| Upsert Action | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertForeignerController.php` |
| Model | `app/Models/UserForeignerData.php` |

---

## 7. Frontend Page

| Vue Page | Route |
|---|---|
| `resources/js/pages/Main/UserManagement/User/UserData/Foreigner.vue` (or similar) | `GET /master-data/user/{user}/data/foreigner` |

**Props**: `user` (UserResource with `foreignerData` loaded)
