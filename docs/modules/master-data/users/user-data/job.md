# Job Data — Spec

## 1. Overview

Stores a user's employment profile. One-to-one with `users`. Uses upsert pattern.

---

## 2. Permission Required

| Operation | Permission String |
|---|---|
| View form | `master-data.users.job:edit` |
| Save (upsert) | `master-data.users.job:edit` |

---

## 3. Routes

Prefix: `/master-data/user/{user}/data`, name prefix: `master-data.users.data.`

| Method | URI | Route Name | Controller |
|---|---|---|---|
| GET | `/master-data/user/{user}/data/job` | `master-data.users.data.job.edit` | `ViewUserDataController@job` |
| POST/PUT/PATCH | `/master-data/user/{user}/data/job` | `master-data.users.data.job.upsert` | `ActionUpsertJobController` |

---

## 4. Data Model

Table: `user_job_data`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint unsigned | PK |
| `user_id` | bigint unsigned | FK → `users.id`, cascade, unique |
| `employment_status` | enum | `working`, `open_to_work`, `not_working` |
| `employment_type` | enum | `full_time`, `freelance`, `part_time`, `contract`, `volunteer`, `internship` |
| `job_title` | string | |
| `address` | string | Work/company address |
| `created_at` / `updated_at` | timestampTz | |

Full schema: [database_structure.md](../../../../../database/database_structure.md#user_job_data)

---

## 5. Business Logic & Rules

- All fields are nullable
- Uses upsert (`updateOrCreate`) keyed on `user_id`
- `employment_type` only applies when `employment_status = working`

---

## 6. Backend Components

| Type | File |
|---|---|
| View Controller | `app/Http/Controllers/Main/UserManagement/User/UserData/ViewUserDataController.php` |
| Upsert Action | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertJobController.php` |
| Model | `app/Models/UserJobData.php` |

---

## 7. Frontend Page

| Vue Page | Route |
|---|---|
| `resources/js/pages/Main/UserManagement/User/UserData/Job.vue` (or similar) | `GET /master-data/user/{user}/data/job` |

**Props**: `user` (UserResource with `jobData` loaded)
