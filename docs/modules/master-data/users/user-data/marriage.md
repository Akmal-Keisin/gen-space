# Marriage Data — Spec

## 1. Overview

Stores a user's marriage readiness and preferences. One-to-one with `users`. Uses upsert pattern.

---

## 2. Permission Required

| Operation | Permission String |
|---|---|
| View form | `master-data.users.marriage:edit` |
| Save (upsert) | `master-data.users.marriage:edit` |

---

## 3. Routes

Prefix: `/master-data/user/{user}/data`, name prefix: `master-data.users.data.`

| Method | URI | Route Name | Controller |
|---|---|---|---|
| GET | `/master-data/user/{user}/data/marriage` | `master-data.users.data.marriage.edit` | `ViewUserDataController@marriage` |
| POST/PUT/PATCH | `/master-data/user/{user}/data/marriage` | `master-data.users.data.marriage.upsert` | `ActionUpsertMarriageController` |

---

## 4. Data Model

Table: `user_marriage_data`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint unsigned | PK |
| `user_id` | bigint unsigned | FK → `users.id`, cascade, unique |
| `status` | enum | `ready_to_marry`, `not_ready`, `open_to_guidance` |
| `candidate_criteria` | text | Preferred partner criteria |
| `target_marriage_age` | tinyint unsigned | Target age for marriage |
| `created_at` / `updated_at` | timestampTz | |

Full schema: [database_structure.md](../../../../../database/database_structure.md#user_marriage_data)

---

## 5. Business Logic & Rules

- All fields are nullable
- Uses upsert (`updateOrCreate`) keyed on `user_id`
- `target_marriage_age` should be between 15 and 80 (enforced in import; apply same in form validation)

---

## 6. Backend Components

| Type | File |
|---|---|
| View Controller | `app/Http/Controllers/Main/UserManagement/User/UserData/ViewUserDataController.php` |
| Upsert Action | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertMarriageController.php` |
| Model | `app/Models/UserMarriageData.php` |

---

## 7. Frontend Page

| Vue Page | Route |
|---|---|
| `resources/js/pages/Main/UserManagement/User/UserData/Marriage.vue` (or similar) | `GET /master-data/user/{user}/data/marriage` |

**Props**: `user` (UserResource with `marriageData` loaded)
