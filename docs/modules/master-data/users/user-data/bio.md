# Bio Data — Spec

## 1. Overview

Stores a user's personal biographical profile. One-to-one with `users` (unique `user_id`). Uses upsert — creates on first save, updates thereafter.

---

## 2. Permission Required

| Operation | Permission String |
|---|---|
| View form | `master-data.users.bio:edit` |
| Save (upsert) | `master-data.users.bio:edit` |

---

## 3. Routes

Prefix: `/master-data/user/{user}/data`, name prefix: `master-data.users.data.`

| Method | URI | Route Name | Controller |
|---|---|---|---|
| GET | `/master-data/user/{user}/data/bio` | `master-data.users.data.bio.edit` | `ViewUserDataController@bio` |
| POST/PUT/PATCH | `/master-data/user/{user}/data/bio` | `master-data.users.data.bio.upsert` | `ActionUpsertBioController` |

---

## 4. Data Model

Table: `user_bio_data`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint unsigned | PK |
| `user_id` | bigint unsigned | FK → `users.id`, cascade, unique |
| `profile_photo_path` | string(2048) | Storage path |
| `full_name` | string | |
| `phone_number` | string | Secondary contact number |
| `nickname` | string | |
| `birth_city` | string | |
| `date_of_birth` | date | |
| `gender` | enum | `male`, `female` |
| `talent` | text | |
| `interests` | text | |
| `father_name` | string | |
| `father_phone` | string | |
| `mother_name` | string | |
| `mother_phone` | string | |
| `created_at` / `updated_at` | timestampTz | |

Full schema: [database_structure.md](../../../../../database/database_structure.md#user_bio_data)

---

## 5. Business Logic & Rules

- All fields are nullable — partial saves are allowed
- Uses `updateOrCreate(['user_id' => $user->id], [...])` pattern
- `profile_photo_path` stores a storage path; actual upload handling is in the controller

---

## 6. Backend Components

| Type | File |
|---|---|
| View Controller | `app/Http/Controllers/Main/UserManagement/User/UserData/ViewUserDataController.php` |
| Upsert Action | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertBioController.php` |
| Model | `app/Models/UserBioData.php` |

---

## 7. Frontend Page

| Vue Page | Route |
|---|---|
| `resources/js/pages/Main/UserManagement/User/UserData/Bio.vue` (or similar) | `GET /master-data/user/{user}/data/bio` |

**Props**: `user` (UserResource with `bioData` loaded)
