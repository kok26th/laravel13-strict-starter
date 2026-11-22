---
paths:
  - resources/js/**
---
# Frontend React 19, Inertia, and TypeScript Conventions

- Strict TypeScript is mandatory (`strict: true`, `noImplicitAny: true`, `noFallthroughCasesInSwitch: true`, `noImplicitOverride: true`). Never use `any` or `@ts-ignore`.
- Use generated Laravel Wayfinder route/action helpers instead of hardcoded URL strings.
- Reuse existing shadcn/ui primitives under `resources/js/components/ui/` and shared layouts under `resources/js/layouts/` before building custom UI components.
- Keep page components in `resources/js/pages/` focused on Inertia props, layout composition, and form submission; extract reusable domain widgets into `resources/js/components/`.
- Keep TypeScript domain types in `resources/js/types/` strictly synchronized with backend Inertia shared props, Resources, and Enums.
- Run `npm run check` (`tsc --noEmit`, Vite+ `vp check`, and `vp build`) after every frontend change.
