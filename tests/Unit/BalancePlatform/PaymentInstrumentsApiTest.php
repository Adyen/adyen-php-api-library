<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\Card;
use Adyen\Model\BalancePlatform\CardInfo;
use Adyen\Model\BalancePlatform\CountriesRestriction;
use Adyen\Model\BalancePlatform\Expiry;
use Adyen\Model\BalancePlatform\ListNetworkTokensResponse;
use Adyen\Model\BalancePlatform\NetworkToken;
use Adyen\Model\BalancePlatform\NetworkTokenActivationDataRequest;
use Adyen\Model\BalancePlatform\NetworkTokenActivationDataResponse;
use Adyen\Model\BalancePlatform\PaymentInstrument;
use Adyen\Model\BalancePlatform\PaymentInstrumentInfo;
use Adyen\Model\BalancePlatform\PaymentInstrumentRevealInfo;
use Adyen\Model\BalancePlatform\PaymentInstrumentRevealRequest;
use Adyen\Model\BalancePlatform\PaymentInstrumentRevealResponse;
use Adyen\Model\BalancePlatform\PaymentInstrumentUpdateRequest;
use Adyen\Model\BalancePlatform\TotalAmountRestriction;
use Adyen\Model\BalancePlatform\TransactionRule;
use Adyen\Model\BalancePlatform\TransactionRuleEntityKey;
use Adyen\Model\BalancePlatform\TransactionRuleInterval;
use Adyen\Model\BalancePlatform\TransactionRuleRestrictions;
use Adyen\Model\BalancePlatform\TransactionRulesResponse;
use Adyen\Model\BalancePlatform\UpdatePaymentInstrument;
use Adyen\Service\BalancePlatform\PaymentInstrumentsApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class PaymentInstrumentsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->createNetworkTokenProvisioningData(
            'id',
            new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id/networkTokenActivationData',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->createNetworkTokenProvisioningData(
            'id',
            new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id/networkTokenActivationData',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $request = (new NetworkTokenActivationDataRequest())
            ->setSdkOutput('mock-sdk-output');

        $response = $service->createNetworkTokenProvisioningData('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createNetworkTokenProvisioningDataRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertNetworkTokenActivationDataResponse($response);
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $params = $this->createNetworkTokenProvisioningDataRequestData();
        $response = $service->createNetworkTokenProvisioningData(
            'id',
            new NetworkTokenActivationDataRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertNetworkTokenActivationDataArray($response);
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->createNetworkTokenProvisioningData(
            'id',
            new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertNetworkTokenActivationDataArray($resultArray);
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createNetworkTokenProvisioningDataWithHttpInfo(
            'id',
            new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertNetworkTokenActivationDataResponse($response);
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->createNetworkTokenProvisioningDataAsync(
            'id',
            new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertNetworkTokenActivationDataResponse($response);
    }

    /**
     * @dataProvider successCreateNetworkTokenProvisioningDataProvider
     */
    public function testCreateNetworkTokenProvisioningDataAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->createNetworkTokenProvisioningDataAsyncWithHttpInfo(
            'id',
            new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertNetworkTokenActivationDataResponse($response);
    }

    public function testCreateNetworkTokenProvisioningDataOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->createNetworkTokenProvisioningData(
                'id',
                new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateNetworkTokenProvisioningDataAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->createNetworkTokenProvisioningDataAsync(
                'id',
                new NetworkTokenActivationDataRequest($this->createNetworkTokenProvisioningDataRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateNetworkTokenProvisioningDataProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/network-token-activation-data-response-success.json', 200],
        ];
    }

    private function createNetworkTokenProvisioningDataRequestData(): array
    {
        return [
            'sdkOutput' => 'mock-sdk-output',
        ];
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->createPaymentInstrument(new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->createPaymentInstrument(new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $card = (new CardInfo())
            ->setBrand('visa')
            ->setBrandVariant('visa')
            ->setCardholderName('Test Cardholder')
            ->setFormFactor(CardInfo::FORM_FACTOR_VIRTUAL)
            ->setUsage('singleUse');

        $request = (new PaymentInstrumentInfo())
            ->setBalanceAccountId('BA_01')
            ->setCard($card)
            ->setDescription('Virtual card')
            ->setIssuingCountryCode('NL')
            ->setReference('PI_REF_01')
            ->setStatus(PaymentInstrumentInfo::STATUS_ACTIVE)
            ->setType(PaymentInstrumentInfo::TYPE_CARD);

        $response = $service->createPaymentInstrument($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createPaymentInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $params = $this->createPaymentInstrumentRequestData();
        $response = $service->createPaymentInstrument(new PaymentInstrumentInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPaymentInstrumentArray($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->createPaymentInstrument(
            new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentInstrumentArray($resultArray);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createPaymentInstrumentWithHttpInfo(
            new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->createPaymentInstrumentAsync(
            new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successCreatePaymentInstrumentProvider
     */
    public function testCreatePaymentInstrumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->createPaymentInstrumentAsyncWithHttpInfo(
            new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentResponse($response);
    }

    public function testCreatePaymentInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->createPaymentInstrument(new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreatePaymentInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->createPaymentInstrumentAsync(
                new PaymentInstrumentInfo($this->createPaymentInstrumentRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreatePaymentInstrumentProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payment-instrument-success.json', 200],
        ];
    }

    private function createPaymentInstrumentRequestData(): array
    {
        return [
            'balanceAccountId' => 'BA_01',
            'card' => [
                'brand' => 'visa',
                'brandVariant' => 'visa',
                'cardholderName' => 'Test Cardholder',
                'formFactor' => 'virtual',
                'usage' => 'singleUse',
            ],
            'description' => 'Virtual card',
            'issuingCountryCode' => 'NL',
            'reference' => 'PI_REF_01',
            'status' => 'active',
            'type' => 'card',
        ];
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->getAllTransactionRulesForPaymentInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->getAllTransactionRulesForPaymentInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id/transactionRules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForPaymentInstrument('id');
        $this->assertTransactionRulesResponse($response);
        $this->assertTransactionRulesArray($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getAllTransactionRulesForPaymentInstrument('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransactionRulesArray($resultArray);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllTransactionRulesForPaymentInstrumentWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransactionRulesResponse($response);
    }

    /**
     * @dataProvider successGetAllTransactionRulesForPaymentInstrumentProvider
     */
    public function testGetAllTransactionRulesForPaymentInstrumentAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->getAllTransactionRulesForPaymentInstrumentAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransactionRulesResponse($response);
    }

    public function testGetAllTransactionRulesForPaymentInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForPaymentInstrument('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllTransactionRulesForPaymentInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getAllTransactionRulesForPaymentInstrumentAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllTransactionRulesForPaymentInstrumentProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transaction-rules-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetNetworkTokenActivationDataProvider
     */
    public function testGetNetworkTokenActivationDataSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->getNetworkTokenActivationData('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id/networkTokenActivationData',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetNetworkTokenActivationDataProvider
     */
    public function testGetNetworkTokenActivationDataSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->getNetworkTokenActivationData('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id/networkTokenActivationData',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetNetworkTokenActivationDataProvider
     */
    public function testGetNetworkTokenActivationDataSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getNetworkTokenActivationData('id');
        $this->assertNetworkTokenActivationDataResponse($response);
        $this->assertNetworkTokenActivationDataArray($response);
    }

    /**
     * @dataProvider successGetNetworkTokenActivationDataProvider
     */
    public function testGetNetworkTokenActivationDataSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getNetworkTokenActivationData('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertNetworkTokenActivationDataArray($resultArray);
    }

    /**
     * @dataProvider successGetNetworkTokenActivationDataProvider
     */
    public function testGetNetworkTokenActivationDataSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getNetworkTokenActivationDataWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertNetworkTokenActivationDataResponse($response);
    }

    /**
     * @dataProvider successGetNetworkTokenActivationDataProvider
     */
    public function testGetNetworkTokenActivationDataAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->getNetworkTokenActivationDataAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertNetworkTokenActivationDataResponse($response);
    }

    public function testGetNetworkTokenActivationDataOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getNetworkTokenActivationData('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetNetworkTokenActivationDataAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getNetworkTokenActivationDataAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetNetworkTokenActivationDataProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/network-token-activation-data-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPanOfPaymentInstrumentProvider
     */
    public function testGetPanOfPaymentInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->getPanOfPaymentInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id/reveal',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPanOfPaymentInstrumentProvider
     */
    public function testGetPanOfPaymentInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->getPanOfPaymentInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id/reveal',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPanOfPaymentInstrumentProvider
     */
    public function testGetPanOfPaymentInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getPanOfPaymentInstrument('id');
        $this->assertPaymentInstrumentRevealInfoResponse($response);
        $this->assertPaymentInstrumentRevealInfoArray($response);
    }

    /**
     * @dataProvider successGetPanOfPaymentInstrumentProvider
     */
    public function testGetPanOfPaymentInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getPanOfPaymentInstrument('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentInstrumentRevealInfoArray($resultArray);
    }

    /**
     * @dataProvider successGetPanOfPaymentInstrumentProvider
     */
    public function testGetPanOfPaymentInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPanOfPaymentInstrumentWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentRevealInfoResponse($response);
    }

    /**
     * @dataProvider successGetPanOfPaymentInstrumentProvider
     */
    public function testGetPanOfPaymentInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->getPanOfPaymentInstrumentAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentInstrumentRevealInfoResponse($response);
    }

    public function testGetPanOfPaymentInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getPanOfPaymentInstrument('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPanOfPaymentInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getPanOfPaymentInstrumentAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPanOfPaymentInstrumentProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payment-instrument-reveal-info-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPaymentInstrumentProvider
     */
    public function testGetPaymentInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->getPaymentInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentInstrumentProvider
     */
    public function testGetPaymentInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->getPaymentInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentInstrumentProvider
     */
    public function testGetPaymentInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getPaymentInstrument('id');
        $this->assertPaymentInstrumentResponse($response);
        $this->assertPaymentInstrumentArray($response);
    }

    /**
     * @dataProvider successGetPaymentInstrumentProvider
     */
    public function testGetPaymentInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getPaymentInstrument('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentInstrumentArray($resultArray);
    }

    /**
     * @dataProvider successGetPaymentInstrumentProvider
     */
    public function testGetPaymentInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPaymentInstrumentWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successGetPaymentInstrumentProvider
     */
    public function testGetPaymentInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->getPaymentInstrumentAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentInstrumentResponse($response);
    }

    public function testGetPaymentInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentInstrument('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPaymentInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentInstrumentAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPaymentInstrumentProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payment-instrument-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListNetworkTokensProvider
     */
    public function testListNetworkTokensSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->listNetworkTokens('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id/networkTokens',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListNetworkTokensProvider
     */
    public function testListNetworkTokensSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->listNetworkTokens('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id/networkTokens',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListNetworkTokensProvider
     */
    public function testListNetworkTokensSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->listNetworkTokens('id');
        $this->assertListNetworkTokensResponse($response);
        $this->assertListNetworkTokensArray($response);
    }

    /**
     * @dataProvider successListNetworkTokensProvider
     */
    public function testListNetworkTokensSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->listNetworkTokens('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListNetworkTokensArray($resultArray);
    }

    /**
     * @dataProvider successListNetworkTokensProvider
     */
    public function testListNetworkTokensSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listNetworkTokensWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListNetworkTokensResponse($response);
    }

    /**
     * @dataProvider successListNetworkTokensProvider
     */
    public function testListNetworkTokensAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->listNetworkTokensAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListNetworkTokensResponse($response);
    }

    public function testListNetworkTokensOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->listNetworkTokens('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListNetworkTokensAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->listNetworkTokensAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListNetworkTokensProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/list-network-tokens-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->revealDataOfPaymentInstrument(
            new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/reveal',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->revealDataOfPaymentInstrument(
            new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/reveal',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $request = (new PaymentInstrumentRevealRequest())
            ->setEncryptedKey('mock-encrypted-key')
            ->setPaymentInstrumentId('PI_01');

        $response = $service->revealDataOfPaymentInstrument($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->revealDataOfPaymentInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPaymentInstrumentRevealResponse($response);
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $params = $this->revealDataOfPaymentInstrumentRequestData();
        $response = $service->revealDataOfPaymentInstrument(new PaymentInstrumentRevealRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPaymentInstrumentRevealArray($response);
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->revealDataOfPaymentInstrument(
            new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentInstrumentRevealArray($resultArray);
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->revealDataOfPaymentInstrumentWithHttpInfo(
            new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentRevealResponse($response);
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->revealDataOfPaymentInstrumentAsync(
            new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentInstrumentRevealResponse($response);
    }

    /**
     * @dataProvider successRevealDataOfPaymentInstrumentProvider
     */
    public function testRevealDataOfPaymentInstrumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->revealDataOfPaymentInstrumentAsyncWithHttpInfo(
            new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentInstrumentRevealResponse($response);
    }

    public function testRevealDataOfPaymentInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->revealDataOfPaymentInstrument(
                new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRevealDataOfPaymentInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->revealDataOfPaymentInstrumentAsync(
                new PaymentInstrumentRevealRequest($this->revealDataOfPaymentInstrumentRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRevealDataOfPaymentInstrumentProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payment-instrument-reveal-response-success.json', 200],
        ];
    }

    private function revealDataOfPaymentInstrumentRequestData(): array
    {
        return [
            'encryptedKey' => 'mock-encrypted-key',
            'paymentInstrumentId' => 'PI_01',
        ];
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $service->updatePaymentInstrument(
            'id',
            new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/paymentInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->updatePaymentInstrument(
            'id',
            new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/paymentInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $request = (new PaymentInstrumentUpdateRequest())
            ->setBalanceAccountId('BA_01')
            ->setStatus(PaymentInstrumentUpdateRequest::STATUS_SUSPENDED)
            ->setStatusComment('Temporarily suspended')
            ->setStatusReason(PaymentInstrumentUpdateRequest::STATUS_REASON_OTHER);

        $response = $service->updatePaymentInstrument('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updatePaymentInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdatePaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $params = $this->updatePaymentInstrumentRequestData();
        $response = $service->updatePaymentInstrument('id', new PaymentInstrumentUpdateRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdatePaymentInstrumentArray($response);
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->updatePaymentInstrument(
            'id',
            new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUpdatePaymentInstrumentArray($resultArray);
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updatePaymentInstrumentWithHttpInfo(
            'id',
            new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdatePaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->updatePaymentInstrumentAsync(
            'id',
            new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUpdatePaymentInstrumentResponse($response);
    }

    /**
     * @dataProvider successUpdatePaymentInstrumentProvider
     */
    public function testUpdatePaymentInstrumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->updatePaymentInstrumentAsyncWithHttpInfo(
            'id',
            new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdatePaymentInstrumentResponse($response);
    }

    public function testUpdatePaymentInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->updatePaymentInstrument(
                'id',
                new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdatePaymentInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new PaymentInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->updatePaymentInstrumentAsync(
                'id',
                new PaymentInstrumentUpdateRequest($this->updatePaymentInstrumentRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdatePaymentInstrumentProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/update-payment-instrument-success.json', 200],
        ];
    }

    private function updatePaymentInstrumentRequestData(): array
    {
        return [
            'balanceAccountId' => 'BA_01',
            'status' => 'suspended',
            'statusComment' => 'Temporarily suspended',
            'statusReason' => 'other',
        ];
    }

    private function assertNetworkTokenActivationDataResponse(NetworkTokenActivationDataResponse $response): void
    {
        self::assertInstanceOf(NetworkTokenActivationDataResponse::class, $response);
        self::assertSame('mock-sdk-input', $response->getSdkInput());
    }

    private function assertNetworkTokenActivationDataArray(array|NetworkTokenActivationDataResponse $response): void
    {
        self::assertSame('mock-sdk-input', $response['sdkInput']);
    }

    private function assertPaymentInstrumentResponse(PaymentInstrument $response): void
    {
        self::assertInstanceOf(PaymentInstrument::class, $response);
        self::assertSame('BA_01', $response->getBalanceAccountId());
        $card = $response->getCard();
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
        self::assertSame('Virtual card', $response->getDescription());
        self::assertSame('PI_01', $response->getId());
        self::assertSame('NL', $response->getIssuingCountryCode());
        self::assertSame('PI_REF_01', $response->getReference());
        self::assertSame(PaymentInstrument::STATUS_ACTIVE, $response->getStatus());
        self::assertSame(PaymentInstrument::TYPE_CARD, $response->getType());
    }

    private function assertPaymentInstrumentArray(array|PaymentInstrument $response): void
    {
        self::assertSame('BA_01', $response['balanceAccountId']);
        $card = $response['card'];
        self::assertSame('visa', $card['brand']);
        self::assertSame('visa', $card['brandVariant']);
        self::assertSame('Test Cardholder', $card['cardholderName']);
        $expiration = $card['expiration'];
        self::assertSame('12', $expiration['month']);
        self::assertSame('2028', $expiration['year']);
        self::assertSame(Card::FORM_FACTOR_VIRTUAL, $card['formFactor']);
        self::assertSame('1111', $card['lastFour']);
        self::assertSame('singleUse', $card['usage']);
        self::assertSame('Virtual card', $response['description']);
        self::assertSame('PI_01', $response['id']);
        self::assertSame('NL', $response['issuingCountryCode']);
        self::assertSame('PI_REF_01', $response['reference']);
        self::assertSame(PaymentInstrument::STATUS_ACTIVE, $response['status']);
        self::assertSame(PaymentInstrument::TYPE_CARD, $response['type']);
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

    private function assertPaymentInstrumentRevealInfoResponse(PaymentInstrumentRevealInfo $response): void
    {
        self::assertInstanceOf(PaymentInstrumentRevealInfo::class, $response);
        self::assertSame('123', $response->getCvc());
        $expiration = $response->getExpiration();
        self::assertInstanceOf(Expiry::class, $expiration);
        self::assertSame('12', $expiration->getMonth());
        self::assertSame('2028', $expiration->getYear());
        self::assertSame('4111111111111111', $response->getPan());
    }

    private function assertPaymentInstrumentRevealInfoArray(array|PaymentInstrumentRevealInfo $response): void
    {
        self::assertSame('123', $response['cvc']);
        $expiration = $response['expiration'];
        self::assertSame('12', $expiration['month']);
        self::assertSame('2028', $expiration['year']);
        self::assertSame('4111111111111111', $response['pan']);
    }

    private function assertListNetworkTokensResponse(ListNetworkTokensResponse $response): void
    {
        self::assertInstanceOf(ListNetworkTokensResponse::class, $response);
        $networkTokens = $response->getNetworkTokens();
        self::assertCount(1, $networkTokens);
        $networkToken = $networkTokens[0];
        self::assertInstanceOf(NetworkToken::class, $networkToken);
        self::assertSame('visa', $networkToken->getBrandVariant());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $networkToken->getCreationDate());
        self::assertSame('NT_01', $networkToken->getId());
        self::assertSame('PI_01', $networkToken->getPaymentInstrumentId());
        self::assertSame(NetworkToken::STATUS_ACTIVE, $networkToken->getStatus());
        self::assertSame('1234', $networkToken->getTokenLastFour());
        self::assertSame('networkToken', $networkToken->getType());
    }

    private function assertListNetworkTokensArray(array|ListNetworkTokensResponse $response): void
    {
        $networkTokens = $response['networkTokens'];
        self::assertCount(1, $networkTokens);
        $networkToken = $networkTokens[0];
        self::assertSame('visa', $networkToken['brandVariant']);
        self::assertSame('NT_01', $networkToken['id']);
        self::assertSame('PI_01', $networkToken['paymentInstrumentId']);
        self::assertSame(NetworkToken::STATUS_ACTIVE, $networkToken['status']);
        self::assertSame('1234', $networkToken['tokenLastFour']);
        self::assertSame('networkToken', $networkToken['type']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $networkToken['creationDate']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $networkToken['creationDate']);
        }
    }

    private function assertPaymentInstrumentRevealResponse(PaymentInstrumentRevealResponse $response): void
    {
        self::assertInstanceOf(PaymentInstrumentRevealResponse::class, $response);
        self::assertSame('mock-encrypted-data', $response->getEncryptedData());
    }

    private function assertPaymentInstrumentRevealArray(array|PaymentInstrumentRevealResponse $response): void
    {
        self::assertSame('mock-encrypted-data', $response['encryptedData']);
    }

    private function assertUpdatePaymentInstrumentResponse(UpdatePaymentInstrument $response): void
    {
        self::assertInstanceOf(UpdatePaymentInstrument::class, $response);
        self::assertSame('BA_01', $response->getBalanceAccountId());
        self::assertSame('Virtual card', $response->getDescription());
        self::assertSame('PI_01', $response->getId());
        self::assertSame(UpdatePaymentInstrument::STATUS_SUSPENDED, $response->getStatus());
        self::assertSame('Temporarily suspended', $response->getStatusComment());
        self::assertSame(UpdatePaymentInstrument::STATUS_REASON_OTHER, $response->getStatusReason());
        self::assertSame(UpdatePaymentInstrument::TYPE_CARD, $response->getType());
    }

    private function assertUpdatePaymentInstrumentArray(array|UpdatePaymentInstrument $response): void
    {
        self::assertSame('BA_01', $response['balanceAccountId']);
        self::assertSame('Virtual card', $response['description']);
        self::assertSame('PI_01', $response['id']);
        self::assertSame(UpdatePaymentInstrument::STATUS_SUSPENDED, $response['status']);
        self::assertSame('Temporarily suspended', $response['statusComment']);
        self::assertSame(UpdatePaymentInstrument::STATUS_REASON_OTHER, $response['statusReason']);
        self::assertSame(UpdatePaymentInstrument::TYPE_CARD, $response['type']);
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
