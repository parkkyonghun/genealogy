# Genealogy Application Architecture

## Overview

This is a **Laravel 11** application for managing genealogical data (family trees). It uses **Jetstream** for authentication and team management, **Livewire** for dynamic frontend components, and **TallStackUI** for the UI component library.

---

## Design Patterns

### 1. **MVC (Model-View-Controller)**
The core architectural pattern used throughout the application.

- **Models**: Located in `app/Models/` - Eloquent models for database entities
- **Views**: Blade templates in `resources/views/`
- **Controllers**: HTTP controllers in `app/Http/Controllers/`

### 2. **Service Layer Pattern**
Business logic is organized in dedicated service classes:
- `app/Php/Gedcom/Export.php` - GEDCOM file export logic
- `app/Php/Gedcom/Import.php` - GEDCOM file import logic

### 3. **Form Object Pattern**
Livewire form classes handle validation and data management:
- Located in `app/Livewire/Forms/`
- Examples: `PersonForm.php`, `ProfileForm.php`, `PartnerForm.php`

### 4. **Repository-Like Model Methods**
Eloquent models contain query scopes and relationship methods that act as repositories:
- `Person::scopeSearch()` - Global search functionality
- `Person::scopeOlderThan()` / `YoungerThan()` - Age-based filtering
- `Person::children()` - Complex merged relationship queries

### 5. **Middleware Pattern**
Request processing through middleware layers:
- `Localization` - Multi-language support
- `IsDeveloper` - Developer-only route protection
- `LogAllRequests` - Request logging (commented out)

### 6. **Policy Pattern**
Authorization handled via Laravel policies:
- `app/Policies/TeamPolicy.php`
- `app/Policies/UserPolicy.php`

### 7. **Trait-Based Code Reuse**
Shared functionality via traits:
- `TrimStringsAndConvertEmptyStringsToNull` - Form input processing
- `LogsActivity` - Activity logging integration
- `InteractsWithMedia` - Media library integration

### 8. **Observer Pattern (via Events)**
Jetstream team events:
- `TeamCreated`, `TeamUpdated`, `TeamDeleted`

### 9. **Value Object Pattern**
Helper classes for domain-specific functionality:
- `Countries` - Country data management
- `PersonPhotos` - Photo upload and processing
- `settingHelpers` - Application settings access

---

## Layered Architecture Components

### Layer 1: Presentation Layer
**Location**: `resources/views/`

| Directory | Purpose |
|-----------|---------|
| `layouts/` | Master templates (app.blade.php) |
| `back/` | Backend/admin views |
| `front/` | Public-facing views |
| `livewire/` | Livewire component views |
| `components/` | Reusable Blade components |

### Layer 2: Component Layer
**Location**: `app/Livewire/`

| Directory | Purpose |
|-----------|---------|
| `People/` | Person management components |
| `Gedcom/` | GEDCOM import/export UI |
| `Forms/` | Form classes for validation |
| `Backups/` | Backup management |
| `Developer/` | Developer tools |
| `Traits/` | Shared Livewire traits |

### Layer 3: Controller Layer
**Location**: `app/Http/Controllers/`

| Directory | Purpose |
|-----------|---------|
| `Back/` | Backend controllers |
| `Front/` | Frontend controllers |

Key controllers:
- `PeopleController` - Person CRUD operations
- `TeamController` - Team management
- `GedcomController` - GEDCOM operations
- `DeveloperController` - Developer dashboard

### Layer 4: Model/Service Layer
**Location**: `app/Models/` and `app/Php/`

| Component | Purpose |
|-----------|---------|
| `Person` | Core genealogical entity with complex relationships |
| `Team` | Multi-tenant team management |
| `User` | User authentication and authorization |
| `Couple` | Partnership relationships |
| `PersonMetadata` | Extended person attributes |
| `Gender` | Gender lookup table |
| `Setting` | Application settings |
| `Gedcom/Export` | GEDCOM export service |
| `Gedcom/Import` | GEDCOM import service |

### Layer 5: Infrastructure Layer
**Location**: `app/`, `config/`, `database/`

- **Migrations**: Database schema definitions
- **Factories**: Test data generation
- **Seeders**: Initial data population
- **Config files**: Application configuration

---

## Data Flow

### Typical Request Flow

```
1. HTTP Request
   |
   v
2. Web Middleware Stack
   |-- Localization middleware (language detection)
   |-- Session/Auth middleware
   |-- CSRF protection
   |
   v
3. Route Matching (routes/web.php)
   |
   v
4. Controller/Component
   |
   +---> Controller (for page views)
   |     |
   |     v
   |     View rendering (Blade templates)
   |
   +---> Livewire Component (for dynamic interactions)
         |
         v
         Form validation
         |
         v
         Model operations
         |
         v
         Livewire view rendering
   |
   v
5. Model Layer
   |-- Eloquent ORM
   |-- Relationships
   |-- Scopes
   |-- Media handling
   |
   v
6. Database (PostgreSQL)
```

### Person Creation Flow

```
AddPerson Livewire Component
   |
   v
PersonForm (validation)
   |
   v
Person::create() (Model)
   |
   v
PersonPhotos::save() (Photo processing)
   |
   v
Activity Log (automatic via trait)
   |
   v
Redirect to person profile
```

### Multi-Tenant Data Isolation

```
Person Model Global Scope
   |
   v
Filter by team_id based on auth()->user()->currentTeam->id
   |
   v
Developers bypass scope (is_developer flag)
```

---

## Key Abstractions and Interfaces

### Core Interfaces (implicit via traits)

| Trait/Interface | Purpose |
|-----------------|---------|
| `HasMedia` | Media library integration |
| `LogsActivity` | Activity tracking |
| `HasApiTokens` | API authentication |
| `TwoFactorAuthenticatable` | 2FA support |
| `SoftDeletes` | Soft delete support |
| `HasFactory` | Model factories |

### Custom Rules

| Rule | Purpose |
|------|---------|
| `YobValid` | Year of birth validation |
| `DobValid` | Date of birth validation |
| `YodValid` | Year of death validation |
| `DodValid` | Date of death validation |

### Form Classes

| Form | Purpose |
|------|---------|
| `PersonForm` | Person creation/editing |
| `ProfileForm` | Profile editing |
| `ContactForm` | Contact info editing |
| `DeathForm` | Death information |
| `FamilyForm` | Family relationships |
| `FatherForm` | Father assignment |
| `MotherForm` | Mother assignment |
| `ChildForm` | Child assignment |
| `PartnerForm` | Partner/couple management |

---

## Entry Points and Main Modules

### Entry Points

| File | Purpose |
|------|---------|
| `public/index.php` | Web entry point |
| `artisan` | CLI entry point |
| `routes/web.php` | Web routes |
| `routes/api.php` | API routes |
| `routes/console.php` | Scheduled commands |

### Main Modules

#### 1. Authentication Module
- **Package**: Laravel Jetstream
- **Features**: Registration, login, 2FA, team management
- **Config**: `config/jetstream.php`, `config/fortify.php`

#### 2. Person Management Module
- **Location**: `app/Livewire/People/`
- **Features**: CRUD, family relationships, photos, files
- **Models**: `Person`, `Couple`, `PersonMetadata`

#### 3. GEDCOM Module
- **Location**: `app/Php/Gedcom/`, `app/Livewire/Gedcom/`
- **Features**: Import/export genealogical data
- **Formats**: GEDCOM 5.5/7.0

#### 4. Team Management Module
- **Location**: `app/Http/Controllers/Back/TeamController.php`
- **Features**: Create teams, invite members, transfer ownership
- **Notifications**: `OwnershipTransferred`

#### 5. Media Module
- **Package**: Spatie Media Library
- **Features**: Photo uploads, file attachments
- **Collections**: `photos`, `files`
- **Processing**: Image resizing, watermarking

#### 6. Activity Logging Module
- **Package**: Spatie Activity Log
- **Features**: Track all model changes
- **Log Names**: `person_couple`, `user_team`

#### 7. Backup Module
- **Package**: Spatie Backup
- **Features**: Automated backups, cleanup
- **UI**: Livewire component in `app/Livewire/Backups/`

#### 8. Developer Tools Module
- **Location**: `app/Http/Controllers/Back/DeveloperController.php`
- **Features**: Settings, user management, logs, statistics
- **Access**: `is_developer` user flag

#### 9. Localization Module
- **Middleware**: `App\Http\Middleware\Localization`
- **Locales**: Khmer, English, German, Spanish, French, Dutch, Portuguese, Vietnamese, Chinese
- **Config**: `config/laravellocalization.php`

---

## Key Configuration Files

| File | Purpose |
|------|---------|
| `config/app.php` | Application settings, locales, image upload |
| `config/database.php` | Database connections |
| `config/jetstream.php` | Jetstream features |
| `config/fortify.php` | Authentication behavior |
| `config/media-library.php` | Media processing |
| `config/activitylog.php` | Activity logging |
| `config/backup.php` | Backup configuration |
| `config/tallstackui.php` | UI personalization |

---

## Dependencies Summary

### Core Framework
- **Laravel 11.42+**: Application framework
- **PHP 8.3+**: Runtime

### Authentication & Teams
- **Laravel Jetstream 5.3**: Authentication scaffolding
- **Laravel Sanctum 4.0**: API authentication
- **Laravel Fortify**: Authentication backend

### UI & Frontend
- **Livewire 3.5**: Dynamic components
- **TallStackUI 2.0-beta**: UI component library
- **Tailwind CSS 3.4**: Styling

### Data & Storage
- **PostgreSQL**: Primary database
- **Spatie Media Library 11.12**: Media management
- **Intervention Image 3.11**: Image processing

### Utilities
- **Spatie Activity Log 4.10**: Change tracking
- **Spatie Backup 9.2**: Database backups
- **Log Viewer 3.14**: Log viewing UI
- **World Countries 2.9**: Country data
- **Laravel Location 7.4**: Geolocation

### Development
- **Laravel Debugbar 3.14**: Debugging
- **Laravel IDE Helper 3.5**: IDE support
- **Laravel Pint 1.20**: Code formatting
