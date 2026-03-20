# Phase 02: Enhancement & Polish - Context

**Gathered:** 2026-03-20
**Status:** Ready for planning

## Phase Boundary
This phase adds advanced visual features and usability improvements: interactive family tree visualization, theme customization (dark/light mode), and accessibility features (font size adjustment). Builds on Phase 1's visual foundation.

## Implementation Decisions

### Family tree visualization
- Interactive top-down tree view showing family relationships
- Expandable/collapsible nodes for navigation
- Relationship highlighting when selecting family members
- Warm/earthy color scheme matching Phase 1 palette

### Theme customization
- Dark/light mode toggle in navigation header
- Persistent preference (localStorage or session)
- Dark mode uses warm-tinted dark backgrounds (already set up in Phase 1 CSS)
- Smooth transition between modes

### Accessibility
- Font size adjustment control (increase/decrease)
- Default 16px base (WCAG AA compliant from Phase 1)
- Control accessible from header or settings page
- Scope: global application-wide adjustment

### Claude's Discretion
- Exact tree visualization library/approach
- Specific dark mode color values for new elements
- Font size step increments
- Control placement and UI for accessibility features

## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### Project foundation
- `.planning/PROJECT.md` — Project vision, core value, and constraints
- `.planning/REQUIREMENTS.md` — v2 requirements (VIS-01 through CUST-03)
- `.planning/ROADMAP.md` — Phase 2 goal and success criteria

### Prior phase context
- `.planning/phases/01-foundation-visual-identity/01-CONTEXT.md` — Logo design and styling decisions
- `.planning/phases/01-foundation-visual-identity/PLAN.md` — Implementation patterns established

### Codebase patterns
- `.planning/codebase/STACK.md` — Laravel 11, Livewire, Tailwind CSS stack
- `.planning/codebase/ARCHITECTURE.md` — Livewire component patterns
- `.planning/codebase/CONVENTIONS.md` — Existing code patterns

### Research findings
- `.planning/research/STACK.md` — Tailwind theming and CSS variables approach
- `.planning/research/ARCHITECTURE.md` — Blade view hierarchy

## Existing Code Insights

### Reusable Assets
- **TallStackUI components**: `<x-ts-button>`, `<x-ts-modal>`, `<x-ts-dropdown>` — for tree controls and settings
- **Livewire components**: `app/Livewire/People/` directory — existing person management patterns
- **CSS variables**: `--color-primary`, `--color-secondary`, `--color-accent` — warm palette already defined
- **Dark mode classes**: `.dark` variants already in CSS for warm dark backgrounds

### Established Patterns
- **Component-based UI**: Livewire components with Blade views
- **Utility-first styling**: Tailwind CSS classes
- **Responsive design**: Mobile-first with Tailwind responsive prefixes
- **Khmer fonts**: Hanuman and Koulen already configured

### Integration Points
- **Navigation**: `resources/views/navigation-menu.blade.php` — for theme toggle and accessibility controls
- **Person model**: `app/Models/Person.php` — family relationships data for tree visualization
- **CSS base layer**: `resources/css/app.css` — where to add new base styles

## Specific Ideas
- Family tree should visualize the complex relationship model (parents, children, partners)
- Dark mode should feel warm, not cold gray
- Font size control should be simple and immediate (no page reload)

## Deferred Ideas
- Multiple tree view layouts (radial, fan chart) — future enhancement
- Export tree as image/PDF — separate feature
- Animated transitions between views — polish phase
- Custom color palette selection — advanced settings feature

---

*Phase: 02-enhancement-polish*
*Context gathered: 2026-03-20*
