# Online College Admission Application System — Version 3 — Student-only edition

Web Technology Lab · HTML5, CSS3, JavaScript, jQuery, PHP 8.1+ and MySQL (XAMPP's bundled MariaDB is compatible). This is a demonstration for coursework, not a production admission service. **Use fictional student details and dummy files only.**

## What is included

All eight components are preserved: homepage, resume, bio-data, online registration form, JS/jQuery validation, PHP form processing, submission confirmation, and cloud deployment configuration. The portal uses PDO prepared statements and permanent database-backed applications and documents. The resume and bio-data show a labeled fictional sample before submission and read the latest submitted application from MySQL in the same browser session afterwards. Returning in a new session shows sample data. There is no admin panel, admin login, public application list or student account. View all records through phpMyAdmin locally or MySQL Workbench for the cloud database.

## A. Local XAMPP setup (Windows)

1. Install XAMPP with PHP 8.1 or later from https://www.apachefriends.org/download.html; Apache, PHP, phpMyAdmin and MySQL/MariaDB are included. No Composer, npm or separate database installation required. If you already installed XAMPP, keep it.
2. Stop Apache while replacing the old source. Rename the previous project to a backup and move that backup outside htdocs. Extract the student-only V3 ZIP and copy its **college-admission** folder to `C:\xampp\htdocs\college-admission`. Ensure index.php and database.sql are directly inside that folder. Do not overwrite your old files without backing them up.
3. In XAMPP start Apache and MySQL. Ensure both show Running. Open http://localhost/phpmyadmin/.
4. Click New, enter database name **college_admission**, choose `utf8mb4_unicode_ci`, and click Create. Select the database, click Import, choose the project's database.sql, then Import/Go. For a fresh database you should see only `applications` and `documents`. The script does not delete existing tables or data. If you already imported V3, reuse the existing database without re-importing: the two application tables remain compatible. Old admin table and status column may still be present; neither is used by this edition. No admin setup or account creation is needed. Back up your database before optionally removing obsolete tables; do not drop the applications or documents tables.
5. Default local connection in db.php: host 127.0.0.1, port 3306, database college_admission, user root, empty password. If your local database uses different settings, copy config.example.php to config.local.php and change the values. Never publish root credentials, config.local.php, database backups or real student records.
6. In `C:\xampp\php\php.ini` set `file_uploads=On`, `upload_max_filesize=2M`, `post_max_size=10M`. Ensure `extension=pdo_mysql` and `extension=fileinfo` are enabled (remove the leading semicolon only if disabled). Restart Apache after changes. Verify from CMD:
   
   ```cmd
   C:\xampp\php\php.exe -v
   C:\xampp\php\php.exe -m | findstr /I "PDO pdo_mysql fileinfo"
   ```
7. For database packet limits, run `SHOW VARIABLES LIKE 'max_allowed_packet';` in phpMyAdmin SQL. It should be at least 4 MB for 2 MB document inserts (16 MB recommended). Configure the MySQL server if it is lower.
8. Open http://localhost/college-admission/. No login is required.
9. Keep internet access enabled for the jQuery 3.7.1 CDN; vanilla JavaScript validation works as a fallback.

### Check previously submitted records

- Submit an application with SSLC 550/625 (88%) and PUC 510/600 (85%) and three valid dummy files. Copy the ADM reference.
- In phpMyAdmin select college_admission → applications → Browse. Every successful submission is a separate row. The documents table holds three binary records per application.
- Use the phpMyAdmin Search tab to search by name or reference. No public website route exposes all records. To remove a test application, select its exact reference and use Delete in phpMyAdmin; deletion also removes associated documents. Back up first and never delete real records by mistake.
- Old V2 JSON files are not automatically copied. If you have old submissions, run the optional migration below.

### Import V2 records (optional)

Back up the old storage folder before migrating. V2 used a folder called college-admission-private under the PHP temporary directory, or ADMISSION_STORAGE if configured. Find the correct path (often %TEMP%\college-admission-private). If using Windows CMD:

```cmd
cd /d C:\xampp\htdocs\college-admission
C:\xampp\php\php.exe migrate-v2.php "%TEMP%\college-admission-private"
```

Use the actual folder if it differs. Requires the V3 tables in place. The migration validates legacy JSON and document types/sizes, keeps the original ADM reference, skips existing IDs and does not modify or delete V2 files. The original submission time is not available in V2 JSON, so the import time appears as created_at. Review imported, skipped and failed counts. For a record rejected by stricter V3 validation, re-submit dummy data manually or correct the backed-up legacy data before retrying. This migration has not been executed in the current build environment.

## B. Cloud deployment — Render web service + managed MySQL

This deployment requires two services: **Render** for PHP/Apache and a managed **MySQL** database (for example Aiven for MySQL). Render's PostgreSQL service is NOT MySQL. The project explicitly requires MySQL and uses MySQL syntax. No Docker installation on your laptop is necessary. Check plan availability, charges and quotas before provisioning. Use only demo data. Provider dashboards may change.

### 1. Set up cloud MySQL

1. In a managed MySQL provider console (e.g. https://console.aiven.io/), create a MySQL service. Choose a suitable plan and region. Obtain its host, port, username, password and CA certificate. Make sure the database permits TLS connections from the intended Render service and your setup computer; configure the provider's IP/network allowlist if available.
2. Create a database called college_admission (or use the provider's assigned database name).
3. Install MySQL Workbench if needed: https://dev.mysql.com/downloads/workbench/. Add a connection using the service host/port/user/password. On the SSL tab choose Require and Verify Identity (or equivalent), select the downloaded CA certificate, then Test Connection.
4. In Workbench open a query tab, select the intended schema as default, open database.sql and execute it. Confirm both tables exist. The same file works on MySQL and local MariaDB.
5. Prefer a dedicated limited MySQL runtime account authorized only for SELECT and INSERT on the applications and documents tables. Use a separate privileged account to import the schema. Confirm max_allowed_packet >= 4 MB and enough database storage (documents are stored as MEDIUMBLOBs). Never upload local data unless explicitly needed and fictional.

### 2. Upload application code to GitHub

Create a private repository named college-admission. Upload the CONTENTS of the project folder to the repository root (including Dockerfile and hidden .dockerignore/.gitignore). Do not upload config.local.php, database dumps, CA private keys, passwords, or student data. The provided database.sql is an empty schema and is safe to commit.

### 3. Deploy on Render

Open https://dashboard.render.com/, sign in, choose New → Web Service, select your GitHub repository, and configure:
- Runtime: Docker
- Name: choose an available name (e.g. college-admission)
- Branch: main
- Root directory: blank if using repository root
- Dockerfile path: ./Dockerfile
- Docker command: blank
- Region: near your database, when available
- Plan: choose one appropriate for your budget; free plans may sleep or have limitations.

Environment variables:
```
APP_ENV=production
DB_HOST=<MySQL service hostname>
DB_PORT=<MySQL service port>
DB_NAME=college_admission
DB_USER=<dedicated MySQL user>
DB_PASS=<MySQL password>
DB_SSL_CA=/etc/secrets/mysql-ca.pem
```
In Render Environment → Secret Files, add mysql-ca.pem with the provider's CA certificate contents. The file is available at /etc/secrets/mysql-ca.pem. The Dockerfile installs pdo_mysql and configures Apache/PHP. Production mode requires MySQL TLS certificate verification and HTTPS cookies. If using another host, set the equivalent CA path and variables. Do not disable TLS verification to work around an error. No database secrets belong in Docker build arguments or source files.

Click Deploy Web Service. Wait for the build to succeed and service to become Live. Use your actual generated HTTPS URL, such as https://YOUR-SERVICE.onrender.com. This example is not a deployed URL.

### 4. Verify deployment

Open the HTTPS URL and submit dummy documents. Check application confirmation, resume, bio-data and database rows in Workbench. Database-backed records survive web service restarts as long as the managed database is retained; PHP browser sessions may expire on a restart. Do not expect the local phpMyAdmin page to show the remote database unless it is separately configured. For the college report:
- Cloud Platform: Render (PHP/Apache) + your managed MySQL provider
- Hosted Website URL: the actual Render URL
- Database: MySQL
- Include screenshots of all eight required components, the applications table and the hosted URL. Do not show passwords, hashes or confidential files.

Official references:
- https://render.com/docs/docker
- https://render.com/docs/web-services
- https://render.com/docs/configure-environment-variables
- https://render.com/docs/docker-secrets
- https://aiven.io/docs/products/mysql/howto/connect-from-mysql-workbench
- https://aiven.io/docs/platform/concepts/tls-ssl-certificates

## C. Troubleshooting

| Issue | Check |
|---|---|
| Apache/MySQL will not start | XAMPP logs and port conflicts (80/443 or 3306) |
| Service unavailable | imported schema, correct database credentials, PDO MySQL extension, database reachable; check PHP/Apache error logs |
| 404 at localhost | folder path and no duplicate nesting |
| Upload rejected | valid real PNG/JPEG/PDF, each at most 2 MB, post_max_size 10M, fileinfo |
| Cloud DB unavailable | correct host and non-default port, correct CA secret, provider allowlist and credentials |
| Old V2 entries missing | use optional migration above |
| JavaScript not calculating | check script.js browser console; check CDN and internet |

## D. Data model and security

applications (primary key reference) → documents (composite key application_id + kind, foreign key with ON DELETE CASCADE). Records and three documents are inserted in a single transaction. SQL parameters are bound with PDO; percentages recomputed server-side; documents are not served from a public uploads folder; the photograph is served only for the application associated with the current browser session. CSRF tokens protect submission; session ID regenerates on submission; output is escaped; cloud TLS is required. No website panel exists for browsing, editing, deleting or changing the status of applications. Use database tools privately for record inspection and management. This is not a production system. Real-world use requires stronger abuse controls, student authentication/authorization, malware scanning, backups, audit trails, retention and privacy policies.

See TESTING.md for verified checks and local integration test steps.
