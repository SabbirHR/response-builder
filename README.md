# response-builder

[![tests](https://github.com/SabbirHR/response-builder/actions/workflows/tests.yml/badge.svg)](https://github.com/SabbirHR/response-builder/actions/workflows/tests.yml)
[![Packagist](https://img.shields.io/packagist/v/sabbirhr/response-builder)](https://packagist.org/packages/sabbirhr/response-builder)

Laravel API resource service that gives every endpoint a consistent JSON response
envelope, fluent setters for messages and status codes, pagination, fuzzy search,
date-range filters and exact filters — all through one `ResourceService`.

## Install

```bash
composer require sabbirhr/response-builder
```

## Usage

```php
use Sabbir\ResponseBuilder\Services\ResourceService;

$resourceService = new ResourceService();
$resourceService
    ->setValue($request, $model)
    ->message('Users retrieved successfully')
    ->responseCode(200)
    ->index();
```

### Methods

| Method | Purpose |
|---|---|
| `setValue($request, $model)` | Bind request + Eloquent model (fluent) |
| `message(string)` | Custom response message |
| `responseCode(int)` | Custom HTTP status code |
| `index($message = null, $object = null)` | List, paginate, filter, sort, fuzzy-search |
| `store(array $data = [], $message = null, $moreData = null)` | Create a record |
| `show($message = null, $data = null)` | Return a single record |
| `update(array $data = [], $model = null, $message = null, $moreData = null)` | Update a record |
| `destroy($model = null, $message = null)` | Delete a record |

### Filtering

`index()` uses Spatie's QueryBuilder, so you can pass query-string filters:

```
GET /api/v1/users?per_page=25&sort=-created_at&filter[status]=active
```

Add fuzzy search across columns:

```
GET /api/v1/users?search=sabbir
```

Add a date range:

```
GET /api/v1/users?from_date=2026-01-01&to_date=2026-12-31&date_column=created_at
```

Models can declare `$exactFilters` for exact-match parameters like `filter[role_id]=3`.

## Configuration

Publish `config/resourcebuilder.php`:

```bash
php artisan vendor:publish --tag=config --provider="Sabbir\\ResponseBuilder\\Providers\\ResourceServiceProvider"
```

| Key | Default | Purpose |
|---|---|---|
| `default_per_page` | `10` | Fallback page size when `per_page` is omitted |

The package binds `ResourceServiceInterface` to `ResourceService` and exposes a
`responsebuilder` facade accessor through its service provider.

## Tests

```bash
vendor/bin/phpunit tests/
```

## Requirements

| Requirement | Version |
|---|---|
| PHP | 8.2 or newer |
| Laravel | 12 or 13 |
| Packages | `spatie/laravel-query-builder`, `marcin-orlowski/laravel-api-response-builder` |

## License

MIT
