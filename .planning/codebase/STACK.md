# Technology Stack Documentation

## Overview

This is a Laravel-based genealogy management application built with modern web technologies. The application provides family tree management with support for media uploads, multi-language content, and team collaboration.

---

## Languages and Runtime

| Language | Version | Purpose |
|----------|---------|---------|
| **PHP** | ^8.3 | Primary backend language |
| **JavaScript** | ES2022+ | Frontend interactivity |
| **Node.js** | 23.x | Build tooling and asset compilation |

---

## Backend Framework

### Core Framework
- **Laravel** ^11.42 - PHP web application framework

### Authentication & Authorization
- **Laravel Jetstream** ^5.3 - Authentication scaffolding
- **Laravel Sanctum** ^4.0 - API token authentication
- Features enabled: Profile Photos, API Access, Teams with Invitations, Account Deletion

### Content Management & Admin
- **Filament Tables** ^3.2 - Admin panel and table builder
- **Livewire** ^3.5 - Full-stack Laravel framework for UI

---

## Frontend Framework

### Styling
- **Tailwind CSS** ^3.4.14 - Utility-first CSS framework
- **@tailwindcss/forms** ^0.5.10 - Tailwind form styling plugin
- **@tailwindcss/typography** ^0.5.16 - Prose/content typography plugin

### UI Components
- **TallStackUI** ^2.0-beta - Laravel UI components library
- **@tabler/icons** ^3.30.0 - Icon library
- **blade-tabler-icons** ^3.30 - Blade component wrapper for Tabler icons

### JavaScript
- **Axios** ^1.7.9 - HTTP client library
- **Vite** ^6.1 - Next-generation frontend build tool
- **laravel-vite-plugin** ^1.2 - Vite integration for Laravel

### Frontend Build
- **PostCSS** ^8.4.47 - CSS transformation tool
- **postcss-nesting** ^13.0.0 - Nesting support for PostCSS
- **autoprefixer** ^10.4.20 - Vendor prefixer

---

## Data & Storage

### Database
- **PostgreSQL** (Primary) - Relational database
- **SQLite** (Development) - Lightweight database for local development

### File Storage
- **Laravel Filesystem** - Local disk storage
- **AWS S3** - Cloud storage (configurable)
- Custom disks configured for: Photos, Files, Imports, Profiles, Backups

### Media Management
- **spatie/laravel-medialibrary** ^11.12 - Media file management
- **intervention/image** ^3.11 - Image manipulation
- Image optimization support with multiple formats (JPEG, PNG, WebP, AVIF, SVG, GIF)
- Responsive image generation

---

## Backend Packages

### Database Utilities
- **korridor/laravel-has-many-merged** ^1.1 - Eloquent relationship helpers
- **stevebauman/location** ^7.4 - IP-based geolocation

### Activity & Logging
- **spatie/laravel-activitylog** ^4.10 - Activity logging
- **opcodesio/log-viewer** ^3.14 - Log viewing interface
- **laravel/tinker** ^2.10 - Interactive REPL

### Backup & Maintenance
- **spatie/laravel-backup** ^9.2 - Database and file backups

### Internationalization
- **alisalehi/laravel-lang-files-translator** ^1.0 - Language file management
- **stefangabos/world_countries** ^2.9 - World country data

### Development Tools
- **barryvdh/laravel-debugbar** ^3.14 - Debug toolbar
- **barryvdh/laravel-ide-helper** ^3.5 - IDE autocompletion
- **fakerphp/faker** ^1.24 - Fake data generation
- **laravel/pint** ^1.20 - Code formatter
- **laravel/sail** ^1.41 - Browser automation testing
- **nunomaduro/collision** ^8.6 - Error handling
- **mockery/mockery** ^1.6 - Mocking library
- **phpunit/phpunit** ^11.5 - Testing framework
- **spatie/laravel-ignition** ^2.9 - Error page improvements

---

## Build Tools & Configuration

### Build Configuration
```javascript
// vite.config.js
- Input files: resources/css/app.css, resources/js/app.js
- Refresh paths: app/Livewire/** for hot reload
```

### Database Configuration
- Multiple database drivers: SQLite, MySQL, MariaDB, PostgreSQL, SQLSRV
- Redis support for caching and sessions
- Queue connection: database

### Session & Cache
- Session driver: Database
- Cache store: Database
- Queue connection: Database

---

## Deployment

### Docker
- **Base image**: php:8.3-apache
- **Services**: PostgreSQL 16, Redis 7
- **Extensions**: pdo_pgsql, bcmath, zip, redis

### Environment Variables (.env)
- Railway deployment support (PostgreSQL integration)
- S3-compatible storage
- Multiple mail drivers (SMTP, Postmark, AWS SES, Mailgun)

---

## Package Manager

| Manager | Lock File | Purpose |
|---------|-----------|---------|
| **Composer** | composer.lock | PHP dependencies |
| **npm** | package-lock.json | JavaScript dependencies |

---

## Summary

| Category | Technology |
|----------|------------|
| Backend | Laravel 11, PHP 8.3 |
| Frontend | Livewire, Tailwind CSS, Vite |
| Database | PostgreSQL (primary), SQLite (dev) |
| Cache/Session | Redis, Database |
| Auth | Jetstream + Sanctum |
| Admin | Filament Tables |
| Media | Spatie Media Library |
| Icons | Tabler Icons |
| Backup | Spatie Laravel Backup |
