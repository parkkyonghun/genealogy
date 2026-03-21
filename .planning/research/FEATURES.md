# Features Research: Photo Upload Fix

**Research Date:** 2026-03-21
**Milestone:** v1.1 Backend Stabilization

## Photo Upload Flow

1. **Upload Initiation** - User selects images in Livewire component
2. **Temporary Storage** - Files stored in `storage/livewire-tmp/`
3. **Validation** - File type and size validated
4. **Processing** - Images resized/watermarked via Intervention Image
5. **Permanent Storage** - Saved to `storage/app/public/photos/{team_id}/`
6. **Cleanup** - Temporary files deleted

## Existing Implementation

### PersonPhotos Service
- Uses Intervention Image v3 with GD driver
- Creates multiple sizes: original, 096, 384
- Adds optional watermark
- Converts to WebP format

### Livewire Component
- Uses `WithFileUploads` trait
- Handles duplicate filtering
- Emits `photos_updated` event

## Common Upload Issues (Web Research)

### 1. Temporary File Path Issues
- Livewire stores files in `livewire-tmp`
- Files must exist when `updatedUploads()` runs
- `rescue()` in deleteUpload may mask errors

### 2. Storage Path Problems
- Directory must exist before write
- Permissions must allow write
- Symbolic link needed for public access

### 3. Image Processing Failures
- GD extension must be loaded
- Image must be valid format
- Memory limits may apply

## Debug Steps

1. Check browser console for upload errors
2. Check Laravel logs: `storage/logs/laravel.log`
3. Verify storage directories exist
4. Test GD extension: `php -m | grep gd`
5. Check Docker logs for PHP errors

## Dependencies

- intervention/image ^3.11
- PHP GD extension (installed)
- Livewire file upload trait
