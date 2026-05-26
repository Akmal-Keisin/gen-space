# GenSpace — Auth & Security Reference

## Auth Guards

GenSpace currently uses the default `web` guard configured specifically for Admin authentication. See [architecture.md](./architecture.md#auth-guards) for the rationale.

| Guard   | Model              | Table    | Current Use                                          |
| ------- | ------------------ | -------- | ---------------------------------------------------- |
| `web`   | `App\Models\Admin` | `admins` | Admin panel (this application)                       |

---

## Role-Based Access Control (RBAC)

GenSpace uses **Spatie Laravel Permission v6** for RBAC. Both `Admin` and `User` models use the `HasRoles` trait.

### How It Works

1. **Permissions** are atomic capability strings (e.g., `master-data.region:view`)
2. **Roles** are named groups of permissions (e.g., `Super Admin`)
3. Every protected route has a `permission:` middleware that checks the authenticated admin's permissions
4. The `Super Admin` role bypasses geo-scoping — it can see all data

### Built-in Role

| Role          | Description                                                      |
| ------------- | ---------------------------------------------------------------- |
| `Super Admin` | Full access to all data and all modules, bypasses all geo-scopes |

---

## All Permission Strings

Defined in `app/Constant/Permissions.php`. Organized by module:

### Master Data — Users (`MASTER_DATA_USERS`)
| Permission                                    | Description                               |
| --------------------------------------------- | ----------------------------------------- |
| `master-data.users:view`                      | List users                                |
| `master-data.users:create`                    | Create users + access import template     |
| `master-data.users:edit`                      | Edit user accounts + access user data hub |
| `master-data.users:delete`                    | Delete users                              |
| `master-data.users:detail`                    | View user detail page                     |
| `master-data.users.bio:edit`                  | Edit biographical data                    |
| `master-data.users.foreigner:edit`            | Edit foreign/origin address data          |
| `master-data.users.education-elementary:edit` | Edit elementary education                 |
| `master-data.users.education-junior:edit`     | Edit junior high education                |
| `master-data.users.education-senior:edit`     | Edit senior high education                |
| `master-data.users.education-college:edit`    | Edit college education                    |
| `master-data.users.job:edit`                  | Edit job data                             |
| `master-data.users.marriage:edit`             | Edit marriage data                        |

### Master Data — Region (`MASTER_DATA_REGION`)
| Permission                  | Description    |
| --------------------------- | -------------- |
| `master-data.region:view`   | List regions   |
| `master-data.region:create` | Create regions |
| `master-data.region:edit`   | Edit regions   |
| `master-data.region:delete` | Delete regions |

### Master Data — Village (`MASTER_DATA_VILLAGE`)
| Permission                   | Description     |
| ---------------------------- | --------------- |
| `master-data.village:view`   | List villages   |
| `master-data.village:create` | Create villages |
| `master-data.village:edit`   | Edit villages   |
| `master-data.village:delete` | Delete villages |

### Master Data — Group (`MASTER_DATA_GROUP`)
| Permission                 | Description   |
| -------------------------- | ------------- |
| `master-data.group:view`   | List groups   |
| `master-data.group:create` | Create groups |
| `master-data.group:edit`   | Edit groups   |
| `master-data.group:delete` | Delete groups |

### Security — Roles (`SECURITY_ROLES`)
| Permission              | Description                   |
| ----------------------- | ----------------------------- |
| `security.roles:view`   | List roles                    |
| `security.roles:create` | Create roles                  |
| `security.roles:edit`   | Edit roles + sync permissions |
| `security.roles:delete` | Delete roles                  |

### Security — Permissions (`SECURITY_PERMISSIONS`)
| Permission                  | Description                  |
| --------------------------- | ---------------------------- |
| `security.permissions:view` | List permissions (read-only) |

### Security — Admins (`SECURITY_ADMINS`)
| Permission               | Description            |
| ------------------------ | ---------------------- |
| `security.admins:view`   | List admins            |
| `security.admins:create` | Create admins          |
| `security.admins:edit`   | Edit admins            |
| `security.admins:delete` | Delete admins          |
| `security.admins:detail` | View admin detail page |

### Scheduling (`MAIN_SCHEDULING`)
| Permission          | Description          |
| ------------------- | -------------------- |
| `scheduling:view`   | List schedules       |
| `scheduling:create` | Create schedules     |
| `scheduling:edit`   | Edit schedules       |
| `scheduling:delete` | Delete schedules     |
| `scheduling:detail` | View schedule detail |

### Attendance (`MAIN_ATTENDANCE`)
| Permission                  | Description                  |
| --------------------------- | ---------------------------- |
| `attendance:view`           | List attendance sessions     |
| `attendance:create`         | Create attendance sessions   |
| `attendance:edit`           | Edit attendance sessions     |
| `attendance:delete`         | Delete attendance sessions   |
| `attendance:detail`         | View session detail          |
| `attendance:scan`           | QR scanner for attendance    |
| `attendance.dashboard:view` | View the attendance dashboard|

---

## Global Query Scopes

Four Eloquent global scopes automatically filter queries based on the authenticated admin's `manageable_type` and `manageable_id`.

> Full visibility matrix: see [architecture.md](./architecture.md#geo-scoping-architecture)

### `RegionScope` — `app/Scope/RegionScope.php`
Applied to: `App\Models\Region`

| Admin `manageable_type` | Filter Applied                                       |
| ----------------------- | ---------------------------------------------------- |
| *(Super Admin)*         | No filter — sees all                                 |
| `region`                | `WHERE id = manageable_id`                           |
| `village`               | `WHERE has villages WHERE id = manageable_id`        |
| `group`                 | `WHERE has villages.groups WHERE id = manageable_id` |
| *(none/other)*          | `WHERE 1 = 0` (returns nothing)                      |

### `VillageScope` — `app/Scope/VillageScope.php`
Applied to: `App\Models\Village`

| Admin `manageable_type` | Filter Applied                              |
| ----------------------- | ------------------------------------------- |
| *(Super Admin)*         | No filter — sees all                        |
| `region`                | `WHERE region_id = manageable_id`           |
| `village`               | `WHERE id = manageable_id`                  |
| `group`                 | `WHERE has groups WHERE id = manageable_id` |
| *(none/other)*          | `WHERE 1 = 0`                               |

### `GroupScope` — `app/Scope/GroupScope.php`
Applied to: `App\Models\Group`

| Admin `manageable_type` | Filter Applied                                      |
| ----------------------- | --------------------------------------------------- |
| *(Super Admin)*         | No filter — sees all                                |
| `region`                | `WHERE has village WHERE region_id = manageable_id` |
| `village`               | `WHERE has village WHERE id = manageable_id`        |
| `group`                 | `WHERE id = manageable_id`                          |
| *(none/other)*          | `WHERE 1 = 0`                                       |

### `UserScope` — `app/Scope/UserScope.php`
Applied to: `App\Models\User` via `static::addGlobalScope(new UserScope)` in `User::booted()`

| Admin `manageable_type` | Filter Applied                                            |
| ----------------------- | --------------------------------------------------------- |
| *(Super Admin)*         | No filter — sees all                                      |
| `region`                | `WHERE has group.village.region WHERE id = manageable_id` |
| `village`               | `WHERE has group.village WHERE id = manageable_id`        |
| `group`                 | `WHERE has group WHERE id = manageable_id`                |
| *(none/other)*          | `WHERE 1 = 0`                                             |

---

## Constants Reference

### `ManageableType` — `app/Constant/ManageableType.php`

Used to describe the type of entity an admin or schedule is scoped to.

| Constant                  | `value`   | `label` | `model`              |
| ------------------------- | --------- | ------- | -------------------- |
| `ManageableType::REGION`  | `region`  | Region  | `App\Models\Region`  |
| `ManageableType::VILLAGE` | `village` | Village | `App\Models\Village` |
| `ManageableType::GROUP`   | `group`   | Group   | `App\Models\Group`   |

### `UserCategory` — `app/Constant/UserCategory.php`

Categorizes users for targeting (e.g., in schedules).

| Constant                     | `value`        | `label`      |
| ---------------------------- | -------------- | ------------ |
| `UserCategory::PRE_TEENAGER` | `pre-teenager` | Pre Teenager |
| `UserCategory::TEENAGER`     | `teenager`     | Teenager     |
| `UserCategory::ADULT`        | `adult`        | Adult        |
