# Codebase Conventions

This document outlines the coding conventions and patterns used in this Laravel-based genealogy application.

## 1. Code Style

### 1.1 Formatting Standard

- **Formatter:** [Laravel Pint](https://laravel-pint.com/) with Laravel preset
- **Configuration:** `pint.json` in project root
- **Key formatting rules:**
  - Binary operators aligned with single-space minimal alignment (`=>`, `=`)
  - Short array syntax (`[]` instead of `array()`)
  - Single quotes for strings
  - No spaces inside parentheses
  - One statement per line
  - No blank lines after class opening
  - Control structure braces required

```bash
# Run code formatter
./vendor/bin/pint
```

### 1.2 Editor Configuration

- **EditorConfig** settings in `.editorconfig`
- **Indentation:** 4 spaces for PHP, Blade, YAML, Docker files
- **Line endings:** LF
- **Charset:** UTF-8
- **JSON files:** 2-space indentation

### 1.3 PHP Standards

- **Strict types:** All PHP files must declare `declare(strict_types=1);`
- **PHP version:** 8.3+
- **Namespace convention:** PSR-4 autoloading

---

## 2. Naming Conventions

### 2.1 File Naming

| Type | Convention | Example |
|------|------------|---------|
| Models | PascalCase singular | `Person.php`, `User.php` |
| Controllers | PascalCase with suffix | `PeopleController.php` |
| Livewire Components | PascalCase with directory grouping | `People/Person.php`, `People/Edit/Profile.php` |
| Livewire Forms | PascalCase with `Form` suffix | `PersonForm.php`, `ProfileForm.php` |
| Traits | camelCase with descriptive name | `TrimStringsAndConvertEmptyStringsToNull.php` |
| Policies | PascalCase with `Policy` suffix | `TeamPolicy.php` |
| Rules | PascalCase with `Valid` suffix | `DobValid.php`, `YobValid.php` |
| Middleware | PascalCase | `IsDeveloper.php`, `Localization.php` |
| Factories | PascalCase with `Factory` suffix | `UserFactory.php`, `TeamFactory.php` |
| Test Classes | PascalCase with `Test` suffix | `CreateTeamTest.php` |

### 2.2 Class Naming

```php
// Models - PascalCase singular noun
class Person extends Model { }
class User extends Authenticatable { }

// Controllers - PascalCase with Controller suffix
class PeopleController extends Controller { }

// Livewire - PascalCase with descriptive namespacing
namespace App\Livewire\People\Edit;
class Profile extends Component { }

// Actions - PascalCase describing the action
class CreateTeam implements CreatesTeams { }
```

### 2.3 Method and Variable Naming

```php
// Methods - camelCase
public function getActivitylogOptions(): LogOptions { }
public function scopeSearch(Builder $query, string $searchString): void { }

// Variables - camelCase
$firstname = 'John';
$searchString = 'query';

// Boolean methods - camelCase with is/has/can prefixes
public function isDeceased(): bool { }
public function hasPermission(string $permission): bool { }
public function isDeletable(): bool { }
```

### 2.4 Database Conventions

- **Tables:** Snake_case plural (`people`, `user_logs`, `team_invitations`)
- **Columns:** Snake_case (`firstname`, `surname`, `birth_date`)
- **Foreign keys:** Snake_case with `_id` suffix (`person_id`, `team_id`)
- **Pivot tables:** Singular alphabetically ordered (`couple_person` or `person_couple`)

---

## 3. Common Code Patterns

### 3.1 Model Structure Pattern

Models follow a consistent internal structure with section separators:

```php
class Person extends Model implements HasMedia
{
    use HasManyMergedRelation;
    use InteractsWithMedia;
    use LogsActivity;
    use SoftDeletes;

    /* -------------------------------------------------------------------------------------------- */
    // Mass Assignment
    protected $fillable = [];
    
    protected $casts = [];
    
    protected $appends = [];
    
    /* -------------------------------------------------------------------------------------------- */
    // Log activities
    public function getActivitylogOptions(): LogOptions { }
    public function tapActivity(Activity $activity, string $eventName): void { }
    
    /* -------------------------------------------------------------------------------------------- */
    // Global Scopes
    protected static function booted(): void { }
    
    /* -------------------------------------------------------------------------------------------- */
    // Local Scopes
    public function scopeSearch(Builder $query, string $searchString): void { }
    public function scopeOlderThan(Builder $query, ?string $birth_year): void { }
    
    /* -------------------------------------------------------------------------------------------- */
    // Accessors & Mutators
    protected function getNameAttribute(): ?string { }
    protected function getAgeAttribute(): ?int { }
    
    /* -------------------------------------------------------------------------------------------- */
    // Relations
    public function team(): BelongsTo { }
    public function children(): HasManyMerged { }
}
```

### 3.2 Trait Organization

Livewire components use traits consistently:

```php
class Profile extends Component
{
    use Interactions;  // From TallStackUI
    use TrimStringsAndConvertEmptyStringsToNull;  // Custom trait
    
    public Person $person;
    public ProfileForm $profileForm;
    
    public function mount(): void { }
    public function saveProfile() { }
    public function isDirty(): bool { }
    public function render(): View { }
}
```

### 3.3 Livewire Form Pattern

Form classes extend `Livewire\Form` and use attributes:

```php
class PersonForm extends Form
{
    public $firstname = null;
    public $surname = null;
    
    #[Validate]
    public $yob = null;
    
    #[Validate]
    public $dob = null;
    
    #[Computed(persist: true, seconds: 3600, cache: true)]
    public function genders(): Collection { }
    
    public function rules(): array { }
    public function messages(): array { }
    public function validationAttributes(): array { }
}
```

### 3.4 Controller Pattern

Controllers typically return views or redirect:

```php
class PeopleController extends Controller
{
    private function checkPermission(string $permission): void
    {
        abort_unless(auth()->user()->hasPermission($permission), 403, __('app.unauthorized_access'));
    }
    
    public function show(Person $person): View
    {
        return view('back.people.show', compact('person'));
    }
}
```

### 3.5 Action Pattern

Actions implement contracts and handle business logic:

```php
class CreateTeam implements CreatesTeams
{
    public function create(User $user, array $input): Team
    {
        Gate::forUser($user)->authorize('create', Jetstream::newTeamModel());
        
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
        ])->validateWithBag('createTeam');
        
        AddingTeam::dispatch($user);
        
        return $user->ownedTeams()->create([...]);
    }
}
```

### 3.6 Policy Pattern

Policies use `HandlesAuthorization` trait:

```php
class TeamPolicy
{
    use HandlesAuthorization;
    
    public function update(User $user, Team $team): bool
    {
        return $user->ownsTeam($team);
    }
}
```

---

## 4. Error Handling Approaches

### 4.1 Authorization

```php
// Abort with message (in controllers)
abort_unless(auth()->user()->hasPermission($permission), 403, __('app.unauthorized_access'));

// Gate facade (in actions)
Gate::forUser($user)->authorize('create', Jetstream::newTeamModel());

// Policy method
public function update(User $user, Team $team): bool
{
    return $user->ownsTeam($team);
}
```

### 4.2 Validation

```php
// Validator facade
Validator::make($input, [
    'name' => ['required', 'string', 'max:255'],
])->validateWithBag('createTeam');

// Livewire form validation
public function rules(): array
{
    return [
        'firstname' => ['nullable', 'string', 'max:255'],
        'surname'   => ['required', 'string', 'max:255'],
        'yob'       => ['nullable', 'integer', 'min:1', 'max:' . date('Y'), new YobValid],
    ];
}

// Custom validation rules
class DobValid implements DataAwareRule, ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->data['yob']) {
            if ($this->data['yob'] != date('Y', strtotime($value))) {
                $fail(__('person.dob_not_matching_yob', ['value' => $this->data['yob']]));
            }
        }
    }
}
```

### 4.3 Middleware

```php
class IsDeveloper
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_developer) {
            abort(403, 'Forbidden');
        }
        
        return $next($request);
    }
}
```

---

## 5. Comments and Documentation

### 5.1 PHPDoc Style

```php
/**
 * Get the attributes that should be cast.
 *
 * @return array<string, string>
 */
protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];
}

/**
 * Validate and create a new team for the given user.
 *
 * @param  array<string, string>  $input
 */
public function create(User $user, array $input): Team { }
```

### 5.2 Section Comments

Use section separators for code organization:

```php
/* -------------------------------------------------------------------------------------------- */
// Section Title
/* -------------------------------------------------------------------------------------------- */
```

### 5.3 Inline Comments

```php
// -------------------------------------------------------------------------
// Description of what the code does
// -------------------------------------------------------------------------
```

### 5.4 Relation Comments

Document relationships with description:

```php
/* returns TEAM (1 Team) based on team_id */
public function team(): BelongsTo { }

/* returns OWN NATURAL CHILDREN (n Person) based on father_id OR mother_id, ordered by dob */
public function children(): HasManyMerged { }
```

---

## 6. Directory Structure

```
app/
├── Actions/
│   ├── Fortify/          # Authentication actions
│   └── Jetstream/        # Team management actions
├── Http/
│   ├── Controllers/
│   │   ├── Back/         # Admin/backend controllers
│   │   └── Front/        # Public-facing controllers
│   ├── Middleware/
│   └── Responses/
├── Livewire/
│   ├── Forms/
│   │   └── People/       # Person-related forms
│   ├── People/
│   │   ├── Add/          # Add person components
│   │   ├── Edit/         # Edit person components
│   │   └── *.php         # View components
│   └── Traits/
├── Models/
├── Policies/
├── Providers/
└── Rules/                # Custom validation rules
```

---

## 7. Routes Organization

Routes are organized by feature with clear section comments:

```php
// -----------------------------------------------------------------------------------
// frontend routes
// -----------------------------------------------------------------------------------
Route::controller(App\Http\Controllers\Front\PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
});

// -----------------------------------------------------------------------------------
// backend routes
// -----------------------------------------------------------------------------------
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    
    // -----------------------------------------------------------------------------------
    // teams
    // -----------------------------------------------------------------------------------
    Route::controller(App\Http\Controllers\Back\TeamController::class)->group(function () { });
    
    // -----------------------------------------------------------------------------------
    // people
    // -----------------------------------------------------------------------------------
    Route::controller(App\Http\Controllers\Back\PeopleController::class)->group(function () { });
});
```

---

## 8. Helper Functions

Helper functions are placed in the `Helpers` directory:

```php
// app/Helpers/settingHelpers.php
if (! function_exists('settings')) {
    function settings(?string $key = null, $default = null)
    {
        if ($key === null) {
            return app('settings');
        }
        
        return app('settings')->get($key, $default);
    }
}
```

---

## 9. Best Practices

1. **Use strict types:** Always declare `declare(strict_types=1);`
2. **Use type hints:** Include return types and parameter types
3. **Use short array syntax:** `[]` instead of `array()`
4. **Use Livewire forms:** Encapsulate form logic in Form classes
5. **Use traits:** Reuse common functionality
6. **Use scopes:** Define query constraints in model scopes
7. **Use policies:** Centralize authorization logic
8. **Use actions:** Encapsulate business logic
9. **Use factories:** Create test data consistently
10. **Run Pint:** Format code before committing
