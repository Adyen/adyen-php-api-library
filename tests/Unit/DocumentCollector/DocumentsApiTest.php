<?php

namespace Adyen\Tests\Unit\DocumentCollector;

use Adyen\Exception\AdyenException;
use Adyen\Model\DocumentCollector\DocumentContext;
use Adyen\Model\DocumentCollector\DocumentUploadResponse;
use Adyen\RequestOptions;
use Adyen\Service\DocumentCollector\DocumentsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;
use InvalidArgumentException;
use Psr\Http\Message\RequestInterface;
use SplFileObject;

class DocumentsApiTest extends BaseTest
{
    private const INVOICE = 'tests/Resources/DocumentCollector/test-invoice.pdf';

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->uploadCrossBorderInvoice(DocumentContext::PA_CB_INVOICE, $this->invoice(), 'TestMerchant');

        self::assertSame('POST', $container[0]['request']->getMethod());
        self::assertSame(
            'https://document-collector-test.adyen.com/v1/crossBorderInvoices',
            (string) $container[0]['request']->getUri()
        );
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DocumentsApi($this->createLiveConfiguration(), $client);

        $service->uploadCrossBorderInvoice(DocumentContext::PA_CB_INVOICE, $this->invoice(), 'TestMerchant');

        self::assertSame('POST', $container[0]['request']->getMethod());
        self::assertSame(
            'https://document-collector-live.adyen.com/v1/crossBorderInvoices',
            (string) $container[0]['request']->getUri()
        );
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->uploadCrossBorderInvoice(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant'
        );

        self::assertSame('MockAPIKey', $container[0]['request']->getHeaderLine('x-api-key'));
        self::assertSame('application/json', $container[0]['request']->getHeaderLine('Accept'));
        $this->assertMultipartInvoice($container[0]['request']);
        $this->assertUploadResponse($response);
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->uploadCrossBorderInvoice(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant'
        );

        self::assertInstanceOf(DocumentUploadResponse::class, $response);
        self::assertSame(DocumentContext::PA_CB_INVOICE, $response['context']);
        self::assertSame('test-invoice.pdf', $response['fileName']);
        self::assertSame('TestMerchant', $response['merchantAccount']);
        self::assertSame('8816080397613514', $response['pspReference']);
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $response = $service->uploadCrossBorderInvoice(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant'
        )->toArray();

        self::assertIsArray($response);
        self::assertSame(DocumentContext::PA_CB_INVOICE, $response['context']);
        self::assertSame('test-invoice.pdf', $response['fileName']);
        self::assertSame('TestMerchant', $response['merchantAccount']);
        self::assertSame('8816080397613514', $response['pspReference']);
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        [$response, $status, $headers] = $service->uploadCrossBorderInvoiceWithHttpInfo(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant'
        );

        $this->assertUploadResponse($response);
        self::assertSame($httpStatus, $status);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->uploadCrossBorderInvoiceAsync(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $this->assertUploadResponse($promise->wait());
        $this->assertMultipartInvoice($container[0]['request']);
    }

    /**
     * @dataProvider successUploadCrossBorderInvoiceProvider
     */
    public function testUploadCrossBorderInvoiceAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $promise = $service->uploadCrossBorderInvoiceAsyncWithHttpInfo(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $status, $headers] = $promise->wait();
        $this->assertUploadResponse($response);
        self::assertSame($httpStatus, $status);
        self::assertEmpty($headers);
    }

    public function testUploadCrossBorderInvoiceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/DocumentCollector/forbidden.json', 403);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->uploadCrossBorderInvoice(DocumentContext::PA_CB_INVOICE, $this->invoice(), 'TestMerchant');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUploadCrossBorderInvoiceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/DocumentCollector/forbidden.json', 403);
        $service = new DocumentsApi($this->createConfiguration(), $client);

        try {
            $service->uploadCrossBorderInvoiceAsync(
                DocumentContext::PA_CB_INVOICE,
                $this->invoice(),
                'TestMerchant'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUploadCrossBorderInvoiceForwardsIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/DocumentCollector/upload-response.json',
            201,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->uploadCrossBorderInvoice(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant',
            new RequestOptions(['idempotencyKey' => 'doc-upload-key'])
        );

        self::assertCount(1, $container);
        self::assertSame(['doc-upload-key'], $container[0]['request']->getHeader('Idempotency-Key'));
        $this->assertMultipartInvoice($container[0]['request']);
    }

    public function testUploadCrossBorderInvoiceAsyncForwardsIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/DocumentCollector/upload-response.json',
            201,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->uploadCrossBorderInvoiceAsync(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            'TestMerchant',
            new RequestOptions(['idempotencyKey' => 'doc-upload-key-async'])
        )->wait();

        self::assertCount(1, $container);
        self::assertSame(['doc-upload-key-async'], $container[0]['request']->getHeader('Idempotency-Key'));
        $this->assertMultipartInvoice($container[0]['request']);
    }

    public function testUploadCrossBorderInvoiceWithoutRequestOptionsSendsNoIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/DocumentCollector/upload-response.json',
            201,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->uploadCrossBorderInvoice(DocumentContext::PA_CB_INVOICE, $this->invoice(), 'TestMerchant');

        self::assertCount(1, $container);
        self::assertFalse($container[0]['request']->hasHeader('Idempotency-Key'));
    }

    /**
     * @dataProvider invalidMerchantAccountProvider
     */
    public function testUploadCrossBorderInvoiceRejectsInvalidMerchantAccount(string $merchantAccount): void
    {
        $service = new DocumentsApi($this->createConfiguration(), $this->createMockSerializerClient(null, 201));

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('merchantAccount');
        $service->uploadCrossBorderInvoice(DocumentContext::PA_CB_INVOICE, $this->invoice(), $merchantAccount);
    }

    /**
     * @dataProvider validMerchantAccountProvider
     */
    public function testUploadCrossBorderInvoiceAcceptsMerchantAccountLengthLimits(string $merchantAccount): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/DocumentCollector/upload-response.json',
            201,
            $container
        );
        $service = new DocumentsApi($this->createConfiguration(), $client);

        $service->uploadCrossBorderInvoice(
            DocumentContext::PA_CB_INVOICE,
            $this->invoice(),
            $merchantAccount
        );

        $this->assertMultipartInvoice($container[0]['request'], $merchantAccount);
    }

    public function testUploadCrossBorderInvoicePreservesSymlinkBasename(): void
    {
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'adyen-doc-collector-' . bin2hex(random_bytes(8));
        mkdir($tempDir, 0700, true);
        $symlinkPath = $tempDir . DIRECTORY_SEPARATOR . '8816080397613514.pdf';

        try {
            if (!@symlink(realpath(self::INVOICE), $symlinkPath)) {
                self::markTestSkipped('Symlinks are not supported in this environment.');
            }

            $container = [];
            $client = $this->createMockSerializerClient(
                'tests/Resources/DocumentCollector/upload-response.json',
                201,
                $container
            );
            $service = new DocumentsApi($this->createConfiguration(), $client);

            $service->uploadCrossBorderInvoice(
                DocumentContext::PA_CB_INVOICE,
                new SplFileObject($symlinkPath, 'rb'),
                'TestMerchant'
            );

            $this->assertMultipartInvoice(
                $container[0]['request'],
                'TestMerchant',
                '8816080397613514.pdf'
            );
        } finally {
            if (is_link($symlinkPath) || file_exists($symlinkPath)) {
                unlink($symlinkPath);
            }
            if (is_dir($tempDir)) {
                rmdir($tempDir);
            }
        }
    }

    public static function successUploadCrossBorderInvoiceProvider(): array
    {
        return [['tests/Resources/DocumentCollector/upload-response.json', 201]];
    }

    public static function invalidMerchantAccountProvider(): array
    {
        return [
            'empty' => [''],
            'too long' => [str_repeat('a', 256)],
            'invalid characters' => ['Test-Merchant'],
        ];
    }

    public static function validMerchantAccountProvider(): array
    {
        return [
            'minimum length' => ['A'],
            'maximum length' => [str_repeat('a', 255)],
        ];
    }

    private function invoice(): SplFileObject
    {
        return new SplFileObject(self::INVOICE, 'rb');
    }

    private function assertUploadResponse(?DocumentUploadResponse $response): void
    {
        self::assertInstanceOf(DocumentUploadResponse::class, $response);
        self::assertSame(DocumentContext::PA_CB_INVOICE, $response->getContext());
        self::assertSame('test-invoice.pdf', $response->getFileName());
        self::assertSame('TestMerchant', $response->getMerchantAccount());
        self::assertSame('8816080397613514', $response->getPspReference());
    }

    private function assertMultipartInvoice(
        RequestInterface $request,
        string $merchantAccount = 'TestMerchant',
        string $expectedFilename = 'test-invoice.pdf'
    ): void {
        self::assertSame(1, preg_match(
            '/^multipart\/form-data; boundary=(.+)$/',
            $request->getHeaderLine('Content-Type'),
            $matches
        ));
        $parts = array_slice(explode('--' . $matches[1], (string) $request->getBody()), 1, -1);
        self::assertCount(3, $parts);
        $fields = [];
        foreach ($parts as $part) {
            [$headers, $contents] = explode("\r\n\r\n", substr($part, 2, -2), 2);
            self::assertSame(1, preg_match('/name="([^"]+)"/', $headers, $name));
            self::assertArrayNotHasKey($name[1], $fields);
            $fields[$name[1]] = $contents;
            if ($name[1] === 'file') {
                self::assertStringContainsString('filename="' . $expectedFilename . '"', $headers);
                self::assertStringContainsString('Content-Type: application/pdf', $headers);
            }
        }
        self::assertSame(DocumentContext::PA_CB_INVOICE, $fields['context']);
        self::assertSame($merchantAccount, $fields['merchantAccount']);
        self::assertSame(file_get_contents(self::INVOICE), $fields['file']);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        $error = $exception->getError();
        self::assertNotNull($error);
        self::assertSame('010', $error->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $error->getType());
        self::assertSame('Forbidden', $error->getTitle());
        self::assertSame('Insufficient permissions', $error->getDetail());
        self::assertSame('TEST_REQUEST_ID', $error->getRequestId());
    }
}
