# Phase 3 Plan: Photo Upload Fix & PostgreSQL Verification

**Created:** 2026-03-21  
**Phase:** v1.1 Backend Stabilization

## Overview

Fix photo upload functionality and verify PostgreSQL compatibility across the application.

## Success Criteria

1. Photos upload successfully and save to storage
2. Multiple image sizes generated (original, 096, 384)
3. Watermark applied when enabled
4. Upload errors logged and displayed to user
5. Photo gallery displays uploaded photos correctly
6. All database queries compatible with PostgreSQL

---

## Task Breakdown

### Task 1: Add Error Handling & Logging to PersonPhotos.php
**Priority:** High | **File:** `app/PersonPhotos.php`

**Changes:**
- Wrap image processing in try-catch blocks
- Log errors with context (person_id, filename)
- Throw exceptions that can be caught by Livewire component

**Verification:**
- Upload a corrupted image file
- Verify error is logged and user receives toast notification

---

### Task 2: Fix Path Consistency in PersonPhotos.php
**Priority:** High | **File:** `app/PersonPhotos.php`

**Changes:**
- Line 60: Change `public_path()` to use `Storage::disk('photos')` for consistency
- Line 118: Ensure all saves use Storage facade, not direct `storage_path()`

**Before:**
```php
File::glob(public_path() . '/storage/photos/' . $this->person->team_id . '/' . $this->person->id . '_*.webp')
```

**After:**
```php
File::glob(Storage::disk('photos')->path($this->person->team_id . '/' . $this->person->id . '_*.webp'))
```

---

### Task 3: Fix PostgreSQL EXTRACT() Syntax in Person.php
**Priority:** High | **File:** `app/Models/Person.php`

**Changes:**
- Lines 155, 169, 188: Replace MySQL `EXTRACT(YEAR FROM dob)` with portable `date_part('year', dob)`

**Before:**
```php
DB::raw('EXTRACT(YEAR FROM dob)')
```

**After:**
```php
DB::raw("date_part('year', dob)")
```

---

### Task 4: Fix CHAR->VARCHAR and CONCAT->|| in Ancestors.php
**Priority:** Medium | **File:** `app/Livewire/People/Ancestors.php`

**Changes:**
- Line 71, 80: Replace `CAST(id AS CHAR(1024))` with `CAST(id AS VARCHAR(1024))`
- Line 80: Replace `CONCAT(a.sequence, ',', p.id)` with `a.sequence || ',' || p.id`

**Before:**
```sql
CAST(id AS CHAR(1024)) AS sequence
CONCAT(a.sequence, ',', p.id)
```

**After:**
```sql
CAST(id AS VARCHAR(1024)) AS sequence
a.sequence || ',' || p.id
```

---

### Task 5: Fix CHAR->VARCHAR and CONCAT->|| in Descendants.php
**Priority:** Medium | **File:** `app/Livewire/People/Descendants.php`

**Changes:** Same as Ancestors.php

---

### Task 6: Fix CHAR->VARCHAR and CONCAT->|| in TreeInteractive.php
**Priority:** Medium | **File:** `app/Livewire/People/TreeInteractive.php`

**Changes:** Same fixes for both ancestor and descendant queries

---

### Task 7: Verify PostgreSQL Connection (PG-01)
**Priority:** High | **Verification Step**

Run tests to verify:
- Database connection established
- CRUD operations work
- Recursive queries execute without errors

---

### Task 8: Test Photo Upload End-to-End
**Priority:** High | **Verification Step**

1. Navigate to person edit photos page
2. Upload a test image
3. Verify:
   - Toast success message appears
   - Image saved to all 3 folders (photos, photos-096, photos-384)
   - Gallery displays new photo
   - Primary photo set correctly

---

## Dependency Graph

```
[Task 1] ──┬── [Task 7] ── [Task 8]
[Task 2] ──┘      │
                  │
[Task 3] ─────────┴── [Task 7] ── [Task 8]
[Task 4] ──┐
[Task 5] ──┼── [Task 7] ── [Task 8]
[Task 6] ──┘
```

## Files to Modify

| File | Tasks |
|------|-------|
| `app/PersonPhotos.php` | 1, 2 |
| `app/Models/Person.php` | 3 |
| `app/Livewire/People/Ancestors.php` | 4 |
| `app/Livewire/People/Descendants.php` | 5 |
| `app/Livewire/People/TreeInteractive.php` | 6 |

## Requirements Coverage

| Requirement | Tasks |
|-------------|-------|
| UPLOAD-01 | 1, 2, 8 |
| UPLOAD-02 | Already implemented (Intervention Image) |
| UPLOAD-03 | Already implemented (watermark code exists) |
| UPLOAD-04 | 1 |
| UPLOAD-05 | 8 |
| PG-01 | 7 |
| PG-02 | Already satisfied (filesystem-only) |
| PG-03 | 3, 4, 5, 6 |

---

*Plan created: 2026-03-21*
