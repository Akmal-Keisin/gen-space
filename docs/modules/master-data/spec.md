# Master Data — Module Overview

## 1. Overview

The **Master Data** module manages the core geo-organizational hierarchy of GenSpace:

```
Region → Village → Group → User
```

This hierarchy is the backbone of all data scoping in the application. Every admin has their data visibility restricted to their assigned geo-entity (see [auth-and-security.md](../../auth-and-security.md)).

---

## 2. Sub-modules

| Sub-module | Spec                             | Description                 |
| ---------- | -------------------------------- | --------------------------- |
| Region     | [region.md](./region.md)         | Top-level geographic entity |
| Village    | [village.md](./village.md)       | Belongs to a Region         |
| Group      | [group.md](./group.md)           | Belongs to a Village        |
| Users      | [users/spec.md](./users/spec.md) | Members, belong to a Group  |

---

## 3. Route Prefix & Middleware

All master-data routes share:
- **Prefix**: `/master-data`
- **Route name prefix**: `master-data.`
- **Middleware**: `auth`, `verified`
- **Individual permission**: each action has its own `permission:` middleware

Defined in `routes/master-data.php`.

---

## 4. Data Model Overview

See [database/database_structure.md](../../../database/database_structure.md) for full column-level detail.

| Table      | Key Relations                         |
| ---------- | ------------------------------------- |
| `regions`  | Top-level — has many villages         |
| `villages` | belongs to `regions`, has many groups |
| `groups`   | belongs to `villages`, has many users |
| `users`    | belongs to `groups`                   |

---

## 5. Global Scopes Applied

All queries in this module are automatically filtered by:
- `RegionScope` on `Region` queries
- `VillageScope` on `Village` queries
- `GroupScope` on `Group` queries
- `UserScope` on `User` queries

A Super Admin bypasses all scopes. All other admins see only data within their assigned geo-entity.
