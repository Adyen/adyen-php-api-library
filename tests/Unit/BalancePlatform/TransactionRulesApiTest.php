<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\CountriesRestriction;
use Adyen\Model\BalancePlatform\TotalAmountRestriction;
use Adyen\Model\BalancePlatform\TransactionRule;
use Adyen\Model\BalancePlatform\TransactionRuleEntityKey;
use Adyen\Model\BalancePlatform\TransactionRuleInfo;
use Adyen\Model\BalancePlatform\TransactionRuleInterval;
use Adyen\Model\BalancePlatform\TransactionRuleResponse;
use Adyen\Model\BalancePlatform\TransactionRuleRestrictions;
use Adyen\Service\BalancePlatform\TransactionRulesApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TransactionRulesApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $service->createTransactionRule(new TransactionRuleInfo($this->createTransactionRuleRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createLiveConfiguration(), $client);

        $service->createTransactionRule(new TransactionRuleInfo($this->createTransactionRuleRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $entityKey = (new TransactionRuleEntityKey())
            ->setEntityReference('BA_01')
            ->setEntityType('balanceAccount');

        $interval = (new TransactionRuleInterval())
            ->setType(TransactionRuleInterval::TYPE_DAILY)
            ->setTimeZone('Europe/Amsterdam');

        $countries = (new CountriesRestriction())
            ->setOperation('in')
            ->setValue(['NL', 'BE']);

        $value = (new Amount())
            ->setCurrency('EUR')
            ->setValue(10000);

        $totalAmount = (new TotalAmountRestriction())
            ->setOperation('greaterThan')
            ->setValue($value);

        $ruleRestrictions = (new TransactionRuleRestrictions())
            ->setCountries($countries)
            ->setTotalAmount($totalAmount);

        $request = (new TransactionRuleInfo())
            ->setDescription('Daily transaction limit')
            ->setEntityKey($entityKey)
            ->setInterval($interval)
            ->setOutcomeType(TransactionRuleInfo::OUTCOME_TYPE_HARD_BLOCK)
            ->setPurpose(TransactionRuleInfo::PURPOSE_INTERNAL_POLICY)
            ->setReference('RULE_01')
            ->setRequestType(TransactionRuleInfo::REQUEST_TYPE_AUTHORIZATION)
            ->setRuleRestrictions($ruleRestrictions)
            ->setStatus(TransactionRuleInfo::STATUS_ACTIVE)
            ->setType(TransactionRuleInfo::TYPE_VELOCITY);

        $response = $service->createTransactionRule($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTransactionRuleRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $params = $this->createTransactionRuleRequestData();
        $response = $service->createTransactionRule(new TransactionRuleInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransactionRuleArray($response);
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $response = $service->createTransactionRule(
            new TransactionRuleInfo($this->createTransactionRuleRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRuleArray($resultArray);
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createTransactionRuleWithHttpInfo(
            new TransactionRuleInfo($this->createTransactionRuleRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $promise = $service->createTransactionRuleAsync(
            new TransactionRuleInfo($this->createTransactionRuleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successCreateTransactionRuleProvider
     */
    public function testCreateTransactionRuleAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $promise = $service->createTransactionRuleAsyncWithHttpInfo(
            new TransactionRuleInfo($this->createTransactionRuleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRuleResponse($response);
    }

    public function testCreateTransactionRuleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->createTransactionRule(new TransactionRuleInfo($this->createTransactionRuleRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateTransactionRuleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->createTransactionRuleAsync(
                new TransactionRuleInfo($this->createTransactionRuleRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateTransactionRuleProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rule-success.json', 200],
        ];
    }

    private function createTransactionRuleRequestData(): array
    {
        return [
            'description' => 'Daily transaction limit',
            'entityKey' => [
                'entityReference' => 'BA_01',
                'entityType' => 'balanceAccount',
            ],
            'interval' => [
                'type' => 'daily',
                'timeZone' => 'Europe/Amsterdam',
            ],
            'outcomeType' => 'hardBlock',
            'purpose' => 'internalPolicy',
            'reference' => 'RULE_01',
            'requestType' => 'authorization',
            'ruleRestrictions' => [
                'countries' => [
                    'operation' => 'in',
                    'value' => [
                        'NL',
                        'BE',
                    ],
                ],
                'totalAmount' => [
                    'operation' => 'greaterThan',
                    'value' => [
                        'currency' => 'EUR',
                        'value' => 10000,
                    ],
                ],
            ],
            'status' => 'active',
            'type' => 'velocity',
        ];
    }

    /**
     * @dataProvider successDeleteTransactionRuleProvider
     */
    public function testDeleteTransactionRuleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $service->deleteTransactionRule('transactionRuleId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/transactionRules/transactionRuleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDeleteTransactionRuleProvider
     */
    public function testDeleteTransactionRuleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createLiveConfiguration(), $client);

        $service->deleteTransactionRule('transactionRuleId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/transactionRules/transactionRuleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDeleteTransactionRuleProvider
     */
    public function testDeleteTransactionRuleSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $response = $service->deleteTransactionRule('transactionRuleId');
        $this->assertTransactionRuleResponse($response);
        $this->assertTransactionRuleArray($response);
    }

    /**
     * @dataProvider successDeleteTransactionRuleProvider
     */
    public function testDeleteTransactionRuleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $response = $service->deleteTransactionRule('transactionRuleId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRuleArray($resultArray);
    }

    /**
     * @dataProvider successDeleteTransactionRuleProvider
     */
    public function testDeleteTransactionRuleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteTransactionRuleWithHttpInfo('transactionRuleId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successDeleteTransactionRuleProvider
     */
    public function testDeleteTransactionRuleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $promise = $service->deleteTransactionRuleAsync('transactionRuleId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRuleResponse($response);
    }

    public function testDeleteTransactionRuleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->deleteTransactionRule('transactionRuleId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteTransactionRuleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->deleteTransactionRuleAsync('transactionRuleId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successDeleteTransactionRuleProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rule-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTransactionRuleProvider
     */
    public function testGetTransactionRuleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $service->getTransactionRule('transactionRuleId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/transactionRules/transactionRuleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTransactionRuleProvider
     */
    public function testGetTransactionRuleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createLiveConfiguration(), $client);

        $service->getTransactionRule('transactionRuleId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/transactionRules/transactionRuleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTransactionRuleProvider
     */
    public function testGetTransactionRuleSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $response = $service->getTransactionRule('transactionRuleId');
        $this->assertGetTransactionRuleResponse($response);
        $this->assertGetTransactionRuleArray($response);
    }

    /**
     * @dataProvider successGetTransactionRuleProvider
     */
    public function testGetTransactionRuleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $response = $service->getTransactionRule('transactionRuleId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetTransactionRuleArray($resultArray);
    }

    /**
     * @dataProvider successGetTransactionRuleProvider
     */
    public function testGetTransactionRuleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTransactionRuleWithHttpInfo('transactionRuleId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successGetTransactionRuleProvider
     */
    public function testGetTransactionRuleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $promise = $service->getTransactionRuleAsync('transactionRuleId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetTransactionRuleResponse($response);
    }

    public function testGetTransactionRuleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->getTransactionRule('transactionRuleId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTransactionRuleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->getTransactionRuleAsync('transactionRuleId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTransactionRuleProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rule-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $service->updateTransactionRule(
            'transactionRuleId',
            new TransactionRuleInfo($this->updateTransactionRuleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/transactionRules/transactionRuleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createLiveConfiguration(), $client);

        $service->updateTransactionRule(
            'transactionRuleId',
            new TransactionRuleInfo($this->updateTransactionRuleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/transactionRules/transactionRuleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $entityKey = (new TransactionRuleEntityKey())
            ->setEntityReference('BA_01')
            ->setEntityType('balanceAccount');

        $interval = (new TransactionRuleInterval())
            ->setType(TransactionRuleInterval::TYPE_DAILY)
            ->setTimeZone('Europe/Amsterdam');

        $countries = (new CountriesRestriction())
            ->setOperation('in')
            ->setValue(['NL', 'BE']);

        $value = (new Amount())
            ->setCurrency('EUR')
            ->setValue(10000);

        $totalAmount = (new TotalAmountRestriction())
            ->setOperation('greaterThan')
            ->setValue($value);

        $ruleRestrictions = (new TransactionRuleRestrictions())
            ->setCountries($countries)
            ->setTotalAmount($totalAmount);

        $request = (new TransactionRuleInfo())
            ->setDescription('Daily transaction limit')
            ->setEntityKey($entityKey)
            ->setInterval($interval)
            ->setOutcomeType(TransactionRuleInfo::OUTCOME_TYPE_HARD_BLOCK)
            ->setPurpose(TransactionRuleInfo::PURPOSE_INTERNAL_POLICY)
            ->setReference('RULE_01')
            ->setRequestType(TransactionRuleInfo::REQUEST_TYPE_AUTHORIZATION)
            ->setRuleRestrictions($ruleRestrictions)
            ->setStatus(TransactionRuleInfo::STATUS_ACTIVE)
            ->setType(TransactionRuleInfo::TYPE_VELOCITY);

        $response = $service->updateTransactionRule('transactionRuleId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTransactionRuleRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $params = $this->updateTransactionRuleRequestData();
        $response = $service->updateTransactionRule('transactionRuleId', new TransactionRuleInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransactionRuleArray($response);
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $response = $service->updateTransactionRule(
            'transactionRuleId',
            new TransactionRuleInfo($this->updateTransactionRuleRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRuleArray($resultArray);
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTransactionRuleWithHttpInfo(
            'transactionRuleId',
            new TransactionRuleInfo($this->updateTransactionRuleRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $promise = $service->updateTransactionRuleAsync(
            'transactionRuleId',
            new TransactionRuleInfo($this->updateTransactionRuleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRuleResponse($response);
    }

    /**
     * @dataProvider successUpdateTransactionRuleProvider
     */
    public function testUpdateTransactionRuleAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        $promise = $service->updateTransactionRuleAsyncWithHttpInfo(
            'transactionRuleId',
            new TransactionRuleInfo($this->updateTransactionRuleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRuleResponse($response);
    }

    public function testUpdateTransactionRuleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->updateTransactionRule(
                'transactionRuleId',
                new TransactionRuleInfo($this->updateTransactionRuleRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateTransactionRuleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransactionRulesApi($this->createConfiguration(), $client);

        try {
            $service->updateTransactionRuleAsync(
                'transactionRuleId',
                new TransactionRuleInfo($this->updateTransactionRuleRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateTransactionRuleProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rule-success.json', 200],
        ];
    }

    private function updateTransactionRuleRequestData(): array
    {
        return [
            'description' => 'Daily transaction limit',
            'entityKey' => [
                'entityReference' => 'BA_01',
                'entityType' => 'balanceAccount',
            ],
            'interval' => [
                'type' => 'daily',
                'timeZone' => 'Europe/Amsterdam',
            ],
            'outcomeType' => 'hardBlock',
            'purpose' => 'internalPolicy',
            'reference' => 'RULE_01',
            'requestType' => 'authorization',
            'ruleRestrictions' => [
                'countries' => [
                    'operation' => 'in',
                    'value' => [
                        'NL',
                        'BE',
                    ],
                ],
                'totalAmount' => [
                    'operation' => 'greaterThan',
                    'value' => [
                        'currency' => 'EUR',
                        'value' => 10000,
                    ],
                ],
            ],
            'status' => 'active',
            'type' => 'velocity',
        ];
    }

    private function assertTransactionRuleResponse(TransactionRule $response): void
    {
        self::assertInstanceOf(TransactionRule::class, $response);
        self::assertSame('Daily transaction limit', $response->getDescription());
        $entityKey = $response->getEntityKey();
        self::assertInstanceOf(TransactionRuleEntityKey::class, $entityKey);
        self::assertSame('BA_01', $entityKey->getEntityReference());
        self::assertSame('balanceAccount', $entityKey->getEntityType());
        self::assertSame('RULE_01', $response->getId());
        $interval = $response->getInterval();
        self::assertInstanceOf(TransactionRuleInterval::class, $interval);
        self::assertSame(TransactionRuleInterval::TYPE_DAILY, $interval->getType());
        self::assertSame('Europe/Amsterdam', $interval->getTimeZone());
        self::assertSame(TransactionRule::OUTCOME_TYPE_HARD_BLOCK, $response->getOutcomeType());
        self::assertSame(TransactionRule::PURPOSE_INTERNAL_POLICY, $response->getPurpose());
        self::assertSame('RULE_REF_01', $response->getReference());
        self::assertSame(TransactionRule::REQUEST_TYPE_AUTHORIZATION, $response->getRequestType());
        $ruleRestrictions = $response->getRuleRestrictions();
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
        self::assertSame(TransactionRule::STATUS_ACTIVE, $response->getStatus());
        self::assertSame(TransactionRule::TYPE_VELOCITY, $response->getType());
    }

    private function assertTransactionRuleArray(array|TransactionRule $response): void
    {
        self::assertSame('Daily transaction limit', $response['description']);
        $entityKey = $response['entityKey'];
        self::assertSame('BA_01', $entityKey['entityReference']);
        self::assertSame('balanceAccount', $entityKey['entityType']);
        self::assertSame('RULE_01', $response['id']);
        $interval = $response['interval'];
        self::assertSame(TransactionRuleInterval::TYPE_DAILY, $interval['type']);
        self::assertSame('Europe/Amsterdam', $interval['timeZone']);
        self::assertSame(TransactionRule::OUTCOME_TYPE_HARD_BLOCK, $response['outcomeType']);
        self::assertSame(TransactionRule::PURPOSE_INTERNAL_POLICY, $response['purpose']);
        self::assertSame('RULE_REF_01', $response['reference']);
        self::assertSame(TransactionRule::REQUEST_TYPE_AUTHORIZATION, $response['requestType']);
        $ruleRestrictions = $response['ruleRestrictions'];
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
        self::assertSame(TransactionRule::STATUS_ACTIVE, $response['status']);
        self::assertSame(TransactionRule::TYPE_VELOCITY, $response['type']);
    }

    private function assertGetTransactionRuleResponse(TransactionRuleResponse $response): void
    {
        self::assertInstanceOf(TransactionRuleResponse::class, $response);
        $transactionRule = $response->getTransactionRule();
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

    private function assertGetTransactionRuleArray(array|TransactionRuleResponse $response): void
    {
        $transactionRule = $response['transactionRule'];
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
