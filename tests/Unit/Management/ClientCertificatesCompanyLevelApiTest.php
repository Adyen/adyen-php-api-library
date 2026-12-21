<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\CertificateSearchResponse;
use Adyen\Model\Management\ClientCertificateRequest;
use Adyen\Model\Management\ClientCertificateWithChain;
use Adyen\Service\Management\ClientCertificatesCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class ClientCertificatesCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $service->generateClientCertificate(
            'COMPANY_01',
            new ClientCertificateRequest($this->generateClientCertificateRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/clientCertificates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientCertificatesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->generateClientCertificate(
            'COMPANY_01',
            new ClientCertificateRequest($this->generateClientCertificateRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/clientCertificates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $request = (new ClientCertificateRequest())
            ->setApiCredential('ws_356950@Company.TestCompany')
            ->setCertificateSigningRequest(
                "-----BEGIN CERTIFICATE REQUEST-----\nTEST\n-----END CERTIFICATE REQUEST-----"
            );

        $response = $service->generateClientCertificate('COMPANY_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->generateClientCertificateRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertClientCertificateWithChainResponse($response);
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->generateClientCertificateRequestData();
        $response = $service->generateClientCertificate('COMPANY_01', new ClientCertificateRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->generateClientCertificateRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertClientCertificateWithChainArray($response);
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->generateClientCertificate(
            'COMPANY_01',
            new ClientCertificateRequest($this->generateClientCertificateRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertClientCertificateWithChainArray($resultArray);
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generateClientCertificateWithHttpInfo(
            'COMPANY_01',
            new ClientCertificateRequest($this->generateClientCertificateRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertClientCertificateWithChainResponse($response);
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateClientCertificateAsync(
            'COMPANY_01',
            new ClientCertificateRequest($this->generateClientCertificateRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertClientCertificateWithChainResponse($response);
    }

    /**
     * @dataProvider successGenerateClientCertificateProvider
     */
    public function testGenerateClientCertificateAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateClientCertificateAsyncWithHttpInfo(
            'COMPANY_01',
            new ClientCertificateRequest($this->generateClientCertificateRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertClientCertificateWithChainResponse($response);
    }

    public function testGenerateClientCertificateOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateClientCertificate(
                'COMPANY_01',
                new ClientCertificateRequest($this->generateClientCertificateRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGenerateClientCertificateAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateClientCertificateAsync(
                'COMPANY_01',
                new ClientCertificateRequest($this->generateClientCertificateRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGenerateClientCertificateProvider(): array
    {
        return [
            ['tests/Resources/Management/generate-client-certificate-success.json', 201],
        ];
    }

    private function generateClientCertificateRequestData(): array
    {
        return [
            'apiCredential' => 'ws_356950@Company.TestCompany',
            'certificateSigningRequest' => "-----BEGIN CERTIFICATE REQUEST-----\n"
                . "TEST\n-----END CERTIFICATE REQUEST-----",
        ];
    }

    /**
     * @dataProvider successListClientCertificatesProvider
     */
    public function testListClientCertificatesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $service->listClientCertificates('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/clientCertificates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListClientCertificatesProvider
     */
    public function testListClientCertificatesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientCertificatesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listClientCertificates('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/clientCertificates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListClientCertificatesProvider
     */
    public function testListClientCertificatesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listClientCertificates('COMPANY_01');
        $this->assertCertificateSearchResponse($response);
        $this->assertCertificateSearchArray($response);
    }

    /**
     * @dataProvider successListClientCertificatesProvider
     */
    public function testListClientCertificatesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listClientCertificates('COMPANY_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCertificateSearchArray($resultArray);
    }

    /**
     * @dataProvider successListClientCertificatesProvider
     */
    public function testListClientCertificatesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listClientCertificatesWithHttpInfo('COMPANY_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCertificateSearchResponse($response);
    }

    /**
     * @dataProvider successListClientCertificatesProvider
     */
    public function testListClientCertificatesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listClientCertificatesAsync('COMPANY_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCertificateSearchResponse($response);
    }

    public function testListClientCertificatesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listClientCertificates('COMPANY_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListClientCertificatesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new ClientCertificatesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listClientCertificatesAsync('COMPANY_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListClientCertificatesProvider(): array
    {
        return [
            ['tests/Resources/Management/list-client-certificates-success.json', 200],
        ];
    }

    private function assertClientCertificateWithChainResponse(ClientCertificateWithChain $response): void
    {
        self::assertInstanceOf(ClientCertificateWithChain::class, $response);
        $caChain = $response->getCaChain();
        self::assertCount(2, $caChain);
        self::assertSame('dW5pdC10ZXN0', $caChain[0]);
        self::assertSame('dW5pdC10ZXN0', $caChain[1]);
        self::assertSame('CC_28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $response->getId());
        self::assertSame('dW5pdC10ZXN0', $response->getLeaf());
        self::assertSame('28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $response->getSerialNumber());
        self::assertSame('UID=test,CN=test,O=Example', $response->getSubjectDN());
    }

    private function assertClientCertificateWithChainArray(array|ClientCertificateWithChain $response): void
    {
        $caChain = $response['caChain'];
        self::assertCount(2, $caChain);
        self::assertSame('dW5pdC10ZXN0', $caChain[0]);
        self::assertSame('dW5pdC10ZXN0', $caChain[1]);
        self::assertSame('CC_28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $response['id']);
        self::assertSame('dW5pdC10ZXN0', $response['leaf']);
        self::assertSame('28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $response['serialNumber']);
        self::assertSame('UID=test,CN=test,O=Example', $response['subjectDN']);
    }

    private function assertCertificateSearchResponse(CertificateSearchResponse $response): void
    {
        self::assertInstanceOf(CertificateSearchResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(ClientCertificateWithChain::class, $dataItem);
        $caChain = $dataItem->getCaChain();
        self::assertCount(2, $caChain);
        self::assertSame('dW5pdC10ZXN0', $caChain[0]);
        self::assertSame('dW5pdC10ZXN0', $caChain[1]);
        self::assertSame('CC_28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $dataItem->getId());
        self::assertSame('dW5pdC10ZXN0', $dataItem->getLeaf());
        self::assertSame('28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $dataItem->getSerialNumber());
        self::assertSame('UID=test,CN=test,O=Example', $dataItem->getSubjectDN());
    }

    private function assertCertificateSearchArray(array|CertificateSearchResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $caChain = $dataItem['caChain'];
        self::assertCount(2, $caChain);
        self::assertSame('dW5pdC10ZXN0', $caChain[0]);
        self::assertSame('dW5pdC10ZXN0', $caChain[1]);
        self::assertSame('CC_28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $dataItem['id']);
        self::assertSame('dW5pdC10ZXN0', $dataItem['leaf']);
        self::assertSame('28C8D8EA0BA0303D793FD392ECF9D09ED865C6E', $dataItem['serialNumber']);
        self::assertSame('UID=test,CN=test,O=Example', $dataItem['subjectDN']);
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
