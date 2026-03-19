# Common Pitfalls in Tailwind CSS Theme Customization and Laravel Views

A comprehensive guide to avoiding common mistakes when building custom designs with Tailwind CSS and Laravel Blade templates.

---

## Table of Contents

1. [Hardcoding Colors Instead of Using CSS Variables](#1-hardcoding-colors-instead-of-using-css-variables)
2. [Not Purging Unused CSS Properly](#2-not-purging-unused-css-properly)
3. [Overwriting Template Views Incorrectly](#3-overwriting-template-views-incorrectly)
4. [Missing Language Strings in Localization Files](#4-missing-language-strings-in-localization-files)
5. [Inconsistent Design Across Pages](#5-inconsistent-design-across-pages)
6. [Performance Issues from Too Many Custom Fonts](#6-performance-issues-from-too-many-custom-fonts)
7. [Common Khmer Localization Mistakes](#7-common-khmer-localization-mistakes)
8. [Logo and Image Sizing Issues](#8-logo-and-image-sizing-issues)

---

## 1. Hardcoding Colors Instead of Using CSS Variables

### Overview

Hardcoding colors directly into your Tailwind classes or CSS files creates maintenance nightmares and breaks theming capabilities. When colors are scattered throughout your codebase, changing your brand's color scheme requires hunting through hundreds of files.

### Warning Signs

- **Color values scattered across multiple files**: Finding `#3B82F6`, `#2563EB`, and similar hex codes repeated throughout your codebase
- **Inability to switch themes**: Dark mode requires editing individual components instead of toggling a single CSS class
- **Design token duplication**: The same color defined in multiple places with slight variations
- **Theme inconsistencies**: Button colors that don't match card headers because they were set independently
- **Difficulty updating brand colors**: A rebrand requires find-and-replace operations that risk missing instances

### Prevention Strategies

**Use CSS variables for all theme colors:**

```css
/* In your CSS file (Tailwind v4) */
@theme {
  --color-primary-50: #eff6ff;
  --color-primary-100: #dbeafe;
  --color-primary-500: #3b82f6;
  --color-primary-600: #2563eb;
  --color-primary-900: #1e3a8a;
}

/* Or in tailwind.config.js (Tailwind v3) */
module.exports = {
  theme: {
    extend: {
      colors: {
        primary: {
          50: 'var(--color-primary-50)',
          100: 'var(--color-primary-100)',
          500: 'var(--color-primary-500)',
          600: 'var(--color-primary-600)',
          900: 'var(--color-primary-900)',
        }
      }
    }
  }
}
```

**Implement semantic color tokens:**

```css
:root {
  --color-background: #ffffff;
  --color-surface: #f8fafc;
  --color-text-primary: #0f172a;
  --color-text-secondary: #64748b;
  --color-border: #e2e8f0;
  --color-accent: #3b82f6;
}

.dark {
  --color-background: #0f172a;
  --color-surface: #1e293b;
  --color-text-primary: #f8fafc;
  --color-text-secondary: #94a3b8;
  --color-border: #334155;
  --color-accent: #60a5fa;
}
```

**Use semantic utility classes:**

```html
<!-- Instead of this -->
<div class="bg-blue-500 text-white">Content</div>

<!-- Do this -->
<div class="bg-primary text-on-primary">Content</div>
```

**Create a centralized design tokens file:**

```json
{
  "colors": {
    "primary": {
      "50": "#eff6ff",
      "500": "#3b82f6",
      "900": "#1e3a8a"
    },
    "neutral": {
      "100": "#f5f5f5",
      "900": "#171717"
    }
  }
}
```

---

## 2. Not Purging Unused CSS Properly

### Overview

Tailwind CSS generates utility classes for your entire design system, which can result in massive CSS files (sometimes 3-5MB or more) if not properly configured. Purging removes unused utilities, keeping your production CSS lean and fast.

### Warning Signs

- **Massive CSS file sizes in production**: CSS files exceeding 500KB uncompressed
- **Slow initial page loads**: Users download unnecessary styles
- **Long Time to First Byte (TTFB)**: Server takes time serving large files
- **Poor Lighthouse performance scores**: Especially the "CSS load time" metric
- **Development mode works fine, production is slow**: Indicates missing purge configuration
- **Using arbitrary values extensively**: `bg-[#somecolor]` values aren't detected by purgers

### Prevention Strategies

**Configure Tailwind's content paths correctly (Tailwind v3):**

```javascript
// tailwind.config.js
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './resources/**/*.tsx',
    './app/**/*.php',  // Include PHP files
    './config/**/*.php', // Include config files
  ],
  // Only enable JIT in production for proper purging
  mode: process.env.NODE_ENV === 'production' ? 'jit' : undefined,
}
```

**Configure Tailwind v4 content:**

```css
/* In your CSS file */
@source "../resources/**/*.blade.php";
@source "../resources/**/*.js";
@source "..//**/*.vue";
```

**Use safelist for dynamic classes:**

```javascript
// tailwind.config.js
module.exports = {
  content: ['./resources/**/*.blade.php'],
  safelist: [
    // Dynamic classes generated at runtime
    'bg-primary',
    'bg-secondary',
    {
      pattern: /bg-(red|blue|green|yellow)-\d+/,
    },
  ],
}
```

**Use purgecss options for edge cases:**

```javascript
module.exports = {
  content: {
    files: [
      './resources/**/*.blade.php',
    ],
    extract: {
      // Help purger understand custom patterns
      html: (content) => content.match(/[^<>"'`\s]*[^<>"'`\s:]/g) || [],
    }
  }
}
```

**Verify production builds:**

```bash
# Check your compiled CSS size
ls -lh public/build/*.css

# Use PurgeCSS CLI to analyze
npx purgecss --config purgecss.config.js
```

**Set appropriate purge thresholds:**

```javascript
module.exports = {
  corePlugins: {
    // Disable rarely used utilities if not needed
    aspectRatio: false,
    grayscale: true, // Keep if using image filters
  }
}
```

---

## 3. Overwriting Template Views Incorrectly

### Overview

Laravel's Blade templating system allows overriding package views, but doing it incorrectly can lead to lost customizations after updates, broken layouts, or difficult-to-maintain code.

### Warning Signs

- **Customizations lost after package updates**: You've edited vendor files directly
- **"View not found" errors**: Incorrect view path resolution
- **Changes don't take effect**: Cached views or wrong override location
- **Inconsistent template hierarchy**: Child views not properly extending layouts
- **@section/@yield mismatches**: Section names don't match between layout and child views
- **Undefined variable notices**: Variables expected by parent layout not provided by child

### Prevention Strategies

**Understand Laravel's view lookup order:**

Laravel searches views in this order:
1. `resources/views/vendor/{package}/` (custom overrides)
2. `vendor/{package}/resources/views/` (package defaults)

**Use vendor:publish correctly:**

```bash
# Publish all package assets
php artisan vendor:publish

# Publish specific package views
php artisan vendor:publish --provider="Vendor\Package\ServiceProvider" --tag=views

# Publish only specific tag
php artisan vendor:publish --tag=passport-views
```

**Structure your overrides properly:**

```
resources/views/
├── vendor/
│   ├── passport/
│   │   ├── authorize.blade.php      # Override this specific file
│   │   └── profile.blade.php
│   └── first-party-package/
│       └── custom-view.blade.php
```

**Never edit vendor files directly:**

```php
// BAD: Editing vendor files directly
// vendor/laravel/passport/resources/views/authorize.blade.php

// GOOD: Copy to your resources/views/vendor directory
// resources/views/vendor/passport/authorize.blade.php
```

**Use @overwrite vs @stop correctly:**

```blade
{{-- Child view using @overwrite to replace parent section --}}
@section('sidebar')
    Custom sidebar content
@overwrite

{{-- NOT @stop, which would APPEND to parent --}}
{{-- @stop is for ending a section that extends parent --}}
```

**Register custom view paths in ServiceProvider:**

```php
// In AppServiceProvider or custom ServiceProvider
public function boot(): void
{
    // Add custom views path with namespace
    $this->loadViewsFrom(
        resource_path('views/custom-package'),
        'custom-package'
    );
}
```

**Clear view cache during development:**

```bash
# Clear all caches
php artisan optimize:clear

# Or specifically view cache
php artisan view:clear

# Force recompile views
php artisan view:cache && php artisan view:clear
```

**Use Blade component inheritance properly:**

```php
// Child component
class AlertComponent extends Component
{
    // Extend parent's functionality
}

// Child blade view extending parent structure
@extends('layouts.app')
@section('content')
    <!-- Your custom content -->
@endsection
```

**Document your overrides:**

```php
// resources/views/vendor/package/authorize.blade.php
{{--
    OVERRIDE NOTICE
    This file overrides: vendor/package/views/authorize.blade.php
    Last package version: 1.2.3
    Customizations: [list your changes here]
    Last reviewed: 2024-01-15
--}}
```

---

## 4. Missing Language Strings in Localization Files

### Overview

Laravel's localization system requires all translation keys to be defined in language files. Missing translations cause keys to display instead of human-readable text, breaking user experience.

### Warning Signs

- **Keys displaying to users**: Seeing "messages.welcome" instead of translated text
- **Inconsistent translations**: Some pages translated, others showing keys
- **Runtime errors in logs**: Missing translation exceptions
- **Hardcoded strings mixed with translations**: Some pages use `__()`, others don't
- **Pluralization not working**: Wrong forms showing for counts
- **Missing language files**: Entire locale directories not created

### Prevention Strategies

**Define all translation keys properly:**

```php
// resources/lang/en/messages.php
return [
    'welcome' => 'Welcome to our application',
    'goodbye' => 'Goodbye, :name',  // With placeholder
    'items' => '{0} No items|{1} One item|[2,*] :count items',  // Plural
    'nested' => [
        'key' => 'Nested translation',
    ],
];
```

**Use consistent key naming conventions:**

```php
// Group related keys logically
return [
    'auth' => [
        'login' => 'Sign In',
        'logout' => 'Sign Out',
        'failed' => 'These credentials do not match our records.',
    ],
    'pagination' => [
        'previous' => '&laquo; Previous',
        'next' => 'Next &raquo;',
    ],
    'validation' => [
        'required' => 'The :attribute field is required.',
        'email' => 'The :attribute must be a valid email address.',
    ],
];
```

**Use JSON translations for simple keys:**

```json
// resources/lang/kh.json
{
    "Welcome": "ស្វាគមន៍",
    "Sign In": "ចូល",
    "Sign Out": "ចេញ"
}
```

**Scan for missing translations regularly:**

```bash
# Use Laravel Translation Manager
php artisan translation:find {locale}

# Or use a package like lost-in-translation
php artisan lost-in-translation:find en

# Check for missing keys programmatically
php artisan translation:check
```

**Use fallback locales:**

```php
// config/app.php
'fallback_locale' => 'en',

// Or in runtime
Lang::setFallback('en');
```

**Handle missing translations gracefully:**

```php
// In AppServiceProvider
public function boot(): void
{
    Lang::handleMissingTranslationKeys(function ($key, $locale, $fallback) {
        Log::warning("Missing translation: {$key} for locale {$locale}");
        return $fallback;
    });
}
```

**Use Blade directive with default:**

```blade
{{-- Provide fallback if key is missing --}}
@lang('messages.welcome')
{{-- Or --}}
{{ __('messages.welcome') ?: 'Welcome' }}

{{-- Conditional translation --}}
{{ trans_choice('messages.items', $count) ?? 'Items' }}
```

---

## 5. Inconsistent Design Across Pages

### Overview

Without a consistent design system, pages drift apart visually over time. Inconsistencies in spacing, typography, colors, and component usage confuse users and diminish professional appearance.

### Warning Signs

- **Different button styles across pages**: Various colors, sizes, and shapes
- **Inconsistent spacing**: Random margins and paddings
- **Typography inconsistencies**: Different font sizes for same-level headings
- **Mismatched border radius**: Some elements rounded, others sharp
- **Color variations**: Same semantic meaning, different colors
- **Inconsistent component patterns**: Mixed modal styles, card layouts, or navigation
- **Responsive breakpoints behave differently**: Layout shifts at different screen sizes

### Prevention Strategies

**Create a design system with consistent tokens:**

```javascript
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      spacing: {
        '18': '4.5rem',
        '22': '5.5rem',
      },
      borderRadius: {
        'DEFAULT': '0.5rem',
        'lg': '0.75rem',
        'xl': '1rem',
      },
      fontSize: {
        'xs': ['0.75rem', { lineHeight: '1rem' }],
        'sm': ['0.875rem', { lineHeight: '1.25rem' }],
        'base': ['1rem', { lineHeight: '1.5rem' }],
        'lg': ['1.125rem', { lineHeight: '1.75rem' }],
        'xl': ['1.25rem', { lineHeight: '1.75rem' }],
        '2xl': ['1.5rem', { lineHeight: '2rem' }],
      },
    }
  }
}
```

**Use component classes consistently:**

```css
/* Create reusable component classes */
.btn {
    @apply px-4 py-2 font-medium rounded-lg transition-colors;
}

.btn-primary {
    @apply bg-blue-600 text-white hover:bg-blue-700;
}

.btn-secondary {
    @apply bg-gray-200 text-gray-800 hover:bg-gray-300;
}

.card {
    @apply bg-white rounded-xl shadow-md p-6;
}

.card-header {
    @apply text-xl font-semibold mb-4 text-gray-900;
}
```

**Extract Blade components:**

```php
{{-- resources/views/components/button.blade.php --}}
@props(['variant' => 'primary', 'size' => 'md'])

@php
$classes = match($variant) {
    'primary' => 'bg-blue-600 text-white hover:bg-blue-700',
    'secondary' => 'bg-gray-200 text-gray-800 hover:bg-gray-300',
    'danger' => 'bg-red-600 text-white hover:bg-red-700',
    default => 'bg-blue-600 text-white hover:bg-blue-700',
};

$size = match($size) {
    'sm' => 'px-3 py-1 text-sm',
    'lg' => 'px-6 py-3 text-lg',
    default => 'px-4 py-2',
};
@endphp

<button {{ $attributes->merge(['class' => "{$classes} {$size} rounded-lg font-medium transition-colors"]) }}>
    {{ $slot }}
</button>
```

**Use components consistently:**

```blade
<x-button variant="primary">Save</x-button>
<x-button variant="secondary">Cancel</x-button>
<x-card>
    <x-card-header>Title</x-card-header>
    <p>Content here...</p>
</x-card>
```

**Create layout templates:**

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900">
    @include('layouts.partials.header')
    
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
    
    @include('layouts.partials.footer')
    @stack('scripts')
</body>
</html>
```

**Audit design consistency:**

```bash
# Check for hardcoded colors in views
grep -r "#[0-9A-Fa-f]\{3,6\}" resources/views/ | grep -v tailwind

# Check for arbitrary font sizes
grep -r "text-\[.*px" resources/views/

# Verify consistent spacing
grep -rE "m-|p-|mt-|mb-|ml-|mr-" resources/views/ | sort | uniq -c | sort -rn
```

---

## 6. Performance Issues from Too Many Custom Fonts

### Overview

Custom fonts enhance brand identity but can severely impact performance. Large font files cause Flash of Invisible Text (FOIT), Flash of Unstyled Text (FOUT), layout shifts, and slow page loads.

### Warning Signs

- **FOIT (Flash of Invisible Text)**: Text hidden until fonts load
- **FOUT (Flash of Unstyled Text)**: Visible text style changes during load
- **Layout shifts**: Content jumping as fonts load (high CLS score)
- **Slow First Contentful Paint (FCP)**: Extended time before text appears
- **Large font files**: Individual fonts over 100KB
- **Too many font requests**: More than 4 font files per page
- **Poor Lighthouse scores**: Performance score below 80
- **Slow Largest Contentful Paint (LCP)**: Hero text takes long to render

### Prevention Strategies

**Use WOFF2 format exclusively:**

```html
<!-- Modern browsers only need WOFF2 -->
<link rel="preload" href="/fonts/custom.woff2" as="font" type="font/woff2" crossorigin>
```

**Subset fonts to needed characters:**

```bash
# Subset using pyftsubset (fonttools)
pyftsubset font.woff2 \
  --unicodes="U+0020-007F,U+00A0-00FF,U+1780-17FF" \
  --output-file=font-subset.woff2

# Or use online tools
# https://font-converters.com/subset
```

**Self-host fonts (avoid Google Fonts connection):**

```html
<!-- Instead of Google Fonts CDN -->
<!-- <link href="https://fonts.googleapis.com/css2?family=Inter..."> -->

<!-- Self-host -->
<link rel="preload" href="/fonts/inter-latin-400.woff2" as="font" crossorigin>
```

**Configure font-display properly:**

```css
@font-face {
  font-family: 'CustomFont';
  src: url('/fonts/custom.woff2') format('woff2');
  font-weight: 400;
  font-display: swap;  /* or 'optional' for critical fonts */
  unicode-range: U+0000-00FF, U+0131, U+0152-0153;
}
```

**Use variable fonts to reduce file count:**

```css
/* Instead of multiple font weights */
@font-face {
  font-family: 'Inter';
  src: url('/fonts/inter.woff2') format('woff2-variations');
  font-weight: 100 900;  /* Variable weight range */
  font-display: swap;
}

/* Use via Tailwind */
.font-inter {
  font-family: 'Inter', system-ui, sans-serif;
  font-weight: 400;  /* Any weight within range */
}
```

**Preload critical fonts:**

```html
<head>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" href="/fonts/primary.woff2" as="font" type="font/woff2" crossorigin>
  <style>
    /* Critical CSS: Use system font initially */
    body { font-family: system-ui, -apple-system, sans-serif; }
    /* Apply custom font after load */
    .loaded { font-family: 'CustomFont', system-ui, sans-serif; }
  </style>
</head>
```

**Limit font choices:**

| Font Type | Recommended Count | File Size Target |
|-----------|-------------------|------------------|
| Primary (body) | 1 | < 50KB |
| Display/Headings | 1 | < 50KB |
| Monospace | 1 | < 40KB |
| **Total** | **2-3** | **< 100KB** |

**Use Font Face Observer for graceful loading:**

```javascript
// resources/js/font-loader.js
document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('fonts-loading');
  
  Promise.all([
    document.fonts.load('400 1em "CustomFont"'),
    document.fonts.load('600 1em "CustomFont"'),
  ]).then(() => {
    document.documentElement.classList.remove('fonts-loading');
    document.documentElement.classList.add('fonts-loaded');
  });
});
```

**Test performance impact:**

```bash
# Use Lighthouse CLI
npx lighthouse https://yoursite.com --output=html --output-path=report.html

# Check font metrics
# Target: < 100KB total fonts, < 2 second load time
```

---

## 7. Common Khmer Localization Mistakes

### Overview

Khmer (Central) is the official language of Cambodia with unique script characteristics that require special handling in web applications. Mistakes in Khmer localization can result in unreadable text, broken layouts, or cultural insensitivity.

### Warning Signs

- **Font rendering issues**: Characters displaying as boxes, question marks, or wrong glyphs
- **Line breaking problems**: Words cut in the middle, orphan characters on next line
- **Vertical text issues**: Khmer should never be displayed vertically
- **Missing characters**: ឃ or ច rendered incorrectly (they change form based on position)
- **Wrong Unicode range**: Mixing Khmer with Lao or Thai characters
- **Inconsistent font sizes**: Khmer script often needs larger sizes for readability
- **Bidirectional text issues**: Mixing Khmer with English (LTR) incorrectly

### Prevention Strategies

**Use correct Unicode for Khmer:**

```html
<!-- Correct: Specify Khmer language -->
<html lang="km">

<!-- Correct: Use Khmer Unicode range -->
<meta charset="UTF-8">

<!-- Include all Khmer Unicode ranges -->
<style>
@font-face {
  font-family: 'KhmerFont';
  src: url('/fonts/limonf1.woff2') format('woff2');
  unicode-range: U+1780-17FF, U+200C-200D, U+25CC;
}
</style>
```

**Select Khmer-appropriate fonts:**

```css
/* Recommended Khmer fonts */
.kh-font {
  font-family: 'LimoneF1', 'Hanuman', 'Bayon', 'Khmer OS', system-ui, sans-serif;
}

/* LimonF1 - clean modern design */
/* Hanuman - traditional serif */
/* Khmer OS - system default for Windows */
```

**Handle line breaking properly:**

```css
/* Allow proper line breaking for Khmer */
.khmer-text {
  line-break: loose;
  word-break: keep-all;  /* Khmer shouldn't break within syllables */
  overflow-wrap: break-word;
}

/* Avoid these for Khmer */
.khmer-text {
  word-break: break-all;    /* WRONG - breaks syllables */
  word-break: break-word;    /* Risky for Khmer */
}
```

**Ensure proper text direction:**

```html
<!-- Khmer is LTR, but mixed content needs care -->
<div dir="ltr" lang="km">
  <!-- Khmer text here -->
  <span lang="en">English</span> within Khmer
</div>

<!-- For mixed content, use spans -->
<p>Hello <span lang="km">សួស្តី</span> World</p>
```

**Configure Laravel for Khmer:**

```php
// config/app.php
'locale' => 'km',
'fallback_locale' => 'en',
'faker_locale' => 'km_KH',

// resources/lang/km/messages.php
return [
    'welcome' => 'ស្វាគមន៍មកកាន់គេហទំព័ររបស់យើង',
    'greeting' => 'ជំរាបសួរ :name',
    'items_count' => '{0}គ្មានទំនេញ|{1}មានទំនេញ :count|[2,*]ទំនេញ :count',
];
```

**Handle dates in Khmer format:**

```php
// resources/lang/km/date.php
return [
    'month_names' => [
        'មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា',
        'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ',
    ],
    'day_names' => ['អាទិត្យ', 'ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហ្មទណ្ឌ', 'សុក្រ', 'សៅរ៍'],
];

// In blade
{{ Carbon\Carbon::now()->locale('km')->format('j F Y') }}
{{-- Output: 19 មេសា 2026 --}}
```

**Handle number formatting:**

```php
// Khmer uses Western Arabic numerals (០១២៣៤៥៦៧៨៩) optionally
// config/laravel-number or custom helper
Number::format(1234.56, ['khmer' => true]);
// Output: ១,២៣៤.៥៦
```

**Test Khmer rendering thoroughly:**

```html
<!-- Test strings covering all Khmer characters -->
<p class="kh-test">កខគឃងចឆជឈញដឋឌឍណតថទធនបផពភមយរលវឝឞសហអឣឤឥឦឧឨឩឪឫឬឭ</p>

<!-- Include compound characters -->
<p class="kh-test">ប្រទេចរដ្ឋាភិបាល សេចក្តីសម្រេច</p>

<!-- Include digits -->
<p class="kh-test">០១២៣៤៥៦៧៨៩ 1234567890</p>
```

---

## 8. Logo and Image Sizing Issues

### Overview

Logos and images that aren't properly sized cause layout shifts, blurry displays, or inconsistent visual hierarchy. Different contexts (header, footer, favicon, OG images) require different treatments.

### Warning Signs

- **Blurry logos on retina displays**: Single resolution image stretched beyond limits
- **Layout shifts during load**: CLS (Cumulative Layout Shift) score > 0.1
- **Inconsistent logo sizes**: Logo appears different sizes on different pages
- **Missing favicon or wrong size**: Browser defaults show instead of custom favicon
- **Stretched or squished images**: Using `width` without `height` or vice versa
- **No responsive images**: Same image served to mobile and desktop
- **Large unoptimized images**: Full-resolution photos slowing pages
- **Logo text cutoff**: Text in logos clipped at smaller sizes

### Prevention Strategies

**Use SVG for logos whenever possible:**

```html
<!-- SVG logos scale perfectly -->
<a href="/" aria-label="Company Logo">
  <img 
    src="/images/logo.svg" 
    alt="Company Name" 
    class="h-10 w-auto"
    loading="eager"
  >
</a>
```

**Define consistent logo sizing:**

```css
/* Define logo sizes for different contexts */
.logo {
  @apply h-8 md:h-10 w-auto;
}

.logo-sm {
  @apply h-6 w-auto;
}

.logo-lg {
  @apply h-12 md:h-16 w-auto;
}

.logo-footer {
  @apply h-6 w-auto opacity-70;
}
```

**Use srcset for responsive images:**

```html
<!-- Serve different sizes based on viewport -->
<img 
  src="/images/hero-800.jpg"
  srcset="
    /images/hero-400.jpg 400w,
    /images/hero-800.jpg 800w,
    /images/hero-1200.jpg 1200w,
    /images/hero-1600.jpg 1600w
  "
  sizes="(max-width: 640px) 100vw, (max-width: 1024px) 80vw, 1200px"
  alt="Responsive hero image"
  class="w-full h-auto"
  loading="lazy"
  decoding="async"
>
```

**Maintain aspect ratios to prevent layout shifts:**

```html
<!-- Use aspect ratio containers -->
<div class="aspect-video bg-gray-200 rounded-lg overflow-hidden">
  <img 
    src="/images/thumbnail.jpg" 
    alt="Thumbnail" 
    class="w-full h-full object-cover"
    loading="lazy"
  >
</div>

<!-- Common aspect ratios -->
<div class="aspect-square">      <!-- 1:1 -->
<div class="aspect-video">       <!-- 16:9 -->
<div class="aspect-photo">      <!-- 4:3 -->
<div class="aspect-portrait">    <!-- 3:4 -->
```

**Provide explicit dimensions:**

```html
<!-- For images where size is known -->
<img 
  src="/images/avatar.jpg" 
  alt="User avatar"
  width="64"
  height="64"
  class="rounded-full object-cover"
>

<!-- Reserve space with aspect ratio -->
<div class="aspect-[64/64]">
  <img src="/images/avatar.jpg" alt="User avatar" class="w-full h-full object-cover">
</div>
```

**Configure Tailwind for image sizing:**

```javascript
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      aspectRatio: {
        'logo': '3 / 1',      // Typical logo proportions
        'banner': '16 / 9',   // Wide banner
        'card': '4 / 3',      // Card image
      },
    },
  },
}
```

**Set up proper favicon sizes:**

```html
<head>
  <!-- Generate multiple sizes from single SVG -->
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  
  <!-- Fallback PNGs for older browsers -->
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16.png">
  
  <!-- Apple Touch Icon -->
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  
  <!-- Open Graph images for social sharing -->
  <meta property="og:image" content="/images/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
</head>
```

**Lazy load non-critical images:**

```html
<!-- Lazy load below-fold images -->
<img 
  src="/images/below-fold.jpg" 
  alt="Description"
  loading="lazy"
  decoding="async"
>

<!-- Eager load above-fold/LCP images -->
<img 
  src="/images/hero.jpg" 
  alt="Hero"
  loading="eager"
  fetchpriority="high"
>
```

**Use object-fit for cover images:**

```css
/* Prevent stretching/distortion */
.img-cover {
  @apply w-full h-full object-cover;
}

.img-contain {
  @apply w-full h-full object-contain;
}

.img-fill {
  @apply w-full h-full object-fill;
}
```

**Optimize images during build:**

```javascript
// webpack.mix.js or Vite config
// Use image optimization tools
const mix = require('laravel-mix');

mix.imagemin({
  optimizationLevel: 7,
  progressive: true,
  interlaced: true,
  mozjpeg: { quality: 80 },
  pngquant: { quality: [0.65, 0.90] },
});
```

---

## Quick Reference Checklist

### Before Going to Production

- [ ] All colors use CSS variables and design tokens
- [ ] CSS purging is configured and tested
- [ ] View overrides are properly structured in `resources/views/vendor/`
- [ ] All translation keys are defined in language files
- [ ] Design system is documented and components are consistent
- [ ] Fonts are optimized (WOFF2, subset, preloaded)
- [ ] Khmer/regional language support is properly configured
- [ ] All images have proper sizing, lazy loading, and aspect ratios
- [ ] Favicon and OG images are set up correctly
- [ ] Performance tests show acceptable scores in Lighthouse

### Tools for Validation

| Category | Tools |
|----------|-------|
| CSS Purging | Tailwind CLI, PurgeCSS, Lighthouse |
| Translations | Laravel Translation Manager, lost-in-translation |
| Performance | Lighthouse, WebPageTest, GTmetrix |
| Fonts | font-converters.com, Font Style Matcher |
| Images | Squoosh, ImageMagick, TinyPNG |

---

*Document Version: 1.0*  
*Last Updated: March 2026*
