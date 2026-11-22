---
paths:
  - app/Http/Controllers/**
  - app/Http/Requests/**
  - routes/**
---
# Controllers, Requests, and Routing Conventions

- Every PHP file MUST start with `declare(strict_types=1);`.
- Controllers MUST be `final class`, extend `App\Http\Controllers\Controller`, and end with `Controller`.
- Controllers MUST stay thin: validate via a dedicated `FormRequest`, authorize via `Gate::authorize(...)` or `FormRequest::authorize()`, convert input with `$request->toData()`, delegate business logic to a single-purpose Action in `App\Actions`, and return an Inertia `Response`, `RedirectResponse`, or `JsonResponse`.
- Controllers MUST NEVER import or call `Illuminate\Support\Facades\DB` directly, and MUST NEVER use `assert()` (blocked by Pest security preset). Guard authenticated users with `if (! $user instanceof User) { abort(401); }`.
- Every `FormRequest` MUST be `final class`, declare `authorize(): bool`, type-hint `rules(): array`, and expose a `toData()` method returning a `final readonly` DTO from `App\Data` for write operations.
- Name every route explicitly and regenerate Wayfinder definitions when adding or changing routes (`php artisan wayfinder:generate --with-form --no-interaction`).
