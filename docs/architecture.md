# GenSpace — System Architecture

## Tech Stack

| Layer                       | Technology                              |
| --------------------------- | --------------------------------------- |
| Backend framework           | Laravel 13 (PHP 8.2+)                   |
| Frontend framework          | Vue 3 + TypeScript                      |
| Frontend ↔ Backend bridge   | Inertia.js v2                           |
| UI components               | Reka UI + Tailwind CSS v4               |
| RBAC                        | Spatie Laravel Permission v6            |
| Data import                 | Maatwebsite Excel v3.1 (PhpSpreadsheet) |
| Type-safe routes (frontend) | Ziggy v2                                |
| Build tool                  | Vite 6                                  |
| SSR support                 | Inertia SSR (`ssr.ts`)                  |

---

## Directory Structure Overview

```
app/
├── Constant/           # Enums / constant value classes (Permissions, UserCategory, ManageableType)
├── Http/
│   ├── Controllers/    # Grouped by domain: Auth, Main, Security, Settings
│   ├── Middleware/     # HandleInertiaRequests, HandleAppearance, SetLocale
│   ├── Requests/       # Form validation (grouped by domain)
│   └── Resources/      # Inertia API resources (JSON transformation)
├── Models/             # Eloquent models
├── Providers/          # Service providers
├── Scope/              # Global Eloquent query scopes
└── Services/           # Business logic services (e.g. PermissionService)

resources/js/
├── pages/              # Vue pages (mirrors controller structure)
├── layouts/            # App and Auth layouts
├── components/         # Shared UI components
├── composables/        # Vue composables
└── types/              # TypeScript type definitions

routes/
├── auth.php            # Authentication routes
├── master-data.php     # Master data module routes
├── scheduling.php      # Scheduling module routes
├── security.php        # Security (admin, roles, permissions) routes
├── settings.php        # Settings (profile, password, appearance) routes
└── web.php             # Root redirect
```

---

## Request Lifecycle

```
Browser Request
    │
    ▼
Laravel Router (routes/*.php)
    │  middleware: auth, verified, permission:...
    ▼
Controller (Action* or View*)
    │
    ├── View Controllers → Inertia::render('Page/Path', [...props])
    │       └── Vue Page receives props via defineProps<PageProps>()
    │
    └── Action Controllers → redirect()->back() or redirect()->route()
            └── Flash messages passed via session
```

### Controller Naming Convention

GenSpace follows a deliberate single-responsibility naming pattern:

- `View*Controller` — returns an Inertia page (GET requests)
- `Action*Controller` — performs a mutation (POST, PUT, DELETE), then redirects

---

## Auth Guards

GenSpace uses **two separate Laravel auth guards**:

| Guard   | Model              | Table    | Purpose                                                         |
| ------- | ------------------ | -------- | --------------------------------------------------------------- |
| `admin` | `App\Models\Admin` | `admins` | Admin panel — current web application                           |
| `web`   | `App\Models\User`  | `users`  | Reserved for future user-facing mobile app or separate platform |

This separation ensures that adding a user-facing app in the future does not conflict with admin authentication. The `web` guard is intentionally kept isolated from the current admin panel.

All current routes in the admin panel use the `admin` guard via `auth:admin` middleware (configured in `config/auth.php`).

---

## Geo-Scoping Architecture

Data visibility in GenSpace is hierarchically scoped based on the authenticated admin's assigned manageable entity.

### Hierarchy

```
Region
  └── Village (belongs to Region)
        └── Group (belongs to Village)
              └── User (belongs to Group)
```

### Manageable Assignment

Each `Admin` has:
- `manageable_type` — one of `region`, `village`, `group` (or null for Super Admin)
- `manageable_id` — the ID of the assigned entity

### Global Query Scopes

Four Eloquent global scopes are applied automatically:

| Scope          | File                         | Model     | Applied at                          |
| -------------- | ---------------------------- | --------- | ----------------------------------- |
| `RegionScope`  | `app/Scope/RegionScope.php`  | `Region`  | Boot (registered in model)          |
| `VillageScope` | `app/Scope/VillageScope.php` | `Village` | Boot (registered in model)          |
| `GroupScope`   | `app/Scope/GroupScope.php`   | `Group`   | Boot (registered in model)          |
| `UserScope`    | `app/Scope/UserScope.php`    | `User`    | Boot via `static::addGlobalScope()` |

### Scope Visibility Matrix

| Admin Type            | Sees Regions    | Sees Villages          | Sees Groups           | Sees Users           |
| --------------------- | --------------- | ---------------------- | --------------------- | -------------------- |
| Super Admin           | All             | All                    | All                   | All                  |
| Region Admin          | Own region only | Villages in own region | Groups in own region  | Users in own region  |
| Village Admin         | Parent region   | Own village only       | Groups in own village | Users in own village |
| Group Admin           | Parent region   | Parent village         | Own group only        | Users in own group   |
| Other (no manageable) | None            | None                   | None                  | None                 |

> See [auth-and-security.md](./auth-and-security.md) for scope implementation details.

---

## Polymorphic Manageable Pattern

Both `Admin` and `Schedule` models use a **polymorphic manageable** relationship to associate with a geo-entity (Region, Village, or Group).

**Fields on both models:**
- `manageable_id` (`bigint unsigned`, nullable)
- `manageable_type` (`string`, nullable) — stores the value string from `ManageableType` constant (`region`, `village`, `group`)

**Model relation:**
```php
public function manageable(): MorphTo
{
    return $this->morphTo();
}
```

**Resolution helper** — `ManageableType` constant maps string values to model classes:
```php
ManageableType::REGION  = ['value' => 'region',  'model' => 'App\Models\Region']
ManageableType::VILLAGE = ['value' => 'village', 'model' => 'App\Models\Village']
ManageableType::GROUP   = ['value' => 'group',   'model' => 'App\Models\Group']
```

---

## Inertia Shared Props

Every page receives these shared props via `HandleInertiaRequests::share()`:

| Prop           | Type                | Description                       |
| -------------- | ------------------- | --------------------------------- |
| `auth.user`    | `Admin\|null`       | Currently authenticated admin     |
| `ziggy`        | `object`            | All named routes for frontend use |
| `sidebarOpen`  | `boolean`           | Sidebar state from cookie         |
| `locale`       | `string`            | Current app locale                |
| `translations` | `object`            | PHP lang file translations        |
| `name`         | `string`            | App name                          |
| `quote`        | `{message, author}` | Random inspiring quote            |
