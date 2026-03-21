# Pitfalls Research: Photo Upload Fix

**Research Date:** 2026-03-21
**Milestone:** v1.1 Backend Stabilization

## Common Mistakes

### 1. Missing storage:link
**Problem:** `Storage::url()` returns broken URLs
**Solution:** Run `php artisan storage:link`

### 2. Permission Issues
**Problem:** Cannot write to storage directories
**Solution:** 
```bash
chmod -R 775 storage/app/public
chmod -R 775 bootstrap/cache
```

### 3. GD Extension Not Loaded
**Problem:** `Driver not found` error
**Solution:** Verify `php -m | grep gd` in container

### 4. Missing Directories
**Problem:** `makeDirectory()` may fail silently
**Solution:** Pre-create directories or check return value

### 5. Livewire Temp File Issues
**Problem:** Files disappear before processing
**Solution:** Files should exist until explicitly deleted

### 6. Intervention Image v3 API
**Problem:** Using v2 syntax with v3 package
**Solution:** Use `ImageManager` and `Driver` classes

### 7. Watermark Path
**Problem:** Watermark file not found
**Solution:** Verify `public/img/watermark.png` exists

## Prevention Strategy

1. **Verify prerequisites first:**
   - GD extension: `php -m | grep gd`
   - Storage link: `ls public/storage`
   - Write permissions: `touch storage/test.txt`

2. **Add logging:**
   - Log before each step
   - Log any exceptions
   - Use `Log::info()` in PersonPhotos

3. **Test incrementally:**
   - Upload small image first
   - Check one size before all
   - Disable watermark for testing

## Warning Signs

- No error but file not saved
- "Driver not found" error
- 500 error on upload
- Files appear in tmp but not in photos/

## Phase Recommendations

This fix should be a **single phase** - diagnostic and fix are straightforward once root cause is identified.
