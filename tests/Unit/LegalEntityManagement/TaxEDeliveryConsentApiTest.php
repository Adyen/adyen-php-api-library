<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\CheckTaxElectronicDeliveryConsentResponse;
use Adyen\Model\LegalEntityManagement\SetTaxElectronicDeliveryConsentRequest;
use Adyen\Service\LegalEntityManagement\TaxEDeliveryConsentApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TaxEDeliveryConsentApiTest extends BaseTest
{
    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $service->checkStatusOfConsentForElectronicDeliveryOfTaxForms('LE123');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/checkTaxElectronicDeliveryConsent',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TaxEDeliveryConsentApi($this->createLiveConfiguration(), $client);

        $service->checkStatusOfConsentForElectronicDeliveryOfTaxForms('LE123');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/checkTaxElectronicDeliveryConsent',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsSuccess(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $response = $service->checkStatusOfConsentForElectronicDeliveryOfTaxForms('LE123');
        $this->assertCheckTaxElectronicDeliveryConsentResponse($response);
        $this->assertCheckTaxElectronicDeliveryConsentArray($response);
    }

    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $response = $service->checkStatusOfConsentForElectronicDeliveryOfTaxForms('LE123');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCheckTaxElectronicDeliveryConsentArray($resultArray);
    }

    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->checkStatusOfConsentForElectronicDeliveryOfTaxFormsWithHttpInfo(
            'LE123'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCheckTaxElectronicDeliveryConsentResponse($response);
    }

    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $promise = $service->checkStatusOfConsentForElectronicDeliveryOfTaxFormsAsync('LE123');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCheckTaxElectronicDeliveryConsentResponse($response);
    }

    /**
     * @dataProvider successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider
     */
    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $promise = $service->checkStatusOfConsentForElectronicDeliveryOfTaxFormsAsyncWithHttpInfo('LE123');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCheckTaxElectronicDeliveryConsentResponse($response);
    }

    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        try {
            $service->checkStatusOfConsentForElectronicDeliveryOfTaxForms('LE123');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCheckStatusOfConsentForElectronicDeliveryOfTaxFormsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        try {
            $service->checkStatusOfConsentForElectronicDeliveryOfTaxFormsAsync('LE123')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCheckStatusOfConsentForElectronicDeliveryOfTaxFormsProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/tax-consent-success.json', 200],
        ];
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $service->setConsentStatusForElectronicDeliveryOfTaxForms(
            'LE123',
            new SetTaxElectronicDeliveryConsentRequest($this->setConsentStatusRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/setTaxElectronicDeliveryConsent',
            (string) $request->getUri()
        );
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TaxEDeliveryConsentApi($this->createLiveConfiguration(), $client);

        $service->setConsentStatusForElectronicDeliveryOfTaxForms(
            'LE123',
            new SetTaxElectronicDeliveryConsentRequest($this->setConsentStatusRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/setTaxElectronicDeliveryConsent',
            (string) $request->getUri()
        );
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $request = (new SetTaxElectronicDeliveryConsentRequest())
            ->setUS1099k(true);

        $service->setConsentStatusForElectronicDeliveryOfTaxForms('LE123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->setConsentStatusExpectedRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        $params = $this->setConsentStatusRequestData();
        $service->setConsentStatusForElectronicDeliveryOfTaxForms(
            'LE123',
            new SetTaxElectronicDeliveryConsentRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->setConsentStatusExpectedRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->setConsentStatusForElectronicDeliveryOfTaxFormsWithHttpInfo(
            'LE123',
            new SetTaxElectronicDeliveryConsentRequest($this->setConsentStatusRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        try {
            $service->setConsentStatusForElectronicDeliveryOfTaxForms(
                'LE123',
                new SetTaxElectronicDeliveryConsentRequest($this->setConsentStatusRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testSetConsentStatusForElectronicDeliveryOfTaxFormsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TaxEDeliveryConsentApi($this->createConfiguration(), $client);

        try {
            $service->setConsentStatusForElectronicDeliveryOfTaxFormsAsync(
                'LE123',
                new SetTaxElectronicDeliveryConsentRequest($this->setConsentStatusRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function setConsentStatusRequestData(): array
    {
        return [
            'uS1099k' => true,
        ];
    }

    private function setConsentStatusExpectedRequestData(): array
    {
        return [
            'US1099k' => true,
        ];
    }

    private function assertCheckTaxElectronicDeliveryConsentResponse(
        CheckTaxElectronicDeliveryConsentResponse $response
    ): void {
        self::assertInstanceOf(CheckTaxElectronicDeliveryConsentResponse::class, $response);
        self::assertSame(true, $response->getUS1099k());
    }

    private function assertCheckTaxElectronicDeliveryConsentArray(
        array|CheckTaxElectronicDeliveryConsentResponse $response
    ): void {
        self::assertSame(true, $response['uS1099k']);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }
}
