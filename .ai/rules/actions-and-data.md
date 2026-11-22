---
paths:
  - app/Actions/**
  - app/Data/**
  - app/Policies/**
---
# Actions, DTOs, and Policies Conventions

- Every PHP file MUST start with `declare(strict_types=1);`.
- Every Action in `App\Actions` MUST be a `final readonly class` with a single public `handle(...)` method (except Fortify contract implementations in `App\Actions\Fortify`).
- Wrap multi-step or critical database mutations in `DB::transaction(...)` inside the Action.
- Every DTO in `App\Data` MUST be a `final readonly class` using constructor property promotion with strict scalar, enum, CarbonImmutable, or nested DTO types. Never pass untyped `array` bags across controller-to-action boundaries.
- Every Policy in `App\Policies` MUST be a `final readonly class` ending in `Policy`, using `UserRole` enum helpers (e.g. `$user->isAdmin()`) and model ownership checks (`$user->is(...)`).
