# Frontend Stack Research: Tailwind CSS Theming & Laravel UI Customization

## Overview

This document outlines the standard stack for customizing Tailwind CSS themes and Laravel UI with warm, family-oriented design aesthetics. The current project uses **Tailwind CSS v3.4.14**, **Vite v6.1**, **Laravel v11.42**, **Livewire v3.5**, **TallStackUI v2.0-beta**, and **Jetstream v5.3**.

---

## 1. Tailwind CSS Theming with Warm Color Palettes

### Current Configuration

The project already has Tailwind configured with presets from Filament and TallStackUI:

```javascript
// tailwind.config.js
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    presets: [
        require('./vendor/filament/support/tailwind.config.preset'),
        require('./vendor/tallstackui/tallstackui/tailwind.config.js')
    ],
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
                // ... additional color scales
            },
            fontFamily: {
                sans: ['Hanuman', ...defaultTheme.fontFamily.sans],
                koulen: ['Koulen', 'sans-serif'],
            },
        },
    },
    darkMode: 'class',
    plugins: [forms, typography],
};
```

### Warm Earth Tone Color Palettes for Family-Oriented Design

For a genealogy/family tree application, consider these warm, inviting color schemes:

#### Option A: Stone & Amber (Warm Earthy)
```javascript
colors: {
    'warm-white': '#fafaf9',      // background
    'light-stone': '#f5f5f4',     // surface
    'medium-stone': '#78716c',   // secondary text
    'dark-earth': '#292524',      // primary text/elements
    'warm-amber': '#d97706',      // accent/CTA
}
```

#### Option B: Brown & Forest Green (Heritage Theme)
```javascript
colors: {
    'heritage': {
        50: '#fdf8f6',
        100: '#f2e8e5',
        200: '#eaddd7',
        300: '#d6c2b8',
        400: '#bfa094',
        500: '#9a7a68',
        600: '#7d5a4a',
        700: '#5c4133',
        800: '#433028',
        900: '#362720',
        950: '#1e1311',
    },
    'forest': {
        50: '#f3f6f4',
        100: '#e4ebe6',
        200: '#ccd9d0',
        300: '#a9bfb1',
        400: '#7da085',
        500: '#5c8465',
        600: '#44674f',
        700: '#385442',
        800: '#2e4436',
        900: '#26392e',
        950: '#121f17',
    },
}
```

#### Option C: Sepia & Cream (Classic Archive)
```javascript
colors: {
    'sepia': {
        50: '#faf8f5',
        100: '#f5f0e8',
        200: '#e8ddcd',
        300: '#d4c4ad',
        400: '#bfa78c',
        500: '#a78a6b',
        600: '#8c6d52',
        700: '#6b5240',
        800: '#544134',
        900: '#3d312b',
        950: '#1f1915',
    },
    'cream': '#faf6f0',
    'ink': '#2c1810',
}
```

### CSS Variables Approach (Recommended for Dynamic Theming)

For more flexibility, especially with dark mode support:

```css
/* resources/css/app.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
    :root {
        /* Warm Earth Tones */
        --color-primary: 25 46% 26%;        /* dark-earth - hsl */
        --color-secondary: 30 6% 51%;       /* medium-stone */
        --color-accent: 38 92% 50%;         /* warm-amber */
        --color-surface: 30 6% 97%;         /* warm-white */
        --color-background: 30 8% 99%;      /* cream */
        --color-ink: 20 50% 12%;            /* ink */
        
        /* Semantic colors */
        --color-success: 142 71% 35%;
        --color-warning: 38 92% 50%;
        --color-danger: 354 70% 54%;
    }
    
    .dark {
        --color-primary: 25 46% 80%;
        --color-secondary: 30 6% 70%;
        --color-accent: 38 92% 60%;
        --color-surface: 220 14% 15%;
        --color-background: 220 13% 10%;
        --color-ink: 30 10% 95%;
    }
}
```

```javascript
// tailwind.config.js - extend with CSS variables
theme: {
    extend: {
        colors: {
            primary: {
                DEFAULT: 'hsl(var(--color-primary))',
                50: 'hsl(calc(var(--color-primary) + 0) / 15%)',
                100: 'hsl(calc(var(--color-primary) + 0) / 12%)',
                // ... computed shades
            },
        },
    },
},
```

### Key Tailwind CSS Plugins Used

```json
{
    "devDependencies": {
        "@tailwindcss/forms": "^0.5.10",
        "@tailwindcss/typography": "^0.5.16",
        "autoprefixer": "^10.4.20",
        "tailwindcss": "^3.4.14"
    }
}
```

- **@tailwindcss/forms**: Provides better form styling resets
- **@tailwindcss/typography**: Prose styling for content

---

## 2. TallStackUI Customization Options

**Version**: v2.0-beta (with v3.0.6 available)

### Soft Personalization (Recommended)

The easiest way to customize TallStackUI components at runtime:

```php
// app/Providers/AppServiceProvider.php
use TallStackUi\Facades\TallStackUi;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Global input styling - rounded design
        TallStackUi::personalize()
            ->form('input')
            ->block('input.base', 'w-full rounded-lg border-stone-300 dark:border-stone-600');
        
        // Button styling
        TallStackUi::personalize()
            ->button()
            ->block('base', 'rounded-lg font-medium');
        
        // Alert styling
        TallStackUi::personalize()
            ->alert()
            ->block('wrapper', 'rounded-xl border-l-4');
        
        // Badge styling
        TallStackUi::personalize()
            ->badge()
            ->block('wrapper.class', 'rounded-full');
    }
}
```

### Scoped Personalization

For component-specific styling without affecting others:

```php
TallStackUi::personalize(component: 'alert', scope: 'circle')
    ->block('wrapper')
    ->replace('rounded-lg', 'rounded-full');
```

Usage:
```blade
{{-- Normal Alert --}}
<x-ts-alert title="Info">Message here</x-ts-alert>

{{-- Circular Alert --}}
<x-ts-alert title="Info".circle>Message here</x-ts-alert>
```

### Deep Personalization

For complete control over component behavior:

1. Publish the configuration file:
```bash
php artisan vendor:publish --tag=tallstackui.config
```

2. Create a custom component:
```bash
php artisan make:component Input
```

3. Extend the TallStackUI component:
```php
// app/View/Components/Input.php
namespace App\View\Components;

class Input extends \TallStackUi\View\Components\Form\Input
{
    public function personalization(): array
    {
        return [
            'input.base' => 'rounded-lg border-stone-300 focus:border-amber-500',
            // ...
        ];
    }
}
```

4. Update config:
```php
// config/tallstackui.php
'components' => [
    'input' => \App\View\Components\Input::class,
],
```

### TallStackUI Colors Configuration

Customize the primary, secondary, and dark colors:

```javascript
// tailwind.config.js
theme: {
    extend: {
        colors: {
            'primary': {
                DEFAULT: '#ac8f5c',      // Warm bronze
                50: '#f7f3ef',
                100: '#efe6db',
                200: '#dfccb7',
                300: '#cfb393',
                400: '#ac8f5c',          // 500
                500: '#8b6f3d',
                600: '#6d562e',
                700: '#4f3d20',
                800: '#312513',
                900: '#140d06',
                950: '#0a0603',
            },
            'secondary': {
                DEFAULT: '#6b5344',      // Warm brown
                50: '#f9f5f3',
                100: '#f2ebe7',
                200: '#e5d7cf',
                300: '#d7c3b7',
                400: '#c9af9f',
                500: '#6b5344',
                600: '#5a4538',
                700: '#49372d',
                800: '#382a22',
                900: '#271c16',
                950: '#160f0a',
            },
            'dark': {
                DEFAULT: '#3d322a',
                50: '#f6f4f3',
                100: '#ebe8e6',
                200: '#d5d0cc',
                300: '#afaba6',
                400: '#807970',
                500: '#5a534d',
                600: '#4a423a',
                700: '#3d322a',
                800: '#322a24',
                900: '#29221d',
                950: '#151210',
            },
        },
    },
}
```

### Publishing Blade Files (Advanced)

```bash
php artisan vendor:publish --tag=tallstackui.views
```

This allows complete HTML customization of TallStackUI components.

---

## 3. Laravel Blade View Customization Patterns

### Component Organization

```
resources/views/
├── components/           # Reusable blade components
│   ├── button.blade.php
│   ├── input.blade.php
│   ├── card.blade.php
│   └── ...
├── livewire/            # Livewire component views
│   ├── people/
│   │   ├── profile.blade.php
│   │   └── search.blade.php
│   └── ...
├── layouts/             # Layout templates
│   ├── app.blade.php
│   └── partials/
│       ├── header.blade.php
│       ├── footer.blade.php
│       └── offcanvas.blade.php
├── auth/                # Authentication views (custom)
├── profile/             # Profile views
└── teams/               # Team management views
```

### Custom Component Pattern

Create reusable warm-themed components:

```blade
{{-- resources/views/components/card-warm.blade.php --}}
<div {{ $attributes->merge(['class' => 'bg-stone-50 dark:bg-stone-800/50 rounded-xl border border-stone-200 dark:border-stone-700 shadow-sm hover:shadow-md transition-shadow duration-200']) }}>
    @if($title)
        <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700">
            <h3 class="text-lg font-semibold text-stone-800 dark:text-stone-100">{{ $title }}</h3>
        </div>
    @endif
    <div class="p-6 {{ $title ? '' : 'rounded-t-xl' }}">
        {{ $slot }}
    </div>
</div>
```

```blade
{{-- resources/views/components/button-warm.blade.php --}}
<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center justify-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-stone-900 disabled:opacity-50'
]) }}>
    {{ $slot }}
</button>
```

### Slot Variations

```blade
{{-- resources/views/components/dialog-modal.blade.php --}}
@props(['title' => null, 'maxWidth' => 'md'])

<x-modal {{ $attributes }} :title="$title" :max-width="$maxWidth">
    <x-slot:content>
        <div class="p-6 text-stone-700 dark:text-stone-300">
            {{ $slot }}
        </div>
    </x-slot:content>
    
    <x-slot:footer>
        <div class="flex justify-end gap-3 px-6 py-4 bg-stone-50 dark:bg-stone-800/50 border-t border-stone-200 dark:border-stone-700">
            {{ $footer ?? '' }}
        </div>
    </x-slot:footer>
</x-modal>
```

### View Composers for Shared Data

```php
// app/Providers/ViewServiceProvider.php
use Illuminate\Support\Facades\View;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share family-related stats across all views
        View::composer('*', function ($view) {
            $view->with('appName', config('app.name'));
        });
        
        // Share navigation data
        View::composer(['layouts.app', 'layouts.partials.header'], function ($view) {
            $view->with('navigation', app(NavigationService::class)->getMainNavigation());
        });
    }
}
```

### Blade Directives for Family Theme

```php
// app/Providers/AppServiceProvider.php
use Illuminate\Support\Facades\Blade;

public function boot(): void
{
    // Warm button directive
    Blade::directive('btnwarm', function ($variant = 'primary') {
        $classes = match($variant) {
            'primary' => 'bg-amber-600 hover:bg-amber-700 text-white',
            'secondary' => 'bg-stone-600 hover:bg-stone-700 text-white',
            'outline' => 'border-2 border-stone-300 dark:border-stone-600 hover:bg-stone-100 dark:hover:bg-stone-800',
            default => 'bg-amber-600 hover:bg-amber-700 text-white',
        };
        
        return "<button class=\"inline-flex items-center justify-center px-4 py-2 {$classes} font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-stone-900\">";
    });
    
    Blade::directive('endbtnwarm', function () {
        return '</button>';
    });
}
```

Usage:
```blade
@btnwarm('primary')
    Save Changes
@endbtnwarm
```

---

## 4. Asset Compilation with Vite

### Current Configuration

```javascript
// vite.config.js
import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: [
                ...refreshPaths,
                'app/Livewire/**',
            ],
        }),
    ],
});
```

### Package.json Scripts

```json
{
    "scripts": {
        "dev": "vite",
        "build": "vite build"
    },
    "devDependencies": {
        "laravel-vite-plugin": "^1.2",
        "vite": "^6.1",
        "tailwindcss": "^3.4.14",
        "postcss": "^8.4.47",
        "autoprefixer": "^10.4.20"
    }
}
```

### PostCSS Configuration

```javascript
// postcss.config.js
export default {
    plugins: {
        'tailwindcss/nesting': 'postcss-nesting',
        tailwindcss: {},
        autoprefixer: {},
    },
};
```

### Advanced Vite Configuration for Production

```javascript
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from 'tailwindcss';
import autoprefixer from 'autoprefixer';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: [
                ...refreshPaths,
                'app/Livewire/**',
                'resources/views/**/*.php',
            ],
        }),
    ],
    css: {
        postcss: {
            plugins: [
                require('tailwindcss/nesting'),
                tailwindcss(),
                autoprefixer(),
            ],
        },
    },
    build: {
        // Optimize chunk splitting
        rollupOptions: {
            output: {
                manualChunks: {
                    'tallstackui': ['tallstackui/tallstackui'],
                    'alpine': ['alpinejs'],
                },
            },
        },
        // Asset versioning for cache busting
        assetFileNames: 'assets/[name]-[hash][extname]',
        chunkFileNames: 'assets/[name]-[hash].js',
        entryFileNames: 'assets/[name]-[hash].js',
    },
    // Development server configuration
    server: {
        hmr: {
            host: 'localhost',
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
```

### Loading Assets in Blade

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Scripts - order matters! -->
    <tallstackui:script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional styles -->
    @stack('styles')
</head>
<body>
    {{ $slot }}
    
    @livewireScripts
    @stack('scripts')
</body>
</html>
```

### Environment Variables for CDN

```env
# .env
ASSET_URL=https://cdn.yourdomain.com
```

### Build Commands

```bash
# Development with hot reload
npm run dev

# Production build
npm run build

# Watch mode
npm run watch
```

---

## 5. Laravel Jetstream View Customization

### Publishing Jetstream Views

```bash
php artisan vendor:publish --tag=jetstream-views
```

This creates:
```
resources/views/
├── api/
│   └── index.blade.php
├── auth/
│   ├── confirm-password.blade.php
│   ├── forgot-password.blade.php
│   ├── login.blade.php
│   ├── register.blade.php
│   ├── reset-password.blade.php
│   └── verify-email.blade.php
├── components/
│   ├── action-message.blade.php
│   ├── action-section.blade.php
│   ├── application-logo.blade.php
│   ├── authentication-card-logo.blade.php
│   ├── button.blade.php
│   ├── checkbox.blade.php
│   ├── confirmation-modal.blade.php
│   ├── dialog-modal.blade.php
│   ├── dropdown.blade.php
│   ├── form-section.blade.php
│   ├── input.blade.php
│   ├── input-error.blade.php
│   ├── label.blade.php
│   ├── modal.blade.php
│   ├── nav-link.blade.php
│   ├── responsive-nav-link.blade.php
│   ├── section-border.blade.php
│   ├── switchable-team.blade.php
│   └── validation-errors.blade.php
├── profile/
│   ├── delete-user-form.blade.php
│   ├── logout-other-browser-sessions-form.blade.php
│   ├── show.blade.php
│   ├── two-factor-authentication-form.blade.php
│   ├── update-password-form.blade.php
│   └── update-profile-information-form.blade.php
├── teams/
│   ├── create.blade.php
│   ├── create-team-form.blade.php
│   ├── delete-team-form.blade.php
│   ├── show.blade.php
│   ├── team-member-manager.blade.php
│   └── transfer-ownership.blade.php
├── layouts/
│   ├── app.blade.php
│   └── guest.blade.php
├── dashboard.blade.php
├── home.blade.php
├── navigation-menu.blade.php
└── policy.blade.php
```

### Customizing Authentication Card

```blade
{{-- resources/views/components/authentication-card.blade.php --}}
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-stone-100 dark:bg-stone-900">
    {{-- Background decoration --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-1/2 -right-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-1/2 -left-1/4 w-96 h-96 bg-stone-400/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative w-full sm:max-w-md px-6 py-8 bg-white/80 dark:bg-stone-800/80 backdrop-blur-sm shadow-xl rounded-2xl border border-stone-200 dark:border-stone-700">
        <div class="mb-8 text-center">
            <a href="/" class="inline-block">
                {{ $logo }}
            </a>
        </div>

        <div class="space-y-6">
            {{ $slot }}
        </div>
    </div>
    
    {{-- Family motto footer --}}
    <div class="mt-6 text-center text-sm text-stone-600 dark:text-stone-400">
        <p class="font-koulen">Building family legacies together</p>
    </div>
</div>
```

### Customizing Login View

```blade
{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <x-authentication-card>
        <x-slot:logo>
            <x-authentication-card-logo class="h-20 w-auto" />
        </x-slot:logo>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/20 rounded-lg p-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email Address') }}" class="text-stone-700 dark:text-stone-300" />
                <x-input 
                    id="email" 
                    class="block mt-1 w-full rounded-lg border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-800 focus:border-amber-500 focus:ring-amber-500" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username" 
                />
            </div>

            <div>
                <x-label for="password" value="{{ __('Password') }}" class="text-stone-700 dark:text-stone-300" />
                <x-input 
                    id="password" 
                    class="block mt-1 w-full rounded-lg border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-800 focus:border-amber-500 focus:ring-amber-500" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password" 
                />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <x-checkbox name="remember" class="rounded border-stone-300 dark:border-stone-600 text-amber-600 focus:ring-amber-500" />
                    <span class="ml-2 text-sm text-stone-600 dark:text-stone-400">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-amber-700 dark:text-amber-400 hover:text-amber-800 dark:hover:text-amber-300 font-medium" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <x-button class="w-full justify-center py-3 bg-amber-600 hover:bg-amber-700 focus:bg-amber-700 active:bg-amber-800">
                {{ __('Sign In') }}
            </x-button>

            @if (Route::has('register'))
                <p class="text-center text-sm text-stone-600 dark:text-stone-400">
                    {{ __("Don't have an account?") }}
                    <a href="{{ route('register') }}" class="text-amber-700 dark:text-amber-400 hover:text-amber-800 dark:hover:text-amber-300 font-medium">
                        {{ __('Create one') }}
                    </a>
                </p>
            @endif
        </form>
    </x-authentication-card>
</x-guest-layout>
```

### Customizing the Application Layout

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" 
      x-data="tallstackui_darkTheme({ dark: true })"
      x-bind:class="{
          'dark bg-stone-900': darkTheme,
          'bg-stone-50': !darkTheme
      }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Genealogy Application - Manage your family tree and discover your ancestry.">

    <title>{{ config('app.name', 'Genealogy') }} @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&family=Koulen&display=swap" rel="stylesheet">

    <!-- Scripts - TallStackUI must load before Vite -->
    <tallstackui:script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @filamentStyles
    @stack('styles')
</head>

<body class="font-sans antialiased text-stone-900 dark:text-stone-100 selection:bg-amber-500 selection:text-white">
    <!-- Background Design -->
    <div class="fixed inset-0 z-[-1] pointer-events-none transition-colors duration-500 bg-stone-50 dark:bg-stone-900">
        <div class="absolute top-[-10%] right-[-5%] w-[40vw] h-[40vw] rounded-full bg-amber-500/20 dark:bg-amber-600/10 blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[50vw] h-[50vw] rounded-full bg-stone-400/20 dark:bg-stone-700/10 blur-[140px]"></div>
    </div>

    <div class="min-h-screen relative flex flex-col">
        <x-ts-toast />
        @include('layouts.partials.offcanvas')
        @include('layouts.partials.header')

        <main class="flex-grow w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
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

### Customizing Navigation Menu

```blade
{{-- resources/views/navigation-menu.blade.php --}}
<nav class="bg-white/80 dark:bg-stone-800/80 backdrop-blur-md border-b border-stone-200 dark:border-stone-700 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left side -->
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="h-8 w-auto text-amber-600" />
                        <span class="font-koulen text-xl text-stone-800 dark:text-stone-100">Family Tree</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden space-x-1 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-stone-700 dark:text-stone-300 hover:text-amber-600 dark:hover:text-amber-400">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    @auth
                        @can('viewAny', App\Models\Person::class)
                            <x-nav-link :href="route('people.index')" :active="request()->routeIs('people.*')" class="text-stone-700 dark:text-stone-300 hover:text-amber-600 dark:hover:text-amber-400">
                                {{ __('People') }}
                            </x-nav-link>
                        @endcan
                        
                        <x-nav-link :href="route('team.show', currentTeam())" :active="request()->routeIs('team.show')" class="text-stone-700 dark:text-stone-300 hover:text-amber-600 dark:hover:text-amber-400">
                            {{ __('My Tree') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Right side -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 gap-2">
                <!-- Theme Toggle -->
                <button 
                    type="button" 
                    x-on:click="darkTheme = !darkTheme"
                    class="p-2 rounded-lg text-stone-600 dark:text-stone-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors"
                >
                    <x-heroicon-o-sun class="h-5 w-5" x-show="darkTheme" />
                    <x-heroicon-o-moon class="h-5 w-5" x-show="!darkTheme" />
                </button>

                <!-- Teams Dropdown -->
                @if (Auth::user()->allTeams()->count() > 1)
                    <x-team-switcher />
                @endif

                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot:trigger>
                        <button class="flex items-center gap-2 p-2 rounded-lg text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors">
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                            <x-heroicon-o-chevron-down class="h-4 w-4" />
                        </button>
                    </x-slot:trigger>

                    <x-slot:content>
                        <x-dropdown-link :href="route('profile.show')" class="text-stone-700 dark:text-stone-300">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        @can('viewAny', App\Models\Person::class)
                            <x-dropdown-link href="#" class="text-stone-700 dark:text-stone-300">
                                {{ __('Settings') }}
                            </x-dropdown-link>
                        @endcan

                        <div class="border-t border-stone-200 dark:border-stone-700"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-stone-700 dark:text-stone-300">
                                {{ __('Sign Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot:content>
                </x-dropdown>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button type="button" class="p-2 rounded-lg text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-stone-700" x-on:click="open = ! open">
                    <x-heroicon-o-bars-3 class="h-6 w-6" />
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="open" class="sm:hidden border-t border-stone-200 dark:border-stone-700 bg-white/95 dark:bg-stone-800/95 backdrop-blur-md">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @auth
                @can('viewAny', App\Models\Person::class)
                    <x-responsive-nav-link :href="route('people.index')" :active="request()->routeIs('people.*')">
                        {{ __('People') }}
                    </x-responsive-nav-link>
                @endcan
            @endauth
        </div>
    </div>
</nav>
```

### Customizing Jetstream Actions

```php
// app/Actions/Fortify/CreateNewUser.php
namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return DB::transaction(function () use ($input) {
            return tap(User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
            ]), function (User $user) {
                // Create a personal team for the user
                $this->createTeam($user);
            });
        });
    }

    protected function createTeam(User $user): Team
    {
        return $user->ownedTeams()->create([
            'name' => "{$user->name}'s Family",
            'personal_team' => true,
        ]);
    }
}
```

### Customizing Login Redirect

```php
// app/Providers/FortifyServiceProvider.php
namespace App\Providers;

use App\Http\Responses\LoginResponse;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Responses\TwoFactorLoginResponse;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LoginResponse::class,
            LoginResponse::class
        );
    }

    public function boot(): void
    {
        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::registerView(function () {
            return view('auth.register');
        });
    }
}
```

```php
// app/Http/Responses/LoginResponse.php
namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $request->session()->flash('flash.banner', 'Welcome back to your family tree!');
        
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        return redirect()->intended(config('fortify.home'));
    }
}
```

---

## 6. Color Palette Creation Tools and Resources

### Online Tools for Tailwind Color Palettes

#### 1. **Tailwind Palette Generator by Simeon Griggs**
- **URL**: https://www.tailwindcss.com/docs/customizing-colors
- **Best for**: Generating full shade scales from a base color
- **Features**: 
  - Start with a single color
  - Generates all 50-950 shades
  - Copy-paste config output

#### 2. **tints.dev (Official Tailwind CSS Tool)**
- **URL**: https://www.tints.dev/
- **Best for**: Precise control over lightness distribution
- **Features**:
  - Perceptual uniformity
  - OKLCH color space support
  - Adjustable hue/saturation shifts
  - API access for automation

#### 3. **Tailwind Color Tools by SteGaming**
- **URL**: https://tailwindcolor.tools/
- **Best for**: Pre-made palette inspiration
- **Features**:
  - Warm Earthy palette included
  - Color scheme generator
  - Export to CSS/Tailwind config

#### 4. **UI Colors (uicolors.app)**
- **URL**: https://uicolors.app/color-palette-generator
- **Best for**: Quick palette generation
- **Features**:
  - Auto color scheme detection
  - Lock colors for refinement
  - Real UI component preview

#### 5. **SaaSykit Tailwind Color Scheme Generator**
- **URL**: https://saasykit.com/tools/tailwindcss-color-scheme-generator
- **Best for**: Multiple color scheme options
- **Features**:
  - Monochromatic, analogous, complementary, triadic schemes
  - Adjustable saturation and number of shades
  - Export options

#### 6. **ColorMagic**
- **URL**: https://colormagic.app/
- **Best for**: Warm earth tone inspiration
- **Features**:
  - AI-powered palette generation
  - Warm Earth palette pre-made
  - Adjust brightness/saturation/warmth
  - CSS variable export

### Color Naming Resources

#### **Color-Name.com**
- **URL**: https://www.color-name.com/
- **Best for**: Naming hex colors uniquely
- **Features**:
  - By hex input
  - Complementary/analogous/triadic palette suggestions

### Color Theory Resources for Family-Oriented Design

#### Warm Earth Tone Principles
1. **Hue Range**: 20-60 degrees (reds, oranges, yellows)
2. **Saturation**: 30-60% (muted, not overly vibrant)
3. **Lightness**: 20-80% (good contrast without harshness)
4. **Complementary**: Cool blues/greens for contrast (use sparingly)

#### Recommended Palette Combinations for Genealogy

| Purpose | Primary Hue | Accent Hue |
|---------|-------------|------------|
| Heritage/Traditional | Brown (30) | Amber (38) |
| Nature/Organic | Green (142) | Amber (38) |
| Warm/Cosy | Orange (25) | Rose (350) |
| Classic/Elegant | Stone (30) | Emerald (166) |

### Generating Shade Scales Manually

For precise control, use OKLCH values:

```javascript
// Example: Warm amber in OKLCH
const amberScale = {
    50: 'oklch(97.5% 0.02 80)',
    100: 'oklch(94% 0.04 80)',
    200: 'oklch(88% 0.08 80)',
    300: 'oklch(78% 0.12 80)',
    400: 'oklch(68% 0.14 80)',
    500: 'oklch(60% 0.16 80)',  // Base
    600: 'oklch(52% 0.15 75)',
    700: 'oklch(44% 0.13 70)',
    800: 'oklch(36% 0.10 65)',
    900: 'oklch(28% 0.08 60)',
    950: 'oklch(20% 0.05 55)',
};
```

### CSS Custom Properties Pattern

```css
/* Warm family theme variables */
:root {
    /* Primary: Warm Earth Brown */
    --family-primary-50: oklch(97% 0.01 35);
    --family-primary-100: oklch(94% 0.02 35);
    --family-primary-200: oklch(88% 0.05 35);
    --family-primary-300: oklch(78% 0.08 35);
    --family-primary-400: oklch(65% 0.12 35);
    --family-primary-500: oklch(55% 0.14 35);
    --family-primary-600: oklch(45% 0.13 35);
    --family-primary-700: oklch(38% 0.10 35);
    --family-primary-800: oklch(30% 0.07 35);
    --family-primary-900: oklch(22% 0.05 35);
    --family-primary-950: oklch(15% 0.03 35);
    
    /* Accent: Golden Amber */
    --family-accent-50: oklch(97% 0.02 75);
    --family-accent-500: oklch(65% 0.18 75);
    --family-accent-600: oklch(55% 0.17 75);
    
    /* Semantic */
    --family-success: oklch(55% 0.15 145);
    --family-warning: oklch(70% 0.18 75);
    --family-danger: oklch(55% 0.20 25);
}
```

---

## Quick Reference: Key Files to Customize

| Purpose | File | Action |
|---------|------|--------|
| Tailwind Config | `tailwind.config.js` | Add warm color palette |
| PostCSS | `postcss.config.js` | Add nesting plugin |
| Vite Config | `vite.config.js` | Configure build optimization |
| CSS Entry | `resources/css/app.css` | Add custom utilities, CSS variables |
| JS Entry | `resources/js/app.js` | Add Alpine plugins |
| Main Layout | `resources/views/layouts/app.blade.php` | Customize background, fonts |
| Navigation | `resources/views/navigation-menu.blade.php` | Warm theme styling |
| Components | `resources/views/components/*.blade.php` | Custom styling |
| TallStackUI | `AppServiceProvider::boot()` | Soft personalization |
| Jetstream | `app/Actions/Fortify/*` | Custom authentication |

---

## Summary of Versions

| Package | Version | Purpose |
|---------|---------|---------|
| Laravel | ^11.42 | PHP Framework |
| Livewire | ^3.5 | Reactive components |
| Jetstream | ^5.3 | Authentication scaffolding |
| TallStackUI | ^2.0-beta | Component library |
| Filament | ^3.2 | Admin panel |
| Tailwind CSS | ^3.4.14 | Utility-first CSS |
| Vite | ^6.1 | Build tool |
| PostCSS | ^8.4.47 | CSS processing |
| @tailwindcss/forms | ^0.5.10 | Form styling |
| @tailwindcss/typography | ^0.5.16 | Prose styling |
| @tabler/icons | ^3.30.0 | Icon library |
| blade-tabler-icons | ^3.30 | Blade icon components |

---

## Next Steps

1. **Define Color Palette**: Use tints.dev or tailwindcolor.tools to generate a warm earth-tone palette
2. **Update tailwind.config.js**: Add custom colors with full shade scales
3. **Customize TallStackUI**: Configure soft personalization in AppServiceProvider
4. **Publish Jetstream Views**: Run vendor:publish and customize authentication cards
5. **Update Layout Components**: Apply warm theme to layouts, navigation, and cards
6. **Test Dark Mode**: Ensure warm tones work in both light and dark modes
7. **Build Assets**: Run `npm run build` for production assets
