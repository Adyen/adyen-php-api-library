<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\GenerateApiKeyResponse;
use Adyen\Service\Management\APIKeyMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class APIKeyMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        $service->generateNewApiKey('MERCHANT_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/generateApiKey',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APIKeyMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->generateNewApiKey('MERCHANT_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/apiCredentials/API_CREDENTIAL_01/generateApiKey',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->generateNewApiKey('MERCHANT_01', 'API_CREDENTIAL_01');
        $this->assertGenerateApiKeyResponse($response);
        $this->assertGenerateApiKeyArray($response);
    }

    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->generateNewApiKey('MERCHANT_01', 'API_CREDENTIAL_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGenerateApiKeyArray($resultArray);
    }

    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generateNewApiKeyWithHttpInfo(
            'MERCHANT_01',
            'API_CREDENTIAL_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateApiKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateNewApiKeyAsync('MERCHANT_01', 'API_CREDENTIAL_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGenerateApiKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateNewApiKeyProvider
     */
    public function testGenerateNewApiKeyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateNewApiKeyAsyncWithHttpInfo('MERCHANT_01', 'API_CREDENTIAL_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateApiKeyResponse($response);
    }

    public function testGenerateNewApiKeyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateNewApiKey('MERCHANT_01', 'API_CREDENTIAL_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGenerateNewApiKeyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APIKeyMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateNewApiKeyAsync('MERCHANT_01', 'API_CREDENTIAL_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGenerateNewApiKeyProvider(): array
    {
        return [
            ['tests/Resources/Management/generate-new-api-key-success.json', 200],
        ];
    }

    private function assertGenerateApiKeyResponse(GenerateApiKeyResponse $response): void
    {
        self::assertInstanceOf(GenerateApiKeyResponse::class, $response);
        self::assertSame('apiKey value', $response->getApiKey());
    }

    private function assertGenerateApiKeyArray(array|GenerateApiKeyResponse $response): void
    {
        self::assertSame('apiKey value', $response['apiKey']);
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
