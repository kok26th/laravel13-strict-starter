---
paths:
  - app/Models/**
  - app/Enums/**
  - database/**
---
# Models, Enums, and Migrations Conventions

- Every PHP file MUST start with `declare(strict_types=1);`.
- Models in `App\Models` MUST use Laravel 13 PHP attributes (`#[Fillable([...])]`, `#[Hidden([...])]`) and `protected function casts(): array` with `immutable_datetime` for dates and Backed Enum classes for status/role columns.
- Never put privileged columns (such as `role`, `is_admin`, `email_verified_at`) in `#[Fillable]`.
- Always use explicit `Model::query()->...` instead of magic static calls (`Model::where()`, `Model::create()`) to satisfy Rector & Larastan Level 8.
- Enums in `App\Enums` MUST be backed enums (`string` or `int`) with explicit helper methods (e.g., `label()`).
- Migrations MUST be reversible (`up()` and `down()`), index foreign keys and frequently filtered columns, and stay portable between SQLite (dev/test) and PostgreSQL/MySQL (production).
- Every model MUST have a matching Factory in `database/factories/` with helpful domain states (e.g. `->admin()`, `->unverified()`).
