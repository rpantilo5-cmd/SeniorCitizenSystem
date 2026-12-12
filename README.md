# Senior Citizen System

A Laravel web application and REST API for managing senior citizen records, assistance requests, and benefit releases. Role-based access control separates administrator tools from the resident self-service portal.

## Project Overview

| | |
|---|---|
| Framework | Laravel 12 |
| Language | PHP 8.2+ |
| Database | SQLite by default; MySQL supported |
| Front end | Blade, Vite, and Tailwind CSS |
| API authentication | Laravel Sanctum bearer tokens |

### Main Features

- Admin dashboard with senior, pending assistance request, and benefit release summaries
- Senior citizen records, assistance requests, and benefit release management
- Resident dashboard and account profile
- Registration, login, password reset, and account settings
- Server-side role checks on web and API routes

## Roles and Access

| Feature | Guest | `resident` | `admin` / `super_admin` |
|---|:---:|:---:|:---:|
| Web login and registration | Allowed | Redirected when signed in | Redirected when signed in |
| Web resident dashboard and profile | Redirected to login | Own account | Denied (`403`) |
| Web admin dashboard and management pages | Redirected to login | Denied (`403`) | Allowed |
| API resident dashboard | Unauthorized (`401`) | Allowed | Denied (`403`) |
| API admin dashboard | Unauthorized (`401`) | Denied (`403`) | Allowed |
| API profile | Unauthorized (`401`) | Allowed | Allowed |

Newly registered accounts are always assigned the `resident` role by the server; registration form input cannot grant administrator access. `super_admin` is retained for compatibility with existing administrator accounts.

## API Endpoints

| Method | Endpoint | Access |
|---|---|---|
| `POST` | `/api/login` | Public; returns a bearer token for valid credentials |
| `GET` | `/api/profile` | Authenticated administrator or resident |
| `POST` | `/api/logout` | Authenticated; revokes the current token |
| `GET` | `/api/admin/dashboard` | `admin` or `super_admin` |
| `GET` | `/api/resident/dashboard` | `resident` |
| `GET` | `/api/external-products` | Public; returns 10 products from DummyJSON |

The API uses Laravel Sanctum and the same `users.role` values as the web application. Protected routes require a valid `Authorization: Bearer <token>` header. Send `Accept: application/json` so authentication and authorization errors are returned as JSON (`401` for no/invalid token and `403` for a role mismatch).

The external product integration reads its base URL from `DUMMYJSON_BASE_URL` in `.env` (default: `https://dummyjson.com`). It requests 10 products with connection and response timeouts and retries. A successful response contains each product's `id`, `name`, and `price`; provider failures return a JSON error with status `502` or `503`.

## Test with Postman

1. Start the application from the project directory:

   ```powershell
   php artisan serve
   ```

2. Create a `POST` request to `http://127.0.0.1:8000/api/login`.
3. Set `Accept: application/json` and `Content-Type: application/json` headers. In **Body → raw → JSON**, enter credentials for an existing account:

   ```json
   {
     "email": "your-account@example.com",
     "password": "your-password"
   }
   ```

4. Send the request and copy the returned `token`.
5. For protected requests, select **Authorization → Bearer Token** and paste the token. Keep `Accept: application/json` enabled.
6. To reproduce the role checks, try `GET /api/admin/dashboard` and `GET /api/resident/dashboard` with an administrator token, then repeat with a resident token. A role mismatch returns `403`; choose **No Auth** to verify the `401` response.
7. Test the endpoint available to either signed-in role with `GET /api/profile`.
8. Test the product integration with `GET /api/external-products`; no bearer token is required. A successful response contains 10 mapped products.

Use the credentials of accounts in your local database. A resident account can be created through the web registration page. Do not share screenshots containing passwords or bearer tokens.

## Local Setup

Requirements: PHP 8.2+, Composer, and Node.js/npm.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate
npm install
npm run build
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`. Configure `.env` for a different database or environment as needed. Do not commit `.env` or local database files.

## Tests

Run the API authorization tests:

```powershell
php artisan test tests/Feature/Api/ApiAuthorizationTest.php
php artisan test tests/Feature/Api/ExternalProductControllerTest.php
```

Run all tests with `php artisan test`.
