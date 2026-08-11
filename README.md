# MoneyFlex API

A Laravel 13 API-only backend. There is no frontend in this repository.

## API documentation

Interactive docs for every endpoint, generated with [Scribe](https://scribe.knuckles.wtf/laravel):

| URL | What |
| --- | --- |
| **`/swagger`** | **Swagger UI** — the familiar interface, with an *Authorize* button and *Try it out* |
| `/docs` | Scribe's own documentation page, with bash / JavaScript examples |
| `/docs.openapi` | OpenAPI 3.0 document (YAML) — the file Swagger UI reads |
| `/docs.postman` | Postman collection (v2.1) |

Both pages describe the same endpoints. Click **Authorize** in Swagger UI and enter the email and password of a user (`test@example.com` / `password` after seeding); the credentials are sent as Basic auth on every *Try it out* call and survive a page reload. All assets are served locally so the pages work offline, and they sit outside the `api` middleware group, so the docs are not themselves behind Basic Auth.

Swagger UI is a plain Blade view, [resources/views/swagger.blade.php](resources/views/swagger.blade.php), routed in [routes/web.php](routes/web.php) and pointed at `/docs.openapi`. Its assets come from the `swagger-api/swagger-ui` package:

```bash
php artisan swagger:publish        # copies the assets into public/vendor/swagger-ui
```

Regenerate after changing an endpoint:

```bash
php artisan scribe:generate
```

Most of the content is derived rather than written by hand:

- **Body parameters** come from the FormRequest `rules()` — types, whether a field is required and the constraints ("Must not be greater than 255 characters") are all read from the validation rules, so they cannot contradict what the endpoint actually accepts. The `bodyParameters()` methods in [Concerns/](app/Http/Requests/Api/V1/Concerns/) add a description and example per field.
- **Query parameters** work the same way, via `queryParameters()` on [IndexRequest](app/Http/Requests/Api/V1/IndexRequest.php) and its children. Defining that method is also what tells Scribe the rules describe a query string rather than a body.
- **Response examples** are built from the API Resources through `@apiResource` / `@apiResourceModel` annotations, using the model factories. No live server or seeded data is needed to generate them.
- Only the summary, description, `@urlParam` and non-obvious responses are written by hand, in the controller docblock above each method.

Config lives in [config/scribe.php](config/scribe.php); `auth.in` is set to `basic` and `auth.default` to true, so every endpoint is marked as authenticated.

[ApiDocumentationTest](tests/Feature/ApiDocumentationTest.php) fails the build if a route is missing from the generated spec, or if the spec describes a route that no longer exists — so the docs cannot quietly drift from the code. It also checks the spec advertises Basic Auth and that list endpoints document filters as query parameters rather than a body.

## Authentication

**Every endpoint under `/api` requires HTTP Basic Authentication.** Send the email and password of a user from the `users` table:

```bash
curl -u test@example.com:password http://moneyflex.test/api/v1/customers

# or explicitly
curl -H "Authorization: Basic $(printf 'test@example.com:password' | base64)" \
  http://moneyflex.test/api/v1/customers
```

Missing or wrong credentials return `401` with a `WWW-Authenticate: Basic` header and `{"message":"Invalid credentials."}`.

It is **stateless** — no session, no cookie, no token. Credentials are checked on every request. [AuthenticateWithBasicAuth](app/Http/Middleware/AuthenticateWithBasicAuth.php) uses `Guard::onceBasic()` rather than Laravel's built-in `auth.basic` middleware, because the built-in one logs the user in through the session and the API middleware group has no session to write to.

The check sits in the `api` middleware group in [bootstrap/app.php](bootstrap/app.php), so **any route added to [routes/api.php](routes/api.php) is protected automatically**. It deliberately runs *before* route model binding, so an anonymous caller gets `401` rather than a `404` that would reveal whether a record exists.

Because credentials travel base64-encoded (not encrypted), serve the API over HTTPS anywhere but localhost.

### Creating a user

`php artisan db:seed` creates `test@example.com` with the password `password`. To add another:

```bash
php artisan tinker --execute="App\Models\User::create(['name'=>'API Client','email'=>'client@example.com','password'=>'secret-123']);"
```

## Requirements

- PHP 8.3+ (running on 8.4)
- Composer 2
- MySQL 8

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Create the database first (`CREATE DATABASE moneyflex;`) and set `DB_*` in `.env`.

Optionally load sample data — [CustomerSeeder](database/seeders/CustomerSeeder.php) creates 10 customers (8 active, 2 inactive) and [ServiceSeeder](database/seeders/ServiceSeeder.php) gives each of them 2 services (1 active, 1 pending):

```bash
php artisan db:seed --class=CustomerSeeder   # customers only
php artisan db:seed --class=ServiceSeeder    # services (seeds customers first if there are none)
php artisan db:seed                          # test user + customers + services
```

Seeders append rather than reset, so running one twice doubles the rows.

Serve locally with `php artisan serve`, or via Laragon at `http://moneyflex.test`.

## Conventions

- Every route lives under `/api/v1` and requires Basic Auth. Add a new prefix group for breaking changes.
- Requests are always answered with JSON — `ForceJsonResponse` sets the `Accept` header for API routes, so a missing header never yields an HTML error page.
- Validation failures return `422` with `{"message": ..., "errors": {...}}`.
- Single resources are wrapped in `data` (Laravel resource default).
- Rate limit: `60/min` per IP across the whole API, defined in [AppServiceProvider](app/Providers/AppServiceProvider.php).
- CORS is driven by `CORS_ALLOWED_ORIGINS` in `.env` (defaults to `*`). Lock it to real origins in production.

## Endpoints

All of them require Basic Auth credentials.

### Customers

| Method | Path | Description |
| --- | --- | --- |
| GET | `/api/v1/customers` | List customers, newest first (paginated) |
| POST | `/api/v1/customers` | Create a customer → `201` |
| GET | `/api/v1/customers/{id}` | View one customer |
| PUT/PATCH | `/api/v1/customers/{id}` | Update a customer (partial payloads allowed) |
| DELETE | `/api/v1/customers/{id}` | Delete a customer → `{"message":"Customer deleted."}` |

Customer fields:

| Field | Rules |
| --- | --- |
| `name` | required, max 255 |
| `email` | required, valid email, unique across customers (lower-cased on save) |
| `phone` | optional, max 30 |
| `address` | optional, max 255 |
| `date_of_birth` | optional, date before today, returned as `YYYY-MM-DD` |
| `status` | optional, `active` (default) or `inactive` — see [CustomerStatus](app/Enums/CustomerStatus.php) |
| `notes` | optional, max 2000 |

List query parameters:

| Parameter | Notes |
| --- | --- |
| `search` | Matches name, email or phone. LIKE wildcards are escaped, so `50%` searches for a literal percent sign |
| `status` | `active` / `inactive`, case-insensitive |
| `sort` | One of `id`, `name`, `email`, `status`, `created_at` (default `created_at`) |
| `direction` | `asc` / `desc` (default `desc`) |
| `per_page` | 1–100, default 15 |

Unknown values return `422` rather than being silently ignored; blank values (`?status=`) mean "no filter". Results always tie-break on `id desc` so paging stays stable when the sorted column repeats, and pagination links carry the active filters.

Filtering and sorting live in scopes on the [Customer](app/Models/Customer.php) model (`search`, `ofStatus`, `sorted`); the accepted parameters and their defaults live in [IndexCustomerRequest](app/Http/Requests/Api/V1/IndexCustomerRequest.php). Add new filters there rather than in the controller. The `search` and `sorted` scopes come from the [Searchable](app/Models/Concerns/Searchable.php) / [Sortable](app/Models/Concerns/Sortable.php) traits and are shared with services.

### Services

A service is something sold to a customer — a loan, a savings plan, a payroll contract.

| Method | Path | Description |
| --- | --- | --- |
| GET | `/api/v1/customers/{customer}/services` | View the services of one customer |
| POST | `/api/v1/customers/{customer}/services` | Create a service for that customer |
| GET | `/api/v1/services` | View all services |
| POST | `/api/v1/services` | Create a service (needs `customer_id` in the body) |
| GET | `/api/v1/services/{id}` | View one service |
| PUT/PATCH | `/api/v1/services/{id}` | Update a service (partial payloads allowed) |
| DELETE | `/api/v1/services/{id}` | Delete a service → `{"message":"Service deleted."}` |

There are two ways to create a service. On the nested route the owner comes from the URL, so sending `customer_id` in the body is rejected with `422` rather than quietly ignored. On the flat route `customer_id` is required.

Service fields:

| Field | Rules |
| --- | --- |
| `customer_id` | Required on `POST /services`, prohibited on the nested route; must exist |
| `name` | required, max 255 |
| `price` | required, numeric, ≥ 0. Stored as `DECIMAL(12,2)` and returned as a string (`"1500.50"`) so no precision is lost |
| `description` | optional, max 2000 |
| `status` | optional — `pending` (default), `active`, `completed`, `cancelled`; see [ServiceStatus](app/Enums/ServiceStatus.php) |
| `starts_at` | optional date |
| `ends_at` | optional date, not before `starts_at` — on `PATCH` it is compared against the stored `starts_at` when the payload omits it |

List query parameters are the same as customers, plus `customer_id` on `/services`. Sortable columns: `id`, `name`, `price`, `status`, `starts_at`, `created_at`. Searching matches name and description.

Listings eager-load the customer, so each service includes a nested `customer` object and the endpoint issues two queries regardless of page size.

**Deleting a customer deletes their services** — the foreign key is `ON DELETE CASCADE`.

## Caching

Service reads are served from Laravel's cache. All three read endpoints are cached:

| Endpoint | Cache key |
| --- | --- |
| `GET /api/v1/services` | `services:v{n}:index:{hash of filters + page}` |
| `GET /api/v1/customers/{id}/services` | `services:v{n}:customer:{id}:index:{hash}` |
| `GET /api/v1/services/{id}` | `services:v{n}:show:{id}` |

What is stored is the **rendered JSON payload**, not the query result, so a hit skips the query, the model hydration and the resource transformation alike. On `GET /services` a cache hit issues no query against the `services` table at all — there is a test asserting exactly that.

**Driver** — whatever `CACHE_STORE` in `.env` points at, currently `database` (the `cache` table created by the default migrations). Nothing in the code is driver-specific; see "Switching to Redis" below.

**Invalidation** is by namespace version, not by key. [ServiceCache](app/Support/ServiceCache.php) prefixes every key with a counter held in the cache; flushing increments it, which orphans every key built from the old value in one atomic step. This is deliberate: cache *tags* would be the obvious tool, but the database and file stores do not support them, so tagging would have locked the app to Redis or Memcached.

Flushing is driven by model events, so it cannot be forgotten at a call site:

- [ServiceObserver](app/Observers/ServiceObserver.php) — on any service save or delete.
- [CustomerObserver](app/Observers/CustomerObserver.php) — on any customer save or delete. Two reasons: cached service payloads embed the customer, so a rename makes them stale; and `ON DELETE CASCADE` removes services **without firing Eloquent events for them**, so the customer's own event is the only chance to flush.

`ServiceCache::TTL` (300s) is only a backstop for changes made outside the application — a manual `UPDATE`, another process. Writes through the API invalidate immediately.

Customer endpoints are not cached; the requirement was services.

### Switching to Redis

No code changes — set the store and its client:

```bash
composer require predis/predis      # or install the phpredis PHP extension
```

```dotenv
CACHE_STORE=redis
REDIS_CLIENT=predis                 # leave as phpredis if you installed the extension
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

Laragon ships a Redis server (`C:\laragon\bin\redis`) but it is not running by default and the `phpredis` extension is not loaded, which is why `database` is the configured store.

### Example

```bash
# Create a customer
curl -u test@example.com:password -X POST http://moneyflex.test/api/v1/customers \
  -H "Content-Type: application/json" \
  -d '{"name":"Ahmed Hassan","email":"ahmed@example.com","phone":"+201234567890","date_of_birth":"1990-05-17"}'

# List, search and filter
curl -u test@example.com:password \
  "http://moneyflex.test/api/v1/customers?search=ahmed&status=active&per_page=25"

# Create a service for that customer
curl -u test@example.com:password -X POST http://moneyflex.test/api/v1/customers/1/services \
  -H "Content-Type: application/json" \
  -d '{"name":"Personal Loan","price":1500.50,"starts_at":"2026-01-01","ends_at":"2026-12-31"}'

# All services, most expensive first
curl -u test@example.com:password \
  "http://moneyflex.test/api/v1/services?sort=price&direction=desc"
```

## Adding an endpoint

1. Controller in `app/Http/Controllers/Api/V1`.
2. Form request in `app/Http/Requests/Api/V1` for validation.
3. Resource in `app/Http/Resources` for the response shape.
4. Register the route inside the `v1` group in [routes/api.php](routes/api.php) — Basic Auth applies automatically.
5. Feature test in `tests/Feature/Api/V1`. Call `$this->actingAsApiUser()` in `setUp()` to send credentials.

## Tests

```bash
php artisan test        # runs against an in-memory SQLite database
vendor/bin/pint         # code style
```

## Docker

The whole stack runs with one command — no PHP, Composer or MySQL needed on the host:

```bash
docker compose up --build
```

Then open **http://localhost:8080/swagger**. The API is at `http://localhost:8080/api/v1`, and the credentials are `test@example.com` / `password`.

| File | What it does |
| --- | --- |
| [Dockerfile](Dockerfile) | `php:8.4-apache` with `pdo_mysql`, `zip` and `opcache`; Apache serves `public/` with `AllowOverride All` so Laravel's `.htaccess` works |
| [docker/entrypoint.sh](docker/entrypoint.sh) | Creates `.env` and the app key, waits for MySQL, migrates, seeds the API user, then hands off to Apache |
| [docker-compose.yml](docker-compose.yml) | The app plus MySQL 8, with a named volume for the data |
| [.dockerignore](.dockerignore) | Keeps `vendor/`, `.env` and build output out of the image |

Notes on how it is wired:

- **Config comes from the environment.** Laravel reads real environment variables before `.env`, so the `DB_*` values in `docker-compose.yml` win over the file the entrypoint creates. Change the database there, not in `.env`.
- **The app waits for MySQL.** Compose holds the app back until the database healthcheck passes, and the entrypoint still retries `migrate` for up to a minute in case the first connection loses the race.
- **The API user is seeded on every start.** There is no registration endpoint, so without an account nothing is callable. [ApiUserSeeder](database/seeders/ApiUserSeeder.php) uses `firstOrCreate`, so restarts do not trip the unique constraint on `users.email`.
- **Demo data is opt-in.** Set `SEED_DEMO_DATA=true` in the compose file for a first run, or later:
  ```bash
  docker compose exec app php artisan db:seed
  ```
- Dev dependencies are installed in the image on purpose: Scribe serves `/docs` and `swagger-api/swagger-ui` provides the assets for `/swagger`. Add `--no-dev` to the `composer install` in the Dockerfile for a slimmer image without the documentation.

Useful commands:

```bash
docker compose exec app php artisan migrate:status
docker compose exec app php artisan test
docker compose logs -f app
docker compose down -v          # also drops the database volume
```

## Continuous integration

[Jenkinsfile](Jenkinsfile) defines a four-stage declarative pipeline: **Install** (composer), **Prepare** (`.env` + app key), **Code style** (Pint in check mode) and **Tests**.

- **No database service is needed.** The suite runs against in-memory SQLite via `phpunit.xml`, so CI never touches MySQL.
- Test results are written as JUnit XML to `build/junit.xml` and published, so Jenkins shows the pass/fail trend and points at the failing test.
- `openapi.yaml` and the Postman collection are archived as build artifacts.
- Commands are run through a small `run()` helper that picks `sh` or `bat` from `isUnix()`, so the same pipeline works on Linux and Windows agents. Pint is invoked as `php vendor/laravel/pint/builds/pint` for the same reason — `vendor/bin/pint` is a shell script on Linux and a `.bat` on Windows.

The agent needs PHP 8.3+ and Composer on its PATH. Requires the JUnit plugin (bundled with most Jenkins installs). To run in a container instead, swap `agent any` for a `docker` agent — there is a commented example at the top of the file.
# moneyflex
