# Contributing to php-api-response

Thank you for considering a contribution. This is a small library on purpose
— please keep it small, framework-free, and well tested.

## How to contribute

1. Fork the repository and create a branch from `main`.
2. Install dependencies: `composer install`.
3. Make your change, keeping the public API backwards compatible where
   possible. If a change must break the API, say so clearly in the pull
   request.
4. Add or update tests in `tests/` for every behaviour you change.
5. Run the tests: `composer test` (or `vendor/bin/phpunit`). All tests must
   pass.
6. Update `README.md` and `CHANGELOG.md` if your change affects behaviour,
   usage, or the public API.
7. Open a pull request against `main` with a clear description of what
   changed and why.

## Ground rules

- **Framework-free:** do not add a dependency on Laravel, Symfony, or any
  other framework. The only runtime requirement is PHP 8.2+.
- **No new dependencies** without discussing them in an issue first.
- **No echoing, headers, or `exit`:** helpers return data; the caller
  decides how to send it.
- **Tests are required:** untested code is not merged.
- **Keep the envelope stable:** the success and error shapes in the README
  are the public contract. Do not change them in a patch release.

## Reporting bugs

Open an issue with:

- the PHP version and the library version you are using,
- a short code sample that reproduces the problem,
- what you expected, and what actually happened.

## Code of conduct

Be respectful and constructive. This project is maintained by a small team;
reviews may take a few days.
