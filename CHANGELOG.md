# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0] - 2026-12-09

### Added

- Initial release.
- `ApiResponse::success()` — success responses with data, message, status,
  and optional meta.
- `ApiResponse::created()` — 201 Created responses.
- `ApiResponse::noContent()` — 204 No Content responses.
- `ApiResponse::error()` — error responses with a machine-readable code and
  optional details.
- `ApiResponse::notFound()` (404), `unauthorized()` (401), `forbidden()`
  (403), and `serverError()` (500).
- `ApiResponse::validationError()` — 422 responses with field errors.
- `ApiResponse::paginated()` — paginated responses with `total`, `page`,
  `per_page`, `last_page`, and `has_more` meta.
- `Response` value object with `getStatus()`, `getBody()`, `toArray()`, and
  `toJson()`.
- Validation: status codes must be 100–599, validation errors must be a
  non-empty array, and pagination values must be in range
  (`page >= 1`, `perPage >= 1`, `total >= 0`); invalid input throws
  `InvalidArgumentException`.
- PHPUnit test suite covering every helper, both envelope shapes, status
  codes, pagination meta, validation exceptions, and that nothing is
  echoed.
- GitHub Actions CI for PHP 8.2 and 8.3.
- README, CONTRIBUTING, SECURITY, and a runnable example
  (`examples/basic-usage.php`).
