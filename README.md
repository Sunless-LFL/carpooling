# Sunless Express  /  Carpooling

**Laravel 12 · Blade · SQLite** — An academic ride-sharing application. Search trips, publish a route as a driver, reserve the last seat and inspect the passenger ticket. Payments are simulations. Never enter real payment details.

```mermaid
flowchart TD
  A[Authenticated passenger] --> B[Validate method]
  B --> C{Open seat available?}
  C -->|No| D[HTTP 409]
  C -->|Yes| E[Decrement and issue ticket in one transaction]
  E --> F[Owner cancellation restores one seat]
```

## Local setup

Use PHP 8.2+ with PDO SQLite, Composer 2 and Node 22. In a fresh checkout on Linux or macOS,

```sh
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
# Set DB_CONNECTION=sqlite and remove DB_DATABASE overrides in .env
php artisan migrate
npm install
npm run build
php artisan serve
```

## Verify the seat lifecycle

Run `php artisan test --filter=BookingTest` using the in-memory settings in phpunit.xml. One passenger takes the last seat. The next request returns 409. A driver cannot refund the passenger's ticket. A repeated cancellation returns 404. This sequential test covers state transitions. Validate contention separately on the intended database before deployment.

[Release checklist](RELEASE.md)
