# TripPlan

TripPlan is a Philippine trip planner for discovering local destinations, creating itineraries, planning activities, tracking budgets, inviting travel companions, and sharing selected trips.

## Requirements

- PHP 8.3 or newer (PHP 8.4 recommended)
- Composer
- PostgreSQL 19 or compatible PostgreSQL version
- Node.js and npm
- PHP extensions used by Laravel, including `pdo_pgsql`, `openssl`, `mbstring`, `fileinfo`, and `intl`

## Installation

1. Clone the repository and enter the project folder:

   ```bash
   git clone https://github.com/bentingllane/TRIPPLAN.git
   cd TRIPPLAN
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file and application key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

   On macOS or Linux, use `cp .env.example .env` instead of `copy`.

4. Configure PostgreSQL in `.env`. Example for a local PostgreSQL 19 server:

   ```dotenv
   APP_NAME=TripPlan
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5433
   DB_DATABASE=TripPlan
   DB_USERNAME=postgres
   DB_PASSWORD=your_postgres_password
   ```

   Use the port of the PostgreSQL server that contains the `TripPlan` database. Common PostgreSQL installations use `5432` or `5433`.

5. Run migrations and seed the destination catalog and test accounts:

   ```bash
   php artisan migrate --seed
   ```

   The seeder adds Philippine destinations across the major regions and creates the Admin and Staff accounts listed below. It is safe to run again for the seeded destinations because destination records are keyed by slug.

6. Install and build frontend dependencies:

   ```bash
   npm install
   npm run build
   ```

## Run the system

Start the Laravel development server:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in the browser.

For active frontend development, use `npm run dev` in a second terminal. The Laravel server and Vite development server can run at the same time.

## Test accounts

These accounts are created by `php artisan migrate --seed`:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@tripplan.test` | `TripPlanAdmin!2026` |
| Staff | `staff@tripplan.test` | `TripPlanStaff!2026` |

Admin can access account management, user itineraries, audit logs, intrusion alerts, backups, destinations, community review, and support. Staff can manage destinations, review community itineraries, and handle support requests.

Change these seed passwords before using the application outside local development.

## Main areas

- **Explore places**: Search Philippine destinations by region, province, municipality, category, or experience.
- **My Trips**: Create and edit personal itineraries, activities, dates, crew, routes, budgets, and sharing settings.
- **Admin dashboard**: Manage accounts, review user itineraries, inspect audit and intrusion activity, and create or restore backups.
- **Staff workspace**: Maintain destination listings, review public itineraries, and respond to traveler support requests.

## OTP email configuration

Password reset uses a one-time password. For local development, the default mailer writes messages to the Laravel log. To send OTPs through Gmail, configure an App Password in `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_gmail_address
MAIL_PASSWORD=your_gmail_app_password
MAIL_FROM_ADDRESS=your_gmail_address
MAIL_FROM_NAME="${APP_NAME}"
```

Never commit `.env`, Gmail credentials, PostgreSQL passwords, or other secrets.

## Useful commands

```bash
php artisan migrate:status
php artisan route:list
php artisan view:cache
vendor/bin/pint --dirty --format agent
```

## License

TripPlan is built on Laravel and follows the project license in the repository.
