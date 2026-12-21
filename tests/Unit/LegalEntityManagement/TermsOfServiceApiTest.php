<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\AcceptTermsOfServiceRequest;
use Adyen\Model\LegalEntityManagement\AcceptTermsOfServiceResponse;
use Adyen\Model\LegalEntityManagement\CalculateTermsOfServiceStatusResponse;
use Adyen\Model\LegalEntityManagement\GetAcceptedTermsOfServiceDocumentResponse;
use Adyen\Model\LegalEntityManagement\GetTermsOfServiceAcceptanceInfosResponse;
use Adyen\Model\LegalEntityManagement\GetTermsOfServiceDocumentRequest;
use Adyen\Model\LegalEntityManagement\GetTermsOfServiceDocumentResponse;
use Adyen\Model\LegalEntityManagement\TermsOfServiceAcceptanceInfo;
use Adyen\Service\LegalEntityManagement\TermsOfServiceApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class TermsOfServiceApiTest extends BaseTest
{
    /**
     * @dataProvider newTermsOfServiceTypeProvider
     */
    public function testGetTermsOfServiceDocumentSupportsNewTypes(
        string $requestType,
        string $responseType,
        string $expectedType,
        string $jsonFile
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, 200, $container);
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);
        $request = (new GetTermsOfServiceDocumentRequest())->setType($requestType)->setLanguage('en');

        self::assertContains($expectedType, $request->getTypeAllowableValues());
        self::assertSame($expectedType, $requestType);
        $response = $service->getTermsOfServiceDocument('LE123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode(['type' => $expectedType, 'language' => 'en'], JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(GetTermsOfServiceDocumentResponse::class, $response);
        self::assertContains($expectedType, $response->getTypeAllowableValues());
        self::assertSame($expectedType, $responseType);
        self::assertSame($responseType, $response->getType());
        self::assertSame($expectedType, $response['type']);
        self::assertSame($expectedType, $response->toArray()['type']);
        self::assertSame('dGVzdA==', $response->getDocument());
    }

    public static function newTermsOfServiceTypeProvider(): array
    {
        return [
            'capital cash advance' => [
                GetTermsOfServiceDocumentRequest::TYPE_ADYEN_CAPITAL_CASH_ADVANCE,
                GetTermsOfServiceDocumentResponse::TYPE_ADYEN_CAPITAL_CASH_ADVANCE,
                'adyenCapitalCashAdvance',
                'tests/Resources/LegalEntityManagement/terms-of-service-capital-cash-advance-success.json',
            ],
            'direct debit' => [
                GetTermsOfServiceDocumentRequest::TYPE_DIRECT_DEBIT,
                GetTermsOfServiceDocumentResponse::TYPE_DIRECT_DEBIT,
                'directDebit',
                'tests/Resources/LegalEntityManagement/terms-of-service-direct-debit-success.json',
            ],
        ];
    }
    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $service->acceptTermsOfService(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/termsOfService/termsofservicedocumentid',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createLiveConfiguration(), $client);

        $service->acceptTermsOfService(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/termsOfService/termsofservicedocumentid',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $request = (new AcceptTermsOfServiceRequest())
            ->setAcceptedBy('LE_SIGNER_01')
            ->setIpAddress('192.0.2.1');

        $response = $service->acceptTermsOfService('id', 'termsofservicedocumentid', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->acceptTermsOfServiceRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAcceptTermsOfServiceResponse($response);
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $params = $this->acceptTermsOfServiceRequestData();
        $response = $service->acceptTermsOfService(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->acceptTermsOfServiceRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAcceptTermsOfServiceArray($response);
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->acceptTermsOfService(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAcceptTermsOfServiceArray($resultArray);
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->acceptTermsOfServiceWithHttpInfo(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAcceptTermsOfServiceResponse($response);
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->acceptTermsOfServiceAsync(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAcceptTermsOfServiceResponse($response);
    }

    /**
     * @dataProvider successAcceptTermsOfServiceProvider
     */
    public function testAcceptTermsOfServiceAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->acceptTermsOfServiceAsyncWithHttpInfo(
            'id',
            'termsofservicedocumentid',
            new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAcceptTermsOfServiceResponse($response);
    }

    public function testAcceptTermsOfServiceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->acceptTermsOfService(
                'id',
                'termsofservicedocumentid',
                new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testAcceptTermsOfServiceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->acceptTermsOfServiceAsync(
                'id',
                'termsofservicedocumentid',
                new AcceptTermsOfServiceRequest($this->acceptTermsOfServiceRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successAcceptTermsOfServiceProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/accept-terms-of-service-response-success.json', 200],
        ];
    }

    private function acceptTermsOfServiceRequestData(): array
    {
        return [
            'acceptedBy' => 'LE_SIGNER_01',
            'ipAddress' => '192.0.2.1',
        ];
    }

    /**
     * @dataProvider successGetAcceptedTermsOfServiceDocumentProvider
     */
    public function testGetAcceptedTermsOfServiceDocumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $service->getAcceptedTermsOfServiceDocument('id', 'termsofserviceacceptancereference', 'PDF');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4'
                . '/legalEntities/id/acceptedTermsOfServiceDocument/termsofserviceacceptancereference'
                . '?termsOfServiceDocumentFormat=PDF',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAcceptedTermsOfServiceDocumentProvider
     */
    public function testGetAcceptedTermsOfServiceDocumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createLiveConfiguration(), $client);

        $service->getAcceptedTermsOfServiceDocument('id', 'termsofserviceacceptancereference', 'PDF');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4'
                . '/legalEntities/id/acceptedTermsOfServiceDocument/termsofserviceacceptancereference'
                . '?termsOfServiceDocumentFormat=PDF',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAcceptedTermsOfServiceDocumentProvider
     */
    public function testGetAcceptedTermsOfServiceDocumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getAcceptedTermsOfServiceDocument('id', 'termsofserviceacceptancereference', 'PDF');
        $this->assertGetAcceptedTermsOfServiceDocumentResponse($response);
        $this->assertGetAcceptedTermsOfServiceDocumentArray($response);
    }

    /**
     * @dataProvider successGetAcceptedTermsOfServiceDocumentProvider
     */
    public function testGetAcceptedTermsOfServiceDocumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getAcceptedTermsOfServiceDocument('id', 'termsofserviceacceptancereference', 'PDF');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetAcceptedTermsOfServiceDocumentArray($resultArray);
    }

    /**
     * @dataProvider successGetAcceptedTermsOfServiceDocumentProvider
     */
    public function testGetAcceptedTermsOfServiceDocumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAcceptedTermsOfServiceDocumentWithHttpInfo(
            'id',
            'termsofserviceacceptancereference',
            'PDF'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetAcceptedTermsOfServiceDocumentResponse($response);
    }

    /**
     * @dataProvider successGetAcceptedTermsOfServiceDocumentProvider
     */
    public function testGetAcceptedTermsOfServiceDocumentAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->getAcceptedTermsOfServiceDocumentAsync(
            'id',
            'termsofserviceacceptancereference',
            'PDF'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetAcceptedTermsOfServiceDocumentResponse($response);
    }

    public function testGetAcceptedTermsOfServiceDocumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getAcceptedTermsOfServiceDocument('id', 'termsofserviceacceptancereference', 'PDF');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAcceptedTermsOfServiceDocumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getAcceptedTermsOfServiceDocumentAsync('id', 'termsofserviceacceptancereference', 'PDF')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAcceptedTermsOfServiceDocumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/get-accepted-terms-of-service-document-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $service->getTermsOfServiceDocument(
            'id',
            new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/termsOfService',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createLiveConfiguration(), $client);

        $service->getTermsOfServiceDocument(
            'id',
            new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/termsOfService',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $request = (new GetTermsOfServiceDocumentRequest())
            ->setType(GetTermsOfServiceDocumentRequest::TYPE_ADYEN_ISSUING)
            ->setLanguage('en');

        $response = $service->getTermsOfServiceDocument('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->getTermsOfServiceDocumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGetTermsOfServiceDocumentResponse($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $params = $this->getTermsOfServiceDocumentRequestData();
        $response = $service->getTermsOfServiceDocument('id', new GetTermsOfServiceDocumentRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->getTermsOfServiceDocumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGetTermsOfServiceDocumentArray($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getTermsOfServiceDocument(
            'id',
            new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetTermsOfServiceDocumentArray($resultArray);
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTermsOfServiceDocumentWithHttpInfo(
            'id',
            new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetTermsOfServiceDocumentResponse($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->getTermsOfServiceDocumentAsync(
            'id',
            new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetTermsOfServiceDocumentResponse($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceDocumentProvider
     */
    public function testGetTermsOfServiceDocumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->getTermsOfServiceDocumentAsyncWithHttpInfo(
            'id',
            new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetTermsOfServiceDocumentResponse($response);
    }

    public function testGetTermsOfServiceDocumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getTermsOfServiceDocument(
                'id',
                new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTermsOfServiceDocumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getTermsOfServiceDocumentAsync(
                'id',
                new GetTermsOfServiceDocumentRequest($this->getTermsOfServiceDocumentRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTermsOfServiceDocumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/terms-of-service-document-post.json', 200],
        ];
    }

    private function getTermsOfServiceDocumentRequestData(): array
    {
        return [
            'type' => 'adyenIssuing',
            'language' => 'en',
        ];
    }

    /**
     * @dataProvider successGetTermsOfServiceInformationForLegalEntityProvider
     */
    public function testGetTermsOfServiceInformationForLegalEntitySendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $service->getTermsOfServiceInformationForLegalEntity('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/termsOfServiceAcceptanceInfos',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTermsOfServiceInformationForLegalEntityProvider
     */
    public function testGetTermsOfServiceInformationForLegalEntitySendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createLiveConfiguration(), $client);

        $service->getTermsOfServiceInformationForLegalEntity('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/termsOfServiceAcceptanceInfos',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTermsOfServiceInformationForLegalEntityProvider
     */
    public function testGetTermsOfServiceInformationForLegalEntitySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getTermsOfServiceInformationForLegalEntity('id');
        $this->assertGetTermsOfServiceAcceptanceInfosResponse($response);
        $this->assertGetTermsOfServiceAcceptanceInfosArray($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceInformationForLegalEntityProvider
     */
    public function testGetTermsOfServiceInformationForLegalEntitySuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getTermsOfServiceInformationForLegalEntity('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetTermsOfServiceAcceptanceInfosArray($resultArray);
    }

    /**
     * @dataProvider successGetTermsOfServiceInformationForLegalEntityProvider
     */
    public function testGetTermsOfServiceInformationForLegalEntitySuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTermsOfServiceInformationForLegalEntityWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetTermsOfServiceAcceptanceInfosResponse($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceInformationForLegalEntityProvider
     */
    public function testGetTermsOfServiceInformationForLegalEntityAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->getTermsOfServiceInformationForLegalEntityAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetTermsOfServiceAcceptanceInfosResponse($response);
    }

    public function testGetTermsOfServiceInformationForLegalEntityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getTermsOfServiceInformationForLegalEntity('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTermsOfServiceInformationForLegalEntityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getTermsOfServiceInformationForLegalEntityAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTermsOfServiceInformationForLegalEntityProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/get-terms-of-service-acceptance-infos-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTermsOfServiceStatusProvider
     */
    public function testGetTermsOfServiceStatusSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $service->getTermsOfServiceStatus('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/termsOfServiceStatus',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTermsOfServiceStatusProvider
     */
    public function testGetTermsOfServiceStatusSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TermsOfServiceApi($this->createLiveConfiguration(), $client);

        $service->getTermsOfServiceStatus('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/termsOfServiceStatus',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTermsOfServiceStatusProvider
     */
    public function testGetTermsOfServiceStatusSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getTermsOfServiceStatus('id');
        $this->assertCalculateTermsOfServiceStatusResponse($response);
        $this->assertCalculateTermsOfServiceStatusArray($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceStatusProvider
     */
    public function testGetTermsOfServiceStatusSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $response = $service->getTermsOfServiceStatus('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCalculateTermsOfServiceStatusArray($resultArray);
    }

    /**
     * @dataProvider successGetTermsOfServiceStatusProvider
     */
    public function testGetTermsOfServiceStatusSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTermsOfServiceStatusWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCalculateTermsOfServiceStatusResponse($response);
    }

    /**
     * @dataProvider successGetTermsOfServiceStatusProvider
     */
    public function testGetTermsOfServiceStatusAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        $promise = $service->getTermsOfServiceStatusAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCalculateTermsOfServiceStatusResponse($response);
    }

    public function testGetTermsOfServiceStatusOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getTermsOfServiceStatus('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTermsOfServiceStatusAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TermsOfServiceApi($this->createConfiguration(), $client);

        try {
            $service->getTermsOfServiceStatusAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTermsOfServiceStatusProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/calculate-terms-of-service-status-response-success.json', 200],
        ];
    }

    private function assertAcceptTermsOfServiceResponse(AcceptTermsOfServiceResponse $response): void
    {
        self::assertInstanceOf(AcceptTermsOfServiceResponse::class, $response);
        self::assertSame('LE_SIGNER_01', $response->getAcceptedBy());
        self::assertSame('ACCEPTANCE_01', $response->getId());
        self::assertSame('192.0.2.1', $response->getIpAddress());
        self::assertSame('en', $response->getLanguage());
        self::assertSame('TOS_01', $response->getTermsOfServiceDocumentId());
        self::assertSame(AcceptTermsOfServiceResponse::TYPE_ADYEN_ISSUING, $response->getType());
    }

    private function assertAcceptTermsOfServiceArray(array|AcceptTermsOfServiceResponse $response): void
    {
        self::assertSame('LE_SIGNER_01', $response['acceptedBy']);
        self::assertSame('ACCEPTANCE_01', $response['id']);
        self::assertSame('192.0.2.1', $response['ipAddress']);
        self::assertSame('en', $response['language']);
        self::assertSame('TOS_01', $response['termsOfServiceDocumentId']);
        self::assertSame(AcceptTermsOfServiceResponse::TYPE_ADYEN_ISSUING, $response['type']);
    }

    private function assertGetAcceptedTermsOfServiceDocumentResponse(
        GetAcceptedTermsOfServiceDocumentResponse $response
    ): void {
        self::assertInstanceOf(GetAcceptedTermsOfServiceDocumentResponse::class, $response);
        self::assertSame('dGVzdA==', $response->getDocument());
        self::assertSame('TOS_01', $response->getId());
        self::assertSame('ACCEPTANCE_01', $response->getTermsOfServiceAcceptanceReference());
        self::assertSame(
            GetAcceptedTermsOfServiceDocumentResponse::TERMS_OF_SERVICE_DOCUMENT_FORMAT_PDF,
            $response->getTermsOfServiceDocumentFormat()
        );
    }

    private function assertGetAcceptedTermsOfServiceDocumentArray(
        array|GetAcceptedTermsOfServiceDocumentResponse $response
    ): void {
        self::assertSame('dGVzdA==', $response['document']);
        self::assertSame('TOS_01', $response['id']);
        self::assertSame('ACCEPTANCE_01', $response['termsOfServiceAcceptanceReference']);
        self::assertSame(
            GetAcceptedTermsOfServiceDocumentResponse::TERMS_OF_SERVICE_DOCUMENT_FORMAT_PDF,
            $response['termsOfServiceDocumentFormat']
        );
    }

    private function assertGetTermsOfServiceDocumentResponse(GetTermsOfServiceDocumentResponse $response): void
    {
        self::assertInstanceOf(GetTermsOfServiceDocumentResponse::class, $response);
        self::assertSame('YOUR_LEGAL_ENTITY', $response->getId());
        self::assertSame(GetTermsOfServiceDocumentResponse::TYPE_ADYEN_ISSUING, $response->getType());
        self::assertSame('en', $response->getLanguage());
        self::assertSame('JVBERi0xLjQKJcOkw7zDtsOfCjIgMCBv+f/ub0j6JPRX+E3EmC==', $response->getDocument());
        self::assertSame('abc123', $response->getTermsOfServiceDocumentId());
    }

    private function assertGetTermsOfServiceDocumentArray(array|GetTermsOfServiceDocumentResponse $response): void
    {
        self::assertSame('YOUR_LEGAL_ENTITY', $response['id']);
        self::assertSame(GetTermsOfServiceDocumentResponse::TYPE_ADYEN_ISSUING, $response['type']);
        self::assertSame('en', $response['language']);
        self::assertSame('JVBERi0xLjQKJcOkw7zDtsOfCjIgMCBv+f/ub0j6JPRX+E3EmC==', $response['document']);
        self::assertSame('abc123', $response['termsOfServiceDocumentId']);
    }

    private function assertGetTermsOfServiceAcceptanceInfosResponse(
        GetTermsOfServiceAcceptanceInfosResponse $response
    ): void {
        self::assertInstanceOf(GetTermsOfServiceAcceptanceInfosResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(TermsOfServiceAcceptanceInfo::class, $dataItem);
        self::assertSame('LE_SIGNER_01', $dataItem->getAcceptedBy());
        self::assertSame('LE123', $dataItem->getAcceptedFor());
        self::assertSame('ACCEPTANCE_01', $dataItem->getId());
        self::assertSame(TermsOfServiceAcceptanceInfo::TYPE_ADYEN_ISSUING, $dataItem->getType());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getCreatedAt());
        self::assertEquals(new DateTime('2027-01-24T14:59:11+01:00'), $dataItem->getValidTo());
    }

    private function assertGetTermsOfServiceAcceptanceInfosArray(
        array|GetTermsOfServiceAcceptanceInfosResponse $response
    ): void {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('LE_SIGNER_01', $dataItem['acceptedBy']);
        self::assertSame('LE123', $dataItem['acceptedFor']);
        self::assertSame('ACCEPTANCE_01', $dataItem['id']);
        self::assertSame(TermsOfServiceAcceptanceInfo::TYPE_ADYEN_ISSUING, $dataItem['type']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $dataItem['createdAt']);
            self::assertSame('2027-01-24T14:59:11+01:00', $dataItem['validTo']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['createdAt']);
            self::assertEquals(new DateTime('2027-01-24T14:59:11+01:00'), $dataItem['validTo']);
        }
    }

    private function assertCalculateTermsOfServiceStatusResponse(CalculateTermsOfServiceStatusResponse $response): void
    {
        self::assertInstanceOf(CalculateTermsOfServiceStatusResponse::class, $response);
        $termsOfServiceTypes = $response->getTermsOfServiceTypes();
        self::assertCount(2, $termsOfServiceTypes);
        self::assertSame(
            CalculateTermsOfServiceStatusResponse::TERMS_OF_SERVICE_TYPES_ADYEN_ISSUING,
            $termsOfServiceTypes[0]
        );
        self::assertSame(
            CalculateTermsOfServiceStatusResponse::TERMS_OF_SERVICE_TYPES_ADYEN_FOR_PLATFORMS_ADVANCED,
            $termsOfServiceTypes[1]
        );
    }

    private function assertCalculateTermsOfServiceStatusArray(
        array|CalculateTermsOfServiceStatusResponse $response
    ): void {
        $termsOfServiceTypes = $response['termsOfServiceTypes'];
        self::assertCount(2, $termsOfServiceTypes);
        self::assertSame(
            CalculateTermsOfServiceStatusResponse::TERMS_OF_SERVICE_TYPES_ADYEN_ISSUING,
            $termsOfServiceTypes[0]
        );
        self::assertSame(
            CalculateTermsOfServiceStatusResponse::TERMS_OF_SERVICE_TYPES_ADYEN_FOR_PLATFORMS_ADVANCED,
            $termsOfServiceTypes[1]
        );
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
