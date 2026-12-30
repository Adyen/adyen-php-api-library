<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\Balance;
use Adyen\Model\BalancePlatform\BalanceAccount;
use Adyen\Model\BalancePlatform\BalanceAccountInfo;
use Adyen\Model\BalancePlatform\BalanceAccountUpdateRequest;
use Adyen\Model\BalancePlatform\Card;
use Adyen\Model\BalancePlatform\CountriesRestriction;
use Adyen\Model\BalancePlatform\Expiry;
use Adyen\Model\BalancePlatform\PaginatedPaymentInstrumentsResponse;
use Adyen\Model\BalancePlatform\PaymentInstrument;
use Adyen\Model\BalancePlatform\TotalAmountRestriction;
use Adyen\Model\BalancePlatform\TransactionRule;
use Adyen\Model\BalancePlatform\TransactionRuleEntityKey;
use Adyen\Model\BalancePlatform\TransactionRuleInterval;
use Adyen\Model\BalancePlatform\TransactionRuleRestrictions;
use Adyen\Model\BalancePlatform\TransactionRulesResponse;
use Adyen\Service\BalancePlatform\BalanceAccountsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class BalanceAccountsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $service->createBalanceAccount(new BalanceAccountInfo($this->createBalanceAccountRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createLiveConfiguration(), $client);

        $service->createBalanceAccount(new BalanceAccountInfo($this->createBalanceAccountRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $metadata = [
            'program' => 'cards',
        ];

        $request = (new BalanceAccountInfo())
            ->setAccountHolderId('AH_01')
            ->setDefaultCurrencyCode('EUR')
            ->setDescription('Primary balance account')
            ->setReference('BA_REF_01')
            ->setTimeZone('Europe/Amsterdam')
            ->setMetadata($metadata);

        $response = $service->createBalanceAccount($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createBalanceAccountRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $params = $this->createBalanceAccountRequestData();
        $response = $service->createBalanceAccount(new BalanceAccountInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountArray($response);
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->createBalanceAccount(
            new BalanceAccountInfo($this->createBalanceAccountRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountArray($resultArray);
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createBalanceAccountWithHttpInfo(
            new BalanceAccountInfo($this->createBalanceAccountRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->createBalanceAccountAsync(
            new BalanceAccountInfo($this->createBalanceAccountRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successCreateBalanceAccountProvider
     */
    public function testCreateBalanceAccountAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->createBalanceAccountAsyncWithHttpInfo(
            new BalanceAccountInfo($this->createBalanceAccountRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountResponse($response);
    }

    public function testCreateBalanceAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->createBalanceAccount(new BalanceAccountInfo($this->createBalanceAccountRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateBalanceAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->createBalanceAccountAsync(
                new BalanceAccountInfo($this->createBalanceAccountRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateBalanceAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-success.json', 200],
        ];
    }

    private function createBalanceAccountRequestData(): array
    {
        return [
            'accountHolderId' => 'AH_01',
            'defaultCurrencyCode' => 'EUR',
            'description' => 'Primary balance account',
            'reference' => 'BA_REF_01',
            'timeZone' => 'Europe/Amsterdam',
            'metadata' => [
                'program' => 'cards',
            ],
        ];
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalanceAccountProvider
     */
    public function testGetAllTransactionRulesForBalanceAccountSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $service->getAllTransactionRulesForBalanceAccount('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalanceAccountProvider
     */
    public function testGetAllTransactionRulesForBalanceAccountSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createLiveConfiguration(), $client);

        $service->getAllTransactionRulesForBalanceAccount('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalanceAccountProvider
     */
    public function testGetAllTransactionRulesForBalanceAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForBalanceAccount('id');
        $this->assertTransactionRulesResponse($response);
        $this->assertTransactionRulesArray($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalanceAccountProvider
     */
    public function testGetAllTransactionRulesForBalanceAccountSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForBalanceAccount('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRulesArray($resultArray);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalanceAccountProvider
     */
    public function testGetAllTransactionRulesForBalanceAccountSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllTransactionRulesForBalanceAccountWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRulesResponse($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalanceAccountProvider
     */
    public function testGetAllTransactionRulesForBalanceAccountAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->getAllTransactionRulesForBalanceAccountAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRulesResponse($response);
    }

    public function testGetAllTransactionRulesForBalanceAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForBalanceAccount('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllTransactionRulesForBalanceAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForBalanceAccountAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllTransactionRulesForBalanceAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rules-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetBalanceAccountProvider
     */
    public function testGetBalanceAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $service->getBalanceAccount('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceAccountProvider
     */
    public function testGetBalanceAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createLiveConfiguration(), $client);

        $service->getBalanceAccount('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceAccountProvider
     */
    public function testGetBalanceAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->getBalanceAccount('id');
        $this->assertBalanceAccountResponse($response);
        $this->assertBalanceAccountArray($response);
    }

    /**
     * @dataProvider successGetBalanceAccountProvider
     */
    public function testGetBalanceAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->getBalanceAccount('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountArray($resultArray);
    }

    /**
     * @dataProvider successGetBalanceAccountProvider
     */
    public function testGetBalanceAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBalanceAccountWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successGetBalanceAccountProvider
     */
    public function testGetBalanceAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->getBalanceAccountAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountResponse($response);
    }

    public function testGetBalanceAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceAccount('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalanceAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceAccountAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalanceAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPaymentInstrumentsLinkedToBalanceAccountProvider
     */
    public function testGetPaymentInstrumentsLinkedToBalanceAccountSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $service->getPaymentInstrumentsLinkedToBalanceAccount('id', 1, 10, 'active');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/id/paymentInstruments'
                . '?offset=1'
                . '&limit=10'
                . '&status=active',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentInstrumentsLinkedToBalanceAccountProvider
     */
    public function testGetPaymentInstrumentsLinkedToBalanceAccountSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createLiveConfiguration(), $client);

        $service->getPaymentInstrumentsLinkedToBalanceAccount('id', 1, 10, 'active');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/id/paymentInstruments'
                . '?offset=1'
                . '&limit=10'
                . '&status=active',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentInstrumentsLinkedToBalanceAccountProvider
     */
    public function testGetPaymentInstrumentsLinkedToBalanceAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->getPaymentInstrumentsLinkedToBalanceAccount('id', 1, 10, 'active');
        $this->assertPaginatedPaymentInstrumentsResponse($response);
        $this->assertPaginatedPaymentInstrumentsArray($response);
    }

    /**
     * @dataProvider successGetPaymentInstrumentsLinkedToBalanceAccountProvider
     */
    public function testGetPaymentInstrumentsLinkedToBalanceAccountSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->getPaymentInstrumentsLinkedToBalanceAccount('id', 1, 10, 'active');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaginatedPaymentInstrumentsArray($resultArray);
    }

    /**
     * @dataProvider successGetPaymentInstrumentsLinkedToBalanceAccountProvider
     */
    public function testGetPaymentInstrumentsLinkedToBalanceAccountSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPaymentInstrumentsLinkedToBalanceAccountWithHttpInfo(
            'id',
            1,
            10,
            'active'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaginatedPaymentInstrumentsResponse($response);
    }

    /**
     * @dataProvider successGetPaymentInstrumentsLinkedToBalanceAccountProvider
     */
    public function testGetPaymentInstrumentsLinkedToBalanceAccountAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->getPaymentInstrumentsLinkedToBalanceAccountAsync('id', 1, 10, 'active');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaginatedPaymentInstrumentsResponse($response);
    }

    public function testGetPaymentInstrumentsLinkedToBalanceAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentInstrumentsLinkedToBalanceAccount('id', 1, 10, 'active');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPaymentInstrumentsLinkedToBalanceAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentInstrumentsLinkedToBalanceAccountAsync('id', 1, 10, 'active')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPaymentInstrumentsLinkedToBalanceAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/paginated-payment-instruments-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $service->updateBalanceAccount(
            'id',
            new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createLiveConfiguration(), $client);

        $service->updateBalanceAccount(
            'id',
            new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $metadata = [
            'program' => 'cards',
        ];

        $request = (new BalanceAccountUpdateRequest())
            ->setDescription('Updated balance account')
            ->setReference('BA_REF_01')
            ->setStatus(BalanceAccountUpdateRequest::STATUS_ACTIVE)
            ->setMetadata($metadata);

        $response = $service->updateBalanceAccount('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateBalanceAccountRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $params = $this->updateBalanceAccountRequestData();
        $response = $service->updateBalanceAccount('id', new BalanceAccountUpdateRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountArray($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $response = $service->updateBalanceAccount(
            'id',
            new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountArray($resultArray);
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateBalanceAccountWithHttpInfo(
            'id',
            new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->updateBalanceAccountAsync(
            'id',
            new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountResponse($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountProvider
     */
    public function testUpdateBalanceAccountAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        $promise = $service->updateBalanceAccountAsyncWithHttpInfo(
            'id',
            new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountResponse($response);
    }

    public function testUpdateBalanceAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->updateBalanceAccount(
                'id',
                new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateBalanceAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalanceAccountsApi($this->createConfiguration(), $client);

        try {
            $service->updateBalanceAccountAsync(
                'id',
                new BalanceAccountUpdateRequest($this->updateBalanceAccountRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateBalanceAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-success.json', 200],
        ];
    }

    private function updateBalanceAccountRequestData(): array
    {
        return [
            'description' => 'Updated balance account',
            'reference' => 'BA_REF_01',
            'status' => 'active',
            'metadata' => [
                'program' => 'cards',
            ],
        ];
    }

    private function assertBalanceAccountResponse(BalanceAccount $response): void
    {
        self::assertInstanceOf(BalanceAccount::class, $response);
        self::assertSame('AH_01', $response->getAccountHolderId());
        $balances = $response->getBalances();
        self::assertCount(1, $balances);
        $balance = $balances[0];
        self::assertInstanceOf(Balance::class, $balance);
        self::assertSame(9000, $balance->getAvailable());
        self::assertSame(10000, $balance->getBalance());
        self::assertSame('EUR', $balance->getCurrency());
        self::assertSame(1000, $balance->getPending());
        self::assertSame(500, $balance->getPendingAvailable());
        self::assertSame(0, $balance->getReserved());
        self::assertSame('EUR', $response->getDefaultCurrencyCode());
        self::assertSame('Primary balance account', $response->getDescription());
        self::assertSame('BA_01', $response->getId());
        self::assertSame('BA_REF_01', $response->getReference());
        self::assertSame(BalanceAccount::STATUS_ACTIVE, $response->getStatus());
        self::assertSame('Europe/Amsterdam', $response->getTimeZone());
        $metadata = $response->getMetadata();
        self::assertCount(1, $metadata);
        self::assertSame('cards', $metadata['program']);
    }

    private function assertBalanceAccountArray(array|BalanceAccount $response): void
    {
        self::assertSame('AH_01', $response['accountHolderId']);
        $balances = $response['balances'];
        self::assertCount(1, $balances);
        $balance = $balances[0];
        self::assertSame(9000, $balance['available']);
        self::assertSame(10000, $balance['balance']);
        self::assertSame('EUR', $balance['currency']);
        self::assertSame(1000, $balance['pending']);
        self::assertSame(500, $balance['pendingAvailable']);
        self::assertSame(0, $balance['reserved']);
        self::assertSame('EUR', $response['defaultCurrencyCode']);
        self::assertSame('Primary balance account', $response['description']);
        self::assertSame('BA_01', $response['id']);
        self::assertSame('BA_REF_01', $response['reference']);
        self::assertSame(BalanceAccount::STATUS_ACTIVE, $response['status']);
        self::assertSame('Europe/Amsterdam', $response['timeZone']);
        $metadata = $response['metadata'];
        self::assertCount(1, $metadata);
        self::assertSame('cards', $metadata['program']);
    }

    private function assertTransactionRulesResponse(TransactionRulesResponse $response): void
    {
        self::assertInstanceOf(TransactionRulesResponse::class, $response);
        $transactionRules = $response->getTransactionRules();
        self::assertCount(1, $transactionRules);
        $transactionRule = $transactionRules[0];
        self::assertInstanceOf(TransactionRule::class, $transactionRule);
        self::assertSame('Daily transaction limit', $transactionRule->getDescription());
        $entityKey = $transactionRule->getEntityKey();
        self::assertInstanceOf(TransactionRuleEntityKey::class, $entityKey);
        self::assertSame('BA_01', $entityKey->getEntityReference());
        self::assertSame('balanceAccount', $entityKey->getEntityType());
        self::assertSame('RULE_01', $transactionRule->getId());
        $interval = $transactionRule->getInterval();
        self::assertInstanceOf(TransactionRuleInterval::class, $interval);
        self::assertSame(TransactionRuleInterval::TYPE_DAILY, $interval->getType());
        self::assertSame('Europe/Amsterdam', $interval->getTimeZone());
        self::assertSame(TransactionRule::OUTCOME_TYPE_HARD_BLOCK, $transactionRule->getOutcomeType());
        self::assertSame(TransactionRule::PURPOSE_INTERNAL_POLICY, $transactionRule->getPurpose());
        self::assertSame('RULE_REF_01', $transactionRule->getReference());
        self::assertSame(TransactionRule::REQUEST_TYPE_AUTHORIZATION, $transactionRule->getRequestType());
        $ruleRestrictions = $transactionRule->getRuleRestrictions();
        self::assertInstanceOf(TransactionRuleRestrictions::class, $ruleRestrictions);
        $countries = $ruleRestrictions->getCountries();
        self::assertInstanceOf(CountriesRestriction::class, $countries);
        self::assertSame('in', $countries->getOperation());
        $value = $countries->getValue();
        self::assertCount(2, $value);
        self::assertSame('NL', $value[0]);
        self::assertSame('BE', $value[1]);
        $totalAmount = $ruleRestrictions->getTotalAmount();
        self::assertInstanceOf(TotalAmountRestriction::class, $totalAmount);
        self::assertSame('greaterThan', $totalAmount->getOperation());
        $value2 = $totalAmount->getValue();
        self::assertInstanceOf(Amount::class, $value2);
        self::assertSame('EUR', $value2->getCurrency());
        self::assertSame(10000, $value2->getValue());
        self::assertSame(TransactionRule::STATUS_ACTIVE, $transactionRule->getStatus());
        self::assertSame(TransactionRule::TYPE_VELOCITY, $transactionRule->getType());
    }

    private function assertTransactionRulesArray(array|TransactionRulesResponse $response): void
    {
        $transactionRules = $response['transactionRules'];
        self::assertCount(1, $transactionRules);
        $transactionRule = $transactionRules[0];
        self::assertSame('Daily transaction limit', $transactionRule['description']);
        $entityKey = $transactionRule['entityKey'];
        self::assertSame('BA_01', $entityKey['entityReference']);
        self::assertSame('balanceAccount', $entityKey['entityType']);
        self::assertSame('RULE_01', $transactionRule['id']);
        $interval = $transactionRule['interval'];
        self::assertSame(TransactionRuleInterval::TYPE_DAILY, $interval['type']);
        self::assertSame('Europe/Amsterdam', $interval['timeZone']);
        self::assertSame(TransactionRule::OUTCOME_TYPE_HARD_BLOCK, $transactionRule['outcomeType']);
        self::assertSame(TransactionRule::PURPOSE_INTERNAL_POLICY, $transactionRule['purpose']);
        self::assertSame('RULE_REF_01', $transactionRule['reference']);
        self::assertSame(TransactionRule::REQUEST_TYPE_AUTHORIZATION, $transactionRule['requestType']);
        $ruleRestrictions = $transactionRule['ruleRestrictions'];
        $countries = $ruleRestrictions['countries'];
        self::assertSame('in', $countries['operation']);
        $value = $countries['value'];
        self::assertCount(2, $value);
        self::assertSame('NL', $value[0]);
        self::assertSame('BE', $value[1]);
        $totalAmount = $ruleRestrictions['totalAmount'];
        self::assertSame('greaterThan', $totalAmount['operation']);
        $value2 = $totalAmount['value'];
        self::assertSame('EUR', $value2['currency']);
        self::assertSame(10000, $value2['value']);
        self::assertSame(TransactionRule::STATUS_ACTIVE, $transactionRule['status']);
        self::assertSame(TransactionRule::TYPE_VELOCITY, $transactionRule['type']);
    }

    private function assertPaginatedPaymentInstrumentsResponse(PaginatedPaymentInstrumentsResponse $response): void
    {
        self::assertInstanceOf(PaginatedPaymentInstrumentsResponse::class, $response);
        self::assertSame(false, $response->getHasNext());
        self::assertSame(false, $response->getHasPrevious());
        $paymentInstruments = $response->getPaymentInstruments();
        self::assertCount(1, $paymentInstruments);
        $paymentInstrument = $paymentInstruments[0];
        self::assertInstanceOf(PaymentInstrument::class, $paymentInstrument);
        self::assertSame('BA_01', $paymentInstrument->getBalanceAccountId());
        $card = $paymentInstrument->getCard();
        self::assertInstanceOf(Card::class, $card);
        self::assertSame('visa', $card->getBrand());
        self::assertSame('visa', $card->getBrandVariant());
        self::assertSame('Test Cardholder', $card->getCardholderName());
        $expiration = $card->getExpiration();
        self::assertInstanceOf(Expiry::class, $expiration);
        self::assertSame('12', $expiration->getMonth());
        self::assertSame('2028', $expiration->getYear());
        self::assertSame(Card::FORM_FACTOR_VIRTUAL, $card->getFormFactor());
        self::assertSame('1111', $card->getLastFour());
        self::assertSame('singleUse', $card->getUsage());
        self::assertSame('Virtual card', $paymentInstrument->getDescription());
        self::assertSame('PI_01', $paymentInstrument->getId());
        self::assertSame('NL', $paymentInstrument->getIssuingCountryCode());
        self::assertSame('PI_REF_01', $paymentInstrument->getReference());
        self::assertSame(PaymentInstrument::STATUS_ACTIVE, $paymentInstrument->getStatus());
        self::assertSame(PaymentInstrument::TYPE_CARD, $paymentInstrument->getType());
    }

    private function assertPaginatedPaymentInstrumentsArray(array|PaginatedPaymentInstrumentsResponse $response): void
    {
        self::assertSame(false, $response['hasNext']);
        self::assertSame(false, $response['hasPrevious']);
        $paymentInstruments = $response['paymentInstruments'];
        self::assertCount(1, $paymentInstruments);
        $paymentInstrument = $paymentInstruments[0];
        self::assertSame('BA_01', $paymentInstrument['balanceAccountId']);
        $card = $paymentInstrument['card'];
        self::assertSame('visa', $card['brand']);
        self::assertSame('visa', $card['brandVariant']);
        self::assertSame('Test Cardholder', $card['cardholderName']);
        $expiration = $card['expiration'];
        self::assertSame('12', $expiration['month']);
        self::assertSame('2028', $expiration['year']);
        self::assertSame(Card::FORM_FACTOR_VIRTUAL, $card['formFactor']);
        self::assertSame('1111', $card['lastFour']);
        self::assertSame('singleUse', $card['usage']);
        self::assertSame('Virtual card', $paymentInstrument['description']);
        self::assertSame('PI_01', $paymentInstrument['id']);
        self::assertSame('NL', $paymentInstrument['issuingCountryCode']);
        self::assertSame('PI_REF_01', $paymentInstrument['reference']);
        self::assertSame(PaymentInstrument::STATUS_ACTIVE, $paymentInstrument['status']);
        self::assertSame(PaymentInstrument::TYPE_CARD, $paymentInstrument['type']);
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
