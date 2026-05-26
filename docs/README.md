# GenSpace — Documentation Index

**GenSpace** is a Laravel 13 + Vue 3 (Inertia.js) web application for managing organization members. It covers member registration, biographical and educational profiling, scheduling, and a role-based admin panel with hierarchical geo-scoped data access.

---

## Quick Navigation

### Foundation
| Document | Description |
|---|---|
| [architecture.md](./architecture.md) | System architecture, request lifecycle, tech stack |
| [auth-and-security.md](./auth-and-security.md) | Auth guards, RBAC roles/permissions, global query scopes |
| [database/database_structure.md](../database/database_structure.md) | Full database schema reference |

### Modules
| Module | Path | Description |
|---|---|---|
| Authentication | [modules/authentication/spec.md](./modules/authentication/spec.md) | Login, register, email verification, password reset |
| Master Data — Overview | [modules/master-data/spec.md](./modules/master-data/spec.md) | Region → Village → Group hierarchy |
| Master Data — Region | [modules/master-data/region.md](./modules/master-data/region.md) | Region CRUD |
| Master Data — Village | [modules/master-data/village.md](./modules/master-data/village.md) | Village CRUD |
| Master Data — Group | [modules/master-data/group.md](./modules/master-data/group.md) | Group CRUD |
| Users — Overview | [modules/master-data/users/spec.md](./modules/master-data/users/spec.md) | User management overview + bulk import |
| Users — Management | [modules/master-data/users/user-management.md](./modules/master-data/users/user-management.md) | User CRUD + Excel import |
| Users — Bio Data | [modules/master-data/users/user-data/bio.md](./modules/master-data/users/user-data/bio.md) | Biographical profile |
| Users — Foreigner Data | [modules/master-data/users/user-data/foreigner.md](./modules/master-data/users/user-data/foreigner.md) | Origin address (free text) |
| Users — Education | [modules/master-data/users/user-data/education.md](./modules/master-data/users/user-data/education.md) | Elementary, Junior High, Senior High, College |
| Users — Job Data | [modules/master-data/users/user-data/job.md](./modules/master-data/users/user-data/job.md) | Employment profile |
| Users — Marriage Data | [modules/master-data/users/user-data/marriage.md](./modules/master-data/users/user-data/marriage.md) | Marriage readiness profile |
| Scheduling | [modules/scheduling/spec.md](./modules/scheduling/spec.md) | Event schedules with geo-scoping |
| Attendance | [modules/attendance/spec.md](./modules/attendance/spec.md) | Attendance tracking, scanning, and geo-scoped dashboards |
| Security — Overview | [modules/security/spec.md](./modules/security/spec.md) | Admin panel security module |
| Security — Admins | [modules/security/admins.md](./modules/security/admins.md) | Admin account management |
| Security — Roles | [modules/security/roles.md](./modules/security/roles.md) | Role management (Spatie) |
| Security — Permissions | [modules/security/permissions.md](./modules/security/permissions.md) | Permission strings reference |
| Settings | [modules/settings/spec.md](./modules/settings/spec.md) | Profile, password, appearance |

---

## Key Concepts to Know First

1. **Auth Guard** — The application currently uses the default `web` guard, which is specifically configured to authenticate admins via the `admins` provider.
2. **Geo-hierarchy** — Data is scoped by `Region → Village → Group`. Every admin is assigned a `manageable_type` + `manageable_id` that limits what data they can see.
3. **Global Query Scopes** — Four Eloquent scopes (`RegionScope`, `VillageScope`, `GroupScope`, `UserScope`) automatically filter DB queries based on the authenticated admin's manageable entity.
4. **Spatie RBAC** — All route access is gated by named permission strings (e.g., `master-data.region:view`). See [auth-and-security.md](./auth-and-security.md) for the full list.
