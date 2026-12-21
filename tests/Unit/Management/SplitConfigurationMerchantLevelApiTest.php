<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AdditionalCommission;
use Adyen\Model\Management\Commission;
use Adyen\Model\Management\SplitConfiguration;
use Adyen\Model\Management\SplitConfigurationList;
use Adyen\Model\Management\SplitConfigurationLogic;
use Adyen\Model\Management\SplitConfigurationRule;
use Adyen\Model\Management\UpdateSplitConfigurationLogicRequest;
use Adyen\Model\Management\UpdateSplitConfigurationRequest;
use Adyen\Model\Management\UpdateSplitConfigurationRuleRequest;
use Adyen\Service\Management\SplitConfigurationMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class SplitConfigurationMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->createRule(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($this->createRuleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createRule(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($this->createRuleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $additionalCommission = (new AdditionalCommission())
            ->setBalanceAccountId('BA_01')
            ->setFixedAmount(100)
            ->setVariablePercentage(100);

        $commission = (new Commission())
            ->setFixedAmount(100)
            ->setVariablePercentage(100);

        $splitLogic = (new SplitConfigurationLogic())
            ->setAcquiringFees(SplitConfigurationLogic::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdditionalCommission($additionalCommission)
            ->setAdyenCommission(SplitConfigurationLogic::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdyenFees(SplitConfigurationLogic::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdyenMarkup(SplitConfigurationLogic::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setChargeback(SplitConfigurationLogic::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setCommission($commission);

        $request = (new SplitConfigurationRule())
            ->setCardRegion(SplitConfigurationRule::CARD_REGION_INTERNATIONAL)
            ->setCardUsageType(SplitConfigurationRule::CARD_USAGE_TYPE_COMMERCIAL)
            ->setCurrency('EUR')
            ->setFundingSource(SplitConfigurationRule::FUNDING_SOURCE_CHARGED)
            ->setPaymentMethod('paymentMethod value')
            ->setRuleId('ruleId value')
            ->setShopperInteraction(SplitConfigurationRule::SHOPPER_INTERACTION_ECOMMERCE)
            ->setSplitLogic($splitLogic);

        $response = $service->createRule('MERCHANT_01', 'splitConfigurationId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createRuleRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createRuleRequestData();
        $response = $service->createRule(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createRuleRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createRule(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($this->createRuleRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createRuleWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($this->createRuleRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createRuleAsync(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($this->createRuleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successCreateRuleProvider
     */
    public function testCreateRuleAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createRuleAsyncWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            new SplitConfigurationRule($this->createRuleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    public function testCreateRuleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createRule(
                'MERCHANT_01',
                'splitConfigurationId',
                new SplitConfigurationRule($this->createRuleRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateRuleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createRuleAsync(
                'MERCHANT_01',
                'splitConfigurationId',
                new SplitConfigurationRule($this->createRuleRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateRuleProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    private function createRuleRequestData(): array
    {
        return [
            'cardRegion' => 'international',
            'cardUsageType' => 'commercial',
            'currency' => 'EUR',
            'fundingSource' => 'charged',
            'paymentMethod' => 'paymentMethod value',
            'ruleId' => 'ruleId value',
            'shopperInteraction' => 'Ecommerce',
            'splitLogic' => [
                'acquiringFees' => 'deductFromLiableAccount',
                'additionalCommission' => [
                    'balanceAccountId' => 'BA_01',
                    'fixedAmount' => 100,
                    'variablePercentage' => 100,
                ],
                'adyenCommission' => 'deductFromLiableAccount',
                'adyenFees' => 'deductFromLiableAccount',
                'adyenMarkup' => 'deductFromLiableAccount',
                'chargeback' => 'deductFromLiableAccount',
                'commission' => [
                    'fixedAmount' => 100,
                    'variablePercentage' => 100,
                ],
            ],
        ];
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->createSplitConfiguration(
            'MERCHANT_01',
            new SplitConfiguration($this->createSplitConfigurationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createSplitConfiguration(
            'MERCHANT_01',
            new SplitConfiguration($this->createSplitConfigurationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $additionalCommission = (new AdditionalCommission())
            ->setBalanceAccountId('BA_01')
            ->setFixedAmount(100)
            ->setVariablePercentage(100);

        $commission = (new Commission())
            ->setFixedAmount(100)
            ->setVariablePercentage(100);

        $splitLogic = (new SplitConfigurationLogic())
            ->setAcquiringFees(SplitConfigurationLogic::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdditionalCommission($additionalCommission)
            ->setAdyenCommission(SplitConfigurationLogic::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdyenFees(SplitConfigurationLogic::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdyenMarkup(SplitConfigurationLogic::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setChargeback(SplitConfigurationLogic::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setCommission($commission);

        $rule = (new SplitConfigurationRule())
            ->setCardRegion(SplitConfigurationRule::CARD_REGION_INTERNATIONAL)
            ->setCardUsageType(SplitConfigurationRule::CARD_USAGE_TYPE_COMMERCIAL)
            ->setCurrency('EUR')
            ->setFundingSource(SplitConfigurationRule::FUNDING_SOURCE_CHARGED)
            ->setPaymentMethod('paymentMethod value')
            ->setRuleId('ruleId value')
            ->setShopperInteraction(SplitConfigurationRule::SHOPPER_INTERACTION_ECOMMERCE)
            ->setSplitLogic($splitLogic);

        $request = (new SplitConfiguration())
            ->setDescription('Unit test configuration')
            ->setRules([$rule])
            ->setSplitConfigurationId('splitConfigurationId value');

        $response = $service->createSplitConfiguration('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createSplitConfigurationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createSplitConfigurationRequestData();
        $response = $service->createSplitConfiguration('MERCHANT_01', new SplitConfiguration($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createSplitConfigurationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createSplitConfiguration(
            'MERCHANT_01',
            new SplitConfiguration($this->createSplitConfigurationRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createSplitConfigurationWithHttpInfo(
            'MERCHANT_01',
            new SplitConfiguration($this->createSplitConfigurationRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createSplitConfigurationAsync(
            'MERCHANT_01',
            new SplitConfiguration($this->createSplitConfigurationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successCreateSplitConfigurationProvider
     */
    public function testCreateSplitConfigurationAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createSplitConfigurationAsyncWithHttpInfo(
            'MERCHANT_01',
            new SplitConfiguration($this->createSplitConfigurationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    public function testCreateSplitConfigurationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createSplitConfiguration(
                'MERCHANT_01',
                new SplitConfiguration($this->createSplitConfigurationRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateSplitConfigurationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createSplitConfigurationAsync(
                'MERCHANT_01',
                new SplitConfiguration($this->createSplitConfigurationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateSplitConfigurationProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    private function createSplitConfigurationRequestData(): array
    {
        return [
            'description' => 'Unit test configuration',
            'rules' => [
                [
                    'cardRegion' => 'international',
                    'cardUsageType' => 'commercial',
                    'currency' => 'EUR',
                    'fundingSource' => 'charged',
                    'paymentMethod' => 'paymentMethod value',
                    'ruleId' => 'ruleId value',
                    'shopperInteraction' => 'Ecommerce',
                    'splitLogic' => [
                        'acquiringFees' => 'deductFromLiableAccount',
                        'additionalCommission' => [
                            'balanceAccountId' => 'BA_01',
                            'fixedAmount' => 100,
                            'variablePercentage' => 100,
                        ],
                        'adyenCommission' => 'deductFromLiableAccount',
                        'adyenFees' => 'deductFromLiableAccount',
                        'adyenMarkup' => 'deductFromLiableAccount',
                        'chargeback' => 'deductFromLiableAccount',
                        'commission' => [
                            'fixedAmount' => 100,
                            'variablePercentage' => 100,
                        ],
                    ],
                ],
            ],
            'splitConfigurationId' => 'splitConfigurationId value',
        ];
    }

    /**
     * @dataProvider successDeleteSplitConfigurationProvider
     */
    public function testDeleteSplitConfigurationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->deleteSplitConfiguration('MERCHANT_01', 'splitConfigurationId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDeleteSplitConfigurationProvider
     */
    public function testDeleteSplitConfigurationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteSplitConfiguration('MERCHANT_01', 'splitConfigurationId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDeleteSplitConfigurationProvider
     */
    public function testDeleteSplitConfigurationSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->deleteSplitConfiguration('MERCHANT_01', 'splitConfigurationId');
        $this->assertSplitConfigurationResponse($response);
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successDeleteSplitConfigurationProvider
     */
    public function testDeleteSplitConfigurationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->deleteSplitConfiguration('MERCHANT_01', 'splitConfigurationId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successDeleteSplitConfigurationProvider
     */
    public function testDeleteSplitConfigurationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteSplitConfigurationWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successDeleteSplitConfigurationProvider
     */
    public function testDeleteSplitConfigurationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->deleteSplitConfigurationAsync('MERCHANT_01', 'splitConfigurationId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    public function testDeleteSplitConfigurationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteSplitConfiguration('MERCHANT_01', 'splitConfigurationId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteSplitConfigurationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteSplitConfigurationAsync('MERCHANT_01', 'splitConfigurationId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successDeleteSplitConfigurationProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    /**
     * @dataProvider successDeleteSplitConfigurationRuleProvider
     */
    public function testDeleteSplitConfigurationRuleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->deleteSplitConfigurationRule('MERCHANT_01', 'splitConfigurationId', 'ruleId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId/rules/ruleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDeleteSplitConfigurationRuleProvider
     */
    public function testDeleteSplitConfigurationRuleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteSplitConfigurationRule('MERCHANT_01', 'splitConfigurationId', 'ruleId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId/rules/ruleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDeleteSplitConfigurationRuleProvider
     */
    public function testDeleteSplitConfigurationRuleSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->deleteSplitConfigurationRule('MERCHANT_01', 'splitConfigurationId', 'ruleId');
        $this->assertSplitConfigurationResponse($response);
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successDeleteSplitConfigurationRuleProvider
     */
    public function testDeleteSplitConfigurationRuleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->deleteSplitConfigurationRule('MERCHANT_01', 'splitConfigurationId', 'ruleId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successDeleteSplitConfigurationRuleProvider
     */
    public function testDeleteSplitConfigurationRuleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteSplitConfigurationRuleWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successDeleteSplitConfigurationRuleProvider
     */
    public function testDeleteSplitConfigurationRuleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->deleteSplitConfigurationRuleAsync('MERCHANT_01', 'splitConfigurationId', 'ruleId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    public function testDeleteSplitConfigurationRuleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteSplitConfigurationRule('MERCHANT_01', 'splitConfigurationId', 'ruleId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteSplitConfigurationRuleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteSplitConfigurationRuleAsync('MERCHANT_01', 'splitConfigurationId', 'ruleId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successDeleteSplitConfigurationRuleProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetSplitConfigurationProvider
     */
    public function testGetSplitConfigurationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->getSplitConfiguration('MERCHANT_01', 'splitConfigurationId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSplitConfigurationProvider
     */
    public function testGetSplitConfigurationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getSplitConfiguration('MERCHANT_01', 'splitConfigurationId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSplitConfigurationProvider
     */
    public function testGetSplitConfigurationSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getSplitConfiguration('MERCHANT_01', 'splitConfigurationId');
        $this->assertSplitConfigurationResponse($response);
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successGetSplitConfigurationProvider
     */
    public function testGetSplitConfigurationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getSplitConfiguration('MERCHANT_01', 'splitConfigurationId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successGetSplitConfigurationProvider
     */
    public function testGetSplitConfigurationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getSplitConfigurationWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successGetSplitConfigurationProvider
     */
    public function testGetSplitConfigurationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getSplitConfigurationAsync('MERCHANT_01', 'splitConfigurationId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    public function testGetSplitConfigurationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getSplitConfiguration('MERCHANT_01', 'splitConfigurationId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetSplitConfigurationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getSplitConfigurationAsync('MERCHANT_01', 'splitConfigurationId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetSplitConfigurationProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListSplitConfigurationsProvider
     */
    public function testListSplitConfigurationsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->listSplitConfigurations('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListSplitConfigurationsProvider
     */
    public function testListSplitConfigurationsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listSplitConfigurations('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListSplitConfigurationsProvider
     */
    public function testListSplitConfigurationsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listSplitConfigurations('MERCHANT_01');
        $this->assertSplitConfigurationListResponse($response);
        $this->assertSplitConfigurationListArray($response);
    }

    /**
     * @dataProvider successListSplitConfigurationsProvider
     */
    public function testListSplitConfigurationsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listSplitConfigurations('MERCHANT_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationListArray($resultArray);
    }

    /**
     * @dataProvider successListSplitConfigurationsProvider
     */
    public function testListSplitConfigurationsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listSplitConfigurationsWithHttpInfo('MERCHANT_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationListResponse($response);
    }

    /**
     * @dataProvider successListSplitConfigurationsProvider
     */
    public function testListSplitConfigurationsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listSplitConfigurationsAsync('MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationListResponse($response);
    }

    public function testListSplitConfigurationsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listSplitConfigurations('MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListSplitConfigurationsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listSplitConfigurationsAsync('MERCHANT_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListSplitConfigurationsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-split-configurations-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateSplitConditions(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId/rules/ruleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateSplitConditions(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId/rules/ruleId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new UpdateSplitConfigurationRuleRequest())
            ->setCardUsageType(UpdateSplitConfigurationRuleRequest::CARD_USAGE_TYPE_COMMERCIAL)
            ->setCurrency('EUR')
            ->setFundingSource('fundingSource value')
            ->setPaymentMethod('paymentMethod value')
            ->setShopperInteraction('shopperInteraction value');

        $response = $service->updateSplitConditions('MERCHANT_01', 'splitConfigurationId', 'ruleId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSplitConditionsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateSplitConditionsRequestData();
        $response = $service->updateSplitConditions(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSplitConditionsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateSplitConditions(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateSplitConditionsWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateSplitConditionsAsync(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitConditionsProvider
     */
    public function testUpdateSplitConditionsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateSplitConditionsAsyncWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    public function testUpdateSplitConditionsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateSplitConditions(
                'MERCHANT_01',
                'splitConfigurationId',
                'ruleId',
                new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateSplitConditionsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateSplitConditionsAsync(
                'MERCHANT_01',
                'splitConfigurationId',
                'ruleId',
                new UpdateSplitConfigurationRuleRequest($this->updateSplitConditionsRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateSplitConditionsProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    private function updateSplitConditionsRequestData(): array
    {
        return [
            'cardUsageType' => 'commercial',
            'currency' => 'EUR',
            'fundingSource' => 'fundingSource value',
            'paymentMethod' => 'paymentMethod value',
            'shopperInteraction' => 'shopperInteraction value',
        ];
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateSplitConfigurationDescription(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateSplitConfigurationDescription(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new UpdateSplitConfigurationRequest())
            ->setDescription('Unit test configuration');

        $response = $service->updateSplitConfigurationDescription(
            'MERCHANT_01',
            'splitConfigurationId',
            $request
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSplitConfigurationDescriptionRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateSplitConfigurationDescriptionRequestData();
        $response = $service->updateSplitConfigurationDescription(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSplitConfigurationDescriptionRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateSplitConfigurationDescription(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateSplitConfigurationDescriptionWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateSplitConfigurationDescriptionAsync(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitConfigurationDescriptionProvider
     */
    public function testUpdateSplitConfigurationDescriptionAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateSplitConfigurationDescriptionAsyncWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    public function testUpdateSplitConfigurationDescriptionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateSplitConfigurationDescription(
                'MERCHANT_01',
                'splitConfigurationId',
                new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateSplitConfigurationDescriptionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateSplitConfigurationDescriptionAsync(
                'MERCHANT_01',
                'splitConfigurationId',
                new UpdateSplitConfigurationRequest($this->updateSplitConfigurationDescriptionRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateSplitConfigurationDescriptionProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    private function updateSplitConfigurationDescriptionRequestData(): array
    {
        return [
            'description' => 'Unit test configuration',
        ];
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateSplitLogic(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId/rules/ruleId/splitLogic/sp'
                . 'litLogicId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateSplitLogic(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/splitConfigurations/splitConfigurationId/rules/ruleId/splitLogic/sp'
                . 'litLogicId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $additionalCommission = (new AdditionalCommission())
            ->setBalanceAccountId('BA_01')
            ->setFixedAmount(100)
            ->setVariablePercentage(100);

        $commission = (new Commission())
            ->setFixedAmount(100)
            ->setVariablePercentage(100);

        $request = (new UpdateSplitConfigurationLogicRequest())
            ->setAcquiringFees(UpdateSplitConfigurationLogicRequest::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdditionalCommission($additionalCommission)
            ->setAdyenCommission(UpdateSplitConfigurationLogicRequest::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdyenFees(UpdateSplitConfigurationLogicRequest::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setAdyenMarkup(UpdateSplitConfigurationLogicRequest::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setChargeback(UpdateSplitConfigurationLogicRequest::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT)
            ->setCommission($commission);

        $response = $service->updateSplitLogic(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            $request
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSplitLogicRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateSplitLogicRequestData();
        $response = $service->updateSplitLogic(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSplitLogicRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSplitConfigurationArray($response);
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateSplitLogic(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSplitConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateSplitLogicWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateSplitLogicAsync(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSplitConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateSplitLogicProvider
     */
    public function testUpdateSplitLogicAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateSplitLogicAsyncWithHttpInfo(
            'MERCHANT_01',
            'splitConfigurationId',
            'ruleId',
            'splitLogicId',
            new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSplitConfigurationResponse($response);
    }

    public function testUpdateSplitLogicOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateSplitLogic(
                'MERCHANT_01',
                'splitConfigurationId',
                'ruleId',
                'splitLogicId',
                new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateSplitLogicAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new SplitConfigurationMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateSplitLogicAsync(
                'MERCHANT_01',
                'splitConfigurationId',
                'ruleId',
                'splitLogicId',
                new UpdateSplitConfigurationLogicRequest($this->updateSplitLogicRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateSplitLogicProvider(): array
    {
        return [
            ['tests/Resources/Management/create-rule-success.json', 200],
        ];
    }

    private function updateSplitLogicRequestData(): array
    {
        return [
            'acquiringFees' => 'deductFromLiableAccount',
            'additionalCommission' => [
                'balanceAccountId' => 'BA_01',
                'fixedAmount' => 100,
                'variablePercentage' => 100,
            ],
            'adyenCommission' => 'deductFromLiableAccount',
            'adyenFees' => 'deductFromLiableAccount',
            'adyenMarkup' => 'deductFromLiableAccount',
            'chargeback' => 'deductFromLiableAccount',
            'commission' => [
                'fixedAmount' => 100,
                'variablePercentage' => 100,
            ],
        ];
    }

    private function assertSplitConfigurationResponse(SplitConfiguration $response): void
    {
        self::assertInstanceOf(SplitConfiguration::class, $response);
        self::assertSame('Unit test configuration', $response->getDescription());
        $rules = $response->getRules();
        self::assertCount(1, $rules);
        $rule = $rules[0];
        self::assertInstanceOf(SplitConfigurationRule::class, $rule);
        self::assertSame(SplitConfigurationRule::CARD_REGION_INTERNATIONAL, $rule->getCardRegion());
        self::assertSame(SplitConfigurationRule::CARD_USAGE_TYPE_COMMERCIAL, $rule->getCardUsageType());
        self::assertSame('EUR', $rule->getCurrency());
        self::assertSame(SplitConfigurationRule::FUNDING_SOURCE_CHARGED, $rule->getFundingSource());
        self::assertSame('paymentMethod value', $rule->getPaymentMethod());
        self::assertSame('ruleId value', $rule->getRuleId());
        self::assertSame(SplitConfigurationRule::SHOPPER_INTERACTION_ECOMMERCE, $rule->getShopperInteraction());
        $splitLogic = $rule->getSplitLogic();
        self::assertInstanceOf(SplitConfigurationLogic::class, $splitLogic);
        self::assertSame(
            SplitConfigurationLogic::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getAcquiringFees()
        );
        $additionalCommission = $splitLogic->getAdditionalCommission();
        self::assertInstanceOf(AdditionalCommission::class, $additionalCommission);
        self::assertSame('BA_01', $additionalCommission->getBalanceAccountId());
        self::assertSame(100, $additionalCommission->getFixedAmount());
        self::assertSame(100, $additionalCommission->getVariablePercentage());
        self::assertSame(
            SplitConfigurationLogic::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getAdyenCommission()
        );
        self::assertSame(SplitConfigurationLogic::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic->getAdyenFees());
        self::assertSame(
            SplitConfigurationLogic::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getAdyenMarkup()
        );
        self::assertSame(SplitConfigurationLogic::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic->getChargeback());
        $commission = $splitLogic->getCommission();
        self::assertInstanceOf(Commission::class, $commission);
        self::assertSame(100, $commission->getFixedAmount());
        self::assertSame(100, $commission->getVariablePercentage());
        self::assertSame('splitConfigurationId value', $response->getSplitConfigurationId());
    }

    private function assertSplitConfigurationArray(array|SplitConfiguration $response): void
    {
        self::assertSame('Unit test configuration', $response['description']);
        $rules = $response['rules'];
        self::assertCount(1, $rules);
        $rule = $rules[0];
        self::assertSame(SplitConfigurationRule::CARD_REGION_INTERNATIONAL, $rule['cardRegion']);
        self::assertSame(SplitConfigurationRule::CARD_USAGE_TYPE_COMMERCIAL, $rule['cardUsageType']);
        self::assertSame('EUR', $rule['currency']);
        self::assertSame(SplitConfigurationRule::FUNDING_SOURCE_CHARGED, $rule['fundingSource']);
        self::assertSame('paymentMethod value', $rule['paymentMethod']);
        self::assertSame('ruleId value', $rule['ruleId']);
        self::assertSame(SplitConfigurationRule::SHOPPER_INTERACTION_ECOMMERCE, $rule['shopperInteraction']);
        $splitLogic = $rule['splitLogic'];
        self::assertSame(
            SplitConfigurationLogic::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic['acquiringFees']
        );
        $additionalCommission = $splitLogic['additionalCommission'];
        self::assertSame('BA_01', $additionalCommission['balanceAccountId']);
        self::assertSame(100, $additionalCommission['fixedAmount']);
        self::assertSame(100, $additionalCommission['variablePercentage']);
        self::assertSame(
            SplitConfigurationLogic::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic['adyenCommission']
        );
        self::assertSame(SplitConfigurationLogic::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic['adyenFees']);
        self::assertSame(SplitConfigurationLogic::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic['adyenMarkup']);
        self::assertSame(SplitConfigurationLogic::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic['chargeback']);
        $commission = $splitLogic['commission'];
        self::assertSame(100, $commission['fixedAmount']);
        self::assertSame(100, $commission['variablePercentage']);
        self::assertSame('splitConfigurationId value', $response['splitConfigurationId']);
    }

    private function assertSplitConfigurationListResponse(SplitConfigurationList $response): void
    {
        self::assertInstanceOf(SplitConfigurationList::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(SplitConfiguration::class, $dataItem);
        self::assertSame('Unit test configuration', $dataItem->getDescription());
        $rules = $dataItem->getRules();
        self::assertCount(1, $rules);
        $rule = $rules[0];
        self::assertInstanceOf(SplitConfigurationRule::class, $rule);
        self::assertSame(SplitConfigurationRule::CARD_REGION_INTERNATIONAL, $rule->getCardRegion());
        self::assertSame(SplitConfigurationRule::CARD_USAGE_TYPE_COMMERCIAL, $rule->getCardUsageType());
        self::assertSame('EUR', $rule->getCurrency());
        self::assertSame(SplitConfigurationRule::FUNDING_SOURCE_CHARGED, $rule->getFundingSource());
        self::assertSame('paymentMethod value', $rule->getPaymentMethod());
        self::assertSame('ruleId value', $rule->getRuleId());
        self::assertSame(SplitConfigurationRule::SHOPPER_INTERACTION_ECOMMERCE, $rule->getShopperInteraction());
        $splitLogic = $rule->getSplitLogic();
        self::assertInstanceOf(SplitConfigurationLogic::class, $splitLogic);
        self::assertSame(
            SplitConfigurationLogic::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getAcquiringFees()
        );
        self::assertSame(
            SplitConfigurationLogic::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getAdyenCommission()
        );
        self::assertSame(SplitConfigurationLogic::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic->getAdyenFees());
        self::assertSame(
            SplitConfigurationLogic::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getAdyenMarkup()
        );
        self::assertSame(SplitConfigurationLogic::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic->getChargeback());
        self::assertSame(
            SplitConfigurationLogic::CHARGEBACK_COST_ALLOCATION_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic->getChargebackCostAllocation()
        );
        self::assertSame('splitConfigurationId value', $dataItem->getSplitConfigurationId());
    }

    private function assertSplitConfigurationListArray(array|SplitConfigurationList $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('Unit test configuration', $dataItem['description']);
        $rules = $dataItem['rules'];
        self::assertCount(1, $rules);
        $rule = $rules[0];
        self::assertSame(SplitConfigurationRule::CARD_REGION_INTERNATIONAL, $rule['cardRegion']);
        self::assertSame(SplitConfigurationRule::CARD_USAGE_TYPE_COMMERCIAL, $rule['cardUsageType']);
        self::assertSame('EUR', $rule['currency']);
        self::assertSame(SplitConfigurationRule::FUNDING_SOURCE_CHARGED, $rule['fundingSource']);
        self::assertSame('paymentMethod value', $rule['paymentMethod']);
        self::assertSame('ruleId value', $rule['ruleId']);
        self::assertSame(SplitConfigurationRule::SHOPPER_INTERACTION_ECOMMERCE, $rule['shopperInteraction']);
        $splitLogic = $rule['splitLogic'];
        self::assertSame(
            SplitConfigurationLogic::ACQUIRING_FEES_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic['acquiringFees']
        );
        self::assertSame(
            SplitConfigurationLogic::ADYEN_COMMISSION_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic['adyenCommission']
        );
        self::assertSame(SplitConfigurationLogic::ADYEN_FEES_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic['adyenFees']);
        self::assertSame(SplitConfigurationLogic::ADYEN_MARKUP_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic['adyenMarkup']);
        self::assertSame(SplitConfigurationLogic::CHARGEBACK_DEDUCT_FROM_LIABLE_ACCOUNT, $splitLogic['chargeback']);
        self::assertSame(
            SplitConfigurationLogic::CHARGEBACK_COST_ALLOCATION_DEDUCT_FROM_LIABLE_ACCOUNT,
            $splitLogic['chargebackCostAllocation']
        );
        self::assertSame('splitConfigurationId value', $dataItem['splitConfigurationId']);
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
