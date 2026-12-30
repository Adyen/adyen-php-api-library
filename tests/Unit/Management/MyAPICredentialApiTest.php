<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AllowedOrigin;
use Adyen\Model\Management\AllowedOriginsResponse;
use Adyen\Model\Management\ApiCredentialLinks;
use Adyen\Model\Management\CreateAllowedOriginRequest;
use Adyen\Model\Management\GenerateClientKeyResponse;
use Adyen\Model\Management\Links;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\MeApiCredential;
use Adyen\Service\Management\MyAPICredentialApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class MyAPICredentialApiTest extends BaseTest
{
    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $service->addAllowedOrigin(new CreateAllowedOriginRequest($this->addAllowedOriginRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/me/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createLiveConfiguration(), $client);

        $service->addAllowedOrigin(new CreateAllowedOriginRequest($this->addAllowedOriginRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/me/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $request = (new CreateAllowedOriginRequest())
            ->setDomain('https://test-website.com/');

        $response = $service->addAllowedOrigin($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->addAllowedOriginRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $params = $this->addAllowedOriginRequestData();
        $response = $service->addAllowedOrigin(new CreateAllowedOriginRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->addAllowedOriginRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAllowedOriginArray($response);
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->addAllowedOrigin(
            new CreateAllowedOriginRequest($this->addAllowedOriginRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAllowedOriginArray($resultArray);
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->addAllowedOriginWithHttpInfo(
            new CreateAllowedOriginRequest($this->addAllowedOriginRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->addAllowedOriginAsync(
            new CreateAllowedOriginRequest($this->addAllowedOriginRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAllowedOriginResponse($response);
    }

    /**
     * @dataProvider successAddAllowedOriginProvider
     */
    public function testAddAllowedOriginAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->addAllowedOriginAsyncWithHttpInfo(
            new CreateAllowedOriginRequest($this->addAllowedOriginRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginResponse($response);
    }

    public function testAddAllowedOriginOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->addAllowedOrigin(new CreateAllowedOriginRequest($this->addAllowedOriginRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testAddAllowedOriginAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->addAllowedOriginAsync(
                new CreateAllowedOriginRequest($this->addAllowedOriginRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successAddAllowedOriginProvider(): array
    {
        return [
            ['tests/Resources/Management/post-merchantIs-add-allowed-origin-success.json', 200],
        ];
    }

    private function addAllowedOriginRequestData(): array
    {
        return [
            'domain' => 'https://test-website.com/',
        ];
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $service->generateClientKey();

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/me/generateClientKey',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createLiveConfiguration(), $client);

        $service->generateClientKey();

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/me/generateClientKey',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->generateClientKey();
        $this->assertGenerateClientKeyResponse($response);
        $this->assertGenerateClientKeyArray($response);
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->generateClientKey();

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGenerateClientKeyArray($resultArray);
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generateClientKeyWithHttpInfo();

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateClientKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->generateClientKeyAsync();

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGenerateClientKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateClientKeyProvider
     */
    public function testGenerateClientKeyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->generateClientKeyAsyncWithHttpInfo();

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateClientKeyResponse($response);
    }

    public function testGenerateClientKeyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->generateClientKey();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGenerateClientKeyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->generateClientKeyAsync()->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGenerateClientKeyProvider(): array
    {
        return [
            ['tests/Resources/Management/generate-new-client-key-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetAllowedOriginDetailsProvider
     */
    public function testGetAllowedOriginDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $service->getAllowedOriginDetails('originId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/me/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllowedOriginDetailsProvider
     */
    public function testGetAllowedOriginDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createLiveConfiguration(), $client);

        $service->getAllowedOriginDetails('originId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/me/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllowedOriginDetailsProvider
     */
    public function testGetAllowedOriginDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->getAllowedOriginDetails('originId');
        $this->assertGetAllowedOriginDetailsResponse($response);
        $this->assertGetAllowedOriginDetailsArray($response);
    }

    /**
     * @dataProvider successGetAllowedOriginDetailsProvider
     */
    public function testGetAllowedOriginDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->getAllowedOriginDetails('originId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetAllowedOriginDetailsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllowedOriginDetailsProvider
     */
    public function testGetAllowedOriginDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllowedOriginDetailsWithHttpInfo('originId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetAllowedOriginDetailsResponse($response);
    }

    /**
     * @dataProvider successGetAllowedOriginDetailsProvider
     */
    public function testGetAllowedOriginDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->getAllowedOriginDetailsAsync('originId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetAllowedOriginDetailsResponse($response);
    }

    public function testGetAllowedOriginDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->getAllowedOriginDetails('originId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllowedOriginDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->getAllowedOriginDetailsAsync('originId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllowedOriginDetailsProvider(): array
    {
        return [
            ['tests/Resources/Management/create-allowed-origin-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetAllowedOriginsProvider
     */
    public function testGetAllowedOriginsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $service->getAllowedOrigins();

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/me/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllowedOriginsProvider
     */
    public function testGetAllowedOriginsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createLiveConfiguration(), $client);

        $service->getAllowedOrigins();

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/me/allowedOrigins',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllowedOriginsProvider
     */
    public function testGetAllowedOriginsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->getAllowedOrigins();
        $this->assertAllowedOriginsResponse($response);
        $this->assertAllowedOriginsArray($response);
    }

    /**
     * @dataProvider successGetAllowedOriginsProvider
     */
    public function testGetAllowedOriginsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->getAllowedOrigins();

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAllowedOriginsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllowedOriginsProvider
     */
    public function testGetAllowedOriginsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllowedOriginsWithHttpInfo();

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAllowedOriginsResponse($response);
    }

    /**
     * @dataProvider successGetAllowedOriginsProvider
     */
    public function testGetAllowedOriginsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->getAllowedOriginsAsync();

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAllowedOriginsResponse($response);
    }

    public function testGetAllowedOriginsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->getAllowedOrigins();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllowedOriginsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->getAllowedOriginsAsync()->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllowedOriginsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-allowed-origins-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetApiCredentialDetailsProvider
     */
    public function testGetApiCredentialDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $service->getApiCredentialDetails();

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/me',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApiCredentialDetailsProvider
     */
    public function testGetApiCredentialDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new MyAPICredentialApi($this->createLiveConfiguration(), $client);

        $service->getApiCredentialDetails();

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/me',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApiCredentialDetailsProvider
     */
    public function testGetApiCredentialDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->getApiCredentialDetails();
        $this->assertMeApiCredentialResponse($response);
        $this->assertMeApiCredentialArray($response);
    }

    /**
     * @dataProvider successGetApiCredentialDetailsProvider
     */
    public function testGetApiCredentialDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $response = $service->getApiCredentialDetails();

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertMeApiCredentialArray($resultArray);
    }

    /**
     * @dataProvider successGetApiCredentialDetailsProvider
     */
    public function testGetApiCredentialDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getApiCredentialDetailsWithHttpInfo();

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertMeApiCredentialResponse($response);
    }

    /**
     * @dataProvider successGetApiCredentialDetailsProvider
     */
    public function testGetApiCredentialDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $promise = $service->getApiCredentialDetailsAsync();

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertMeApiCredentialResponse($response);
    }

    public function testGetApiCredentialDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->getApiCredentialDetails();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetApiCredentialDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->getApiCredentialDetailsAsync()->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetApiCredentialDetailsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-me-success.json', 200],
        ];
    }

    public function testRemoveAllowedOriginSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        $service->removeAllowedOrigin('originId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/me/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    public function testRemoveAllowedOriginSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new MyAPICredentialApi($this->createLiveConfiguration(), $client);

        $service->removeAllowedOrigin('originId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/me/allowedOrigins/originId',
            (string) $request->getUri()
        );
    }

    public function testRemoveAllowedOriginSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->removeAllowedOriginWithHttpInfo('originId');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testRemoveAllowedOriginOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new MyAPICredentialApi($this->createConfiguration(), $client);

        try {
            $service->removeAllowedOrigin('originId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function assertAllowedOriginResponse(AllowedOrigin $response): void
    {
        self::assertInstanceOf(AllowedOrigin::class, $response);
        self::assertSame('https://test-website.com/', $response->getDomain());
    }

    private function assertAllowedOriginArray(array|AllowedOrigin $response): void
    {
        self::assertSame('https://test-website.com/', $response['domain']);
    }

    private function assertGenerateClientKeyResponse(GenerateClientKeyResponse $response): void
    {
        self::assertInstanceOf(GenerateClientKeyResponse::class, $response);
        self::assertSame('clientKey value', $response->getClientKey());
    }

    private function assertGenerateClientKeyArray(array|GenerateClientKeyResponse $response): void
    {
        self::assertSame('clientKey value', $response['clientKey']);
    }

    private function assertGetAllowedOriginDetailsResponse(AllowedOrigin $response): void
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

    private function assertGetAllowedOriginDetailsArray(array|AllowedOrigin $response): void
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
        self::assertCount(2, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(AllowedOrigin::class, $dataItem);
        self::assertSame('S2-23444444444', $dataItem->getId());
        self::assertSame('https://www.testore.com', $dataItem->getDomain());
        $links = $dataItem->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins/S2-23444444444', $self->getHref());
        $dataItem2 = $data[1];
        self::assertInstanceOf(AllowedOrigin::class, $dataItem2);
        self::assertSame('S2-23444444444', $dataItem2->getId());
        self::assertSame('https://www.test.store', $dataItem2->getDomain());
        $links2 = $dataItem2->getLinks();
        self::assertInstanceOf(Links::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins/23444444444', $self2->getHref());
    }

    private function assertAllowedOriginsArray(array|AllowedOriginsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(2, $data);
        $dataItem = $data[0];
        self::assertSame('S2-23444444444', $dataItem['id']);
        self::assertSame('https://www.testore.com', $dataItem['domain']);
        $links = $dataItem['links'];
        $self = $links['self'];
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins/S2-23444444444', $self['href']);
        $dataItem2 = $data[1];
        self::assertSame('S2-23444444444', $dataItem2['id']);
        self::assertSame('https://www.test.store', $dataItem2['domain']);
        $links2 = $dataItem2['links'];
        $self2 = $links2['self'];
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins/23444444444', $self2['href']);
    }

    private function assertMeApiCredentialResponse(MeApiCredential $response): void
    {
        self::assertInstanceOf(MeApiCredential::class, $response);
        self::assertSame('1234565789', $response->getId());
        self::assertSame('123444444444@Demo', $response->getUsername());
        self::assertSame('test_QFDASF431FDA4213SFA2341', $response->getClientKey());
        $allowedIpAddresses = $response->getAllowedIpAddresses();
        self::assertCount(0, $allowedIpAddresses);
        $roles = $response->getRoles();
        self::assertCount(2, $roles);
        self::assertSame('Management API - Users read and write', $roles[0]);
        self::assertSame('Management API - Accounts read', $roles[1]);
        self::assertSame(true, $response->getActive());
        $allowedOrigins = $response->getAllowedOrigins();
        self::assertCount(1, $allowedOrigins);
        $allowedOrigin = $allowedOrigins[0];
        self::assertInstanceOf(AllowedOrigin::class, $allowedOrigin);
        self::assertSame('1234565789', $allowedOrigin->getId());
        self::assertSame('https://test-ecommerce:8080', $allowedOrigin->getDomain());
        $links = $allowedOrigin->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins/S2-1234565789', $self->getHref());
        $links2 = $response->getLinks();
        self::assertInstanceOf(ApiCredentialLinks::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('https://management-test.adyen.com/v1/me', $self2->getHref());
        $allowedOrigins2 = $links2->getAllowedOrigins();
        self::assertInstanceOf(LinksElement::class, $allowedOrigins2);
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins', $allowedOrigins2->getHref());
        self::assertSame('Demo', $response->getCompanyName());
    }

    private function assertMeApiCredentialArray(array|MeApiCredential $response): void
    {
        self::assertSame('1234565789', $response['id']);
        self::assertSame('123444444444@Demo', $response['username']);
        self::assertSame('test_QFDASF431FDA4213SFA2341', $response['clientKey']);
        $allowedIpAddresses = $response['allowedIpAddresses'];
        self::assertCount(0, $allowedIpAddresses);
        $roles = $response['roles'];
        self::assertCount(2, $roles);
        self::assertSame('Management API - Users read and write', $roles[0]);
        self::assertSame('Management API - Accounts read', $roles[1]);
        self::assertSame(true, $response['active']);
        $allowedOrigins = $response['allowedOrigins'];
        self::assertCount(1, $allowedOrigins);
        $allowedOrigin = $allowedOrigins[0];
        self::assertSame('1234565789', $allowedOrigin['id']);
        self::assertSame('https://test-ecommerce:8080', $allowedOrigin['domain']);
        $links = $allowedOrigin['links'];
        $self = $links['self'];
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins/S2-1234565789', $self['href']);
        $links2 = $response['links'];
        $self2 = $links2['self'];
        self::assertSame('https://management-test.adyen.com/v1/me', $self2['href']);
        $allowedOrigins2 = $links2['allowedOrigins'];
        self::assertSame('https://management-test.adyen.com/v1/me/allowedOrigins', $allowedOrigins2['href']);
        self::assertSame('Demo', $response['companyName']);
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
