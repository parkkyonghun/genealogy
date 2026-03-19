# Genealogy Application - Design & Implementation Summary

Quick reference guide for the Khmer Genealogy application design system.

---

## 1. Recommended Tech Approach

### Stack Overview

| Package | Version | Purpose |
|---------|---------|---------|
| Laravel | ^11.42 | PHP Framework |
| Livewire | ^3.5 | Reactive components |
| Jetstream | ^5.3 | Authentication scaffolding |
| TallStackUI | ^2.0-beta | Component library |
| Tailwind CSS | ^3.4.14 | Utility-first CSS |
| Vite | ^6.1 | Build tool |
| Filament | ^3.2 | Admin panel |

### Warm Tailwind Theme Configuration

**Recommended Approach: CSS Variables + Tailwind Theme Extension**

```javascript
// tailwind.config.js
theme: {
    extend: {
        colors: {
            primary: {
                DEFAULT: '#A50021',    // Rich Temple Red
                50: '#fdf2f4',
                // ... full scale
            },
            secondary: {
                DEFAULT: '#F2E8C9',   // Sandstone
            },
            accent: {
                DEFAULT: '#FFC107',   // Golden Apsara
            },
        },
        fontFamily: {
            sans: ['Hanuman', ...defaultTheme.fontFamily.sans],
            koulen: ['Koulen', 'sans-serif'],
        },
    },
},
```

**Color Palette Options:**

| Theme | Primary | Secondary | Accent | Background |
|-------|---------|-----------|--------|------------|
| **Heritage Warm** | `#B87333` (Copper) | `#F5E6D3` (Warm Cream) | `#C9A227` (Antique Gold) | `#FFF8F0` (Warm White) |
| **Natural Earth** | `#8B5A2B` (Saddle Brown) | `#E8DFD0` (Parchment) | `#6B8E23` (Olive Green) | `#FAF6F1` (Off White) |
| **Stone & Amber** | `#d97706` (Warm Amber) | `#78716c` (Medium Stone) | `#d97706` (Amber) | `#fafaf9` (Warm White) |

### TallStackUI Personalization

**Soft Personalization (Recommended)** - In `app/Providers/AppServiceProvider.php`:

```php
TallStackUi::personalize()
    ->form('input')
    ->block('input.base', 'w-full rounded-lg border-stone-300');

TallStackUi::personalize()
    ->button()
    ->block('base', 'rounded-lg font-medium');

TallStackUi::personalize()
    ->alert()
    ->block('wrapper', 'rounded-xl border-l-4');
```

### Key Files to Customize

| Purpose | File | Action |
|---------|------|--------|
| Tailwind Config | `tailwind.config.js` | Add warm color palette |
| CSS Entry | `resources/css/app.css` | Add custom utilities, CSS variables |
| Main Layout | `resources/views/layouts/app.blade.php` | Customize background, fonts |
| Navigation | `resources/views/navigation-menu.blade.php` | Warm theme styling |
| TallStackUI | `AppServiceProvider::boot()` | Soft personalization |

---

## 2. Table Stakes Features

Essential features for any viable application.

### Clean Navigation

| Feature | Implementation |
|---------|----------------|
| Persistent Navigation | Fixed header with key sections (Tree, Search, Profile) |
| Breadcrumb Navigation | Show current location in hierarchy |
| Responsive Hamburger Menu | Mobile-first collapsible nav |
| Clear CTAs | Consistent placement across pages |
| Skip Navigation Links | Accessibility requirement |

### Readable Typography

| Requirement | Best Practice |
|-------------|---------------|
| Font Size | Minimum 16px body, 18px+ for elderly accessibility |
| Contrast Ratio | WCAG AA minimum (4.5:1), 7:1 for AAA |
| Line Height | 1.5-1.6 for body text |
| Scalable Units | Use rem/em, not px |

### Khmer Language Support

| Aspect | Implementation |
|--------|----------------|
| Font Selection | Hanuman (body), Koulen (decorative headings) |
| Font Loading | Google Fonts with Khmer support |
| Direction | LTR (Khmer is NOT RTL) |
| Font Sizing | Khmer text may need 1.1x larger sizes |

```css
/* Khmer Typography */
body[lang="km"] {
  font-family: 'Khmer OS Battambang', 'Hanuman', system-ui, sans-serif;
  font-size: 1.1em;
  line-break: loose;
  word-break: keep-all;
}
```

### Basic Accessibility (WCAG 2.1 AA)

- Full keyboard navigation
- Proper ARIA labels and landmarks
- Visible focus states
- Minimum 44x44px touch targets on mobile

---

## 3. Differentiating Features

Features that create emotional connection beyond basic functionality.

### Warm Color Schemes

**Palette Direction: Heritage Warmth**

| Color Role | Recommendation | Hex |
|------------|----------------|-----|
| Primary | Terracotta, warm amber, burgundy | `#B87333` |
| Secondary | Cream, ivory, soft sage | `#F5E6D3` |
| Accent | Muted gold, dusty rose | `#C9A227` |
| Background | Warm white, parchment tones | `#FFF8F0` |
| Text | Warm charcoal (not pure black) | `#3D3531` |

### Heritage Aesthetics

| Element | Implementation |
|---------|----------------|
| Subtle Textures | Paper grain, linen backgrounds at low opacity |
| Elegant Borders | Double lines, ornamental dividers |
| Classic Typography | Optional serif fonts for headings |
| Vintage Accents | Subtle flourishes, heritage-style badges |
| Muted Photo Filters | Sepia, warm tones for historical photos |

### Family-Oriented UI Patterns

| Feature | Description |
|---------|-------------|
| Progressive Profiling | Minimal info first, expand over time |
| Quick Add Mode | Fast entry without full form |
| Family Sharing | Invite relatives with role-based permissions |
| Memory Preservation | Stories attached to profiles |
| Activity Feed | Recent family contributions |

### Tree Visualization

| Type | Best For |
|------|----------|
| Top-down Hierarchical | Traditional family view, clear generations |
| Horizontal Fan Chart | Showing siblings and spouses |
| Circular/Radial | Visual impact, smaller trees |
| Timeline View | Chronological life events |

---

## 4. Critical Pitfalls

### Pitfall 1: Hardcoded Colors

**WARNING**: Never hardcode colors directly. Creates maintenance nightmares.

| Bad Practice | Good Practice |
|--------------|---------------|
| `bg-blue-500 text-white` | `bg-primary text-on-primary` |
| `#3B82F6` scattered in views | CSS variables defined once |

**Prevention:**
```css
:root {
  --color-primary: #B87333;
  --color-surface: #F5E6D3;
}
```

### Pitfall 2: Missing Translations

**WARNING**: Missing keys display raw text to users.

| Warning Sign | Prevention |
|--------------|------------|
| Keys like "messages.welcome" visible | Define all keys in `resources/lang/` |
| Inconsistent translations | Use consistent naming conventions |
| Missing Khmer strings | Add to `resources/lang/km/` |

**Check for missing keys:**
```bash
php artisan translation:check
```

### Pitfall 3: Khmer Font Issues

**WARNING**: Khmer has unique rendering requirements.

| Problem | Solution |
|---------|----------|
| Characters as boxes | Use Khmer Unicode fonts (Hanuman, Khmer OS) |
| Line breaking | `word-break: keep-all` (NOT break-word) |
| Wrong glyphs | Include full Unicode range: `U+1780-17FF` |
| Vertical text | Khmer must never be vertical |

**Correct implementation:**
```css
.khmer-text {
  font-family: 'Hanuman', 'Khmer OS Battambang', system-ui, sans-serif;
  line-break: loose;
  word-break: keep-all;
  -webkit-font-smoothing: antialiased;
}
```

### Pitfall 4: Inconsistent Design

| Problem | Prevention |
|---------|------------|
| Different button styles | Use component classes consistently |
| Inconsistent spacing | Define spacing tokens in tailwind.config.js |
| Color variations | Centralize colors via CSS variables |

**Create reusable components:**
```blade
<x-button variant="primary">Save</x-button>
<x-card>{{ $slot }}</x-card>
```

### Pitfall 5: Performance Issues

| Issue | Solution |
|-------|----------|
| Large CSS files | Configure Tailwind content paths properly |
| FOIT/FOUT fonts | Use WOFF2, subset fonts, `font-display: swap` |
| Layout shifts | Define explicit dimensions and aspect ratios |

---

## Quick Reference Checklist

### Before Going to Production

- [ ] All colors use CSS variables and design tokens
- [ ] CSS purging configured and tested
- [ ] All translation keys defined
- [ ] Khmer fonts properly configured
- [ ] Warm theme consistently applied
- [ ] Images optimized with lazy loading
- [ ] Favicon and OG images set up

### Build Commands

```bash
# Development
npm run dev

# Production
npm run build

# Clear caches
php artisan optimize:clear
```

---

*Document Version: 1.0*
*Generated: March 2026*
