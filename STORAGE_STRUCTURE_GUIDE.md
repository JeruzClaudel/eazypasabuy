# Storage Directory Structure Guide

## Overview

The `storage/` directory is critical for Pasabuy to function properly. It stores:
- Application logs
- Session data
- Cache files
- Uploaded files (product images, item request photos)

---

## 📁 Directory Structure

```
storage/
├── app/                          # Application files
│   ├── public/                   # Public-facing files (images, etc.)
│   │   ├── products/             # Product images
│   │   └── item-requests/        # Customer request photos
│   └── [other temp files]
│
├── framework/                    # Laravel framework files
│   ├── cache/                    # Application cache
│   ├── sessions/                 # Session data (if using file driver)
│   ├── testing/                  # Testing files
│   └── views/                    # Compiled blade templates
│
└── logs/                         # Application logs
    └── laravel.log              # Main application log
```

---

## 🔧 Setup Instructions for InfinityFree

### Step 1: Create Storage Directories via FTP

Using FileZilla or FTP client:

1. **Connect to server**
2. **Navigate to web root** (`htdocs/` or `public_html/`)
3. **Create folder structure:**

```
Right-click → Create Directory:
  storage/
  storage/app/
  storage/app/public/
  storage/app/public/products/
  storage/app/public/item-requests/
  storage/framework/
  storage/framework/cache/
  storage/framework/sessions/
  storage/framework/views/
  storage/logs/
```

### Step 2: Set Permissions

**Critical!** These directories must be writable.

Via FTP right-click → Properties/Permissions:

```
storage/              → 755 (or 777 if issues)
storage/app/         → 755
storage/app/public/  → 755
storage/framework/   → 755
storage/framework/cache/  → 755
storage/logs/        → 755
```

**Via SSH (if available):**
```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### Step 3: Verify Structure

After setup, your storage folder should look like:

```bash
ls -la storage/
# Output:
# drwxr-xr-x  app/
# drwxr-xr-x  framework/
# drwxr-xr-x  logs/
```

---

## 📸 File Upload Locations

### Product Images

**Where:** `storage/app/public/products/`  
**Accessed via:** `https://yourdomain.com/storage/products/filename.jpg`  
**Usage:** Admin uploading product photos

**URL Structure:**
```
In database: storage/products/image_name.jpg
On web: /storage/products/image_name.jpg
```

**Example:**
```
Admin uploads: profile.jpg
Stored at: storage/app/public/products/profile.jpg
Accessed at: yourdomain.com/storage/products/profile.jpg
```

### Item Request Photos

**Where:** `storage/app/public/item-requests/`  
**Accessed via:** `https://yourdomain.com/storage/item-requests/filename.jpg`  
**Usage:** Customer uploading request photos

**URL Structure:**
```
In database: storage/item-requests/image_name.jpg
On web: /storage/item-requests/image_name.jpg
```

---

## 🔐 Linking Public Storage

### Option 1: Automatic (Recommended)

Laravel automatically serves files from `storage/app/public/` if symbolic link exists.

**Check if link exists:**
```bash
ls -la public/storage
# Should show: storage -> ../storage/app/public
```

**If missing, create via SSH:**
```bash
php artisan storage:link
```

**If SSH not available:** See Option 2

### Option 2: Manual Symlink (SSH)

```bash
cd public_html/public/
ln -s ../storage/app/public storage
```

**Verify:**
```bash
ls -la storage
# Should show arrow pointing to storage location
```

### Option 3: If Symlinks Not Supported

If symlinks don't work on InfinityFree:

1. Copy files directly:
```bash
cp -r storage/app/public/* public/storage/
```

2. Or access files via PHP redirect in `config/filesystems.php`:
```php
'url' => env('APP_URL').'/storage',
'visibility' => 'public',
```

---

## 📊 Storage Space Considerations

### InfinityFree Disk Space Limits

**Free Plan:** Varies, but typically 5GB  
**Usage Breakdown:**

```
Application code: ~200MB
  ├── vendor/: ~90MB
  ├── Application files: ~110MB
  └── Other: ~0MB

Database: ~5-50MB (depends on data)

Images storage: 1-2GB (can grow large!)
  ├── Product images: ~500KB each
  ├── Customer request photos: ~300KB each
  └── Totals up quickly with many products
```

### Monitor Storage

**Via InfinityFree Control Panel:**
1. Log in to InfinityFree
2. Check **Disk Usage** section
3. Download backups before 90% full

**Via SSH:**
```bash
df -h
# Shows disk usage
du -sh storage/
# Shows storage/ folder size
du -sh storage/app/public/
# Shows uploaded files size
```

---

## 🧹 Storage Cleanup

### Clear Cache
```bash
php artisan cache:clear
# Clears: storage/framework/cache/
```

### Clear Views
```bash
php artisan view:clear
# Clears: storage/framework/views/
```

### Clear Sessions
```bash
php artisan session:clear
# If using file driver
```

### Delete Old Logs (Careful!)
```bash
# Keep only recent logs
rm storage/logs/laravel-*.log

# Keep last 30 days
find storage/logs/ -type f -mtime +30 -delete
```

---

## 🚨 Common Storage Issues

### "Storage Directory Not Writable"

**Error:** `The stream or file "storage/logs/laravel.log" could not be opened`

**Cause:** Permissions not set correctly

**Fix:**
1. **Via FTP:** Right-click `storage/` → Properties → Set to 777
2. **Via SSH:** `chmod -R 777 storage/`
3. **Via SSH (safer):** `chmod -R 755 storage/ && chmod -R 777 storage/logs/`

### "Public Storage Link Missing"

**Error:** `Call to a member function url() on null` or images not loading

**Cause:** Symlink not created between `public/` and `storage/app/public/`

**Fix:**
1. **Via SSH:** `php artisan storage:link`
2. **Via FTP:** Create manual symlink or copy files
3. **Check:** Visit `yourdomain.com/storage/` - should show directory listing

### "Uploaded Files Disappear"

**Cause:** Storage directory reset or file system issue

**Prevention:**
1. Backup storage regularly
2. Monitor disk space
3. Check error logs for clues

### "Disk Space Exceeded"

**Cause:** Too many images or large files

**Fix:**
1. **Delete old images:**
   ```bash
   cd storage/app/public/products/
   rm -f old_image.jpg
   ```

2. **Delete old logs:**
   ```bash
   cd storage/logs/
   rm laravel-2024-*.log
   ```

3. **Check largest files:**
   ```bash
   du -sh storage/app/public/* | sort -h
   ```

---

## 🔄 Backup Strategy

### What to Backup

**Critical:**
- ✅ Database (most important!)
- ✅ `.env` file
- ✅ Application code (less critical, can re-upload)

**Optional but recommended:**
- ✅ Uploaded images in `storage/app/public/`
- ✅ Error logs for debugging

### Backup Process

**Database Backup:**
1. InfinityFree control panel → MySQL Databases
2. Find your database → Backup
3. Download SQL file

**Files Backup:**
```bash
# Via SSH
tar -czf pasabuy-backup.tar.gz storage/app/public/

# Via FTP
Download entire storage/app/public/ folder
```

### Restore Process

**Database Restore:**
1. phpMyAdmin → Import → Select backup file → Go

**Files Restore:**
```bash
# Via SSH
tar -xzf pasabuy-backup.tar.gz
```

---

## 📈 Growth Planning

### Storage Growth Rates

**Light usage (< 100 products, < 100 customers):**
- Growth: ~100MB/month
- Estimated 3-6 months before issues

**Medium usage (100-500 products, 500+ customers):**
- Growth: ~500MB-1GB/month
- Upgrade hosting recommended

**Heavy usage (500+ products, 1000+ customers):**
- Growth: ~1-2GB/month
- Consider dedicated hosting

### Upgrade Plan

If approaching storage limits:

1. **Compress old images:**
   ```bash
   find storage/app/public/ -type f -name "*.jpg" -exec jpegoptim {} \;
   ```

2. **Archive old sessions:**
   - Delete from `storage/framework/sessions/`

3. **Upgrade hosting:**
   - Contact InfinityFree for upgrade
   - Consider moving to premium hosting

---

## ✅ Post-Deployment Checklist

- [ ] `storage/` directory created
- [ ] All subdirectories created
- [ ] Permissions set to 755 or 777
- [ ] Public storage link created (`public/storage`)
- [ ] Product images accessible via web
- [ ] Item request photos accessible via web
- [ ] Error logs created successfully
- [ ] Admin can upload product images
- [ ] Customer can upload request photos
- [ ] Images stored in correct locations

---

## 🔗 Storage Configuration Files

### In Laravel

**Main config:** `config/filesystems.php`

```php
'disks' => [
    'public' => [
        'driver' => 'local',
        'path' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
    ],
],
```

### In .env

```env
# File storage
FILESYSTEM_DISK=public

# App URL (used for file URLs)
APP_URL=https://yourdomain.com
```

---

## 📞 Support

For storage issues:

1. **Check Laravel logs:** `storage/logs/laravel.log`
2. **Check permissions:** `ls -la storage/`
3. **Check symlink:** `ls -la public/storage`
4. **InfinityFree support:** Disk usage, file limits
5. **Laravel docs:** `https://laravel.com/docs/12/filesystem`

---

**Last Updated:** December 2026  
**Status:** Ready for Production
