---
paths:
  - tests/**
---
# Testing and Architecture Enforcement Conventions

- Every PHP test file MUST start with `declare(strict_types=1);`.
- Write all new tests in Pest syntax (`it('...', function (): void { ... })`).
- Feature tests in `tests/Feature/` automatically extend `Tests\TestCase` and use `RefreshDatabase` (configured in `tests/Pest.php`).
- Every feature MUST test: (1) happy path, (2) validation failures, and (3) authorization/policy denial (unauthenticated & unauthorized roles).
- Never weaken or remove rules in `tests/Arch/ArchTest.php` to work around a failure — fix the application code instead.
- External HTTP calls are blocked globally by `Http::preventStrayRequests()` in `Tests\TestCase`; always fake outbound HTTP calls with `Http::fake()`.
