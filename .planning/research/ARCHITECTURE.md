# Architecture Research: Photo Upload Fix

**Research Date:** 2026-03-21
**Milestone:** v1.1 Backend Stabilization

## Architecture Overview

```
Browser → Livewire Component → PersonPhotos Service → Storage Disk
                    ↓
            Intervention Image (GD)
                    ↓
            Multiple Sizes Created
```

## Key Components

### 1. Livewire Component (Photos.php)
- Receives uploaded files via `WithFileUploads`
- Stores in `$uploads` array
- Calls `PersonPhotos::save()` on submit

### 2. PersonPhotos Service
- `ensureDirectoriesExist()` - Creates photo folders
- `getLastImageIndex()` - Finds next image number
- `savePhoto()` - Processes and saves single photo
- `processAndSaveImage()` - Resizes to multiple sizes
- `cleanupTemporaryFiles()` - Deletes old temp files

### 3. Storage Configuration
```php
'disks' => [
    'photos' => 'storage/app/public/photos',
    'photos-096' => 'storage/app/public/photos-096',
    'photos-384' => 'storage/app/public/photos-384',
]
```

## Integration Points

1. **Team-based isolation** - Photos in `{team_id}/` subfolders
2. **Person association** - Photos named `{person_id}_{index}_{timestamp}.webp`
3. **Primary photo** - Person record stores `photo` field

## Debug Architecture

### Logging Points to Add
1. Before `ensureDirectoriesExist()`
2. After directory creation
3. Before image processing
4. After each size saved
5. On any exception

### Verification Commands
```bash
# Check storage exists
ls -la storage/app/public/

# Check photo directories
ls -la storage/app/public/photos/

# Check temp files
ls -la storage/livewire-tmp/

# Run storage link
php artisan storage:link
```

## PostgreSQL Impact

**None** - Photo uploads use filesystem, not database.
Database only stores metadata (person.photo filename).
