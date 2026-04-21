# Daily Habit Tracker

Daily Habit Tracker is a Laravel-first habit tracking product built with Laravel 12, Vue 3, Inertia.js, Vite, MySQL, and Laravel Breeze session authentication.

It supports:
- Habit CRUD with archiving and restoration
- Daily and specific-day scheduling
- Boolean and count-based check-ins
- Schedule-aware streak calculations
- Dashboard and analytics views with charts
- Mobile-ready REST API using Sanctum personal access tokens

## Stack

- Laravel 12
- Vue 3
- Inertia.js
- Vite
- MySQL
- Laravel Breeze
- Laravel Sanctum
- Chart.js via `vue-chartjs`

## Folder Structure

```text
app/
  Actions/Habits/
  Http/
    Controllers/
    Requests/
    Resources/
  Models/
  Policies/
  Services/
database/
  factories/
  migrations/
  seeders/
docs/
mobile-app/
  docs/
resources/
  css/
  js/
    Components/
    Charts/
    Composables/
    Layouts/
    Pages/
    Utils/
routes/
tests/
```

## Local Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Configure the database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=daily_habit_tracker
DB_USERNAME=root
DB_PASSWORD=
```

3. Run migrations and seed demo data:

```bash
php artisan migrate:fresh --seed
```

4. Start the app:

```bash
composer run dev
```

## Demo Account

- Email: `demo@habittracker.test`
- Password: `password`

## API Authentication

The web app uses session auth.

The API is mobile-ready and uses Sanctum personal access tokens:
- `POST /api/login`
- `POST /api/logout`
- `GET /api/user`

Pass the token as:

```http
Authorization: Bearer {token}
```

## Testing

The suite uses MySQL in testing mode through `.env.testing`.

```bash
php artisan test
```

## Documentation

- [PRD](./PRD.md)
- [Implementation Plan](./IMPLEMENTATION_PLAN.md)
- [API Reference](./API_REFERENCE.md)
- [Database Schema](./docs/DATABASE_SCHEMA.md)
- [Auth Flow](./docs/AUTH_FLOW.md)
- [Streak Logic](./docs/STREAK_LOGIC.md)
- [Inertia Architecture](./docs/INERTIA_ARCHITECTURE.md)
- [Mobile Ready Guide](./docs/MOBILE_READY_GUIDE.md)
- [Mobile App Notes](./mobile-app/README.md)
