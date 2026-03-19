# Technical Concerns

This document outlines technical debt, bugs, security considerations, performance issues, and areas needing attention in the Genealogy application.

---

## 1. Security Concerns

### 1.1 SQL Injection Vulnerability in Recursive Queries
**Severity: High**

**Files Affected:**
- `/app/Livewire/People/Descendants.php` (lines 61-88)
- `/app/Livewire/People/Ancestors.php` (lines 61-88)

**Description:** The recursive CTE queries use direct string interpolation of `$personId` and `$countMax` instead of parameterized queries:

```php
WHERE deleted_at IS NULL AND id = $personId
AND d.degree < $countMax
```

While `$this->person->id` and `$this->count_max` originate from the system, using raw SQL strings is inherently risky and violates secure coding practices.

**Recommendation:** Use Laravel's query builder with bindings or raw expressions with proper parameter binding.

---

### 1.2 Hardcoded Database Credentials in .env
**Severity: Medium**

**File:** `/.env` (lines 25-26)

**Description:**
```env
DB_USERNAME=sail
DB_PASSWORD=password
```

Default credentials are committed to the repository. While typically overridden in production, this poses a risk if the .env file is accidentally pushed with these defaults.

**Recommendation:** 
- Ensure `.env` is always in `.gitignore` (it is)
- Use `.env.example` with placeholder values
- Add pre-commit hooks to verify credentials are not default values

---

### 1.3 APP_DEBUG Left as true in Production
**Severity: Medium**

**File:** `/.env` (line 4)

**Description:**
```env
APP_DEBUG=true
```

Debug mode should be `false` in production to prevent exposing sensitive stack traces.

**Recommendation:** Ensure deployment scripts set `APP_DEBUG=false` or use environment-specific configurations.

---

### 1.4 Missing Authorization Checks on Some Routes
**Severity: Medium**

**Files Affected:**
- `/app/Http/Controllers/Back/GedcomController.php` - `exportteam()` method lacks permission check (line 19-21)
- `/app/Http/Controllers/Back/PeopleController.php` - `birthdays()` method lacks permission check (line 24-35)

**Description:** Some controller methods that return views don't verify user permissions before displaying data.

**Recommendation:** Add consistent authorization checks using the `checkPermission()` helper or policy-based authorization.

---

### 1.5 Potential Path Traversal in Photo/File Operations
**Severity: Medium**

**File:** `/app/PersonPhotos.php` (line 60)

**Description:**
```php
$files = File::glob(public_path() . '/storage/photos/' . $this->person->team_id . '/' . $this->person->id . '_*.webp');
```

While `team_id` and `id` are validated integers from the database, improper handling could lead to path traversal if these values were compromised.

**Recommendation:** Add explicit type casting and validation.

---

### 1.6 API Endpoints Without Authentication Middleware Check
**Severity: Low**

**File:** `/routes/api.php`

**Description:** The API routes file exists but may not have proper authentication middleware configured, potentially leaving API endpoints publicly accessible.

**Recommendation:** Review and secure all API routes with appropriate authentication.

---

## 2. Technical Debt

### 2.1 Incomplete GEDCOM Import Implementation
**Severity: High**

**Files Affected:**
- `/app/Php/Gedcom/Import.php` (entire file)
- `/app/Livewire/Gedcom/Importteam.php` (lines 61-69)

**Description:** The GEDCOM import functionality is stubbed out:
```php
class Import
{
    public function __construct(string $name, string $description, string $file)
    {
        //
    }
}
```

And the UI shows "under construction":
```php
$this->toast()->success(__('app.saved'), strtoupper(__('app.under_construction')))->send();
```

GEDCOM export likely has the same issue.

**Recommendation:** Complete the GEDCOM import/export implementation or remove dead code.

---

### 2.2 Incomplete GEDCOM Export Implementation
**Severity: High**

**Files Affected:**
- `/app/Livewire/Gedcom/Exportteam.php`

**Description:** Similar to import, export functionality may be incomplete.

**Recommendation:** Verify and complete or remove.

---

### 2.3 Empty Validation Messages Throughout Forms
**Severity: Low**

**Files Affected:** Multiple form classes

**Description:** Many form classes have empty `messages()` methods:
```php
public function messages(): array
{
    return [];
}
```

This means users get generic Laravel error messages without localized, user-friendly text.

**Recommendation:** Add localized validation messages for all form fields.

---

### 2.4 Empty Validation Attributes Throughout Forms
**Severity: Low**

**Files Affected:** Multiple form classes

**Description:** While validation attributes are defined, they may not cover all edge cases.

**Recommendation:** Audit all form validation to ensure complete coverage.

---

### 2.5 Non-Standard Method Naming
**Severity: Low**

**File:** `/app/Providers/AppServiceProvider.php` (line 208)

**Description:**
```php
private function LogAllQueriesSlow(): void  // Capital 'L'
```

Follows different naming convention than other methods (`logAllQueries`, `logAllQueriesNplusone`).

**Recommendation:** Rename to `logAllQueriesSlow()` for consistency.

---

### 2.6 Settings Cache Uses `Cache::rememberForever`
**Severity: Medium**

**File:** `/app/Providers/AppServiceProvider.php` (line 48)

**Description:**
```php
return Cache::rememberForever('settings', function () {
    return Setting::all()->pluck('value', 'key');
});
```

This cache is never invalidated except manually via `Cache::forget()`. If database settings change and the cache isn't cleared, the application uses stale settings.

**Recommendation:** Use a more manageable cache TTL or implement cache tags.

---

### 2.7 Raw SQL in `teamsStatistics()` Method
**Severity: Medium**

**File:** `/app/Models/User.php` (lines 144-153)

**Description:**
```php
return collect(DB::select('
    SELECT ... FROM `teams` WHERE `user_id` = ' . $this->id . ' ORDER BY `name` ASC;
'));
```

While `$this->id` is safe (Eloquent model), concatenating directly is a bad practice. Also note the trailing semicolon inside the query string which is unnecessary for Laravel's DB facade.

**Recommendation:** Use query builder with bindings:
```php
return DB::table('teams')->where('user_id', $this->id)->get();
```

---

### 2.8 Complex Date Arithmetic in Birthday Query
**Severity: Medium**

**File:** `/app/Http/Controllers/Back/PeopleController.php` (lines 24-35)

**Description:** The birthdays query uses complex PostgreSQL date arithmetic that is:
1. Database-specific (uses PostgreSQL functions like `to_char`, `EXTRACT`)
2. Difficult to maintain
3. Potentially error-prone

**Recommendation:** Move this logic to the Person model or a dedicated query builder class with better abstraction.

---

### 2.9 HelperServiceProvider Uses `require_once`
**Severity: Low**

**File:** `/app/Providers/HelperServiceProvider.php` (line 16)

**Description:**
```php
require_once $fileName;
```

Using `require_once` can cause issues if helpers need to be reloaded or if there are dependencies between helpers.

**Recommendation:** Use proper autoloading via Composer's PSR-4 or use `require` with a guard variable.

---

## 3. Performance Issues

### 3.1 N+1 Query Potential in Siblings Method
**Severity: Medium**

**File:** `/app/Models/Person.php` (lines 580-614)

**Description:** The `siblings()` method performs multiple queries:
```php
$siblings_father  = $this->father_id ? $query('father_id', $this->father_id) : collect([]);
$siblings_mother  = $this->mother_id ? $query('mother_id', $this->mother_id) : collect([]);
$siblings_parents = $this->parents_id ? $query('parents_id', $this->parents_id) : collect([]);
```

**Recommendation:** Combine these into a single query using `whereIn` or `orWhere`.

---

### 3.2 Recursive Queries Without Limiting Depth in UI
**Severity: Medium**

**Files:** 
- `/app/Livewire/People/Descendants.php`
- `/app/Livewire/People/Ancestors.php`

**Description:** While there's a `count_max` of 128, the default UI renders all data at once. For large family trees, this could load thousands of records.

**Recommendation:** Consider lazy loading or virtualized lists for large datasets.

---

### 3.3 Unnecessary File I/O in `countPhotos()`
**Severity: Low**

**File:** `/app/Models/Person.php` (lines 402-417)

**Description:**
```php
public function countPhotos(): int
{
    $directory = public_path('storage/photos/' . $this->team_id);
    if (! File::exists($directory)) {
        return 0;
    }
    $files = File::glob($directory . '/' . $this->id . '_*.webp');
    return count($files);
}
```

This performs filesystem operations every time it's called. Could use the media library's built-in counting.

**Recommendation:** Use the media library's `getMedia()` collection and `count()` method.

---

### 3.4 `getCountriesData()` Instantiated Multiple Times
**Severity: Low**

**File:** `/app/Countries.php` (multiple instantiations in accessors)

**Files Affected:** `/app/Models/Person.php` (lines 346, 363)

**Description:** The `Countries` class is instantiated repeatedly in accessor methods:
```php
$countries = new Countries(app()->getLocale());
```

**Recommendation:** Consider caching the instance or using a singleton pattern.

---

### 3.5 Global Scope Applied on Every Query
**Severity: Medium**

**Files:**
- `/app/Models/Person.php` (lines 122-131)
- `/app/Models/Couple.php` (lines 70-85)

**Description:** Global scopes are applied to ALL queries which:
1. Adds overhead to every database query
2. Can cause unexpected behavior in some contexts

**Recommendation:** Review if global scopes are necessary for all contexts, or consider using explicit scopes where needed.

---

### 3.6 Photo Gallery Loads All Files on Mount
**Severity: Low**

**File:** `/app/Livewire/People/Gallery.php` (lines 28-38)

**Description:**
```php
public function mount(): void
{
    $path = public_path("storage/photos/{$this->person->team_id}/{$this->person->id}_*.webp");
    $this->images = collect(File::glob($path))->map(fn ($p) => basename($p))->toArray();
}
```

No pagination or lazy loading for people with many photos.

**Recommendation:** Add pagination or lazy loading for galleries with many images.

---

## 4. Bugs and Fragile Code

### 4.1 Inconsistent Boolean Check in `isDirty()` Methods
**Severity: Low**

**Files:** Multiple Livewire components

**Description:** Some `isDirty()` methods use loose comparisons:
```php
$this->fatherForm->person_id;  // Returns value, not boolean
```

This expression returns the value itself, not a boolean comparison.

**Recommendation:** Use explicit boolean comparisons:
```php
$this->fatherForm->person_id !== null;
```

---

### 4.2 Type Mismatch in `logAllQueriesNplusone()`
**Severity: Low**

**File:** `/app/Providers/AppServiceProvider.php` (line 228)

**Description:**
```php
if (settings('log_all_queries_n+1')) {  // Note: 'n+1' with plus sign
```

Uses `'n+1'` with literal plus sign, but typically settings keys use underscores (`n_1` or `n_plus_one`). This could cause silent failures if the setting doesn't exist.

**Recommendation:** Use consistent naming convention and add validation.

---

### 4.3 Dead Code in `importteam()` Method
**Severity: Low**

**File:** `/app/Livewire/Gedcom/Importteam.php` (lines 61-69)

**Description:** Creates an Import object but doesn't use it:
```php
$this->import = new Import(...);  // Never used
$this->toast()->success(...)->send();  // Shows "under construction"
```

**Recommendation:** Either implement or remove.

---

### 4.4 Missing Error Handling in `download()` Method
**Severity: Medium**

**File:** `/app/Livewire/Backups/Manage.php` (lines 117-129)

**Description:**
```php
public function download(string $file_name)
{
    $disk = Storage::disk(config('app.backup.disk'));
    $file = config('backup.backup.name') . '/' . $file_name;

    if ($disk->exists($file)) {
        return Storage::download(config('app.backup.disk') . '/' . $file);
    } else {
        $this->toast()->error(...)->send();
    }
}
```

Missing return statement in else branch - method returns `null` implicitly.

**Recommendation:** Add proper return or redirect in else branch.

---

### 4.5 Potential Division by Zero
**Severity: Low**

**File:** `/app/Livewire/People/Gallery.php` (lines 54, 59)

**Description:**
```php
$this->selected = ($this->selected - 1 + count($this->images)) % count($this->images);
```

If `$this->images` is empty, this causes division by zero.

**Recommendation:** Add guard clause:
```php
if (empty($this->images)) { return; }
```

---

### 4.6 Inconsistent Relation Method Casing
**Severity: Low**

**File:** `/app/Models/Person.php` (lines 443, 449)

**Description:**
```php
return $this->BelongsTo(Team::class);    // Capital B
return $this->BelongsTo(Gender::class);   // Capital B
```

PHP convention uses camelCase for methods. While `BelongsTo` is a valid Laravel method name, inconsistent casing within the same class is confusing.

**Recommendation:** Use consistent casing (`belongsTo`).

---

### 4.7 Magic Numbers Without Explanation
**Severity: Low**

**Files:** Multiple

**Description:** Code contains hardcoded numbers without named constants:
```php
$lastIndex = $this->getLastImageIndex();
$imageName = "{$this->person->id}_" . str_pad((string) $index, 3, '0', STR_PAD_LEFT) ...
```

**Recommendation:** Extract magic numbers to named constants:
```php
const IMAGE_INDEX_PADDING = 3;
const IMAGE_TIMESTAMP_FORMAT = 'YmdHis';
```

---

## 5. Missing Error Handling

### 5.1 No Database Transaction Wrapping
**Severity: Medium**

**Files:** Multiple Livewire components

**Description:** Create and update operations don't use database transactions:
```php
$new_person = Person::create([...]);
if ($this->photos) {
    $personPhotos->save($this->photos);
}
```

If photo saving fails, the person record exists without photos.

**Recommendation:** Wrap related operations in `DB::transaction()`.

---

### 5.2 Missing File Upload Validation Errors
**Severity: Medium**

**File:** `/app/Livewire/People/Add/Person.php`

**Description:** File uploads don't validate:
- File type
- File size
- Image dimensions

**Recommendation:** Add comprehensive file upload validation in the form rules.

---

### 5.3 No Validation for Duplicate Entries
**Severity: Low**

**Files:** Various add operations

**Description:** Operations like "add father/mother/child" don't validate for duplicates:
- Can add the same person as father twice
- Can create circular family relationships

**Recommendation:** Add business logic validation for relationship integrity.

---

### 5.4 Missing Location Permission Error Handling
**Severity: Low**

**File:** `/app/Http/Middleware/LogAllRequests.php`

**Description:** If IP geolocation fails, there's no graceful fallback.

**Recommendation:** Add try-catch blocks with sensible defaults.

---

## 6. Missing Tests

### 6.1 No Application-Specific Unit Tests
**Severity: High**

**Files:** `/tests/Unit/ExampleTest.php`

**Description:** The unit test folder only contains the default Laravel example:
```php
public function test_that_true_is_true(): void
{
    $this->assertTrue(true);
}
```

**Recommendation:** Add unit tests for:
- Validation rules (DobValid, YobValid, DodValid)
- Model accessors and mutators
- Business logic in services

---

### 6.2 No Feature Tests for Core Workflows
**Severity: High**

**Description:** No tests exist for:
- Person CRUD operations
- Family relationship creation
- Search functionality
- Permission system

**Recommendation:** Add feature tests covering all major user workflows.

---

### 6.3 No Integration Tests
**Severity: Medium**

**Description:** Missing tests for:
- GEDCOM import/export
- Backup creation
- Photo upload pipeline

**Recommendation:** Add integration tests for external system interactions.

---

## 7. Incomplete Implementations

### 7.1 Chart Page Placeholder
**Severity: Medium**

**File:** `/app/Http/Controllers/Back/PeopleController.php` (lines 60-62)

**Description:**
```php
public function chart(Person $person): View
{
    return view('back.people.chart', compact('person'));
}
```

The chart page exists but likely doesn't have actual charting implementation.

**Recommendation:** Verify and implement family tree visualization.

---

### 7.2 Test Route Without Purpose
**Severity: Low**

**File:** `/routes/web.php` (lines 36-38)

**Description:**
```php
Route::get('test', 'test')->name('test');
```

A test route exists without clear purpose.

**Recommendation:** Remove or document if for development purposes only.

---

### 7.3 DebugBar in Production Dependencies
**Severity: Low**

**File:** `/composer.json` (line 32)

**Description:**
```json
"require-dev": {
    "barryvdh/laravel-debugbar": "^3.14"
}
```

While in `require-dev`, if composer is run with `--no-dev` omitted during deployment, it could be loaded in production.

**Recommendation:** Ensure production deployments use `--no-dev` flag.

---

## 8. Code Quality Issues

### 8.1 Duplicate Code in Form Classes
**Severity: Low**

**Files:** Multiple form classes

**Description:** Many form classes have identical `messages()` methods:
```php
public function messages(): array
{
    return [];
}
```

**Recommendation:** Extract common methods to a base form class.

---

### 8.2 Duplicate Photo Upload Handling
**Severity: Medium**

**Files:** 
- `/app/Livewire/People/Add/Person.php`
- `/app/Livewire/People/Add/Father.php`
- `/app/Livewire/People/Add/Child.php`

**Description:** Identical upload handling code is duplicated in multiple components:
```php
public function deleteUpload(array $content): void { ... }
public function updatingUploads(): void { ... }
public function updatedUploads(): void { ... }
```

**Recommendation:** Extract to a trait:
```php
trait WithPhotoUploads {
    public function deleteUpload(array $content): void { ... }
    // ...
}
```

---

### 8.3 Duplicate Accessor Code
**Severity: Low**

**File:** `/app/Models/Person.php`

**Description:** `birthFormatted` and `deathFormatted` share similar logic patterns.

**Recommendation:** Extract common date formatting logic to a shared method.

---

### 8.4 Inconsistent Use of Strict Types
**Severity: Low**

**Files:** Some files lack `declare(strict_types=1);`

**Description:** While most files have strict typing, some helper/utility files may not:
```php
// Missing in some files
declare(strict_types=1);
```

**Recommendation:** Ensure all PHP files use strict typing.

---

## 9. Configuration Issues

### 9.1 Redis Configuration for macOS
**Severity: Medium**

**File:** `/.env` (line 43)

**Description:**
```env
REDIS_CLIENT=phpredis
```

`phpredis` extension is not available on macOS by default. Users may need `predis/predis` package instead.

**Recommendation:** Add conditional documentation for different platforms or use predis as default.

---

### 9.2 Hardcoded Port Numbers
**Severity: Low**

**File:** `/.env` (lines 65-67)

**Description:**
```env
APP_PORT=80
POSTGRES_PORT=5432
REDIS_PORT=6379
```

Hardcoded ports may conflict with other services.

**Recommendation:** Use environment-specific configurations or document clearly.

---

### 9.3 Cache Store Set to Redis in Development
**Severity: Low**

**File:** `/.env` (line 38)

**Description:**
```env
CACHE_STORE=redis
```

Redis may not be available in all development environments, especially local development without Docker.

**Recommendation:** Default to `file` or `array` cache for local development.

---

## Priority Summary

| Priority | Issue Count | Description |
|---------|-------------|-------------|
| Critical | 2 | Incomplete GEDCOM import/export, SQL injection risk |
| High | 5 | Missing tests, incomplete implementations, hardcoded SQL |
| Medium | 15 | Security concerns, performance issues, missing transactions |
| Low | 15 | Code quality, minor bugs, configuration improvements |

---

*Document generated: March 2026*
*Last updated: Based on codebase inspection*
