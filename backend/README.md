# Bumpa Loyalty Program - Backend API

Powered by **Laravel 11**, using SQLite for portability and Sanctum for authentication.

## Setup Instructions

1. `cp .env.example .env`
2. `composer install`
3. `php artisan key:generate`
4. `php artisan migrate:fresh --seed`
5. `php artisan serve`

## Run Tests
To execute the comprehensive test suite (Unit & Feature tests):
```bash
php artisan test
```

## API Documentation

- `POST /api/auth/login`: Authenticate and get Sanctum token.
- `POST /api/purchases`: Trigger a mocked transaction and evaluate for achievements.
- `GET /api/users/{user}/achievements`: Retrieve current badge and achievements.
- `GET /api/admin/users/achievements`: Admin dashboard endpoint.
