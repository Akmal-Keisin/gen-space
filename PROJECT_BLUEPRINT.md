# NS Project Blueprint & Documentation

This document serves as a comprehensive guide to understanding and recreating the "NS Project" from a base Laravel installation. It details all modules, architectural decisions, and features currently implemented.

## 1. Core Architecture & Philosophy

The project is a **Community Management System** built with **Laravel 13**, **Inertia.js**, and **Vue 3**.
The most critical architectural distinction is the separation of **Admins** (system operators) and **Users** (managed community members).

### 1.1 Multi-Tenant / Scoped Administration
- The default `web` authentication guard is configured to use the **`Admin`** model (not the standard `User` model).
- The dashboard and all authenticated routes (`auth`, `master-data`, `security`, `settings`) are accessed by Admins.
- Admins are **scoped** polymorphically. The `Admin` model uses a `manageable` morph relation (linking to either a `Village` or a `Group`). This allows Admins to have privileges restricted to a specific village or group, or act as region-wide super admins.

### 1.2 Tech Stack
- **Backend:** Laravel 13 (PHP 8.2+)
- **Frontend:** Vue 3 (Composition API), Inertia.js, Tailwind CSS v4, Ziggy (for routing)
- **Database:** PostgreSQL (with complex relational schemas)
- **Packages:** `spatie/laravel-permission` (Roles/Permissions), `maatwebsite/excel` (Import/Export)

---

## 2. Modules and Features

The application is divided into distinct route domains, reflecting its modular nature.

### A. Auth Module (`routes/auth.php`)
Standard Laravel authentication flows, customized for phone-number based login (using the `Admin` model).
- **Features:** Login, Register, Reset Password, Logout.

### B. Security Module (`routes/security.php`)
Responsible for Access Control and Admin provisioning.
- **Permissions Management:** View available system permissions.
- **Roles Management:** CRUD operations for roles (e.g., "Super Admin", "Village Admin").
- **Admins Management:** CRUD operations to create other administrators. When creating an admin, they are assigned a role and optionally polymorphic links to a specific `Group` or `Village` to restrict their data scope.

### C. Master Data Module (`routes/master-data.php`)
The core CRUD operations for organizational hierarchy and community members.

#### C.1 Organizational Hierarchy
- **Villages:** CRUD for the top-level organizational unit.
- **Groups:** CRUD for subgroups belonging to a specific Village.

#### C.2 User Management (The Managed Entities)
Users are community members. They do not log into the main dashboard; their data is managed by Admins.
- **Users CRUD:** Basic creation (requires name, phone number, category, group assignment). Passwords default to `name + last 4 of phone`.
- **User Import:** Capability to download an Excel template and batch import users.
- **User Global Scopes:** The `User` model utilizes global scopes (e.g., `UserScope`) to ensure Admins only see Users belonging to their assigned `manageable` scope.

#### C.3 User Data Sub-modules (The "Hub")
Because a user profile is extensive, data is split into multiple 1-to-1 relationships. Admins manage this via a "User Data Hub" routing prefix (`user/{user}/data/*`).
- **Bio Data:** Nickname, birth info, gender, talents, parents' info.
- **Foreigner Data:** Tracking location details if they are outside their native region.
- **Education (Elementary, Junior High, Senior High):** School name, address, entry year, status (graduated, enrolled, dropped). Senior High includes vocational (SMK) tracking.
- **Education (College):** University name, faculty, study program, semester, entry year.
- **Job Data:** Employment status, type, job title, and address.
- **Marriage Data:** Marital readiness status, candidate criteria, target marriage age.

### D. Settings Module (`routes/settings.php`)
Personalization for the currently authenticated Admin.
- **Profile:** Update personal details.
- **Password:** Change login password.
- **Appearance:** Toggle Light/Dark mode (state saved via middleware/cookies).

---

## 3. Database Schema Overview

To rebuild this project, the following migration structure is required (with `SoftDeletes` and `Timestamps` standard across most tables):

1. **System & Auth:** `cache`, `jobs`, `failed_jobs`, `sessions`, `password_reset_tokens`.
2. **Security:** `admins` (with `manageable_id` and `manageable_type`), Spatie Permission tables.
3. **Organization:**
   - `villages` (id, name)
   - `groups` (id, village_id, name)
4. **Users (Core):**
   - `users` (id, name, phone_number, group_id, category, password)
5. **User Data Extensions (All feature `user_id` as a unique Foreign Key to `users`):**
   - `user_bio_data`
   - `user_foreigner_data`
   - `user_education_elementary`
   - `user_education_junior_high`
   - `user_education_senior_high`
   - `user_education_college`
   - `user_job_data`
   - `user_marriage_data`

---

## 4. Key Configuration & Setup Steps for Build the Project

If rebuilding this application from scratch:

1. **Install Base Laravel & Packages:** Install Laravel, Inertia, Vue, Tailwind CSS, and Spatie Permissions.
2. **Modify Auth Config (`config/auth.php`):**
   - Change the default `web` provider to point to the `Admin` model.
   - Set up separate providers for `admins` and `users`.
3. **Set Up Polymorphic Relations (`AppServiceProvider`):**
   - Map morph types for brevity: `Relation::morphMap(['group' => 'App\Models\Group', 'village' => 'App\Models\Village']);`
   - Add Spatie Super Admin bypass: `Gate::before(function ($user, $ability) { ... });`
4. **Implement Global Scopes:**
   - Create `Scope/UserScope.php`, `Scope/GroupScope.php`, and `Scope/VillageScope.php` to restrict data queries based on the authenticated Admin's `manageable_type` and `manageable_id`.
5. **Build the "Hub" Controller Pattern:**
   - For User Data, create a central Hub page that links to individual `upsert` forms for Bio, Education, Job, etc., keeping the UI clean and form requests manageable.
