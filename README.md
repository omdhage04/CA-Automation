# VouchrFlow AI — Accounting Automation Platform

Production-oriented multi-tenant accounting automation SaaS inspired by VouchrIt, built with **Laravel 11 (PHP 8.3+)**, **MySQL 8.0+**, **Bootstrap 5**, **Chart.js**, **PhpSpreadsheet**, **Smalot PDF Parser**, **Tesseract OCR**, and a **Python FastAPI** classification microservice.

## Project Structure (InfinityFree Hosting Ready)

```text
CA-Automation/
├── htdocs/              # Public web root (upload to InfinityFree htdocs/)
│   ├── index.php        # Front controller pointing to ../laravel_app/
│   ├── .htaccess        # URL rewriting & sensitive file protection
│   ├── css/
│   └── js/
├── laravel_app/         # Private Laravel core (kept OUTSIDE htdocs/)
│   ├── app/
│   ├── bootstrap/       # Binds public_path() to ../htdocs
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/         # Private statements, invoices, exports, logs
│   ├── .env.example
│   ├── artisan
│   └── composer.json
├── .gitignore
└── README.md
```

## Local Setup

```bash
cd laravel_app
composer install
cp .env.example .env
php artisan key:generate
# Create MySQL database `ca_automation` and update DB_* values in .env
php artisan migrate --seed
php -S localhost:8000 -t ../htdocs
```

## Deploying to InfinityFree

1. Locally inside `laravel_app/`, install production dependencies:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
2. Copy `laravel_app/.env.example` to `laravel_app/.env` and set your InfinityFree MySQL host, database, username, password, `APP_URL`, and `APP_ENV=production` / `APP_DEBUG=false`.
3. Upload **via FTP**:
   - Upload the contents of `htdocs/` into your InfinityFree `htdocs/` directory.
   - Upload the `laravel_app/` folder (including `vendor/` and `.env`) **alongside** `htdocs/` (not inside `htdocs/`).
4. Import your database schema via phpMyAdmin (run `php artisan migrate` locally and export SQL if SSH is unavailable on shared hosting).

> **Note:** InfinityFree shared hosting does not provide shell access, `pdftotext`, Tesseract OCR, or Python FastAPI workers. Phase 1 (Auth, RBAC, Companies, Dashboard) runs cleanly on PHP + MySQL; heavy PDF OCR and AI microservice features (Phases 2–3) should be hosted on a separate worker/API (e.g., Render/Railway/VPS) and connected via `AI_SERVICE_URL`.

### Development Seed Accounts (Local Only)
> `DevelopmentSampleSeeder` automatically skips in `production`.

- **Super Admin / Company Admin:** `admin@vouchrflow.local` / `Password@123`
- **Accountant:** `accountant@vouchrflow.local` / `Password@123`
- **Viewer:** `viewer@vouchrflow.local` / `Password@123`
