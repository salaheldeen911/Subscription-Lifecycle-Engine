# Subscriptions Engine

A Laravel 13 project for managing plans and subscriptions. I built this with a focus on clean code and SOLID principles.

### Architecture
I used the Service Layer to keep logic separate from controllers and the State Pattern to handle subscription status transitions (like Active or Past Due) cleanly. Most of the heavy lifting happens in background jobs to keep the API fast and responsive.

### Setup
1. Clone the repo and run `composer install`.
2. Setup your `.env` file and generate a key.
3. Run `php artisan migrate --seed`.
4. Run `npm run dev` to start the server and the queue worker.

### Helpful Commands
- `php artisan subscriptions:process-lifecycle`: The project's cron job. It checks for expired trials and past due accounts.
- `php artisan test`: Run the full test suite.