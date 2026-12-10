<?php

declare(strict_types=1);

// Run this example after installing dependencies:
//     composer install
//     php examples/basic-usage.php

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\ApiResponse\ApiResponse;
use NoorInfotech\ApiResponse\Response;

function send(array $response): void
{
    // The library returns ['status' => int, 'body' => array].
    // The caller decides how to send it — here we just print it.
    echo "HTTP {$response['status']}\n";
    echo (new Response($response['status'], $response['body']))->toJson() . "\n\n";
}

// 1. A successful response.
send(ApiResponse::success(['id' => 1, 'name' => 'Asha'], 'Student found'));

// 2. A 201 response after creating something.
send(ApiResponse::created(['id' => 2, 'name' => 'Rahul'], 'Student created'));

// 3. An error response.
send(ApiResponse::notFound('Student not found'));

// 4. A validation error response.
send(ApiResponse::validationError([
    'email' => ['Email is required.'],
    'name' => ['Name is too short.'],
]));

// 5. A paginated response (57 students in total, page 2 of 10 per page).
send(ApiResponse::paginated(
    [['id' => 11], ['id' => 12]],
    total: 57,
    page: 2,
    perPage: 10,
));
