<?php

declare(strict_types=1);

namespace NoorInfotech\ApiResponse;

/**
 * Build consistent JSON API responses.
 *
 * Every helper returns a plain array with two keys:
 *
 *     ['status' => 200, 'body' => [...envelope...]]
 *
 * Nothing is echoed, no headers are sent and nothing exits — the caller
 * decides how to send the response (plain PHP, Laravel, WordPress, ...).
 *
 * Success envelope:
 *
 *     {"success": true, "data": ..., "message": "...", "meta": {...}}
 *
 * The "meta" key is only present when meta data was given.
 *
 * Error envelope:
 *
 *     {"success": false, "error": {"code": "...", "message": "...", "details": ...}}
 *
 * The "details" key is only present when details were given.
 */
final class ApiResponse
{
    /**
     * Build a success response.
     *
     * @param mixed  $data    Payload, or null when there is nothing to return.
     * @param string $message Human-readable message.
     * @param int    $status  HTTP status code (100-599).
     * @param array  $meta    Optional extra data, e.g. pagination information.
     */
    public static function success(mixed $data = null, string $message = 'OK', int $status = 200, array $meta = []): array
    {
        self::assertValidStatus($status);

        $body = [
            'success' => true,
            'data' => $data,
            'message' => $message,
        ];

        if ($meta !== []) {
            $body['meta'] = $meta;
        }

        return (new Response($status, $body))->toArray();
    }

    /**
     * Build a 201 Created response.
     */
    public static function created(mixed $data = null, string $message = 'Created'): array
    {
        return self::success($data, $message, 201);
    }

    /**
     * Build a 204 No Content response.
     *
     * A 204 response has no body, so the envelope is an empty array.
     */
    public static function noContent(): array
    {
        return (new Response(204, []))->toArray();
    }

    /**
     * Build an error response.
     *
     * @param string $message Human-readable message.
     * @param int    $status  HTTP status code (100-599).
     * @param string $code    Machine-readable error code, e.g. "not_found".
     * @param mixed  $details Optional extra detail (field errors, debug data, ...).
     */
    public static function error(string $message, int $status = 400, string $code = 'error', mixed $details = null): array
    {
        self::assertValidStatus($status);

        $error = [
            'code' => $code,
            'message' => $message,
        ];

        if ($details !== null) {
            $error['details'] = $details;
        }

        return (new Response($status, [
            'success' => false,
            'error' => $error,
        ]))->toArray();
    }

    /**
     * Build a 404 Not Found response.
     */
    public static function notFound(string $message = 'Not found'): array
    {
        return self::error($message, 404, 'not_found');
    }

    /**
     * Build a 401 Unauthorized response.
     */
    public static function unauthorized(string $message = 'Unauthorized'): array
    {
        return self::error($message, 401, 'unauthorized');
    }

    /**
     * Build a 403 Forbidden response.
     */
    public static function forbidden(string $message = 'Forbidden'): array
    {
        return self::error($message, 403, 'forbidden');
    }

    /**
     * Build a 422 validation error response.
     *
     * @param array  $errors  Field errors, e.g. ['email' => ['Email is required.']].
     *                        Must not be empty.
     * @param string $message Human-readable message.
     */
    public static function validationError(array $errors, string $message = 'Validation failed'): array
    {
        if ($errors === []) {
            throw new \InvalidArgumentException('Validation errors must be a non-empty array.');
        }

        return self::error($message, 422, 'validation_failed', $errors);
    }

    /**
     * Build a 500 Internal Server Error response.
     */
    public static function serverError(string $message = 'Internal server error'): array
    {
        return self::error($message, 500, 'internal_server_error');
    }

    /**
     * Build a paginated success response.
     *
     * The items are placed in "data" and the pagination information in "meta":
     *
     *     "meta": {"total": 57, "page": 2, "per_page": 10, "last_page": 6, "has_more": true}
     *
     * @param array  $items   The items for the current page.
     * @param int    $total   Total number of items across all pages (>= 0).
     * @param int    $page    Current page number (>= 1).
     * @param int    $perPage Items per page (>= 1).
     * @param string $message Human-readable message.
     */
    public static function paginated(array $items, int $total, int $page, int $perPage, string $message = 'OK'): array
    {
        if ($page < 1) {
            throw new \InvalidArgumentException("Page must be at least 1, got {$page}.");
        }

        if ($perPage < 1) {
            throw new \InvalidArgumentException("Items per page must be at least 1, got {$perPage}.");
        }

        if ($total < 0) {
            throw new \InvalidArgumentException("Total must be at least 0, got {$total}.");
        }

        $lastPage = $total === 0 ? 0 : (int) ceil($total / $perPage);

        return self::success($items, $message, 200, [
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
            'has_more' => $page < $lastPage,
        ]);
    }

    /**
     * @throws \InvalidArgumentException when the status code is out of range.
     */
    private static function assertValidStatus(int $status): void
    {
        if ($status < 100 || $status > 599) {
            throw new \InvalidArgumentException(
                "Invalid HTTP status code {$status}: expected a value between 100 and 599."
            );
        }
    }
}
