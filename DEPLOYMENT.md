# Deployment Guide for Hostinger Shared Hosting

Yes, this project is **100% compatible** with Hostinger Shared Hosting. Since it uses standard PHP and MySQL without complex server requirements, it will run smoothly.

Follow these steps to deploy securely.

## 1. Prepare Database
1.  **Export Local Database**:
    *   Open your local database tool (e.g., DBeaver, phpMyAdmin).
    *   Export the entire database to a `.sql` file.
2.  **Create Hostinger Database**:
    *   Log in to Hostinger hPanel.
    *   Go to **Databases** -> **Management**.
    *   Create a new MySQL Database and User. Note down the **Database Name**, **Username**, and **Password**.
3.  **Import Data**:
    *   Click **Enter phpMyAdmin** for your new database.
    *   Go to the **Import** tab and upload your `.sql` file.

## 2. Prepare Files
We want to keep your code secure. On shared hosting, the `public_html` folder is accessible to the world. We should ideally **NOT** put your source code (`src`, `.env`, `views`) directly inside `public_html` where people might access it.

### Required Directory Structure on Server
```text
/home/u123456789/           <-- Your Home Directory (Root)
├── domains/
│   └── yourdomain.com/
│       ├── public_html/    <-- Web Root (Put contents of your local 'public_html' here)
│       └── project_core/   <-- Create this folder (Put everything else here)
```

### Steps:
1.  **Create a Folder**: In your Hostinger File Manager, navigate to the directory *above* `public_html` (often just your home directory or domain root). Create a folder named `project_core`.
2.  **Upload Core Files**: Upload the following files/folders from your local project to `project_core`:
    *   `src/`
    *   `views/`
    *   `vendor/` (Upload the whole folder, it's easier than running composer on server)
    *   `.env`
    *   `composer.json`
    *   `composer.lock`
3.  **Upload Public Files**: Upload the **contents** of your local `public_html` folder (index.php, assets/, uploads/, css/) into the `public_html` folder on Hostinger.

## 3. Configuration
1.  **Update `index.php`**:
    *   Edit the `index.php` file inside Hostinger's `public_html`.
    *   Change the require path to point to your `project_core` folder.
    *   *Change:* `require_once __DIR__ . '/../vendor/autoload.php';`
    *   *To:* `require_once __DIR__ . '/../project_core/vendor/autoload.php';` (Adjust the number of `../` depending on exact structure, usually one level up).

2.  **Update `.env`**:
    *   Edit the `.env` file inside `project_core`.
    *   Update database credentials:
        ```ini
        DB_HOST=localhost
        DB_NAME=u123456789_yourdbname
        DB_USER=u123456789_yourusername
        DB_PASS=yourpassword
        BASE_URL=https://yourdomain.com
        ```
    *   Set `APP_ENV=production`
    *   Set `APP_DEBUG=false`

## 4. PHP Version
1.  In Hostinger hPanel, go to **Advanced** -> **PHP Configuration**.
2.  Ensure PHP version is set to **8.0** or higher (match your local development version).

## 5. File Permissions
*   Ensure `uploads` folder in `public_html` has write permissions (usually **755** is fine, or **777** if issues arise, but 755 is safer).

## Troubleshooting
*   **"File not found" errors**: Check your `require` paths in `index.php`.
*   **Database errors**: Double-check `.env` credentials. Hostinger prefixes database/user names with your account ID (e.g., `u123456789_`).
*   **Images missing**: Ensure the `assets` and `uploads` folders were uploaded correctly to `public_html`.
