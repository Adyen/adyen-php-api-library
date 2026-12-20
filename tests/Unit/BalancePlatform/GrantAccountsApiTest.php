<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\CapitalBalance;
use Adyen\Model\BalancePlatform\CapitalGrantAccount;
use Adyen\Model\BalancePlatform\GrantLimit;
use Adyen\Service\BalancePlatform\GrantAccountsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class GrantAccountsApiTest extends BaseTest
{
    /**
     * @dataProvider successGetGrantAccountProvider
     */
    public function testGetGrantAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $service->getGrantAccount('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/grantAccounts/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantAccountProvider
     */
    public function testGetGrantAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new GrantAccountsApi($this->createLiveConfiguration(), $client);

        $service->getGrantAccount('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/grantAccounts/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantAccountProvider
     */
    public function testGetGrantAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $response = $service->getGrantAccount('id');
        $this->assertCapitalGrantAccountResponse($response);
        $this->assertCapitalGrantAccountArray($response);
    }

    /**
     * @dataProvider successGetGrantAccountProvider
     */
    public function testGetGrantAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $response = $service->getGrantAccount('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCapitalGrantAccountArray($resultArray);
    }

    /**
     * @dataProvider successGetGrantAccountProvider
     */
    public function testGetGrantAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getGrantAccountWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCapitalGrantAccountResponse($response);
    }

    /**
     * @dataProvider successGetGrantAccountProvider
     */
    public function testGetGrantAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        $promise = $service->getGrantAccountAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCapitalGrantAccountResponse($response);
    }

    public function testGetGrantAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantAccount('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetGrantAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new GrantAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantAccountAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetGrantAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/capital-grant-account-success.json', 200],
        ];
    }

    private function assertCapitalGrantAccountResponse(CapitalGrantAccount $response): void
    {
        self::assertInstanceOf(CapitalGrantAccount::class, $response);
        $balances = $response->getBalances();
        self::assertCount(1, $balances);
        $balance = $balances[0];
        self::assertInstanceOf(CapitalBalance::class, $balance);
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

    private function assertCapitalGrantAccountArray(array|CapitalGrantAccount $response): void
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
