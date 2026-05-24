# Database Schema & Structure Reference

This document provides a comprehensive and up-to-date mapping of all database tables, columns, indexes, and relationships derived from the project's migration files.

---

## Entity-Relationship Diagram

Below is a visualization of the core schema and relationships within the application:

```mermaid
erDiagram
    users ||--o| user_bio_data : "has one"
    users ||--o| user_foreigner_data : "has one"
    users ||--o| user_education_elementary : "has one"
    users ||--o| user_education_junior_high : "has one"
    users ||--o| user_education_senior_high : "has one"
    users ||--o| user_education_college : "has one"
    users ||--o| user_job_data : "has one"
    users ||--o| user_marriage_data : "has one"
    users ||--o{ attendances : "has many"
    
    regions ||--o{ villages : "contains"
    villages ||--o{ groups : "contains"
    groups ||--o{ users : "belongs to"

    admins }|--o| regions : "manages (polymorphic)"
    schedules }|--o| regions : "belongs to (polymorphic)"
    schedules ||--o| attendances : "has one"
    attendances ||--o{ attendance_users : "has many"
    attendance_users }|--|| users : "belongs to"
```

---

## Core Application Tables

### `users`
Represents the main application users/members.

| Column           | Type                                        | Nullable |   Key / Index   | Description                                                 |
| :--------------- | :------------------------------------------ | :------: | :-------------: | :---------------------------------------------------------- |
| `id`             | `bigint unsigned`                           |    No    |     Primary     | Unique identifier                                           |
| `uuid`           | `uuid`                                      |    No    |     Unique      | Unique identifier for authentication and QR code generation |
| `group_id`       | `bigint unsigned`                           |   Yes    | Foreign (Index) | Reference to `groups.id` (on delete cascade)                |
| `category`       | `enum('pre-teenager', 'teenager', 'adult')` |   Yes    |        -        | Category designation for the user                           |
| `name`           | `string`                                    |    No    |        -        | Full name of user (for authentication/display)              |
| `phone_number`   | `string`                                    |    No    |     Unique      | User's phone number                                         |
| `password`       | `string`                                    |    No    |        -        | Hashed password                                             |
| `remember_token` | `string(100)`                               |   Yes    |        -        | Laravel session persistence token                           |
| `created_at`     | `timestamp with time zone`                  |   Yes    |        -        | Record creation timestamp                                   |
| `updated_at`     | `timestamp with time zone`                  |   Yes    |        -        | Record update timestamp                                     |

---

### `admins`
Represents administrative accounts with potential scoped regional permissions.

| Column            | Type                       | Nullable | Key / Index | Description                                                      |
| :---------------- | :------------------------- | :------: | :---------: | :--------------------------------------------------------------- |
| `id`              | `bigint unsigned`          |    No    |   Primary   | Unique identifier                                                |
| `name`            | `string`                   |    No    |      -      | Display name of the administrator                                |
| `username`        | `string`                   |    No    |   Unique    | Login credential username                                        |
| `password`        | `string`                   |    No    |      -      | Hashed password                                                  |
| `is_region_admin` | `boolean`                  |    No    |      -      | Flag indicating regional administrative scope (default: `false`) |
| `manageable_id`   | `bigint unsigned`          |   Yes    |      -      | ID of the polymorphic entity managed (e.g., `regions.id`)        |
| `manageable_type` | `string`                   |   Yes    |      -      | Class type of the polymorphic entity managed                     |
| `remember_token`  | `string(100)`              |   Yes    |      -      | Laravel session persistence token                                |
| `created_at`      | `timestamp with time zone` |   Yes    |      -      | Record creation timestamp                                        |
| `updated_at`      | `timestamp with time zone` |   Yes    |      -      | Record update timestamp                                          |

---

### `regions`
Geographical or administrative regions. Re-created dynamically in migration updates.

| Column       | Type                       | Nullable | Key / Index | Description               |
| :----------- | :------------------------- | :------: | :---------: | :------------------------ |
| `id`         | `bigint unsigned`          |    No    |   Primary   | Unique identifier         |
| `name`       | `string`                   |    No    |      -      | Name of the region        |
| `created_at` | `timestamp with time zone` |   Yes    |      -      | Record creation timestamp |
| `updated_at` | `timestamp with time zone` |   Yes    |      -      | Record update timestamp   |
| `deleted_at` | `timestamp with time zone` |   Yes    |      -      | Soft deletion timestamp   |

---

### `villages`
Sub-geographical divisions belonging to regions.

| Column       | Type                       | Nullable | Key / Index | Description                                   |
| :----------- | :------------------------- | :------: | :---------: | :-------------------------------------------- |
| `id`         | `bigint unsigned`          |    No    |   Primary   | Unique identifier                             |
| `region_id`  | `bigint unsigned`          |    No    |   Foreign   | Reference to `regions.id` (on delete cascade) |
| `name`       | `string`                   |    No    |      -      | Name of the village                           |
| `created_at` | `timestamp with time zone` |   Yes    |      -      | Record creation timestamp                     |
| `updated_at` | `timestamp with time zone` |   Yes    |      -      | Record update timestamp                       |
| `deleted_at` | `timestamp with time zone` |   Yes    |      -      | Soft deletion timestamp                       |

---

### `groups`
Sub-divisions of villages used for user grouping.

| Column       | Type                       | Nullable | Key / Index | Description                                    |
| :----------- | :------------------------- | :------: | :---------: | :--------------------------------------------- |
| `id`         | `bigint unsigned`          |    No    |   Primary   | Unique identifier                              |
| `village_id` | `bigint unsigned`          |    No    |   Foreign   | Reference to `villages.id` (on delete cascade) |
| `name`       | `string`                   |    No    |      -      | Name of the group                              |
| `created_at` | `timestamp with time zone` |   Yes    |      -      | Record creation timestamp                      |
| `updated_at` | `timestamp with time zone` |   Yes    |      -      | Record update timestamp                        |
| `deleted_at` | `timestamp with time zone` |   Yes    |      -      | Soft deletion timestamp                        |

---

### `user_bio_data`
Personal details and background profile of each user.

| Column               | Type                       | Nullable |   Key / Index   | Description                                 |
| :------------------- | :------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`                 | `bigint unsigned`          |    No    |     Primary     | Unique identifier                           |
| `user_id`            | `bigint unsigned`          |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `profile_photo_path` | `string(2048)`             |   Yes    |        -        | S3/Local path to profile photo              |
| `full_name`          | `string`                   |   Yes    |        -        | Full legal name                             |
| `phone_number`       | `string`                   |   Yes    |        -        | Secondary phone/contact number              |
| `nickname`           | `string`                   |   Yes    |        -        | Familiar name                               |
| `birth_city`         | `string`                   |   Yes    |        -        | Birthplace city                             |
| `date_of_birth`      | `date`                     |   Yes    |        -        | Date of birth                               |
| `gender`             | `enum('male', 'female')`   |   Yes    |        -        | Gender classification                       |
| `talent`             | `text`                     |   Yes    |        -        | Profile talents description                 |
| `interests`          | `text`                     |   Yes    |        -        | Profile interests description               |
| `father_name`        | `string`                   |   Yes    |        -        | Father's full name                          |
| `father_phone`       | `string`                   |   Yes    |        -        | Father's contact number                     |
| `mother_name`        | `string`                   |   Yes    |        -        | Mother's full name                          |
| `mother_phone`       | `string`                   |   Yes    |        -        | Mother's contact number                     |
| `created_at`         | `timestamp with time zone` |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`         | `timestamp with time zone` |   Yes    |        -        | Record update timestamp                     |

---

### `user_foreigner_data`
Geographical address details for users (re-scoped as plain text storage to support non-normalized input).

| Column       | Type                       | Nullable |   Key / Index   | Description                                 |
| :----------- | :------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`         | `bigint unsigned`          |    No    |     Primary     | Unique identifier                           |
| `user_id`    | `bigint unsigned`          |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `province`   | `string`                   |   Yes    |        -        | Foreign province text                       |
| `regency`    | `string`                   |   Yes    |        -        | Foreign regency text                        |
| `region`     | `string`                   |   Yes    |        -        | Foreign sub-district/region text            |
| `village`    | `string`                   |   Yes    |        -        | Foreign village/ward text                   |
| `group`      | `string`                   |   Yes    |        -        | Foreign group name text                     |
| `created_at` | `timestamp with time zone` |   Yes    |        -        | Record creation timestamp                   |
| `updated_at` | `timestamp with time zone` |   Yes    |        -        | Record update timestamp                     |

---

### `user_education_elementary`
Elementary school educational background of users.

| Column         | Type                       | Nullable |   Key / Index   | Description                                 |
| :------------- | :------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`           | `bigint unsigned`          |    No    |     Primary     | Unique identifier                           |
| `user_id`      | `bigint unsigned`          |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `name`         | `string`                   |   Yes    |        -        | Name of the elementary school               |
| `address`      | `string`                   |   Yes    |        -        | School address                              |
| `year_entered` | `smallint unsigned`        |   Yes    |        -        | Year the user started studying              |
| `created_at`   | `timestamp with time zone` |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`   | `timestamp with time zone` |   Yes    |        -        | Record update timestamp                     |

---

### `user_education_junior_high`
Junior high school educational background of users.

| Column         | Type                       | Nullable |   Key / Index   | Description                                 |
| :------------- | :------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`           | `bigint unsigned`          |    No    |     Primary     | Unique identifier                           |
| `user_id`      | `bigint unsigned`          |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `name`         | `string`                   |   Yes    |        -        | Name of the junior high school              |
| `address`      | `string`                   |   Yes    |        -        | School address                              |
| `year_entered` | `smallint unsigned`        |   Yes    |        -        | Year the user started studying              |
| `created_at`   | `timestamp with time zone` |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`   | `timestamp with time zone` |   Yes    |        -        | Record update timestamp                     |

---

### `user_education_senior_high`
Senior high/vocational school educational background of users.

| Column         | Type                                       | Nullable |   Key / Index   | Description                                 |
| :------------- | :----------------------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`           | `bigint unsigned`                          |    No    |     Primary     | Unique identifier                           |
| `user_id`      | `bigint unsigned`                          |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `name`         | `string`                                   |   Yes    |        -        | Name of the high school                     |
| `address`      | `string`                                   |   Yes    |        -        | School address                              |
| `is_smk`       | `boolean`                                  |   Yes    |        -        | Flag indicating vocational school status    |
| `smk_major`    | `string`                                   |   Yes    |        -        | Vocational major (e.g., Computer Science)   |
| `year_entered` | `smallint unsigned`                        |   Yes    |        -        | Year the user started studying              |
| `status`       | `enum('enrolled', 'graduated', 'dropped')` |   Yes    |        -        | Graduation/enrollment status                |
| `created_at`   | `timestamp with time zone`                 |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`   | `timestamp with time zone`                 |   Yes    |        -        | Record update timestamp                     |

---

### `user_education_college`
Higher education background of users.

| Column          | Type                                                | Nullable |   Key / Index   | Description                                 |
| :-------------- | :-------------------------------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`            | `bigint unsigned`                                   |    No    |     Primary     | Unique identifier                           |
| `user_id`       | `bigint unsigned`                                   |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `name`          | `string`                                            |   Yes    |        -        | Name of the university / college            |
| `faculty`       | `string`                                            |   Yes    |        -        | Faculty name                                |
| `study_program` | `string`                                            |   Yes    |        -        | Major/Study program                         |
| `year_entered`  | `smallint unsigned`                                 |   Yes    |        -        | Year the user entered college               |
| `semester`      | `tinyint unsigned`                                  |   Yes    |        -        | Active semester number                      |
| `status`        | `enum('enrolled', 'leave', 'graduated', 'dropped')` |   Yes    |        -        | Academic enrollment status                  |
| `created_at`    | `timestamp with time zone`                          |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`    | `timestamp with time zone`                          |   Yes    |        -        | Record update timestamp                     |

---

### `user_job_data`
Employment and professional details of users.

| Column              | Type                                                                                 | Nullable |   Key / Index   | Description                                 |
| :------------------ | :----------------------------------------------------------------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`                | `bigint unsigned`                                                                    |    No    |     Primary     | Unique identifier                           |
| `user_id`           | `bigint unsigned`                                                                    |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `employment_status` | `enum('working', 'open_to_work', 'not_working')`                                     |   Yes    |        -        | Core employment classification              |
| `employment_type`   | `enum('full_time', 'freelance', 'part_time', 'contract', 'volunteer', 'internship')` |   Yes    |        -        | Contract type                               |
| `job_title`         | `string`                                                                             |   Yes    |        -        | Job role or title                           |
| `address`           | `string`                                                                             |   Yes    |        -        | Work address / company address              |
| `created_at`        | `timestamp with time zone`                                                           |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`        | `timestamp with time zone`                                                           |   Yes    |        -        | Record update timestamp                     |

---

### `user_marriage_data`
Marriage plans and matching criteria for users.

| Column                | Type                                                      | Nullable |   Key / Index   | Description                                 |
| :-------------------- | :-------------------------------------------------------- | :------: | :-------------: | :------------------------------------------ |
| `id`                  | `bigint unsigned`                                         |    No    |     Primary     | Unique identifier                           |
| `user_id`             | `bigint unsigned`                                         |    No    | Unique, Foreign | Reference to `users.id` (on delete cascade) |
| `status`              | `enum('ready_to_marry', 'not_ready', 'open_to_guidance')` |   Yes    |        -        | Marriage readiness status                   |
| `candidate_criteria`  | `text`                                                    |   Yes    |        -        | User's preferred criteria for a partner     |
| `target_marriage_age` | `tinyint unsigned`                                        |   Yes    |        -        | Target age for marriage                     |
| `created_at`          | `timestamp with time zone`                                |   Yes    |        -        | Record creation timestamp                   |
| `updated_at`          | `timestamp with time zone`                                |   Yes    |        -        | Record update timestamp                     |

---

### `schedules`
Represents schedules with potential polymorphic regional scope.

| Column            | Type                       | Nullable | Key / Index | Description                                                         |
| :---------------- | :------------------------- | :------: | :---------: | :------------------------------------------------------------------ |
| `id`              | `bigint unsigned`          |    No    |   Primary   | Unique identifier                                                   |
| `name`            | `string`                   |    No    |      -      | Name of the scheduled event                                         |
| `date`            | `date`                     |    No    |      -      | Event date                                                          |
| `clock_in`        | `time`                     |    No    |      -      | Event start/clock-in time limit                                     |
| `clock_out`       | `time`                     |    No    |      -      | Event finish/clock-out time limit                                   |
| `user_categories` | `jsonb`                    |    No    |      -      | Targets specific user category enums                                |
| `manageable_id`   | `bigint unsigned`          |   Yes    |      -      | ID of the polymorphic entity managing schedule (e.g., `regions.id`) |
| `manageable_type` | `string`                   |   Yes    |      -      | Class type of the polymorphic entity managing schedule              |
| `created_at`      | `timestamp with time zone` |   Yes    |      -      | Record creation timestamp                                           |
| `updated_at`      | `timestamp with time zone` |   Yes    |      -      | Record update timestamp                                             |
| `deleted_at`      | `timestamp with time zone` |   Yes    |      -      | Soft deletion timestamp                                             |

---

### `attendances`
Represents an opened attendance session for a schedule.

| Column        | Type                       | Nullable |   Key / Index   | Description                                       |
| :------------ | :------------------------- | :------: | :-------------: | :------------------------------------------------ |
| `id`          | `bigint unsigned`          |    No    |     Primary     | Unique identifier                                 |
| `schedule_id` | `bigint unsigned`          |    No    | Unique, Foreign | Reference to `schedules.id` (on delete cascade)   |
| `schedule_snapshot` | `jsonb`              |    No    |        -        | Snapshot of schedule data                         |
| `date`        | `date`                     |    No    |        -        | Date the session was created                      |
| `created_at`  | `timestamp with time zone` |   Yes    |        -        | Record creation timestamp                         |
| `updated_at`  | `timestamp with time zone` |   Yes    |        -        | Record update timestamp                           |

---

### `attendance_users`
Stores pre-assigned eligible users for an attendance session and tracks their check-in status.

| Column        | Type                       | Nullable |   Key / Index   | Description                                       |
| :------------ | :------------------------- | :------: | :-------------: | :------------------------------------------------ |
| `id`          | `bigint unsigned`          |    No    |     Primary     | Unique identifier                                 |
| `attendance_id`| `bigint unsigned`         |    No    | Foreign (Index) | Reference to `attendances.id` (on delete cascade) |
| `user_id`     | `bigint unsigned`          |    No    | Foreign (Index) | Reference to `users.id` (on delete cascade)       |
| `status`      | `string`                   |    No    |        -        | Status (`pending`, `early`, `on-time`, `late`)    |
| `attended_at` | `timestamp with time zone` |   Yes    |        -        | Time the scan occurred (stored in UTC)            |
| `created_at`  | `timestamp with time zone` |   Yes    |        -        | Record creation timestamp                         |
| `updated_at`  | `timestamp with time zone` |   Yes    |        -        | Record update timestamp                           |

*Unique Constraint*: `[attendance_id, user_id]` (prevents duplicate attendee assignments)

---

## Authorization Tables (Spatie Laravel Permission)

These tables support role-based and permission-based authorization models.

### `permissions`
Individual authorization rights.

- `id` (bigint unsigned, primary)
- `name` (string) - Permission identifier (e.g. `view users`)
- `guard_name` (string) - Guard type (e.g. `web`, `admin`)
- `created_at` (timestamp)
- `updated_at` (timestamp)
- *Unique Constraint*: `[name, guard_name]`

### `roles`
Groups of permissions mapped to models.

- `id` (bigint unsigned, primary)
- `name` (string) - Role name (e.g. `Super Admin`, `Regional User`)
- `guard_name` (string) - Guard type
- `created_at` (timestamp)
- `updated_at` (timestamp)
- *Unique Constraint*: `[name, guard_name]` (or scoped with `team_foreign_key` if teams enabled)

### `model_has_permissions`
Polymorphic many-to-many pivot connecting models and permissions.

- `permission_id` (bigint unsigned, foreign -> `permissions.id` cascade)
- `model_type` (string) - Target class (e.g. `App\Models\User`)
- `model_id` (bigint unsigned) - Target record ID
- *Primary Key*: `[permission_id, model_id, model_type]`

### `model_has_roles`
Polymorphic many-to-many pivot connecting models and roles.

- `role_id` (bigint unsigned, foreign -> `roles.id` cascade)
- `model_type` (string) - Target class (e.g. `App\Models\Admin`)
- `model_id` (bigint unsigned) - Target record ID
- *Primary Key*: `[role_id, model_id, model_type]`

### `role_has_permissions`
Pivot table mapping permissions directly to roles.

- `permission_id` (bigint unsigned, foreign -> `permissions.id` cascade)
- `role_id` (bigint unsigned, foreign -> `roles.id` cascade)
- *Primary Key*: `[permission_id, role_id]`

---

## Framework System Tables (Laravel Defaults)

These tables handle standard Laravel framework features such as queues, sessions, and security tokens.

### `sessions`
Database session driver storage.

- `id` (string, primary)
- `user_id` (bigint unsigned, index, nullable)
- `ip_address` (string(45), nullable)
- `user_agent` (text, nullable)
- `payload` (longtext)
- `last_activity` (integer, index)

### `password_reset_tokens`
Tokens for resetting user passwords.

- `email` (string, primary)
- `token` (string)
- `created_at` (timestamp with time zone, nullable)

### `cache` & `cache_locks`
Database-backed caching storage.

- **`cache`**: `key` (string, primary), `value` (mediumtext), `expiration` (integer)
- **`cache_locks`**: `key` (string, primary), `owner` (string), `expiration` (integer)

### `jobs`, `job_batches` & `failed_jobs`
Database-backed queue and asynchronous processing tables.

- **`jobs`**: `id` (bigint unsigned, primary), `queue` (string, index), `payload` (longtext), `attempts` (tinyint unsigned), `reserved_at` (integer unsigned, nullable), `available_at` (integer unsigned), `created_at` (integer unsigned)
- **`job_batches`**: `id` (string, primary), `name` (string), `total_jobs` (integer), `pending_jobs` (integer), `failed_jobs` (integer), `failed_job_ids` (longtext), `options` (mediumtext, nullable), `cancelled_at` (integer, nullable), `created_at` (integer), `finished_at` (integer, nullable)
- **`failed_jobs`**: `id` (bigint unsigned, primary), `uuid` (string, unique), `connection` (text), `queue` (text), `payload` (longtext), `exception` (longtext), `failed_at` (timestamp, defaults to current time)
