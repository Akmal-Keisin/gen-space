# Education Data — Spec

## 1. Overview

Four separate education-level sub-modules, each stored in its own table with a one-to-one relationship to `users`. All use the same upsert pattern.

| Level | Route Segment | Table |
|---|---|---|
| Elementary | `education-elementary` | `user_education_elementary` |
| Junior High | `education-junior` | `user_education_junior_high` |
| Senior High | `education-senior` | `user_education_senior_high` |
| College | `education-college` | `user_education_college` |

---

## 2. Permissions Required

| Level | View Permission | Edit Permission |
|---|---|---|
| Elementary | `master-data.users.education-elementary:edit` | `master-data.users.education-elementary:edit` |
| Junior High | `master-data.users.education-junior:edit` | `master-data.users.education-junior:edit` |
| Senior High | `master-data.users.education-senior:edit` | `master-data.users.education-senior:edit` |
| College | `master-data.users.education-college:edit` | `master-data.users.education-college:edit` |

---

## 3. Routes

Prefix: `/master-data/user/{user}/data`, name prefix: `master-data.users.data.`

| Method | URI | Route Name | Controller |
|---|---|---|---|
| GET | `.../data/education-elementary` | `...education-elementary.edit` | `ViewUserDataController@educationElementary` |
| POST/PUT/PATCH | `.../data/education-elementary` | `...education-elementary.upsert` | `ActionUpsertEducationElementaryController` |
| GET | `.../data/education-junior` | `...education-junior.edit` | `ViewUserDataController@educationJuniorHigh` |
| POST/PUT/PATCH | `.../data/education-junior` | `...education-junior.upsert` | `ActionUpsertEducationJuniorHighController` |
| GET | `.../data/education-senior` | `...education-senior.edit` | `ViewUserDataController@educationSeniorHigh` |
| POST/PUT/PATCH | `.../data/education-senior` | `...education-senior.upsert` | `ActionUpsertEducationSeniorHighController` |
| GET | `.../data/education-college` | `...education-college.edit` | `ViewUserDataController@educationCollege` |
| POST/PUT/PATCH | `.../data/education-college` | `...education-college.upsert` | `ActionUpsertEducationCollegeController` |

---

## 4. Data Models

### Shared Columns (all 4 levels)

| Column | Type | Notes |
|---|---|---|
| `id` | bigint unsigned | PK |
| `user_id` | bigint unsigned | FK → `users.id`, cascade, unique |
| `name` | string | School/university name |
| `address` | string | Institution address |
| `year_entered` | smallint unsigned | Year of enrollment |
| `created_at` / `updated_at` | timestampTz | |

### Senior High — Additional Columns

| Column | Type | Notes |
|---|---|---|
| `is_smk` | boolean | `true` = vocational school |
| `smk_major` | string | Vocational major (if `is_smk = true`) |
| `status` | enum | `enrolled`, `graduated`, `dropped` |

### College — Additional Columns

| Column | Type | Notes |
|---|---|---|
| `faculty` | string | Faculty name |
| `study_program` | string | Major/program name |
| `semester` | tinyint unsigned | Active semester number |
| `status` | enum | `enrolled`, `leave`, `graduated`, `dropped` |

Full schemas: [database_structure.md](../../../../../database/database_structure.md)

---

## 5. Business Logic & Rules

- All fields are nullable — partial saves allowed
- Uses upsert (`updateOrCreate`) keyed on `user_id`
- Elementary and Junior High have identical field sets
- Senior High adds `is_smk`, `smk_major`, and `status`
- College adds `faculty`, `study_program`, `semester`, and `status` (with additional `leave` enum value)

**Year validation**: `year_entered` must be between `1950` and `current year + 1`

---

## 6. Backend Components

| Type | File |
|---|---|
| View Controller | `app/Http/Controllers/Main/UserManagement/User/UserData/ViewUserDataController.php` |
| Elementary Upsert | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertEducationElementaryController.php` |
| Junior High Upsert | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertEducationJuniorHighController.php` |
| Senior High Upsert | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertEducationSeniorHighController.php` |
| College Upsert | `app/Http/Controllers/Main/UserManagement/User/UserData/ActionUpsertEducationCollegeController.php` |
| Model (Elementary) | `app/Models/UserEducationElementary.php` |
| Model (Junior High) | `app/Models/UserEducationJuniorHigh.php` |
| Model (Senior High) | `app/Models/UserEducationSeniorHigh.php` |
| Model (College) | `app/Models/UserEducationCollege.php` |

---

## 7. Frontend Pages

| Vue Page | Route Segment |
|---|---|
| `resources/js/pages/Main/UserManagement/User/UserData/EducationElementary.vue` (or similar) | `education-elementary` |
| `resources/js/pages/Main/UserManagement/User/UserData/EducationJuniorHigh.vue` | `education-junior` |
| `resources/js/pages/Main/UserManagement/User/UserData/EducationSeniorHigh.vue` | `education-senior` |
| `resources/js/pages/Main/UserManagement/User/UserData/EducationCollege.vue` | `education-college` |

**Props** (per page): `user` (UserResource with the relevant education relation loaded)
