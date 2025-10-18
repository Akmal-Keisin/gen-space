- [NS Project Module Requirements - User Management (CRUD)](#ns-project-module-requirements---user-management-crud)
  - [Overview](#overview)
  - [Module: User Management](#module-user-management)
    - [UI: List View](#ui-list-view)
    - [UI: Create View](#ui-create-view)
    - [UI: Edit View](#ui-edit-view)
    - [UI: Details View](#ui-details-view)
    - [UI: Additional Data (Sub Modules)](#ui-additional-data-sub-modules)
      - [Sub Module: Bio Data](#sub-module-bio-data)
      - [Sub Module: Foreigner Data](#sub-module-foreigner-data)
      - [Sub Module: Elementary School Data](#sub-module-elementary-school-data)
      - [Sub Module: Junior High School Data](#sub-module-junior-high-school-data)
      - [Sub Module: Senior High School Data](#sub-module-senior-high-school-data)
      - [Sub Module: College Data](#sub-module-college-data)
      - [Sub Module: Job Data](#sub-module-job-data)
      - [Sub Module: Marriage Data](#sub-module-marriage-data)

# NS Project Module Requirements - User Management (CRUD)

## Overview
This document specifies a simple CRUD module for managing Users, following the same structure and conventions as the Master Data modules.

Scope
- One List View with row-level Delete
- Create and Edit forms include Group selection (users belong to exactly one group when provided)

Conventions
- Permissions follow the pattern `master-data.users:*`
- Delete is a row action in the List View
- Create and Store share the same permission; Edit and Update share the same permission

---

## Module: User Management

Purpose
- Manage users and their association to a Group.

Navigation & Route
- Path: `/master-data/user`
- Named routes: `master-data.users.*`

Data Source
- Table: `users`
- Relations: `users.group_id` → `groups.id` (ON DELETE CASCADE)
- Fields used: `id`, `name`, `phone_number`, `group_id`

Permissions
- View (index): `master-data.users:view`
- Create (GET create view and POST store): `master-data.users:create`
- Edit (GET edit view and PUT/PATCH update): `master-data.users:edit`
- Delete (row action in list): `master-data.users:delete`
 - Detail (view a single user with additional data): `master-data.users:detail`

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/master-data/user`
- Named route: `master-data.users.index`

Columns
- Group Name → join `groups.name` (show '-' if none)
- User Name → `users.name`
- Phone Number → `users.phone_number`

Row Actions (per-item)
- Edit → navigates to `master-data/user/{id}/edit`. Requires `master-data.users:edit`.
- Delete (button in row) → opens confirm dialog; on confirm sends DELETE to `master-data/user/{id}`. Requires `master-data.users:delete`.
  - Soft delete if supported; show success toast on completion.

Filtering/Sorting
- Filter by Group
- Search by name/phone number
- Sort by Group, User Name

Acceptance Criteria
- Users listed with their Group when available
- Filters and search function as expected

### UI: Create View

View Action
Navigation & Route (GET)
- Path: `master-data/user/create`
- Named route: `master-data.users.create`
Permission
- Requires `master-data.users:create`.

Form fields
- Group (select; required if your policy mandates every user must belong to a group, otherwise optional)
- User Name (text, required, max 255)
- Phone Number (text, required, unique, max 255)
- Password & Confirm Password (required, must meet policy)

Client Side Validation
- `group_id` exists in `groups` when provided
- `name` required, max 255
- `phone_number` required, unique, max 255
- `password` required, confirmed, meets policy

UX
- Show inline errors and a success toast after save

Store Action
Navigation & Route (POST)
- Path: `master-data/user`
- Named route: `master-data.users.store`
Permission
- Requires `master-data.users:create` (same as Create view).

Server Side Validation
- `group_id` nullable or required per policy, exists in `groups`
- `name` required, string, max 255
- `phone_number` required, string, max 255, unique in `users`
- `password` required, confirmed, meets policy

Controller Action
- Store new user into `users` with validated data (hash password)
- Return redirect to UI: List View with success message

### UI: Edit View

View Action
Navigation & Route (GET)
- Path: `master-data/user/{id}/edit`
- Named route: `master-data.users.edit`
Permission
- Requires `master-data.users:edit`.

Update Action
Navigation & Route (PUT/PATCH)
- Path: `master-data/user/{id}`
- Named route: `master-data.users.update`
Permission
- Requires `master-data.users:edit` (same as Edit view).

Form fields
- Group (select; same behavior as Create)
- User Name (text, required, max 255)
- Phone Number (text, required, unique excluding current, max 255)
- Password Reset (optional, if provided: new password + confirmation)

Server Side Validation
- `group_id` nullable or required per policy, exists in `groups`
- `name` required, string, max 255
- `phone_number` required, string, max 255, unique in `users` except current user
- `password` optional; if present, confirmed and meets policy

Delete
- Per List View row action; not a dedicated view.

Notes
- If later you enforce every user must belong to a group, migrate `group_id` to NOT NULL and ensure UI requires selection.
 - Sub Modules Access: Show an "Additional Data" section listing all sub modules with a Manage button per item. Buttons navigate to the hub (`master-data.users.data`) or directly to each sub module manage page.

### UI: Details View

View Action
Navigation & Route (GET)
- Path: `/master-data/user/{id}`
- Named route: `master-data.users.show`
Permission
- Requires `master-data.users:detail`.

Layout & Sections
- Header: basic user info (`name`, `phone_number`, Group name if any)
- Sections (render if data exists; otherwise show "-" or "Not provided"):
  - Bio Data
  - Foreigner Data (Origin)
  - Education: Elementary, Junior High, Senior High, College
  - Job Data
  - Marriage Data

Acceptance Criteria
- Loads in O(1) queries per section using eager loading.
- Shows each additional-data section with fields neatly grouped.

---

### UI: Additional Data (Sub Modules)

Purpose
- Allow optional, single-record per user data to be created or updated at any time, independent of core user fields.

Behavior
- Each sub module is optional and limited to ONE record per user.
- If a record exists: open an Edit form and update on submit.
- If no record exists: open a Create form and store on submit.

Navigation & Route
- Hub page listing all sub modules with status (Has/None) and a Manage button per section.
  - Path: `/master-data/user/{id}/data`
  - Named route: `master-data.users.data`
  - Permission: requires `master-data.users:edit`.

Common Sub Module Contract
- Data Source: dedicated table with `user_id` unique index to enforce one record per user.
- Permissions:
  - Manage (GET manage view): `<base>.edit` (same as edit)
  - Store/Update: `<base>.edit` (create+edit share the same permission)
- Routes (per sub module):
  - Manage View (GET): `/master-data/user/{id}/data/<key>` → `master-data.users.data.<key>.edit`
  - Store (POST): `/master-data/user/{id}/data/<key>` → `master-data.users.data.<key>.store`
  - Update (PUT/PATCH): `/master-data/user/{id}/data/<key>` → `master-data.users.data.<key>.update`
- Validation: per fields below; all fields optional unless marked required.
- UX: inline errors; success toast on save; back link to the hub.

Below are the sub modules, following this format.

#### Sub Module: Bio Data

Purpose
- Optional personal profile details.

Key
- `bio`

Data Source
- Table: `user_bio_data`
- Relation: `user_bio_data.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `profile_photo_path` (string, nullable), `full_name` (string, nullable), `nickname` (string, nullable), `birth_city` (string, nullable), `date_of_birth` (date, nullable), `gender` (enum: `male`, `female`, nullable), `talent` (string/text, nullable), `interests` (string/text, nullable), `father_name` (string, nullable), `father_phone` (string, nullable), `mother_name` (string, nullable), `mother_phone` (string, nullable)

Permissions
- Manage: `master-data.users.bio:edit`

UI: Manage View
- Fields
  - Profile Photo (image upload; store path)
  - Full Name, Nickname
  - Birth City, Date of Birth, Gender (male/female)
  - Talent, Interests
  - Father's Name/Phone, Mother's Name/Phone

Validation
- `profile_photo_path` file/image, max size per policy
- Text fields max 255 unless noted; `date_of_birth` date; `gender` in [male,female]

#### Sub Module: Foreigner Data

Purpose
- User's origin if they are from outside the local area.

Key
- `foreigner`

Data Source
- Table: `user_foreigner_data`
- Relation: `user_foreigner_data.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `province_id` (FK → provinces.id, nullable), `regency_id` (FK → regencies.id, nullable), `region_id` (FK → regions.id, nullable), `village_id` (FK → villages.id, nullable), `group_id` (FK → groups.id, nullable)

Permissions
- Manage: `master-data.users.foreigner:edit`

UI: Manage View
- Fields
  - Province of origin, Regency of origin, District/Region of origin, Village of origin, Group of origin

Validation
- Each selected parent must exist and belong in the selected chain (Province → Regency → Region → Village). All fields optional.

#### Sub Module: Elementary School Data

Key
- `education_elementary`

Data Source
- Table: `user_education_elementary`
- Relation: `user_education_elementary.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `name` (string, nullable), `address` (string, nullable), `year_entered` (year/int, nullable)

Permissions
- Manage: `master-data.users.education-elementary:edit`

UI: Manage View
- Fields: Name, Address, Year Entered

Validation
- `year_entered` integer, between reasonable bounds (e.g., 1950..currentYear+1)

#### Sub Module: Junior High School Data

Key
- `education_junior_high`

Data Source
- Table: `user_education_junior_high`
- Relation: `user_education_junior_high.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `name` (string, nullable), `address` (string, nullable), `year_entered` (year/int, nullable)

Permissions
- Manage: `master-data.users.education-junior:edit`

UI: Manage View
- Fields: Name, Address, Year Entered

Validation
- `year_entered` integer, between reasonable bounds (e.g., 1950..currentYear+1)

#### Sub Module: Senior High School Data

Key
- `education_senior_high`

Data Source
- Table: `user_education_senior_high`
- Relation: `user_education_senior_high.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `name` (string, nullable), `address` (string, nullable), `is_smk` (boolean, nullable), `smk_major` (string, nullable), `year_entered` (year/int, nullable), `status` (enum: `enrolled`, `graduated`, `dropped`, nullable)

Permissions
- Manage: `master-data.users.education-senior:edit`

UI: Manage View
- Fields: Name, Address, Is SMK (vocational), SMK Major (enabled if Is SMK), Year Entered, Status

Validation
- If `is_smk` is true then `smk_major` max 255; `status` in [enrolled,graduated,dropped]

#### Sub Module: College Data

Key
- `education_college`

Data Source
- Table: `user_education_college`
- Relation: `user_education_college.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `name` (string, nullable), `faculty` (string, nullable), `study_program` (string, nullable), `year_entered` (year/int, nullable), `semester` (int, nullable), `status` (enum: `enrolled`, `leave`, `graduated`, `dropped`, nullable)

Permissions
- Manage: `master-data.users.education-college:edit`

UI: Manage View
- Fields: Name, Faculty, Study Program, Year Entered, Semester, Status

Validation
- `semester` integer >= 1; `status` in [enrolled,leave,graduated,dropped]

#### Sub Module: Job Data

Key
- `job`

Data Source
- Table: `user_job_data`
- Relation: `user_job_data.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `employment_status` (enum: `working`, `open_to_work`, `not_working`, nullable), `employment_type` (enum: `full_time`, `freelance`, `part_time`, `contract`, `volunteer`, `internship`, nullable), `job_title` (string, nullable), `address` (string, nullable)

Permissions
- Manage: `master-data.users.job:edit`

UI: Manage View
- Fields: Employment Status, Employment Type, Job Title, Address

Validation
- Enums must match allowed values; text max 255

#### Sub Module: Marriage Data

Key
- `marriage`

Data Source
- Table: `user_marriage_data`
- Relation: `user_marriage_data.user_id` → `users.id` (UNIQUE) ON DELETE CASCADE
- Fields: `status` (enum: `ready_to_marry`, `not_ready`, `open_to_guidance`, nullable), `candidate_criteria` (text, nullable), `target_marriage_age` (int, nullable)

Permissions
- Manage: `master-data.users.marriage:edit`

UI: Manage View
- Fields: Status, Candidate Criteria, Target Marriage Age

Validation
- `status` in [ready_to_marry,not_ready,open_to_guidance]; `target_marriage_age` integer 15..80
