# KRITEK Task Management

Task Management is a Laravel web application developed for the KRITEK Junior PHP Developer technical assessment.

The application provides a responsive interface for creating, viewing, updating, and deleting tasks. Each task has a title, description, status, priority, due date, and creation/update timestamps.

## Features

- Paginated task list with status and priority information
- Create tasks with server-side validation
- View task details
- Edit existing tasks
- Delete tasks with confirmation
- Success and validation messages
- Empty-state display when no tasks exist
- Status values: `pending`, `in_progress`, `completed`
- Priority values: `low`, `medium`, `high`

The main routes are:

| Method | URI | Purpose |
| --- | --- | --- |
| GET | `/` | Redirects to `/tasks` |
| GET | `/tasks` | Lists tasks |
| GET | `/tasks/create` | Displays the create form |
| POST | `/tasks` | Creates a task |
| GET | `/tasks/{task}` | Displays task details |
| GET | `/tasks/{task}/edit` | Displays the edit form |
| PUT/PATCH | `/tasks/{task}` | Updates a task |
| DELETE | `/tasks/{task}` | Deletes a task |

## Technology Stack

- PHP 8.3
- Laravel 13.44.1
- Eloquent ORM
- SQLite
- Blade templates
- Tailwind CSS 4.3.5
- Vite 8.4.0
- Laravel Vite Plugin 3.2.1
- Nginx Alpine
- Docker and Docker Compose
- PHPUnit 12.5.45
- Laravel Pint 1.32.3

## Project Structure

The main application components are:

- `app/Http/Controllers/TaskController.php` - CRUD request handling
- `app/Http/Requests/` - Store and update validation rules
- `app/Models/Task.php` - Task model and field casts
- `database/migrations/` - Database schema
- `database/factories/TaskFactory.php` - Test data generation
- `resources/views/` - Blade layouts and task pages
- `routes/web.php` - Application routes
- `tests/Feature/TaskTest.php` - Feature and validation tests
- `docker/nginx/default.conf` - Nginx FastCGI configuration
- `compose.yaml` - PHP-FPM and Nginx services

## Docker Installation

### Prerequisites

- Git
- Docker Desktop or Docker Engine
- Docker Compose
- Node.js 24
- npm

Clone the repository and navigate to the project root before starting the installation.

### 1. Start and build the containers

```powershell
docker compose up -d --build
```

### 2. Create the environment file

```powershell
docker compose exec app cp .env.example .env
```

Creating `.env` from `.env.example` is for a fresh installation only. This step should not replace an existing environment file.

### 3. Install PHP dependencies

```powershell
docker compose exec app composer install
```

### 4. Generate the application key

```powershell
docker compose exec app php artisan key:generate
```

### 5. Configure SQLite and runtime permissions

The example environment uses SQLite:

```dotenv
DB_CONNECTION=sqlite
```

Prepare the database and Laravel runtime directories:

```powershell
docker compose exec -u root app sh -c 'mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database && touch database/database.sqlite && chown -R www-data:www-data storage bootstrap/cache && chown www-data:www-data database database/database.sqlite && chmod -R u+rwX storage bootstrap/cache && chmod u+rwx database && chmod u+rw database/database.sqlite'
```

### 6. Run the migrations

```powershell
docker compose exec -u www-data app php artisan migrate
```

### 7. Build frontend assets

The `public/build` directory is excluded by `.gitignore` and is not included in the GitHub repository. Install the frontend dependencies and build the assets on the host machine:

```powershell
npm ci
npm run build
```

The Laravel layout loads the compiled assets through Vite:

```html
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

Nginx forwards PHP requests to the `app` PHP-FPM service.

### 8. Open the application

After all installation steps are completed, open:

```text
http://localhost:8082
```

## Daily Docker Commands

Start the application:

```powershell
docker compose up -d
```

View container logs:

```powershell
docker compose logs -f
```

Open a shell in the application container:

```powershell
docker compose exec app sh
```

Stop the application:

```powershell
docker compose down
```

## Validation

Store and update requests use the same task rules:

- `title`: required, string, maximum 255 characters
- `description`: optional string
- `status`: required; `pending`, `in_progress`, or `completed`
- `priority`: required; `low`, `medium`, or `high`
- `due_date`: optional date in `Y-m-d` format

## Testing

The PHPUnit suite uses `RefreshDatabase` with an isolated in-memory SQLite database. The `TaskTest` feature test class includes a safety check before refreshing the database to confirm that tests are running in the testing environment with SQLite and `:memory:` database configuration.

Run all tests:

```powershell
docker compose exec -u www-data app php artisan test
```

Run the task feature tests:

```powershell
docker compose exec -u www-data app php artisan test --filter=TaskTest
```

## Code Quality and Security

Run the available code quality and dependency checks:

```powershell
docker compose exec app php vendor/bin/pint --test
docker compose exec app composer validate --strict
docker compose exec app composer check-platform-reqs
docker compose exec app composer audit
npm audit
```

Current verification:

- PHPUnit: 18 tests passed, 85 assertions
- Laravel Pint: passed
- Composer validation: passed
- Composer platform requirements: passed
- Composer audit: zero reported vulnerabilities
- npm audit: zero reported vulnerabilities

## Troubleshooting

### Database table not found

Re-run migrations inside the application container:

```powershell
docker compose exec -u www-data app php artisan migrate
```

### SQLite permission error

Prepare the database and Laravel runtime directories with the verified permissions command:

```powershell
docker compose exec -u root app sh -c 'mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database && touch database/database.sqlite && chown -R www-data:www-data storage bootstrap/cache && chown www-data:www-data database database/database.sqlite && chmod -R u+rwX storage bootstrap/cache && chmod u+rwx database && chmod u+rw database/database.sqlite'
```

### Missing Vite manifest

The `public/build/manifest.json` file is not included in GitHub because `public/build` is ignored. Install and build the frontend assets on the host machine:

```powershell
npm ci
npm run build
```

### Application configuration is cached

Clear Laravel configuration and application caches:

```powershell
docker compose exec app php artisan optimize:clear
```

### Containers are not responding

Rebuild and restart the Docker services:

```powershell
docker compose down
docker compose up -d --build
```

## Author

Emiliano Duma
