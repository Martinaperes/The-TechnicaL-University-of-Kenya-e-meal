# e-Meal Project

A Laravel-based food ordering system.

## Features
- User registration & login
- Admin dashboard
- Orders & payments (MPESA integration)
- Manage menu items

## Installation
1. Clone this repo
2. Run `composer install`
3. Copy `.env.example` to `.env` and set your DB/MPESA keys
4. Run `php artisan key:generate`
5. Run migrations: `php artisan migrate --seed`
6. Start the server: `php artisan serve`

