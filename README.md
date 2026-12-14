# ZibaTime — Online Salon & Mobile Barber Booking Platform (EN / FA RTL)

A bilingual (**English LTR** & **Persian RTL**) online appointment booking platform for **Men's Barbershops**, **Women's Beauty Salons**, **Unisex Studios**, and **Mobile Stylists / Barbers**, built with **Laravel (PHP 8.3)** and **MySQL**.

## Core Panels & Features

1. **Customer Panel**
   - Registration, login, and role-aware redirect
   - Search and filter approved salons & mobile stylists by keyword, type, category, and city
   - View services, durations, prices, and required deposit amounts
   - Book appointments with **manual deposit reference / receipt upload**
   - View booking statuses, submit/update deposit reference, cancel upcoming bookings, and publish 1–5 star reviews
   - Report listing issues to platform administrators

2. **Salon Owner Panel**
   - Bilingual (EN & FA) salon profile management, hours, and manual deposit card/IBAN instructions
   - Full CRUD for salon services & pricing
   - Appointment management: verify deposit reference/receipt, confirm, complete, or decline/cancel
   - Customer directory & booking history overview

3. **Mobile Stylist / Barber Panel**
   - Define mobile services, prices, and deposit amounts
   - Configure coverage neighborhoods/zones (EN & FA), maximum radius (km), travel fee, and availability status
   - Manage incoming home-visit requests (with client address and deposit verification)

4. **Admin Panel**
   - Manage platform users (roles & active/suspended status)
   - Approve or reject pending salons and mobile stylists with review notes
   - Review and resolve user-submitted reports

5. **General & Technical**
   - Instant **English (LTR)** / **Persian (RTL)** language switcher (`Vazirmatn` + `Plus Jakarta Sans`)
   - Responsive mobile & desktop UI
   - MySQL 8.0 schema (`database/migrations` + `database/schema/mysql_database.sql` + `docker-compose.yml`)
   - PHPUnit feature test suite (`tests/Feature/SalonPlatformTest.php`)

---

## Setup with MySQL

1. Copy `.env.example` to `.env` and set your MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=zibatime_salons
   DB_USERNAME=root
   DB_PASSWORD=
   ```
2. Create the MySQL database using `database/schema/mysql_database.sql` (uses `utf8mb4_unicode_ci` for full Persian + English support).
3. Install dependencies and run migrations + seeders:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Or using Docker Compose:
   ```bash
   docker compose up -d
   docker compose exec app php artisan migrate --seed
   ```

## Demo Accounts (Password: `password`)

| Role | Email |
|------|-------|
| Customer | `customer@zibatime.test` |
| Salon Owner | `owner@zibatime.test` |
| Mobile Stylist | `stylist@zibatime.test` |
| Admin | `admin@zibatime.test` |

## Connecting to GitHub

```bash
git remote add origin https://github.com/<your-username>/<your-repo>.git
git branch -M main
git push -u origin main
```
