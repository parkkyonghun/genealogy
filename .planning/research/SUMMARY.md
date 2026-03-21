# Photo Upload Fix - Research Summary

**Milestone:** v1.1 Backend Stabilization
**Date:** 2026-03-21

## Issue

Photo uploads are not working. User selects photos but they don't save.

## Root Cause Analysis

### Possible Causes (from research)
1. **Storage permissions** - Docker volume mount issues
2. **Missing storage:link** - Symbolic link not created
3. **Directory creation** - Photo folders may not exist
4. **GD extension** - May not be loaded properly
5. **Intervention Image** - Driver instantiation issues

### Verified Working
- ✅ PostgreSQL configured (DB_CONNECTION=pgsql)
- ✅ GD extension installed in Dockerfile
- ✅ Intervention Image v3.11.1 installed
- ✅ Livewire WithFileUploads trait in use

## Stack Additions

No new packages needed. Fix is diagnostic + configuration.

## Feature Table Stakes

Photo upload fix is a **bug fix**, not new features:
- Debug logging to identify issue
- Storage verification
- Permission fixes
- Directory creation verification

## Watch Out For

1. **Docker volume mounts** - storage/ permissions may differ
2. **storage:link** - Must be run after container start
3. **GD driver instantiation** - Intervention v3 uses different API
4. **Watermark path** - `public/img/watermark.png` must exist

## Debug Commands

```bash
# Check GD extension
php -m | grep gd

# Verify storage link
ls -la public/storage

# Check storage permissions
ls -la storage/app/public/

# View logs
tail -f storage/logs/laravel.log

# Run storage link
php artisan storage:link
```

## Phase Recommendation

Single phase: Diagnostic + Fix
- Add logging
- Identify root cause
- Apply fix
- Verify
