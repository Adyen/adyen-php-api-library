<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\AccountHolder;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\BalancePlatform;
use Adyen\Model\BalancePlatform\CountriesRestriction;
use Adyen\Model\BalancePlatform\PaginatedAccountHoldersResponse;
use Adyen\Model\BalancePlatform\TotalAmountRestriction;
use Adyen\Model\BalancePlatform\TransactionRule;
use Adyen\Model\BalancePlatform\TransactionRuleEntityKey;
use Adyen\Model\BalancePlatform\TransactionRuleInterval;
use Adyen\Model\BalancePlatform\TransactionRuleRestrictions;
use Adyen\Model\BalancePlatform\TransactionRulesResponse;
use Adyen\RequestOptions;
use Adyen\Service\BalancePlatform\PlatformApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class PlatformApiTest extends BaseTest
{
    /**
     * @dataProvider successGetAllAccountHoldersUnderBalancePlatformProvider
     */
    public function testGetAllAccountHoldersUnderBalancePlatformSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $service->getAllAccountHoldersUnderBalancePlatform('id', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balancePlatforms/id/accountHolders?offset=1&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllAccountHoldersUnderBalancePlatformProvider
     */
    public function testGetAllAccountHoldersUnderBalancePlatformSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PlatformApi($this->createLiveConfiguration(), $client);

        $service->getAllAccountHoldersUnderBalancePlatform('id', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balancePlatforms/id/accountHolders?offset=1&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllAccountHoldersUnderBalancePlatformProvider
     */
    public function testGetAllAccountHoldersUnderBalancePlatformSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $response = $service->getAllAccountHoldersUnderBalancePlatform('id', 1, 10);
        $this->assertPaginatedAccountHoldersResponse($response);
        $this->assertPaginatedAccountHoldersArray($response);
    }

    /**
     * @dataProvider successGetAllAccountHoldersUnderBalancePlatformProvider
     */
    public function testGetAllAccountHoldersUnderBalancePlatformSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $response = $service->getAllAccountHoldersUnderBalancePlatform('id', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaginatedAccountHoldersArray($resultArray);
    }

    /**
     * @dataProvider successGetAllAccountHoldersUnderBalancePlatformProvider
     */
    public function testGetAllAccountHoldersUnderBalancePlatformSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllAccountHoldersUnderBalancePlatformWithHttpInfo(
            'id',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaginatedAccountHoldersResponse($response);
    }

    /**
     * @dataProvider successGetAllAccountHoldersUnderBalancePlatformProvider
     */
    public function testGetAllAccountHoldersUnderBalancePlatformAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $promise = $service->getAllAccountHoldersUnderBalancePlatformAsync('id', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaginatedAccountHoldersResponse($response);
    }

    public function testGetAllAccountHoldersUnderBalancePlatformOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        try {
            $service->getAllAccountHoldersUnderBalancePlatform('id', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllAccountHoldersUnderBalancePlatformAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        try {
            $service->getAllAccountHoldersUnderBalancePlatformAsync('id', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllAccountHoldersUnderBalancePlatformProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/get-all-account-holders.json', 200],
        ];
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalancePlatformProvider
     */
    public function testGetAllTransactionRulesForBalancePlatformSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $service->getAllTransactionRulesForBalancePlatform('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balancePlatforms/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalancePlatformProvider
     */
    public function testGetAllTransactionRulesForBalancePlatformSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PlatformApi($this->createLiveConfiguration(), $client);

        $service->getAllTransactionRulesForBalancePlatform('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balancePlatforms/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalancePlatformProvider
     */
    public function testGetAllTransactionRulesForBalancePlatformSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForBalancePlatform('id');
        $this->assertTransactionRulesResponse($response);
        $this->assertTransactionRulesArray($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalancePlatformProvider
     */
    public function testGetAllTransactionRulesForBalancePlatformSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForBalancePlatform('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRulesArray($resultArray);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalancePlatformProvider
     */
    public function testGetAllTransactionRulesForBalancePlatformSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllTransactionRulesForBalancePlatformWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRulesResponse($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForBalancePlatformProvider
     */
    public function testGetAllTransactionRulesForBalancePlatformAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $promise = $service->getAllTransactionRulesForBalancePlatformAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRulesResponse($response);
    }

    public function testGetAllTransactionRulesForBalancePlatformOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForBalancePlatform('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllTransactionRulesForBalancePlatformAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForBalancePlatformAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllTransactionRulesForBalancePlatformProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rules-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetBalancePlatformProvider
     */
    public function testGetBalancePlatformSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $service->getBalancePlatform('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balancePlatforms/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalancePlatformProvider
     */
    public function testGetBalancePlatformSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PlatformApi($this->createLiveConfiguration(), $client);

        $service->getBalancePlatform('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balancePlatforms/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalancePlatformProvider
     */
    public function testGetBalancePlatformSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $response = $service->getBalancePlatform('id');
        $this->assertBalancePlatformResponse($response);
        $this->assertBalancePlatformArray($response);
    }

    /**
     * @dataProvider successGetBalancePlatformProvider
     */
    public function testGetBalancePlatformSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $response = $service->getBalancePlatform('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalancePlatformArray($resultArray);
    }

    /**
     * @dataProvider successGetBalancePlatformProvider
     */
    public function testGetBalancePlatformSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBalancePlatformWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalancePlatformResponse($response);
    }

    /**
     * @dataProvider successGetBalancePlatformProvider
     */
    public function testGetBalancePlatformAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $promise = $service->getBalancePlatformAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalancePlatformResponse($response);
    }

    public function testGetBalancePlatformOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        try {
            $service->getBalancePlatform('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalancePlatformAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        try {
            $service->getBalancePlatformAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalancePlatformProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-platform-success.json', 200],
        ];
    }

    public function testGetAllAccountHoldersUnderBalancePlatformSendsIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/get-all-account-holders.json',
            200,
            $container
        );
        $service = new PlatformApi($this->createConfiguration(), $client);

        $service->getAllAccountHoldersUnderBalancePlatform(
            'id',
            1,
            10,
            new RequestOptions(['idempotencyKey' => '01928734'])
        );

        self::assertSame('01928734', $container[0]['request']->getHeaderLine('Idempotency-Key'));
    }

    private function assertPaginatedAccountHoldersResponse(PaginatedAccountHoldersResponse $response): void
    {
        self::assertInstanceOf(PaginatedAccountHoldersResponse::class, $response);
        $accountHolders = $response->getAccountHolders();
        self::assertCount(3, $accountHolders);
        $accountHolder = $accountHolders[0];
        self::assertInstanceOf(AccountHolder::class, $accountHolder);
        self::assertSame('Test-305', $accountHolder->getDescription());
        self::assertSame('LE3227C223222D5D8S5S33M4M', $accountHolder->getLegalEntityId());
        self::assertSame('LegalEntity internal error test', $accountHolder->getReference());
        self::assertSame('AH32272223222B5GFSNSXFFL9', $accountHolder->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $accountHolder->getStatus());
        $accountHolder2 = $accountHolders[1];
        self::assertInstanceOf(AccountHolder::class, $accountHolder2);
        self::assertSame('Test-751', $accountHolder2->getDescription());
        self::assertSame('LE3227C223222D5D8S5TT3SRX', $accountHolder2->getLegalEntityId());
        self::assertSame('LegalEntity internal error test', $accountHolder2->getReference());
        self::assertSame('AH32272223222B5GFSNVGFFM7', $accountHolder2->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $accountHolder2->getStatus());
        $accountHolder3 = $accountHolders[2];
        self::assertInstanceOf(AccountHolder::class, $accountHolder3);
        self::assertSame('Explorer Holder', $accountHolder3->getDescription());
        self::assertSame('LE3227C223222D5D8S5TT3SRX', $accountHolder3->getLegalEntityId());
        self::assertSame('Account from the Explorer Holder', $accountHolder3->getReference());
        self::assertSame('AH32272223222B5GFWNRFFVR6', $accountHolder3->getId());
        self::assertSame(AccountHolder::STATUS_ACTIVE, $accountHolder3->getStatus());
        self::assertSame(true, $response->getHasNext());
        self::assertSame(true, $response->getHasPrevious());
    }

    private function assertPaginatedAccountHoldersArray(array|PaginatedAccountHoldersResponse $response): void
    {
        $accountHolders = $response['accountHolders'];
        self::assertCount(3, $accountHolders);
        $accountHolder = $accountHolders[0];
        self::assertSame('Test-305', $accountHolder['description']);
        self::assertSame('LE3227C223222D5D8S5S33M4M', $accountHolder['legalEntityId']);
        self::assertSame('LegalEntity internal error test', $accountHolder['reference']);
        self::assertSame('AH32272223222B5GFSNSXFFL9', $accountHolder['id']);
        self::assertSame(AccountHolder::STATUS_ACTIVE, $accountHolder['status']);
        $accountHolder2 = $accountHolders[1];
        self::assertSame('Test-751', $accountHolder2['description']);
        self::assertSame('LE3227C223222D5D8S5TT3SRX', $accountHolder2['legalEntityId']);
        self::assertSame('LegalEntity internal error test', $accountHolder2['reference']);
        self::assertSame('AH32272223222B5GFSNVGFFM7', $accountHolder2['id']);
        self::assertSame(AccountHolder::STATUS_ACTIVE, $accountHolder2['status']);
        $accountHolder3 = $accountHolders[2];
        self::assertSame('Explorer Holder', $accountHolder3['description']);
        self::assertSame('LE3227C223222D5D8S5TT3SRX', $accountHolder3['legalEntityId']);
        self::assertSame('Account from the Explorer Holder', $accountHolder3['reference']);
        self::assertSame('AH32272223222B5GFWNRFFVR6', $accountHolder3['id']);
        self::assertSame(AccountHolder::STATUS_ACTIVE, $accountHolder3['status']);
        self::assertSame(true, $response['hasNext']);
        self::assertSame(true, $response['hasPrevious']);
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

    private function assertBalancePlatformResponse(BalancePlatform $response): void
    {
        self::assertInstanceOf(BalancePlatform::class, $response);
        self::assertSame('Unit test configuration', $response->getDescription());
        self::assertSame('ID_01', $response->getId());
        self::assertSame('status value', $response->getStatus());
    }

    private function assertBalancePlatformArray(array|BalancePlatform $response): void
    {
        self::assertSame('Unit test configuration', $response['description']);
        self::assertSame('ID_01', $response['id']);
        self::assertSame('status value', $response['status']);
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
