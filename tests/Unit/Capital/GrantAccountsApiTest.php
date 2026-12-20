<?php

namespace Adyen\Tests\Unit\Capital;

use Adyen\Exception\AdyenException;
use Adyen\Model\Capital\Amount;
use Adyen\Model\Capital\Balance;
use Adyen\Model\Capital\GrantAccount;
use Adyen\Model\Capital\GrantLimit;
use Adyen\Service\Capital\GrantAccountsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class GrantAccountsApiTest extends BaseTest
{
    /**
     * @dataProvider successGetGrantAccountInformationProvider
     */
    public function testGetGrantAccountInformationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $service->getGrantAccountInformation('GA_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grantAccounts/GA_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantAccountInformationProvider
     */
    public function testGetGrantAccountInformationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantAccountsApi($this->createLiveConfiguration(), $client);

        $service->getGrantAccountInformation('GA_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grantAccounts/GA_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantAccountInformationProvider
     */
    public function testGetGrantAccountInformationSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $response = $service->getGrantAccountInformation('GA_01');
        $this->assertGrantAccountResponse($response);
        $this->assertGrantAccountArray($response);
    }

    /**
     * @dataProvider successGetGrantAccountInformationProvider
     */
    public function testGetGrantAccountInformationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $response = $service->getGrantAccountInformation('GA_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantAccountArray($resultArray);
    }

    /**
     * @dataProvider successGetGrantAccountInformationProvider
     */
    public function testGetGrantAccountInformationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getGrantAccountInformationWithHttpInfo('GA_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantAccountResponse($response);
    }

    /**
     * @dataProvider successGetGrantAccountInformationProvider
     */
    public function testGetGrantAccountInformationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $promise = $service->getGrantAccountInformationAsync('GA_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantAccountResponse($response);
    }

    public function testGetGrantAccountInformationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantAccountInformation('GA_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetGrantAccountInformationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantAccountInformationAsync('GA_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetGrantAccountInformationProvider(): array
    {
        return [
            ['tests/Resources/Capital/grant-account-success.json', 200],
        ];
    }

    private function assertGrantAccountResponse(GrantAccount $response): void
    {
        self::assertInstanceOf(GrantAccount::class, $response);
        $balances = $response->getBalances();
        self::assertCount(1, $balances);
        $balance = $balances[0];
        self::assertInstanceOf(Balance::class, $balance);
        self::assertSame('EUR', $balance->getCurrency());
        self::assertSame(500, $balance->getFee());
        self::assertSame(10000, $balance->getPrincipal());
        self::assertSame(10500, $balance->getTotal());
        self::assertSame('BA_FUNDING_01', $response->getFundingBalanceAccountId());
        self::assertSame('GA_01', $response->getId());
        $limits = $response->getLimits();
        self::assertCount(1, $limits);
        $limit = $limits[0];
        self::assertInstanceOf(GrantLimit::class, $limit);
        $amount = $limit->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame(50000, $amount->getValue());
    }

    private function assertGrantAccountArray(array|GrantAccount $response): void
    {
        $balances = $response['balances'];
        self::assertCount(1, $balances);
        $balance = $balances[0];
        self::assertSame('EUR', $balance['currency']);
        self::assertSame(500, $balance['fee']);
        self::assertSame(10000, $balance['principal']);
        self::assertSame(10500, $balance['total']);
        self::assertSame('BA_FUNDING_01', $response['fundingBalanceAccountId']);
        self::assertSame('GA_01', $response['id']);
        $limits = $response['limits'];
        self::assertCount(1, $limits);
        $limit = $limits[0];
        $amount = $limit['amount'];
        self::assertSame('EUR', $amount['currency']);
        self::assertSame(50000, $amount['value']);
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
