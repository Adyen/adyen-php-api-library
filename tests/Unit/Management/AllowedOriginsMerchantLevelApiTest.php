<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AllowedOrigin;
use Adyen\Model\Management\AllowedOriginsResponse;
use Adyen\Model\Management\Links;
use Adyen\Model\Management\LinksElement;
use Adyen\Service\Management\AllowedOriginsMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class AllowedOriginsMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $service->createAllowedOrigin(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($this->createAllowedOriginRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createAllowedOrigin(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($this->createAllowedOriginRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $self = (new LinksElement())
            ->setHref('href value');

        $links = (new Links())
            ->setSelf($self);

        $request = (new AllowedOrigin())
            ->setLinks($links)
            ->setDomain('https://adyen.com')
            ->setId('ID_01');

        $response = $service->createAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createAllowedOriginExpectedRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createAllowedOriginRequestData();
        $response = $service->createAllowedOrigin(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createAllowedOriginExpectedRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAllowedOriginArray($response);
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createAllowedOrigin(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($this->createAllowedOriginRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAllowedOriginArray($resultArray);
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createAllowedOriginWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($this->createAllowedOriginRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createAllowedOriginAsync(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($this->createAllowedOriginRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successCreateAllowedOriginProvider
     */
    public function testCreateAllowedOriginAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createAllowedOriginAsyncWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            new AllowedOrigin($this->createAllowedOriginRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginResponse($response);
    }

    public function testCreateAllowedOriginOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createAllowedOrigin(
                'MERCHANT_01',
                'API_CREDENTIAL_01',
                new AllowedOrigin($this->createAllowedOriginRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateAllowedOriginAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createAllowedOriginAsync(
                'MERCHANT_01',
                'API_CREDENTIAL_01',
                new AllowedOrigin($this->createAllowedOriginRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateAllowedOriginProvider(): array
    {
        return [
            ['tests/Resources/Management/create-allowed-origin-success.json', 200],
        ];
    }

    private function createAllowedOriginRequestData(): array
    {
        return [
            'links' => [
                'self' => [
                    'href' => 'href value',
                ],
            ],
            'domain' => 'https://adyen.com',
            'id' => 'ID_01',
        ];
    }

    private function createAllowedOriginExpectedRequestData(): array
    {
        return [
            '_links' => [
                'self' => [
                    'href' => 'href value',
                ],
            ],
            'domain' => 'https://adyen.com',
            'id' => 'ID_01',
        ];
    }

    public function testDeleteAllowedOriginSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $service->deleteAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    public function testDeleteAllowedOriginSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    public function testDeleteAllowedOriginSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteAllowedOriginWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            'originId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteAllowedOriginOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetAllowedOriginProvider
     */
    public function testGetAllowedOriginSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllowedOriginProvider
     */
    public function testGetAllowedOriginSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllowedOriginProvider
     */
    public function testGetAllowedOriginSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');
        $this->assertAllowedOriginResponse($response);
        $this->assertAllowedOriginArray($response);
    }

    /**
     * @dataProvider successGetAllowedOriginProvider
     */
    public function testGetAllowedOriginSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAllowedOriginArray($resultArray);
    }

    /**
     * @dataProvider successGetAllowedOriginProvider
     */
    public function testGetAllowedOriginSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllowedOriginWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01',
            'originId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successGetAllowedOriginProvider
     */
    public function testGetAllowedOriginAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getAllowedOriginAsync('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAllowedOriginResponse($response);
    }

    public function testGetAllowedOriginOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getAllowedOrigin('MERCHANT_01', 'API_CREDENTIAL_01', 'originId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllowedOriginAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getAllowedOriginAsync('MERCHANT_01', 'API_CREDENTIAL_01', 'originId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllowedOriginProvider(): array
    {
        return [
            ['tests/Resources/Management/create-allowed-origin-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListAllowedOriginsProvider
     */
    public function testListAllowedOriginsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $service->listAllowedOrigins('MERCHANT_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAllowedOriginsProvider
     */
    public function testListAllowedOriginsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AllowedOriginsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listAllowedOrigins('MERCHANT_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAllowedOriginsProvider
     */
    public function testListAllowedOriginsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listAllowedOrigins('MERCHANT_01', 'API_CREDENTIAL_01');
        $this->assertAllowedOriginsResponse($response);
        $this->assertAllowedOriginsArray($response);
    }

    /**
     * @dataProvider successListAllowedOriginsProvider
     */
    public function testListAllowedOriginsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listAllowedOrigins('MERCHANT_01', 'API_CREDENTIAL_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAllowedOriginsArray($resultArray);
    }

    /**
     * @dataProvider successListAllowedOriginsProvider
     */
    public function testListAllowedOriginsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listAllowedOriginsWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginsResponse($response);
    }

    /**
     * @dataProvider successListAllowedOriginsProvider
     */
    public function testListAllowedOriginsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listAllowedOriginsAsync('MERCHANT_01', 'API_CREDENTIAL_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAllowedOriginsResponse($response);
    }

    public function testListAllowedOriginsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAllowedOrigins('MERCHANT_01', 'API_CREDENTIAL_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListAllowedOriginsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AllowedOriginsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAllowedOriginsAsync('MERCHANT_01', 'API_CREDENTIAL_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListAllowedOriginsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-allowed-origins-success.json', 200],
        ];
    }

    private function assertAllowedOriginResponse(AllowedOrigin $response): void
    {
        self::assertInstanceOf(AllowedOrigin::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        self::assertSame('https://adyen.com', $response->getDomain());
        self::assertSame('ID_01', $response->getId());
    }

    private function assertAllowedOriginArray(array|AllowedOrigin $response): void
    {
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        self::assertSame('https://adyen.com', $response['domain']);
        self::assertSame('ID_01', $response['id']);
    }

    private function assertAllowedOriginsResponse(AllowedOriginsResponse $response): void
    {
        self::assertInstanceOf(AllowedOriginsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(AllowedOrigin::class, $dataItem);
        $links = $dataItem->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        self::assertSame('https://adyen.com', $dataItem->getDomain());
        self::assertSame('ID_01', $dataItem->getId());
    }

    private function assertAllowedOriginsArray(array|AllowedOriginsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $links = $dataItem['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        self::assertSame('https://adyen.com', $dataItem['domain']);
        self::assertSame('ID_01', $dataItem['id']);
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
