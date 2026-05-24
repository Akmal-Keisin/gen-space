# Settings — Spec

## 1. Overview

Personal account settings for the authenticated admin. Covers profile updates, password change, and appearance preferences. No special RBAC permissions required — any authenticated admin can access their own settings.

---

## 2. Routes

Middleware: `auth`

| Method | URI                    | Route Name        | Controller                       | Description                      |
| ------ | ---------------------- | ----------------- | -------------------------------- | -------------------------------- |
| GET    | `/settings`            | —                 | redirect                         | Redirects to `/settings/profile` |
| GET    | `/settings/profile`    | `profile.edit`    | `ViewProfileController@index`    | Profile edit form                |
| PATCH  | `/settings/profile`    | `profile.update`  | `ActionUpdateProfileController`  | Update profile                   |
| DELETE | `/settings/profile`    | `profile.destroy` | `ActionDestroyProfileController` | Delete own account               |
| GET    | `/settings/password`   | `password.edit`   | `ViewPasswordController@index`   | Password change form             |
| PUT    | `/settings/password`   | `password.update` | `ActionUpdatePasswordController` | Update password                  |
| GET    | `/settings/appearance` | `appearance`      | *(inline Inertia render)*        | Appearance settings              |

---

## 3. Data Model

Profile and password changes affect the `admins` table:

| Field Updated      | Operation        |
| ------------------ | ---------------- |
| `name`, `username` | Profile update   |
| `password`         | Password update  |
| *(full record)*    | Account deletion |

---

## 4. Business Logic & Rules

**Profile update validation**:
- `name` — required, string
- `username` — required, unique (ignores current admin)

**Password update validation**:
- `current_password` — required, must match current hashed password
- `password` — required, confirmed, minimum length

**Account deletion**: Deletes the currently authenticated admin's own account and logs out.

**Appearance**: Stores appearance preference (e.g., dark/light mode) via `HandleAppearance` middleware using cookies. No DB storage.

---

## 5. Backend Components

| Type                  | File                                                                        |
| --------------------- | --------------------------------------------------------------------------- |
| Profile View          | `app/Http/Controllers/Settings/Profile/ViewProfileController.php`           |
| Profile Update        | `app/Http/Controllers/Settings/Profile/ActionUpdateProfileController.php`   |
| Profile Destroy       | `app/Http/Controllers/Settings/Profile/ActionDestroyProfileController.php`  |
| Password View         | `app/Http/Controllers/Settings/Password/ViewPasswordController.php`         |
| Password Update       | `app/Http/Controllers/Settings/Password/ActionUpdatePasswordController.php` |
| Appearance Middleware | `app/Http/Middleware/HandleAppearance.php`                                  |

---

## 6. Frontend Pages

| Vue Page                                                      | Route                      |
| ------------------------------------------------------------- | -------------------------- |
| `resources/js/pages/Settings/Profile/Index.vue` (or similar)  | `GET /settings/profile`    |
| `resources/js/pages/Settings/Password/Index.vue` (or similar) | `GET /settings/password`   |
| `resources/js/pages/Settings/Appearance/Index.vue`            | `GET /settings/appearance` |

**Profile props**: `mustVerifyEmail` (bool), `status` (flash message string)

**Password props**: `status` (flash message string)

**Appearance props**: *(none — preference handled client-side via cookie)*
