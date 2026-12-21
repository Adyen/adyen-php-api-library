<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\GenerateClientKeyResponse;
use Adyen\Service\Management\ClientKeyMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class ClientKeyMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        $service->generateNewClientKey('MERCHANT_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/generateClientKey',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ClientKeyMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->generateNewClientKey('MERCHANT_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/generateClientKey',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->generateNewClientKey('MERCHANT_01', 'API_CREDENTIAL_01');
        $this->assertGenerateClientKeyResponse($response);
        $this->assertGenerateClientKeyArray($response);
    }

    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->generateNewClientKey('MERCHANT_01', 'API_CREDENTIAL_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGenerateClientKeyArray($resultArray);
    }

    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generateNewClientKeyWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateClientKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateNewClientKeyAsync('MERCHANT_01', 'API_CREDENTIAL_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGenerateClientKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateNewClientKeyProvider
     */
    public function testGenerateNewClientKeyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateNewClientKeyAsyncWithHttpInfo('MERCHANT_01', 'API_CREDENTIAL_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateClientKeyResponse($response);
    }

    public function testGenerateNewClientKeyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateNewClientKey('MERCHANT_01', 'API_CREDENTIAL_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGenerateNewClientKeyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new ClientKeyMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateNewClientKeyAsync('MERCHANT_01', 'API_CREDENTIAL_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGenerateNewClientKeyProvider(): array
    {
        return [
            ['tests/Resources/Management/generate-new-client-key-success.json', 200],
        ];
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

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }
}
