# Shiksha - Competitive Exam Preparation Platform

A Laravel-based platform for students preparing for competitive exams.

## Features
- User Authentication
- Exam Management
- Question Bank
- Practice Tests
- Performance Analytics
- Progress Tracking

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Project Structure
- `app/` - Application logic
- `routes/` - Route definitions
- `resources/` - Views and assets
- `database/` - Migrations and seeders
- `storage/` - Logs and cache
- `public/` - Public assets
- `tests/` - Test cases
