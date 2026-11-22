# Frontend Rules (`resources/js/`)

All frontend code is built with **React 19 + Inertia.js v3 + TypeScript (Strict) + Tailwind CSS v4 + shadcn/ui + Vite+**:

1. **Zero `any` & Strict TypeScript:** All props, forms, callbacks, and shared Inertia types in `resources/js/types/` must be explicitly typed and pass `npm run types:check`.
2. **Wayfinder First:** Use generated Wayfinder routes/actions (`resources/js/actions/`, `resources/js/routes/`) instead of hand-written URL strings.
3. **UI Consistency:** Compose UI from `resources/js/components/ui/` (shadcn/ui) and `resources/js/layouts/`. Do not edit generated `ui/` primitives unless required.
4. **Formatting & Linting:** Vite+ (`vp check`) enforces type-aware Oxlint (with `denyWarnings: true`) and Oxfmt (including Tailwind class sorting). Run `npm run check:fix` to auto-format and `npm run check` to verify everything including production build.
