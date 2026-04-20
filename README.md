# HireHub Arabic Freelance Marketplace API

Backend API implemented in Laravel 12 for a HireHub-style freelance marketplace.\



## Postman 
Collection : https://documenter.getpostman.com/view/49839543/2sBXqDu4Qv


## Project overview

- Laravel 12 backend API only.
- User roles: `client`, `freelancer`.
- API token authentication via `Authorization: Bearer {token}`.
- Core entities: users, cities, countries, skills, tags, projects, bids, portfolios, attachments, reviews.
- Clean architecture with services, form requests, resources, and enums.

## Setup

1. Copy `.env.example` to `.env`
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Generate application key:
   ```bash
   php artisan key:generate
   ```
4. Run migrations:
   ```bash
   php artisan migrate --force
   ```
5. Seed sample data:
   ```bash
   php artisan db:seed --class=DatabaseSeeder
   ```
6. Start the server:
   ```bash
   php artisan serve
   ```

## Authentication

- Register: `POST /api/register`
- Login: `POST /api/login`
- Protected endpoints require `Authorization: Bearer {token}`.

## API Endpoints

### Public

- `POST /api/register`
- `POST /api/login`

### Protected

- `GET /api/freelancers`
- `GET /api/projects`
- `GET /api/projects/{project}`
- `POST /api/projects`
- `POST /api/projects/{project}/bids`
- `PATCH /api/profile`

## Data model decisions

- `users` table extended with freelancer/client profile fields, `api_token`, and location relations.
- `cities` belongs to `countries`; `users` belongs to `cities`.
- `skills` and `tags` use pivot tables for many-to-many relationships.
- `projects` belong to a client and may include tags.
- `bids` belong to projects and freelancers.
- `reviews` are available for project completion flows.
- `attachments` use polymorphic relations to support file references on multiple entities.

## Architecture notes

- `app/Services/ProjectService.php` encapsulates project and bid creation logic.
- `FormRequest` classes enforce validation and authorization rules.
- `Api` controllers stay thin and delegate business logic to services.
- `Http/Resources` shape the JSON API output consistently.

## Important files

- `routes/api.php`
- `app/Http/Controllers/Api`
- `app/Http/Requests`
- `app/Http/Resources`
- `app/Models`
- `database/migrations`
- `database/seeders/DatabaseSeeder.php`

## Notes

- This implementation focuses on API structure, data modeling, and clean Laravel practices.
- The project uses explicit service and resource layers to keep controller logic minimal.
- All API responses are JSON only; there is no Blade/UI layer.
