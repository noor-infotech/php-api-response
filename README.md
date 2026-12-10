# php-api-response

A small, framework-free PHP library for consistent JSON API responses.

Every API endpoint returns the same shape, so the code that calls your API
never has to guess what a response looks like. It works in plain PHP,
Laravel, WordPress, or any other PHP project — there is no framework
dependency and no configuration.

## Features

- One consistent envelope for success and error responses
- Helpers for the common cases: success, created, no content, not found,
  unauthorized, forbidden, validation errors, server errors, and pagination
- Correct HTTP status codes on every response
- Pagination meta (`total`, `page`, `per_page`, `last_page`, `has_more`)
  calculated for you
- Input validation: bad status codes, empty validation errors, and invalid
  pagination values throw `InvalidArgumentException`
- Nothing is echoed and no headers are sent — you decide how to send the
  response

## Requirements

- PHP 8.2 or newer
- Composer

## Installation

```bash
composer require noor-infotech/php-api-response
```

## Usage

Every helper returns a plain array with two keys — the HTTP status code and
the envelope that becomes the JSON body:

```php
['status' => 200, 'body' => [...]]
```

Send it however your project sends responses. In plain PHP:

```php
use NoorInfotech\ApiResponse\ApiResponse;

$response = ApiResponse::success(['id' => 1, 'name' => 'Asha'], 'Student found');

http_response_code($response['status']);
header('Content-Type: application/json');
echo json_encode($response['body']);
```

### Success

```php
ApiResponse::success(['id' => 1, 'name' => 'Asha']);
// ['status' => 200, 'body' => ['success' => true, 'data' => ['id' => 1, 'name' => 'Asha'], 'message' => 'OK']]
```

```php
ApiResponse::success(['id' => 1], 'Student found', 200, ['count' => 1]);
// The "meta" key is only present when meta data is given.
```

### Created

```php
ApiResponse::created(['id' => 2, 'name' => 'Rahul'], 'Student created');
// ['status' => 201, 'body' => ['success' => true, 'data' => [...], 'message' => 'Student created']]
```

### No content

```php
ApiResponse::noContent();
// ['status' => 204, 'body' => []]
```

A 204 response has no body, so the envelope is an empty array.

### Errors

```php
ApiResponse::error('Something went wrong', 400, 'bad_request');
// ['status' => 400, 'body' => ['success' => false, 'error' => ['code' => 'bad_request', 'message' => 'Something went wrong']]]
```

Named helpers for the common errors:

```php
ApiResponse::notFound('Student not found');      // 404, code "not_found"
ApiResponse::unauthorized();                     // 401, code "unauthorized"
ApiResponse::forbidden();                        // 403, code "forbidden"
ApiResponse::serverError();                      // 500, code "internal_server_error"
```

### Validation errors

```php
ApiResponse::validationError([
    'email' => ['Email is required.'],
    'name'  => ['Name is too short.'],
]);
// ['status' => 422, 'body' => ['success' => false, 'error' => [
//     'code' => 'validation_failed',
//     'message' => 'Validation failed',
//     'details' => ['email' => ['Email is required.'], 'name' => ['Name is too short.']],
// ]]]
```

The errors array must not be empty — passing `[]` throws
`InvalidArgumentException`.

### Paginated responses

```php
ApiResponse::paginated($items, total: 57, page: 2, perPage: 10);
// ['status' => 200, 'body' => ['success' => true, 'data' => [...], 'message' => 'OK',
//     'meta' => ['total' => 57, 'page' => 2, 'per_page' => 10, 'last_page' => 6, 'has_more' => true]]]
```

`page` must be at least 1, `perPage` at least 1, and `total` at least 0 —
anything else throws `InvalidArgumentException`.

### The `Response` value object

If you prefer an object, `NoorInfotech\ApiResponse\Response` holds a status
code and an envelope, and can encode it as JSON:

```php
use NoorInfotech\ApiResponse\Response;

$response = new Response(200, ['success' => true, 'data' => ['id' => 1], 'message' => 'OK']);

$response->getStatus(); // 200
$response->getBody();   // ['success' => true, 'data' => ['id' => 1], 'message' => 'OK']
$response->toArray();   // ['status' => 200, 'body' => [...]]
$response->toJson();    // '{"success":true,"data":{"id":1},"message":"OK"}'
```

## Response envelope shapes

Success:

```json
{
    "success": true,
    "data": { "id": 1, "name": "Asha" },
    "message": "Student found",
    "meta": { "total": 57, "page": 2, "per_page": 10, "last_page": 6, "has_more": true }
}
```

The `meta` key appears only when meta data is given (for example by
`paginated()`).

Error:

```json
{
    "success": false,
    "error": {
        "code": "validation_failed",
        "message": "Validation failed",
        "details": { "email": ["Email is required."] }
    }
}
```

The `details` key appears only when details are given.

## Configuration

None. There is nothing to configure.

## Examples

See [`examples/basic-usage.php`](examples/basic-usage.php) for a runnable
plain-PHP example. Run it after installing dependencies:

```bash
composer install
php examples/basic-usage.php
```

## Roadmap

- **v0.1.0** — this release: the core helpers, tests, and documentation.
- **v1.0.0** — once the library has been used in real projects and any
  rough edges are fixed.
- A Laravel adapter is a possibility for later, only if people ask for it.
  It is not planned for v0.1.0 or v1.0.0.

## Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md)
before opening a pull request.

## Security

If you find a security issue, please read [SECURITY.md](SECURITY.md) and
report it privately instead of opening a public issue.

## Licence

MIT — see [LICENSE](LICENSE).

## Support

- Email: info@noorinfotech.co.in
- Website: https://noorinfotech.co.in
