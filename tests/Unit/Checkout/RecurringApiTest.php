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

use Adyen\Exception\AdyenException;
use Adyen\Service\Checkout\RecurringApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

class RecurringApiTest extends BaseTest
{
    const HOLDER_NAME = "John Smith";

    /**
     * @dataProvider responseMethodsProvider
     */
    public function testDeleteTokenNoContentReturnsNull(bool $async): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $response = $async
            ? $service->deleteTokenForStoredPaymentDetailsAsync('123', 'shopper', 'merchant')->wait()
            : $service->deleteTokenForStoredPaymentDetails('123', 'shopper', 'merchant');

        self::assertNull($response);
    }

    /**
     * @dataProvider responseMethodsProvider
     */
    public function testDeleteTokenNoContentHttpInfoPreservesMetadata(bool $async): void
    {
        $headers = ['X-Request-Id' => ['test-request']];
        $client = new Client(['handler' => HandlerStack::create(new MockHandler([new Response(204, $headers)]))]);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $response = $async
            ? $service->deleteTokenForStoredPaymentDetailsAsyncWithHttpInfo('123', 'shopper', 'merchant')->wait()
            : $service->deleteTokenForStoredPaymentDetailsWithHttpInfo('123', 'shopper', 'merchant');

        self::assertSame([null, 204, $headers], $response);
    }

    /**
     * @dataProvider responseMethodsProvider
     */
    public function testDeleteTokenEmptyErrorResponseStillThrows(bool $async): void
    {
        $client = $this->createMockSerializerClient(null, 400);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $this->expectException(AdyenException::class);
        $this->expectExceptionCode(400);

        if ($async) {
            $service->deleteTokenForStoredPaymentDetailsAsync('123', 'shopper', 'merchant')->wait();
        } else {
            $service->deleteTokenForStoredPaymentDetails('123', 'shopper', 'merchant');
        }
    }

    public static function responseMethodsProvider(): array
    {
        return [
            'sync' => [false],
            'async' => [true],
        ];
    }

    public function testDeleteTokenForStoredPaymentDetailsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $service->deleteTokenForStoredPaymentDetails('123', '411111', 'YOUR_MERCHANT_ACCOUNT');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/storedPaymentMethods/123'
                . '?shopperReference=411111&merchantAccount=YOUR_MERCHANT_ACCOUNT',
            (string) $request->getUri()
        );
    }

    public function testDeleteTokenForStoredPaymentDetailsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new RecurringApi($this->createLiveConfiguration(), $client);

        $service->deleteTokenForStoredPaymentDetails('123', '411111', 'YOUR_MERCHANT_ACCOUNT');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/storedPaymentMethods/123'
                . '?shopperReference=411111&merchantAccount=YOUR_MERCHANT_ACCOUNT',
            (string) $request->getUri()
        );
    }

    public function testGetTokensForStoredPaymentDetailsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/getStoredPaymentMethods-success.json',
            200,
            $container
        );
        $service = new RecurringApi($this->createConfiguration(), $client);

        $service->getTokensForStoredPaymentDetails('411111', 'YOUR_MERCHANT_ACCOUNT');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/storedPaymentMethods'
                . '?shopperReference=411111&merchantAccount=YOUR_MERCHANT_ACCOUNT',
            (string) $request->getUri()
        );
    }

    public function testGetTokensForStoredPaymentDetailsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/getStoredPaymentMethods-success.json',
            200,
            $container
        );
        $service = new RecurringApi($this->createLiveConfiguration(), $client);

        $service->getTokensForStoredPaymentDetails('411111', 'YOUR_MERCHANT_ACCOUNT');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/storedPaymentMethods'
                . '?shopperReference=411111&merchantAccount=YOUR_MERCHANT_ACCOUNT',
            (string) $request->getUri()
        );
    }

    public function testStoredPaymentMethodsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/storedPaymentMethods-success.json',
            201,
            $container
        );
        $service = new RecurringApi($this->createConfiguration(), $client);

        $service->storedPaymentMethods(new \Adyen\Model\Checkout\StoredPaymentMethodRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/storedPaymentMethods', (string) $request->getUri());
    }

    public function testStoredPaymentMethodsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/storedPaymentMethods-success.json',
            201,
            $container
        );
        $service = new RecurringApi($this->createLiveConfiguration(), $client);

        $service->storedPaymentMethods(new \Adyen\Model\Checkout\StoredPaymentMethodRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/storedPaymentMethods',
            (string) $request->getUri()
        );
    }

    public function testForwardOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new RecurringApi($this->createConfiguration(), $client);

        try {
            $service->forward(new \Adyen\Model\Checkout\CheckoutForwardRequest());
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testForwardAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new RecurringApi($this->createConfiguration(), $client);

        try {
            $service->forwardAsync(new \Adyen\Model\Checkout\CheckoutForwardRequest())->wait();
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
     * @throws \Adyen\Exception\AdyenException
     */
    public function testDeleteTokenForStoredPaymentDetailsWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        list($result, $statusCode, $headers) = $service->deleteTokenForStoredPaymentDetailsWithHttpInfo(
            "storedPaymentMethodId",
            "shopperReference",
            "YourMerchantAccount"
        );

        self::assertNull($result);
        self::assertSame(204, $statusCode);
        self::assertIsArray($headers);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successGetStoredPaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testGetTokensForStoredPaymentDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new RecurringApi($config, $client);

        $result = $service->getTokensForStoredPaymentDetails(
            shopperReference: "411111",
            merchantAccount: "YOUR_MERCHANT_ACCOUNT"
        );

        $storedPaymentMethods = $result->getStoredPaymentMethods();

        self::assertCount(1, $storedPaymentMethods);
        self::assertEquals('7219687191761347', $storedPaymentMethods[0]->getId());
        self::assertEquals('visa', $storedPaymentMethods[0]->getBrand());
        self::assertEquals('1111', $storedPaymentMethods[0]->getLastFour());
        self::assertInstanceOf(\Adyen\Model\Checkout\ListStoredPaymentMethodsResponse::class, $result);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successGetStoredPaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testGetTokensForStoredPaymentDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new RecurringApi($config, $client);

        $resultArray = $service->getTokensForStoredPaymentDetails(
            shopperReference: "411111",
            merchantAccount: "YOUR_MERCHANT_ACCOUNT"
        )->toArray();

        self::assertEquals('YOUR_MERCHANT_ACCOUNT', $resultArray['merchantAccount']);
        self::assertEquals(
            array(
                'brand' => 'visa',
                'expiryMonth' => '10',
                'expiryYear' => '30',
                'holderName' => 'John Smith',
                'id' => '7219687191761347',
                'lastFour' => '1111',
                'name' => 'VISA',
                'type' => 'scheme',
            ),
            $resultArray['storedPaymentMethods'][0]
        );
    }

    public static function successGetStoredPaymentMethodsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/getStoredPaymentMethods-success.json', 200),
        );
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successDeleteStoredPaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testDeleteStoredPaymentMethodsSuccess(?string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new RecurringApi($config, $client);

         $service->deleteTokenForStoredPaymentDetails(
             storedPaymentMethodId: "123",
             shopperReference: "411111",
             merchantAccount: "YOUR_MERCHANT_ACCOUNT"
         );

        $request = $container[0]['request'];

        self::assertEquals('DELETE', $request->getMethod());
    }

    public static function successDeleteStoredPaymentMethodsProvider(): array
    {
        return array(
            array(null, 204),
        );
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successStoredPaymentMethodsProvider
     */
    public function testStoredPaymentMethodsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $storedPaymentMethodRequest = new \Adyen\Model\Checkout\StoredPaymentMethodRequest();
        $storedPaymentMethodRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $storedPaymentMethodRequest->setShopperReference("YOUR_SHOPPER_REFERENCE");
        $storedPaymentMethodRequest->setRecurringProcessingModel("CardOnFile");

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'shopperReference' => "YOUR_SHOPPER_REFERENCE",
            'recurringProcessingModel' => "CardOnFile",
        );

        $result = $service->storedPaymentMethods($storedPaymentMethodRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\StoredPaymentMethodResource::class, $result);
        self::assertEquals('KHQC5N7G84BLNK43', $result->getId());
        self::assertEquals('1111', $result->getLastFour());
        self::assertEquals('scheme', $result->getType());
        self::assertEquals('YOUR_SHOPPER_REFERENCE', $result->getShopperReference());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successStoredPaymentMethodsProvider
     */
    public function testStoredPaymentMethodsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'shopperReference' => "YOUR_SHOPPER_REFERENCE",
            'recurringProcessingModel' => "CardOnFile",
        );

        $expectedParams = $params;

        $result = $service->storedPaymentMethods(new \Adyen\Model\Checkout\StoredPaymentMethodRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('KHQC5N7G84BLNK43', $result['id']);
        self::assertEquals('scheme', $result['type']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successStoredPaymentMethodsProvider
     */
    public function testStoredPaymentMethodsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $storedPaymentMethodRequest = new \Adyen\Model\Checkout\StoredPaymentMethodRequest();
        $storedPaymentMethodRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->storedPaymentMethods($storedPaymentMethodRequest)->toArray();

        self::assertEquals('KHQC5N7G84BLNK43', $resultArray['id']);
        self::assertEquals('1111', $resultArray['lastFour']);
        self::assertEquals('scheme', $resultArray['type']);
        self::assertEquals('YOUR_SHOPPER_REFERENCE', $resultArray['shopperReference']);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successForwardCardDetailsResponseProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testForwardSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $paymentMethod = new \Adyen\Model\Checkout\CheckoutForwardRequestCard();
        $paymentMethod->setType("scheme");
        $paymentMethod->setNumber("4111111111111111");
        $paymentMethod->setExpiryMonth("08");
        $paymentMethod->setExpiryYear("2018");
        $paymentMethod->setHolderName(self::HOLDER_NAME);
        $paymentMethod->setCvc("737");

        $headers = [
            "Authorization" => "Basic {{credentials}}"
        ];

        $body = <<<JSON
        {
            "amount": {
                "value": 100,
                "currency": "USD"
            }
        }
        JSON;

        $outgoingForwardRequest = new \Adyen\Model\Checkout\CheckoutOutgoingForwardRequest();
        $outgoingForwardRequest->setBody($body);
        $outgoingForwardRequest->setHttpMethod("post");
        $outgoingForwardRequest->setUrlSuffix("/payments");
        $outgoingForwardRequest->setCredentials("YOUR_CREDENTIALS_FOR_THE_THIRD_PARTY");
        $outgoingForwardRequest->setHeaders($headers);

        $checkoutForwardRequest = new \Adyen\Model\Checkout\CheckoutForwardRequest();
        $checkoutForwardRequest->setPaymentMethod($paymentMethod);
        $checkoutForwardRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $checkoutForwardRequest->setShopperReference("411111");
        $checkoutForwardRequest->setBaseUrl("http://thirdparty.example.com");
        $checkoutForwardRequest->setRequest($outgoingForwardRequest);

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'shopperReference' => "411111",
            'baseUrl' => "http://thirdparty.example.com",
            'paymentMethod' => array(
                'type' => "scheme",
                'number' => "4111111111111111",
                'expiryMonth' => "08",
                'expiryYear' => "2018",
                'holderName' => self::HOLDER_NAME,
                'cvc' => "737",
            ),
            'request' => array(
                'httpMethod' => "post",
                'urlSuffix' => "/payments",
                'credentials' => "YOUR_CREDENTIALS_FOR_THE_THIRD_PARTY",
                'headers' => array("Authorization" => "Basic {{credentials}}"),
                'body' => '{"amount":{"value":100,"currency":"USD"}}',
            ),
        );
        $expectedParams['request']['body'] = $body;

        $result = $service->forward($checkoutForwardRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals("1234567890", $result->getPspReference());
        self::assertSame(200, $result->getResponse()->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutForwardResponse::class, $result);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successForwardCardDetailsResponseProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testForwardSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'shopperReference' => "411111",
            'baseUrl' => "http://thirdparty.example.com",
            'paymentMethod' => array(
                'type' => "scheme",
                'number' => "4111111111111111",
                'expiryMonth' => "08",
                'expiryYear' => "2018",
                'holderName' => self::HOLDER_NAME,
                'cvc' => "737",
            ),
            'request' => array(
                'httpMethod' => "post",
                'urlSuffix' => "/payments",
                'credentials' => "YOUR_CREDENTIALS_FOR_THE_THIRD_PARTY",
                'headers' => array("Authorization" => "Basic {{credentials}}"),
                'body' => '{"amount":{"value":100,"currency":"USD"}}',
            ),
        );

        $expectedParams = $params;

        $result = $service->forward(new \Adyen\Model\Checkout\CheckoutForwardRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals("1234567890", $result['pspReference']);
        self::assertSame(200, $result['response']['status']);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successForwardCardDetailsResponseProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testForwardSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $checkoutForwardRequest = new \Adyen\Model\Checkout\CheckoutForwardRequest();
        $checkoutForwardRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $checkoutForwardRequest->setShopperReference("411111");
        $checkoutForwardRequest->setBaseUrl("http://thirdparty.example.com");

        $resultArray = $service->forward($checkoutForwardRequest)->toArray();

        self::assertEquals('1234567890', $resultArray['pspReference']);
        self::assertIsArray($resultArray['response']);
        self::assertSame(200, $resultArray['response']['status']);
        self::assertStringContainsString('tokenizeCreditCard', $resultArray['response']['body']);
    }

    public static function successForwardCardDetailsResponseProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/Recurring/forwardCardDetailsResponse-success.json', 200),
        );
    }

    /**
     * @dataProvider successForwardCardDetailsResponseProvider
     */
    public function testForwardSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $service->forward(new \Adyen\Model\Checkout\CheckoutForwardRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/forward',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successForwardCardDetailsResponseProvider
     */
    public function testForwardSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();
        $service = new RecurringApi($config, $client);

        $service->forward(new \Adyen\Model\Checkout\CheckoutForwardRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/forward',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successForwardCardDetailsResponseProvider
     */
    public function testForwardSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $paymentMethod = new \Adyen\Model\Checkout\CheckoutForwardRequestCard();
        $paymentMethod->setType("scheme");
        $paymentMethod->setNumber("4111111111111111");
        $paymentMethod->setExpiryMonth("08");
        $paymentMethod->setExpiryYear("2018");
        $paymentMethod->setHolderName(self::HOLDER_NAME);
        $paymentMethod->setCvc("737");

        $headers = [
            "Authorization" => "Basic {{credentials}}"
        ];

        $body = <<<JSON
        {
            "amount": {
                "value": 100,
                "currency": "USD"
            }
        }
        JSON;

        $outgoingForwardRequest = new \Adyen\Model\Checkout\CheckoutOutgoingForwardRequest();
        $outgoingForwardRequest->setBody($body);
        $outgoingForwardRequest->setHttpMethod("post");
        $outgoingForwardRequest->setUrlSuffix("/payments");
        $outgoingForwardRequest->setCredentials("YOUR_CREDENTIALS_FOR_THE_THIRD_PARTY");
        $outgoingForwardRequest->setHeaders($headers);

        $checkoutForwardRequest = new \Adyen\Model\Checkout\CheckoutForwardRequest();
        $checkoutForwardRequest->setPaymentMethod($paymentMethod);
        $checkoutForwardRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $checkoutForwardRequest->setShopperReference("411111");
        $checkoutForwardRequest->setBaseUrl("http://thirdparty.example.com");
        $checkoutForwardRequest->setRequest($outgoingForwardRequest);

        [$result, $statusCode, $headers] = $service->forwardWithHttpInfo($checkoutForwardRequest);

        self::assertEquals("1234567890", $result->getPspReference());
        self::assertSame(200, $result->getResponse()->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutForwardResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successForwardCardDetailsResponseProvider
     */
    public function testForwardAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $promise = $service->forwardAsync(new \Adyen\Model\Checkout\CheckoutForwardRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertEquals("1234567890", $result->getPspReference());
        self::assertSame(200, $result->getResponse()->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutForwardResponse::class, $result);
    }

    /**
     * @dataProvider successForwardCardDetailsResponseProvider
     */
    public function testForwardAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new RecurringApi($config, $client);

        $promise = $service->forwardAsyncWithHttpInfo(new \Adyen\Model\Checkout\CheckoutForwardRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertEquals("1234567890", $result->getPspReference());
        self::assertSame(200, $result->getResponse()->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutForwardResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetStoredPaymentMethodsProvider
     */
    public function testGetTokensForStoredPaymentDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new RecurringApi($config, $client);

        [$result, $statusCode, $headers] = $service->getTokensForStoredPaymentDetailsWithHttpInfo(
            shopperReference: "411111",
            merchantAccount: "YOUR_MERCHANT_ACCOUNT"
        );

        $storedPaymentMethods = $result->getStoredPaymentMethods();

        self::assertCount(1, $storedPaymentMethods);
        self::assertEquals('7219687191761347', $storedPaymentMethods[0]->getId());
        self::assertEquals('visa', $storedPaymentMethods[0]->getBrand());
        self::assertEquals('1111', $storedPaymentMethods[0]->getLastFour());
        self::assertInstanceOf(\Adyen\Model\Checkout\ListStoredPaymentMethodsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetStoredPaymentMethodsProvider
     */
    public function testGetTokensForStoredPaymentDetailsAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new RecurringApi($config, $client);

        $promise = $service->getTokensForStoredPaymentDetailsAsync(
            shopperReference: "411111",
            merchantAccount: "YOUR_MERCHANT_ACCOUNT"
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        $storedPaymentMethods = $result->getStoredPaymentMethods();

        self::assertCount(1, $storedPaymentMethods);
        self::assertEquals('7219687191761347', $storedPaymentMethods[0]->getId());
        self::assertEquals('visa', $storedPaymentMethods[0]->getBrand());
        self::assertEquals('1111', $storedPaymentMethods[0]->getLastFour());
        self::assertInstanceOf(\Adyen\Model\Checkout\ListStoredPaymentMethodsResponse::class, $result);
    }

    public function testGetTokensForStoredPaymentDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new RecurringApi($this->createConfiguration(), $client);

        try {
            $service->getTokensForStoredPaymentDetails(
                'linkId',
                'linkId'
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTokensForStoredPaymentDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new RecurringApi($this->createConfiguration(), $client);

        try {
            $service->getTokensForStoredPaymentDetailsAsync(
                'linkId',
                'linkId'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successStoredPaymentMethodsProvider(): array
    {
        return [
            ['tests/Resources/Checkout/storedPaymentMethods-success.json', 201],
        ];
    }

    /**
     * @dataProvider successStoredPaymentMethodsProvider
     */
    public function testStoredPaymentMethodsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $storedPaymentMethodRequest = new \Adyen\Model\Checkout\StoredPaymentMethodRequest();
        $storedPaymentMethodRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $storedPaymentMethodRequest->setShopperReference("YOUR_SHOPPER_REFERENCE");
        $storedPaymentMethodRequest->setRecurringProcessingModel("CardOnFile");

        [$result, $statusCode, $headers] = $service->storedPaymentMethodsWithHttpInfo($storedPaymentMethodRequest);

        self::assertInstanceOf(\Adyen\Model\Checkout\StoredPaymentMethodResource::class, $result);
        self::assertEquals('KHQC5N7G84BLNK43', $result->getId());
        self::assertEquals('1111', $result->getLastFour());
        self::assertEquals('scheme', $result->getType());
        self::assertEquals('YOUR_SHOPPER_REFERENCE', $result->getShopperReference());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successStoredPaymentMethodsProvider
     */
    public function testStoredPaymentMethodsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $promise = $service->storedPaymentMethodsAsync(new \Adyen\Model\Checkout\StoredPaymentMethodRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\StoredPaymentMethodResource::class, $result);
        self::assertEquals('KHQC5N7G84BLNK43', $result->getId());
        self::assertEquals('1111', $result->getLastFour());
        self::assertEquals('scheme', $result->getType());
        self::assertEquals('YOUR_SHOPPER_REFERENCE', $result->getShopperReference());
    }

    /**
     * @dataProvider successStoredPaymentMethodsProvider
     */
    public function testStoredPaymentMethodsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new RecurringApi($this->createConfiguration(), $client);

        $storedPaymentMethodRequest = new \Adyen\Model\Checkout\StoredPaymentMethodRequest();
        $storedPaymentMethodRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $storedPaymentMethodRequest->setShopperReference("YOUR_SHOPPER_REFERENCE");
        $storedPaymentMethodRequest->setRecurringProcessingModel("CardOnFile");

        $promise = $service->storedPaymentMethodsAsyncWithHttpInfo($storedPaymentMethodRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\StoredPaymentMethodResource::class, $result);
        self::assertEquals('KHQC5N7G84BLNK43', $result->getId());
        self::assertEquals('1111', $result->getLastFour());
        self::assertEquals('scheme', $result->getType());
        self::assertEquals('YOUR_SHOPPER_REFERENCE', $result->getShopperReference());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testStoredPaymentMethodsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new RecurringApi($this->createConfiguration(), $client);

        try {
            $service->storedPaymentMethods(
                new \Adyen\Model\Checkout\StoredPaymentMethodRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testStoredPaymentMethodsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new RecurringApi($this->createConfiguration(), $client);

        try {
            $service->storedPaymentMethodsAsync(
                new \Adyen\Model\Checkout\StoredPaymentMethodRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('security', $exception->getError()->getErrorType());
    }
}
