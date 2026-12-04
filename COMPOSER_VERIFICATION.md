# Composer Dependencies Verification

## Required Dependencies

Pasabuy uses the following core dependencies:

### Production Dependencies (Required)
```json
{
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/tinker": "^2.10.1"
}
```

### InfinityFree Compatibility

✅ **PHP 8.2+** — InfinityFree supports PHP 8.0+
✅ **Laravel 12** — Compatible with modern servers
✅ **Laravel Tinker** — Optional, can be removed if not needed

---

## Deployment Preparation

### Option 1: Upload vendor/ folder (Recommended for InfinityFree)

1. On local machine, run:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

2. Upload entire `vendor/` folder to server via FTP

**Advantages:**
- Faster deployment (no installation on server)
- Guaranteed compatibility
- No dependency on server SSH

**Disadvantages:**
- Large folder size (~100MB+)
- Slower FTP upload

### Option 2: Run composer on server (If SSH available)

1. Upload all files except `vendor/`

2. SSH into server:
   ```bash
   cd public_html
   composer install --no-dev --optimize-autoloader
   ```

**Advantages:**
- Smaller upload size
- Uses server resources for compilation

**Disadvantages:**
- Requires SSH access
- Longer deployment time
- Server resource intensive

### Option 3: Pre-compiled dependencies

InfinityFree may have cached/pre-compiled versions available. Check their control panel.

---

## Dependency Details

### Laravel Framework ^12.0
- Core framework for routing, controllers, models
- Database abstraction layer (Eloquent)
- Authentication system (Breeze)
- File storage handling

### Laravel Tinker ^2.10.1
- Interactive shell for debugging
- **Optional** — Can be removed to save space:
  ```bash
  composer remove laravel/tinker --no-dev
  ```

---

## Verification Checklist

Before uploading to InfinityFree:

- [ ] Run `composer install --no-dev --optimize-autoloader`
- [ ] Verify `vendor/` folder created successfully
- [ ] Check `composer.lock` file exists (commit this!)
- [ ] All autoload files generated
- [ ] No errors in composer output

### Check Installation
```bash
php vendor/bin/phpunit --version
```
Should show PHPUnit version (if dev dependencies included)

---

## Production Optimization

### Optimize Autoloader
```bash
composer install --no-dev --optimize-autoloader
```

This generates a:
- Optimized autoloader (ClassMap)
- Better performance for production
- 30-40% faster class loading

### Remove Development Dependencies

**Development packages to remove (saves ~50MB):**
- `fakerphp/faker` — Only for seeding test data
- `laravel/breeze` — Only for scaffolding
- `laravel/pail` — Only for log viewing
- `laravel/pint` — Only for code formatting
- `mockery/mockery` — Only for testing
- `nunomaduro/collision` — Only for dev error display
- `laravel/sail` — Only for Docker development
- `phpunit/phpunit` — Only for testing

**Keep production minimal:**
```bash
composer install --no-dev --optimize-autoloader
```

---

## Troubleshooting

### "Class Not Found" Error
**Problem:** Missing vendor files
**Solution:**
- Verify `vendor/` folder uploaded completely
- Check file permissions: `chmod -R 755 vendor/`
- Ensure no files corrupted during upload

### "PHP Version" Error
**Problem:** Server has PHP < 8.2
**Solution:**
- Check InfinityFree control panel for PHP version
- Request PHP version upgrade from support
- Or downgrade Laravel (not recommended)

### "Memory Limit" Error
**Problem:** Composer needs more memory
**Solution:**
```bash
php -d memory_limit=-1 composer install --no-dev
```

### Autoloader Issues
**Problem:** Classes not found after upload
**Solution:**
1. Regenerate autoloader:
   ```bash
   composer dump-autoload --optimize
   ```

2. Clear Laravel cache:
   ```bash
   php artisan config:cache
   php artisan route:cache
   ```

---

## File Size Reference

Expected folder sizes after `composer install --no-dev`:

| Folder | Size |
|--------|------|
| `vendor/` | ~80-100MB |
| `vendor/laravel/` | ~15MB |
| `vendor/symfony/` | ~30MB |
| `vendor/` (with dev) | ~150-200MB |

**Tip:** Remove dev dependencies to save upload time and storage.

---

## Composer.lock File

**IMPORTANT:** Always commit `composer.lock` to version control.

This file:
- Locks specific package versions
- Ensures consistency across deployments
- Prevents version conflicts
- Already included in Git repo

---

## Post-Deployment Verification

After uploading to InfinityFree:

1. Check autoloader:
   ```bash
   php -r "require 'vendor/autoload.php'; echo 'Autoloader OK';"
   ```

2. Check specific classes:
   ```php
   require 'vendor/autoload.php';
   use App\Models\User;
   use Illuminate\Support\Facades\Route;
   echo 'All classes loaded successfully';
   ```

3. Run Laravel command:
   ```bash
   php artisan --version
   ```

Should show: `Laravel Framework 12.x.x`

---

## Update Instructions

To update dependencies later:

```bash
composer update --no-dev --optimize-autoloader
```

**Caution:** Test thoroughly after updates before deploying to production.

---

## Support

For composer issues:
- Check [Composer documentation](https://getcomposer.org/doc/)
- Check [Laravel requirements](https://laravel.com/docs/12/installation)
- Contact InfinityFree support for server configuration
