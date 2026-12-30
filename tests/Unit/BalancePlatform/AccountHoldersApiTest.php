<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\AccountHolder;
use Adyen\Model\BalancePlatform\AccountHolderCapability;
use Adyen\Model\BalancePlatform\AccountHolderInfo;
use Adyen\Model\BalancePlatform\AccountHolderUpdateRequest;
use Adyen\Model\BalancePlatform\AccountSupportingEntityCapability;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\BalanceAccountBase;
use Adyen\Model\BalancePlatform\CapabilitySettings;
use Adyen\Model\BalancePlatform\CountriesRestriction;
use Adyen\Model\BalancePlatform\GetTaxFormResponse;
use Adyen\Model\BalancePlatform\PaginatedBalanceAccountsResponse;
use Adyen\Model\BalancePlatform\Summary;
use Adyen\Model\BalancePlatform\TaxFormSummaryResponse;
use Adyen\Model\BalancePlatform\TotalAmountRestriction;
use Adyen\Model\BalancePlatform\TransactionRule;
use Adyen\Model\BalancePlatform\TransactionRuleEntityKey;
use Adyen\Model\BalancePlatform\TransactionRuleInterval;
use Adyen\Model\BalancePlatform\TransactionRuleRestrictions;
use Adyen\Model\BalancePlatform\TransactionRulesResponse;
use Adyen\Service\BalancePlatform\AccountHoldersApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class AccountHoldersApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->createAccountHolder(new AccountHolderInfo($this->createAccountHolderRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/accountHolders',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->createAccountHolder(new AccountHolderInfo($this->createAccountHolderRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/accountHolders',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $request = (new AccountHolderInfo())
            ->setDescription('Account holder used for international payments and payouts')
            ->setReference('S.Eller-001')
            ->setLegalEntityId('LE322JV223222D5GG42KN6869');

        $response = $service->createAccountHolder($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createAccountHolderRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAccountHolderResponse($response);
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $params = $this->createAccountHolderRequestData();
        $response = $service->createAccountHolder(new AccountHolderInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAccountHolderArray($response);
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->createAccountHolder(new AccountHolderInfo($this->createAccountHolderRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAccountHolderArray($resultArray);
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createAccountHolderWithHttpInfo(
            new AccountHolderInfo($this->createAccountHolderRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAccountHolderResponse($response);
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->createAccountHolderAsync(
            new AccountHolderInfo($this->createAccountHolderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAccountHolderResponse($response);
    }

    /**
     * @dataProvider successCreateAccountHolderProvider
     */
    public function testCreateAccountHolderAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->createAccountHolderAsyncWithHttpInfo(
            new AccountHolderInfo($this->createAccountHolderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAccountHolderResponse($response);
    }

    public function testCreateAccountHolderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->createAccountHolder(new AccountHolderInfo($this->createAccountHolderRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateAccountHolderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->createAccountHolderAsync(new AccountHolderInfo($this->createAccountHolderRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateAccountHolderProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/create-account-holder-response.json', 200],
        ];
    }

    private function createAccountHolderRequestData(): array
    {
        return [
            'description' => 'Account holder used for international payments and payouts',
            'reference' => 'S.Eller-001',
            'legalEntityId' => 'LE322JV223222D5GG42KN6869',
        ];
    }

    /**
     * @dataProvider successGetAccountHolderProvider
     */
    public function testGetAccountHolderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/accountHolders/AH00AH3227C223222C5GXQXF658WB00000001',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAccountHolderProvider
     */
    public function testGetAccountHolderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/accountHolders/AH00AH3227C223222C5GXQXF658WB00000001',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAccountHolderProvider
     */
    public function testGetAccountHolderSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');
        $this->assertGetAccountHolderResponse($response);
        $this->assertGetAccountHolderArray($response);
    }

    /**
     * @dataProvider successGetAccountHolderProvider
     */
    public function testGetAccountHolderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetAccountHolderArray($resultArray);
    }

    /**
     * @dataProvider successGetAccountHolderProvider
     */
    public function testGetAccountHolderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAccountHolderWithHttpInfo(
            'AH00AH3227C223222C5GXQXF658WB00000001'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetAccountHolderResponse($response);
    }

    /**
     * @dataProvider successGetAccountHolderProvider
     */
    public function testGetAccountHolderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->getAccountHolderAsync('AH00AH3227C223222C5GXQXF658WB00000001');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetAccountHolderResponse($response);
    }

    public function testGetAccountHolderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAccountHolderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getAccountHolderAsync('AH00AH3227C223222C5GXQXF658WB00000001')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAccountHolderProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/get-account-holder.json', 200],
        ];
    }

    /**
     * @dataProvider successGetAllBalanceAccountsOfAccountHolderProvider
     */
    public function testGetAllBalanceAccountsOfAccountHolderSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->getAllBalanceAccountsOfAccountHolder('id', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/accountHolders/id/balanceAccounts?offset=1&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllBalanceAccountsOfAccountHolderProvider
     */
    public function testGetAllBalanceAccountsOfAccountHolderSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->getAllBalanceAccountsOfAccountHolder('id', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/accountHolders/id/balanceAccounts?offset=1&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllBalanceAccountsOfAccountHolderProvider
     */
    public function testGetAllBalanceAccountsOfAccountHolderSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAllBalanceAccountsOfAccountHolder('id', 1, 10);
        $this->assertPaginatedBalanceAccountsResponse($response);
        $this->assertPaginatedBalanceAccountsArray($response);
    }

    /**
     * @dataProvider successGetAllBalanceAccountsOfAccountHolderProvider
     */
    public function testGetAllBalanceAccountsOfAccountHolderSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAllBalanceAccountsOfAccountHolder('id', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaginatedBalanceAccountsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllBalanceAccountsOfAccountHolderProvider
     */
    public function testGetAllBalanceAccountsOfAccountHolderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllBalanceAccountsOfAccountHolderWithHttpInfo(
            'id',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaginatedBalanceAccountsResponse($response);
    }

    /**
     * @dataProvider successGetAllBalanceAccountsOfAccountHolderProvider
     */
    public function testGetAllBalanceAccountsOfAccountHolderAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->getAllBalanceAccountsOfAccountHolderAsync('id', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaginatedBalanceAccountsResponse($response);
    }

    public function testGetAllBalanceAccountsOfAccountHolderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getAllBalanceAccountsOfAccountHolder('id', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllBalanceAccountsOfAccountHolderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getAllBalanceAccountsOfAccountHolderAsync('id', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllBalanceAccountsOfAccountHolderProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/paginated-balance-accounts-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetAllTransactionRulesForAccountHolderProvider
     */
    public function testGetAllTransactionRulesForAccountHolderSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->getAllTransactionRulesForAccountHolder('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/accountHolders/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForAccountHolderProvider
     */
    public function testGetAllTransactionRulesForAccountHolderSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->getAllTransactionRulesForAccountHolder('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/accountHolders/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForAccountHolderProvider
     */
    public function testGetAllTransactionRulesForAccountHolderSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForAccountHolder('id');
        $this->assertTransactionRulesResponse($response);
        $this->assertTransactionRulesArray($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForAccountHolderProvider
     */
    public function testGetAllTransactionRulesForAccountHolderSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForAccountHolder('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRulesArray($resultArray);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForAccountHolderProvider
     */
    public function testGetAllTransactionRulesForAccountHolderSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllTransactionRulesForAccountHolderWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRulesResponse($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForAccountHolderProvider
     */
    public function testGetAllTransactionRulesForAccountHolderAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->getAllTransactionRulesForAccountHolderAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRulesResponse($response);
    }

    public function testGetAllTransactionRulesForAccountHolderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForAccountHolder('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllTransactionRulesForAccountHolderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForAccountHolderAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllTransactionRulesForAccountHolderProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rules-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTaxFormProvider
     */
    public function testGetTaxFormSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->getTaxForm('id', 'US1099K', 2025, 'LE_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/accountHolders/id/taxForms'
                . '?formType=US1099K'
                . '&year=2025'
                . '&legalEntityId=LE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTaxFormProvider
     */
    public function testGetTaxFormSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->getTaxForm('id', 'US1099K', 2025, 'LE_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/accountHolders/id/taxForms'
                . '?formType=US1099K'
                . '&year=2025'
                . '&legalEntityId=LE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTaxFormProvider
     */
    public function testGetTaxFormSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getTaxForm('id', 'US1099K', 2025, 'LE_01');
        $this->assertGetTaxFormResponse($response);
        $this->assertGetTaxFormArray($response);
    }

    /**
     * @dataProvider successGetTaxFormProvider
     */
    public function testGetTaxFormSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getTaxForm('id', 'US1099K', 2025, 'LE_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetTaxFormArray($resultArray);
    }

    /**
     * @dataProvider successGetTaxFormProvider
     */
    public function testGetTaxFormSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTaxFormWithHttpInfo('id', 'US1099K', 2025, 'LE_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetTaxFormResponse($response);
    }

    /**
     * @dataProvider successGetTaxFormProvider
     */
    public function testGetTaxFormAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->getTaxFormAsync('id', 'US1099K', 2025, 'LE_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetTaxFormResponse($response);
    }

    public function testGetTaxFormOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getTaxForm('id', 'US1099K', 2025, 'LE_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTaxFormAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getTaxFormAsync('id', 'US1099K', 2025, 'LE_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTaxFormProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/get-tax-form-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTaxFormSummaryProvider
     */
    public function testGetTaxFormSummarySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->getTaxFormSummary('id', 'US1099K');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/accountHolders/id/taxFormSummary?formType=US1099K',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTaxFormSummaryProvider
     */
    public function testGetTaxFormSummarySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->getTaxFormSummary('id', 'US1099K');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/accountHolders/id/taxFormSummary?formType=US1099K',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTaxFormSummaryProvider
     */
    public function testGetTaxFormSummarySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getTaxFormSummary('id', 'US1099K');
        $this->assertTaxFormSummaryResponse($response);
        $this->assertTaxFormSummaryArray($response);
    }

    /**
     * @dataProvider successGetTaxFormSummaryProvider
     */
    public function testGetTaxFormSummarySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getTaxFormSummary('id', 'US1099K');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTaxFormSummaryArray($resultArray);
    }

    /**
     * @dataProvider successGetTaxFormSummaryProvider
     */
    public function testGetTaxFormSummarySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTaxFormSummaryWithHttpInfo('id', 'US1099K');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTaxFormSummaryResponse($response);
    }

    /**
     * @dataProvider successGetTaxFormSummaryProvider
     */
    public function testGetTaxFormSummaryAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->getTaxFormSummaryAsync('id', 'US1099K');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTaxFormSummaryResponse($response);
    }

    public function testGetTaxFormSummaryOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getTaxFormSummary('id', 'US1099K');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTaxFormSummaryAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->getTaxFormSummaryAsync('id', 'US1099K')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTaxFormSummaryProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/tax-form-summary-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $service->updateAccountHolder(
            'id',
            new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/accountHolders/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createLiveConfiguration(), $client);

        $service->updateAccountHolder(
            'id',
            new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/accountHolders/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $metadata = [
            'source' => 'unit-test',
        ];

        $request = (new AccountHolderUpdateRequest())
            ->setDescription('Updated account holder')
            ->setReference('S.Eller-001')
            ->setStatus(AccountHolderUpdateRequest::STATUS_ACTIVE)
            ->setMetadata($metadata);

        $response = $service->updateAccountHolder('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateAccountHolderRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateAccountHolderResponse($response);
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $params = $this->updateAccountHolderRequestData();
        $response = $service->updateAccountHolder('id', new AccountHolderUpdateRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateAccountHolderArray($response);
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->updateAccountHolder(
            'id',
            new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUpdateAccountHolderArray($resultArray);
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateAccountHolderWithHttpInfo(
            'id',
            new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateAccountHolderResponse($response);
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->updateAccountHolderAsync(
            'id',
            new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUpdateAccountHolderResponse($response);
    }

    /**
     * @dataProvider successUpdateAccountHolderProvider
     */
    public function testUpdateAccountHolderAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $promise = $service->updateAccountHolderAsyncWithHttpInfo(
            'id',
            new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateAccountHolderResponse($response);
    }

    public function testUpdateAccountHolderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->updateAccountHolder(
                'id',
                new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateAccountHolderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        try {
            $service->updateAccountHolderAsync(
                'id',
                new AccountHolderUpdateRequest($this->updateAccountHolderRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateAccountHolderProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/update-accountholder.json', 200],
        ];
    }

    private function updateAccountHolderRequestData(): array
    {
        return [
            'description' => 'Updated account holder',
            'reference' => 'S.Eller-001',
            'status' => 'active',
            'metadata' => [
                'source' => 'unit-test',
            ],
        ];
    }

    public function testGetAccountHolderAdditionalAttributesAreIgnored(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/get-account-holder-additional-attributes.json',
            200
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');

        self::assertInstanceOf(AccountHolder::class, $response);
        self::assertSame('AH3227C223222C5GXQXF658WB', $response->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response->getStatus());
        self::assertSame(
            'pending',
            $response['capabilities']['receiveFromPlatformPayments']['verificationStatus']
        );
    }

    public function testGetAccountHolderUnknownEnumValueIsStillDeserialized(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/get-account-holder-unknown-enum.json',
            200
        );
        $service = new AccountHoldersApi($this->createConfiguration(), $client);

        $response = $service->getAccountHolder('AH00AH3227C223222C5GXQXF658WB00000001');

        self::assertInstanceOf(AccountHolder::class, $response);
        self::assertSame('AH3227C223222C5GXQXF658WB', $response->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response->getStatus());
        self::assertSame(
            'this is unknown',
            $response['capabilities']['receiveFromPlatformPayments']['verificationStatus']
        );
    }

    private function assertAccountHolderResponse(AccountHolder $response): void
    {
        self::assertInstanceOf(AccountHolder::class, $response);
        self::assertSame('YOUR_BALANCE_PLATFORM', $response->getBalancePlatform());
        self::assertSame('Account holder used for international payments and payouts', $response->getDescription());
        self::assertSame('LE322JV223222D5GG42KN6869', $response->getLegalEntityId());
        self::assertSame('S.Eller-001', $response->getReference());
        $capabilities = $response->getCapabilities();
        self::assertCount(4, $capabilities);
        $receiveFromPlatformPayments = $capabilities['receiveFromPlatformPayments'];
        self::assertInstanceOf(AccountHolderCapability::class, $receiveFromPlatformPayments);
        self::assertSame(true, $receiveFromPlatformPayments->getEnabled());
        self::assertSame(true, $receiveFromPlatformPayments->getRequested());
        self::assertSame(false, $receiveFromPlatformPayments->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromPlatformPayments->getVerificationStatus()
        );
        $receiveFromBalanceAccount = $capabilities['receiveFromBalanceAccount'];
        self::assertInstanceOf(AccountHolderCapability::class, $receiveFromBalanceAccount);
        self::assertSame(true, $receiveFromBalanceAccount->getEnabled());
        self::assertSame(true, $receiveFromBalanceAccount->getRequested());
        self::assertSame(false, $receiveFromBalanceAccount->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromBalanceAccount->getVerificationStatus()
        );
        $sendToBalanceAccount = $capabilities['sendToBalanceAccount'];
        self::assertInstanceOf(AccountHolderCapability::class, $sendToBalanceAccount);
        self::assertSame(true, $sendToBalanceAccount->getEnabled());
        self::assertSame(true, $sendToBalanceAccount->getRequested());
        self::assertSame(false, $sendToBalanceAccount->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToBalanceAccount->getVerificationStatus()
        );
        $sendToTransferInstrument = $capabilities['sendToTransferInstrument'];
        self::assertInstanceOf(AccountHolderCapability::class, $sendToTransferInstrument);
        self::assertSame(true, $sendToTransferInstrument->getEnabled());
        self::assertSame(true, $sendToTransferInstrument->getRequested());
        self::assertSame(false, $sendToTransferInstrument->getAllowed());
        $requestedSettings = $sendToTransferInstrument->getRequestedSettings();
        self::assertInstanceOf(CapabilitySettings::class, $requestedSettings);
        self::assertSame(CapabilitySettings::INTERVAL_DAILY, $requestedSettings->getInterval());
        $maxAmount = $requestedSettings->getMaxAmount();
        self::assertInstanceOf(Amount::class, $maxAmount);
        self::assertSame('EUR', $maxAmount->getCurrency());
        self::assertSame(0, $maxAmount->getValue());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToTransferInstrument->getVerificationStatus()
        );
        self::assertSame('AH3227C223222H5J4DCLW9VBV', $response->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response->getStatus());
    }

    private function assertAccountHolderArray(array|AccountHolder $response): void
    {
        self::assertSame('YOUR_BALANCE_PLATFORM', $response['balancePlatform']);
        self::assertSame('Account holder used for international payments and payouts', $response['description']);
        self::assertSame('LE322JV223222D5GG42KN6869', $response['legalEntityId']);
        self::assertSame('S.Eller-001', $response['reference']);
        $capabilities = $response['capabilities'];
        self::assertCount(4, $capabilities);
        $receiveFromPlatformPayments = $capabilities['receiveFromPlatformPayments'];
        self::assertSame(true, $receiveFromPlatformPayments['enabled']);
        self::assertSame(true, $receiveFromPlatformPayments['requested']);
        self::assertSame(false, $receiveFromPlatformPayments['allowed']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromPlatformPayments['verificationStatus']
        );
        $receiveFromBalanceAccount = $capabilities['receiveFromBalanceAccount'];
        self::assertSame(true, $receiveFromBalanceAccount['enabled']);
        self::assertSame(true, $receiveFromBalanceAccount['requested']);
        self::assertSame(false, $receiveFromBalanceAccount['allowed']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromBalanceAccount['verificationStatus']
        );
        $sendToBalanceAccount = $capabilities['sendToBalanceAccount'];
        self::assertSame(true, $sendToBalanceAccount['enabled']);
        self::assertSame(true, $sendToBalanceAccount['requested']);
        self::assertSame(false, $sendToBalanceAccount['allowed']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToBalanceAccount['verificationStatus']
        );
        $sendToTransferInstrument = $capabilities['sendToTransferInstrument'];
        self::assertSame(true, $sendToTransferInstrument['enabled']);
        self::assertSame(true, $sendToTransferInstrument['requested']);
        self::assertSame(false, $sendToTransferInstrument['allowed']);
        $requestedSettings = $sendToTransferInstrument['requestedSettings'];
        self::assertSame(CapabilitySettings::INTERVAL_DAILY, $requestedSettings['interval']);
        $maxAmount = $requestedSettings['maxAmount'];
        self::assertSame('EUR', $maxAmount['currency']);
        self::assertSame(0, $maxAmount['value']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToTransferInstrument['verificationStatus']
        );
        self::assertSame('AH3227C223222H5J4DCLW9VBV', $response['id']);
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response['status']);
    }

    private function assertGetAccountHolderResponse(AccountHolder $response): void
    {
        self::assertInstanceOf(AccountHolder::class, $response);
        self::assertSame('YOUR_BALANCE_PLATFORM', $response->getBalancePlatform());
        self::assertSame('Account holder used for international payments and payouts', $response->getDescription());
        self::assertSame('LE322JV223222D5GG42KN6869', $response->getLegalEntityId());
        self::assertSame('S.Eller-001', $response->getReference());
        $capabilities = $response->getCapabilities();
        self::assertCount(4, $capabilities);
        $receiveFromPlatformPayments = $capabilities['receiveFromPlatformPayments'];
        self::assertInstanceOf(AccountHolderCapability::class, $receiveFromPlatformPayments);
        self::assertSame(true, $receiveFromPlatformPayments->getEnabled());
        self::assertSame(true, $receiveFromPlatformPayments->getRequested());
        self::assertSame(false, $receiveFromPlatformPayments->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromPlatformPayments->getVerificationStatus()
        );
        $receiveFromBalanceAccount = $capabilities['receiveFromBalanceAccount'];
        self::assertInstanceOf(AccountHolderCapability::class, $receiveFromBalanceAccount);
        self::assertSame(true, $receiveFromBalanceAccount->getEnabled());
        self::assertSame(true, $receiveFromBalanceAccount->getRequested());
        self::assertSame(false, $receiveFromBalanceAccount->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromBalanceAccount->getVerificationStatus()
        );
        $sendToBalanceAccount = $capabilities['sendToBalanceAccount'];
        self::assertInstanceOf(AccountHolderCapability::class, $sendToBalanceAccount);
        self::assertSame(true, $sendToBalanceAccount->getEnabled());
        self::assertSame(true, $sendToBalanceAccount->getRequested());
        self::assertSame(false, $sendToBalanceAccount->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToBalanceAccount->getVerificationStatus()
        );
        $sendToTransferInstrument = $capabilities['sendToTransferInstrument'];
        self::assertInstanceOf(AccountHolderCapability::class, $sendToTransferInstrument);
        self::assertSame(true, $sendToTransferInstrument->getEnabled());
        self::assertSame(true, $sendToTransferInstrument->getRequested());
        self::assertSame(false, $sendToTransferInstrument->getAllowed());
        $transferInstruments = $sendToTransferInstrument->getTransferInstruments();
        self::assertCount(1, $transferInstruments);
        $transferInstrument = $transferInstruments[0];
        self::assertInstanceOf(AccountSupportingEntityCapability::class, $transferInstrument);
        self::assertSame(true, $transferInstrument->getEnabled());
        self::assertSame(true, $transferInstrument->getRequested());
        self::assertSame(false, $transferInstrument->getAllowed());
        self::assertSame('SE322KH223222F5GXZFNM3BGP', $transferInstrument->getId());
        self::assertSame(
            AccountSupportingEntityCapability::VERIFICATION_STATUS_PENDING,
            $transferInstrument->getVerificationStatus()
        );
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToTransferInstrument->getVerificationStatus()
        );
        self::assertSame('AH3227C223222C5GXQXF658WB', $response->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response->getStatus());
    }

    private function assertGetAccountHolderArray(array|AccountHolder $response): void
    {
        self::assertSame('YOUR_BALANCE_PLATFORM', $response['balancePlatform']);
        self::assertSame('Account holder used for international payments and payouts', $response['description']);
        self::assertSame('LE322JV223222D5GG42KN6869', $response['legalEntityId']);
        self::assertSame('S.Eller-001', $response['reference']);
        $capabilities = $response['capabilities'];
        self::assertCount(4, $capabilities);
        $receiveFromPlatformPayments = $capabilities['receiveFromPlatformPayments'];
        self::assertSame(true, $receiveFromPlatformPayments['enabled']);
        self::assertSame(true, $receiveFromPlatformPayments['requested']);
        self::assertSame(false, $receiveFromPlatformPayments['allowed']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromPlatformPayments['verificationStatus']
        );
        $receiveFromBalanceAccount = $capabilities['receiveFromBalanceAccount'];
        self::assertSame(true, $receiveFromBalanceAccount['enabled']);
        self::assertSame(true, $receiveFromBalanceAccount['requested']);
        self::assertSame(false, $receiveFromBalanceAccount['allowed']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receiveFromBalanceAccount['verificationStatus']
        );
        $sendToBalanceAccount = $capabilities['sendToBalanceAccount'];
        self::assertSame(true, $sendToBalanceAccount['enabled']);
        self::assertSame(true, $sendToBalanceAccount['requested']);
        self::assertSame(false, $sendToBalanceAccount['allowed']);
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToBalanceAccount['verificationStatus']
        );
        $sendToTransferInstrument = $capabilities['sendToTransferInstrument'];
        self::assertSame(true, $sendToTransferInstrument['enabled']);
        self::assertSame(true, $sendToTransferInstrument['requested']);
        self::assertSame(false, $sendToTransferInstrument['allowed']);
        $transferInstruments = $sendToTransferInstrument['transferInstruments'];
        self::assertCount(1, $transferInstruments);
        $transferInstrument = $transferInstruments[0];
        self::assertSame(true, $transferInstrument['enabled']);
        self::assertSame(true, $transferInstrument['requested']);
        self::assertSame(false, $transferInstrument['allowed']);
        self::assertSame('SE322KH223222F5GXZFNM3BGP', $transferInstrument['id']);
        self::assertSame(
            AccountSupportingEntityCapability::VERIFICATION_STATUS_PENDING,
            $transferInstrument['verificationStatus']
        );
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $sendToTransferInstrument['verificationStatus']
        );
        self::assertSame('AH3227C223222C5GXQXF658WB', $response['id']);
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response['status']);
    }

    private function assertPaginatedBalanceAccountsResponse(PaginatedBalanceAccountsResponse $response): void
    {
        self::assertInstanceOf(PaginatedBalanceAccountsResponse::class, $response);
        $balanceAccounts = $response->getBalanceAccounts();
        self::assertCount(1, $balanceAccounts);
        $balanceAccount = $balanceAccounts[0];
        self::assertInstanceOf(BalanceAccountBase::class, $balanceAccount);
        self::assertSame('AH_01', $balanceAccount->getAccountHolderId());
        self::assertSame('EUR', $balanceAccount->getDefaultCurrencyCode());
        self::assertSame('Primary balance account', $balanceAccount->getDescription());
        self::assertSame('BA_01', $balanceAccount->getId());
        self::assertSame('BA_REF_01', $balanceAccount->getReference());
        self::assertSame(BalanceAccountBase::STATUS_ACTIVE, $balanceAccount->getStatus());
        self::assertSame('Europe/Amsterdam', $balanceAccount->getTimeZone());
        $metadata = $balanceAccount->getMetadata();
        self::assertCount(1, $metadata);
        self::assertSame('cards', $metadata['program']);
        self::assertSame(false, $response->getHasNext());
        self::assertSame(false, $response->getHasPrevious());
    }

    private function assertPaginatedBalanceAccountsArray(array|PaginatedBalanceAccountsResponse $response): void
    {
        $balanceAccounts = $response['balanceAccounts'];
        self::assertCount(1, $balanceAccounts);
        $balanceAccount = $balanceAccounts[0];
        self::assertSame('AH_01', $balanceAccount['accountHolderId']);
        self::assertSame('EUR', $balanceAccount['defaultCurrencyCode']);
        self::assertSame('Primary balance account', $balanceAccount['description']);
        self::assertSame('BA_01', $balanceAccount['id']);
        self::assertSame('BA_REF_01', $balanceAccount['reference']);
        self::assertSame(BalanceAccountBase::STATUS_ACTIVE, $balanceAccount['status']);
        self::assertSame('Europe/Amsterdam', $balanceAccount['timeZone']);
        $metadata = $balanceAccount['metadata'];
        self::assertCount(1, $metadata);
        self::assertSame('cards', $metadata['program']);
        self::assertSame(false, $response['hasNext']);
        self::assertSame(false, $response['hasPrevious']);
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

    private function assertGetTaxFormResponse(GetTaxFormResponse $response): void
    {
        self::assertInstanceOf(GetTaxFormResponse::class, $response);
        self::assertSame('JVBERi0xLjQ=', $response->getContent());
        self::assertSame(GetTaxFormResponse::CONTENT_TYPE_APPLICATION_PDF, $response->getContentType());
    }

    private function assertGetTaxFormArray(array|GetTaxFormResponse $response): void
    {
        self::assertSame('JVBERi0xLjQ=', $response['content']);
        self::assertSame(GetTaxFormResponse::CONTENT_TYPE_APPLICATION_PDF, $response['contentType']);
    }

    private function assertTaxFormSummaryResponse(TaxFormSummaryResponse $response): void
    {
        self::assertInstanceOf(TaxFormSummaryResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Summary::class, $dataItem);
        self::assertSame('LE_01', $dataItem->getLegalEntityId());
        $taxYears = $dataItem->getTaxYears();
        self::assertCount(2, $taxYears);
        self::assertSame(2024, $taxYears[0]);
        self::assertSame(2025, $taxYears[1]);
    }

    private function assertTaxFormSummaryArray(array|TaxFormSummaryResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('LE_01', $dataItem['legalEntityId']);
        $taxYears = $dataItem['taxYears'];
        self::assertCount(2, $taxYears);
        self::assertSame(2024, $taxYears[0]);
        self::assertSame(2025, $taxYears[1]);
    }

    private function assertUpdateAccountHolderResponse(AccountHolder $response): void
    {
        self::assertInstanceOf(AccountHolder::class, $response);
        self::assertSame('YOUR_BALANCE_PLATFORM', $response->getBalancePlatform());
        self::assertSame(
            'Liable account holder used for international payments and payouts',
            $response->getDescription()
        );
        self::assertSame('LE322JV223222F5GKQZZ9DS99', $response->getLegalEntityId());
        self::assertSame('S.Eller-001', $response->getReference());
        $capabilities = $response->getCapabilities();
        self::assertCount(1, $capabilities);
        $receivePayments = $capabilities['receivePayments'];
        self::assertInstanceOf(AccountHolderCapability::class, $receivePayments);
        self::assertSame(false, $receivePayments->getEnabled());
        self::assertSame(true, $receivePayments->getRequested());
        self::assertSame(false, $receivePayments->getAllowed());
        self::assertSame(
            AccountHolderCapability::VERIFICATION_STATUS_PENDING,
            $receivePayments->getVerificationStatus()
        );
        self::assertSame('AH3227C223222C5GKR23686TF', $response->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response->getStatus());
    }

    private function assertUpdateAccountHolderArray(array|AccountHolder $response): void
    {
        self::assertSame('YOUR_BALANCE_PLATFORM', $response['balancePlatform']);
        self::assertSame('Liable account holder used for international payments and payouts', $response['description']);
        self::assertSame('LE322JV223222F5GKQZZ9DS99', $response['legalEntityId']);
        self::assertSame('S.Eller-001', $response['reference']);
        $capabilities = $response['capabilities'];
        self::assertCount(1, $capabilities);
        $receivePayments = $capabilities['receivePayments'];
        self::assertSame(false, $receivePayments['enabled']);
        self::assertSame(true, $receivePayments['requested']);
        self::assertSame(false, $receivePayments['allowed']);
        self::assertSame(AccountHolderCapability::VERIFICATION_STATUS_PENDING, $receivePayments['verificationStatus']);
        self::assertSame('AH3227C223222C5GKR23686TF', $response['id']);
        self::assertSame(AccountHolder::STATUS_ACTIVE, $response['status']);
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
