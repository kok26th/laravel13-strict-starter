---
name: create-laravel-feature
description: End-to-end strict Laravel 13 + React 19 + Inertia feature implementation runbook following Action-Based Clean Laravel architecture and Maximum Strictness quality gates. Activate whenever building a new domain feature, CRUD module, or workflow in this repository.
---

# Create Laravel Feature (Strict Runbook)

Follow these steps in exact order when adding any new feature to this project. Never skip a layer or bypass a quality gate.

## Step 1: Read Relevant Rules
1. Open `.ai/rules/index.md` and read every rule file matching the paths you will touch.
2. Inspect sibling files in `app/Actions/Settings/`, `app/Data/Settings/`, `app/Http/Controllers/Settings/`, `app/Policies/`, and `app/Enums/` to match exact conventions.

## Step 2: Data Layer (Migration, Enum, Model, Factory)
1. Create a reversible migration in `database/migrations/` (compatible with SQLite and PostgreSQL/MySQL; index foreign keys and filter columns).
2. Add any status/type/role enums as Backed Enums in `app/Enums/`.
3. Create or update the Eloquent Model in `app/Models/` using:
   - `declare(strict_types=1);`
   - Laravel 13 PHP attributes (`#[Fillable([...])]`, `#[Hidden([...])]`) — never make privileged columns mass-assignable.
   - `casts(): array` using `immutable_datetime` and Backed Enum classes.
   - Explicit relationship return types (`BelongsTo`, `HasMany`, etc.).
4. Create a Factory in `database/factories/` with clean domain state helpers.

## Step 3: Authorization Policy
1. Create a `final readonly class <Model>Policy` in `app/Policies/`.
2. Define explicit `viewAny`, `view`, `create`, `update`, `delete` rules using `UserRole` helpers and ownership checks.

## Step 4: Validation & DTO Layer
1. Create a `final readonly class <ActionName>Data` DTO in `app/Data/<Domain>/`.
2. Create a `final class <RequestName>Request extends FormRequest` in `app/Http/Requests/<Domain>/` with:
   - `authorize(): bool`
   - `rules(): array`
   - `toData(): <ActionName>Data`

## Step 5: Business Logic (Action Layer)
1. Create a `final readonly class <Verb><Entity>Action` in `app/Actions/<Domain>/` with a single public `handle(...)` method.
2. Wrap write operations in `DB::transaction(...)` and always use `Model::query()->...` (no magic static Eloquent calls).

## Step 6: Thin Controller & Named Routes
1. Create a `final class <Entity>Controller extends Controller` in `app/Http/Controllers/`.
2. Keep controllers thin: check `$user = $request->user(); if (! $user instanceof User) { abort(401); }`, call `Gate::authorize(...)`, delegate to the Action with `$request->toData()`, flash feedback with `Inertia::flash(...)`, and return `Inertia::render(...)` or `to_route(...)`.
3. Register named routes in `routes/web.php` (or a domain route file) with appropriate middleware.
4. Regenerate Wayfinder bindings:
   ```bash
   php artisan wayfinder:generate --with-form --no-interaction
   ```

## Step 7: Frontend UI (React 19 + Inertia + TypeScript)
1. Add or update shared domain types in `resources/js/types/`.
2. Build Inertia page components in `resources/js/pages/<domain>/` using Wayfinder helpers, shadcn/ui components (`resources/js/components/ui/`), and Tailwind CSS v4.

## Step 8: Pest Tests (Unit + Feature)
1. Write Unit tests in `tests/Unit/` for Enums and Policies.
2. Write Feature tests in `tests/Feature/` covering:
   - Happy path (rendering & mutations + database assertions)
   - Validation error paths
   - Authorization denial (guest & unauthorized user/role)

## Step 9: Mandatory Quality Gates (Definition of Done)
Run BOTH verification suites and ensure **0 errors and 0 warnings** before concluding:
```bash
composer check
npm run check
```
If Pint or Vite+ flags formatting, run `composer fix` / `npm run check:fix` and re-run both `composer check` and `npm run check`.
