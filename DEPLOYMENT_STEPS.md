# 🚀 Hostinger Deployment - Step-by-Step Guide

Follow these steps in order to deploy your PHP Admin Panel to Hostinger.

---

## ✅ Pre-Deployment Checklist

Before you begin, make sure you have:
- [ ] Hostinger account with active hosting plan
- [ ] Domain name configured
- [ ] Access to Hostinger hPanel
- [ ] Your local database has data you want to deploy

---

## 📋 Step 1: Export Your Database

### Option A: Use the Export Script (Recommended)

```bash
cd /home/himanshu/Documents/Test/Event-AdminPanels/php-admin-panel
./export_database.sh
```

This will create a file like `database/export_20251217_214322.sql`

### Option B: Manual Export

1. Open your database tool (DBeaver, phpMyAdmin, etc.)
2. Export the entire database to a `.sql` file
3. Save it in the `database/` folder

> [!TIP]
> If you don't have any data yet, you can use the existing `database/schema.sql` file instead.

---

## 📋 Step 2: Create Database on Hostinger

1. **Log in to Hostinger hPanel**
   - Go to https://hpanel.hostinger.com

2. **Navigate to Databases**
   - Click **Databases** in the left sidebar
   - Click **Management**

3. **Create New Database**
   - Click **Create New Database**
   - Enter a database name (e.g., `admin_panel`)
   - Hostinger will prefix it with your account ID: `u123456789_admin_panel`

4. **Create Database User**
   - Username will also be prefixed: `u123456789_admin_panel`
   - Set a strong password
   - Click **Create**

5. **Save Your Credentials**
   ```
   Database Name: u123456789_admin_panel
   Username: u123456789_admin_panel
   Password: [your password]
   Host: localhost
   ```

---

## 📋 Step 3: Import Database

1. **Open phpMyAdmin**
   - In Hostinger hPanel, find your database
   - Click **Enter phpMyAdmin**

2. **Select Your Database**
   - Click on your database name in the left sidebar

3. **Import SQL File**
   - Click the **Import** tab
   - Click **Choose File**
   - Select your exported `.sql` file (or `schema.sql`)
   - Scroll down and click **Go**

4. **Verify Import**
   - Check that tables appear in the left sidebar
   - You should see: `users`, `events`, `event_booth_fees`, `event_terms`, `bookings`

---

## 📋 Step 4: Upload Files to Hostinger

### Option A: Using File Manager (Easier)

1. **Access File Manager**
   - In hPanel, go to **Files** → **File Manager**

2. **Navigate to Your Domain**
   - Go to `/domains/yourdomain.com/`

3. **Create project_core Folder**
   - Click **New Folder**
   - Name it: `project_core`

4. **Upload to project_core**
   - Enter the `project_core` folder
   - Click **Upload Files**
   - Upload these folders/files from `hostinger_deployment_20251217_214052/project_core/`:
     - `src/` folder
     - `views/` folder
     - `vendor/` folder
     - `composer.json`
     - `composer.lock`
     - `.env` file

5. **Upload to public_html**
   - Go back and enter `public_html` folder
   - Upload these from `hostinger_deployment_20251217_214052/public_html/`:
     - `index.php`
     - `.htaccess`
     - `assets/` folder
     - `css/` folder
     - `js/` folder
     - `uploads/` folder

### Option B: Using FTP (Faster for Large Files)

1. **Get FTP Credentials**
   - In hPanel, go to **Files** → **FTP Accounts**
   - Note your FTP hostname, username, and password

2. **Connect with FTP Client**
   - Use FileZilla or similar
   - Connect to your FTP server

3. **Upload Files**
   - Upload `project_core/` folder
   - Upload contents of `public_html/` to server's `public_html/`

---

## 📋 Step 5: Configure Environment File

1. **Edit .env File**
   - In File Manager, navigate to `/domains/yourdomain.com/project_core/`
   - Right-click `.env` → **Edit**

2. **Update Configuration**
   ```ini
   APP_ENV=production
   APP_DEBUG=false
   BASE_URL=https://yourdomain.com
   
   DB_HOST=localhost
   DB_NAME=u123456789_admin_panel
   DB_USER=u123456789_admin_panel
   DB_PASS=your_actual_password
   
   SESSION_LIFETIME=7200
   ```

3. **Save the File**

> [!CAUTION]
> Make sure to use your ACTUAL database credentials from Step 2!

---

## 📋 Step 6: Set PHP Version

1. **Go to PHP Configuration**
   - In hPanel, go to **Advanced** → **PHP Configuration**

2. **Select PHP Version**
   - Choose **PHP 8.1** or **PHP 8.2** (recommended)
   - Minimum: PHP 8.0

3. **Verify Extensions**
   - Ensure these are enabled (usually enabled by default):
     - `pdo_mysql`
     - `mbstring`
     - `openssl`
     - `json`

---

## 📋 Step 7: Set File Permissions

1. **Navigate to uploads Folder**
   - Go to `/domains/yourdomain.com/public_html/uploads/`

2. **Set Permissions**
   - Right-click `uploads` folder
   - Click **Permissions**
   - Set to `755`
   - Check "Apply to subdirectories"
   - Click **Save**

---

## 📋 Step 8: Test Your Deployment

### Test 1: Homepage
- Visit: `https://yourdomain.com`
- **Expected:** Home page loads without errors

### Test 2: Login Page
- Visit: `https://yourdomain.com/login`
- **Expected:** Login form displays

### Test 3: Admin Login
- Email: `admin@example.com`
- Password: `password`
- **Expected:** Redirects to dashboard

### Test 4: Admin Dashboard
- Visit: `https://yourdomain.com/admin/dashboard`
- **Expected:** Dashboard loads with rose gold theme

### Test 5: Create Event
- Go to **Events** → **Create Event**
- Fill in details and upload an image
- **Expected:** Event created successfully

---

## 🔒 Step 9: Security Tasks (CRITICAL!)

### Change Admin Password
1. Log in to admin panel
2. Go to **Users** or **Settings**
3. Change password from default `password` to something secure

### Verify Security
- [ ] Visit `https://yourdomain.com/.env` → Should show **403 Forbidden**
- [ ] Visit `https://yourdomain.com/../project_core/` → Should show **403 Forbidden**
- [ ] Cause an error (visit `/admin/events/edit/99999`) → Should NOT show PHP error details

### Enable SSL (if not already)
1. In hPanel, go to **Security** → **SSL**
2. Enable SSL certificate for your domain
3. Force HTTPS redirect

---

## ✅ Deployment Complete!

Your PHP Admin Panel is now live on Hostinger! 🎉

### What to Do Next:
- [ ] Change admin password
- [ ] Add your actual content (events, users, etc.)
- [ ] Test all functionality
- [ ] Share the URL with your team

---

## 🐛 Troubleshooting

### "500 Internal Server Error"
**Solution:**
1. Check error logs: hPanel → **Advanced** → **Error Logs**
2. Verify `.htaccess` syntax
3. Check PHP version is 8.0+

### "Database Connection Error"
**Solution:**
1. Verify `.env` credentials match Hostinger database
2. Check database exists in phpMyAdmin
3. Ensure `DB_HOST=localhost`

### "Page Not Found" or Routing Issues
**Solution:**
1. Verify `.htaccess` is in `public_html/`
2. Check mod_rewrite is enabled (contact Hostinger support)

### Images Not Loading
**Solution:**
1. Check `uploads/` folder permissions (755)
2. Verify `BASE_URL` in `.env` is correct
3. Check file paths in database

### Need More Help?
- Check [implementation_plan.md](file:///home/himanshu/.gemini/antigravity/brain/6b0795c8-00c4-444e-b321-d1b4507bf0d5/implementation_plan.md) for detailed troubleshooting
- Contact Hostinger support for server-specific issues

---

## 📞 Support Resources

- **Hostinger Support:** https://www.hostinger.com/support
- **Hostinger Knowledge Base:** https://support.hostinger.com
- **PHP Documentation:** https://www.php.net/docs.php
