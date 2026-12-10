<?php

declare(strict_types=1);

namespace NoorInfotech\ApiResponse;

/**
 * A small immutable value object holding one API response.
 *
 * It carries the HTTP status code and the response envelope (the array
 * that becomes the JSON body). It never echoes anything and never sends
 * headers — the caller decides how the response is sent.
 */
final class Response
{
    /**
     * @param int   $status HTTP status code (100-599).
     * @param array $body   Response envelope (see ApiResponse for the shapes).
     */
    public function __construct(
        public readonly int $status,
        public readonly array $body,
    ) {
        if ($status < 100 || $status > 599) {
            throw new \InvalidArgumentException(
                "Invalid HTTP status code {$status}: expected a value between 100 and 599."
            );
        }
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getBody(): array
    {
        return $this->body;
    }

    /**
     * Return the response as a plain array: ['status' => int, 'body' => array].
     *
     * This is exactly what ApiResponse::success() and friends return.
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'body' => $this->body,
        ];
    }

    /**
     * Encode the envelope body as JSON.
     *
     * @throws \JsonException when the body cannot be encoded.
     */
    public function toJson(int $flags = \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE): string
    {
        return json_encode($this->body, \JSON_THROW_ON_ERROR | $flags);
    }
}
