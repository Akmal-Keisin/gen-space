# User Management — Spec

## 1. Overview

CRUD operations for user accounts plus bulk Excel import. All routes are under `/master-data/user`.

---

## 2. Permissions Required

| Operation                | Permission String          |
| ------------------------ | -------------------------- |
| View list                | `master-data.users:view`   |
| View detail              | `master-data.users:detail` |
| Create                   | `master-data.users:create` |
| Edit account             | `master-data.users:edit`   |
| Delete                   | `master-data.users:delete` |
| Download import template | `master-data.users:create` |
| Bulk import              | `master-data.users:create` |
| Access user data hub     | `master-data.users:edit`   |

---

## 3. Routes

Prefix: `/master-data/user`, name prefix: `master-data.users.`

| Method | URI                                 | Route Name                          | Controller                             |
| ------ | ----------------------------------- | ----------------------------------- | -------------------------------------- |
| GET    | `/master-data/user`                 | `master-data.users.index`           | `ViewUsersController@index`            |
| GET    | `/master-data/user/create`          | `master-data.users.create`          | `ViewUsersController@create`           |
| POST   | `/master-data/user`                 | `master-data.users.store`           | `ActionStoreUsersController`           |
| GET    | `/master-data/user/{user}/edit`     | `master-data.users.edit`            | `ViewUsersController@edit`             |
| PUT    | `/master-data/user/{user}`          | `master-data.users.update`          | `ActionUpdateUsersController`          |
| GET    | `/master-data/user/{user}`          | `master-data.users.show`            | `ViewUsersController@show`             |
| DELETE | `/master-data/user/{user}`          | `master-data.users.destroy`         | `ActionDestroyUsersController`         |
| GET    | `/master-data/user/import/template` | `master-data.users.import.template` | `ViewUsersController@downloadTemplate` |
| POST   | `/master-data/user/import`          | `master-data.users.import`          | `ActionImportUsersController`          |
| GET    | `/master-data/user/{user}/data`     | `master-data.users.data`            | `ViewUserDataController@index`         |

---

## 4. Data Model

Table: `users`

| Column                      | Type            | Notes                                          |
| --------------------------- | --------------- | ---------------------------------------------- |
| `id`                        | bigint unsigned | PK                                             |
| `uuid`                      | uuid            | Unique identifier (auto-generated on creation) |
| `group_id`                  | bigint unsigned | FK → `groups.id`, cascade                      |
| `category`                  | enum            | `pre-teenager`, `teenager`, `adult`            |
| `name`                      | string          | Required                                       |
| `phone_number`              | string          | Required, unique                               |
| `password`                  | string          | Hashed                                         |
| `remember_token`            | string          | Session token                                  |
| `created_at` / `updated_at` | timestampTz     |                                                |

Full schema: [database_structure.md](../../../../database/database_structure.md#users)

---

## 5. Business Logic & Rules

**Validation — Create** (`StoreUserRequest`):
- `name` — required, string
- `phone_number` — required, unique in `users`
- `password` — required, confirmed
- `group_id` — required, exists in `groups`
- `category` — required, must be a valid `UserCategory` value

**Validation — Update** (`UpdateUserRequest`):
- Same as create, but `phone_number` unique check ignores current user
- `password` — optional on update

**Model Events & Lifecycle**:
- On `creating`, a unique UUID is automatically generated for the user using `Str::uuid()` if not explicitly provided.

**Index search**: Filters by `name` or `phone_number` (LIKE search), paginated 15 per page.

**Show**: Eager-loads all user data relations: `group`, `group.village`, `bioData`, `foreignerData`, `educationElementary`, `educationJuniorHigh`, `educationSeniorHigh`, `educationCollege`, `jobData`, `marriageData`. The profile page displays an interactive, high-fidelity QR Code card representing the user's UUID.
- **Copy UUID**: Monospace text representation with instant click-to-copy clipboard utility.
- **Download QR Code**: PNG download utility rendering directly from the client canvas with safe filename formatting (`QR_[User_Name].png`).

---

## 6. Import

The Excel import uses `ActionImportUsersController` (powered by Maatwebsite Excel).

**Import behavior**:
- Upsert by `phone_number` — updates existing users, creates new ones
- Empty cells skip the field (existing data is preserved)
- Required columns: `Name`, `Phone Number`, `Password`

### Import Template Columns (44 columns)

| #   | Column                    | Notes                                                                        |
| --- | ------------------------- | ---------------------------------------------------------------------------- |
| 1   | Name*                     | Required                                                                     |
| 2   | Phone Number*             | Required, unique identifier                                                  |
| 3   | Password*                 | Required                                                                     |
| 4   | Group                     | Must match existing group name                                               |
| 5   | Nickname                  |                                                                              |
| 6   | Birth City                |                                                                              |
| 7   | Date of Birth             | Format: `YYYY-MM-DD`                                                         |
| 8   | Gender                    | `male` or `female`                                                           |
| 9   | Talent                    |                                                                              |
| 10  | Interests                 |                                                                              |
| 11  | Father Name               |                                                                              |
| 12  | Father Phone              |                                                                              |
| 13  | Mother Name               |                                                                              |
| 14  | Mother Phone              |                                                                              |
| 15  | Origin Province           | Free text                                                                    |
| 16  | Origin Regency            | Free text                                                                    |
| 17  | Origin Region             | Free text                                                                    |
| 18  | Origin Village            | Free text                                                                    |
| 19  | Origin Group              | Free text                                                                    |
| 20  | Elementary School Name    |                                                                              |
| 21  | Elementary School Address |                                                                              |
| 22  | Elementary Year Entered   |                                                                              |
| 23  | Junior High Name          |                                                                              |
| 24  | Junior High Address       |                                                                              |
| 25  | Junior High Year Entered  |                                                                              |
| 26  | Senior High Name          |                                                                              |
| 27  | Senior High Address       |                                                                              |
| 28  | Is SMK                    | `yes`/`no` or `true`/`false`                                                 |
| 29  | SMK Major                 | Only if Is SMK = yes                                                         |
| 30  | Senior High Year Entered  |                                                                              |
| 31  | Senior High Status        | `enrolled`, `graduated`, `dropped`                                           |
| 32  | College Name              |                                                                              |
| 33  | Faculty                   |                                                                              |
| 34  | Study Program             |                                                                              |
| 35  | College Year Entered      |                                                                              |
| 36  | Semester                  |                                                                              |
| 37  | College Status            | `enrolled`, `leave`, `graduated`, `dropped`                                  |
| 38  | Employment Status         | `working`, `open_to_work`, `not_working`                                     |
| 39  | Employment Type           | `full_time`, `freelance`, `part_time`, `contract`, `volunteer`, `internship` |
| 40  | Job Title                 |                                                                              |
| 41  | Job Address               |                                                                              |
| 42  | Marriage Status           | `ready_to_marry`, `not_ready`, `open_to_guidance`                            |
| 43  | Candidate Criteria        |                                                                              |
| 44  | Target Marriage Age       | Integer, 15–80                                                               |

---

## 7. Backend Components

| Type            | File                                                                             |
| --------------- | -------------------------------------------------------------------------------- |
| View Controller | `app/Http/Controllers/Main/UserManagement/User/ViewUsersController.php`          |
| Store Action    | `app/Http/Controllers/Main/UserManagement/User/ActionStoreUsersController.php`   |
| Update Action   | `app/Http/Controllers/Main/UserManagement/User/ActionUpdateUsersController.php`  |
| Destroy Action  | `app/Http/Controllers/Main/UserManagement/User/ActionDestroyUsersController.php` |
| Import Action   | `app/Http/Controllers/Main/UserManagement/User/ActionImportUsersController.php`  |
| Store Request   | `app/Http/Requests/Master/StoreUserRequest.php`                                  |
| Update Request  | `app/Http/Requests/Master/UpdateUserRequest.php`                                 |
| API Resource    | `app/Http/Resources/UserResource.php`                                            |
| Model           | `app/Models/User.php`                                                            |
| Query Scope     | `app/Scope/UserScope.php`                                                        |

---

## 8. Frontend Pages

| Vue Page                                                 | Route                               |
| -------------------------------------------------------- | ----------------------------------- |
| `resources/js/pages/Main/UserManagement/User/Index.vue`  | `GET /master-data/user`             |
| `resources/js/pages/Main/UserManagement/User/Create.vue` | `GET /master-data/user/create`      |
| `resources/js/pages/Main/UserManagement/User/Edit.vue`   | `GET /master-data/user/{user}/edit` |
| `resources/js/pages/Main/UserManagement/User/Show.vue`   | `GET /master-data/user/{user}`      |

**Index props**: `users` (paginated `UserResource` collection), `can` `{create, edit, delete, detail}`

**Create props**: `userCategories`, `groups [{id, village_id, name}]`, `villages [{id, region_id, name}]`, `regions [{id, name}]`

**Edit props**: `user` (`UserResource`), `userCategories`, `regions`, `villages`, `groups`

**Show props**: `user` (`UserResource` with all relations), `userCategories`, `can` `{edit, data}`
