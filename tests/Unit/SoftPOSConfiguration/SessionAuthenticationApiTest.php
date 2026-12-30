<?php

namespace Adyen\Tests\Unit\SoftPOSConfiguration;

use Adyen\Exception\AdyenException;
use Adyen\Model\SoftPOSConfiguration\CertificateLoadingRequest;
use Adyen\Model\SoftPOSConfiguration\CertificateLoadingResponse;
use Adyen\Model\SoftPOSConfiguration\SubMerchantData;
use Adyen\Region;
use Adyen\Service\SoftPOSConfiguration\SessionAuthenticationApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class SessionAuthenticationApiTest extends BaseTest
{
    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $service->issueCertificates(new CertificateLoadingRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://softposconfig-test.adyen.com/softposconfig/v3/auth/certificate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createLiveConfiguration(), $client);

        $service->issueCertificates(new CertificateLoadingRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://softposconfig-live.adyen.com/softposconfig/v3/auth/certificate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider liveRegionProvider
     */
    public function testIssueCertificatesSendsExpectedUrlOnLiveRegion(string $region, string $expectedUrl): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/SoftPOSConfiguration/issue-certificates-response.json',
            201,
            $container
        );
        $config = $this->createLiveConfiguration()->setRegion($region);
        $service = new SessionAuthenticationApi($config, $client);

        $service->issueCertificates(new CertificateLoadingRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame($expectedUrl, (string) $request->getUri());
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $subMerchantData = (new SubMerchantData())
            ->setCity('Amsterdam')
            ->setCountry('NLD')
            ->setDisplayName('Test Shop')
            ->setEmail('shop@example.com')
            ->setId('SubMerchant001')
            ->setMcc('5411')
            ->setName('Test Merchant')
            ->setPhoneNumber('+31201234567')
            ->setPostalCode('1011AB')
            ->setState('Noord-Holland')
            ->setStreet('Test Street 1')
            ->setTaxId('MockTaxId');
        $request = (new CertificateLoadingRequest())
            ->setMerchantAccount('TestMerchant')
            ->setSetupToken('mock-setup-token')
            ->setStore('Store001')
            ->setSubMerchantData($subMerchantData);

        $response = $service->issueCertificates($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->issueCertificatesRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(CertificateLoadingResponse::class, $response);
        self::assertSame('Session001', $response->getId());
        self::assertSame('Installation001', $response->getInstallationId());
        self::assertSame('TestMerchant', $response->getMerchantAccount());
        self::assertSame('mock-sdk-data', $response->getSdkData());
        self::assertSame('Store001', $response->getStore());
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);
        $params = $this->issueCertificatesRequestData();

        $response = $service->issueCertificates(new CertificateLoadingRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertSame('Session001', $response['id']);
        self::assertSame('Installation001', $response['installationId']);
        self::assertSame('TestMerchant', $response['merchantAccount']);
        self::assertSame('mock-sdk-data', $response['sdkData']);
        self::assertSame('Store001', $response['store']);
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $resultArray = $service->issueCertificates(
            new CertificateLoadingRequest($this->issueCertificatesRequestData())
        )->toArray();

        self::assertIsArray($resultArray);
        self::assertSame('Session001', $resultArray['id']);
        self::assertSame('Installation001', $resultArray['installationId']);
        self::assertSame('TestMerchant', $resultArray['merchantAccount']);
        self::assertSame('mock-sdk-data', $resultArray['sdkData']);
        self::assertSame('Store001', $resultArray['store']);
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->issueCertificatesWithHttpInfo(
            new CertificateLoadingRequest($this->issueCertificatesRequestData())
        );

        self::assertInstanceOf(CertificateLoadingResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        self::assertSame('Session001', $response->getId());
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $promise = $service->issueCertificatesAsync(
            new CertificateLoadingRequest($this->issueCertificatesRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        self::assertInstanceOf(CertificateLoadingResponse::class, $response);
        self::assertSame('Session001', $response->getId());
        self::assertSame('Installation001', $response->getInstallationId());
        self::assertSame('mock-sdk-data', $response->getSdkData());
    }

    /**
     * @dataProvider successIssueCertificatesProvider
     */
    public function testIssueCertificatesAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $promise = $service->issueCertificatesAsyncWithHttpInfo(
            new CertificateLoadingRequest($this->issueCertificatesRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertInstanceOf(CertificateLoadingResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        self::assertSame('Session001', $response->getId());
    }

    public function testIssueCertificatesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/SoftPOSConfiguration/issue-certificates-401-error.json',
            401
        );
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        try {
            $service->issueCertificates(new CertificateLoadingRequest($this->issueCertificatesRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    public function testIssueCertificatesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/SoftPOSConfiguration/issue-certificates-401-error.json',
            401
        );
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        try {
            $service->issueCertificatesAsync(
                new CertificateLoadingRequest($this->issueCertificatesRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    public static function successIssueCertificatesProvider(): array
    {
        return [
            ['tests/Resources/SoftPOSConfiguration/issue-certificates-response.json', 201],
        ];
    }

    public static function liveRegionProvider(): array
    {
        return [
            'AU' => [
                Region::AU,
                'https://softposconfig-live-au.adyen.com/softposconfig/v3/auth/certificate',
            ],
            'US' => [
                Region::US,
                'https://softposconfig-live-us.adyen.com/softposconfig/v3/auth/certificate',
            ],
            'APSE' => [
                Region::APSE,
                'https://softposconfig-live-apse.adyen.com/softposconfig/v3/auth/certificate',
            ],
            'NEA' => [
                Region::NEA,
                'https://softposconfig-live-nea.adyen.com/softposconfig/v3/auth/certificate',
            ],
        ];
    }

    private function issueCertificatesRequestData(): array
    {
        return [
            'store' => 'Store001',
            'setupToken' => 'mock-setup-token',
            'merchantAccount' => 'TestMerchant',
            'subMerchantData' => [
                'taxId' => 'MockTaxId',
                'street' => 'Test Street 1',
                'state' => 'Noord-Holland',
                'postalCode' => '1011AB',
                'phoneNumber' => '+31201234567',
                'name' => 'Test Merchant',
                'mcc' => '5411',
                'id' => 'SubMerchant001',
                'email' => 'shop@example.com',
                'displayName' => 'Test Shop',
                'country' => 'NLD',
                'city' => 'Amsterdam',
            ],
        ];
    }

    private function assertUnauthorizedException(AdyenException $exception): void
    {
        self::assertSame(401, $exception->getStatusCode());
        self::assertSame('Unauthorized: Invalid API key', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('000', $exception->getError()->getErrorCode());
        self::assertSame(
            'https://docs.adyen.com/errors/unauthorized',
            $exception->getError()->getErrorType()
        );
        self::assertSame('Unauthorized', $exception->getError()->getTitle());
        self::assertSame('Invalid API key', $exception->getError()->getDetail());
        self::assertSame('Request001', $exception->getError()->getRequestId());
    }
}
