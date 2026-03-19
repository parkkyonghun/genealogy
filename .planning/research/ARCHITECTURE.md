# Laravel/Tailwind UI Customization Architecture

## Overview

This genealogy application uses **Laravel Jetstream** with the **Livewire stack**, **TallStackUI** component library, and **Tailwind CSS** for styling. This document covers how to understand, extend, and customize the UI layer.

---

## 1. Blade View Hierarchy in Laravel Jetstream

### Layout Inheritance Chain

```
resources/views/layouts/app.blade.php (Root Layout)
    |
    +-- resources/views/layouts/partials/header.blade.php
    |       |
    |       +-- resources/views/navigation-menu.blade.php
    |               (Livewire component: <livewire:navigation-menu />)
    |
    +-- resources/views/layouts/partials/footer.blade.php
    |
    +-- resources/views/layouts/partials/offcanvas.blade.php
    |
    +-- resources/views/layouts/partials/copyright.blade.php
    |
    +-- resources/views/layouts/partials/sidebar.blade.php (if exists)
```

### Page View Pattern

Most pages follow this pattern:

```blade
{{-- resources/views/[module]/[page].blade.php --}}
@section('title')
    &vert; {{ __('app.page_title') }}
@endsection

<x-app-layout>
    <x-slot name="heading">
        {{-- Optional page heading content --}}
    </x-slot>

    {{-- Main content --}}
    <div class="...">
        <livewire:component-name :param="$value" />
    </div>
</x-app-layout>
```

### Component Resolution

| Component Type | Prefix | Example |
|---------------|--------|---------|
| Blade Component | `<x-name>` | `<x-app-layout>` |
| Blade Component (namespaced) | `<x-vendor::name>` | `<x-ts-button>` (TallStackUI) |
| Blade Component (folder) | `<x-folder-name>` | `<x-image.photo>` |
| Livewire Component | `<livewire:name>` | `<livewire:people.search>` |
| Livewire Component (with key) | `<livewire:name :prop="$value">` | `<livewire:people.person :person="$person" :key="$person->id" />` |

---

## 2. Livewire Component Styling Patterns

### Component File Structure

Each Livewire component follows this pattern:

```
app/Livewire/People/
    ├── Search.php              # Component class
    └── search.blade.php        # View template

app/Livewire/People/Edit/
    ├── Profile.php             # Component class
    └── profile.blade.php       # View template
```

### Component Class Pattern

```php
<?php
// app/Livewire/People/Person.php
declare(strict_types=1);

namespace App\Livewire\People;

use Illuminate\View\View;
use Livewire\Component;

class Person extends Component
{
    public $person;

    public function render(): View
    {
        return view('livewire.people.person');
    }
}
```

### View Template Pattern

```blade
{{-- resources/views/livewire/people/person.blade.php --}}
<div class="glass-card p-4">
    {{-- Image with ribbon for deceased --}}
    <div class="user-image relative">
        <x-image.photo :person="$person" />
        @if ($person->isDeceased())
            <div class="ribbon">{{ __('person.deceased') }}</div>
        @endif
    </div>

    {{-- Content with glass morphism --}}
    <div class="glass-card hover:shadow-xl transition-all">
        {{ $slot }}
    </div>

    {{-- Actions --}}
    <div class="flex gap-2 print:hidden">
        <x-ts-button color="primary">Action</x-ts-button>
    </div>
</div>
```

### Existing Custom Utility Classes

The codebase defines custom CSS utilities in `resources/css/app.css`:

| Class | Purpose |
|-------|---------|
| `.glass` | Frosted glass effect with backdrop blur |
| `.glass-card` | Card variant with glass morphism |
| `.text-gradient` | Primary-to-accent text gradient |
| `.bg-gradient-primary` | Primary color gradient background |
| `.user-image` | Wrapper for user photos with ribbon support |
| `.ribbon` | Folded ribbon overlay for status indicators |

### TallStackUI Integration

Components are used with the `x-ts-` prefix:

```blade
{{-- Button --}}
<x-ts-button color="primary" wire:click="save()">
    <x-ts-icon icon="tabler.save" class="mr-1" />
    Save
</x-ts-button>

{{-- Dropdown --}}
<x-ts-dropdown icon="tabler.menu-2">
    <x-ts-dropdown.items>Option 1</x-ts-dropdown.items>
</x-ts-dropdown>

{{-- Modal --}}
<x-ts-modal id="my-modal" size="lg" blur>
    <x-slot:title>Title</x-slot:title>
    Content here
</x-ts-modal>

{{-- Form Inputs --}}
<x-ts-input wire:model="field" icon="tabler.search" />
<x-ts-select.styled wire:model="field" :options="$options" />
```

### Tabler Icons

Icon library used throughout (configured in `package.json`):

```blade
<x-ts-icon icon="tabler.home" class="size-5" />
<x-ts-icon icon="tabler.gender-male" />
<x-ts-icon icon="tabler.user-plus" />
```

---

## 3. Tailwind CSS Configuration Structure

### Configuration File Location

`tailwind.config.js`

### Preset Loading

The config uses presets from multiple UI libraries:

```javascript
presets: [
    require('./vendor/filament/support/tailwind.config.preset'),
    require('./vendor/tallstackui/tallstackui/tailwind.config.js')
],
```

### Content Paths

```javascript
content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './vendor/laravel/jetstream/**/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
    './vendor/tallstackui/tallstackui/src/**/*.php',
    './app/View/Components/**/*.php',
    './app/Providers/AppServiceProvider.php',
    './app/Filament/**/*.php',
    './resources/views/filament/**/*.blade.php',
    './vendor/filament/**/*.blade.php',
],
```

### Custom Theme Extensions

```javascript
theme: {
    extend: {
        colors: {
            'primary': {
                default: '#A50021', // Rich Temple Red
            },
            'secondary': {
                default: '#F2E8C9', // Sandstone
            },
            'accent': {
                default: '#FFC107', // Golden Apsara
            },
            // Plus full scales for success, danger, warning, info
        },
        fontFamily: {
            sans: ['Hanuman', ...defaultTheme.fontFamily.sans],
            koulen: ['Koulen', 'sans-serif'],
        },
        // Custom width/height scales (100, 128, 192)
    },
},
```

### Dark Mode

```javascript
darkMode: 'class',
```

### Plugin Configuration

```javascript
plugins: [
    forms,      // @tailwindcss/forms
    typography, // @tailwindcss/typography
],
```

---

## 4. Asset Organization

### CSS Files

```
resources/css/
├── app.css              # Main stylesheet (compiled by Vite)
```

**Current app.css content:**
```css
@tailwind base;
@tailwind components;
@tailwind utilities;

[x-cloak] { display: none !important; }

.user-image { position: relative; z-index: 0; }

.ribbon {
    --f: 5px;   /* control the folded part */
    --r: 5px;   /* control the ribbon shape */
    --b: 2px;   /* control the bottom offset */
    position: absolute;
    /* ... */
}

@layer utilities {
    .glass { @apply bg-white/70 dark:bg-gray-900/70 backdrop-blur-lg ...; }
    .glass-card { @apply bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl ...; }
    .text-gradient { @apply bg-clip-text text-transparent bg-gradient-to-r ...; }
    .bg-gradient-primary { @apply bg-gradient-to-br from-primary-default ...; }
    .smooth-transition { @apply transition-all duration-300 ease-in-out; }
}
```

### JavaScript Files

```
resources/js/
├── app.js               # Main JS entry (compiled by Vite)
├── bootstrap.js         # Axios and Livewire setup
```

**Current app.js:**
```javascript
import './bootstrap';
```

### Images and Static Assets

```
public/
├── img/
│   ├── favicon/             # Favicon variants (16, 32, 96)
│   ├── icons/               # File type icons (SVG)
│   ├── carousel/            # Carousel images for search empty state
│   ├── help/                # Help documentation images
│   ├── under-construction.webp
│   └── genealogy.svg       # Logo SVG
├── gedcom/                  # Sample GEDCOM files
└── build/                   # Vite build output
```

### Fonts

Google Fonts loaded in `layouts/app.blade.php`:
- **Hanuman** - Regular (400) and Bold (700) - Primary body font
- **Koulen** - For decorative Khmer headings

```blade
<link href="https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&family=Koulen&display=swap" rel="stylesheet">
```

---

## 5. How Views Extend Layouts

### Root Layout (`layouts/app.blade.php`)

The main layout defines:
1. HTML structure with Alpine.js dark mode (`x-data="tallstackui_darkTheme"`)
2. Meta tags, CSRF token, favicons
3. Font preloads
4. Script/style loading order
5. Background gradient orbs
6. Toast notifications (`<x-ts-toast />`)
7. Header, main content slot, footer

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) ?: 'en' }}" 
      dir="ltr" 
      x-data="tallstackui_darkTheme({ dark: true })"
      x-bind:class="{ 'dark bg-gray-900': darkTheme, 'bg-gray-50': !darkTheme }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Genealogy') }} @yield('title')</title>
    <!-- Favicons -->
    <!-- Fonts -->
    <!-- Scripts & Styles -->
    <tallstackui:script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @filamentStyles
    @stack('styles')
</head>
<body class="font-sans antialiased ...">
    <!-- Background gradient orbs -->
    <div class="fixed inset-0 z-[-1] pointer-events-none ...">
        <div class="absolute top-[-10%] right-[-5%] w-[40vw] h-[40vw] rounded-full bg-primary-default/20 ..."></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[50vw] h-[50vw] rounded-full bg-accent-default/20 ..."></div>
    </div>

    <div class="min-h-screen flex flex-col">
        <x-ts-toast />
        @include('layouts.partials.offcanvas')
        @include('layouts.partials.header')
        <main class="flex-grow w-full max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
        @include('layouts.partials.footer')
    </div>

    @livewireScripts
    @filamentScripts
    @stack('scripts')
</body>
</html>
```

### AppLayout Component

The `<x-app-layout>` Blade component wraps content:

```php
// app/View/Components/AppLayout.php
class AppLayout extends Component
{
    public function render(): View
    {
        return view('layouts.app');
    }
}
```

### Header Partial

```blade
{{-- resources/views/layouts/partials/header.blade.php --}}
<header class="sticky top-0 z-30 w-full shadow-sm glass border-b ...">
    <livewire:navigation-menu />
    
    @if (isset($heading))
        <div class="flex items-center px-4 py-3 bg-white/40 ...">
            <div class="flex-1 max-w-7xl mx-auto flex items-center gap-3">
                <x-ts-icon icon="tabler.arrow-bar-right" class="..." />
                <div class="font-medium tracking-wide">
                    {!! $heading !!}
                </div>
            </div>
            <div class="text-sm font-medium ...">
                <time datetime="...">{{ Carbon\Carbon::today()->isoFormat('LL') }}</time>
            </div>
        </div>
    @endif
</header>
```

### Page View Example

```blade
{{-- resources/views/home.blade.php --}}
@section('title')
    &vert; {{ __('app.home') }}
@endsection

<x-app-layout>
    <x-slot name="heading">
        <div class="text-center">
            <h1 class="text-2xl font-bold">Khmer Title</h1>
            <p class="text-lg mt-1">Subtitle</p>
        </div>
    </x-slot>

    <div class="w-full p-4 space-y-8 animate-fade-in-up">
        <div class="pb-10 dark:text-neutral-200">
            <div class="flex flex-col items-center pt-8 sm:pt-0">
                <x-authentication-card-logo />
                <div class="w-full p-8 mt-10 prose glass-card ...">
                    {!! $home !!}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```

---

## 6. Suggested File Structure for Customizations

### Recommended Directory Structure

```
resources/
├── css/
│   ├── app.css                    # Main styles (current)
│   ├── components/                # Component-specific styles
│   │   ├── _buttons.css
│   │   ├── _cards.css
│   │   ├── _forms.css
│   │   ├── _tables.css
│   │   └── _animations.css
│   ├── layouts/
│   │   ├── _header.css
│   │   ├── _footer.css
│   │   └── _sidebar.css
│   ├── pages/
│   │   ├── _home.css
│   │   ├── _search.css
│   │   └── _profile.css
│   └── utilities/
│       └── _custom-utilities.css
│
├── js/
│   ├── app.js                     # Main scripts (current)
│   ├── components/                # Alpine.js components
│   │   └── genealogy-chart.js
│   └── plugins/
│       └── custom-plugins.js
│
└── views/
    ├── layouts/
    │   ├── app.blade.php          # Root layout (current)
    │   ├── partials/
    │   │   ├── header.blade.php
    │   │   ├── footer.blade.php
    │   │   ├── offcanvas.blade.php
    │   │   ├── copyright.blade.php
    │   │   └── sidebar.blade.php  # NEW: Navigation sidebar
    │   └── guest.blade.php        # NEW: Guest-only layout
    │
    ├── components/
    │   ├── button.blade.php       # Jetstream override
    │   ├── input.blade.php        # Jetstream override
    │   ├── modal.blade.php        # Jetstream override
    │   ├── nav-link.blade.php     # Jetstream override
    │   │
    │   ├── app/                    # NEW: Custom app components
    │   │   ├── card.blade.php
    │   │   ├── family-tree.blade.php
    │   │   ├── person-badge.blade.php
    │   │   └── stats-card.blade.php
    │   │
    │   ├── svg/                    # Custom SVG components
    │   │   └── genealogy.blade.php
    │   │
    │   └── image/
    │       └── photo.blade.php     # Current photo component
    │
    ├── livewire/
    │   ├── people/
    │   │   ├── person.blade.php
    │   │   ├── search.blade.php
    │   │   └── profile.blade.php
    │   │
    │   └── charts/                # NEW: Chart components
    │       ├── family-tree.blade.php
    │       └── timeline.blade.php
    │
    └── errors/
        ├── 404.blade.php
        └── 500.blade.php
```

### Component Organization Pattern

**Reusable UI Components** → `resources/views/components/`
- Buttons, inputs, cards, badges
- Used across multiple pages

**Page-Specific Components** → `resources/views/livewire/`
- Livewire components for dynamic content
- Each has a PHP class and Blade view

**SVG/Image Components** → `resources/views/components/svg/` or `resources/views/components/image/`
- `<x-svg.genealogy />`
- `<x-image.photo />`

---

## 7. Build Order for UI Changes

### Development Workflow

```bash
# 1. Start development server
npm run dev

# 2. Make changes to:
#    - resources/css/app.css
#    - resources/views/**/*.blade.php
#    - resources/js/**/*.js

# 3. Browser auto-refreshes (Vite HMR)
```

### Production Build Order

```bash
# 1. Clear compiled views (if needed)
php artisan view:clear

# 2. Clear Vite cache
rm -rf public/build

# 3. Install dependencies (first time)
npm install

# 4. Production build
npm run build

# 5. Verify build output
ls -la public/build/

# 6. Clear Laravel cache
php artisan optimize:clear
```

### Vite Configuration

```javascript
// vite.config.js
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: [
                ...refreshPaths,
                'app/Livewire/**',  // Livewire component changes trigger refresh
            ],
        }),
    ],
});
```

### Tailwind Build Process

1. **PostCSS Processing** (`postcss.config.js`):
   ```javascript
   plugins: {
       'tailwindcss/nesting': 'postcss-nesting',  // CSS nesting support
       tailwindcss: {},
       autoprefixer: {},
   }
   ```

2. **Tailwind Compilation**:
   - Reads `tailwind.config.js` for theme and content paths
   - Scans all Blade/PHP files in content paths for class usage
   - Purges unused CSS in production

3. **Output**:
   - Development: Served via Vite dev server
   - Production: `public/build/assets/app.css`

### Step-by-Step UI Change Checklist

- [ ] **1. Plan**: Identify which layer (CSS, Blade, Component)
- [ ] **2. Locate**: Find existing similar patterns in codebase
- [ ] **3. Modify**: Edit appropriate file(s)
- [ ] **4. Test**: Run `npm run dev` and verify in browser
- [ ] **5. Stage**: `git add` modified files
- [ ] **6. Build**: `npm run build` for production
- [ ] **7. Commit**: `git commit -m "description"`

---

## 8. Key Integration Points

### TallStackUI Customization

Override TallStackUI button colors in `app/View/Components/Button.php`:

```php
class Button extends \TallStackUi\View\Components\Button\Button
{
    public function backgroundColor(): array
    {
        return [
            'solid' => [
                'success' => 'bg-success-500 border-success-500 hover:bg-success-600 ...',
                'danger'  => 'bg-danger-500 border-danger-500 ...',
                // ...
            ],
        ];
    }
}
```

### Jetstream View Overrides

Jetstream views can be customized by publishing:

```bash
php artisan vendor:publish --provider="Laravel\Jetstream\JetstreamServiceProvider"
```

This creates views in `resources/views/vendor/jetstream/`.

### Livewire Component Registration

Livewire automatically discovers components in `app/Livewire/`. No manual registration needed.

### Custom Blade Components

Register in `bootstrap/app.php` or a service provider:

```php
use Illuminate\Support\Facades\Blade;

// In a service provider's boot() method
Blade::component('components.svg.genealogy', 'svg.genealogy');
```

---

## 9. Dark Mode Implementation

Dark mode uses Alpine.js and Tailwind's `class` strategy:

```blade
{{-- In layouts/app.blade.php --}}
<html x-data="tallstackui_darkTheme({ dark: true })"
      x-bind:class="{ 'dark bg-gray-900': darkTheme, 'bg-gray-50': !darkTheme }">
```

Toggle button:
```blade
<x-ts-theme-switch only-icons />
```

Dark mode classes pattern:
```blade
<div class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100">
    Content adapts to theme
</div>
```

---

## 10. Common Styling Patterns

### Glass Morphism Card
```blade
<div class="glass-card p-6 rounded-2xl">
    <h2 class="text-lg font-semibold">Card Title</h2>
    <p class="text-gray-600 dark:text-gray-400">Content here</p>
</div>
```

### Primary Action Button
```blade
<x-ts-button color="primary">
    <x-ts-icon icon="tabler.plus" class="mr-1" />
    Add New
</x-ts-button>
```

### Status Ribbon (Deceased Indicator)
```blade
<div class="user-image">
    <img src="..." alt="..." />
    @if ($person->isDeceased())
        <div class="ribbon">{{ __('person.deceased') }}</div>
    @endif
</div>
```

### Responsive Grid
```blade
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5">
    @foreach($items as $item)
        <livewire:item-card :item="$item" :key="$item->id" />
    @endforeach
</div>
```

### Gradient Background Orbs
```blade
<div class="fixed inset-0 z-[-1] pointer-events-none">
    <div class="absolute top-[-10%] right-[-5%] w-[40vw] h-[40vw] rounded-full bg-primary-default/20 blur-[120px]"></div>
    <div class="absolute bottom-[-10%] left-[-5%] w-[50vw] h-[50vw] rounded-full bg-accent-default/20 blur-[140px]"></div>
</div>
```

---

## Summary

| Aspect | Location |
|--------|----------|
| Root Layout | `resources/views/layouts/app.blade.php` |
| Tailwind Config | `tailwind.config.js` |
| Main CSS | `resources/css/app.css` |
| Main JS | `resources/js/app.js` |
| Livewire Components | `app/Livewire/` |
| Livewire Views | `resources/views/livewire/` |
| Blade Components | `resources/views/components/` |
| Custom Components | `app/View/Components/` |
| Build Output | `public/build/` |
| Dev Server | `npm run dev` |
| Prod Build | `npm run build` |
