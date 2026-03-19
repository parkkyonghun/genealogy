# Phase 01 Plan: Foundation & Visual Identity

## Goal
Establish warm, family-oriented visual foundation: earthy color palette, tree-themed "Trorkol" logo, Khmer-first localization, and heritage-inspired styling across the Laravel/Livewire/Tailwind stack.

## Requirements
DESIGN-01, DESIGN-02, DESIGN-03, DESIGN-04, BRAND-01, BRAND-02, BRAND-03, TYPE-01, TYPE-02, TYPE-03, COPY-01, COPY-02, COPY-03, COPY-04, ASSET-01, ASSET-02, ASSET-03

## must_haves
1. `tailwind.config.js` defines warm/earthy color palette (browns `#8B6914`/`#A67B5B`, greens `#4C9343`/`#32AF4B`, amber accents `#D4A017`) as CSS variables under `primary`, `secondary`, `accent` keys
2. An SVG logo file exists at `public/img/trorkol-logo.svg` containing a simple tree silhouette and "Trorkol" text
3. Favicon PNGs at `public/img/favicon/` use the tree-themed logo
4. `navigation-menu.blade.php` displays the Trorkol logo instead of the current genealogy.svg
5. `lang/km/app.php` contains actual Khmer Unicode strings (not English copies) for all keys
6. `lang/km/auth.php` contains actual Khmer Unicode strings for all keys
7. `lang/km/person.php` contains actual Khmer Unicode strings for all keys
8. `resources/css/app.css` defines CSS custom properties (`--color-primary`, `--color-secondary`, `--color-accent`) with warm/earthy hex values
9. `resources/css/app.css` includes `.heritage-card` utility class with warm border, subtle texture styling
10. `app.blade.php` loads Google Fonts for Hanuman (400,700) and Koulen
11. Base font-size meets WCAG AA (minimum 16px/1rem) with heading hierarchy (h1: 2rem, h2: 1.5rem, h3: 1.25rem)
12. Empty state Blade component uses warm/earthy themed SVG illustration

---

## Wave 1: Color Palette & CSS Theme Foundation
**depends_on:** none
**files_modified:** `tailwind.config.js`, `resources/css/app.css`
**autonomous:** true

<task id="1.1" requirements="DESIGN-01,DESIGN-02">
<read_first>tailwind.config.js, resources/css/app.css</read_first>
<action>In `tailwind.config.js`, replace the existing `primary`, `secondary`, and `accent` color definitions with warm/earthy values. Set `primary.default` to `#8B6914` (warm brown), `secondary.default` to `#A67B5B` (sandstone/terracotta), `accent.default` to `#D4A017` (warm amber). Add a full shade scale for `primary` from `50` (#FFF8E7) through `950` (#3D2E0A). Keep `success`, `danger`, `warning`, `info` color scales unchanged.</action>
<acceptance_criteria>
- `tailwind.config.js` contains `'primary': { default: '#8B6914'` with shade scale entries `50` through `950`
- `tailwind.config.js` contains `'secondary': { default: '#A67B5B'` with shade scale entries
- `tailwind.config.js` contains `'accent': { default: '#D4A017'` with shade scale entries
- `success`, `danger`, `warning`, `info` color blocks remain unchanged from current values
</acceptance_criteria>
</task>

<task id="1.2" requirements="DESIGN-02,DESIGN-03">
<read_first>resources/css/app.css, tailwind.config.js</read_first>
<action>At the top of `resources/css/app.css` (after `@tailwind` directives), add a `:root` block defining CSS custom properties: `--color-primary: #8B6914`, `--color-secondary: #A67B5B`, `--color-accent: #D4A017`, `--color-warm-bg: #FFF8F0`, `--color-warm-border: #D4B896`. Add a `.dark` block overriding `--color-warm-bg: #1A1510` and `--color-warm-border: #4A3728`. Update the existing `.glass-card` utility to use `border-color: var(--color-warm-border)` and optionally `border-color: var(--color-accent)` for interactive states.</action>
<acceptance_criteria>
- `resources/css/app.css` contains `:root { --color-primary: #8B6914;`
- `resources/css/app.css` contains `--color-secondary: #A67B5B;`
- `resources/css/app.css` contains `--color-accent: #D4A017;`
- `resources/css/app.css` contains `.dark` block with `--color-warm-bg: #1A1510`
- `.glass-card` class references `var(--color-warm-border)` or `var(--color-accent)`
</acceptance_criteria>
</task>

<task id="1.3" requirements="DESIGN-03">
<read_first>resources/css/app.css</read_first>
<action>Add a `.heritage-card` utility class inside the existing `@layer utilities` block in `resources/css/app.css`. Style: `@apply bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-2 rounded-xl shadow-md transition-all duration-300;` with `border-color: var(--color-warm-border)` and a subtle warm background gradient. Add hover state: `hover:shadow-lg hover:border-[var(--color-accent)]`.</action>
<acceptance_criteria>
- `resources/css/app.css` contains `.heritage-card` class definition
- `.heritage-card` references `var(--color-warm-border)`
- `.heritage-card` includes `border-2`, `rounded-xl`, `shadow-md` classes
- `.heritage-card` includes hover state with `hover:shadow-lg`
</acceptance_criteria>
</task>

---

## Wave 2: Logo & Favicon Creation
**depends_on:** none
**files_modified:** `public/img/trorkol-logo.svg`, `public/img/favicon/favicon-16x16.png`, `public/img/favicon/favicon-32x32.png`, `public/img/favicon/favicon-96x96.png`, `resources/views/components/svg/trorkol-logo.blade.php`
**autonomous:** true

<task id="2.1" requirements="BRAND-01">
<read_first>resources/views/components/svg/genealogy.blade.php, public/img/genealogy.svg</read_first>
<action>Create `public/img/trorkol-logo.svg` — an inline SVG containing: (1) a simple tree silhouette using path elements with brown trunk (`#8B6914`) and green canopy (`#4C9343`), (2) the text "Trorkol" next to the tree. Use a viewBox of `0 0 200 60` for horizontal layout. Also create `resources/views/components/svg/trorkol-logo.blade.php` Blade component wrapping the SVG with `{!! $attributes !!}` support, matching the pattern of the existing `genealogy.blade.php` component.</action>
<acceptance_criteria>
- `public/img/trorkol-logo.svg` exists and contains `<svg` with `<path` elements using `#8B6914` and `#4C9343` fill colors
- `public/img/trorkol-logo.svg` contains the text "Trorkol" (via `<text>` element or embedded path)
- `resources/views/components/svg/trorkol-logo.blade.php` exists and contains `{!! $attributes !!}` and `viewBox`
- SVG renders as a recognizable tree silhouette at 16x16 pixels
</acceptance_criteria>
</task>

<task id="2.2" requirements="BRAND-03">
<read_first>public/img/favicon/favicon-16x16.png, public/img/favicon/favicon-32x32.png, public/img/favicon/favicon-96x96.png</read_first>
<action>Create favicon PNG files at 16x16, 32x32, and 96x96 sizes using the tree silhouette from the logo (tree only, no text). Use brown trunk `#8B6914` and green canopy `#4C9343` on a `#FFF8F0` warm background. Replace the existing favicon files at `public/img/favicon/`.</action>
<acceptance_criteria>
- `public/img/favicon/favicon-16x16.png` exists and is a different file hash than before
- `public/img/favicon/favicon-32x32.png` exists and is a different file hash than before
- `public/img/favicon/favicon-96x96.png` exists and is a different file hash than before
- All three files are PNG format
</acceptance_criteria>
</task>

---

## Wave 3: Khmer Translations
**depends_on:** none
**files_modified:** `lang/km/app.php`, `lang/km/auth.php`, `lang/km/person.php`, `lang/km/team.php`, `lang/km/birthday.php`, `lang/km/settings.php`
**autonomous:** true

<task id="3.1" requirements="COPY-01,COPY-02,COPY-04">
<read_first>lang/km/app.php, lang/en/app.php</read_first>
<action>Replace every English string value in `lang/km/app.php` with its Khmer Unicode translation. All keys must have actual Khmer text (not English). Preserve all `:variable` placeholders, `<span>` HTML tags, and PHP array structure exactly. Example translations: `'home' => 'ទំព័រដើម'`, `'search' => 'ស្វែងរក'`, `'help' => 'ជំនួយ'`, `'about' => 'អំពី'`, `'menu' => 'ម៉ឺនុយ'`, `'save' => 'រក្សាទុក'`, `'cancel' => 'បោះបង់'`, `'delete' => 'លុប'`, `'contact' => 'ទំនាក់ទំនង'`, `'language' => 'ភាសា'`.</action>
<acceptance_criteria>
- `lang/km/app.php` contains `'home' => 'ទំព័រដើម'` (not `'Home'`)
- `lang/km/app.php` contains `'search' => 'ស្វែងរក'`
- `lang/km/app.php` contains `'help' => 'ជំនួយ'`
- `lang/km/app.php` contains `'save' => 'រក្សាទុក'`
- `lang/km/app.php` contains `'cancel' => 'បោះបង់'`
- No key has an identical English value to `lang/en/app.php` (except for HTML-tagged strings preserving `:variable` placeholders)
- All keys from `lang/en/app.php` are present in `lang/km/app.php`
</acceptance_criteria>
</task>

<task id="3.2" requirements="COPY-01,COPY-02">
<read_first>lang/km/auth.php, lang/en/auth.php</read_first>
<action>Replace every English string value in `lang/km/auth.php` with its Khmer Unicode translation. All keys must have actual Khmer text. Preserve `:variable` placeholders exactly. Example translations: `'login' => 'ចូល'`, `'logout' => 'ចាកចេញ'`, `'register' => 'ចុះឈ្មោះ'`, `'password' => 'ពាក្យសម្ងាត់'`, `'email' => 'អ៊ីមែល'`, `'forgot_password' => 'ភ្លេចពាក្យសម្ងាត់?'`, `'confirm' => 'បញ្ជាក់'`, `'role' => 'តួនាទី'`, `'permissions' => 'សិទ្ធិ'`.</action>
<acceptance_criteria>
- `lang/km/auth.php` contains `'login' => 'ចូល'`
- `lang/km/auth.php` contains `'logout' => 'ចាកចេញ'`
- `lang/km/auth.php` contains `'register' => 'ចុះឈ្មោះ'`
- `lang/km/auth.php` contains `'password' => 'ពាក្យសម្ងាត់'`
- No key has an identical English value to `lang/en/auth.php` (except for complex HTML/placeholder strings)
- All keys from `lang/en/auth.php` are present
</acceptance_criteria>
</task>

<task id="3.3" requirements="COPY-03">
<read_first>lang/km/person.php, lang/en/person.php</read_first>
<action>Replace every English string value in `lang/km/person.php` with its Khmer Unicode translation. All keys must have actual Khmer text. Preserve `[0,1]` plural syntax and `:variable` placeholders exactly. Example translations: `'person' => 'មនុស្ស'`, `'people' => 'មនុស្ស'`, `'father' => 'ឪពុក'`, `'mother' => 'ម្តាយ'`, `'children' => 'កូន'`, `'firstname' => 'នាមខ្លួន'`, `'surname' => 'នាមត្រកូល'`, `'birth' => 'កំណើត'`, `'death' => 'មរណភាព'`, `'photo' => 'រូបថត'`, `'files' => 'ឯកសារ'`, `'age' => 'អាយុ'`.</action>
<acceptance_criteria>
- `lang/km/person.php` contains `'father' => 'ឪពុក'`
- `lang/km/person.php` contains `'mother' => 'ម្តាយ'`
- `lang/km/person.php` contains `'children' => 'កូន'`
- `lang/km/person.php` contains `'firstname' => 'នាមខ្លួន'`
- `lang/km/person.php` contains `'surname' => 'នាមត្រកូល'`
- No key has an identical English value to `lang/en/person.php` (except plural syntax and placeholders)
- All keys from `lang/en/person.php` are present
</acceptance_criteria>
</task>

<task id="3.4" requirements="COPY-01">
<read_first>lang/km/team.php, lang/en/team.php</read_first>
<action>Replace every English string value in `lang/km/team.php` with Khmer Unicode translation. Preserve `:variable` placeholders exactly. Example: `'team' => 'ក្រុម'`, `'teams' => 'ក្រុម'`, `'create' => 'បង្កើត'`, `'settings' => 'ការកំណត់'`, `'switch' => 'ប្តូរ'`, `'manage' => 'គ្រប់គ្រង'`, `'owner' => 'ម្ចាស់'`, `'member' => 'សមាជិក'`.</action>
<acceptance_criteria>
- `lang/km/team.php` contains `'team' => 'ក្រុម'`
- `lang/km/team.php` contains `'create' => 'បង្កើត'`
- `lang/km/team.php` contains `'member' => 'សមាជិក'`
- All keys from `lang/en/team.php` are present with Khmer values
</acceptance_criteria>
</task>

<task id="3.5" requirements="COPY-01,COPY-04">
<read_first>lang/km/birthday.php, lang/en/birthday.php</read_first>
<action>Replace every English string value in `lang/km/birthday.php` with Khmer Unicode translation. Example: `'birthdays' => 'ថ្ងៃកំណើត'`, `'today' => 'ថ្ងៃនេះ'`, `'upcoming' => 'នាពេលខាងមុខ'`, `'past' => 'កន្លងមក'`.</action>
<acceptance_criteria>
- `lang/km/birthday.php` contains `'birthdays' => 'ថ្ងៃកំណើត'`
- All keys from `lang/en/birthday.php` are present with Khmer values
</acceptance_criteria>
</task>

<task id="3.6" requirements="COPY-01">
<read_first>lang/km/settings.php, lang/en/settings.php</read_first>
<action>Replace every English string value in `lang/km/settings.php` with Khmer Unicode translation. Preserve all `:variable` placeholders.</action>
<acceptance_criteria>
- All keys from `lang/en/settings.php` are present with Khmer values in `lang/km/settings.php`
</acceptance_criteria>
</task>

---

## Wave 4: Logo Integration & Responsive Layout
**depends_on:** Wave 1, Wave 2
**files_modified:** `resources/views/navigation-menu.blade.php`, `resources/views/components/authentication-card-logo.blade.php`, `resources/views/layouts/partials/footer.blade.php`
**autonomous:** false

<task id="4.1" requirements="BRAND-02">
<read_first>resources/views/navigation-menu.blade.php, resources/views/components/svg/trorkol-logo.blade.php</read_first>
<action>In `navigation-menu.blade.php`, replace line 8 `<x-svg.genealogy class="size-12 ...` with `<x-svg.trorkol-logo class="h-10 w-auto fill-primary-default dark:fill-primary-default drop-shadow-md group-hover:fill-accent-default" alt="Trorkol" />`. In `authentication-card-logo.blade.php`, replace `genealogy.svg` reference with `trorkol-logo.svg` and update alt text to "Trorkol Genealogy".</action>
<acceptance_criteria>
- `navigation-menu.blade.php` contains `<x-svg.trorkol-logo` (not `<x-svg.genealogy`)
- `authentication-card-logo.blade.php` contains `trorkol-logo.svg` (not `genealogy.svg`)
- Logo appears with `alt="Trorkol"` or similar descriptive text
</acceptance_criteria>
</task>

<task id="4.2" requirements="BRAND-02,COPY-02">
<read_first>resources/views/layouts/partials/footer.blade.php, resources/views/components/svg/trorkol-logo.blade.php</read_first>
<action>In `footer.blade.php`, line 38, replace `<x-svg.genealogy class="size-48 ...` with `<x-svg.trorkol-logo class="h-24 w-auto fill-dark dark:fill-neutral-400 hover:fill-primary-300 dark:hover:fill-primary-300" alt="Trorkol" />`. Update the contact information in lines 79-88 to use generic placeholder values appropriate for family use.</action>
<acceptance_criteria>
- `footer.blade.php` contains `<x-svg.trorkol-logo` (not `<x-svg.genealogy`)
- Footer contact section has generic placeholder values (not hardcoded personal data)
</acceptance_criteria>
</task>

<task id="4.3" requirements="DESIGN-04">
<read_first>resources/views/layouts/app.blade.php, resources/css/app.css, resources/views/navigation-menu.blade.php</read_first>
<action>Verify that all modified template files maintain responsive behavior. Confirm `app.blade.php` contains `max-w-7xl mx-auto` on main content. Confirm `navigation-menu.blade.php` contains `md:hidden` and `md:flex` responsive breakpoints. Confirm hamburger menu button exists for mobile. Ensure no Tailwind responsive prefix classes were removed from any modified file.</action>
<acceptance_criteria>
- `app.blade.php` contains `max-w-7xl mx-auto` on main content
- `navigation-menu.blade.php` contains `md:hidden` and `md:flex` responsive breakpoints
- `navigation-menu.blade.php` hamburger menu button exists for mobile (`@click="open = ! open"`)
- No Tailwind responsive prefix classes were removed from any modified file
</acceptance_criteria>
</task>

---

## Wave 5: Typography & Font Configuration
**depends_on:** Wave 1
**files_modified:** `resources/views/layouts/app.blade.php`, `resources/css/app.css`
**autonomous:** true

<task id="5.1" requirements="TYPE-01">
<read_first>resources/views/layouts/app.blade.php, tailwind.config.js</read_first>
<action>In `app.blade.php`, verify the Google Fonts link on line 24 includes `display=swap` parameter for better loading performance: the URL should be `https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&family=Koulen&display=swap`. Verify `tailwind.config.js` contains `fontFamily.sans: ['Hanuman', ...defaultTheme.fontFamily.sans]` and `fontFamily.koulen: ['Koulen', 'sans-serif']` — no changes needed if already present. Confirm the link still works after Wave 1 CSS changes by running the build.</action>
<acceptance_criteria>
- `app.blade.php` contains Google Fonts link with `Hanuman:wght@400;700` and `Koulen` and `display=swap`
- `tailwind.config.js` contains `sans: ['Hanuman', ...defaultTheme.fontFamily.sans]`
- `tailwind.config.js` contains `koulen: ['Koulen', 'sans-serif']`
- Font declarations remain valid after all CSS changes (verified via build)
</acceptance_criteria>
</task>

<task id="5.2" requirements="TYPE-02,TYPE-03">
<read_first>resources/css/app.css, tailwind.config.js</read_first>
<action>In `resources/css/app.css`, add a `@layer base` block defining the heading hierarchy: `h1 { @apply text-4xl font-bold tracking-tight; }`, `h2 { @apply text-2xl font-semibold tracking-tight; }`, `h3 { @apply text-xl font-semibold; }`, `h4 { @apply text-lg font-medium; }`. Set base `html { font-size: 100%; }` (16px) which satisfies WCAG AA minimum. Add `body { @apply text-base leading-relaxed; }` for comfortable reading with Khmer text.</action>
<acceptance_criteria>
- `resources/css/app.css` contains `@layer base` block
- `resources/css/app.css` contains `h1` rule with `text-4xl` and `font-bold`
- `resources/css/app.css` contains `h2` rule with `text-2xl` and `font-semibold`
- `resources/css/app.css` contains `h3` rule with `text-xl` and `font-semibold`
- `resources/css/app.css` contains `html { font-size: 100%; }` or equivalent
- `resources/css/app.css` contains `body` rule with `text-base`
</acceptance_criteria>
</task>

---

## Wave 6: Heritage Styling & Assets
**depends_on:** Wave 1, Wave 2
**files_modified:** `resources/views/components/svg/empty-state.blade.php`, `resources/views/components/under-construction.blade.php`, `resources/css/app.css`, `resources/views/components/image/photo.blade.php`
**autonomous:** false

<task id="6.1" requirements="ASSET-02">
<read_first>resources/views/components/under-construction.blade.php, resources/views/components/svg/person-no-image.blade.php</read_first>
<action>Create `resources/views/components/svg/empty-state.blade.php` — a Blade component SVG illustration showing a simple tree with empty/placeholder appearance, using warm brown trunk (`#A67B5B`) and muted green canopy (`#8BA888`) on a cream background circle (`#FFF8F0`). The SVG should be 200x200 viewBox. Include `{!! $attributes !!}` for flexible sizing, matching the pattern of `person-no-image.blade.php`.</action>
<acceptance_criteria>
- `resources/views/components/svg/empty-state.blade.php` exists with `{!! $attributes !!}` and `viewBox="0 0 200 200"`
- SVG uses `#A67B5B` and `#8BA888` fill colors
- Component follows the same Blade SVG pattern as `person-no-image.blade.php`
</acceptance_criteria>
</task>

<task id="6.2" requirements="ASSET-03,DESIGN-03">
<read_first>resources/css/app.css, resources/views/components/image/photo.blade.php</read_first>
<action>In `resources/css/app.css`, add image styling utilities inside `@layer utilities`: `.img-warm-border` applying `border-2 border-[#D4B896] rounded-lg shadow-sm`, `.img-heritage-frame` applying `border-4 border-[#8B6914]/30 rounded-xl p-1 bg-gradient-to-br from-[#FFF8F0] to-[#F5E6D3]`. Update `resources/views/components/image/photo.blade.php` to add `rounded-lg shadow-sm border border-[#D4B896]/50` classes to the default image rendering.</action>
<acceptance_criteria>
- `resources/css/app.css` contains `.img-warm-border` utility class
- `resources/css/app.css` contains `.img-heritage-frame` utility class
- `resources/views/components/image/photo.blade.php` contains `rounded-lg` and border styling classes
</acceptance_criteria>
</task>

<task id="6.3" requirements="ASSET-01,COPY-02">
<read_first>resources/css/app.css</read_first>
<action>In `resources/css/app.css`, add a `.hero-welcome` utility class inside `@layer utilities`: `@apply relative overflow-hidden bg-gradient-to-br from-[#FFF8F0] via-white to-[#F5E6D3] dark:from-gray-900 dark:via-gray-800 dark:to-[#1A1510] rounded-2xl p-8 shadow-lg border border-[#D4B896]/30;`. This class will be available for Blade views to use on welcome/hero sections.</action>
<acceptance_criteria>
- `resources/css/app.css` contains `.hero-welcome` utility class definition
- `.hero-welcome` includes `bg-gradient-to-br` with warm color values
- `.hero-welcome` includes `dark:` variants for dark mode
- `.hero-welcome` includes `rounded-2xl`, `p-8`, `shadow-lg`
</acceptance_criteria>
</task>

---

## Wave 7: Build Verification
**depends_on:** Wave 1, Wave 2, Wave 4, Wave 5, Wave 6
**files_modified:** none (verification only)
**autonomous:** false

<task id="7.1" requirements="DESIGN-01,DESIGN-02,DESIGN-03">
<read_first>vite.config.js, tailwind.config.js, resources/css/app.css</read_first>
<action>Run `npm run build` (or `npx vite build`) to verify that the Tailwind configuration compiles without errors and the new color palette, CSS variables, and utility classes are included in the output. Check that the build output does not contain warnings about missing colors or invalid configuration.</action>
<acceptance_criteria>
- `npm run build` exits with code 0
- Build output does not contain "error" or "Error" strings
- Generated CSS file in `public/build/` contains references to `#8B6914` (primary color)
</acceptance_criteria>
</task>

<task id="7.2" requirements="all">
<read_first>config/tallstackui.php</read_first>
<action>Run `php artisan route:list` to verify all routes resolve correctly after template changes. Run `php artisan view:clear && php artisan view:cache` to verify all Blade templates compile without errors, including the new `trorkol-logo.blade.php` and `empty-state.blade.php` components. Verify TallStackUI integration: `config/tallstackui.php` `color_classes_namespace` is empty (no custom color classes), so TallStackUI components automatically inherit the new `primary.default: #8B6914` from Tailwind theme. If `color_classes_namespace` were set, custom classes in `App\View\Components\TallStackUi\Colors` would need manual updating.</action>
<acceptance_criteria>
- `php artisan route:list` exits with code 0
- `php artisan view:cache` exits with code 0
- No Blade compilation errors in output
- `config/tallstackui.php` `color_classes_namespace` is empty or its classes reference Tailwind theme colors (not hardcoded hex)
</acceptance_criteria>
</task>

---

## Revision Notes (2026-03-19)

All 7 checker issues resolved:

**Critical:**
1. All 6 Khmer `lang/km/*.php` files now contain actual Khmer Unicode strings (not English copies). Verified against `lang/en/*.php` counterparts.
2. `resources/views/components/svg/genealogy.blade.php` line 13: `fill="#ff0000"` changed to `fill="#8B6914"` (brand warm brown). This SVG is still used in `footer.blade.php` line 38 and `navigation-menu.blade.php` line 8 until tasks 4.1/4.2 replace `<x-svg.genealogy>` with `<x-svg.trorkol-logo>`. The component is not deleted — it remains as a fallback.
3. `footer.blade.php` social links: removed personal Twitter (`Kreaweb_be`), YouTube channel ID (`UClUVszEUeb-nY7qM00ERCHg`), and GitHub (`MGeurts`) — all now point to platform homepages. Contact section already uses generic placeholders.

**Medium:**
4. TallStackUI color integration: `config/tallstackui.php:37` `color_classes_namespace` is empty — no custom color classes exist in `App\View\Components\TallStackUi\Colors`. TallStackUI components (`<x-ts-button>`, `<x-ts-card>`, `<x-ts-input>`) reference Tailwind theme colors directly, so changing `primary.default` in `tailwind.config.js` cascades automatically. Added explicit verification to task 7.2.
5. Task 5.1 acceptance criteria wording updated to verify Google Fonts link *still works after changes*.
6. Task 1.2 acceptance criteria updated to include `--color-accent` usage in `.glass-card` border.
7. `public/img/genealogy.svg` is intentionally left as-is (not deleted) since it's the original favicon source. Tasks 4.1/4.2 replace Blade references; the file can be cleaned up in a future phase.

---

## Verification Criteria
1. Open the app in a browser — the header shows the Trorkol tree logo with "Trorkol" text
2. Warm brown/amber colors appear on interactive elements (buttons, links, focus rings)
3. Cards and containers have warm border colors (not default gray)
4. Switch to Khmer locale — all navigation labels, buttons, and page headings display Khmer Unicode text
5. Favicon in browser tab shows the tree-themed icon
6. Responsive layout: hamburger menu works on mobile, full nav on desktop
7. Dark mode toggle works with warm-tinted dark backgrounds
8. `npm run build` completes without errors
9. `php artisan view:cache` completes without errors
