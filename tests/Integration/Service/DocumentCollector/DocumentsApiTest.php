<?php

namespace Adyen\Tests\Integration\Service\DocumentCollector;

use Adyen\Exception\AdyenException;
use Adyen\Model\DocumentCollector\DocumentContext;
use Adyen\Model\DocumentCollector\DocumentUploadResponse;
use Adyen\Service\DocumentCollector\DocumentsApi;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use PHPUnit\Framework\AssertionFailedError;
use SplFileObject;
use Throwable;

/**
 * Document Collector DocumentsApi tests.
 */
class DocumentsApiTest extends BaseIntegrationTestCase
{
    private const INVOICE_FIXTURE = __DIR__ . '/../../../Resources/DocumentCollector/test-invoice.pdf';

    /**
     * Verifies uploading a cross-border invoice PDF named {pspReference}.pdf returns the uploaded metadata.
     */
    public function testUploadCrossBorderInvoice(): void
    {
        $merchantAccount = $this->getIntegrationConfig()->getMerchantAccount();
        $pspReference = $this->getIntegrationConfig()->getPspReference();
        $fileName = $pspReference . '.pdf';
        $service = $this->getDocumentsApi();

        $this->withTempPdf($fileName, function (SplFileObject $file) use (
            $service,
            $merchantAccount,
            $pspReference,
            $fileName
        ): void {
            try {
                $response = $service->uploadCrossBorderInvoice(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount,
                    $this->createRequestOptions()
                );
            } catch (Throwable $exception) {
                $this->failWithSanitizedException('DocumentCollector.uploadCrossBorderInvoice', $exception);
                return;
            }

            $this->assertUploadResponse($response, $merchantAccount, $pspReference, $fileName);
        });
    }

    /**
     * Verifies uploadCrossBorderInvoiceWithHttpInfo() returns the response model, HTTP 201 status, and headers.
     */
    public function testUploadCrossBorderInvoiceWithHttpInfoReturnsModelStatusAndHeaders(): void
    {
        $merchantAccount = $this->getIntegrationConfig()->getMerchantAccount();
        $pspReference = $this->getIntegrationConfig()->getPspReference();
        $fileName = $pspReference . '.pdf';
        $service = $this->getDocumentsApi();

        $this->withTempPdf($fileName, function (SplFileObject $file) use (
            $service,
            $merchantAccount,
            $pspReference,
            $fileName
        ): void {
            try {
                $result = $service->uploadCrossBorderInvoiceWithHttpInfo(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount,
                    $this->createRequestOptions()
                );
            } catch (Throwable $exception) {
                $this->failWithSanitizedException(
                    'DocumentCollector.uploadCrossBorderInvoiceWithHttpInfo',
                    $exception
                );
                return;
            }

            $this->assertCount(3, $result);
            [$model, $statusCode, $headers] = $result;

            $this->assertUploadResponse($model, $merchantAccount, $pspReference, $fileName);
            $this->assertSame(201, $statusCode);
            $this->assertIsArray($headers);
            $this->assertNotEmpty($headers);
            foreach ($headers as $headerName => $headerValues) {
                $this->assertIsString($headerName);
                $this->assertIsArray($headerValues);
            }
        });
    }

    /**
     * Verifies asynchronous uploadCrossBorderInvoiceAsync() resolves to a DocumentUploadResponse via wait().
     */
    public function testUploadCrossBorderInvoiceAsyncAwaitedWithWait(): void
    {
        $merchantAccount = $this->getIntegrationConfig()->getMerchantAccount();
        $pspReference = $this->getIntegrationConfig()->getPspReference();
        $fileName = $pspReference . '.pdf';
        $service = $this->getDocumentsApi();

        $this->withTempPdf($fileName, function (SplFileObject $file) use (
            $service,
            $merchantAccount,
            $pspReference,
            $fileName
        ): void {
            try {
                $response = $service->uploadCrossBorderInvoiceAsync(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount,
                    $this->createRequestOptions()
                )->wait();
            } catch (Throwable $exception) {
                $this->failWithSanitizedException('DocumentCollector.uploadCrossBorderInvoiceAsync', $exception);
                return;
            }

            $this->assertUploadResponse($response, $merchantAccount, $pspReference, $fileName);
        });
    }

    /**
     * Verifies uploadCrossBorderInvoiceAsyncWithHttpInfo() resolves to the model, HTTP 201 status, and headers.
     */
    public function testUploadCrossBorderInvoiceAsyncWithHttpInfoReturnsModelStatusAndHeaders(): void
    {
        $merchantAccount = $this->getIntegrationConfig()->getMerchantAccount();
        $pspReference = $this->getIntegrationConfig()->getPspReference();
        $fileName = $pspReference . '.pdf';
        $service = $this->getDocumentsApi();

        $this->withTempPdf($fileName, function (SplFileObject $file) use (
            $service,
            $merchantAccount,
            $pspReference,
            $fileName
        ): void {
            try {
                $result = $service->uploadCrossBorderInvoiceAsyncWithHttpInfo(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount,
                    $this->createRequestOptions()
                )->wait();
            } catch (Throwable $exception) {
                $this->failWithSanitizedException(
                    'DocumentCollector.uploadCrossBorderInvoiceAsyncWithHttpInfo',
                    $exception
                );
                return;
            }

            $this->assertCount(3, $result);
            [$model, $statusCode, $headers] = $result;

            $this->assertUploadResponse($model, $merchantAccount, $pspReference, $fileName);
            $this->assertSame(201, $statusCode);
            $this->assertIsArray($headers);
            $this->assertNotEmpty($headers);
            foreach ($headers as $headerName => $headerValues) {
                $this->assertIsString($headerName);
                $this->assertIsArray($headerValues);
            }
        });
    }

    /**
     * Verifies the API accepts a repeated upload that reuses the same Idempotency-Key.
     */
    public function testRepeatedUploadWithSameIdempotencyKeySucceeds(): void
    {
        $merchantAccount = $this->getIntegrationConfig()->getMerchantAccount();
        $pspReference = $this->getIntegrationConfig()->getPspReference();
        $fileName = $pspReference . '.pdf';
        $service = $this->getDocumentsApi();
        $options = $this->createRequestOptions($this->uniqueIdempotencyKey('doc-collector-idem'));

        $this->withTempPdf($fileName, function (SplFileObject $file) use (
            $service,
            $merchantAccount,
            $pspReference,
            $fileName,
            $options
        ): void {
            try {
                $first = $service->uploadCrossBorderInvoice(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount,
                    $options
                );
                $second = $service->uploadCrossBorderInvoice(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount,
                    $options
                );
            } catch (Throwable $exception) {
                $this->failWithSanitizedException(
                    'DocumentCollector.uploadCrossBorderInvoice[repeated-idempotency-key]',
                    $exception
                );
                return;
            }

            $this->assertUploadResponse($first, $merchantAccount, $pspReference, $fileName);
            $this->assertUploadResponse($second, $merchantAccount, $pspReference, $fileName);
            $this->assertSame($first->getPspReference(), $second->getPspReference());
            $this->assertSame($first->getFileName(), $second->getFileName());
        });
    }

    /**
     * Verifies uploading a PDF whose filename is not {pspReference}.pdf fails with a 422 AdyenException (29_001).
     */
    public function testUploadCrossBorderInvoiceRejectsInvalidFilename(): void
    {
        $merchantAccount = $this->getIntegrationConfig()->getMerchantAccount();
        $service = $this->getDocumentsApi();

        $this->withTempPdf('invalid-filename.pdf', function (SplFileObject $file) use (
            $service,
            $merchantAccount
        ): void {
            try {
                $service->uploadCrossBorderInvoice(
                    DocumentContext::PA_CB_INVOICE,
                    $file,
                    $merchantAccount
                );
                $this->fail('Expected server-side validation failure for non-PSP-reference filename.');
            } catch (AdyenException $exception) {
                $this->assertSame(422, $exception->getStatusCode());
                $apiError = $exception->getError();
                $this->assertNotNull($apiError, 'Expected parsed ApiError on 422 response.');
                $this->assertSame('29_001', $apiError->getErrorCode(), 'Expected the invalid-filename error.');
            } catch (AssertionFailedError $failure) {
                throw $failure;
            } catch (Throwable $exception) {
                $this->failWithSanitizedException(
                    'DocumentCollector.uploadCrossBorderInvoice[invalid-filename]',
                    $exception
                );
            }
        });
    }

    protected function getDocumentsApi(): DocumentsApi
    {
        return new DocumentsApi($this->getCheckoutConfiguration());
    }

    private function withTempPdf(string $fileName, callable $callback): void
    {
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'adyen-it-doc-collector-' . bin2hex(random_bytes(8));
        mkdir($tempDir, 0700, true);
        $filePath = $tempDir . DIRECTORY_SEPARATOR . $fileName;

        try {
            $this->assertTrue(copy(self::INVOICE_FIXTURE, $filePath), 'Expected invoice PDF fixture to be copied.');
            $file = new SplFileObject($filePath, 'rb');
            try {
                $callback($file);
            } finally {
                unset($file);
            }
        } finally {
            if (is_file($filePath)) {
                unlink($filePath);
            }
            if (is_dir($tempDir)) {
                rmdir($tempDir);
            }
        }
    }

    private function assertUploadResponse(
        ?DocumentUploadResponse $response,
        string $expectedMerchantAccount,
        string $expectedPspReference,
        string $expectedFileName
    ): void {
        $this->assertInstanceOf(DocumentUploadResponse::class, $response);
        $this->assertSame(DocumentContext::PA_CB_INVOICE, $response->getContext());
        $this->assertSame($expectedFileName, $response->getFileName());
        $this->assertSame($expectedMerchantAccount, $response->getMerchantAccount());
        $this->assertSame($expectedPspReference, $response->getPspReference());
    }
}
