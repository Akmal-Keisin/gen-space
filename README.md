# Gen Space - Generus Management System

A Laravel-based community and organization management system with comprehensive user profile tracking, including biographical, educational, occupational, and marital data.

## Tech Stack

- **Backend**: Laravel 13 (PHP 8.2+)
- **Frontend**: Vue 3 (Composition API), Inertia.js, TypeScript
- **Styling**: Tailwind CSS 4
- **Database**: PostgreSQL
- **Architecture**:
    - **Inertia.js**: Monolith approach with a decoupled Vue frontend.
    - **Spatie Laravel Permission**: Granular role and permission management.
    - **Laravel Resources**: Consistent data transformation for Inertia responses.
    - **Authentication Profiles**: Primary identifier for users is their phone number, while Admins use a designated username.

## Project Structure

- `app/Http/Controllers/`: Domain-organized controllers (`Auth`, `Main`, `Security`, `Settings`) along with root-level controllers like `ViewDashboardController.php`.
- `app/Http/Resources/`: Eloquent resources for consistent data transformation for Inertia responses.
- `app/Models/`: Core domain models including `User` (and associated `User*Data` models), `Admin`, `Village`, `Group`, `Region`, `Schedule`, `Attendance`, and `AttendanceUser`.
- `resources/js/pages/`: Inertia page components organized by domain.
- `resources/js/components/`: Reusable Vue components, including Shadcn-inspired UI elements in `ui/`.
- `lang/`: Localization dictionaries for English (`en`) and Indonesian (`id`).
- `database/migrations/`: Structured database schema reflecting the complex user data model.
- `routes/`: Web routes partitioned by domain (`auth.php`, `master-data.php`, `security.php`, `settings.php`, `scheduling.php`, `attendance.php`), along with `web.php` for root application routes and `console.php`. Note that `scheduling.php` includes both list and calendar view data endpoints.
- `docs/`: For the documentation of project, this will be updated when needed. Try to read from here first to get a big picture of the project and understand the context of the project faster. Do not read the code directly, as it is not well-organized and will be confusing.

## Key Commands

### Development
- `composer dev`: Starts the full development environment (server, queue, logs, and Vite) using `concurrently`.
- `npm run dev`: Starts the Vite development server.
- `php artisan serve`: Starts the Laravel development server.

### Testing & Quality
- `composer test`: Runs the PHPUnit test suite.
- `npm run lint`: Runs ESLint for frontend code.
- `npm run format`: Runs Prettier to format frontend resources.
- `php artisan pint`: Runs Laravel Pint for PHP code styling.

### Database
- `php artisan migrate`: Runs database migrations.
- `php artisan db:seed`: Seeds the database with initial/dummy data.

## Development Conventions

- **Authentication**: User authentication is strictly phone-number based (passwords default to a combination of name and phone digits if not provided during creation). Admin authentication uses a designated `username`.
- **State Management**: Uses Inertia's built-in state management; complex frontend state should prefer Vue Composables in `resources/js/composables/`.
- **Localization**: All user-facing strings must be localized using the `useTrans` composable on the frontend and standard Laravel `__()` on the backend. Supports English (`en`) and Indonesian (`id`).
- **Permissions**: Gate checks are consistently used in controllers and passed to Inertia pages via the `can` prop.
- **Polymorphism**: `Region`, `Village`, and `Group` models are used in polymorphic relations (e.g., `manageable` scope for `Admin`).
- **Data Sync**: When updating core `User` data (name, phone), ensure dependent models like `UserBioData` are kept in sync.
- **Commit Message**: Commit message should be separated in three section. ADD for new modules/feature to add and it's list items. UPDATE for any changes or removal from existing modules/feature. And FIX for any bug fixes. In top of everything, add FEAT: summary message, for the summary of the commit changes
