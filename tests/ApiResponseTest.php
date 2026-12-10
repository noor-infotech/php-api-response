<?php

declare(strict_types=1);

namespace NoorInfotech\ApiResponse\Tests;

use InvalidArgumentException;
use NoorInfotech\ApiResponse\ApiResponse;
use NoorInfotech\ApiResponse\Response;
use PHPUnit\Framework\TestCase;

final class ApiResponseTest extends TestCase
{
    // --- success() ---------------------------------------------------------

    public function testSuccessReturnsStatusAndEnvelope(): void
    {
        $response = ApiResponse::success(['id' => 1, 'name' => 'Asha']);

        $this->assertSame(200, $response['status']);
        $this->assertSame(true, $response['body']['success']);
        $this->assertSame(['id' => 1, 'name' => 'Asha'], $response['body']['data']);
        $this->assertSame('OK', $response['body']['message']);
        $this->assertArrayNotHasKey('meta', $response['body']);
    }

    public function testSuccessDefaultsToNullDataAndOkMessage(): void
    {
        $response = ApiResponse::success();

        $this->assertSame(200, $response['status']);
        $this->assertNull($response['body']['data']);
        $this->assertSame('OK', $response['body']['message']);
    }

    public function testSuccessAcceptsCustomMessageStatusAndMeta(): void
    {
        $response = ApiResponse::success(['a' => 1], 'Fetched', 200, ['count' => 1]);

        $this->assertSame('Fetched', $response['body']['message']);
        $this->assertSame(['count' => 1], $response['body']['meta']);
    }

    public function testSuccessAcceptsOtherValidStatusCodes(): void
    {
        $this->assertSame(202, ApiResponse::success(null, 'Accepted', 202)['status']);
        $this->assertSame(299, ApiResponse::success(null, 'OK', 299)['status']);
    }

    // --- created() / noContent() -------------------------------------------

    public function testCreatedReturns201(): void
    {
        $response = ApiResponse::created(['id' => 7]);

        $this->assertSame(201, $response['status']);
        $this->assertTrue($response['body']['success']);
        $this->assertSame(['id' => 7], $response['body']['data']);
        $this->assertSame('Created', $response['body']['message']);
    }

    public function testCreatedAcceptsCustomMessage(): void
    {
        $response = ApiResponse::created(null, 'Student enrolled');

        $this->assertSame(201, $response['status']);
        $this->assertSame('Student enrolled', $response['body']['message']);
    }

    public function testNoContentReturns204WithEmptyBody(): void
    {
        $response = ApiResponse::noContent();

        $this->assertSame(204, $response['status']);
        $this->assertSame([], $response['body']);
    }

    // --- error() and the named error helpers --------------------------------

    public function testErrorReturnsStatusAndErrorEnvelope(): void
    {
        $response = ApiResponse::error('Something went wrong', 400, 'bad_request');

        $this->assertSame(400, $response['status']);
        $this->assertSame(false, $response['body']['success']);
        $this->assertSame('bad_request', $response['body']['error']['code']);
        $this->assertSame('Something went wrong', $response['body']['error']['message']);
        $this->assertArrayNotHasKey('details', $response['body']['error']);
    }

    public function testErrorDefaultsTo400AndGenericCode(): void
    {
        $response = ApiResponse::error('Bad input');

        $this->assertSame(400, $response['status']);
        $this->assertSame('error', $response['body']['error']['code']);
    }

    public function testErrorIncludesDetailsWhenGiven(): void
    {
        $response = ApiResponse::error('Failed', 400, 'failed', ['field' => 'email']);

        $this->assertSame(['field' => 'email'], $response['body']['error']['details']);
    }

    public function testNotFoundReturns404(): void
    {
        $response = ApiResponse::notFound();

        $this->assertSame(404, $response['status']);
        $this->assertFalse($response['body']['success']);
        $this->assertSame('not_found', $response['body']['error']['code']);
        $this->assertSame('Not found', $response['body']['error']['message']);
    }

    public function testNotFoundAcceptsCustomMessage(): void
    {
        $response = ApiResponse::notFound('Student not found');

        $this->assertSame('Student not found', $response['body']['error']['message']);
    }

    public function testUnauthorizedReturns401(): void
    {
        $response = ApiResponse::unauthorized();

        $this->assertSame(401, $response['status']);
        $this->assertSame('unauthorized', $response['body']['error']['code']);
    }

    public function testForbiddenReturns403(): void
    {
        $response = ApiResponse::forbidden();

        $this->assertSame(403, $response['status']);
        $this->assertSame('forbidden', $response['body']['error']['code']);
    }

    public function testServerErrorReturns500(): void
    {
        $response = ApiResponse::serverError();

        $this->assertSame(500, $response['status']);
        $this->assertSame('internal_server_error', $response['body']['error']['code']);
        $this->assertSame('Internal server error', $response['body']['error']['message']);
    }

    // --- validationError() --------------------------------------------------

    public function testValidationErrorReturns422WithFieldErrors(): void
    {
        $errors = ['email' => ['Email is required.'], 'name' => ['Name is too short.']];

        $response = ApiResponse::validationError($errors);

        $this->assertSame(422, $response['status']);
        $this->assertFalse($response['body']['success']);
        $this->assertSame('validation_failed', $response['body']['error']['code']);
        $this->assertSame('Validation failed', $response['body']['error']['message']);
        $this->assertSame($errors, $response['body']['error']['details']);
    }

    public function testValidationErrorAcceptsCustomMessage(): void
    {
        $response = ApiResponse::validationError(['email' => ['Invalid.']], 'Please fix the form');

        $this->assertSame('Please fix the form', $response['body']['error']['message']);
    }

    public function testValidationErrorRejectsEmptyErrors(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('non-empty');

        ApiResponse::validationError([]);
    }

    // --- paginated() --------------------------------------------------------

    public function testPaginatedReturnsItemsAndMeta(): void
    {
        $items = [['id' => 1], ['id' => 2]];

        $response = ApiResponse::paginated($items, 57, 2, 10);

        $this->assertSame(200, $response['status']);
        $this->assertTrue($response['body']['success']);
        $this->assertSame($items, $response['body']['data']);
        $this->assertSame([
            'total' => 57,
            'page' => 2,
            'per_page' => 10,
            'last_page' => 6,
            'has_more' => true,
        ], $response['body']['meta']);
    }

    public function testPaginatedHasMoreIsFalseOnLastPage(): void
    {
        $response = ApiResponse::paginated([], 20, 2, 10);

        $this->assertSame(2, $response['body']['meta']['last_page']);
        $this->assertFalse($response['body']['meta']['has_more']);
    }

    public function testPaginatedWithZeroTotalHasLastPageZeroAndNoMorePages(): void
    {
        $response = ApiResponse::paginated([], 0, 1, 10);

        $this->assertSame(0, $response['body']['meta']['total']);
        $this->assertSame(0, $response['body']['meta']['last_page']);
        $this->assertFalse($response['body']['meta']['has_more']);
    }

    public function testPaginatedRoundsLastPageUp(): void
    {
        $response = ApiResponse::paginated([], 21, 1, 10);

        $this->assertSame(3, $response['body']['meta']['last_page']);
    }

    public function testPaginatedRejectsPageBelowOne(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ApiResponse::paginated([], 10, 0, 10);
    }

    public function testPaginatedRejectsPerPageBelowOne(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ApiResponse::paginated([], 10, 1, 0);
    }

    public function testPaginatedRejectsNegativeTotal(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ApiResponse::paginated([], -1, 1, 10);
    }

    // --- status code validation ---------------------------------------------

    public function testSuccessRejectsStatusBelow100(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ApiResponse::success(null, 'OK', 99);
    }

    public function testSuccessRejectsStatusAbove599(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ApiResponse::success(null, 'OK', 600);
    }

    public function testErrorRejectsInvalidStatus(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ApiResponse::error('Bad', 700);
    }

    // --- nothing is echoed ---------------------------------------------------

    public function testHelpersEchoNothing(): void
    {
        ob_start();
        ApiResponse::success(['id' => 1]);
        ApiResponse::error('Nope');
        ApiResponse::paginated([['id' => 1]], 1, 1, 10);
        $output = ob_get_clean();

        $this->assertSame('', $output);
    }

    // --- Response value object ------------------------------------------------

    public function testResponseToArrayMatchesHelperShape(): void
    {
        $response = new Response(200, ['success' => true, 'data' => 1, 'message' => 'OK']);

        $this->assertSame(200, $response->getStatus());
        $this->assertSame(['success' => true, 'data' => 1, 'message' => 'OK'], $response->getBody());
        $this->assertSame(
            ['status' => 200, 'body' => ['success' => true, 'data' => 1, 'message' => 'OK']],
            $response->toArray()
        );
    }

    public function testResponseToJsonEncodesBody(): void
    {
        $response = new Response(200, ['success' => true, 'data' => ['id' => 1], 'message' => 'OK']);

        $this->assertSame('{"success":true,"data":{"id":1},"message":"OK"}', $response->toJson());
    }

    public function testResponseRejectsInvalidStatus(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Response(99, []);
    }

    public function testSuccessEnvelopeEncodesToExpectedJson(): void
    {
        $response = ApiResponse::success(['id' => 1], 'OK');
        $json = (new Response($response['status'], $response['body']))->toJson();

        $this->assertSame('{"success":true,"data":{"id":1},"message":"OK"}', $json);
    }
}
