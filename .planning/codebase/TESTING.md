# Testing Guide

This document outlines the testing approach and conventions for this Laravel-based genealogy application.

## 1. Testing Framework

### 1.1 Technology Stack

- **Framework:** [PHPUnit](https://phpunit.de/) 11.5
- **Test Runner:** PHPUnit XML configuration (`phpunit.xml`)
- **Mocking:** [Mockery](https://mockery.org/) for complex mocking scenarios
- **Faker:** [FakerPHP](https://fakerphp.github.io/) for test data generation

### 1.2 Configuration

PHPUnit is configured with multiple test suites:

```xml
<!-- phpunit.xml -->
<testsuites>
    <testsuite name="Unit">
        <directory>tests/Unit</directory>
    </testsuite>
    <testsuite name="Feature">
        <directory>tests/Feature</directory>
    </testsuite>
    <testsuite name="Jetstream">
        <directory>tests/Jetstream</directory>
    </testsuite>
</testsuites>
```

### 1.3 Test Environment

Environment variables are automatically configured for testing:

```xml
<php>
    <env name="APP_ENV" value="testing"/>
    <env name="APP_MAINTENANCE_DRIVER" value="file"/>
    <env name="BCRYPT_ROUNDS" value="4"/>
    <env name="CACHE_STORE" value="array"/>
    <env name="MAIL_MAILER" value="array"/>
    <env name="QUEUE_CONNECTION" value="sync"/>
    <env name="SESSION_DRIVER" value="array"/>
</php>
```

---

## 2. Test File Structure

### 2.1 Directory Organization

```
tests/
├── TestCase.php           # Base test case
├── Unit/
│   └── ExampleTest.php    # Unit tests for isolated classes
├── Feature/
│   └── ExampleTest.php   # Feature tests for HTTP/Full integration
└── Jetstream/
    ├── CreateTeamTest.php
    ├── DeleteAccountTest.php
    ├── InviteTeamMemberTest.php
    ├── ProfileInformationTest.php
    ├── UpdateTeamNameTest.php
    └── ...                # Jetstream authentication/team tests
```

### 2.2 Base Test Case

All application tests extend the base `TestCase`:

```php
<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    //
}
```

### 2.3 Unit Tests

Unit tests extend `PHPUnit\Framework\TestCase` directly (no Laravel integration):

```php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
```

### 2.4 Feature Tests

Feature tests extend the application `TestCase` and may use Laravel features:

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
    }
}
```

### 2.5 Jetstream Tests

Jetstream tests extend `TestCase` and use `RefreshDatabase`:

```php
<?php

namespace Tests\Jetstream;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateTeamTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_teams_can_be_created(): void
    {
        $this->actingAs($user = User::factory()->withPersonalTeam()->create());
        
        // Test implementation
    }
}
```

---

## 3. Test Naming Conventions

### 3.1 Test Class Naming

- **Pattern:** `{FeatureName}Test.php`
- **Location:** Appropriate test directory (`Unit`, `Feature`, or `Jetstream`)
- **Example:** `CreateTeamTest`, `DeleteAccountTest`, `InviteTeamMemberTest`

### 3.2 Test Method Naming

- **Pattern:** `test_{description_of_behavior}(): void`
- **Naming style:** Snake_case describing expected behavior
- **Examples:**
  ```php
  public function test_teams_can_be_created(): void
  public function test_user_accounts_can_be_deleted(): void
  public function test_correct_password_must_be_provided_before_account_can_be_deleted(): void
  public function test_team_member_roles_can_be_updated(): void
  ```

---

## 4. Mocking Strategies

### 4.1 RefreshDatabase Trait

For tests requiring database state, use `RefreshDatabase`:

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTeamTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_teams_can_be_created(): void
    {
        $this->actingAs($user = User::factory()->withPersonalTeam()->create());
        
        Livewire::test(CreateTeamForm::class)
            ->set(['state' => ['name' => 'Test Team']])
            ->call('createTeam');
        
        $this->assertCount(2, $user->fresh()->ownedTeams);
    }
}
```

### 4.2 Authentication Helper

Use `actingAs()` to simulate authenticated users:

```php
// Authenticate as a user with personal team
$this->actingAs($user = User::factory()->withPersonalTeam()->create());

// Authenticate as a regular user
$this->actingAs($user = User::factory()->create());
```

### 4.3 Livewire Testing

Test Livewire components using `Livewire::test()`:

```php
use Livewire\Livewire;

// Test a Livewire component
Livewire::test(CreateTeamForm::class)
    ->set(['state' => ['name' => 'Test Team']])
    ->call('createTeam')
    ->assertHasNoErrors();

// Test form validation
Livewire::test(DeleteUserForm::class)
    ->set('password', 'wrong-password')
    ->call('deleteUser')
    ->assertHasErrors(['password']);

// Test with component parameters
Livewire::test(UpdateTeamNameForm::class, ['team' => $user->currentTeam])
    ->set(['state' => ['name' => 'Test Team']])
    ->call('updateTeamName');
```

### 4.4 Mail Faking

Fake mail to test email sending:

```php
use Illuminate\Support\Facades\Mail;

public function test_team_members_can_be_invited_to_team(): void
{
    Mail::fake();
    
    $this->actingAs($user = User::factory()->withPersonalTeam()->create());
    
    // Perform invitation...
    
    Mail::assertSent(TeamInvitation::class);
}
```

### 4.5 Feature Flags

Check for feature availability before running tests:

```php
use Laravel\Jetstream\Features;

public function test_api_tokens_can_be_created(): void
{
    if (! Features::hasApiFeatures()) {
        $this->markTestSkipped('API support is not enabled.');
    }
    
    // Test implementation
}
```

### 4.6 Mockery Usage

For complex mocking scenarios, use Mockery:

```php
use Mockery;

public function test_something(): void
{
    $mock = Mockery::mock(MyClass::class);
    $mock->shouldReceive('method')->once()->andReturn('result');
    
    // Test implementation
}
```

---

## 5. Assertion Patterns

### 5.1 HTTP Response Assertions

```php
// Check response status
$response->assertStatus(200);

// Check response has no errors (for Livewire)
->assertHasNoErrors();

// Check validation errors
->assertHasErrors(['password']);

// Check redirect
->assertStatus(403);
```

### 5.2 Database Assertions

```php
// Count assertions
$this->assertCount(2, $user->fresh()->ownedTeams);
$this->assertCount(0, $user->currentTeam->fresh()->users);

// Null/value assertions
$this->assertNotNull($user->deleted_at);
$this->assertEquals('Test Team', $user->currentTeam->fresh()->name);

// Assert database has records
$this->assertDatabaseHas('users', ['email' => 'test@example.com']);
```

### 5.3 Model Assertions

```php
// Check model attribute
$this->assertEquals('Test Name', $user->fresh()->surname);

// Check role permissions
$this->assertTrue($otherUser->fresh()->hasTeamRole($team, 'editor'));

// Check token permissions
$this->assertTrue($user->fresh()->tokens->first()->can('read'));
$this->assertFalse($user->fresh()->tokens->first()->can('delete'));
```

---

## 6. Test Factories

### 6.1 Factory Location

```
database/factories/
├── UserFactory.php
├── TeamFactory.php
└── UserlogFactory.php
```

### 6.2 User Factory

The `UserFactory` uses Faker for realistic test data:

```php
<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected static ?string $password = 'password';
    
    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName(),
            'surname'   => $this->faker->lastName(),
            'email'     => fake()->unique()->safeEmail(),
            'password'  => static::$password ??= Hash::make('password'),
            // ...
        ];
    }
    
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
    
    public function withPersonalTeam(?callable $callback = null): static
    {
        return $this->has(
            Team::factory()->state(fn (array $attributes, User $user) => [
                'name' => 'Team ' . $user->name,
                'user_id' => $user->id,
            ]),
            'ownedTeams'
        );
    }
}
```

### 6.3 Using Factories in Tests

```php
// Create a single user
$user = User::factory()->create();

// Create user with personal team
$user = User::factory()->withPersonalTeam()->create();

// Access the user's current team
$team = $user->currentTeam;

// Attach users to team
$user->currentTeam->users()->attach(
    $otherUser = User::factory()->create(),
    ['role' => 'administrator']
);
```

---

## 7. Running Tests

### 7.1 Run All Tests

```bash
./vendor/bin/phpunit
```

### 7.2 Run Specific Test Suite

```bash
# Run only Unit tests
./vendor/bin/phpunit --testsuite=Unit

# Run only Feature tests
./vendor/bin/phpunit --testsuite=Feature

# Run only Jetstream tests
./vendor/bin/phpunit --testsuite=Jetstream
```

### 7.3 Run Specific Test File

```bash
./vendor/bin/phpunit tests/Jetstream/CreateTeamTest.php
```

### 7.4 Run Tests Matching Pattern

```bash
# Run tests containing "team" in the name
./vendor/bin/phpunit --filter=test_team
```

### 7.5 Run with Coverage

```bash
./vendor/bin/phpunit --coverage-html coverage
```

---

## 8. Test Organization Best Practices

### 8.1 Test Structure Pattern

```php
<?php

namespace Tests\Jetstream;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Jetstream\Http\Livewire\CreateTeamForm;
use Livewire\Livewire;
use Tests\TestCase;

class CreateTeamTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_teams_can_be_created(): void
    {
        // Arrange: Set up test data
        $this->actingAs($user = User::factory()->withPersonalTeam()->create());
        
        // Act: Perform the action
        Livewire::test(CreateTeamForm::class)
            ->set(['state' => ['name' => 'Test Team']])
            ->call('createTeam');
        
        // Assert: Verify the outcome
        $this->assertCount(2, $user->fresh()->ownedTeams);
        $this->assertEquals('Test Team', $user->fresh()->ownedTeams()->latest('id')->first()->name);
    }
}
```

### 8.2 Test Categories

1. **Unit Tests:** Test isolated classes and methods
2. **Feature Tests:** Test complete features (controller + model + views)
3. **Integration Tests:** Test multiple components working together
4. **Browser Tests:** (if using Laravel Dusk) Test JavaScript interactions

### 8.3 Test Independence

- Each test should be independent and able to run in isolation
- Use `RefreshDatabase` to ensure clean state
- Avoid test order dependencies
- Clean up any created files or data

### 8.4 Descriptive Test Names

Use clear, descriptive names that explain what is being tested:

```php
// Good
public function test_correct_password_must_be_provided_before_account_can_be_deleted(): void

// Avoid
public function test_delete(): void
public function test_user(): void
```

---

## 9. Common Testing Patterns

### 9.1 Testing CRUD Operations

```php
public function test_records_can_be_created(): void
{
    $this->actingAs($user = User::factory()->withPersonalTeam()->create());
    
    Livewire::test(CreateTeamForm::class)
        ->set(['state' => ['name' => 'Test Team']])
        ->call('createTeam');
    
    $this->assertCount(2, $user->fresh()->ownedTeams);
}

public function test_records_can_be_updated(): void
{
    $this->actingAs($user = User::factory()->withPersonalTeam()->create());
    
    Livewire::test(UpdateTeamNameForm::class, ['team' => $user->currentTeam])
        ->set(['state' => ['name' => 'Updated Team']])
        ->call('updateTeamName');
    
    $this->assertEquals('Updated Team', $user->currentTeam->fresh()->name);
}

public function test_records_can_be_deleted(): void
{
    $this->actingAs($user = User::factory()->create());
    
    Livewire::test(DeleteUserForm::class)
        ->set('password', 'password')
        ->call('deleteUser');
    
    $this->assertNotNull($user->fresh()->deleted_at);
}
```

### 9.2 Testing Authorization

```php
public function test_only_team_owner_can_update_team_member_roles(): void
{
    $user = User::factory()->withPersonalTeam()->create();
    
    $user->currentTeam->users()->attach(
        $otherUser = User::factory()->create(),
        ['role' => 'administrator']
    );
    
    $this->actingAs($otherUser);
    
    Livewire::test(TeamMemberManager::class, ['team' => $user->currentTeam])
        ->set('managingRoleFor', $otherUser)
        ->set('currentRole', 'editor')
        ->call('updateRole')
        ->assertStatus(403);
}
```

### 9.3 Testing Validation

```php
public function test_validation_requires_name(): void
{
    $this->actingAs($user = User::factory()->withPersonalTeam()->create());
    
    Livewire::test(CreateTeamForm::class)
        ->set(['state' => ['name' => '']])
        ->call('createTeam')
        ->assertHasErrors(['state.name']);
}

public function test_validation_requires_correct_password(): void
{
    $this->actingAs($user = User::factory()->create());
    
    Livewire::test(DeleteUserForm::class)
        ->set('password', 'wrong-password')
        ->call('deleteUser')
        ->assertHasErrors(['password']);
}
```

---

## 10. Coverage Guidelines

### 10.1 Coverage Goals

- Aim for high coverage on critical business logic
- Focus on untested edge cases
- Prioritize model scopes and accessors
- Cover validation rules and custom rules

### 10.2 Coverage Report

```bash
# Generate HTML coverage report
./vendor/bin/phpunit --coverage-html coverage-report

# View text summary
./vendor/bin/phpunit --coverage-text
```

---

## 11. Continuous Integration

### 11.1 Pre-commit Checklist

Before committing, ensure:
- All tests pass: `./vendor/bin/phpunit`
- Code is formatted: `./vendor/bin/pint`
- No static analysis errors (if using PHPStan)

### 11.2 CI Pipeline (Example)

```yaml
# .github/workflows/tests.yml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
      
      - name: Install dependencies
        run: composer install --no-interaction
      
      - name: Run Pint
        run: ./vendor/bin/pint --test
      
      - name: Run PHPUnit
        run: ./vendor/bin/phpunit
```
