# <Stage Name> Development — Instructions

## Overview
Briefly summarize the scope and goals of this stage. Explain how it builds on prior stages and what modules or capabilities it introduces.

## Read Before You Build
List the requirement files to read before coding. Example:
- `requirements/<StageFolder>/module_requirements_<module1>.md`
- `requirements/<StageFolder>/module_requirements_<module2>.md`
- `requirements/frontend_development_instructions.md`
- `requirements/backend_development_instructions.md`

## Build Scope (Summary)
Bullet the modules/features included in this stage with one-line outcomes.

## Implementation Notes
- Naming and route/permission keys must follow the module requirement docs
- Use Inertia responses with Resources and Form Requests for validation
- Follow frontend layout patterns and component conventions

## Setup & Run (Quickstart)
Reference commands used frequently in this stage:
```bash
php artisan migrate
php artisan permissions:sync
# optionally: php artisan db:seed --class=DatabaseSeeder
```

## Acceptance (Done Criteria)
Define concise success criteria (routes work, UI flows, validation, toasts, etc.).

## Checklist
- [ ] Read all module requirement files listed above
- [ ] Align backend/frontend with the shared guides
- [ ] Update database_structure.md if schema changes
- [ ] Migrate and sync permissions
- [ ] Add/adjust tests where applicable
