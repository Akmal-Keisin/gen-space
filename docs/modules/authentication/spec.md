# Authentication — Spec

## 1. Overview

Standard Laravel authentication for the **admin guard**. All routes use the `auth` middleware (resolving against the `admin` guard). Covers login, registration, email verification, password reset, and confirm-password flows.

> The `web` guard (for `User` model) is reserved for a future user-facing mobile app or platform and is **not** active in this application.

---

## 2. Routes

All routes are defined in `routes/auth.php`.

### Guest-only routes (middleware: `guest`)

| Method | URI                       | Route Name         | Controller                                     | Description           |
| ------ | ------------------------- | ------------------ | ---------------------------------------------- | --------------------- |
| GET    | `/register`               | `register`         | `ViewAuthController@register`                  | Registration form     |
| POST   | `/register`               | —                  | `ActionRegisterController`                     | Process registration  |
| GET    | `/login`                  | `login`            | `ViewAuthController@login`                     | Login form            |
| POST   | `/login`                  | —                  | `ActionLoginController`                        | Process login         |
| GET    | `/forgot-password`        | `password.request` | `ViewAuthController@forgotPassword`            | Forgot password form  |
| POST   | `/forgot-password`        | `password.email`   | `ActionSendPasswordResetLinkController`        | Send reset link email |
| GET    | `/reset-password/{token}` | `password.reset`   | `ViewAuthController@resetPassword`             | Reset password form   |
| POST   | `/reset-password`         | `password.store`   | `ActionUpdatePasswordWithResetTokenController` | Apply new password    |

### Authenticated routes (middleware: `auth`)

| Method | URI                                | Route Name            | Controller                                          | Description                     |
| ------ | ---------------------------------- | --------------------- | --------------------------------------------------- | ------------------------------- |
| GET    | `/verify-email`                    | `verification.notice` | `ViewAuthController@verifyEmailPrompt`              | Email verify prompt             |
| GET    | `/verify-email/{id}/{hash}`        | `verification.verify` | `ActionVerifyEmailController`                       | Process email verification link |
| POST   | `/email/verification-notification` | `verification.send`   | `ActionSendEmailVerificationNotificationController` | Resend verification email       |
| GET    | `/confirm-password`                | `password.confirm`    | `ViewAuthController@confirmPassword`                | Confirm password prompt         |
| POST   | `/confirm-password`                | —                     | `ActionConfirmPasswordController`                   | Verify current password         |
| POST   | `/logout`                          | `logout`              | `ActionLogoutController`                            | Logout                          |

---

## 3. Backend Components

| Type                       | File                                                                              |
| -------------------------- | --------------------------------------------------------------------------------- |
| View Controller            | `app/Http/Controllers/Auth/ViewAuthController.php`                                |
| Login Action               | `app/Http/Controllers/Auth/ActionLoginController.php`                             |
| Logout Action              | `app/Http/Controllers/Auth/ActionLogoutController.php`                            |
| Register Action            | `app/Http/Controllers/Auth/ActionRegisterController.php`                          |
| Verify Email Action        | `app/Http/Controllers/Auth/ActionVerifyEmailController.php`                       |
| Resend Verification Action | `app/Http/Controllers/Auth/ActionSendEmailVerificationNotificationController.php` |
| Forgot Password Action     | `app/Http/Controllers/Auth/ActionSendPasswordResetLinkController.php`             |
| Reset Password Action      | `app/Http/Controllers/Auth/ActionUpdatePasswordWithResetTokenController.php`      |
| Confirm Password Action    | `app/Http/Controllers/Auth/ActionConfirmPasswordController.php`                   |

---

## 4. Frontend Pages

| Vue Page                                      | Route                         | Description         |
| --------------------------------------------- | ----------------------------- | ------------------- |
| `resources/js/pages/auth/Login.vue`           | `GET /login`                  | Login form          |
| `resources/js/pages/auth/Register.vue`        | `GET /register`               | Registration form   |
| `resources/js/pages/auth/ForgotPassword.vue`  | `GET /forgot-password`        | Request reset link  |
| `resources/js/pages/auth/ResetPassword.vue`   | `GET /reset-password/{token}` | Set new password    |
| `resources/js/pages/auth/VerifyEmail.vue`     | `GET /verify-email`           | Verification notice |
| `resources/js/pages/auth/ConfirmPassword.vue` | `GET /confirm-password`       | Confirm password    |

---

## 5. Business Rules

- Registration creates an admin account (admin guard). Requires `name`, `username`, `password`.
- Login uses `username` + `password` credentials against the `admins` table.
- Email verification is optional but the `verified` middleware on master-data and scheduling routes enforces it.
- The `throttle:6,1` middleware applies on verify and resend routes (6 attempts per minute).
- The `signed` middleware validates email verification link integrity.
