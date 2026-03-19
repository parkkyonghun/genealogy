# Phase 01: Foundation & Visual Identity - Context

**Gathered:** 2026-03-19
**Status:** Ready for planning

## Phase Boundary
This phase establishes the visual foundation for the family genealogy app: warm/earthy color palette, tree-themed logo with "Trorkol" text, Khmer-first localization, and subtle heritage-inspired styling. Discussion clarifies HOW to implement these visual identity elements within the existing Laravel/Livewire/Tailwind stack.

## Implementation Decisions

### Logo design
- Simple tree silhouette symbol with "Trorkol" text alongside
- Tree symbol only (no detailed roots/branches/leaves) for scalability and clean appearance
- Text-based logo treatment where "Trorkol" appears with the tree symbol
- Logo to be integrated into navigation header and used as favicon

### Styling intensity
- Subtle accent approach: warm/earthy colors used sparingly for interactive elements (buttons, links, highlights, form inputs)
- Base colors remain neutral/clean with warm accents providing visual interest
- Heritage touches applied minimally through hover states, focus rings, and small decorative elements
- Overall aesthetic: professional, welcoming, not overly thematic or kitschy

## Canonical References
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project foundation
- `.planning/PROJECT.md` — Project vision, core value, and constraints
- `.planning/REQUIREMENTS.md` — v1 requirements for visual identity and localization
- `.planning/ROADMAP.md` — Phase 1 goal and success criteria

### Codebase patterns
- `.planning/codebase/STACK.md` — Current technology stack (Laravel 11, Livewire, Tailwind CSS v3.4.14)
- `.planning/codebase/ARCHITECTURE.md` — Blade view hierarchy and Livewire component patterns
- `.planning/codebase/CONVENTIONS.md` — Existing code styling and component usage patterns

### Research findings
- `.planning/research/STACK.md` — Tailwind theming with CSS variables and TallStackUI customization
- `.planning/research/FEATURES.md` — Warm color schemes and heritage aesthetics as differentiators
- `.planning/research/ARCHITECTURE.md` — Blade view hierarchy and asset organization patterns

## Existing Code Insights

### Reusable Assets
- **TallStackUI components**: `<x-ts-button>`, `<x-ts-card>`, `<x-ts-input>` — can be customized via personalization
- **Blade layouts**: `resources/views/layouts/app.blade.php` — root layout for logo integration
- **Livewire components**: `app/Livewire/` directory — follows consistent styling patterns
- **CSS structure**: `resources/css/app.css` — main stylesheet using Tailwind directives

### Established Patterns
- **Component-based UI**: Livewire components with Blade views for encapsulation
- **Utility-first styling**: Tailwind CSS classes applied directly in components
- **Slot-based composition**: Blade components use slots for flexible content
- **Responsive design**: Mobile-first approach with Tailwind responsive prefixes

### Integration Points
- **Logo placement**: Navbar Blade component (likely in `resources/views/layouts/nav.blade.php` or similar)
- **Color customization**: Tailwind config in `tailwind.config.js` or via CSS variables
- **Font loading**: Google Fonts integration in Blade layouts or via Vite
- **Asset publishing**: TallStackUI and Jetstream views can be published for customization

## Specific Ideas
- Tree symbol should be simple enough to recognize at small sizes (favicon, mobile header)
- "Trorkol" text should be legible alongside the symbol, possibly on one line
- Warm accent colors should work well with Khmer typography
- Subtle styling approach allows content (family photos, data) to remain the focus

## Deferred Ideas
- Detailed tree illustrations with roots/branches — save for Phase 2 visual enhancements
- Strong heritage textures/patterns — consider for future theming options
- Animated logo or interactive elements — Phase 2+ feature if desired
- Multiple logo variations (horizontal/vertical) — Phase 2 asset system

---
*Phase: 01-foundation-visual-identity*
*Context gathered: 2026-03-19*
