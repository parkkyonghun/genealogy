# Stack Research: Photo Upload Fix

**Research Date:** 2026-03-21
**Milestone:** v1.1 Backend Stabilization

## Current Stack

- **PHP:** 8.3-apache (Docker)
- **Image Processing:** intervention/image v3.11.1
- **File Uploads:** Livewire WithFileUploads trait
- **Database:** PostgreSQL 16 (configured)
- **Storage:** Local disk with public storage

## Components Involved

### app/PersonPhotos.php
- Uses Intervention Image v3 with GD driver
- Creates multiple sizes: original, 096, 384
- Adds optional watermark
- Converts to WebP format

### app/Livewire/People/Edit/Photos.php
- Uses `WithFileUploads` trait
- Handles duplicate filtering
- Emits `photos_updated` event

## GD Driver Status
- ✅ GD extension is installed in Dockerfile
- Driver: `Intervention\Image\Drivers\Gd\Driver`

## Likely Causes for Upload Failure

1. **Storage permissions** - Docker volume mount permissions
2. **Missing storage:link** - Symbolic link not created
3. **Temporary file cleanup** - Livewire tmp files not being processed
4. **Directory creation** - Photo folders may not exist

## Recommendations

- Verify `php artisan storage:link` has been run
- Check storage/app/public and subdirectories exist
- Add error logging to PersonPhotos class
- Verify Docker volume mounts are writable
