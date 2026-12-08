# Deployment Guide — Banking Management System (BMS)

## 1. Pre-Upload Local Preparation
1. Install production PHP dependencies locally (shared hosting typically lacks SSH/Composer):
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
   *(If you later customize Vite assets with Node.js, also run `npm install && npm run build`; the default UI uses Bootstrap 5.3 CDN + `public/css/bms.css` + `public/js/bms.js`, so no Node build is required.)*
2. Generate an application key locally if needed:
   ```bash
   php artisan key:generate --show
   ```

## 2. Production `.env` Configuration
Create `.env` on the live server (never commit `.env` to Git) with:
```env
APP_NAME="Banking Management System"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=<SET_NEW_LIVE_URL>

DB_CONNECTION=mysql
DB_HOST=<HOST_MYSQL_SERVER>
DB_PORT=3306
DB_DATABASE=<HOST_DB_NAME>
DB_USERNAME=<HOST_DB_USER>
DB_PASSWORD=<HOST_DB_PASSWORD>

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

## 3. Database Import (`banking_management_system-v2.sql`)
- On InfinityFree or cPanel phpMyAdmin, select your created MySQL database and import `banking_management_system-v2.sql`.
- Note: On shared hosts that disallow `CREATE DATABASE`, remove or comment out the `CREATE DATABASE IF NOT EXISTS` / `USE` lines at the top of `banking_management_system-v2.sql` after selecting the target database in phpMyAdmin.

## 4. File Upload & `.htaccess`
- Upload the project files (including `vendor/`, excluding `node_modules/` and `.git/`) to `htdocs/`.
- Ensure the root `.htaccess` is present in `htdocs/` so requests route cleanly into `/public` while blocking direct access to `.env`, `storage/`, `vendor/`, and `.sql` files.
- Ensure `storage/` and `bootstrap/cache/` are writable (`755` or `775`).

## 5. Files Containing `<SET_NEW_LIVE_URL>` to Finalize
Once your live domain/subdomain is active, replace `<SET_NEW_LIVE_URL>` in:
1. `.env` (`APP_URL`)
2. `README.md`
3. `DEPLOYMENT.md`
4. `SUBMISSION_SUMMARY.md`
5. `Md_Bulbul_Hasan_BMS_Submission-v2.docx`
