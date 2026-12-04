# Pasabuy Deployment Checklist for InfinityFree

## Pre-Deployment Setup

### 1. InfinityFree Account & Domain Setup
- [ ] Create InfinityFree account
- [ ] Add your domain/subdomain
- [ ] Get FTP/SFTP credentials
- [ ] Get MySQL database credentials
- [ ] Note down database host (usually `sql###.infinityfree.com`)

### 2. Local Preparation
- [ ] Run `composer install --no-dev` (production dependencies only)
- [ ] Run `npm run build` to compile assets (if needed)
- [ ] Generate APP_KEY: `php artisan key:generate --show`
- [ ] Copy `.env.infinity` to `.env` (after uploading)

### 3. File Structure Before Upload
Ensure these directories exist and are writable:
- [ ] `storage/` — for logs and cache
- [ ] `storage/app/` — for file uploads
- [ ] `storage/app/public/` — for public file storage
- [ ] `storage/framework/` — for cache/sessions
- [ ] `bootstrap/cache/` — for compiled cache
- [ ] `public/` — public assets directory

---

## Deployment Steps

### Step 1: Connect via FTP/SFTP

1. Open FileZilla or FTP client
2. Connect using:
   - Host: `ftpupload.net` or InfinityFree FTP host
   - Username: Your FTP username
   - Password: Your FTP password
   - Port: 21 (FTP) or 22 (SFTP)

### Step 2: Upload Application Files

1. Create folder structure:
   ```
   htdocs/
   ├── public/              (application public folder contents)
   ├── app/
   ├── bootstrap/
   ├── config/
   ├── database/
   ├── resources/
   ├── routes/
   ├── storage/
   ├── vendor/
   ├── .env                 (created from .env.infinity)
   ├── .htaccess            (InfinityFree configuration)
   ├── artisan
   ├── composer.json
   └── composer.lock
   ```

2. Upload files:
   - [ ] Upload all application files EXCEPT `node_modules/`
   - [ ] Upload `vendor/` folder (or run `composer install` on server)
   - [ ] Upload only production build from `public/`
   - [ ] Copy public folder contents to web root if needed

### Step 3: Configure InfinityFree

1. Create `.env` file on server:
   ```bash
   # Copy content from .env.infinity
   # Update database credentials with your InfinityFree details
   ```

2. Create `.htaccess` in web root (see `.htaccess` file)

3. Set correct permissions:
   - [ ] `storage/` — 755 or 777
   - [ ] `bootstrap/cache/` — 755 or 777
   - [ ] `.env` — 644

### Step 4: Database Setup

1. Access InfinityFree MySQL via phpMyAdmin:
   - [ ] Log into InfinityFree control panel
   - [ ] Click "MySQL Databases"
   - [ ] Find your database and click "Manage"
   - [ ] Open phpMyAdmin

2. Run migrations:
   - **Option A (Using SSH):**
     ```bash
     ssh your_user@your_host
     cd public_html
     php artisan migrate --force
     ```
   
   - **Option B (Using Laravel command via web):**
     - Create a temporary PHP file to run migrations
     - Or use a Laravel migration helper package

3. Seed database (optional):
   ```bash
   php artisan db:seed --force
   ```

### Step 5: Configure Public Folder

If InfinityFree puts you in a subfolder:

1. Move `public/` contents to web root if needed
2. Update `.htaccess` paths accordingly
3. Update `index.php` to point to correct directories

---

## Post-Deployment Verification

### 1. Check Application Status
- [ ] Visit `https://yourdomain.com` — should load login page
- [ ] Check error logs: `storage/logs/laravel.log`
- [ ] Verify database connection

### 2. Test Key Features
- [ ] User registration works
- [ ] Admin login works
- [ ] Customer login works
- [ ] Create a Pasabuy session
- [ ] Add products
- [ ] Customer browse page loads
- [ ] Add items to cart
- [ ] Admin dashboard loads
- [ ] File uploads work (product images)

### 3. File Permissions Check
```bash
# SSH into server and run:
ls -la storage/
ls -la bootstrap/cache/
# Should see directories with write permissions
```

### 4. Database Verification
- [ ] All tables created
- [ ] Can create new user
- [ ] Can create session
- [ ] Can create product

---

## Common Issues & Solutions

### "No Application Encryption Key"
**Problem:** APP_KEY not set
**Solution:**
```bash
php artisan key:generate
# Or manually set APP_KEY in .env with a 32-character random string
```

### "SQLSTATE Connection Refused"
**Problem:** Database connection failed
**Solution:**
- [ ] Verify DB_HOST is correct (get from InfinityFree panel)
- [ ] Verify DB_USERNAME and DB_PASSWORD
- [ ] Verify DB_DATABASE name
- [ ] Ensure database is created in InfinityFree panel

### "Storage Folder Not Writable"
**Problem:** Cannot upload files
**Solution:**
```bash
# SSH and run:
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
# Or 777 if 755 doesn't work
```

### "Class Not Found" Errors
**Problem:** Composer dependencies not installed
**Solution:**
- [ ] Upload `vendor/` folder
- [ ] Or run `composer install --no-dev` on server

### "Artisan Command Not Working"
**Problem:** Cannot run php artisan commands
**Solution:**
- [ ] Use SSH access (if available)
- [ ] Or create a temporary PHP file to execute commands

### "Files Not Found" or 404 Errors
**Problem:** .htaccess not configured properly
**Solution:**
- [ ] Copy content from provided `.htaccess` file
- [ ] Ensure it's in the correct web root directory
- [ ] Verify `.htaccess` has correct line endings (UNIX, not Windows)

---

## Environment Variables Checklist

Before going live, verify all `.env` settings:

```
✓ APP_NAME=Pasabuy
✓ APP_ENV=production
✓ APP_DEBUG=false
✓ APP_URL=https://yourdomain.com
✓ APP_KEY=(32-char random string)
✓ DB_CONNECTION=mysql
✓ DB_HOST=(from InfinityFree)
✓ DB_DATABASE=(your database name)
✓ DB_USERNAME=(your database user)
✓ DB_PASSWORD=(your database password)
✓ FILESYSTEM_DISK=public
```

---

## Optimization Steps (Optional)

After deployment, optimize for performance:

```bash
# Clear and cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize composer autoloader
composer install --optimize-autoloader --no-dev
```

---

## Monitoring & Maintenance

### Daily Tasks
- [ ] Check error logs: `storage/logs/laravel.log`
- [ ] Monitor database size
- [ ] Monitor storage space

### Weekly Tasks
- [ ] Review user registrations
- [ ] Check session activity
- [ ] Verify backups

### Regular Maintenance
- [ ] Keep Laravel updated
- [ ] Update dependencies
- [ ] Review security logs
- [ ] Clean old log files

---

## Support & Troubleshooting

If you encounter issues:

1. **Check Laravel logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Check server error logs:**
   - InfinityFree control panel → Logs

3. **Enable debug mode temporarily:**
   - Set `APP_DEBUG=true` in `.env` (only for troubleshooting!)
   - Set back to `false` after fixing

4. **Database issues:**
   - Use phpMyAdmin to verify tables and data

5. **File permission issues:**
   - Use SSH to adjust permissions
   - Or contact InfinityFree support

---

## Rollback Plan

If something goes wrong:

1. Restore from backup:
   ```bash
   # Restore database from backup
   # Restore files from backup
   ```

2. Revert to previous version:
   - Keep backup of working version
   - Restore if new deployment fails

3. Contact support:
   - InfinityFree support
   - Laravel community forums

---

## Final Sign-Off

Before marking deployment complete:

- [ ] Application loads without errors
- [ ] All pages render correctly
- [ ] Database operations work
- [ ] File uploads functional
- [ ] Admin panel accessible
- [ ] Customer area accessible
- [ ] Session management working
- [ ] No sensitive data exposed
- [ ] Error logs clean
- [ ] Performance acceptable

**Deployment completed on:** ___________

**Deployed by:** ___________

**Notes:** ___________________________________________________________________________
