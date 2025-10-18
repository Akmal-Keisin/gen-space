- [NS Project Module Requirements - Master Data](#ns-project-module-requirements---master-data)
  - [Overview](#overview)
  - [Module: Master Province](#module-master-province)
    - [UI: List View](#ui-list-view)
  - [Module: Master Regency](#module-master-regency)
    - [UI: List View](#ui-list-view-1)
  - [Module: Master Region](#module-master-region)
    - [UI: List View](#ui-list-view-2)
    - [UI: Create View](#ui-create-view)
    - [UI: Edit View](#ui-edit-view)
  - [Module: Master Village](#module-master-village)
    - [UI: List View](#ui-list-view-3)
    - [UI: Create View](#ui-create-view-1)
    - [UI: Edit View](#ui-edit-view-1)
  - [Module: Master Group](#module-master-group)
    - [UI: List View](#ui-list-view-4)
    - [UI: Create View](#ui-create-view-2)
    - [UI: Edit View](#ui-edit-view-2)

# NS Project Module Requirements - Master Data

## Overview
This document defines feature requirements for the Master Data modules. Each module includes purpose, data source, UI requirements, and basic acceptance criteria. The master data is seeded (code-driven), not user-entered.

Scope in this version:
- Master Province
- Master Regency
- Master Region
- Master Village
- Master Group

Notes:
- Database schema is in `database/database_structure.md` and is the source of truth for fields and relations.
- All master tables use timezone-aware timestamps and soft deletes.
- Access control and CRUD beyond listing are out of scope in this iteration; listing and navigation are prioritized.

---

## Module: Master Province

Purpose
- Browse Indonesian provinces seeded by code.

Navigation & Route
- No dedicated province route in this iteration; provinces appear in filters/selects of other modules.

Data Source
- Table: `provinces`
- Relations: N/A
- Fields used: `id`, `province`

Permissions
- View provinces used in filters/selects: governed by the parent module’s view permission (e.g., `master-data.region:view`, `master-data.village:view`, `master-data.group:view`).

### UI: List View

View Action
Navigation & Route (GET)
- N/A (used within other modules' forms/filters)

Columns:
- Province Name → from `provinces.province`

Filtering/Sorting
- Sort by `province` ascending.

Permission
- Requires the parent module view permission where this select/filter is rendered (e.g., `master-data.region:view`).

Acceptance Criteria
- Provinces list is populated from seed data.
- Province names render correctly and are searchable/selectable where used.

---

## Module: Master Regency

Purpose
- Browse regencies (Kabupaten/Kota) and their parent province.

Navigation & Route
- Path: `/master-data/region` (uses the Regions index page; regencies appear as a filter level)
- Named route: `master-data.region.index`

Data Source
- Table: `regencies`
- Relations: `regencies.province_id` → `provinces.id` (cascade on delete)
- Fields used: `id`, `regency`, `type` (enum: `Kota`, `Kabupaten`), `province_id`

Permissions
- Viewing regency data in the Regions UI is governed by `master-data.region:view`.

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/master-data/region`
- Named route: `master-data.region.index`

Columns:
- Province Name → join `provinces.province`
- Regency Name → display `type + ' ' + regency` (capitalize words)

Filtering/Sorting
- Filter by Province.
- Sort by Province, then Regency Name.

Permission
- Requires `master-data.region:view`.

Acceptance Criteria
- Regency rows display with correct parent Province.
- Regency Name is correctly composed (e.g., "Kota Makassar", "Kabupaten Bandung").

---

## Module: Master Region

Purpose
- Browse sub-regency administrative regions and their parent regency/province.

Navigation & Route
- Path: `/master-data/region`
- Named route: `master-data.region.index`

Data Source
- Table: `regions`
- Relations: `regions.regency_id` → `regencies.id` → `provinces.id`
- Fields used: `id`, `name`, `regency_id`

Permissions
- View (index): `master-data.region:view`
- Create (GET create view and POST store): `master-data.region:create`  ← same permission for both, as view pairs with one action
- Edit (GET edit view and PUT/PATCH update): `master-data.region:edit`  ← same permission for both
- Delete (row action in list): `master-data.region:delete`

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/master-data/region`
- Named route: `master-data.region.index`

Columns:
- Province Name → join `provinces.province`
- Regency Name → display `type + ' ' + regency`
- Region Name → `regions.name`

Row Actions (per-item)
- Edit → navigates to `master-data/region/{id}/edit`. Requires `master-data.region:edit`.
- Delete (button in row) → opens confirm dialog; on confirm sends DELETE to `master-data/region/{id}`. Requires `master-data.region:delete`.
  - Soft delete; show success toast on completion.
  - If Region has Villages, warn clearly before confirming.

Filtering/Sorting
- Filters: Province, Regency.
- Sort by Province, Regency, Region Name.

### UI: Create View

View Action
Navigation & Route (GET)
- Path: `master-data/region/create`
- Named route: `master-data.region.create`
Permission
- Requires `master-data.region:create`.

Form fields:
- Province (select, required)
- Regency (select, required; options filtered by selected Province)
- Region Name (text, required, max 255)

Client Side Validation:
- `province_id` required, exists in `provinces`.
- `regency_id` required, exists in `regencies`, belongs to selected Province.
- `name` required, string, max 255, unique within the selected `regency_id` (case-insensitive).

UX:
- Province selection resets Regency options.
- Show inline errors and a success toast after save.

Store Action
Navigation & Route (POST)
- Path: `master-data/region`
- Named route: `master-data.region.store`
Permission
- Requires `master-data.region:create` (same as Create view).

Server Side Validation:
- `province_id` required, exists in `provinces`.
- `regency_id` required, exists in `regencies`, belongs to selected Province.
- `name` required, string, max 255, unique within the selected `regency_id` (case-insensitive).

Controller Action
- store new region into regions table with validated data
- return redirect to UI: List View with success message.

### UI: Edit View

View Action
Navigation & Route (GET)
- Path: `master-data/region/{id}/edit`
- Named route: `master-data.region.edit`
Permission
- Requires `master-data.region:edit`.

Update Action
Navigation & Route (PUT/PATCH)
- Path: `master-data/region/{id}`
- Named route: `master-data.region.update`
Permission
- Requires `master-data.region:edit` (same as Edit view).

---

## Module: Master Village

Purpose
- Browse villages and their parent region/regency/province hierarchy.

Navigation & Route
- Path: `/master-data/village`
- Named route: `master-data.village.index`

Data Source
- Table: `villages`
- Relations: `villages.region_id` → `regions.id` → `regencies.id` → `provinces.id`
- Fields used: `id`, `name`, `region_id`

Permissions
- View (index): `master-data.village:view`
- Create (GET create view and POST store): `master-data.village:create`
- Edit (GET edit view and PUT/PATCH update): `master-data.village:edit`
- Delete (row action in list): `master-data.village:delete`

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/master-data/village`
- Named route: `master-data.village.index`

Columns:
- Province Name → join `provinces.province`
- Regency Name → `type + ' ' + regency`
- Region Name → `regions.name`
- Village Name → `villages.name`

Row Actions (per-item)
- Edit → navigates to `master-data/village/{id}/edit`. Requires `master-data.village:edit`.
- Delete (button in row) → opens confirm dialog; on confirm sends DELETE to `master-data/village/{id}`. Requires `master-data.village:delete`.
  - Soft delete; show success toast on completion.
  - If Village has Groups, warn clearly before confirming.

Filtering/Sorting
- Filters: Province, Regency, Region.
- Sort by Province, Regency, Region, Village Name.

Acceptance Criteria
- Village list displays full hierarchy accurately.
- Filters narrow results properly.

### UI: Create View

View Action
Navigation & Route (GET)
- Path: `master-data/village/create`
- Named route: `master-data.village.create`
Permission
- Requires `master-data.village:create`.

Form fields:
- Province (select, required)
- Regency (select, required; filtered by Province)
- Region (select, required; filtered by Regency)
- Village Name (text, required, max 255)

Client Side Validation:
- `province_id` required, exists in `provinces`.
- `regency_id` required, exists in `regencies`, belongs to selected Province.
- `region_id` required, exists in `regions`, belongs to selected Regency.
- `name` required, string, max 255, unique within the selected `region_id` (case-insensitive).

UX:
- Province selection resets Regency options; Regency selection resets Region options.
- Show inline errors and a success toast after save.

Store Action
Navigation & Route (POST)
- Path: `master-data/village`
- Named route: `master-data.village.store`
Permission
- Requires `master-data.village:create` (same as Create view).

Server Side Validation:
- `province_id` required, exists in `provinces`.
- `regency_id` required, exists in `regencies`, belongs to selected Province.
- `region_id` required, exists in `regions`, belongs to selected Regency.
- `name` required, string, max 255, unique within the selected `region_id` (case-insensitive).

Controller Action
- Store new village into `villages` table with validated data.
- Return redirect to UI: List View with success message.

### UI: Edit View

View Action
Navigation & Route (GET)
- Path: `master-data/village/{id}/edit`
- Named route: `master-data.village.edit`
Permission
- Requires `master-data.village:edit`.

Update Action
Navigation & Route (PUT/PATCH)
- Path: `master-data/village/{id}`
- Named route: `master-data.village.update`
Permission
- Requires `master-data.village:edit` (same as Edit view).

Delete is handled via the List View row action.

---

## Module: Master Group

Purpose
- Browse groups attached to villages, with full location context.

Navigation & Route
- Path: `/master-data/group`
- Named route: `master-data.group.index`

Data Source
- Table: `groups`
- Relations: `groups.village_id` → `villages.id` → `regions.id` → `regencies.id` → `provinces.id`
- Fields used: `id`, `name`, `village_id`

Permissions
- View (index): `master-data.group:view`
- Create (GET create view and POST store): `master-data.group:create`
- Edit (GET edit view and PUT/PATCH update): `master-data.group:edit`
- Delete (row action in list): `master-data.group:delete`

### UI: List View

View Action
Navigation & Route (GET)
- Path: `/master-data/group`
- Named route: `master-data.group.index`

Columns:
- Province Name → join `provinces.province`
- Regency Name → `type + ' ' + regency`
- Region Name → `regions.name`
- Village Name → `villages.name`
- Group Name → `groups.name`

Row Actions (per-item)
- Edit → navigates to `master-data/group/{id}/edit`. Requires `master-data.group:edit`.
- Delete (button in row) → opens confirm dialog; on confirm sends DELETE to `master-data/group/{id}`. Requires `master-data.group:delete`.
  - Soft delete; show success toast on completion.

Filtering/Sorting
- Filters: Province, Regency, Region, Village.
- Sort by Province, Regency, Region, Village, Group Name.

Acceptance Criteria
- Group list renders with correct hierarchy context.
- Filters constrain results down the hierarchy.

### UI: Create View

View Action
Navigation & Route (GET)
- Path: `master-data/group/create`
- Named route: `master-data.group.create`
Permission
- Requires `master-data.group:create`.

Form fields:
- Province (select, required)
- Regency (select, required; filtered by Province)
- Region (select, required; filtered by Regency)
- Village (select, required; filtered by Region)
- Group Name (text, required, max 255)

Client Side Validation:
- Each selected parent must exist and belong in the selected chain (Province → Regency → Region → Village).
- `name` required, string, max 255, unique within the selected `village_id` (case-insensitive).

UX:
- Province selection resets Regency options; Regency resets Region; Region resets Village options.
- Show inline errors and a success toast after save.

Store Action
Navigation & Route (POST)
- Path: `master-data/group`
- Named route: `master-data.group.store`
Permission
- Requires `master-data.group:create` (same as Create view).

Server Side Validation:
- Each selected parent must exist and belong in the selected chain (Province → Regency → Region → Village).
- `name` required, string, max 255, unique within the selected `village_id` (case-insensitive).

Controller Action
- Store new group into `groups` table with validated data.
- Return redirect to UI: List View with success message.

### UI: Edit View

View Action
Navigation & Route (GET)
- Path: `master-data/group/{id}/edit`
- Named route: `master-data.group.edit`
Permission
- Requires `master-data.group:edit`.

Update Action
Navigation & Route (PUT/PATCH)
- Path: `master-data/group/{id}`
- Named route: `master-data.group.update`
Permission
- Requires `master-data.group:edit` (same as Edit view).

Delete is handled via the List View row action.

---
