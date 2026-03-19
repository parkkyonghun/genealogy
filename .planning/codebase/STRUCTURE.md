# Genealogy Application Structure

## Top-Level Directory Overview

```
/genealogy/
├── app/                    # Application source code
├── bootstrap/              # Framework bootstrap
├── config/                 # Configuration files
├── database/               # Migrations, factories, seeders
├── lang/                   # Translation files
├── node_modules/           # Node.js dependencies
├── public/                 # Publicly accessible files
├── resources/              # Views, CSS, JS
├── routes/                 # Route definitions
├── storage/                # Storage (logs, uploads)
├── tests/                  # Test files
├── vendor/                 # Composer dependencies
├── .env                    # Environment configuration
├── .env.example            # Environment template
├── composer.json           # PHP dependencies
├── package.json            # Node.js dependencies
├── docker-compose.yml      # Docker services
├── Dockerfile              # Docker image
├── vite.config.js          # Vite bundler config
├── tailwind.config.js      # Tailwind CSS config
└── phpunit.xml             # PHPUnit config
```

---

## Directory Purposes

### `/app/` - Application Core
**Purpose**: Main application source code following PSR-4 autoloading.

```
app/
├── Actions/           # Action classes (Jetstream/Fortify)
├── Countries.php      # Country data helper
├── Helpers/           # Helper functions
├── Http/              # HTTP layer (controllers, middleware)
├── Listeners/         # Event listeners
├── Livewire/          # Livewire components
├── Models/            # Eloquent models
├── Notifications/     # Notification classes
├── PersonPhotos.php   # Photo handling service
├── Php/               # PHP business logic (GEDCOM)
├── Policies/          # Authorization policies
├── Providers/         # Service providers
├── Rules/             # Custom validation rules
└── View/              # View components
```

### `/app/Actions/` - Action Classes
**Purpose**: Encapsulated business actions, primarily for Jetstream.

```
Actions/
├── Fortify/           # Fortify action overrides
└── Jetstream/         # Jetstream action overrides
```

### `/app/Helpers/` - Helper Functions
**Purpose**: Global helper functions and facades.

| File | Purpose |
|------|---------|
| `settingHelpers.php` | Application settings access via `settings()` |

### `/app/Http/` - HTTP Layer
**Purpose**: Controllers, middleware, and HTTP responses.

```
Http/
├── Controllers/
│   ├── Back/          # Backend controllers
│   ├── Front/         # Frontend controllers
│   └── Controller.php # Base controller
├── Middleware/
│   ├── IsDeveloper.php       # Developer access control
│   ├── Localization.php      # Language detection
│   └── LogAllRequests.php    # Request logging
└── Responses/
    ├── LoginResponse.php     # Post-login redirect
    └── RegisterResponse.php  # Post-registration redirect
```

### `/app/Livewire/` - Livewire Components
**Purpose**: Interactive UI components with server-side rendering.

```
Livewire/
├── Backups/           # Backup management
├── Developer/         # Developer tools
├── Forms/             # Form objects
│   ├── Developer/
│   └── People/        # Person-related forms
├── Gedcom/            # GEDCOM import/export UI
├── People/            # Person management
│   ├── Add/           # Add person forms
│   ├── Edit/          # Edit person forms
│   ├── Ancestors.php  # Ancestors view
│   ├── Children.php   # Children view
│   ├── Datasheet.php  # Data export
│   ├── Descendants.php # Descendants view
│   ├── Family.php     # Family view
│   ├── Files.php      # File management
│   ├── Gallery.php    # Photo gallery
│   ├── Heading.php    # Chart heading
│   ├── History.php    # Activity history
│   ├── Partners.php   # Partners view
│   ├── Person.php     # Person detail
│   ├── Profile.php    # Profile view
│   ├── Search.php     # Search interface
│   └── Siblings.php   # Siblings view
├── Traits/            # Reusable Livewire traits
├── Team.php           # Team component
├── Teamlog.php        # Team activity log
├── Peoplelog.php      # People activity log
└── Test.php           # Test component
```

### `/app/Models/` - Eloquent Models
**Purpose**: Database entity representations.

| Model | Table | Purpose |
|-------|-------|---------|
| `Couple.php` | `couples` | Partner relationships |
| `Gender.php` | `genders` | Gender lookup |
| `Membership.php` | `team_user` | Team membership |
| `Person.php` | `people` | Core genealogical entity |
| `PersonMetadata.php` | `person_metadata` | Extended person data |
| `Setting.php` | `settings` | App configuration |
| `Team.php` | `teams` | Multi-tenant teams |
| `TeamInvitation.php` | `team_invitations` | Team invites |
| `User.php` | `users` | User accounts |

### `/app/Php/` - Business Logic
**Purpose**: Non-Laravel PHP classes for domain logic.

```
Php/
└── Gedcom/
    ├── Export.php     # GEDCOM export logic
    └── Import.php     # GEDCOM import logic
```

### `/app/Rules/` - Validation Rules
**Purpose**: Custom validation rule classes.

| Rule | Purpose |
|------|---------|
| `DobValid.php` | Date of birth validation |
| `DodValid.php` | Date of death validation |
| `YobValid.php` | Year of birth validation |
| `YodValid.php` | Year of death validation |

### `/bootstrap/` - Framework Bootstrap
**Purpose**: Application initialization.

```
bootstrap/
├── app.php            # Application factory
├── cache/             # Compiled files
└── providers.php      # Service providers
```

### `/config/` - Configuration
**Purpose**: Application and package configurations.

| File | Purpose |
|------|---------|
| `activitylog.php` | Spatie activity log |
| `app.php` | Core application settings |
| `auth.php` | Authentication guards |
| `backup.php` | Spatie backup |
| `cache.php` | Cache configuration |
| `database.php` | Database connections |
| `debugbar.php` | Debug bar |
| `filament.php` | Filament admin (unused) |
| `filesystems.php` | File storage |
| `fortify.php` | Fortify auth |
| `ide-helper.php` | IDE helper |
| `jetstream.php` | Jetstream auth |
| `laravellocalization.php` | Multi-language |
| `livewire.php` | Livewire config |
| `location.php` | Geolocation |
| `log-viewer.php` | Log viewer |
| `logging.php` | Logging channels |
| `mail.php` | Email configuration |
| `media-library.php` | Media handling |
| `queue.php` | Queue configuration |
| `sanctum.php` | API auth |
| `services.php` | External services |
| `session.php` | Sessions |
| `tallstackui.php` | UI personalization |

### `/database/` - Database Files
**Purpose**: Migrations, factories, and seeders.

```
database/
├── factories/         # Model factories for testing
├── migrations/         # Database schema
└── seeders/           # Initial data
```

### `/lang/` - Translations
**Purpose**: Multi-language support.

| Locale | Language |
|--------|----------|
| `de/` | German |
| `en/` | English |
| `es/` | Spanish |
| `fr/` | French |
| `km/` | Khmer |
| `nl/` | Dutch |
| `pt/` | Portuguese |
| `vi/` | Vietnamese |
| `zh_cn/` | Chinese (Simplified) |

### `/public/` - Public Assets
**Purpose**: Web-accessible files.

```
public/
├── build/             # Vite build output
├── gedcom/            # Sample GEDCOM files
├── img/               # Static images
│   └── help/          # Help documentation images
├── index.php          # Web entry point
├── robots.txt         # Search engine rules
└── vendor/            # Published vendor assets
```

### `/resources/` - Frontend Resources
**Purpose**: Views, styles, and scripts.

```
resources/
├── css/               # Stylesheets
├── js/                # JavaScript
├── markdown/          # Markdown content
└── views/             # Blade templates
    ├── about.blade.php
    ├── api/
    ├── auth/
    ├── back/          # Backend views
    ├── components/    # Blade components
    ├── emails/        # Email templates
    ├── errors/        # Error pages
    ├── help.blade.php
    ├── home.blade.php
    ├── layouts/       # Master layouts
    ├── livewire/     # Livewire views
    ├── navigation-menu.blade.php
    ├── policy.blade.php
    ├── profile/
    ├── teams/
    └── terms.blade.php
```

### `/routes/` - Route Definitions
**Purpose**: Application routing.

| File | Purpose |
|------|---------|
| `web.php` | Main web routes |
| `api.php` | API routes |
| `console.php` | Artisan commands |

### `/tests/` - Test Suite
**Purpose**: Application tests.

```
tests/
├── Jetstream/        # Jetstream feature tests
├── TestCase.php      # Base test case
└── Unit/             # Unit tests
```

---

## Key File Locations

### Entry Points
| File | Path |
|------|------|
| Web | `public/index.php` |
| CLI | `artisan` |

### Configuration
| Purpose | Path |
|---------|------|
| Main config | `config/app.php` |
| Database | `config/database.php` |
| Environment | `.env` |

### Models
| Entity | Path |
|--------|------|
| Person | `app/Models/Person.php` |
| User | `app/Models/User.php` |
| Team | `app/Models/Team.php` |
| Couple | `app/Models/Couple.php` |

### Controllers
| Controller | Path |
|------------|------|
| Base | `app/Http/Controllers/Controller.php` |
| Back People | `app/Http/Controllers/Back/PeopleController.php` |
| Back Team | `app/Http/Controllers/Back/TeamController.php` |
| Front Page | `app/Http/Controllers/Front/PageController.php` |

### Routes
| Route File | Path |
|------------|------|
| Web routes | `routes/web.php` |

### Views
| View | Path |
|------|------|
| App layout | `resources/views/layouts/app.blade.php` |
| Person show | `resources/views/back/people/show.blade.php` |

### Migrations
| Table | Migration |
|-------|-----------|
| Users | `database/migrations/0001_01_01_000001_create_users_table.php` |
| Teams | `database/migrations/2024_01_01_100001_create_teams_table.php` |
| People | `database/migrations/2024_03_03_300001_create_people_table.php` |
| Couples | `database/migrations/2024_03_03_300003_create_couples_table.php` |

---

## Naming Conventions

### PHP Files
- **Classes**: `PascalCase` (e.g., `PersonController.php`, `PersonForm.php`)
- **Traits**: `PascalCase` with `Trait` suffix (e.g., `TrimStringsAndConvertEmptyStringsToNull.php`)
- **Interfaces**: Not explicitly used; traits serve this purpose

### Classes & Namespaces
| Type | Convention | Example |
|------|------------|---------|
| Models | Singular PascalCase | `Person`, `TeamInvitation` |
| Controllers | PascalCase with `Controller` | `PeopleController` |
| Livewire Components | PascalCase | `Person`, `Ancestors` |
| Form Classes | PascalCase with `Form` | `PersonForm` |
| Middleware | PascalCase | `Localization` |
| Rules | PascalCase with `Valid` | `DobValid`, `YobValid` |
| Policies | Entity + `Policy` | `TeamPolicy` |

### Database Tables
| Convention | Example |
|------------|---------|
| Plural snake_case | `people`, `team_user` |
| Pivot tables | Alphabetical, underscored (`team_user`) |

### Database Columns
- **Foreign keys**: `snake_case_id` (e.g., `father_id`, `mother_id`, `team_id`)
- **Boolean flags**: `is_*` prefix (e.g., `is_developer`, `is_married`)
- **Soft deletes**: `deleted_at` (Laravel convention)

### Routes
- **Route names**: Dot notation, resource-based (e.g., `people.show`, `people.ancestors`)
- **URI pattern**: Lowercase, hyphenated (e.g., `/people/{person}/ancestors`)

### Views
- **Blade files**: kebab-case (e.g., `show.blade.php`, `add-partner.blade.php`)
- **Directory structure**: Mirrors controllers/routes

### Configuration
- **Config keys**: snake_case (e.g., `log_all_queries`)
- **Environment variables**: UPPER_SNAKE_CASE

---

## Important Configuration Files

### `config/app.php`
```php
// Key configurations:
'name'              // Application name
'timezone'          // UTC (critical for genealogical data)
'locale'            // Default: 'km' (Khmer)
'available_locales' // Supported languages
'backup'            // Backup settings
'image_upload'      // Photo upload constraints
'photo_folders'     // Photo storage paths
```

### `.env`
```
APP_NAME=Laravel
APP_ENV=local|production
APP_KEY=            // Encryption key
APP_DEBUG=true|false
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

BACKUP_DISK=backups
IMAGE_UPLOAD_MAX_WIDTH=600
IMAGE_UPLOAD_MAX_HEIGHT=800
```

### `composer.json`
```json
// Key dependencies:
"laravel/framework": "^11.42"
"laravel/jetstream": "^5.3"
"livewire/livewire": "^3.5"
"spatie/laravel-activitylog": "^4.10"
"spatie/laravel-medialibrary": "^11.12"
"spatie/laravel-backup": "^9.2"
"tallstackui/tallstackui": "^v2.0-beta"
```

### `docker-compose.yml`
Defines services for local development:
- `laravel.test` - Application container
- `postgres` - PostgreSQL 16 database
- `redis` - Redis cache/queue
