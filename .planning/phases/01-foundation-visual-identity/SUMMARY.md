# Phase 01 — Wave 1: Color Palette & CSS Theme Foundation

**Completed:** 2026-03-19
**Status:** Done

## Tasks Completed

### Task 1.1 — Tailwind color palette
- Replaced `primary`, `secondary`, `accent` in `tailwind.config.js` with warm/earthy values
- `primary.default`: `#8B6914` (warm brown), full 50–950 shade scale
- `secondary.default`: `#A67B5B` (sandstone/terracotta), full 50–950 shade scale
- `accent.default`: `#D4A017` (warm amber), full 50–950 shade scale
- `success`, `danger`, `warning`, `info` unchanged
- Committed: `feat(01-wave1): Replace primary/secondary/accent palette with warm earthy colors`

### Task 1.2 — CSS custom properties & glass-card
- Added `:root` block with `--color-primary`, `--color-secondary`, `--color-accent`, `--color-warm-bg`, `--color-warm-border`
- Added `.dark` block overriding `--color-warm-bg: #1A1510` and `--color-warm-border: #4A3728`
- Updated `.glass-card` to use `border-color: var(--color-warm-border)` with accent hover/focus
- Committed: `feat(01-wave1): Add CSS custom properties and warm border to glass-card`

### Task 1.3 — Heritage card utility
- Added `.heritage-card` in `@layer utilities` with warm background gradient, `border-2`, `rounded-xl`, `shadow-md`
- Border uses `var(--color-warm-border)`, hover state transitions to `var(--color-accent)` with `shadow-lg`
- Committed: `feat(01-wave1): Add heritage-card utility class with warm border and hover`

## Files Modified
- `tailwind.config.js` — color palette definitions
- `resources/css/app.css` — CSS variables, `.glass-card` update, `.heritage-card` utility

## Verification
All acceptance criteria verified via grep after each task.

## Next
Wave 2: Logo & Favicon Creation (independent, no dependency on Wave 1)

---

# Wave 2: Logo & Favicon Creation

**Completed:** 2026-03-19
**Status:** Done

## Tasks Completed

### Task 2.1 — Trorkol logo SVG & Blade component
- Created `public/img/trorkol-logo.svg` with tree silhouette (brown `#8B6914` trunk, green `#4C9343` canopy) and "Trorkol" text
- viewBox `0 0 200 60` for horizontal layout
- Created `resources/views/components/svg/trorkol-logo.blade.php` with `{!! $attributes !!}` support following `genealogy.blade.php` pattern
- Committed: `feat(01-wave2): create Trorkol tree logo SVG and Blade component`

### Task 2.2 — Favicon PNGs
- Replaced `public/img/favicon/favicon-16x16.png` (hash `da2dfdad...`, was `2bc4e2d3...`)
- Replaced `public/img/favicon/favicon-32x32.png` (hash `18cd7625...`, was `0c50cbc4...`)
- Replaced `public/img/favicon/favicon-96x96.png` (hash `65116497...`, was `47ca9cd8...`)
- Tree-only silhouette (no text) on warm `#FFF8F0` background
- Generated via cairosvg from single source SVG
- Committed: `feat(01-wave2): create tree-themed favicon PNGs at 16x16, 32x32, 96x96`

## Files Created
- `public/img/trorkol-logo.svg`
- `resources/views/components/svg/trorkol-logo.blade.php`
- `public/img/favicon/favicon-16x16.png` (replaced)
- `public/img/favicon/favicon-32x32.png` (replaced)
- `public/img/favicon/favicon-96x96.png` (replaced)

## Verification
All acceptance criteria verified via grep and md5 hash checks after each task.

---

# Wave 3: Khmer Translations

**Completed:** 2026-03-19
**Status:** Done

## Objective

Replace all English placeholder strings in `lang/km/*.php` files with actual Khmer Unicode translations.

## Tasks Completed

| Task | File | Status |
|------|------|--------|
| 3.1  | `lang/km/app.php` — menus, labels, actions, messages | Done |
| 3.2  | `lang/km/auth.php` — login, register, 2FA, password | Done |
| 3.3  | `lang/km/person.php` — family terms, attributes, files, photos, messages | Done |
| 3.4  | `lang/km/team.php` — team management, invitations, transfer | Done |
| 3.5  | `lang/km/birthday.php` — birthdays, age, plural strings | Done |
| 3.6  | `lang/km/settings.php` — database query logging settings | Done |

## Acceptance Criteria Verified

- All `lang/km/*.php` files contain actual Khmer Unicode strings (not English copies)
- All keys from `lang/en/*.php` counterparts present in corresponding `lang/km/*.php` files
- No key has an identical English value to its `lang/en/` counterpart
- Spot-checked keys confirmed: `home` → `ទំព័រដើម`, `search` → `ស្វែងរក`, `help` → `ជំនួយ`, `save` → `រក្សាទុក`, `cancel` → `បោះបង់`, `login` → `ចូល`, `logout` → `ចាកចេញ`, `register` → `ចុះឈ្មោះ`, `password` → `ពាក្យសម្ងាត់`, `father` → `ឪពុក`, `mother` → `ម្តាយ`, `children` → `កូន`, `firstname` → `នាមខ្លួន`, `surname` → `នាមត្រកូល`, `team` → `ក្រុម`, `member` → `សមាជិក`, `birthdays` → `ថ្ងៃកំណើត`
- All `:variable` placeholders, `[0,1]` plural syntax, and `<span>`/`<b>` HTML tags preserved exactly

## Files Modified

- `lang/km/app.php` — 75+ keys translated
- `lang/km/auth.php` — 42+ keys translated
- `lang/km/person.php` — 80+ keys translated
- `lang/km/team.php` — 50+ keys translated
- `lang/km/birthday.php` — 9 keys translated
- `lang/km/settings.php` — 4 keys translated

## Commits

```
147dc41 feat(01-wave3): replace English strings in lang/km/settings.php with Khmer Unicode
66b2e78 feat(01-wave3): replace English strings in lang/km/birthday.php with Khmer Unicode
f90d586 feat(01-wave3): replace English strings in lang/km/team.php with Khmer Unicode
110997a feat(01-wave3): replace English strings in lang/km/person.php with Khmer Unicode
fd57b3d feat(01-wave3): replace English strings in lang/km/auth.php with Khmer Unicode
23a7469 feat(01-wave3): replace English strings in lang/km/app.php with Khmer Unicode
```

## Verification

All acceptance criteria verified via grep after each task. No English strings remain in any `lang/km/*.php` file.
