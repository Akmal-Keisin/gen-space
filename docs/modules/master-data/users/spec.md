# Users Module — Overview

## 1. Overview

The Users module manages organization members (the `users` table, `web` guard model). It provides:
- **CRUD operations** for user accounts
- **Bulk import** via Excel (`.xlsx`) template
- **User Data sub-modules** — a hub of 8 separate profile sections per user

Users belong to a Group, which places them in the geo-hierarchy. Access is scoped by `UserScope`.

---

## 2. Sub-modules

| Sub-module | Spec | Description |
|---|---|---|
| User Management (CRUD + import) | [user-management.md](./user-management.md) | Core user account operations |
| Bio Data | [user-data/bio.md](./user-data/bio.md) | Biographical profile |
| Foreigner Data | [user-data/foreigner.md](./user-data/foreigner.md) | Origin/address (free text) |
| Education | [user-data/education.md](./user-data/education.md) | 4 education levels |
| Job Data | [user-data/job.md](./user-data/job.md) | Employment profile |
| Marriage Data | [user-data/marriage.md](./user-data/marriage.md) | Marriage readiness |

---

## 3. User Account Fields

Core fields stored in the `users` table:

| Field | Description |
|---|---|
| `uuid` | Unique identifier (automatically generated on model creation, used for secure frontend QR code representation) |
| `name` | Display name for authentication/admin use |
| `phone_number` | Unique login credential (used as username for web guard) |
| `password` | Hashed password |
| `group_id` | FK to `groups` — places user in geo-hierarchy |
| `category` | `pre-teenager` / `teenager` / `adult` (from `UserCategory` constant) |

---

## 4. User Data Hub

All profile sub-modules are accessible from a central hub:
- Route: `GET /master-data/user/{user}/data` → `master-data.users.data`
- Each sub-module has its own GET (view) + POST/PUT/PATCH (upsert) route pair
- All sub-modules use **upsert** logic — they create a record if none exists, update if one does

---

## 5. Excel Import

- Template download: `GET /master-data/user/import/template` → `master-data.users.import.template`
- Import POST: `POST /master-data/user/import` → `master-data.users.import`
- Import covers **all user data fields** in one sheet (44 columns)
- Upsert behavior: if phone number exists, updates; if new, creates
- Required import columns: `Name`, `Phone Number`, `Password`
- All other columns are optional

> Full import column reference: see [user-management.md](./user-management.md#import-template-columns)

---

## 6. Global Scope

`UserScope` (`app/Scope/UserScope.php`) is applied via `User::booted()`. Visibility is scoped by the admin's manageable entity (region/village/group).
