# Pasabuy Troubleshooting Guide for InfinityFree

**Purpose:** Quick reference for solving common deployment issues  
**Last Updated:** December 2026

---

## 🔍 Diagnosis Workflow

When something breaks:

1. **Check error logs** → `storage/logs/laravel.log`
2. **Check server logs** → InfinityFree control panel
3. **Verify configuration** → Check `.env` file
4. **Test connectivity** → Database, files, storage
5. **Review recent changes** → What changed?

---

## ❌ Common Errors & Solutions

### 1. "No Application Encryption Key"

**Error Message:**
```
RuntimeException: No application encryption key has been specified.
```

**When it happens:** First load after deployment

**Root cause:** `APP_KEY` not set in `.env`

**Solutions:**

**Option A: SSH (Recommended)**
```bash
php artisan key:generate
```

**Option B: Manual generation**
1. Online tool: https://randomkeygen.com/ (copy 32-char string)
2. Add to `.env`:
   ```
   APP_KEY=base64:YOUR_32_CHARACTER_KEY_HERE
   ```
3. Upload `.env`

**Option C: Use provided key**
1. From `DEPLOYMENT_README.md` Step 1.2
2. Paste into `APP_KEY=` in `.env`

**Verify:** Visit site again, error should be gone

---

### 2. "SQLSTATE Connection Refused"

**Error Message:**
```
SQLSTATE[HY000]: General error: 2006 MySQL server has gone away
SQLSTATE[HY000]: Can't connect to MySQL server on 'localhost'
```

**When it happens:** Any database operation

**Root cause:** Database connection failed

**Check these in order:**

**#1 Database credentials in .env**
```env
DB_HOST=sql123.infinityfree.com    ✓ Check exact host from InfinityFree
DB_DATABASE=your_database_name     ✓ Verify spelling
DB_USERNAME=your_database_user     ✓ Verify spelling
DB_PASSWORD=your_database_pass     ✓ Verify password (may have special chars)
```

**#2 Test credentials in phpMyAdmin**
1. InfinityFree control panel → MySQL Databases
2. Find your database → Click "Manage"
3. If phpMyAdmin opens, credentials are correct

**#3 Verify database was created**
1. phpMyAdmin → Left sidebar
2. Your database should be listed
3. Click it → Check tables exist (users, products, etc.)
4. If not, import `database/DEPLOYMENT_SETUP.sql`

**#4 Check port and host format**
```env
# WRONG - localhost doesn't work on InfinityFree:
DB_HOST=localhost
DB_HOST=127.0.0.1

# CORRECT - Use InfinityFree host:
DB_HOST=sql123.infinityfree.com
```

**Solution checklist:**
- [ ] Copy exact credentials from InfinityFree
- [ ] Upload updated `.env`
- [ ] Test in phpMyAdmin
- [ ] Run migrations if tables don't exist
- [ ] Clear Laravel cache: `php artisan config:cache`

---

### 3. "Class Not Found" / "File Not Found"

**Error Messages:**
```
Class 'App\Models\User' not found
Call to undefined function App\...
Illuminate\Contracts\Filesystem\FileNotFoundException
```

**When it happens:** Any page load

**Root causes:**
- Autoloader not regenerated
- Vendor folder incomplete
- File permissions issue

**Solutions:**

**Option A: SSH (Recommended)**
```bash
composer dump-autoload --optimize
php artisan config:cache
php artisan route:cache
```

**Option B: Reupload vendor/**
1. Locally: `composer install --no-dev --optimize-autoloader`
2. FTP: Reupload entire `vendor/` folder
3. This takes 10-20 minutes but guaranteed to work

**Option C: Check file permissions**
```bash
# Via SSH
chmod 644 vendor/autoload.php
chmod -R 755 vendor/
```

**Option D: Check .htaccess**
1. Verify `.htaccess` exists in public folder
2. Check `.htaccess` syntax (no extra spaces/lines)
3. Try accessing `yourdomain.com/index.php/home`
4. If that works, .htaccess issue

**Verify:** Try page load again, should work

---

### 4. "Storage Directory Not Writable"

**Error Messages:**
```
The stream or file "storage/logs/laravel.log" could not be opened
Disk [local] does not have a configured driver
```

**When it happens:** Any page load with logging

**Root cause:** Storage directory permissions too restrictive

**Quick Fix:**

**Via FTP:**
1. Right-click `storage/` folder
2. Properties → Permissions
3. Set to 777 (or 755)
4. Apply recursively

**Via SSH:**
```bash
chmod -R 777 storage/
chmod -R 777 bootstrap/cache/
```

**Verify:** Retry page load

**Prevention:** These should be set during deployment setup

---

### 5. "404 Not Found" on All Pages

**Error:** White page or generic 404 for every URL

**When it happens:** After deployment, nothing loads

**Root causes:**
- `.htaccess` not working
- `index.php` path wrong
- Rewrite rules not enabled

**Solutions:**

**#1 Check .htaccess exists**
```bash
# Via FTP, verify files:
htdocs/.htaccess          ✓ Root .htaccess
htdocs/public/.htaccess   ✓ Public .htaccess
```

**#2 Test direct access**
```
Try: yourdomain.com/index.php/home
If this works, .htaccess issue

Try: yourdomain.com/index.php
If you see Laravel Welcome, app is working
```

**#3 Check .htaccess content**

Root `.htaccess` should have:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine on
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

Public `.htaccess` should have:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

**#4 Check line endings**
1. Download `.htaccess` from server
2. Open in text editor
3. Set line endings to UNIX (LF), not Windows (CRLF)
4. Re-upload

**#5 Contact InfinityFree support**
If none of above work:
- Ask if mod_rewrite is enabled
- Ask about AllowOverride settings

**Verify:** Test all URLs work

---

### 6. "Undefined Index" / "Undefined Variable"

**Error Messages:**
```
Undefined index: 'DB_HOST'
Undefined variable: $session
```

**When it happens:** Specific pages or operations

**Root causes:**
- `.env` not found or incomplete
- Database query returned null
- Missing configuration

**Solutions:**

**For .env errors:**
1. SSH: `php artisan config:cache`
2. FTP: Verify `.env` exists in root
3. FTP: Verify `.env` has all required values
4. Check error log for which key is missing

**For variable errors:**
1. Check error log - shows exact line
2. Add null checks in code
3. Verify database has required data
4. Check view file isn't trying to access invalid data

**Verify:** Check error log, should show which file/line

---

### 7. "CSRF Token Mismatch"

**Error:**
```
CSRF token mismatch
419 | Page Expired
```

**When it happens:** Submitting forms

**Root cause:** Session expired or CSRF token invalid

**Solutions:**

**Option A: Clear sessions**
```bash
# Via SSH
php artisan session:clear
rm -rf storage/framework/sessions/*

# Or clear browser cookies
```

**Option B: Check SESSION_DRIVER**
```env
# Should be:
SESSION_DRIVER=database

# NOT:
SESSION_DRIVER=file  # (not reliable on shared hosting)
```

**Option C: Verify middleware**
Check `app/Http/Middleware/VerifyCsrfToken.php` has form in route

**Verify:** Try form submission again

---

### 8. "Password Hash Mismatch"

**Error:** Admin can't log in with default credentials

**Symptoms:**
- Username: `admin`, Password: `admin123` doesn't work
- Error: "Invalid credentials"

**Root cause:** Default password not inserted

**Solutions:**

**Option A: Import database schema again**
1. phpMyAdmin → Import → `database/DEPLOYMENT_SETUP.sql`
2. This recreates admin user

**Option B: Hash new password manually**
```php
// Online PHP sandbox or SSH:
echo password_hash('newpassword', PASSWORD_BCRYPT);
```

Then in phpMyAdmin:
1. Users table → admin row
2. Update password field with hashed value
3. Try login

**Option C: Update via code**
Create temporary file `reset_password.php`:
```php
<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('username', 'admin')->first();
if ($user) {
    $user->password = Hash::make('admin123');
    $user->save();
    echo "Password reset!";
}
```

Upload, visit in browser, then delete file

**Verify:** Try login with `admin` / `admin123`

---

### 9. "File Uploads Not Working"

**Error:** 
```
"Undefined variable: 'storage'"
"Call to a member function url() on null"
Images not displaying
```

**When it happens:** Uploading product images or customer photos

**Root cause:** Public storage link missing

**Solutions:**

**Option A: Create symlink via SSH**
```bash
php artisan storage:link
```

**Option B: Create symlink manually**
```bash
cd public_html/public/
ln -s ../storage/app/public storage
```

**Option C: Manual copy (if symlinks don't work)**
```bash
# Copy files directly (less ideal)
cp -r storage/app/public/* public/storage/
```

**Option D: Check storage directory permissions**
```bash
chmod -R 755 storage/app/public/
```

**Verify:** 
1. Upload a test product image
2. Check `storage/app/public/products/` has the file
3. Visit image URL in browser directly

---

### 10. "Memory Limit Exceeded"

**Error:**
```
Allowed memory size of 134217728 bytes exhausted
```

**When it happens:** Large operations, big uploads

**Root cause:** Server memory limit too low

**Solutions:**

**Option A: Increase memory in .php**
Check `php.ini` via InfinityFree control panel (if editable):
```ini
memory_limit = 256M  # Increase from default 128M
```

**Option B: Optimize code**
- Use pagination (don't load all data at once)
- Clear variables in loops
- Use generators for large datasets

**Option C: Split operations**
- Upload images in batches
- Process reports in chunks

**Contact InfinityFree:** Ask about memory limit upgrade

---

## 🧪 Testing Checklist

After deployment, verify each item:

### Authentication
- [ ] Can register new account
- [ ] Can login as customer
- [ ] Can login as admin (admin/admin123)
- [ ] Logout works
- [ ] Password reset works

### Admin Features
- [ ] Create new session
- [ ] Edit session
- [ ] Add product with image
- [ ] Edit product
- [ ] View dashboard
- [ ] View cart monitoring
- [ ] View purchase tracking

### Customer Features
- [ ] Browse public products (`/browse`)
- [ ] View home page (`/home`)
- [ ] Add item to cart
- [ ] Update cart quantity
- [ ] Remove from cart
- [ ] View cart total calculation

### File Operations
- [ ] Upload product image
- [ ] Download product image in browser
- [ ] Upload customer request photo
- [ ] View request photo

### Database
- [ ] Can create new user
- [ ] Can create session
- [ ] Can create product
- [ ] Data persists after refresh
- [ ] Cart items saved to database

### Logs
- [ ] No errors in `storage/logs/laravel.log`
- [ ] No PHP errors in server error log

---

## 📋 Debug Checklist

**When troubleshooting, check in order:**

1. [ ] **Error Logs**
   ```bash
   tail -100 storage/logs/laravel.log
   # Shows last 100 lines
   ```

2. [ ] **.env File**
   ```bash
   cat .env | grep -E "(APP_|DB_|FILESYSTEM)"
   # Verify all required values set
   ```

3. [ ] **Database Connection**
   - Test in phpMyAdmin
   - Verify credentials
   - Check tables exist

4. [ ] **File Permissions**
   ```bash
   ls -la storage/
   ls -la bootstrap/cache/
   # Should show 755 or 777
   ```

5. [ ] **Storage Link**
   ```bash
   ls -la public/storage
   # Should show symbolic link
   ```

6. [ ] **Composer Autoloader**
   ```bash
   php -r "require 'vendor/autoload.php'; echo 'OK';"
   ```

7. [ ] **Laravel Cache**
   ```bash
   php artisan config:cache
   php artisan route:cache
   ```

---

## 📞 Getting Help

### Where to Check

1. **Application Logs:** `storage/logs/laravel.log` (most detailed)
2. **Server Error Log:** InfinityFree control panel → Logs
3. **Laravel Docs:** https://laravel.com/docs/12
4. **InfinityFree KB:** https://support.infinityfree.net

### How to Report Issues

Include:
- [ ] Exact error message
- [ ] URL that causes error
- [ ] Last 50 lines of `laravel.log`
- [ ] Browser console errors (F12)
- [ ] Steps to reproduce

### InfinityFree Support Contact
- Ticket system: https://support.infinityfree.net
- Reference error codes
- Include .env details (without passwords!)

---

## 🎯 Quick Fix Reference

| Problem | Quick Fix |
|---------|-----------|
| Blank page | Check `storage/logs/laravel.log` |
| 404 errors | Verify `.htaccess` exists |
| Can't login | Check password hash in database |
| Images not showing | Create storage symlink |
| Upload fails | Check storage/ permissions |
| Database error | Verify DB credentials in .env |
| Cache issues | Run `php artisan config:cache` |
| Slow loading | Check error log, optimize queries |
| Session issues | Clear sessions: `php artisan session:clear` |
| Memory error | Contact InfinityFree for limit increase |

---

**Last Updated:** December 2026  
**Status:** Production-Ready Troubleshooting Guide

---

## Emergency Contact List

**InfinityFree Support:** https://support.infinityfree.net  
**Laravel Discord:** https://discord.gg/laravel  
**StackOverflow:** https://stackoverflow.com/questions/tagged/laravel  

**For this specific application:** Check the DEPLOYMENT_README.md for initial setup issues.
