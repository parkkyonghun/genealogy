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

---

# Wave 4: Logo Integration & Responsive Layout

**Completed:** 2026-03-19
**Status:** Done
**Depends on:** Wave 1, Wave 2

## Tasks Completed

### Task 4.1 — Navigation & Auth Card Logo
- `navigation-menu.blade.php:8` — `<x-svg.genealogy>` → `<x-svg.trorkol-logo>`, alt="Trorkol"
- `authentication-card-logo.blade.php:1` — `genealogy.svg` → `trorkol-logo.svg`, alt="Trorkol Genealogy"
- Committed: `feat(01-wave4): Replace genealogy logo with trorkol-logo in navigation and auth card`

### Task 4.2 — Footer Logo
- `footer.blade.php:38` — `<x-svg.genealogy>` → `<x-svg.trorkol-logo>`, alt="Trorkol"
- Contact info already generic (no personal data present)
- Committed: `feat(01-wave4): Replace genealogy logo with trorkol-logo in footer`

### Task 4.3 — Responsive Verification
- `app.blade.php:56` — `max-w-7xl mx-auto` confirmed on `<main>`
- `navigation-menu.blade.php:189` — `md:hidden` on hamburger wrapper confirmed
- `navigation-menu.blade.php:40,180,183` — `md:flex` on desktop nav confirmed
- `navigation-menu.blade.php:190` — hamburger `@click="open = ! open"` confirmed
- No responsive classes removed during edits

## Files Modified
- `resources/views/navigation-menu.blade.php` — logo component swap
- `resources/views/components/authentication-card-logo.blade.php` — logo source swap
- `resources/views/layouts/partials/footer.blade.php` — logo component swap

## Commits

```
dc0b6e2 feat(01-wave4): Replace genealogy logo with trorkol-logo in navigation and auth card
89e4a53 feat(01-wave4): Replace genealogy logo with trorkol-logo in footer
```

## Verification

All acceptance criteria verified via grep after each task. No `<x-svg.genealogy>` references remain in navigation, auth card, or footer. Responsive breakpoints and hamburger menu intact.

---

# Wave 5: Typography & Font Configuration

**Completed:** 2026-03-19
**Status:** Done
**Depends on:** Wave 1

## Tasks Completed

### Task 5.1 — Verify Google Fonts & Tailwind Font Families
- Verified `app.blade.php:24` Google Fonts link includes `Hanuman:wght@400;700`, `Koulen`, and `display=swap`
- Verified `tailwind.config.js:163` — `fontFamily.sans: ['Hanuman', ...defaultTheme.fontFamily.sans]`
- Verified `tailwind.config.js:164` — `fontFamily.koulen: ['Koulen', 'sans-serif']`
- No changes needed — all criteria already satisfied
- Build confirmed font declarations valid after CSS changes

### Task 5.2 — Heading Hierarchy & Base Typography
- Added `@layer base` block to `resources/css/app.css`
- `html { font-size: 100%; }` — 16px base, WCAG AA compliant
- `body { @apply text-base leading-relaxed; }` — comfortable Khmer reading
- `h1 { @apply text-4xl font-bold tracking-tight; }` — 2rem
- `h2 { @apply text-2xl font-semibold tracking-tight; }` — 1.5rem
- `h3 { @apply text-xl font-semibold; }` — 1.25rem
- `h4 { @apply text-lg font-medium; }`
- Committed: `feat(01-wave5): add @layer base heading hierarchy (h1-h4), base font-size 100%, and body text-base with leading-relaxed`

## Requirements Satisfied
- TYPE-01: Google Fonts loaded with Hanuman + Koulen, `display=swap`
- TYPE-02: Heading hierarchy defined (h1–h4) with appropriate sizes
- TYPE-03: Base font-size 100% (16px/1rem), body text-base with leading-relaxed

## Files Modified
- `resources/css/app.css` — `@layer base` heading hierarchy, base font-size, body typography

## Verification
All acceptance criteria verified via grep. `npm run build` exits with code 0.

---

# Wave 6: Heritage Styling & Assets

**Completed:** 2026-03-19
**Status:** Done
**Depends on:** Wave 1, Wave 2

## Tasks Completed

### Task 6.1 — Empty State SVG Component
- Created `resources/views/components/svg/empty-state.blade.php`
- SVG illustration: tree with brown trunk (`#A67B5B`), muted green canopy (`#8BA888`), cream background circle (`#FFF8F0`)
- 200×200 viewBox with `{!! $attributes !!}` for flexible sizing
- Follows `person-no-image.blade.php` Blade component pattern
- Committed: `feat(01-wave6): Create empty-state SVG tree component with heritage colors`

### Task 6.2 — Image Utility Classes & Photo Component
- Added `.img-warm-border` in `@layer utilities`: `border-2 rounded-lg shadow-sm` with `#D4B896` border
- Added `.img-heritage-frame` in `@layer utilities`: `border-4 rounded-xl p-1` with `rgba(139,105,20,0.3)` border and warm gradient background
- Updated `photo.blade.php`: image default classes changed from `rounded shadow-lg` to `rounded-lg shadow-sm border border-[#D4B896]/50`
- Committed: `feat(01-wave6): Add img-warm-border and img-heritage-frame CSS utilities, update photo component styling`

### Task 6.3 — Hero Welcome Utility Class
- Added `.hero-welcome` in `@layer utilities`
- Warm gradient: `from-[#FFF8F0] via-white to-[#F5E6D3]`
- Dark mode: `dark:from-gray-900 dark:via-gray-800 dark:to-[#1A1510]`
- Includes `rounded-2xl p-8 shadow-lg border border-[#D4B896]/30`
- Committed: `feat(01-wave6): Add hero-welcome utility class with warm gradient and dark mode support`

## Requirements Satisfied
- ASSET-01: Hero welcome section styling available via `.hero-welcome` utility
- ASSET-02: Empty state SVG component with warm/earthy tree illustration
- ASSET-03: Image warm border and heritage frame utilities
- DESIGN-03: Heritage card and image styling consistent with warm palette
- COPY-02: Hero welcome class ready for Khmer-first welcome sections

## Files Created
- `resources/views/components/svg/empty-state.blade.php`

## Files Modified
- `resources/css/app.css` — `.img-warm-border`, `.img-heritage-frame`, `.hero-welcome` utilities
- `resources/views/components/image/photo.blade.php` — rounded-lg and warm border styling

## Commits

```
69ba552 feat(01-wave6): Create empty-state SVG tree component with heritage colors
b6d9c7e feat(01-wave6): Add img-warm-border and img-heritage-frame CSS utilities, update photo component styling
(see git log for hero-welcome commit)
```

## Verification

All acceptance criteria verified via grep after each task:
- `empty-state.blade.php` contains `{!! $attributes !!}`, `viewBox="0 0 200 200"`, `#A67B5B`, `#8BA888`
- `app.css` contains `.img-warm-border`, `.img-heritage-frame`, `.hero-welcome` with `bg-gradient-to-br` and dark mode variants
- `photo.blade.php` contains `rounded-lg` and `border` styling
