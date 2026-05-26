# Attendance — Spec

## 1. Overview

Manages "Attendance Sessions" where users check in by scanning their QR code. This module decouples the scanner from the `scheduling` module. Admins "open" a schedule, which snapshots the schedule data and pre-assigns eligible users based on geographic and category scopes. The scanner then updates their status to `early`, `on-time`, or `late`.

---

## 2. Permissions Required

| Operation      | Permission String   |
| -------------- | ------------------- |
| View list      | `attendance:view`   |
| View detail    | `attendance:detail` |
| Create session | `attendance:create` |
| Edit session   | `attendance:edit`   |
| Delete session | `attendance:delete` |
| Scan QR Code   | `attendance:scan`   |
| View dashboard | `attendance.dashboard:view` |

---

## 3. Routes

Prefix: `/attendance`, name prefix: `attendance.`
Middleware: `auth`, `verified`

| Method | URI                             | Route Name              | Controller                        |
| ------ | ------------------------------- | ----------------------- | --------------------------------- |
| GET    | `/attendance`                   | `attendance.index`      | `ViewAttendanceController@index`  |
| GET    | `/attendance/create`            | `attendance.create`     | `ViewAttendanceController@create` |
| POST   | `/attendance`                   | `attendance.store`      | `ActionStoreAttendanceController` |
| GET    | `/attendance/{attendance}/scan` | `attendance.scan`       | `ViewAttendanceScannerController` |
| POST   | `/attendance/{attendance}/scan` | `attendance.scan.store` | `ActionScanAttendanceController`  |
| GET    | `/attendance/{attendance}`      | `attendance.show`       | `ViewAttendanceController@show`   |
| GET    | `/attendance/dashboard`         | `attendance.dashboard.index`| `ViewAttendanceDashboardController@index` |

---

## 4. Data Model

### Table: `attendances`
| Column              | Type        | Description                                                 |
| ------------------- | ----------- | ----------------------------------------------------------- |
| `id`                | bigInt      | PK                                                          |
| `schedule_id`       | foreignId   | Unique FK to schedules                                      |
| `schedule_snapshot` | jsonb       | Snapshot of schedule data (name, date, clock_in, clock_out) |
| `date`              | date        | Date the session was created                                |
| `created_at`        | timestampTz |                                                             |
| `updated_at`        | timestampTz |                                                             |

### Table: `attendance_users`
| Column          | Type        | Description                           |
| --------------- | ----------- | ------------------------------------- |
| `id`            | bigInt      | PK                                    |
| `attendance_id` | foreignId   | FK to attendances                     |
| `user_id`       | foreignId   | FK to users                           |
| `status`        | string      | `pending`, `early`, `on-time`, `late` |
| `attended_at`   | timestampTz | Time the user scanned their QR code   |
| `created_at`    | timestampTz |                                       |
| `updated_at`    | timestampTz |                                       |

---

## 5. Key Logic

*   **Creation**: When an attendance session is created, the system fetches all users from `User::withoutGlobalScopes()` that match the schedule's `manageable_id/type` and `user_categories`. They are bulk inserted into `attendance_users` with status `pending`.
*   **Scanning**: Upon QR scan, the UUID is verified against `attendance_users`. If valid and not already scanned, `now()` is compared against the snapshot's `clock_in` minute to determine the `early`/`on-time`/`late` status.
*   **Dashboard**: The `AttendanceDashboardService` aggregations filter `attendance_users` by linking back to `attendances` and `schedules` mapped to the current Admin's assigned geo-scope. This provides real-time hierarchical visibility into member presence.
