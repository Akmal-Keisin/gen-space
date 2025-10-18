- [NS Project Frontend Development Guide](#ns-project-frontend-development-guide)
	- [Overview](#overview)
	- [Tech Stack](#tech-stack)
	- [Project Structure](#project-structure)
	- [UI Layout Patterns](#ui-layout-patterns)
		- [App Shell](#app-shell)
		- [List View](#list-view)
		- [Create/Edit View](#createedit-view)
		- [Details View](#details-view)
		- [Sub Modules Hub](#sub-modules-hub)
	- [Components & Styling](#components--styling)
		- [shadcn-vue usage](#shadcn-vue-usage)
		- [Tailwind conventions](#tailwind-conventions)
		- [Form Patterns](#form-patterns)
		- [Table Patterns](#table-patterns)
		- [Feedback & Toasters](#feedback--toasters)
	- [Routing & Navigation](#routing--navigation)
	- [Data Fetching & State](#data-fetching--state)
	- [Validation](#validation)
	- [Accessibility](#accessibility)
	- [Performance](#performance)
	- [Code Conventions](#code-conventions)
	- [Testing & QA](#testing--qa)

# NS Project Frontend Development Guide

## Overview
This guide defines simple, consistent frontend practices using Vue 3, Inertia.js, Tailwind CSS, and shadcn-vue. The goal is clean, useful UI with consistent spacing, components, and patterns—no fancy custom design.

## Tech Stack
- Vue 3 + `<script setup>`
- Inertia.js (Vue 3 adapter) with Laravel 12
- Tailwind CSS
- shadcn-vue components
- TypeScript in `resources/js` where possible

## Project Structure
Keep pages under `resources/js/Pages`, shared layout/components under `resources/js/Components` and `resources/js/Layouts`.

Suggested structure:
- `resources/js/Layouts/AppLayout.vue` — main shell (header, sidebar, content)
- `resources/js/Components/ui/*` — shadcn-vue component wrappers if customization needed
- `resources/js/Components/forms/*` — reusable form controls (selects, inputs, combo of label+control+error)
- `resources/js/Components/tables/*` — table, toolbar, filters, pagination
- `resources/js/Pages/MasterData/*` — master modules
- `resources/js/Pages/Settings/*` — roles/permissions/admin management
- `resources/js/Pages/Users/*` — user management (list/create/edit/details/sub-modules)

File naming:
- Pages: `Index.vue`, `Create.vue`, `Edit.vue`, `Show.vue`, `Manage<SubModule>.vue`
- Components: `PascalCase.vue`

## UI Layout Patterns

### App Shell
- Header with breadcrumb and page title
- Sidebar navigation grouped by modules (Master Data, Settings, Users)
- Content area with consistent container: `container mx-auto p-6` (or `px-6 py-4` for tighter pages)
- Use Tailwind spacing scale consistently (e.g., 4, 6, 8, 12)

### List View
Referenced by Master Data and Users: show filters, table, row actions.
- Toolbar: title, actions (Create), search, filters
- Table: sticky header, zebra rows optional, fixed action column
- Row actions: Edit, Delete; show Confirm modal before delete
- Empty state with helpful copy and Create button (if permitted)

### Create/Edit View
- Card with section header and form fields
- Primary Submit, secondary Cancel (router back)
- Inline errors per field; toast on success
- For dependent selects (Province → Regency → Region → Village): reset downstream values on change

### Details View
For Users: consolidate base info and optional sections.
- Header: name, phone, group
- Sections: Bio, Foreigner (origin), Education (Elementary/Junior/Senior/College), Job, Marriage
- Show “-” if not provided; show Manage buttons if user can edit

### Sub Modules Hub
Accessible from User Edit page and as its own route.
- Grid or list of sub modules, each item shows: name, status (Has/None), Manage button
- Manage navigates to create-or-edit page of the sub module

## Components & Styling

### shadcn-vue usage
- Prefer shadcn-vue primitives for consistency: Button, Card, Input, Label, Select, Textarea, Dialog, Dropdown, Toast, Tabs, Badge, Avatar, DataTable (or Table)
- Wrap only when behavior is repeated (e.g., `FormField.vue` that binds label, control, error)
- Do not fork styles; rely on Tailwind utility classes and shadcn tokens

### Tailwind conventions
- Spacing: default outer padding `p-6`, section spacing `space-y-6`, inside forms `space-y-4`
- Typography: use `text-base`, `text-sm` for meta, `font-medium` for labels
- Colors: rely on shadcn defaults; avoid custom palettes unless necessary
- Layout: use `grid grid-cols-12 gap-6` for forms; inputs typically `col-span-12 md:col-span-6`

### Form Patterns
- Use `FormField` wrapper: label, control, description/help, error slot
- Inputs: `Input`, `Textarea`, `Select`, `Switch` for boolean, `Checkbox` for multi-select
- Date: use a date picker from shadcn-vue if available; else native input[type=date]
- Image upload: use `FileInput` and preview avatar for profile photo
- Actions: primary Button (solid), secondary Button (outline) for cancel

### Table Patterns
- Use shadcn `Table` with `TableHeader`, `TableBody`, `TableRow`, `TableCell`
- Toolbar above table: Search input and select filters
- Pagination at bottom; show page size select if needed
- Row actions in the last column; use `DropdownMenu` for compact action sets

### Feedback & Toasters
- Use shadcn `Toast` for success/error after actions
- Use `Dialog` for delete confirmation; require explicit confirm

## Routing & Navigation
- Inertia `<Link>` for navigation; use named Laravel routes via Ziggy if available
- Keep route names aligned with requirements:
	- Users: `master-data.users.*` (index, create, store, edit, update, show)
	- Sub Modules hub: `master-data.users.data`
	- Sub Modules manage: `master-data.users.data.<key>.*`
- Back links: always provide a clear back to the previous page or index

## Data Fetching & State
- Server renders data via Inertia responses from controllers
- Use props typing with TypeScript interfaces
- For filters/search/sort, push query params via Inertia visits; debounce search input
- Eager load related data to avoid N+1 (handled backend)

## Validation
- Client: basic required/format checks to guide user
- Server: source of truth; display server errors under fields via `FormField` error slot
- Unique per sub module: one record per user; backend enforces; UI shows create vs edit accordingly

## Accessibility
- Associate labels to inputs; ensure focus states visible
- Provide keyboard navigation for dialogs/menus
- Use aria roles on dialogs, toasts if not handled by shadcn

## Performance
- Use pagination for lists
- Avoid rendering heavy components offscreen; lazy mount dialogs/modals
- Use minimal reactive state; compute derived values

## Code Conventions
- `<script setup lang="ts">` with defineProps/defineEmits
- Use composables for shared logic: `useToast`, `useConfirm`, `useFilters`
- Component props typed; emit events instead of direct mutations
- Keep components small, single-responsibility; promote reuse across modules

## Testing & QA
- Snapshot key pages (list, edit, details) visually during QA
- Verify spacing consistency (padding/margin and gap scales)
- Validate forms: required fields, cascaded selects reset, toasts appear on success

