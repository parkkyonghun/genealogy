# Phase 02 Plan: Enhancement & Polish

## Goal
Add advanced visual features and usability improvements: enhanced interactive family tree visualization with relationship highlighting, dark/light theme customization with persistence, accessibility font size control, and animated transitions — all matching the Phase 1 warm/earthy design language.

## Requirements
VIS-01, VIS-02, VIS-03, VIS-04, CUST-01, CUST-02

**Note on VIS-03:** Export tree as image/PDF is deferred to a future feature phase per `.planning/phases/02-enhancement-polish/02-CONTEXT.md`. The interactive tree UI includes a disabled export placeholder button to reserve the UI slot. VIS-03 is covered structurally but not functionally.

**Note on CUST-03:** Custom color palette selection is deferred to a future phase — an advanced settings feature requiring a color picker UI and theme variant system. CUST-03 has been moved to "Future" in REQUIREMENTS.md traceability.

## must_haves
1. `resources/css/app.css` contains `.tree-node` utility class with warm border using `var(--color-warm-border)` and `var(--color-accent)` for hover/active states
2. `public/css/tree-ltr.css` and `public/css/tree-rtl.css` use CSS variables (`--tree-connector-color`) instead of hardcoded `#ccc` for connector lines
3. A Livewire component `app/Livewire/People/TreeInteractive.php` exists that loads ancestors and descendants via recursive CTEs, supports `selectedPersonId` property, and emits `personSelected` event
4. `resources/views/livewire/people/tree-interactive.blade.php` renders a combined top-down tree view with expandable/collapsible ancestor and descendant branches
5. An Alpine.js font-size control component exists in `resources/js/app.js` that stores scale in `localStorage`, applies `--font-scale` CSS variable
6. `navigation-menu.blade.php` contains font-size adjustment buttons (A-/A+) wired to `$store.fontSize`
7. `layouts/app.blade.php` persists dark/light theme via `localStorage.getItem('trorkol-theme')`
8. `resources/css/app.css` contains `--font-scale: 1` CSS custom property and `body` with `font-size: calc(1rem * var(--font-scale))`
9. `routes/web.php` contains `Route::get('people/{person}/tree', ...)->name('people.tree')`
10. `resources/views/back/people/tree.blade.php` exists rendering the tree-interactive Livewire component

---

## Wave 1: CSS Theme Foundation for Tree & Accessibility
**depends_on:** none
**files_modified:** `resources/css/app.css`, `public/css/tree-ltr.css`, `public/css/tree-rtl.css`
**autonomous:** true

<task id="1.1" requirements="VIS-01,VIS-04,CUST-02">
<read_first>resources/css/app.css</read_first>
<action>In `resources/css/app.css`, add the following inside the existing `:root` block after `--color-warm-border: #D4B896;`:

```
--tree-connector-color: #D4B896;
--tree-node-hover: var(--color-accent);
--tree-node-active: var(--color-primary);
--font-scale: 1;
```

Then add the following inside the existing `.dark` block after `--color-warm-border: #4A3728;`:

```
--tree-connector-color: #4A3728;
```

Then add the following CSS after the `.dark` block:

```css
html {
  font-size: calc(100% * var(--font-scale, 1));
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
  from { opacity: 0; transform: translateX(-12px); }
  to { opacity: 1; transform: translateX(0); }
}

.animate-fade-in {
  animation: fadeIn 0.3s ease-out forwards;
}

.animate-slide-in {
  animation: slideIn 0.25s ease-out forwards;
}
```

Then add the following utility classes inside the existing `@layer utilities` block after the `.hero-welcome` class:

```css
.tree-node {
  @apply rounded-lg border-2 p-1 transition-all duration-200 cursor-pointer;
  border-color: var(--color-warm-border);
  background: linear-gradient(135deg, rgba(255,248,240,0.6) 0%, rgba(255,255,255,0.9) 100%);
}
.tree-node:hover {
  border-color: var(--tree-node-hover);
  @apply shadow-md;
}
.tree-node.active, .tree-node.active:hover {
  border-color: var(--tree-node-active);
  @apply shadow-lg;
}

.font-scale-btn {
  @apply inline-flex items-center justify-center w-8 h-8 rounded-lg text-sm font-bold transition-colors duration-200;
  @apply bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600;
  @apply hover:bg-gray-100 dark:hover:bg-gray-600 hover:border-primary-default;
  @apply text-gray-600 dark:text-gray-300 hover:text-primary-default;
}
.font-scale-btn:disabled {
  @apply opacity-40 cursor-not-allowed;
}

.theme-transition * {
  transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
```
</action>
<acceptance_criteria>
- `resources/css/app.css` contains `--tree-connector-color: #D4B896;` in `:root`
- `resources/css/app.css` contains `--font-scale: 1;` in `:root`
- `resources/css/app.css` contains `.dark` block with `--tree-connector-color: #4A3728;`
- `resources/css/app.css` contains `@keyframes fadeIn` and `@keyframes slideIn` animation definitions
- `resources/css/app.css` contains `.animate-fade-in` and `.animate-slide-in` classes
- `resources/css/app.css` contains `.tree-node` class with `var(--color-warm-border)` reference
- `resources/css/app.css` contains `.font-scale-btn` utility class
- `resources/css/app.css` contains `.theme-transition` utility class
- `resources/css/app.css` contains `font-size: calc(100% * var(--font-scale, 1))` on `html`
</acceptance_criteria>
</task>

<task id="1.2" requirements="VIS-01,VIS-04">
<read_first>public/css/tree-ltr.css, public/css/tree-rtl.css</read_first>
<action>Replace all hardcoded `#ccc` color values in `public/css/tree-ltr.css` with `var(--tree-connector-color, #ccc)` and replace hardcoded `#94a0b4` hover border color with `var(--tree-node-hover, #D4A017)`. Replace hardcoded `#131826` hover background with `var(--color-warm-bg, #FFF8F0)`. Replace hardcoded `#000` hover text with `inherit`. Replace hardcoded `#666` text color with `inherit`. Apply the same replacements to `public/css/tree-rtl.css`.
</action>
<acceptance_criteria>
- `public/css/tree-ltr.css` contains `var(--tree-connector-color, #ccc)` instead of `#ccc` in border declarations
- `public/css/tree-ltr.css` contains `var(--tree-node-hover, #D4A017)` instead of `#94a0b4`
- `public/css/tree-ltr.css` contains `var(--color-warm-bg, #FFF8F0)` instead of `#131826`
- `public/css/tree-rtl.css` contains the same CSS variable replacements as tree-ltr.css
- No hardcoded `#ccc`, `#94a0b4`, or `#131826` remain in either tree CSS file
</acceptance_criteria>
</task>

---

## Wave 2: Font Size Accessibility Control
**depends_on:** Wave 1
**files_modified:** `resources/js/app.js`, `resources/views/navigation-menu.blade.php`, `lang/km/app.php`, `lang/en/app.php`
**autonomous:** true

<task id="2.1" requirements="CUST-02">
<read_first>resources/js/app.js</read_first>
<action>In `resources/js/app.js`, add the following Alpine.js component for font size control after the `import './bootstrap';` line:

```javascript
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.store('fontSize', {
        scale: parseFloat(localStorage.getItem('trorkol-font-scale') || '1'),
        min: 0.8,
        max: 1.4,
        step: 0.1,

        init() {
            this.apply();
        },

        increase() {
            if (this.scale < this.max) {
                this.scale = Math.min(this.scale + this.step, this.max);
                this.apply();
            }
        },

        decrease() {
            if (this.scale > this.min) {
                this.scale = Math.max(this.scale - this.step, this.min);
                this.apply();
            }
        },

        apply() {
            this.scale = parseFloat(this.scale.toFixed(1));
            localStorage.setItem('trorkol-font-scale', this.scale.toString());
            document.documentElement.style.setProperty('--font-scale', this.scale.toString());
        },

        get atMin() { return this.scale <= this.min; },
        get atMax() { return this.scale >= this.max; },
        get label() { return Math.round(this.scale * 100) + '%'; },
    });
});
```
</action>
<acceptance_criteria>
- `resources/js/app.js` contains `Alpine.store('fontSize',` declaration
- `resources/js/app.js` contains `localStorage.getItem('trorkol-font-scale')` for persistence
- `resources/js/app.js` contains `increase()` and `decrease()` methods
- `resources/js/app.js` contains `atMin` and `atMax` getters checking `min: 0.8` and `max: 1.4`
- `resources/js/app.js` contains `step: 0.1` value
- `resources/js/app.js` applies `--font-scale` via `document.documentElement.style.setProperty`
</acceptance_criteria>
</task>

<task id="2.2" requirements="CUST-02">
<read_first>resources/views/navigation-menu.blade.php</read_first>
<action>In `resources/views/navigation-menu.blade.php`, add a font-size adjustment button group in the desktop navigation section. Insert the following before the `<x-ts-theme-switch only-icons />` div (before line 181):

```blade
<div class="hidden md:flex md:items-center gap-1" x-data>
    <button type="button"
        class="font-scale-btn"
        title="{{ __('app.font_decrease') }}"
        @click="$store.fontSize.decrease()"
        :disabled="$store.fontSize.atMin">
        <span class="text-xs leading-none">A-</span>
    </button>
    <span class="text-xs text-gray-500 dark:text-gray-400 min-w-[2.5rem] text-center" x-text="$store.fontSize.label"></span>
    <button type="button"
        class="font-scale-btn"
        title="{{ __('app.font_increase') }}"
        @click="$store.fontSize.increase()"
        :disabled="$store.fontSize.atMax">
        <span class="text-sm leading-none">A+</span>
    </button>
</div>
```

Also add the same button group in the mobile responsive menu section (inside the `@auth` block, after the `<x-ts-theme-switch only-icons />` div around line 338):

```blade
<div class="py-2 pl-4 border-t border-gray-200">
    <div class="flex items-center gap-1" x-data>
        <button type="button" class="font-scale-btn" @click="$store.fontSize.decrease()" :disabled="$store.fontSize.atMin">
            <span class="text-xs leading-none">A-</span>
        </button>
        <span class="text-xs text-gray-500 dark:text-gray-400 min-w-[2.5rem] text-center" x-text="$store.fontSize.label"></span>
        <button type="button" class="font-scale-btn" @click="$store.fontSize.increase()" :disabled="$store.fontSize.atMax">
            <span class="text-sm leading-none">A+</span>
        </button>
    </div>
</div>
```
</action>
<acceptance_criteria>
- `navigation-menu.blade.php` contains `$store.fontSize.decrease()` in the desktop font-size section
- `navigation-menu.blade.php` contains `$store.fontSize.increase()` in the desktop font-size section
- `navigation-menu.blade.php` contains `$store.fontSize.label` with `x-text` binding for percentage display
- `navigation-menu.blade.php` contains `:disabled="$store.fontSize.atMin"` and `:disabled="$store.fontSize.atMax"`
- `navigation-menu.blade.php` contains the `font-scale-btn` CSS class
- Responsive mobile section also contains font-size adjustment controls
</acceptance_criteria>
</task>

<task id="2.3" requirements="CUST-02">
<read_first>lang/km/app.php, lang/en/app.php</read_first>
<action>Add the following Khmer and English translation keys for font size controls. In `lang/km/app.php`, add before the closing `];`:

```php
'font_increase' => 'ធំអក្សរ',
'font_decrease' => 'តូចអក្សរ',
```

In `lang/en/app.php`, add before the closing `];`:

```php
'font_increase' => 'Increase font size',
'font_decrease' => 'Decrease font size',
```
</action>
<acceptance_criteria>
- `lang/km/app.php` contains `'font_increase' => 'ធំអក្សរ'`
- `lang/km/app.php` contains `'font_decrease' => 'តូចអក្សរ'`
- `lang/en/app.php` contains `'font_increase' => 'Increase font size'`
- `lang/en/app.php` contains `'font_decrease' => 'Decrease font size'`
</acceptance_criteria>
</task>

---

## Wave 3: Theme Persistence
**depends_on:** Wave 1
**files_modified:** `resources/views/layouts/app.blade.php`, `lang/km/app.php`, `lang/en/app.php`
**autonomous:** true

<task id="3.1" requirements="CUST-01">
<read_first>resources/views/layouts/app.blade.php</read_first>
<action>In `resources/views/layouts/app.blade.php`, modify the `<html>` tag. The final `<html>` tag should look like:

```html
<html lang="{{ str_replace('_', '-', app()->getLocale()) ?: 'en' }}" dir="ltr"
    x-data="tallstackui_darkTheme({ dark: localStorage.getItem('trorkol-theme') !== 'light' })"
    x-init="$watch('darkTheme', (val) => localStorage.setItem('trorkol-theme', val ? 'dark' : 'light'))"
    x-bind:class="{
        'dark bg-gray-900': darkTheme,
        'bg-gray-50': !darkTheme
    }">
```

Also add `class="theme-transition"` to the `<body>` tag's existing class list (adding it after `selection:text-white`).
</action>
<acceptance_criteria>
- `resources/views/layouts/app.blade.php` `x-data` attribute contains `localStorage.getItem('trorkol-theme')` check
- `resources/views/layouts/app.blade.php` contains `x-init` with `$watch('darkTheme',` and `localStorage.setItem('trorkol-theme'`
- `resources/views/layouts/app.blade.php` `<body>` tag contains `theme-transition` class
</acceptance_criteria>
</task>

<task id="3.2" requirements="CUST-01">
<read_first>lang/km/app.php, lang/en/app.php</read_first>
<action>Add the following Khmer and English translation keys for theme controls. In `lang/km/app.php`, add before the closing `];`:

```php
'theme_light' => 'របោះពន្លឺ',
'theme_dark' => 'របោះងងឹត',
```

In `lang/en/app.php`, add before the closing `];`:

```php
'theme_light' => 'Light mode',
'theme_dark' => 'Dark mode',
```
</action>
<acceptance_criteria>
- `lang/km/app.php` contains `'theme_light' => 'របោះពន្លឺ'`
- `lang/km/app.php` contains `'theme_dark' => 'របោះងងឹត'`
- `lang/en/app.php` contains `'theme_light' => 'Light mode'`
- `lang/en/app.php` contains `'theme_dark' => 'Dark mode'`
</acceptance_criteria>
</task>

---

## Wave 4: Interactive Family Tree — Livewire Component
**depends_on:** Wave 1, Wave 2, Wave 3
**files_modified:** `app/Livewire/People/TreeInteractive.php`, `resources/views/livewire/people/tree-interactive.blade.php`
**autonomous:** true

<task id="4.1" requirements="VIS-01,VIS-02">
<read_first>app/Livewire/People/Ancestors.php, app/Livewire/People/Descendants.php</read_first>
<action>Create `app/Livewire/People/TreeInteractive.php` — a Livewire component class that follows the existing Ancestors/Descendants pattern. It should:

1. Accept a `public $person` property (passed from the view)
2. Have `public ?int $selectedPersonId = null` property for highlighting
3. Have `public int $ancestorLevels = 3` and `public int $descendantLevels = 3` with min/max bounds (min 1, max 10)
4. Have `public bool $showPartners = true` for filtering partners
5. Load ancestors via recursive CTE query (same pattern as `Ancestors::getRecursiveQuery()`) and store in `public Collection $ancestors`
6. Load descendants via recursive CTE query (same pattern as `Descendants::getRecursiveQuery()`) and store in `public Collection $descendants`
7. Have a `selectPerson(int $id)` method that sets `$this->selectedPersonId = $id` and emits a `personSelected` event
8. Have `incrementAncestors()`, `decrementAncestors()`, `incrementDescendants()`, `decrementDescendants()` methods
9. Have `mount()` that calls private `loadAncestors()` and `loadDescendants()` methods
10. Have `render()` returning `view('livewire.people.tree-interactive')`
11. Use `declare(strict_types=1)` and the `App\Livewire\People` namespace
12. Follow the `CONVENTIONS.md` code style (section separators, typed methods)
</action>
<acceptance_criteria>
- `app/Livewire/People/TreeInteractive.php` exists with `declare(strict_types=1)`
- `app/Livewire/People/TreeInteractive.php` extends `Livewire\Component`
- `app/Livewire/People/TreeInteractive.php` contains `public $person` property
- `app/Livewire/People/TreeInteractive.php` contains `public ?int $selectedPersonId = null`
- `app/Livewire/People/TreeInteractive.php` contains `selectPerson(int $id)` method that calls `$this->dispatch('personSelected')`
- `app/Livewire/People/TreeInteractive.php` contains recursive CTE query methods `getAncestorQuery()` and `getDescendantQuery()`
- `app/Livewire/People/TreeInteractive.php` contains `public int $ancestorLevels = 3` and `public int $descendantLevels = 3`
- `app/Livewire/People/TreeInteractive.php` contains increment/decrement methods for both levels
- `app/Livewire/People/TreeInteractive.php` render method returns `view('livewire.people.tree-interactive')`
</acceptance_criteria>
</task>

<task id="4.2" requirements="VIS-01,VIS-02,VIS-04">
<read_first>resources/views/livewire/people/ancestors.blade.php, resources/views/livewire/people/descendants.blade.php, resources/views/components/tree-node/ancestors.blade.php, resources/views/components/tree-node/descendants.blade.php</read_first>
<action>Create `resources/views/livewire/people/tree-interactive.blade.php` — a Blade view that renders a combined top-down family tree. The layout should have three sections stacked vertically:

1. **Ancestors section** at the top — using the same recursive tree-node pattern as `components/tree-node/ancestors.blade.php` but with the enhanced `.tree-node` class on each node
2. **Person + Current Partner section** in the center — showing the selected person (highlighted with `.tree-node.active`) and their current partner in a horizontal pair
3. **Descendants section** at the bottom — using the recursive tree-node pattern for descendants

Each person node should:
- Display the person's photo (or `person-no-image` SVG fallback) at 96x96
- Show their name below the photo
- Use `wire:click="selectPerson({{ $person->id }})"` for interactivity
- Apply `active` class when `$selectedPersonId === $person->id`
- Apply `animate-fade-in` class for entry animation
- Use the existing `@class` pattern for deceased styling: `'text-danger-600 dark:text-danger-400'` when deceased

Include level controls (increment/decrement buttons) for both ancestor and descendant levels, using the same `<x-ts-button>` pattern as the existing ancestors.blade.php.

The tree connector CSS should use the `tree-ltr.css` or `tree-rtl.css` stylesheets (linked via `<link>` tag at the bottom, same pattern as existing ancestors.blade.php).

Also include a disabled export placeholder button in the header using `<x-ts-button>` with a `tabler.download` icon and the text `{{ __('app.family_tree_export') }}` that is `disabled` with a `title` attribute saying "Coming soon". This reserves the VIS-03 export slot.
</action>
<acceptance_criteria>
- `resources/views/livewire/people/tree-interactive.blade.php` exists
- The view contains ancestor level controls with `wire:click="incrementAncestors"` and `wire:click="decrementAncestors"`
- The view contains descendant level controls with `wire:click="incrementDescendants"` and `wire:click="decrementDescendants"`
- The view contains `wire:click="selectPerson"` bindings on person nodes
- The view uses `.tree-node` CSS class on person node containers
- The view applies `active` class conditionally when `$selectedPersonId === $person->id`
- The view contains `<link href="{{ asset('css/tree-ltr.css') }}" rel="stylesheet">` for tree CSS
- The view uses recursive Blade components or `@include` for ancestor and descendant subtrees
- The view shows the center person with photo, name, and current partner
- The view contains a disabled export button with `tabler.download` icon and `{{ __('app.family_tree_export') }}` text
</acceptance_criteria>
</task>

---

## Wave 5: Interactive Tree Route & Page View
**depends_on:** Wave 4
**files_modified:** `app/Http/Controllers/Back/PeopleController.php`, `routes/web.php`, `resources/views/back/people/tree.blade.php`, `lang/km/app.php`, `lang/en/app.php`
**autonomous:** true

<task id="5.1" requirements="VIS-01">
<read_first>app/Http/Controllers/Back/PeopleController.php, routes/web.php</read_first>
<action>Add a new `tree` method to `app/Http/Controllers/Back/PeopleController.php` after the existing `chart` method (after line 63), following the same pattern as `ancestors` and `descendants`:

```php
public function tree(Person $person): View
{
    return view('back.people.tree', compact('person'));
}
```

In `routes/web.php`, add the following route inside the existing people controller group (after the `chart` route on line 51):

```php
Route::get('people/{person}/tree', 'tree')->name('people.tree');
```
</action>
<acceptance_criteria>
- `app/Http/Controllers/Back/PeopleController.php` contains `public function tree(Person $person): View`
- `routes/web.php` contains `Route::get('people/{person}/tree', 'tree')->name('people.tree')`
- The route is inside the `PeopleController::class` group block
</acceptance_criteria>
</task>

<task id="5.2" requirements="VIS-01,VIS-04">
<read_first>resources/views/back/people/chart.blade.php</read_first>
<action>Create `resources/views/back/people/tree.blade.php` following the same layout pattern as `resources/views/back/people/chart.blade.php`. The view should:

1. Use `@section('title')` with `{{ __('app.family_tree') }}`
2. Use `<x-app-layout>` wrapper
3. Include `<x-slot name="heading">{{ __('app.family_tree') }}</x-slot>`
4. Include the sticky heading bar: `<livewire:people.heading :person="$person" />`
5. Render `<livewire:people.tree-interactive :person="$person" />` in the main content area
6. Wrap the tree-interactive in a `glass-card` container with appropriate padding
7. Add the `animate-fade-in` class to the main content wrapper
</action>
<acceptance_criteria>
- `resources/views/back/people/tree.blade.php` exists
- The view uses `@section('title')` containing `{{ __('app.family_tree') }}`
- The view uses `<x-app-layout>` wrapper
- The view includes `<livewire:people.heading :person="$person" />`
- The view includes `<livewire:people.tree-interactive :person="$person" />`
- The view uses `glass-card` or `heritage-card` class on the container
</acceptance_criteria>
</task>

<task id="5.3" requirements="VIS-01,VIS-03">
<read_first>lang/km/app.php, lang/en/app.php</read_first>
<action>Add translation keys for the family tree view and export. In `lang/km/app.php`, add before the closing `];`:

```php
'family_tree' => 'ដើមឈើគ្រួសារ',
'show_tree' => 'បង្ហាញដើមឈើ',
'family_tree_export' => 'នាំចេញដើមឈើ',
```

In `lang/en/app.php`, add before the closing `];`:

```php
'family_tree' => 'Family Tree',
'show_tree' => 'Show Tree',
'family_tree_export' => 'Export Tree',
```
</action>
<acceptance_criteria>
- `lang/km/app.php` contains `'family_tree' => 'ដើមឈើគ្រួសារ'`
- `lang/km/app.php` contains `'show_tree' => 'បង្ហាញដើមឈើ'`
- `lang/km/app.php` contains `'family_tree_export' => 'នាំចេញដើមឈើ'`
- `lang/en/app.php` contains `'family_tree' => 'Family Tree'`
- `lang/en/app.php` contains `'show_tree' => 'Show Tree'`
- `lang/en/app.php` contains `'family_tree_export' => 'Export Tree'`
</acceptance_criteria>
</task>

---

## Wave 6: Tree Navigation Link & Person Profile Integration
**depends_on:** Wave 5
**files_modified:** `resources/views/livewire/people/person.blade.php`, `resources/views/livewire/people/heading.blade.php`
**autonomous:** true

<task id="6.1" requirements="VIS-01">
<read_first>resources/views/livewire/people/person.blade.php</read_first>
<action>In `resources/views/livewire/people/person.blade.php`, add a "Family Tree" button after the existing "Family Chart" button. After line 78 (the closing `</div>` of the chart button div), add:

```blade
<div class="flex-1 flex-grow max-w-full min-w-max text-end">
    <a href="/people/{{ $person->id }}/tree">
        <x-ts-button color="secondary" class="text-sm">
            <x-ts-icon icon="tabler.git-merge" class="size-5" />
            {{ __('app.show_tree') }}
        </x-ts-button>
    </a>
</div>
```
</action>
<acceptance_criteria>
- `resources/views/livewire/people/person.blade.php` contains `href="/people/{{ $person->id }}/tree"` link
- The new link uses `<x-ts-button color="secondary">` with `{{ __('app.show_tree') }}` text
- The button uses `tabler.git-merge` icon
</acceptance_criteria>
</task>

<task id="6.2" requirements="VIS-01,VIS-02">
<read_first>resources/views/livewire/people/heading.blade.php</read_first>
<action>In `resources/views/livewire/people/heading.blade.php`, if there is a navigation tab section (tabs for profile, chart, ancestors, descendants), add a "Tree" tab that links to the `people.tree` route. The tab should use the same markup pattern as existing tabs with active state detection via `request()->routeIs('people.tree')`.

If there is no tab section in heading.blade.php, skip this task.
</action>
<acceptance_criteria>
- IF heading.blade.php contains navigation tabs: `resources/views/livewire/people/heading.blade.php` contains a link to `route('people.tree')` with `{{ __('app.family_tree') }}` text and active state detection
- IF heading.blade.php does not contain navigation tabs: acceptance criteria is automatically met (no changes needed)
</acceptance_criteria>
</task>

---

## Wave 7: Build Verification
**depends_on:** Wave 1, Wave 2, Wave 3, Wave 4, Wave 5, Wave 6
**files_modified:** none (verification only)
**autonomous:** false

<task id="7.1" requirements="VIS-01,VIS-02,VIS-03,VIS-04,CUST-01,CUST-02,CUST-03">
<read_first>vite.config.js, tailwind.config.js, resources/css/app.css</read_first>
<action>Run `npm run build` to verify that all CSS compiles without errors. Check that the build output includes references to the new CSS variables (`--tree-connector-color`, `--font-scale`) and utility classes (`.tree-node`, `.font-scale-btn`, `.theme-transition`, `.animate-fade-in`). Run `php artisan view:cache` to verify all Blade templates compile without errors, including `tree-interactive.blade.php` and `tree.blade.php`. Run `php artisan route:list` to verify the new `people.tree` route resolves correctly.
</action>
<acceptance_criteria>
- `npm run build` exits with code 0
- Build output does not contain "error" or "Error" strings
- Generated CSS file in `public/build/` contains references to `--tree-connector-color`
- `php artisan view:cache` exits with code 0
- No Blade compilation errors in output
- `php artisan route:list` exits with code 0
- Route list contains `people.tree` route
</acceptance_criteria>
</task>

---

## Revision Notes

N/A — initial plan.

---

## Verification Criteria
1. Navigate to a person's profile — a "Family Tree" button is visible alongside the existing "Family Chart" button
2. Click "Family Tree" — the interactive tree page loads showing ancestors at top, the person in the center, and descendants at the bottom
3. Click on a person node in the tree — it highlights with an accent border and the tree re-renders with that person centered
4. Use the + / - controls for ancestors and descendants — the tree depth changes with animated transitions
5. Click the A-/A+ buttons in the navigation header — font size changes immediately across the entire app without page reload
6. Reload the page — the font size preference persists (localStorage)
7. Toggle dark mode — the tree connector lines, node borders, and backgrounds transition to warm-tinted dark colors
8. Reload the page — the dark/light mode preference persists (localStorage)
9. Switch to Khmer locale — all new UI strings (font controls, tree labels) display in Khmer Unicode
10. `npm run build` completes without errors
11. `php artisan view:cache` completes without errors
