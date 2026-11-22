# Backend Rules (`app/`)

All PHP code in `app/` is enforced by Maximum Strictness quality gates (`composer check`):

1. **Strict Types Everywhere:** Every file MUST begin with `declare(strict_types=1);`.
2. **Action-Based Clean Laravel Architecture:**
   - `app/Http/Controllers/`: `final class`, thin, zero direct `DB::` facade usage, delegate mutations to `App\Actions`.
   - `app/Http/Requests/`: `final class`, extend `FormRequest`, implement `authorize()`, `rules()`, and `toData()`.
   - `app/Data/`: `final readonly class` DTOs with strictly typed constructor properties.
   - `app/Actions/`: `final readonly class` with a single `handle(...)` method (except `App\Actions\Fortify` contract implementations).
   - `app/Enums/`: PHP Backed Enums (`string`/`int`).
   - `app/Policies/`: `final readonly class` ending in `Policy`.
   - `app/Models/`: Laravel 13 PHP Attributes (`#[Fillable]`, `#[Hidden]`), `immutable_datetime` casts, no magic static query calls (`Model::query()->...`).
3. **Runtime Safety:** `Model::shouldBeStrict()` (non-production) and `CarbonImmutable` are active globally via `AppServiceProvider`. Always eager-load relationships and never rely on mutable `Carbon`.
4. **Static Analysis & Security:** Must pass Larastan Level 8 with 0 errors (no `@phpstan-ignore`, no `assert()`, no `env()` outside `config/`, no `dd()`/`dump()`).
