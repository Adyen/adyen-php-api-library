<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\CountriesRestriction;
use Adyen\Model\BalancePlatform\PaymentInstrumentGroup;
use Adyen\Model\BalancePlatform\PaymentInstrumentGroupInfo;
use Adyen\Model\BalancePlatform\TotalAmountRestriction;
use Adyen\Model\BalancePlatform\TransactionRule;
use Adyen\Model\BalancePlatform\TransactionRuleEntityKey;
use Adyen\Model\BalancePlatform\TransactionRuleInterval;
use Adyen\Model\BalancePlatform\TransactionRuleRestrictions;
use Adyen\Model\BalancePlatform\TransactionRulesResponse;
use Adyen\Service\BalancePlatform\PaymentInstrumentGroupsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class PaymentInstrumentGroupsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $service->createPaymentInstrumentGroup(
            new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstrumentGroups',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createLiveConfiguration(), $client);

        $service->createPaymentInstrumentGroup(
            new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstrumentGroups',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $properties = [
            'program' => 'cards',
        ];

        $request = (new PaymentInstrumentGroupInfo())
            ->setBalancePlatform('balancePlatform')
            ->setDescription('Group for issued cards')
            ->setProperties($properties)
            ->setReference('GROUP_01')
            ->setTxVariant('visa');

        $response = $service->createPaymentInstrumentGroup($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createPaymentInstrumentGroupRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPaymentInstrumentGroupResponse($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $params = $this->createPaymentInstrumentGroupRequestData();
        $response = $service->createPaymentInstrumentGroup(new PaymentInstrumentGroupInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPaymentInstrumentGroupArray($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $response = $service->createPaymentInstrumentGroup(
            new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentInstrumentGroupArray($resultArray);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createPaymentInstrumentGroupWithHttpInfo(
            new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentGroupResponse($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $promise = $service->createPaymentInstrumentGroupAsync(
            new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentInstrumentGroupResponse($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentGroupProvider
     */
    public function testCreatePaymentInstrumentGroupAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $promise = $service->createPaymentInstrumentGroupAsyncWithHttpInfo(
            new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentGroupResponse($response);
    }

    public function testCreatePaymentInstrumentGroupOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        try {
            $service->createPaymentInstrumentGroup(
                new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreatePaymentInstrumentGroupAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        try {
            $service->createPaymentInstrumentGroupAsync(
                new PaymentInstrumentGroupInfo($this->createPaymentInstrumentGroupRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreatePaymentInstrumentGroupProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payment-instruments-groups.json', 200],
        ];
    }

    private function createPaymentInstrumentGroupRequestData(): array
    {
        return [
            'balancePlatform' => 'balancePlatform',
            'description' => 'Group for issued cards',
            'properties' => [
                'program' => 'cards',
            ],
            'reference' => 'GROUP_01',
            'txVariant' => 'visa',
        ];
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentGroupProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentGroupSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $service->getAllTransactionRulesForPaymentInstrumentGroup('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstrumentGroups/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentGroupProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentGroupSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createLiveConfiguration(), $client);

        $service->getAllTransactionRulesForPaymentInstrumentGroup('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstrumentGroups/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentGroupProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentGroupSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForPaymentInstrumentGroup('id');
        $this->assertTransactionRulesResponse($response);
        $this->assertTransactionRulesArray($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentGroupProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentGroupSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForPaymentInstrumentGroup('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRulesArray($resultArray);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentGroupProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentGroupSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllTransactionRulesForPaymentInstrumentGroupWithHttpInfo(
            'id'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRulesResponse($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentGroupProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentGroupAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $promise = $service->getAllTransactionRulesForPaymentInstrumentGroupAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRulesResponse($response);
    }

    public function testGetAllTransactionRulesForPaymentInstrumentGroupOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForPaymentInstrumentGroup('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllTransactionRulesForPaymentInstrumentGroupAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForPaymentInstrumentGroupAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllTransactionRulesForPaymentInstrumentGroupProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rules-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPaymentInstrumentGroupProvider
     */
    public function testGetPaymentInstrumentGroupSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $service->getPaymentInstrumentGroup('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstrumentGroups/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentInstrumentGroupProvider
     */
    public function testGetPaymentInstrumentGroupSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentGroupsApi($this->createLiveConfiguration(), $client);

        $service->getPaymentInstrumentGroup('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstrumentGroups/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentInstrumentGroupProvider
     */
    public function testGetPaymentInstrumentGroupSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $response = $service->getPaymentInstrumentGroup('id');
        $this->assertPaymentInstrumentGroupResponse($response);
        $this->assertPaymentInstrumentGroupArray($response);
    }

    /**
     * @dataProvider successGetPaymentInstrumentGroupProvider
     */
    public function testGetPaymentInstrumentGroupSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $response = $service->getPaymentInstrumentGroup('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentInstrumentGroupArray($resultArray);
    }

    /**
     * @dataProvider successGetPaymentInstrumentGroupProvider
     */
    public function testGetPaymentInstrumentGroupSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPaymentInstrumentGroupWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentGroupResponse($response);
    }

    /**
     * @dataProvider successGetPaymentInstrumentGroupProvider
     */
    public function testGetPaymentInstrumentGroupAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        $promise = $service->getPaymentInstrumentGroupAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentInstrumentGroupResponse($response);
    }

    public function testGetPaymentInstrumentGroupOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentInstrumentGroup('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPaymentInstrumentGroupAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentGroupsApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentInstrumentGroupAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPaymentInstrumentGroupProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payment-instruments-groups.json', 200],
        ];
    }

    private function assertPaymentInstrumentGroupResponse(PaymentInstrumentGroup $response): void
    {
        self::assertInstanceOf(PaymentInstrumentGroup::class, $response);
        self::assertSame('balancePlatform', $response->getBalancePlatform());
        self::assertSame('string', $response->getDescription());
        self::assertSame('LE3227C223222D5D8S5S33M4M', $response->getId());
        $properties = $response->getProperties();
        self::assertCount(3, $properties);
        self::assertSame('string', $properties['additionalProp1']);
        self::assertSame('string', $properties['additionalProp2']);
        self::assertSame('string', $properties['additionalProp3']);
        self::assertSame('string', $response->getReference());
        self::assertSame('string', $response->getTxVariant());
    }

    private function assertPaymentInstrumentGroupArray(array|PaymentInstrumentGroup $response): void
    {
        self::assertSame('balancePlatform', $response['balancePlatform']);
        self::assertSame('string', $response['description']);
        self::assertSame('LE3227C223222D5D8S5S33M4M', $response['id']);
        $properties = $response['properties'];
        self::assertCount(3, $properties);
        self::assertSame('string', $properties['additionalProp1']);
        self::assertSame('string', $properties['additionalProp2']);
        self::assertSame('string', $properties['additionalProp3']);
        self::assertSame('string', $response['reference']);
        self::assertSame('string', $response['txVariant']);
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
