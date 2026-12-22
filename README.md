# Export JSON responses from Laravel

[![Build Status](https://github.com/audunru/export-response/actions/workflows/validate.yml/badge.svg)](https://github.com/audunru/export-response/actions/workflows/validate.yml)
[![Coverage Status](https://coveralls.io/repos/github/audunru/export-response/badge.svg?branch=main)](https://coveralls.io/github/audunru/export-response?branch=main)

Currently supported:

- CSV
- XLSX
- XML

# Installation

## Step 1: Install with Composer

```bash
composer require audunru/export-response
```

Depending on which formats you want to export to, you will have to install additional packages:

| Format | Package                                                       |
| ------ | ------------------------------------------------------------- |
| CSV    | [spatie/simple-excel](https://github.com/spatie/simple-excel) |
| XLSX   | [spatie/simple-excel](https://github.com/spatie/simple-excel) |
| XML    | [spatie/array-to-xml](https://github.com/spatie/array-to-xml) |

## Step 2: Add middleware to your routes

To allow exports for all your API endpoints, add middleware to `Kernel.php`:

```php
'api' => [
    'throttle:api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
    \audunru\ExportResponse\Middleware\ExportCsv::class,
    \audunru\ExportResponse\Middleware\ExportXlsx::class,
    \audunru\ExportResponse\Middleware\ExportXml::class,
],
```

To add it to one particular API resource, you can use this in `api.php`:

```php
Route::apiResource('documents', DocumentController::class)
    ->middleware([
        ExportCsv::class,
        ExportXlsx::class,
        ExportXml::class
    ])
    ->name('documents');
```

You can specify an array key which will be used to retrieve the data. "Dot" notation is supported.

```php
Route::apiResource('documents', DocumentController::class)
    ->middleware([
        ExportCsv::with([
            'key' => 'data',
        ]),
        ExportXlsx::with([
            'key' => 'data',
        ]),
        ExportXml::class::with([
            'key' => 'data',
        ]),
    ])
    ->name('documents');
```

You can also add the middleware to the `$middlewareGroups` and `$routeMiddleware` arrays in `app/Http/Kernel.php`:

```php
protected $middlewareGroups = [
    'web' => [
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ],

    'api' => [
        'throttle:api',
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        // Add ExportCsv middleware to all requests. "data" is the name of
        // the key to retrieve using "dot" notation.
        'csv:data',
    ],
];

protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
    'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
    'can' => \Illuminate\Auth\Middleware\Authorize::class,
    'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
    'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
    'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
    'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
    'csv' => \audunru\ExportResponse\Middleware\ExportCsv::class,
];
```

### Exporting from controller

Instead of using middleware, you can perform the export in the controller:

```php
class ProductController extends Controller
{
    public function csv()
    {
        $products = Product::all();

        return $products->toCsv('filename.csv');
    }
```

Lazy collections are also supported:

```php
class ProductController extends Controller
{
    public function csv()
    {
        $products = Product::lazy();

        return $products->toCsv('filename.csv');
    }
```

Please use lazy collections when you can. During testing, using `Product::lazy()` to export 10,000 products took about 2MB of memory, compared to 44 MB of memory using `Product::all()`. Both exports took the same amount of time (around 45 seconds).

If you know the columns, give them to `toCsv` or `toXlsx`:

```php
return Product::lazy()->toCsv('filename.csv', columns: ['id', 'name', 'price', 'category.name']);
```

- The header row is always written, also when the collection is empty. Without `columns`, an empty collection gives a file with no header row.
- A lazy collection is read once. Without `columns`, it is read twice: first to find the columns, and then to write the rows. For a lazy database query, this means that every query runs twice.
- The columns are written in the order that you give. Keys that are not in the list are left out, and a missing key gives an empty cell. A column that you give more than once is written once.
- Use "dot" notation for nested values. The name must be the same as the key after the row is flattened, so a key that contains a dot (for example `Price inc. VAT`) also works.

If you have replaced the `flattenArrays` macro in the configuration, your macro must accept `?array $columns = null` and return only these columns, in this order.

### Values

- `null`, `false`, empty strings and empty arrays give an empty cell. Zero is written as `0`.
- `DateTimeInterface` values get the format `yyyy-mm-dd` in XLSX when the time is 00:00:00, and `yyyy-mm-dd hh:mm:ss` when it is not. In CSV, they are written as ISO 8601, for example `2026-01-02T13:14:15+00:00`.

## Step 3: Exporting a response

In order to retrieve an API response as CSV instead of JSON, send a request to your API with the `Accept` header set to `text/csv`.

For XML, set the header to `application/xml`.

For XLSX, set the header to `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`.

# Security

XLSX exports write all string values as text cells. A string that starts with `=` is never written as a formula.

CSV has no cell types, thus a spreadsheet program can read a value that starts with `=`, `+`, `-`, `@`, TAB or CR as a formula (CSV injection). If users who are not trusted can write data that others open in a spreadsheet program, set `escape-csv-formulas` to `true` in the configuration. CSV exports then add a `'` before string values and column names that start with one of these characters. Values that PHP `is_numeric` accepts (for example `-5`) are not changed, but other values are (for example `-5,00` or `+47 12345678`).

This is off by default because it changes the data. It also does not stop all attacks. For example, a spreadsheet program that uses `;` as separator can read text after a `;` in the middle of a value as a new cell.

# Configuration

Publish the configuration file by running:

```php
php artisan vendor:publish --tag=export-response-config
```

# Development

## Testing

Run tests:

```bash
composer test
```
