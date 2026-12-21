<?php
/**
 *                       ######
 *                       ######
 * ############    ####( ######  #####. ######  ############   ############
 * #############  #####( ######  #####. ######  #############  #############
 *        ######  #####( ######  #####. ######  #####  ######  #####  ######
 * ###### ######  #####( ######  #####. ######  #####  #####   #####  ######
 * ###### ######  #####( ######  #####. ######  #####          #####  ######
 * #############  #############  #############  #############  #####  ######
 *  ############   ############  #############   ############  #####  ######
 *                                      ######
 *                               #############
 *                               ############
 *
 * Adyen API Library for PHP
 *
 * Copyright (c) 2020 Adyen B.V.
 * This file is open source and available under the MIT license.
 * See the LICENSE file for more info.
 *
 */

namespace Adyen\Tests\Unit\Checkout;

use Adyen\Configuration;
use Adyen\Environment;
use Adyen\Exception\AdyenException;
use Adyen\Model\Checkout\Amount;
use Adyen\Model\Checkout\ApplePaySessionRequest;
use Adyen\Model\Checkout\CalculateTaxRequest;
use Adyen\Model\Checkout\CalculateTaxResponse;
use Adyen\Model\Checkout\CalculationType;
use Adyen\Model\Checkout\LrsContext;
use Adyen\Model\Checkout\PaypalUpdateOrderRequest;
use Adyen\Model\Checkout\RemittancePurpose;
use Adyen\Model\Checkout\ShopperTaxIdentification;
use Adyen\Model\Checkout\SublimitStatus;
use Adyen\Model\Checkout\TaxableAmount;
use Adyen\Model\Checkout\TaxCalculation;
use Adyen\Model\Checkout\TaxCalculationContext;
use Adyen\Model\Checkout\TaxIdentificationType;
use Adyen\Model\Checkout\TaxVerificationResult;
use Adyen\Model\Checkout\UtilityRequest;
use Adyen\Model\Checkout\ValidateShopperIdRequest;
use Adyen\Model\Checkout\VerifiedShopperTaxIdentification;
use Adyen\Model\Checkout\VerifyShopperTaxIdentificationRequest;
use Adyen\Model\Checkout\VerifyShopperTaxIdentificationResponse;
use Adyen\Service\Checkout\UtilityApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class UtilityApiTest extends BaseTest
{
    public function testOriginKeysSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/originKeys-success.json',
            200,
            $container
        );
        $service = new UtilityApi($this->createConfiguration(), $client);

        $service->originKeys(new UtilityRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/originKeys', (string) $request->getUri());
    }

    public function testOriginKeysSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/originKeys-success.json',
            200,
            $container
        );
        $service = new UtilityApi($this->createLiveConfiguration(), $client);

        $service->originKeys(new UtilityRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/originKeys',
            (string) $request->getUri()
        );
    }

    public function testOriginKeysOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->originKeys(new UtilityRequest());
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testOriginKeysAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->originKeysAsync(new UtilityRequest())->wait();
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    /**
     * @dataProvider successOriginKeysProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testOriginKeysSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $utilityRequest = new UtilityRequest();
        $utilityRequest->setOriginDomains(array(
            "https://www.your-domain1.com",
            "https://www.your-domain2.com",
            "https://www.your-domain3.com"
        ));

        $expectedParams = array(
            'originDomains' => array(
                "https://www.your-domain1.com",
                "https://www.your-domain2.com",
                "https://www.your-domain3.com"
            )
        );

        $result = $service->originKeys($utilityRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        $originKeys = $result->getOriginKeys();
        self::assertCount(3, $originKeys);
        self::assertEquals('pubkey_1', $originKeys['https://www.your-domain1.com']);
        self::assertInstanceOf(\Adyen\Model\Checkout\UtilityResponse::class, $result);
    }

    /**
     * @dataProvider successOriginKeysProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testOriginKeysSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $params = array(
            'originDomains' => array(
                "https://www.your-domain1.com",
                "https://www.your-domain2.com",
                "https://www.your-domain3.com"
            )
        );

        $expectedParams = $params;

        $result = $service->originKeys(new UtilityRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('pubkey_2', $result['originKeys']['https://www.your-domain2.com']);
    }

    /**
     * @dataProvider successOriginKeysProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testOriginKeysSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $utilityRequest = new UtilityRequest();
        $utilityRequest->setOriginDomains(array("https://www.your-domain1.com"));

        $result = $service->originKeys($utilityRequest);
        $resultArray = $result->toArray();

        self::assertArrayHasKey('originKeys', $resultArray);
        self::assertCount(3, $resultArray['originKeys']);
    }

    public static function successOriginKeysProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/originKeys-success.json', 200)
        );
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testGetApplePaySessionSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $applePaySessionRequest = new ApplePaySessionRequest();
        $applePaySessionRequest->setDisplayName("YOUR_MERCHANT_NAME");
        $applePaySessionRequest->setDomainName("www.your-domain.com");
        $applePaySessionRequest->setMerchantIdentifier("YOUR_MERCHANT_IDENTIFIER");

        $expectedParams = array(
            'displayName' => "YOUR_MERCHANT_NAME",
            'domainName' => "www.your-domain.com",
            'merchantIdentifier' => "YOUR_MERCHANT_IDENTIFIER"
        );

        $result = $service->getApplePaySession($applePaySessionRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotNull($result->getData());
        self::assertInstanceOf(\Adyen\Model\Checkout\ApplePaySessionResponse::class, $result);
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testGetApplePaySessionSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $params = array(
            'displayName' => "YOUR_MERCHANT_NAME",
            'domainName' => "www.your-domain.com",
            'merchantIdentifier' => "YOUR_MERCHANT_IDENTIFIER"
        );

        $expectedParams = $params;

        $result = $service->getApplePaySession(new ApplePaySessionRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotNull($result['data']);
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testGetApplePaySessionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $applePaySessionRequest = new ApplePaySessionRequest();
        $applePaySessionRequest->setDisplayName("YOUR_MERCHANT_NAME");
        $applePaySessionRequest->setDomainName("www.your-domain.com");
        $applePaySessionRequest->setMerchantIdentifier("YOUR_MERCHANT_IDENTIFIER");

        $result = $service->getApplePaySession($applePaySessionRequest);
        $resultArray = $result->toArray();

        self::assertArrayHasKey('data', $resultArray);
    }

    public static function successGetApplePaySessionProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/applePaySession-success.json', 200)
        );
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testUpdatesOrderForPaypalExpressCheckoutSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $amount = new Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $paypalUpdateOrderRequest = new PaypalUpdateOrderRequest();
        $paypalUpdateOrderRequest->setPspReference("9JAREMPBJF85QK74");
        $paypalUpdateOrderRequest->setPaymentData("payment_data_123");
        $paypalUpdateOrderRequest->setAmount($amount);

        $expectedParams = array(
            'pspReference' => "9JAREMPBJF85QK74",
            'paymentData' => "payment_data_123",
            'amount' => array(
                'currency' => "EUR",
                'value' => 1000
            )
        );

        $result = $service->updatesOrderForPaypalExpressCheckout($paypalUpdateOrderRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('success', $result->getStatus());
        self::assertEquals('payment_data_123', $result->getPaymentData());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaypalUpdateOrderResponse::class, $result);
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testUpdatesOrderForPaypalExpressCheckoutSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $params = array(
            'pspReference' => "9JAREMPBJF85QK74",
            'paymentData' => "payment_data_123",
            'amount' => array(
                'currency' => "EUR",
                'value' => 1000
            )
        );

        $expectedParams = $params;

        $result = $service->updatesOrderForPaypalExpressCheckout(new PaypalUpdateOrderRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('success', $result['status']);
        self::assertEquals('payment_data_123', $result['paymentData']);
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testUpdatesOrderForPaypalExpressCheckoutSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $paypalUpdateOrderRequest = new PaypalUpdateOrderRequest();
        $paypalUpdateOrderRequest->setPspReference("9JAREMPBJF85QK74");

        $result = $service->updatesOrderForPaypalExpressCheckout($paypalUpdateOrderRequest);
        $resultArray = $result->toArray();

        self::assertEquals('success', $resultArray['status']);
        self::assertEquals('payment_data_123', $resultArray['paymentData']);
    }

    public static function successUpdatesOrderForPaypalExpressCheckoutProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/paypalUpdateOrder-success.json', 200)
        );
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testValidateShopperIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $validateShopperIdRequest = new ValidateShopperIdRequest();
        $validateShopperIdRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $validateShopperIdRequest->setShopperReference("YOUR_SHOPPER_REFERENCE");

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'shopperReference' => "YOUR_SHOPPER_REFERENCE"
        );

        $result = $service->validateShopperId($validateShopperIdRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('Shopper is known and trusted', $result->getReason());
        self::assertInstanceOf(\Adyen\Model\Checkout\ValidateShopperIdResponse::class, $result);
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testValidateShopperIdSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'shopperReference' => "YOUR_SHOPPER_REFERENCE"
        );

        $expectedParams = $params;

        $result = $service->validateShopperId(new ValidateShopperIdRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('Shopper is known and trusted', $result['reason']);
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testValidateShopperIdSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $validateShopperIdRequest = new ValidateShopperIdRequest();
        $validateShopperIdRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $result = $service->validateShopperId($validateShopperIdRequest);
        $resultArray = $result->toArray();

        self::assertEquals('Shopper is known and trusted', $resultArray['reason']);
    }

    public function testValidateShopperIdIncludesApiKey(): void
    {
        $service = new UtilityApi($this->createConfiguration());

        $request = $service->validateShopperIdRequest(
            new ValidateShopperIdRequest()
        );

        self::assertSame('MockAPIKey', $request->getHeaderLine('X-API-Key'));
    }

    public function testUsesBasicAuthWithoutApiKey(): void
    {
        $config = (new Configuration())
            ->setEnvironment(Environment::TEST)
            ->setUsername('user')
            ->setPassword('pass');
        $service = new UtilityApi($config);

        $request = $service->validateShopperIdRequest(
            new ValidateShopperIdRequest()
        );

        self::assertSame(
            'Basic ' . base64_encode('user:pass'),
            $request->getHeaderLine('Authorization')
        );
    }

    public static function successValidateShopperIdProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/validateShopperId-success.json', 200)
        );
    }

    public function testGetApplePaySessionSendsValidationUrl(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/applePaySession-success.json',
            200,
            $container
        );
        $service = new UtilityApi($this->createConfiguration(), $client);

        $service->getApplePaySession(
            (new ApplePaySessionRequest())
                ->setDisplayName('YOUR_MERCHANT_NAME')
                ->setDomainName('www.your-domain.com')
                ->setMerchantIdentifier('YOUR_MERCHANT_IDENTIFIER')
                ->setValidationURL('https://apple-pay-gateway.apple.com/paymentservices/startSession')
        );

        self::assertJsonStringEqualsJsonString(
            json_encode([
                'displayName' => 'YOUR_MERCHANT_NAME',
                'domainName' => 'www.your-domain.com',
                'merchantIdentifier' => 'YOUR_MERCHANT_IDENTIFIER',
                'validationURL' => 'https://apple-pay-gateway.apple.com/paymentservices/startSession',
            ], JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $service->calculateTax(new CalculateTaxRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/calculateTax', (string) $request->getUri());
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createLiveConfiguration(), $client);

        $service->calculateTax(new CalculateTaxRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/calculateTax',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $request = (new CalculateTaxRequest())
            ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
            ->setTaxableAmount((new TaxableAmount())->setCurrency('INR')->setValue(1000000))
            ->setTaxCalculationContext(
                (new TaxCalculationContext())
                    ->setCalculationType(CalculationType::LRS_TCS)
                    ->setTaxCountryCode('IN')
                    ->setLrs(
                        (new LrsContext())
                            ->setRemittancePurpose(RemittancePurpose::EDUCATION)
                            ->setSublimitStatus(SublimitStatus::NOT_EXCEEDED)
                    )
            );

        $response = $service->calculateTax($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->calculateTaxRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(CalculateTaxResponse::class, $response);
        self::assertSame('TCR0000000000000001', $response->getTaxCalculationReference());
        self::assertSame('TCT_0123456789abcdef', $response->getTaxCalculationToken());

        $taxCalculation = $response->getTaxCalculation();
        self::assertInstanceOf(TaxCalculation::class, $taxCalculation);
        self::assertSame('YOUR_MERCHANT_ACCOUNT', $taxCalculation->getMerchantAccount());
        self::assertSame(CalculationType::LRS_TCS, $taxCalculation->getTaxCalculationContext()->getCalculationType());
        self::assertSame('IN', $taxCalculation->getTaxCalculationContext()->getTaxCountryCode());
        $lrs = $taxCalculation->getTaxCalculationContext()->getLrs();
        self::assertSame(RemittancePurpose::EDUCATION, $lrs->getRemittancePurpose());
        self::assertSame(SublimitStatus::NOT_EXCEEDED, $lrs->getSublimitStatus());
        self::assertCount(1, $taxCalculation->getTaxCalculations());
        self::assertSame(CalculationType::LRS_TCS, $taxCalculation->getTaxCalculations()[0]->getType());
        self::assertSame(50000, $taxCalculation->getTaxCalculations()[0]->getTaxAmount()->getValue());
        self::assertSame('INR', $taxCalculation->getTaxCalculations()[0]->getTaxAmount()->getCurrency());
        self::assertSame(1000000, $taxCalculation->getTaxableAmount()->getValue());
        self::assertSame(50000, $taxCalculation->getTotalTaxAmount()->getValue());
        self::assertSame(1050000, $taxCalculation->getTotalAmount()->getValue());
        self::assertSame('INR', $taxCalculation->getTotalAmount()->getCurrency());
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createConfiguration(), $client);
        $params = $this->calculateTaxRequestData();

        $response = $service->calculateTax(new CalculateTaxRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertSame('TCR0000000000000001', $response['taxCalculationReference']);
        self::assertSame('TCT_0123456789abcdef', $response['taxCalculationToken']);
        self::assertSame('YOUR_MERCHANT_ACCOUNT', $response['taxCalculation']['merchantAccount']);
        self::assertSame(
            CalculationType::LRS_TCS,
            $response['taxCalculation']['taxCalculationContext']['calculationType']
        );
        self::assertSame(1050000, $response['taxCalculation']['totalAmount']['value']);
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $resultArray = $service->calculateTax(new CalculateTaxRequest($this->calculateTaxRequestData()))->toArray();

        self::assertIsArray($resultArray);
        self::assertSame('TCR0000000000000001', $resultArray['taxCalculationReference']);
        self::assertSame('TCT_0123456789abcdef', $resultArray['taxCalculationToken']);
        self::assertSame('YOUR_MERCHANT_ACCOUNT', $resultArray['taxCalculation']['merchantAccount']);
        self::assertSame(
            CalculationType::LRS_TCS,
            $resultArray['taxCalculation']['taxCalculationContext']['calculationType']
        );
        self::assertSame(50000, $resultArray['taxCalculation']['totalTaxAmount']['value']);
        self::assertSame('INR', $resultArray['taxCalculation']['totalTaxAmount']['currency']);
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->calculateTaxWithHttpInfo(
            new CalculateTaxRequest($this->calculateTaxRequestData())
        );

        self::assertInstanceOf(CalculateTaxResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        self::assertSame('TCR0000000000000001', $response->getTaxCalculationReference());
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $promise = $service->calculateTaxAsync(new CalculateTaxRequest($this->calculateTaxRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        self::assertInstanceOf(CalculateTaxResponse::class, $response);
        self::assertSame('TCT_0123456789abcdef', $response->getTaxCalculationToken());
    }

    /**
     * @dataProvider successCalculateTaxProvider
     */
    public function testCalculateTaxAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $promise = $service->calculateTaxAsyncWithHttpInfo(
            new CalculateTaxRequest($this->calculateTaxRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertInstanceOf(CalculateTaxResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testCalculateTaxOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->calculateTax(new CalculateTaxRequest($this->calculateTaxRequestData()));
            $this->fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            self::assertForbiddenException($exception);
        }
    }

    public function testCalculateTaxAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->calculateTaxAsync(new CalculateTaxRequest($this->calculateTaxRequestData()))->wait();
            $this->fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            self::assertForbiddenException($exception);
        }
    }

    public static function successCalculateTaxProvider(): array
    {
        return [
            ['tests/Resources/Checkout/calculateTax-success.json', 200],
        ];
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $service->verifyShopperTaxIdentification(new VerifyShopperTaxIdentificationRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/verifyShopperTaxIdentification',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createLiveConfiguration(), $client);

        $service->verifyShopperTaxIdentification(new VerifyShopperTaxIdentificationRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/verifyShopperTaxIdentification',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $request = (new VerifyShopperTaxIdentificationRequest())
            ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
            ->setShopperReference('YOUR_SHOPPER_REFERENCE')
            ->setShopperTaxIdentification(
                (new ShopperTaxIdentification())
                    ->setTaxCountryCode('IN')
                    ->setTaxIdentificationNumber('ABCDE1234F')
                    ->setTaxIdentificationType(TaxIdentificationType::PAN)
            );

        $response = $service->verifyShopperTaxIdentification($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->verifyShopperTaxIdentificationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(VerifyShopperTaxIdentificationResponse::class, $response);
        self::assertSame(TaxVerificationResult::VALID, $response->getResult());
        self::assertNull($response->getReason());
        self::assertNull($response->getReasonCode());
        self::assertSame('TVR0000000000000001', $response->getTaxVerificationReference());
        self::assertSame('VSTI_0123456789abcdef', $response->getVerifiedShopperTaxIdentificationToken());
        $verified = $response->getVerifiedShopperTaxIdentification();
        self::assertInstanceOf(VerifiedShopperTaxIdentification::class, $verified);
        self::assertSame('J*** D**', $verified->getMaskedName());
        self::assertSame('IN', $verified->getTaxCountryCode());
        self::assertSame(TaxIdentificationType::PAN, $verified->getTaxIdentificationType());
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UtilityApi($this->createConfiguration(), $client);
        $params = $this->verifyShopperTaxIdentificationRequestData();

        $response = $service->verifyShopperTaxIdentification(new VerifyShopperTaxIdentificationRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertSame(TaxVerificationResult::VALID, $response['result']);
        self::assertSame('TVR0000000000000001', $response['taxVerificationReference']);
        self::assertSame('VSTI_0123456789abcdef', $response['verifiedShopperTaxIdentificationToken']);
        self::assertSame('J*** D**', $response['verifiedShopperTaxIdentification']['maskedName']);
        self::assertSame(
            TaxIdentificationType::PAN,
            $response['verifiedShopperTaxIdentification']['taxIdentificationType']
        );
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $resultArray = $service->verifyShopperTaxIdentification(
            new VerifyShopperTaxIdentificationRequest($this->verifyShopperTaxIdentificationRequestData())
        )->toArray();

        self::assertIsArray($resultArray);
        self::assertSame(TaxVerificationResult::VALID, $resultArray['result']);
        self::assertSame('TVR0000000000000001', $resultArray['taxVerificationReference']);
        self::assertSame('VSTI_0123456789abcdef', $resultArray['verifiedShopperTaxIdentificationToken']);
        self::assertSame('IN', $resultArray['verifiedShopperTaxIdentification']['taxCountryCode']);
        self::assertSame('J*** D**', $resultArray['verifiedShopperTaxIdentification']['maskedName']);
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->verifyShopperTaxIdentificationWithHttpInfo(
            new VerifyShopperTaxIdentificationRequest($this->verifyShopperTaxIdentificationRequestData())
        );

        self::assertInstanceOf(VerifyShopperTaxIdentificationResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        self::assertSame(TaxVerificationResult::VALID, $response->getResult());
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $promise = $service->verifyShopperTaxIdentificationAsync(
            new VerifyShopperTaxIdentificationRequest($this->verifyShopperTaxIdentificationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        self::assertInstanceOf(VerifyShopperTaxIdentificationResponse::class, $response);
        self::assertSame('VSTI_0123456789abcdef', $response->getVerifiedShopperTaxIdentificationToken());
    }

    /**
     * @dataProvider successVerifyShopperTaxIdentificationProvider
     */
    public function testVerifyShopperTaxIdentificationAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UtilityApi($this->createConfiguration(), $client);

        $promise = $service->verifyShopperTaxIdentificationAsyncWithHttpInfo(
            new VerifyShopperTaxIdentificationRequest($this->verifyShopperTaxIdentificationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertInstanceOf(VerifyShopperTaxIdentificationResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testVerifyShopperTaxIdentificationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->verifyShopperTaxIdentification(
                new VerifyShopperTaxIdentificationRequest($this->verifyShopperTaxIdentificationRequestData())
            );
            $this->fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            self::assertForbiddenException($exception);
        }
    }

    public function testVerifyShopperTaxIdentificationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->verifyShopperTaxIdentificationAsync(
                new VerifyShopperTaxIdentificationRequest($this->verifyShopperTaxIdentificationRequestData())
            )->wait();
            $this->fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            self::assertForbiddenException($exception);
        }
    }

    public static function successVerifyShopperTaxIdentificationProvider(): array
    {
        return [
            ['tests/Resources/Checkout/verifyShopperTaxIdentification-success.json', 200],
        ];
    }

    private function calculateTaxRequestData(): array
    {
        return [
            'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
            'taxableAmount' => [
                'currency' => 'INR',
                'value' => 1000000,
            ],
            'taxCalculationContext' => [
                'calculationType' => 'lrsTcs',
                'taxCountryCode' => 'IN',
                'lrs' => [
                    'remittancePurpose' => 'education',
                    'sublimitStatus' => 'notExceeded',
                ],
            ],
        ];
    }

    private function verifyShopperTaxIdentificationRequestData(): array
    {
        return [
            'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
            'shopperReference' => 'YOUR_SHOPPER_REFERENCE',
            'shopperTaxIdentification' => [
                'taxCountryCode' => 'IN',
                'taxIdentificationNumber' => 'ABCDE1234F',
                'taxIdentificationType' => 'PAN',
            ],
        ];
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('security', $exception->getError()->getErrorType());
    }

    /**
     * @dataProvider successOriginKeysProvider
     */
    public function testOriginKeysSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        [$result, $statusCode, $headers] = $service->originKeysWithHttpInfo(new UtilityRequest());

        $originKeys = $result->getOriginKeys();
        self::assertCount(3, $originKeys);
        self::assertEquals('pubkey_1', $originKeys['https://www.your-domain1.com']);
        self::assertInstanceOf(\Adyen\Model\Checkout\UtilityResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successOriginKeysProvider
     */
    public function testOriginKeysAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->originKeysAsync(new UtilityRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        $originKeys = $result->getOriginKeys();
        self::assertCount(3, $originKeys);
        self::assertEquals('pubkey_1', $originKeys['https://www.your-domain1.com']);
        self::assertInstanceOf(\Adyen\Model\Checkout\UtilityResponse::class, $result);
    }

    /**
     * @dataProvider successOriginKeysProvider
     */
    public function testOriginKeysAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->originKeysAsyncWithHttpInfo(new UtilityRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        $originKeys = $result->getOriginKeys();
        self::assertCount(3, $originKeys);
        self::assertEquals('pubkey_1', $originKeys['https://www.your-domain1.com']);
        self::assertInstanceOf(\Adyen\Model\Checkout\UtilityResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     */
    public function testGetApplePaySessionSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $service->getApplePaySession(new ApplePaySessionRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/applePay/sessions',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     */
    public function testGetApplePaySessionSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();
        $service = new UtilityApi($config, $client);

        $service->getApplePaySession(new ApplePaySessionRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/applePay/sessions',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     */
    public function testGetApplePaySessionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        [$result, $statusCode, $headers] = $service->getApplePaySessionWithHttpInfo(new ApplePaySessionRequest());

        self::assertNotNull($result->getData());
        self::assertInstanceOf(\Adyen\Model\Checkout\ApplePaySessionResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     */
    public function testGetApplePaySessionAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->getApplePaySessionAsync(new ApplePaySessionRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertNotNull($result->getData());
        self::assertInstanceOf(\Adyen\Model\Checkout\ApplePaySessionResponse::class, $result);
    }

    /**
     * @dataProvider successGetApplePaySessionProvider
     */
    public function testGetApplePaySessionAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->getApplePaySessionAsyncWithHttpInfo(new ApplePaySessionRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertNotNull($result->getData());
        self::assertInstanceOf(\Adyen\Model\Checkout\ApplePaySessionResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testGetApplePaySessionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->getApplePaySession(
                new \Adyen\Model\Checkout\ApplePaySessionRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetApplePaySessionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->getApplePaySessionAsync(
                new \Adyen\Model\Checkout\ApplePaySessionRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     */
    public function testUpdatesOrderForPaypalExpressCheckoutSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $service->updatesOrderForPaypalExpressCheckout(new PaypalUpdateOrderRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/paypal/updateOrder',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     */
    public function testUpdatesOrderForPaypalExpressCheckoutSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();
        $service = new UtilityApi($config, $client);

        $service->updatesOrderForPaypalExpressCheckout(new PaypalUpdateOrderRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/paypal/updateOrder',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     */
    public function testUpdatesOrderForPaypalExpressCheckoutSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        [$result, $statusCode, $headers] = $service->updatesOrderForPaypalExpressCheckoutWithHttpInfo(
            new PaypalUpdateOrderRequest()
        );

        self::assertEquals('success', $result->getStatus());
        self::assertEquals('payment_data_123', $result->getPaymentData());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaypalUpdateOrderResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     */
    public function testUpdatesOrderForPaypalExpressCheckoutAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->updatesOrderForPaypalExpressCheckoutAsync(new PaypalUpdateOrderRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertEquals('success', $result->getStatus());
        self::assertEquals('payment_data_123', $result->getPaymentData());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaypalUpdateOrderResponse::class, $result);
    }

    /**
     * @dataProvider successUpdatesOrderForPaypalExpressCheckoutProvider
     */
    public function testUpdatesOrderForPaypalExpressCheckoutAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->updatesOrderForPaypalExpressCheckoutAsyncWithHttpInfo(new PaypalUpdateOrderRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertEquals('success', $result->getStatus());
        self::assertEquals('payment_data_123', $result->getPaymentData());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaypalUpdateOrderResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testUpdatesOrderForPaypalExpressCheckoutOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->updatesOrderForPaypalExpressCheckout(
                new \Adyen\Model\Checkout\PaypalUpdateOrderRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdatesOrderForPaypalExpressCheckoutAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->updatesOrderForPaypalExpressCheckoutAsync(
                new \Adyen\Model\Checkout\PaypalUpdateOrderRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     */
    public function testValidateShopperIdSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $service->validateShopperId(new ValidateShopperIdRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/validateShopperId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     */
    public function testValidateShopperIdSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();
        $service = new UtilityApi($config, $client);

        $service->validateShopperId(new ValidateShopperIdRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/validateShopperId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     */
    public function testValidateShopperIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        [$result, $statusCode, $headers] = $service->validateShopperIdWithHttpInfo(new ValidateShopperIdRequest());

        self::assertEquals('Shopper is known and trusted', $result->getReason());
        self::assertInstanceOf(\Adyen\Model\Checkout\ValidateShopperIdResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     */
    public function testValidateShopperIdAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->validateShopperIdAsync(new ValidateShopperIdRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertEquals('Shopper is known and trusted', $result->getReason());
        self::assertInstanceOf(\Adyen\Model\Checkout\ValidateShopperIdResponse::class, $result);
    }

    /**
     * @dataProvider successValidateShopperIdProvider
     */
    public function testValidateShopperIdAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new UtilityApi($config, $client);

        $promise = $service->validateShopperIdAsyncWithHttpInfo(new ValidateShopperIdRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertEquals('Shopper is known and trusted', $result->getReason());
        self::assertInstanceOf(\Adyen\Model\Checkout\ValidateShopperIdResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testValidateShopperIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->validateShopperId(
                new \Adyen\Model\Checkout\ValidateShopperIdRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testValidateShopperIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new UtilityApi($this->createConfiguration(), $client);

        try {
            $service->validateShopperIdAsync(
                new \Adyen\Model\Checkout\ValidateShopperIdRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }
}
