# Pasabuy Deployment Guide for InfinityFree

**Last Updated:** December 2026  
**Version:** 1.0  
**Application:** Pasabuy Group-Buying Platform

---

## 📋 Quick Start

This guide will walk you through deploying Pasabuy on InfinityFree hosting in approximately 30-45 minutes.

**Prerequisites:**
- InfinityFree account with domain/subdomain
- FTP/SFTP client (FileZilla, WinSCP, etc.)
- phpMyAdmin access to database
- Text editor (optional, for .env configuration)

---

## 🎯 Deployment Overview

### What You'll Do:

1. ✅ Prepare application files locally
2. ✅ Create database on InfinityFree
3. ✅ Upload files via FTP
4. ✅ Configure .env file on server
5. ✅ Import database schema
6. ✅ Test the application
7. ✅ Go live!

---

## 📦 Step 1: Prepare Application Files

### 1.1 Install Composer Dependencies

On your local machine:

```bash
cd pasabuy-app
composer install --no-dev --optimize-autoloader
```

This creates the `vendor/` folder with all required dependencies (~90MB).

### 1.2 Generate Application Key

```bash
php artisan key:generate --show
```

Copy the key (starts with `base64:`). You'll need this for `.env` on the server.

### 1.3 Verify Project Structure

Ensure these folders/files exist:

```
pasabuy-app/
├── vendor/                    (from composer)
├── app/
├── bootstrap/
├── config/
├── database/
├── resources/
├── routes/
├── storage/
├── public/
├── .env.infinity              (template for server .env)
├── .htaccess                  (root rewrite rules)
├── artisan
├── composer.json
└── composer.lock
```

---

## 🗄️ Step 2: Create Database on InfinityFree

### 2.1 Access InfinityFree Control Panel

1. Log in to InfinityFree
2. Navigate to **MySQL Databases**
3. Create new database:
   - Database name: `pasabuy_db` (or your choice)
   - Note down the database host (e.g., `sql###.infinityfree.com`)

### 2.2 Get Database Credentials

You'll receive:
- **Host:** `sql###.infinityfree.com`
- **Database:** Your database name
- **Username:** Your database user
- **Password:** Your database password

**Save these credentials — you'll need them for .env setup!**

---

## 📤 Step 3: Upload Files via FTP

### 3.1 Connect via FTP

1. Open FileZilla or FTP client
2. Enter credentials:
   - Host: Your InfinityFree FTP host (usually `ftpupload.net`)
   - Username: Your FTP username
   - Password: Your FTP password
   - Port: 21

3. Click **Connect**

### 3.2 Upload Application Files

**Navigate to:** `htdocs/` or `public_html/` folder

**Upload these folders/files:**

```
✓ app/
✓ bootstrap/
✓ config/
✓ database/
✓ resources/
✓ routes/
✓ storage/
✓ vendor/           (the large folder)
✓ public/           (contents to web root if needed)
✓ artisan
✓ composer.json
✓ composer.lock
✓ .htaccess         (from root, not public)
```

**Skip uploading:**
```
✗ node_modules/     (not needed in production)
✗ .env.example      (use .env.infinity as template)
✗ tests/            (optional)
```

**Upload time:** 10-20 minutes depending on connection

### 3.3 Verify Upload

After upload completes, check in FTP:
- [ ] `vendor/` folder exists and is complete
- [ ] `storage/` folder writable
- [ ] `.htaccess` file uploaded
- [ ] All PHP files present

---

## ⚙️ Step 4: Configure .env on Server

### 4.1 Create .env File on Server

Using FTP client:

1. Create new file: `.env` in root directory
2. Copy content from `.env.infinity`:
   ```bash
   APP_NAME=Pasabuy
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   APP_KEY=base64:YOUR_KEY_FROM_STEP_1
   
   DB_CONNECTION=mysql
   DB_HOST=sql###.infinityfree.com
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   
   FILESYSTEM_DISK=public
   SESSION_DRIVER=database
   QUEUE_CONNECTION=database
   CACHE_STORE=database
   ```

3. Update values:
   - `APP_URL` → Your domain
   - `APP_KEY` → From Step 1.2
   - `DB_HOST` → From Step 2.2
   - `DB_DATABASE` → Your database name
   - `DB_USERNAME` → Your database user
   - `DB_PASSWORD` → Your database password

4. Upload `.env` file

### 4.2 Set File Permissions

Via FTP right-click → Properties/Permissions:

- `storage/` → 755 or 777
- `bootstrap/cache/` → 755 or 777
- `.env` → 644

---

## 🗄️ Step 5: Import Database Schema

### 5.1 Option A: Using phpMyAdmin (Recommended for InfinityFree)

1. Log into InfinityFree control panel
2. Click **MySQL Databases**
3. Find your database, click **Manage** (opens phpMyAdmin)
4. Select your database from left sidebar
5. Click **Import** tab
6. Upload `database/DEPLOYMENT_SETUP.sql`
7. Click **Go**

**Wait for tables to be created** (~2-3 seconds)

### 5.2 Option B: Using SSH (If available)

```bash
ssh user@host
cd public_html
php artisan migrate --force
```

### 5.3 Verify Database

In phpMyAdmin:
- [ ] `users` table created
- [ ] `pasabuy_sessions` table created
- [ ] `products` table created
- [ ] `carts` table created
- [ ] `cart_items` table created
- [ ] `purchase_transactions` table created
- [ ] `item_requests` table created
- [ ] Admin user created (`username: admin`)

---

## 🧪 Step 6: Test the Application

### 6.1 Visit Your Domain

Open browser: `https://yourdomain.com`

**Expected result:** Pasabuy login page should load

### 6.2 Test Admin Login

1. Username: `admin`
2. Password: `admin123`
3. Click **Sign In**

**Expected:** Admin dashboard loads

### 6.3 Test Customer Registration

1. Click **Sign Up** link
2. Register new account with:
   - Username: `testcustomer`
   - Facebook Name: `Test Customer`
   - Password: `password123`
3. Click **Register**

**Expected:** Logged in as customer, redirected to home

### 6.4 Test Basic Workflow

**As Admin:**
- [ ] Create new Pasabuy session
- [ ] Add 1-2 test products
- [ ] Activate session
- [ ] View dashboard

**As Customer:**
- [ ] Browse products at `/browse`
- [ ] Add item to cart
- [ ] View cart at `/cart`
- [ ] Check total calculation

### 6.5 Check Error Logs

If something fails:

1. FTP into `storage/logs/`
2. Download `laravel.log`
3. Check last few lines for errors
4. See **Troubleshooting** section below

---

## ✨ Post-Deployment Checklist

Before considering deployment complete:

### Security
- [ ] Change admin password (from default `admin123`)
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Review `.env` file is not publicly accessible
- [ ] Verify no error details shown to users

### Performance
- [ ] Clear and cache configuration:
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
- [ ] Optimize autoloader (already done with composer)

### Functionality
- [ ] Admin can create sessions ✓
- [ ] Admin can add products ✓
- [ ] Customer can register ✓
- [ ] Customer can browse products ✓
- [ ] Customer can add items to cart ✓
- [ ] File uploads work ✓

### Monitoring
- [ ] Set up email forwarding for errors (optional)
- [ ] Check storage space regularly
- [ ] Monitor database size
- [ ] Review logs weekly

---

## 🔧 Troubleshooting

### "No Application Encryption Key"

**Error:** `RuntimeException: No application encryption key has been specified.`

**Fix:**
1. SSH: `php artisan key:generate`
2. Or manually set `APP_KEY` in `.env` with a 32-char random string

---

### "SQLSTATE Connection Refused"

**Error:** `SQLSTATE[HY000]: General error: 2006 MySQL server has gone away`

**Fix:**
1. Verify credentials in `.env` are correct
2. Check database host (not localhost, use InfinityFree host)
3. Verify database user permissions
4. Test credentials in phpMyAdmin

---

### "Storage Folder Not Writable"

**Error:** `The stream or file "storage/logs/laravel.log" could not be opened`

**Fix:**
```bash
# FTP: Right-click storage/ → Properties → Change Permissions to 777
# SSH: chmod -R 777 storage/ bootstrap/cache/
```

---

### "Class Not Found" After Upload

**Error:** `Class 'App\Models\User' not found`

**Fix:**
1. SSH: `composer dump-autoload --optimize`
2. Or FTP: Ensure `vendor/` folder completely uploaded
3. Verify file permissions: `chmod 644 vendor/autoload.php`

---

### "404 Not Found" on All Pages

**Error:** Everything returns 404

**Fix:**
1. Verify `.htaccess` in `public/` folder
2. Check `.htaccess` in root directory
3. Ensure mod_rewrite enabled on server
4. Try accessing `index.php` directly: `yourdomain.com/index.php/home`

---

### Database Migration Failed

**Error:** "SQLSTATE[42000]: Syntax error"

**Fix:**
1. Use phpMyAdmin to import `DEPLOYMENT_SETUP.sql` instead
2. Or manually create tables (see SQL file)
3. Ensure MySQL version 5.7+ (InfinityFree has 5.6+)

---

### Slow Page Load Times

**Expected:** Some slowness on free hosting

**Improvements:**
1. Clear cache: `php artisan cache:clear`
2. Optimize database queries
3. Enable browser caching
4. Use CDN for static files (optional)

---

## 📞 Support Resources

### InfinityFree Help
- [InfinityFree Knowledge Base](https://support.infinityfree.net)
- [FTP Connection Guide](https://support.infinityfree.net/entries/112018651)
- [MySQL Database Guide](https://support.infinityfree.net/entries/112018640)

### Laravel Help
- [Laravel Documentation](https://laravel.com/docs/12)
- [Laravel Forum](https://laracasts.com/discuss)

### Application Specific
- Check `DEPLOYMENT_CHECKLIST.md` for detailed steps
- Review `TROUBLESHOOTING_GUIDE.md` for common issues
- Check application logs: `storage/logs/laravel.log`

---

## 🎉 Success!

If you've completed all steps and tests pass:

✅ **Pasabuy is now live!**

### Next Steps:
1. Share domain with users
2. Create admin accounts for other administrators
3. Set up first Pasabuy session
4. Monitor application performance
5. Plan regular backups

---

## 📋 Important Reminders

⚠️ **IMPORTANT:**
- [ ] Change default admin password immediately
- [ ] Backup database regularly
- [ ] Monitor storage space (images use storage)
- [ ] Check error logs weekly
- [ ] Update Laravel when security patches available
- [ ] Never commit `.env` file to version control

---

## 📊 Application Overview

**Pasabuy** is a group-buying platform with:

- **Admin Dashboard** — Manage sessions, products, carts, purchases
- **Product Management** — Upload images, set prices
- **Customer Cart** — Add/remove items, automatic calculations
- **Admin Monitoring** — View all customer carts, consolidated quantities
- **Purchase Tracking** — Record actual purchases from shopping trip
- **Item Requests** — Customers request items, admin approves
- **Reports** — Financial summaries, profit calculations

---

## 🎓 Quick Links

| Need | File |
|------|------|
| Deployment steps | This file (DEPLOYMENT_README.md) |
| Detailed checklist | `DEPLOYMENT_CHECKLIST.md` |
| Troubleshooting | `TROUBLESHOOTING_GUIDE.md` |
| Composer info | `COMPOSER_VERIFICATION.md` |
| Database schema | `database/DEPLOYMENT_SETUP.sql` |
| .env template | `.env.infinity` |
| Environment setup | `.env` (created on server) |

---

**Version:** 1.0  
**Last Updated:** December 2026  
**Status:** Ready for Production Deployment
