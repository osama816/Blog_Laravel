# Blog API

## Overview

This repository contains a RESTful API and minimal admin functionality for a blog application. The API allows managing posts and comments, includes authentication and authorization rules, and supports common features like filtering, pagination, and mail notifications for certain events.

✅ Built with Laravel and uses service classes and policies to separate concerns.

---

## Features

- User authentication (Laravel Sanctum) and basic role/policy-based authorization.
- CRUD for posts (create, read, update, delete) with author ownership rules.
- CRUD for comments and comment moderation flows.
- Mailables for notifications (e.g., `CreatePostMail`, `CommentMail`).
- Filtering and pagination for posts and comments.
- Database factories and seeders for local testing and demo users.
- API documentation support via L5-Swagger (OpenAPI / swagger.json available).
- Frontend assets handled with Vite + Tailwind (optional).
# Laravel Blog (API + Minimal Admin)

This README explains how to set up, run, and develop the Laravel blog project in this repository. The project includes models for posts and comments, policies, service classes, and mailables.

## Overview

- Framework: Laravel 12
- PHP: >= 8.2
- Authentication: Sanctum
- API Documentation: L5-Swagger
- Package manager: Composer; Frontend tooling: Vite / npm

Key models and folders in this project include `App\Models\post`, `App\Models\comment`, `App\Models\User`, services under `app/Services`, and mailables under `app/Mail`.

## Requirements

- PHP >= 8.2
- Composer
- Node.js and npm (if you use frontend assets)
- Database (MySQL, MariaDB, or SQLite)
- Common PHP extensions (pdo, mbstring, openssl, tokenizer, xml, ctype, etc.)

## Setup (Windows / PowerShell / Laragon)

1. Install PHP dependencies:

```powershell
composer install
```

2. Install JavaScript dependencies (optional, for frontend assets):

```powershell
npm install
```

3. Create the environment file:

```powershell
Copy-Item .env.example .env
```

4. Edit `.env` and set the database and mail settings. Important variables:

- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`

5. Generate application key:

```powershell
php artisan key:generate
```

6. Run migrations and seeders:

```powershell
php artisan migrate --seed
```

Tip: For a quick local DB, create `database/database.sqlite` and set `DB_CONNECTION=sqlite` in `.env`.

## Running the application

- Start the local server:

```powershell
php artisan serve
```

- If you are working on frontend assets, run Vite in dev mode:

```powershell
npm run dev
```

In production build frontend assets with:

```powershell
npm run build
```

## API Documentation

- A static OpenAPI JSON file is available at `public/api-docs.json`.
- If L5-Swagger is configured, the interactive docs are usually at:

```
http://localhost:8000/api/documentation
```

## Tests

Run the test suite with:

```powershell
php artisan test
# or
vendor\bin\pest
```

## Useful commands

- Quick setup script (defined in `composer.json`):

```powershell
composer run-script setup
```

- Run development servers (frontend tooling or watchers):

```powershell
npm run dev
```

## Project structure (high level)

- `app/Models` — Eloquent models (`post`, `comment`, `User`).
- `app/Http/Controllers` — Controllers for web and API endpoints.
- `app/Services` — Business logic services (e.g., `PostsServices`, `CommentServices`).
- `app/Mail` — Mail classes (e.g., `CommentMail`, `CreatePostMail`).
- `routes/api.php` and `routes/web.php` — Route definitions.

## Notes

- The repo includes `public/api-docs.json` which you can use with Swagger UI locally.
- If you use Laragon, you might not need `php artisan serve` because Laragon manages the web server.
- For local email testing consider Mailtrap or set `MAIL_MAILER=log` to save mails to the application log.

## Contributing

Open issues or create pull requests describing your changes.

---


