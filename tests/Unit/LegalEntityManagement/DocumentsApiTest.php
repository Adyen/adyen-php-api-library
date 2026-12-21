<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\Attachment;
use Adyen\Model\LegalEntityManagement\Document;
use Adyen\RequestOptions;
use Adyen\Service\LegalEntityManagement\DocumentsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class DocumentsApiTest extends BaseTest
{
    public function testDeleteDocumentSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->deleteDocument('DO123');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/documents/DO123',
            (string) $request->getUri()
        );
    }

    public function testDeleteDocumentSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DocumentsApi($this->createLiveConfiguration(), $client);

        $service->deleteDocument('DO123');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/documents/DO123',
            (string) $request->getUri()
        );
    }

    public function testDeleteDocumentSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteDocumentWithHttpInfo('DO123');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteDocumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->deleteDocument('DO123');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteDocumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->deleteDocumentAsync('DO123')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetDocumentProvider
     */
    public function testGetDocumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->getDocument('DO123', true);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/documents/DO123?skipContent=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetDocumentProvider
     */
    public function testGetDocumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createLiveConfiguration(), $client);

        $service->getDocument('DO123', true);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/documents/DO123?skipContent=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetDocumentProvider
     */
    public function testGetDocumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->getDocument('DO123', true);
        $this->assertDocumentResponse($response);
        $this->assertDocumentArray($response);
    }

    /**
     * @dataProvider successGetDocumentProvider
     */
    public function testGetDocumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->getDocument('DO123', true);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDocumentArray($resultArray);
    }

    /**
     * @dataProvider successGetDocumentProvider
     */
    public function testGetDocumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getDocumentWithHttpInfo('DO123', true);

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successGetDocumentProvider
     */
    public function testGetDocumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->getDocumentAsync('DO123', true);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDocumentResponse($response);
    }

    public function testGetDocumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->getDocument('DO123', true);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetDocumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->getDocumentAsync('DO123', true)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetDocumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/document-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->updateDocument('DO123', new Document($this->updateDocumentRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/documents/DO123',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createLiveConfiguration(), $client);

        $service->updateDocument('DO123', new Document($this->updateDocumentRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/documents/DO123',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $attachment = (new Attachment())
            ->setContent('dGVzdA==')
            ->setFilename('passport.pdf')
            ->setContentType('application/pdf');

        $request = (new Document())
            ->setType(Document::TYPE_PASSPORT)
            ->setAttachments([$attachment]);

        $response = $service->updateDocument('DO123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateDocumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $params = $this->updateDocumentRequestData();
        $response = $service->updateDocument('DO123', new Document($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateDocumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDocumentArray($response);
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->updateDocument('DO123', new Document($this->updateDocumentRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDocumentArray($resultArray);
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateDocumentWithHttpInfo(
            'DO123',
            new Document($this->updateDocumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->updateDocumentAsync('DO123', new Document($this->updateDocumentRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successUpdateDocumentProvider
     */
    public function testUpdateDocumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->updateDocumentAsyncWithHttpInfo(
            'DO123',
            new Document($this->updateDocumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDocumentResponse($response);
    }

    public function testUpdateDocumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->updateDocument('DO123', new Document($this->updateDocumentRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateDocumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->updateDocumentAsync('DO123', new Document($this->updateDocumentRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateDocumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/document-success.json', 200],
        ];
    }

    private function updateDocumentRequestData(): array
    {
        return [
            'type' => 'passport',
            'attachments' => [
                [
                    'content' => 'dGVzdA==',
                    'filename' => 'passport.pdf',
                    'contentType' => 'application/pdf',
                ],
            ],
        ];
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->uploadDocumentForVerificationChecks(
            new Document($this->uploadDocumentForVerificationChecksRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/documents',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createLiveConfiguration(), $client);

        $service->uploadDocumentForVerificationChecks(
            new Document($this->uploadDocumentForVerificationChecksRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/documents',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $attachment = (new Attachment())
            ->setContent('dGVzdA==')
            ->setFilename('passport.pdf')
            ->setContentType('application/pdf');

        $request = (new Document())
            ->setType(Document::TYPE_PASSPORT)
            ->setAttachments([$attachment]);

        $options = new RequestOptions(['requestedVerificationCodeHeader' => '123456']);
        $response = $service->uploadDocumentForVerificationChecks($request, $options);

        self::assertSame('123456', $container[0]['request']->getHeaderLine('x-requested-verification-code'));
        self::assertSame('MockAPIKey', $container[0]['request']->getHeaderLine('x-api-key'));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->uploadDocumentForVerificationChecksRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $params = $this->uploadDocumentForVerificationChecksRequestData();
        $response = $service->uploadDocumentForVerificationChecks(new Document($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->uploadDocumentForVerificationChecksRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDocumentArray($response);
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->uploadDocumentForVerificationChecks(
            new Document($this->uploadDocumentForVerificationChecksRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDocumentArray($resultArray);
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->uploadDocumentForVerificationChecksWithHttpInfo(
            new Document($this->uploadDocumentForVerificationChecksRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->uploadDocumentForVerificationChecksAsync(
            new Document($this->uploadDocumentForVerificationChecksRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDocumentResponse($response);
    }

    /**
     * @dataProvider successUploadDocumentForVerificationChecksProvider
     */
    public function testUploadDocumentForVerificationChecksAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->uploadDocumentForVerificationChecksAsyncWithHttpInfo(
            new Document($this->uploadDocumentForVerificationChecksRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDocumentResponse($response);
    }

    public function testUploadDocumentForVerificationChecksOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->uploadDocumentForVerificationChecks(
                new Document($this->uploadDocumentForVerificationChecksRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUploadDocumentForVerificationChecksAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->uploadDocumentForVerificationChecksAsync(
                new Document($this->uploadDocumentForVerificationChecksRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUploadDocumentForVerificationChecksProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/document-success.json', 200],
        ];
    }

    private function uploadDocumentForVerificationChecksRequestData(): array
    {
        return [
            'type' => 'passport',
            'attachments' => [
                [
                    'content' => 'dGVzdA==',
                    'filename' => 'passport.pdf',
                    'contentType' => 'application/pdf',
                ],
            ],
        ];
    }

    private function assertDocumentResponse(Document $response): void
    {
        self::assertInstanceOf(Document::class, $response);
        self::assertSame('DO00000000000000000000001', $response->getId());
        self::assertSame(Document::TYPE_PASSPORT, $response->getType());
        self::assertSame('Identity document', $response->getDescription());
        $attachments = $response->getAttachments();
        self::assertCount(1, $attachments);
        $attachment = $attachments[0];
        self::assertInstanceOf(Attachment::class, $attachment);
        self::assertSame('dGVzdA==', $attachment->getContent());
        self::assertSame('passport.pdf', $attachment->getFilename());
        self::assertSame('application/pdf', $attachment->getContentType());
    }

    private function assertDocumentArray(array|Document $response): void
    {
        self::assertSame('DO00000000000000000000001', $response['id']);
        self::assertSame(Document::TYPE_PASSPORT, $response['type']);
        self::assertSame('Identity document', $response['description']);
        $attachments = $response['attachments'];
        self::assertCount(1, $attachments);
        $attachment = $attachments[0];
        self::assertSame('dGVzdA==', $attachment['content']);
        self::assertSame('passport.pdf', $attachment['filename']);
        self::assertSame('application/pdf', $attachment['contentType']);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }

    public function testUploadDocumentForVerificationChecksSendsVerificationCodeHeader(): void
    {
        $service = new DocumentsApi($this->createConfiguration());
        $requestOptions = new RequestOptions(['requestedVerificationCodeHeader' => '123456']);

        $request = $service->uploadDocumentForVerificationChecksRequest(
            new Document(),
            requestOptions: $requestOptions
        );

        self::assertSame('123456', $request->getHeaderLine('x-requested-verification-code'));
        self::assertFalse($request->hasHeader('Adyen-Requested-Verification-Code'));
    }
}
