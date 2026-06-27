# HY SMM PRO — Setup & Operational Checklist

This guide makes the project **operational** on a typical local XAMPP/Laravel environment.

---

## 1) Requirements
- PHP 8.2+
- MySQL (or MariaDB)
- Composer
- Node.js (for Vite)

---

## 2) Configure `.env`
Copy env:
```bash
copy .env.example .env
```

Set at least:
- `APP_URL=http://localhost`
- `APP_ENV=local`
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=YOUR_DB`
- `DB_USERNAME=YOUR_USER`
- `DB_PASSWORD=YOUR_PASSWORD`

Optional admin defaults:
- `DEFAULT_ADMIN_EMAIL` (default: `admin@example.com`)
- `DEFAULT_ADMIN_NAME` (default: `Admin`)
- `DEFAULT_ADMIN_PASSWORD` (default: `password`)

---

## 3) Install dependencies
```bash
composer install
npm install
npm run build
```

---

## 4) App key + database setup
Run these commands **one-by-one** (avoid `&&` in some shells):
```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
```

After seeding, an admin user is created automatically with:
- Email: `DEFAULT_ADMIN_EMAIL`
- Password: `DEFAULT_ADMIN_PASSWORD`

---

## 5) Run the app
```bash
php artisan serve
```

---

## 6) Orders processing (scheduler)
Your app schedules `orders:process` every minute in `app/Console/kernel.php`.

To process in real time in local dev, run:
```bash
php artisan queue:work
```

Or run manually:
```bash
php artisan orders:process
```

---

## 7) Admin login
Login using the seeded admin credentials.
- Admin routes require role `Admin`.

---

## Code fixes already applied in this repo
1. Fixed corruption in `app/Models/ApiProvider.php` (now a valid Eloquent model only).
2. Added/ensured `api_providers` migration with required columns (`2026_06_26_180000_create_api_providers_table.php`).
3. Added `AdminUserSeeder` + updated `DatabaseSeeder` so admin user is created automatically.

