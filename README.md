# Home Expenses and Savings

A shared, installable PWA for recording household expenses, savings, categories, and savings goals. Built with Laravel 13, Blade, and MySQL/MariaDB. The app displays whole Tanzanian shillings (TSh / TZS).

## Local setup

Requirements: PHP 8.3+, Composer, and a database. Laragon's PHP and MySQL/MariaDB work well.

1. Copy `.env.example` to `.env` if you do not already have an `.env` file.
2. Set `APP_URL` and your database settings. For MySQL/MariaDB, use:

   ```dotenv
   APP_URL=http://home-expenses.test
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=home_expenses
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create the database first. For local experimentation, the default SQLite configuration is also supported.

3. Install dependencies and initialize the database:

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

4. Open the URL printed by `php artisan serve` and create the first account. The first account creates the household and receives its join code on the dashboard. Share that code with your wife; she selects **Create an account**, enters the code, and joins the same ledger.

## Hosting and PWA

- Host the application on a server with a persistent MySQL/MariaDB database and serve it over HTTPS. Configure `APP_URL`, database credentials, and a secure `APP_KEY` in the host's environment; do not deploy local `.env` credentials.
- Point the web server document root to this project's `public` directory. Run `php artisan migrate --force` during deployment.
- Open the HTTPS site on each phone and use the browser's **Install app** / **Add to Home Screen** option. The app shell is cached, but financial records require an internet connection and are never cached on the device.
- Keep the household join code private. Anyone with the code can create an account in that shared household.

## Features

- Account registration/login and a shared household join code.
- Expense and savings records, predefined and custom categories, and monthly totals.
- Savings goals with progress based on linked savings records.
- Installable PWA shell with an offline notice; private records remain server-side.

Run the automated tests with `php artisan test`.
