<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AccelInfo;
use Adyen\Model\Management\AccelResponseInfo;
use Adyen\Model\Management\AccelUpdateInfo;
use Adyen\Model\Management\AffirmInfo;
use Adyen\Model\Management\AffirmResponseInfo;
use Adyen\Model\Management\AffirmUpdateInfo;
use Adyen\Model\Management\AfterpayTouchInfo;
use Adyen\Model\Management\AfterpayTouchResponseInfo;
use Adyen\Model\Management\AlipayPlusInfo;
use Adyen\Model\Management\AlipayPlusResponseInfo;
use Adyen\Model\Management\AmexInfo;
use Adyen\Model\Management\AmexResponseInfo;
use Adyen\Model\Management\AncvInfo;
use Adyen\Model\Management\ApplePayInfo;
use Adyen\Model\Management\ApplePayResponseInfo;
use Adyen\Model\Management\BcmcUpdateInfo;
use Adyen\Model\Management\BoncardUpdateInfo;
use Adyen\Model\Management\CartesBancairesUpdateInfo;
use Adyen\Model\Management\GenericPmWithTdiUpdateInfo;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\PaymentMethod;
use Adyen\Model\Management\PaymentMethodResponse;
use Adyen\Model\Management\PaymentMethodSetupInfo;
use Adyen\Model\Management\TransactionDescriptionInfo;
use Adyen\Model\Management\TransactionDescriptionResponseInfo;
use Adyen\Model\Management\UpdatePaymentMethodInfo;
use Adyen\Service\Management\PaymentMethodsMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class PaymentMethodsMerchantLevelApiTest extends BaseTest
{
    public function testAddApplePayDomainSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $service->addApplePayDomain(
            'MERCHANT_01',
            'paymentMethodId',
            new ApplePayInfo($this->addApplePayDomainRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/paymentMethodSettings/paymentMethodId/addApplePayDomains',
            (string) $request->getUri()
        );
    }

    public function testAddApplePayDomainSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->addApplePayDomain(
            'MERCHANT_01',
            'paymentMethodId',
            new ApplePayInfo($this->addApplePayDomainRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/paymentMethodSettings/paymentMethodId/addApplePayDomains',
            (string) $request->getUri()
        );
    }

    public function testAddApplePayDomainSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new ApplePayInfo())
            ->setDomains(['VALUE_01']);

        $service->addApplePayDomain('MERCHANT_01', 'paymentMethodId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->addApplePayDomainRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testAddApplePayDomainSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->addApplePayDomainRequestData();
        $service->addApplePayDomain('MERCHANT_01', 'paymentMethodId', new ApplePayInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->addApplePayDomainRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testAddApplePayDomainSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->addApplePayDomainWithHttpInfo(
            'MERCHANT_01',
            'paymentMethodId',
            new ApplePayInfo($this->addApplePayDomainRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testAddApplePayDomainOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->addApplePayDomain(
                'MERCHANT_01',
                'paymentMethodId',
                new ApplePayInfo($this->addApplePayDomainRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testAddApplePayDomainAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->addApplePayDomainAsync(
                'MERCHANT_01',
                'paymentMethodId',
                new ApplePayInfo($this->addApplePayDomainRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function addApplePayDomainRequestData(): array
    {
        return [
            'domains' => [
                'VALUE_01',
            ],
        ];
    }

    /**
     * @dataProvider successGetAllPaymentMethodsProvider
     */
    public function testGetAllPaymentMethodsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getAllPaymentMethods('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/paymentMethodSettings'
                . '?storeId=STORE_01'
                . '&businessLineId=BL_01'
                . '&pageSize=10'
                . '&pageNumber=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllPaymentMethodsProvider
     */
    public function testGetAllPaymentMethodsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getAllPaymentMethods('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/paymentMethodSettings'
                . '?storeId=STORE_01'
                . '&businessLineId=BL_01'
                . '&pageSize=10'
                . '&pageNumber=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllPaymentMethodsProvider
     */
    public function testGetAllPaymentMethodsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getAllPaymentMethods('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1);
        $this->assertPaymentMethodResponse($response);
        $this->assertPaymentMethodArray($response);
    }

    /**
     * @dataProvider successGetAllPaymentMethodsProvider
     */
    public function testGetAllPaymentMethodsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getAllPaymentMethods('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaymentMethodArray($resultArray);
    }

    /**
     * @dataProvider successGetAllPaymentMethodsProvider
     */
    public function testGetAllPaymentMethodsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllPaymentMethodsWithHttpInfo(
            'MERCHANT_01',
            'STORE_01',
            'BL_01',
            10,
            1
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successGetAllPaymentMethodsProvider
     */
    public function testGetAllPaymentMethodsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getAllPaymentMethodsAsync('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaymentMethodResponse($response);
    }

    public function testGetAllPaymentMethodsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getAllPaymentMethods('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllPaymentMethodsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getAllPaymentMethodsAsync('MERCHANT_01', 'STORE_01', 'BL_01', 10, 1)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllPaymentMethodsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-all-payment-methods-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetApplePayDomainsProvider
     */
    public function testGetApplePayDomainsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getApplePayDomains('MERCHANT_01', 'paymentMethodId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/paymentMethodSettings/paymentMethodId/getApplePayDomains',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApplePayDomainsProvider
     */
    public function testGetApplePayDomainsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getApplePayDomains('MERCHANT_01', 'paymentMethodId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/paymentMethodSettings/paymentMethodId/getApplePayDomains',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApplePayDomainsProvider
     */
    public function testGetApplePayDomainsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getApplePayDomains('MERCHANT_01', 'paymentMethodId');
        $this->assertApplePayResponseInfoResponse($response);
        $this->assertApplePayResponseInfoArray($response);
    }

    /**
     * @dataProvider successGetApplePayDomainsProvider
     */
    public function testGetApplePayDomainsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getApplePayDomains('MERCHANT_01', 'paymentMethodId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertApplePayResponseInfoArray($resultArray);
    }

    /**
     * @dataProvider successGetApplePayDomainsProvider
     */
    public function testGetApplePayDomainsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getApplePayDomainsWithHttpInfo(
            'MERCHANT_01',
            'paymentMethodId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertApplePayResponseInfoResponse($response);
    }

    /**
     * @dataProvider successGetApplePayDomainsProvider
     */
    public function testGetApplePayDomainsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getApplePayDomainsAsync('MERCHANT_01', 'paymentMethodId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertApplePayResponseInfoResponse($response);
    }

    public function testGetApplePayDomainsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getApplePayDomains('MERCHANT_01', 'paymentMethodId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetApplePayDomainsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getApplePayDomainsAsync('MERCHANT_01', 'paymentMethodId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetApplePayDomainsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-apple-pay-domains-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPaymentMethodDetailsProvider
     */
    public function testGetPaymentMethodDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getPaymentMethodDetails('merchantAccount', 'PM3227C223224K5FH84M8CBNH');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/merchantAccount/paymentMethodSettings/PM3227C223224K5FH84M8CBNH',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentMethodDetailsProvider
     */
    public function testGetPaymentMethodDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getPaymentMethodDetails('merchantAccount', 'PM3227C223224K5FH84M8CBNH');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/merchantAccount/paymentMethodSettings/PM3227C223224K5FH84M8CBNH',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPaymentMethodDetailsProvider
     */
    public function testGetPaymentMethodDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getPaymentMethodDetails('merchantAccount', 'PM3227C223224K5FH84M8CBNH');
        $this->assertGetPaymentMethodDetailsResponse($response);
        $this->assertGetPaymentMethodDetailsArray($response);
    }

    /**
     * @dataProvider successGetPaymentMethodDetailsProvider
     */
    public function testGetPaymentMethodDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getPaymentMethodDetails('merchantAccount', 'PM3227C223224K5FH84M8CBNH');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetPaymentMethodDetailsArray($resultArray);
    }

    /**
     * @dataProvider successGetPaymentMethodDetailsProvider
     */
    public function testGetPaymentMethodDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPaymentMethodDetailsWithHttpInfo(
            'merchantAccount',
            'PM3227C223224K5FH84M8CBNH'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetPaymentMethodDetailsResponse($response);
    }

    /**
     * @dataProvider successGetPaymentMethodDetailsProvider
     */
    public function testGetPaymentMethodDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getPaymentMethodDetailsAsync('merchantAccount', 'PM3227C223224K5FH84M8CBNH');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetPaymentMethodDetailsResponse($response);
    }

    public function testGetPaymentMethodDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentMethodDetails('merchantAccount', 'PM3227C223224K5FH84M8CBNH');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPaymentMethodDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentMethodDetailsAsync('merchantAccount', 'PM3227C223224K5FH84M8CBNH')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPaymentMethodDetailsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-payment-method-settings-success.json', 200],
        ];
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $service->requestPaymentMethod(
            'MERCHANT_01',
            new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/paymentMethodSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->requestPaymentMethod(
            'MERCHANT_01',
            new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/paymentMethodSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $transactionDescription = (new TransactionDescriptionInfo())
            ->setDoingBusinessAsName('doingBusinessAsName value')
            ->setType(TransactionDescriptionInfo::TYPE_DYNAMIC);

        $accel = (new AccelInfo())
            ->setProcessingType(AccelInfo::PROCESSING_TYPE_BILLPAY)
            ->setTransactionDescription($transactionDescription);

        $affirm = (new AffirmInfo())
            ->setPricePlan('pricePlan value')
            ->setSupportEmail('supportEmail value');

        $afterpayTouch = (new AfterpayTouchInfo())
            ->setSupportEmail('supportEmail value')
            ->setSupportUrl('supportUrl value');

        $alipayPlus = (new AlipayPlusInfo())
            ->setBranchName('branchName value')
            ->setMerchantMobileAppName('merchantMobileAppName value')
            ->setProductServiceDescription('productServiceDescription value')
            ->setSettlementCurrencyCode('settlementCurrencyCode value');

        $amex = (new AmexInfo())
            ->setMidNumber('midNumber value')
            ->setReuseMidNumber(false)
            ->setServiceLevel(AmexInfo::SERVICE_LEVEL_NO_CONTRACT);

        $ancv = (new AncvInfo())
            ->setShopId('shopId value');

        $request = (new PaymentMethodSetupInfo())
            ->setAccel($accel)
            ->setAffirm($affirm)
            ->setAfterpayTouch($afterpayTouch)
            ->setAlipayPlus($alipayPlus)
            ->setAmex($amex)
            ->setAncv($ancv)
            ->setType(PaymentMethodSetupInfo::TYPE_ABRAPETITE);

        $response = $service->requestPaymentMethod('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->requestPaymentMethodRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRequestPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->requestPaymentMethodRequestData();
        $response = $service->requestPaymentMethod('MERCHANT_01', new PaymentMethodSetupInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->requestPaymentMethodRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRequestPaymentMethodArray($response);
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->requestPaymentMethod(
            'MERCHANT_01',
            new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRequestPaymentMethodArray($resultArray);
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->requestPaymentMethodWithHttpInfo(
            'MERCHANT_01',
            new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRequestPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->requestPaymentMethodAsync(
            'MERCHANT_01',
            new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRequestPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successRequestPaymentMethodProvider
     */
    public function testRequestPaymentMethodAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->requestPaymentMethodAsyncWithHttpInfo(
            'MERCHANT_01',
            new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRequestPaymentMethodResponse($response);
    }

    public function testRequestPaymentMethodOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->requestPaymentMethod(
                'MERCHANT_01',
                new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRequestPaymentMethodAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->requestPaymentMethodAsync(
                'MERCHANT_01',
                new PaymentMethodSetupInfo($this->requestPaymentMethodRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRequestPaymentMethodProvider(): array
    {
        return [
            ['tests/Resources/Management/request-payment-method-success.json', 200],
        ];
    }

    private function requestPaymentMethodRequestData(): array
    {
        return [
            'accel' => [
                'processingType' => 'billpay',
                'transactionDescription' => [
                    'doingBusinessAsName' => 'doingBusinessAsName value',
                    'type' => 'dynamic',
                ],
            ],
            'affirm' => [
                'pricePlan' => 'pricePlan value',
                'supportEmail' => 'supportEmail value',
            ],
            'afterpayTouch' => [
                'supportEmail' => 'supportEmail value',
                'supportUrl' => 'supportUrl value',
            ],
            'alipayPlus' => [
                'branchName' => 'branchName value',
                'merchantMobileAppName' => 'merchantMobileAppName value',
                'productServiceDescription' => 'productServiceDescription value',
                'settlementCurrencyCode' => 'settlementCurrencyCode value',
            ],
            'amex' => [
                'midNumber' => 'midNumber value',
                'reuseMidNumber' => false,
                'serviceLevel' => 'noContract',
            ],
            'ancv' => [
                'shopId' => 'shopId value',
            ],
            'type' => 'abrapetite',
        ];
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $service->updatePaymentMethod(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/paymentMethodSettings/paymentMethodId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updatePaymentMethod(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/paymentMethodSettings/paymentMethodId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $transactionDescription = (new TransactionDescriptionInfo())
            ->setDoingBusinessAsName('doingBusinessAsName value')
            ->setType(TransactionDescriptionInfo::TYPE_DYNAMIC);

        $accel = (new AccelUpdateInfo())
            ->setTransactionDescription($transactionDescription);

        $affirm = (new AffirmUpdateInfo())
            ->setPricePlan('pricePlan value');

        $transactionDescription2 = (new TransactionDescriptionInfo())
            ->setDoingBusinessAsName('doingBusinessAsName value')
            ->setType(TransactionDescriptionInfo::TYPE_DYNAMIC);

        $bcmc = (new BcmcUpdateInfo())
            ->setTransactionDescription($transactionDescription2);

        $boncard = (new BoncardUpdateInfo())
            ->setTerminalId('terminalId value');

        $transactionDescription3 = (new TransactionDescriptionInfo())
            ->setDoingBusinessAsName('doingBusinessAsName value')
            ->setType(TransactionDescriptionInfo::TYPE_DYNAMIC);

        $carnet = (new GenericPmWithTdiUpdateInfo())
            ->setTransactionDescription($transactionDescription3);

        $transactionDescription4 = (new TransactionDescriptionInfo())
            ->setDoingBusinessAsName('doingBusinessAsName value')
            ->setType(TransactionDescriptionInfo::TYPE_DYNAMIC);

        $cartesBancaires = (new CartesBancairesUpdateInfo())
            ->setTransactionDescription($transactionDescription4);

        $request = (new UpdatePaymentMethodInfo())
            ->setAccel($accel)
            ->setAffirm($affirm)
            ->setBcmc($bcmc)
            ->setBoncard($boncard)
            ->setCarnet($carnet)
            ->setCartesBancaires($cartesBancaires);

        $response = $service->updatePaymentMethod('MERCHANT_01', 'paymentMethodId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updatePaymentMethodRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRequestPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updatePaymentMethodRequestData();
        $response = $service->updatePaymentMethod(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updatePaymentMethodRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRequestPaymentMethodArray($response);
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updatePaymentMethod(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRequestPaymentMethodArray($resultArray);
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updatePaymentMethodWithHttpInfo(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRequestPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updatePaymentMethodAsync(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRequestPaymentMethodResponse($response);
    }

    /**
     * @dataProvider successUpdatePaymentMethodProvider
     */
    public function testUpdatePaymentMethodAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updatePaymentMethodAsyncWithHttpInfo(
            'MERCHANT_01',
            'paymentMethodId',
            new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRequestPaymentMethodResponse($response);
    }

    public function testUpdatePaymentMethodOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updatePaymentMethod(
                'MERCHANT_01',
                'paymentMethodId',
                new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdatePaymentMethodAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PaymentMethodsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updatePaymentMethodAsync(
                'MERCHANT_01',
                'paymentMethodId',
                new UpdatePaymentMethodInfo($this->updatePaymentMethodRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdatePaymentMethodProvider(): array
    {
        return [
            ['tests/Resources/Management/request-payment-method-success.json', 200],
        ];
    }

    private function updatePaymentMethodRequestData(): array
    {
        return [
            'accel' => [
                'transactionDescription' => [
                    'doingBusinessAsName' => 'doingBusinessAsName value',
                    'type' => 'dynamic',
                ],
            ],
            'affirm' => [
                'pricePlan' => 'pricePlan value',
            ],
            'bcmc' => [
                'transactionDescription' => [
                    'doingBusinessAsName' => 'doingBusinessAsName value',
                    'type' => 'dynamic',
                ],
            ],
            'boncard' => [
                'terminalId' => 'terminalId value',
            ],
            'carnet' => [
                'transactionDescription' => [
                    'doingBusinessAsName' => 'doingBusinessAsName value',
                    'type' => 'dynamic',
                ],
            ],
            'cartesBancaires' => [
                'transactionDescription' => [
                    'doingBusinessAsName' => 'doingBusinessAsName value',
                    'type' => 'dynamic',
                ],
            ],
        ];
    }

    private function assertPaymentMethodResponse(PaymentMethodResponse $response): void
    {
        self::assertInstanceOf(PaymentMethodResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(PaginationLinks::class, $links);
        $first = $links->getFirst();
        self::assertInstanceOf(LinksElement::class, $first);
        self::assertSame('href value', $first->getHref());
        $last = $links->getLast();
        self::assertInstanceOf(LinksElement::class, $last);
        self::assertSame('href value', $last->getHref());
        $next = $links->getNext();
        self::assertInstanceOf(LinksElement::class, $next);
        self::assertSame('href value', $next->getHref());
        $prev = $links->getPrev();
        self::assertInstanceOf(LinksElement::class, $prev);
        self::assertSame('href value', $prev->getHref());
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(PaymentMethod::class, $dataItem);
        $accel = $dataItem->getAccel();
        self::assertInstanceOf(AccelResponseInfo::class, $accel);
        self::assertSame(AccelResponseInfo::NETWORK_PROCESSING_MODE_AUTH, $accel->getNetworkProcessingMode());
        self::assertSame(AccelResponseInfo::PROCESSING_TYPE_BILLPAY, $accel->getProcessingType());
        $transactionDescription = $accel->getTransactionDescription();
        self::assertInstanceOf(TransactionDescriptionResponseInfo::class, $transactionDescription);
        self::assertSame('doingBusinessAsName value', $transactionDescription->getDoingBusinessAsName());
        self::assertSame(TransactionDescriptionResponseInfo::TYPE_DYNAMIC, $transactionDescription->getType());
        $affirm = $dataItem->getAffirm();
        self::assertInstanceOf(AffirmResponseInfo::class, $affirm);
        self::assertSame('publicApiKey value', $affirm->getPublicApiKey());
        $afterpayTouch = $dataItem->getAfterpayTouch();
        self::assertInstanceOf(AfterpayTouchResponseInfo::class, $afterpayTouch);
        self::assertSame('supportEmail value', $afterpayTouch->getSupportEmail());
        self::assertSame('supportUrl value', $afterpayTouch->getSupportUrl());
        $alipayPlus = $dataItem->getAlipayPlus();
        self::assertInstanceOf(AlipayPlusResponseInfo::class, $alipayPlus);
        self::assertSame('settlementCurrencyCode value', $alipayPlus->getSettlementCurrencyCode());
        self::assertSame(true, $dataItem->getAllowed());
        $amex = $dataItem->getAmex();
        self::assertInstanceOf(AmexResponseInfo::class, $amex);
        self::assertSame('midNumber value', $amex->getMidNumber());
        self::assertSame(true, $amex->getReuseMidNumber());
        self::assertSame('serviceLevel value', $amex->getServiceLevel());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
        $typesWithErrors = $response->getTypesWithErrors();
        self::assertCount(1, $typesWithErrors);
        self::assertSame(PaymentMethodResponse::TYPES_WITH_ERRORS_IDEAL, $typesWithErrors[0]);
    }

    private function assertPaymentMethodArray(array|PaymentMethodResponse $response): void
    {
        $links = $response['links'];
        $first = $links['first'];
        self::assertSame('href value', $first['href']);
        $last = $links['last'];
        self::assertSame('href value', $last['href']);
        $next = $links['next'];
        self::assertSame('href value', $next['href']);
        $prev = $links['prev'];
        self::assertSame('href value', $prev['href']);
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $accel = $dataItem['accel'];
        self::assertSame(AccelResponseInfo::NETWORK_PROCESSING_MODE_AUTH, $accel['networkProcessingMode']);
        self::assertSame(AccelResponseInfo::PROCESSING_TYPE_BILLPAY, $accel['processingType']);
        $transactionDescription = $accel['transactionDescription'];
        self::assertSame('doingBusinessAsName value', $transactionDescription['doingBusinessAsName']);
        self::assertSame(TransactionDescriptionResponseInfo::TYPE_DYNAMIC, $transactionDescription['type']);
        $affirm = $dataItem['affirm'];
        self::assertSame('publicApiKey value', $affirm['publicApiKey']);
        $afterpayTouch = $dataItem['afterpayTouch'];
        self::assertSame('supportEmail value', $afterpayTouch['supportEmail']);
        self::assertSame('supportUrl value', $afterpayTouch['supportUrl']);
        $alipayPlus = $dataItem['alipayPlus'];
        self::assertSame('settlementCurrencyCode value', $alipayPlus['settlementCurrencyCode']);
        self::assertSame(true, $dataItem['allowed']);
        $amex = $dataItem['amex'];
        self::assertSame('midNumber value', $amex['midNumber']);
        self::assertSame(true, $amex['reuseMidNumber']);
        self::assertSame('serviceLevel value', $amex['serviceLevel']);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame(100, $response['itemsTotal']);
        self::assertSame(100, $response['pagesTotal']);
        $typesWithErrors = $response['typesWithErrors'];
        self::assertCount(1, $typesWithErrors);
        self::assertSame(PaymentMethodResponse::TYPES_WITH_ERRORS_IDEAL, $typesWithErrors[0]);
    }

    private function assertApplePayResponseInfoResponse(ApplePayResponseInfo $response): void
    {
        self::assertInstanceOf(ApplePayResponseInfo::class, $response);
        $domains = $response->getDomains();
        self::assertCount(1, $domains);
        self::assertSame('VALUE_01', $domains[0]);
    }

    private function assertApplePayResponseInfoArray(array|ApplePayResponseInfo $response): void
    {
        $domains = $response['domains'];
        self::assertCount(1, $domains);
        self::assertSame('VALUE_01', $domains[0]);
    }

    private function assertGetPaymentMethodDetailsResponse(PaymentMethod $response): void
    {
        self::assertInstanceOf(PaymentMethod::class, $response);
        self::assertSame('PM3227C223224K5FH84M8CBNH', $response->getId());
        self::assertSame('visa', $response->getType());
        $countries = $response->getCountries();
        self::assertCount(1, $countries);
        self::assertSame('US', $countries[0]);
        $currencies = $response->getCurrencies();
        self::assertCount(1, $currencies);
        self::assertSame('USD', $currencies[0]);
    }

    private function assertGetPaymentMethodDetailsArray(array|PaymentMethod $response): void
    {
        self::assertSame('PM3227C223224K5FH84M8CBNH', $response['id']);
        self::assertSame('visa', $response['type']);
        $countries = $response['countries'];
        self::assertCount(1, $countries);
        self::assertSame('US', $countries[0]);
        $currencies = $response['currencies'];
        self::assertCount(1, $currencies);
        self::assertSame('USD', $currencies[0]);
    }

    private function assertRequestPaymentMethodResponse(PaymentMethod $response): void
    {
        self::assertInstanceOf(PaymentMethod::class, $response);
        $accel = $response->getAccel();
        self::assertInstanceOf(AccelResponseInfo::class, $accel);
        self::assertSame(AccelResponseInfo::NETWORK_PROCESSING_MODE_AUTH, $accel->getNetworkProcessingMode());
        self::assertSame(AccelResponseInfo::PROCESSING_TYPE_BILLPAY, $accel->getProcessingType());
        $transactionDescription = $accel->getTransactionDescription();
        self::assertInstanceOf(TransactionDescriptionResponseInfo::class, $transactionDescription);
        self::assertSame('doingBusinessAsName value', $transactionDescription->getDoingBusinessAsName());
        self::assertSame(TransactionDescriptionResponseInfo::TYPE_DYNAMIC, $transactionDescription->getType());
        $affirm = $response->getAffirm();
        self::assertInstanceOf(AffirmResponseInfo::class, $affirm);
        self::assertSame('publicApiKey value', $affirm->getPublicApiKey());
        $afterpayTouch = $response->getAfterpayTouch();
        self::assertInstanceOf(AfterpayTouchResponseInfo::class, $afterpayTouch);
        self::assertSame('supportEmail value', $afterpayTouch->getSupportEmail());
        self::assertSame('supportUrl value', $afterpayTouch->getSupportUrl());
        $alipayPlus = $response->getAlipayPlus();
        self::assertInstanceOf(AlipayPlusResponseInfo::class, $alipayPlus);
        self::assertSame('settlementCurrencyCode value', $alipayPlus->getSettlementCurrencyCode());
        self::assertSame(true, $response->getAllowed());
        $amex = $response->getAmex();
        self::assertInstanceOf(AmexResponseInfo::class, $amex);
        self::assertSame('midNumber value', $amex->getMidNumber());
        self::assertSame(true, $amex->getReuseMidNumber());
        self::assertSame('serviceLevel value', $amex->getServiceLevel());
        self::assertSame('ID_01', $response->getId());
    }

    private function assertRequestPaymentMethodArray(array|PaymentMethod $response): void
    {
        $accel = $response['accel'];
        self::assertSame(AccelResponseInfo::NETWORK_PROCESSING_MODE_AUTH, $accel['networkProcessingMode']);
        self::assertSame(AccelResponseInfo::PROCESSING_TYPE_BILLPAY, $accel['processingType']);
        $transactionDescription = $accel['transactionDescription'];
        self::assertSame('doingBusinessAsName value', $transactionDescription['doingBusinessAsName']);
        self::assertSame(TransactionDescriptionResponseInfo::TYPE_DYNAMIC, $transactionDescription['type']);
        $affirm = $response['affirm'];
        self::assertSame('publicApiKey value', $affirm['publicApiKey']);
        $afterpayTouch = $response['afterpayTouch'];
        self::assertSame('supportEmail value', $afterpayTouch['supportEmail']);
        self::assertSame('supportUrl value', $afterpayTouch['supportUrl']);
        $alipayPlus = $response['alipayPlus'];
        self::assertSame('settlementCurrencyCode value', $alipayPlus['settlementCurrencyCode']);
        self::assertSame(true, $response['allowed']);
        $amex = $response['amex'];
        self::assertSame('midNumber value', $amex['midNumber']);
        self::assertSame(true, $amex['reuseMidNumber']);
        self::assertSame('serviceLevel value', $amex['serviceLevel']);
        self::assertSame('ID_01', $response['id']);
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
