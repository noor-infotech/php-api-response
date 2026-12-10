# Security Policy

## Supported versions

| Version | Supported          |
| ------- | ------------------ |
| 0.1.x   | :white_check_mark: |

Only the latest release is supported. Older versions may not receive fixes.

## Reporting a vulnerability

If you find a security issue, **do not open a public issue**. Email us
privately instead:

- **info@noorinfotech.co.in**

Please include:

- a description of the issue,
- steps to reproduce it,
- the PHP version and library version affected.

We will acknowledge your report, investigate, and fix the issue in a new
release. If the issue is confirmed, we will credit you in the release notes
unless you ask not to be named.

## Scope

This library builds response arrays. It does not handle authentication,
authorisation, database access, or user input, and it never sends headers
or output itself. Reports about how a *calling* application uses the
library (for example, an application leaking data through its own error
messages) are out of scope unless the library itself is at fault.
