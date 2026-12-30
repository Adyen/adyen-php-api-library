<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\AuthorisedCardUsers;
use Adyen\Service\BalancePlatform\AuthorizedCardUsersApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class AuthorizedCardUsersApiTest extends BaseTest
{
    public function testCreateAuthorisedCardUsersSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $service->createAuthorisedCardUsers(
            'paymentInstrumentId',
            new AuthorisedCardUsers($this->createAuthorisedCardUsersRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    public function testCreateAuthorisedCardUsersSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createLiveConfiguration(), $client);

        $service->createAuthorisedCardUsers(
            'paymentInstrumentId',
            new AuthorisedCardUsers($this->createAuthorisedCardUsersRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    public function testCreateAuthorisedCardUsersSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $request = (new AuthorisedCardUsers())
            ->setLegalEntityIds(['LE_01', 'LE_02']);

        $service->createAuthorisedCardUsers('paymentInstrumentId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createAuthorisedCardUsersRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testCreateAuthorisedCardUsersSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $params = $this->createAuthorisedCardUsersRequestData();
        $service->createAuthorisedCardUsers('paymentInstrumentId', new AuthorisedCardUsers($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testCreateAuthorisedCardUsersSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createAuthorisedCardUsersWithHttpInfo(
            'paymentInstrumentId',
            new AuthorisedCardUsers($this->createAuthorisedCardUsersRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testCreateAuthorisedCardUsersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->createAuthorisedCardUsers(
                'paymentInstrumentId',
                new AuthorisedCardUsers($this->createAuthorisedCardUsersRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateAuthorisedCardUsersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->createAuthorisedCardUsersAsync(
                'paymentInstrumentId',
                new AuthorisedCardUsers($this->createAuthorisedCardUsersRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function createAuthorisedCardUsersRequestData(): array
    {
        return [
            'legalEntityIds' => [
                'LE_01',
                'LE_02',
            ],
        ];
    }

    public function testDeleteAuthorisedCardUsersSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $service->deleteAuthorisedCardUsers('paymentInstrumentId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    public function testDeleteAuthorisedCardUsersSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createLiveConfiguration(), $client);

        $service->deleteAuthorisedCardUsers('paymentInstrumentId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    public function testDeleteAuthorisedCardUsersSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteAuthorisedCardUsersWithHttpInfo('paymentInstrumentId');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteAuthorisedCardUsersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->deleteAuthorisedCardUsers('paymentInstrumentId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteAuthorisedCardUsersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->deleteAuthorisedCardUsersAsync('paymentInstrumentId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetAllAuthorisedCardUsersProvider
     */
    public function testGetAllAuthorisedCardUsersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $service->getAllAuthorisedCardUsers('paymentInstrumentId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllAuthorisedCardUsersProvider
     */
    public function testGetAllAuthorisedCardUsersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createLiveConfiguration(), $client);

        $service->getAllAuthorisedCardUsers('paymentInstrumentId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllAuthorisedCardUsersProvider
     */
    public function testGetAllAuthorisedCardUsersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $response = $service->getAllAuthorisedCardUsers('paymentInstrumentId');
        $this->assertAuthorisedCardUsersResponse($response);
        $this->assertAuthorisedCardUsersArray($response);
    }

    /**
     * @dataProvider successGetAllAuthorisedCardUsersProvider
     */
    public function testGetAllAuthorisedCardUsersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $response = $service->getAllAuthorisedCardUsers('paymentInstrumentId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAuthorisedCardUsersArray($resultArray);
    }

    /**
     * @dataProvider successGetAllAuthorisedCardUsersProvider
     */
    public function testGetAllAuthorisedCardUsersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllAuthorisedCardUsersWithHttpInfo('paymentInstrumentId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAuthorisedCardUsersResponse($response);
    }

    /**
     * @dataProvider successGetAllAuthorisedCardUsersProvider
     */
    public function testGetAllAuthorisedCardUsersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $promise = $service->getAllAuthorisedCardUsersAsync('paymentInstrumentId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAuthorisedCardUsersResponse($response);
    }

    public function testGetAllAuthorisedCardUsersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->getAllAuthorisedCardUsers('paymentInstrumentId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllAuthorisedCardUsersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->getAllAuthorisedCardUsersAsync('paymentInstrumentId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllAuthorisedCardUsersProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/authorised-card-users-success.json', 200],
        ];
    }

    public function testUpdateAuthorisedCardUsersSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $service->updateAuthorisedCardUsers(
            'paymentInstrumentId',
            new AuthorisedCardUsers($this->updateAuthorisedCardUsersRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    public function testUpdateAuthorisedCardUsersSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createLiveConfiguration(), $client);

        $service->updateAuthorisedCardUsers(
            'paymentInstrumentId',
            new AuthorisedCardUsers($this->updateAuthorisedCardUsersRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/paymentInstruments/paymentInstrumentId/authorisedCardUsers',
            (string) $request->getUri()
        );
    }

    public function testUpdateAuthorisedCardUsersSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $request = (new AuthorisedCardUsers())
            ->setLegalEntityIds(['LE_01', 'LE_02']);

        $service->updateAuthorisedCardUsers('paymentInstrumentId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateAuthorisedCardUsersRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testUpdateAuthorisedCardUsersSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        $params = $this->updateAuthorisedCardUsersRequestData();
        $service->updateAuthorisedCardUsers('paymentInstrumentId', new AuthorisedCardUsers($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testUpdateAuthorisedCardUsersSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateAuthorisedCardUsersWithHttpInfo(
            'paymentInstrumentId',
            new AuthorisedCardUsers($this->updateAuthorisedCardUsersRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUpdateAuthorisedCardUsersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->updateAuthorisedCardUsers(
                'paymentInstrumentId',
                new AuthorisedCardUsers($this->updateAuthorisedCardUsersRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateAuthorisedCardUsersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AuthorizedCardUsersApi($this->createConfiguration(), $client);

        try {
            $service->updateAuthorisedCardUsersAsync(
                'paymentInstrumentId',
                new AuthorisedCardUsers($this->updateAuthorisedCardUsersRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function updateAuthorisedCardUsersRequestData(): array
    {
        return [
            'legalEntityIds' => [
                'LE_01',
                'LE_02',
            ],
        ];
    }

    private function assertAuthorisedCardUsersResponse(AuthorisedCardUsers $response): void
    {
        self::assertInstanceOf(AuthorisedCardUsers::class, $response);
        $legalEntityIds = $response->getLegalEntityIds();
        self::assertCount(2, $legalEntityIds);
        self::assertSame('LE_01', $legalEntityIds[0]);
        self::assertSame('LE_02', $legalEntityIds[1]);
    }

    private function assertAuthorisedCardUsersArray(array|AuthorisedCardUsers $response): void
    {
        $legalEntityIds = $response['legalEntityIds'];
        self::assertCount(2, $legalEntityIds);
        self::assertSame('LE_01', $legalEntityIds[0]);
        self::assertSame('LE_02', $legalEntityIds[1]);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('901', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
        self::assertSame('REQUEST_01', $exception->getError()->getRequestId());
    }
}
