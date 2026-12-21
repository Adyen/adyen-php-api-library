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
use Adyen\Model\Checkout\BrTaxCalculation;
use Adyen\Model\Checkout\CardDetailsRequest;
use Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest;
use Adyen\Model\Checkout\CreateCheckoutSessionRequest;
use Adyen\Model\Checkout\FiscalDocument;
use Adyen\Model\Checkout\PaymentMethodsRequest;
use Adyen\Model\Checkout\PaymentRequest;
use Adyen\Model\Checkout\PaymentRequestTaxCalculation;
use Adyen\Model\Checkout\SessionPatchLineItem;
use Adyen\Model\Checkout\SessionPatchSplit;
use Adyen\Model\Checkout\SessionPatchSplitAmount;
use Adyen\Model\Checkout\TaxAmountEntry;
use Adyen\Model\Checkout\TokenizedShopperTaxIdentification;
use Adyen\Model\Checkout\TokenizedTaxCalculation;
use Adyen\RequestOptions;
use Adyen\Service\Checkout\PaymentsApi;
use Adyen\Tests\Unit\ApiExceptionScenario;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;

class PaymentsApiTest extends BaseTest
{
    const HOLDER_NAME = "John Smith";
    const RETURN_URL = "https://your-company.com/...";

    /**
     * Fallback API-key authentication uses the configured key when no custom header is provided.
     */
    public function testConfiguredApiKeyIsUsedWhenNoCustomHeaderExists(): void
    {
        $config = $this->createConfiguration();
        $config->setAdyenApiKey('configured-api-key');
        $service = new PaymentsApi($config);

        $request = $service->paymentMethodsRequest(new PaymentMethodsRequest());

        self::assertSame(['configured-api-key'], $request->getHeader('x-api-key'));
    }

    /**
     * Fallback API-key authentication preserves a custom key regardless of header casing.
     */
    public function testCustomApiKeyOverridesConfiguredKeyRegardlessOfCasing(): void
    {
        $config = $this->createConfiguration();
        $config->setAdyenApiKey('configured-api-key');
        $service = new PaymentsApi($config);

        foreach (['x-api-key', 'X-API-Key', 'X-Api-Key'] as $headerName) {
            $requestOptions = new RequestOptions([
                'additionalHeaders' => [
                    $headerName => 'custom-api-key',
                    'X-Custom-Header' => 'custom-value',
                ],
            ]);
            $request = $service->paymentMethodsRequest(new PaymentMethodsRequest(), requestOptions: $requestOptions);

            self::assertSame(['custom-api-key'], $request->getHeader('x-api-key'), $headerName);
            self::assertSame('custom-value', $request->getHeaderLine('X-Custom-Header'));
        }
    }

    public function testGetResultOfPaymentSessionSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/getResultOfPaymentSession-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->getResultOfPaymentSession('CS12345678', 'X123..');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/sessions/CS12345678?sessionResult=X123..',
            (string) $request->getUri()
        );
    }

    public function testGetResultOfPaymentSessionSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/getResultOfPaymentSession-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createLiveConfiguration(), $client);

        $service->getResultOfPaymentSession('CS12345678', 'X123..');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/sessions/CS12345678?sessionResult=X123..',
            (string) $request->getUri()
        );
    }

    /**
     * A sessionResult token with reserved characters is percent-encoded and reaches the server unchanged.
     *
     * @dataProvider sessionResultWithReservedCharactersProvider
     */
    public function testGetResultOfPaymentSessionPreservesReservedCharactersInSessionResult(
        string $sessionResult,
        string $expectedQuery
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/getResultOfPaymentSession-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->getResultOfPaymentSession('CS12345678', $sessionResult);

        $uri = $container[0]['request']->getUri();
        self::assertSame($expectedQuery, $uri->getQuery());
        // parse_str decodes "+" as a space, like servers that use form decoding,
        // so an unencoded "+" in the token would fail this check.
        parse_str($uri->getQuery(), $query);
        self::assertSame(['sessionResult' => $sessionResult], $query);
        self::assertSame('/v72/sessions/CS12345678', $uri->getPath());
    }

    public static function sessionResultWithReservedCharactersProvider(): array
    {
        return [
            'plus' => ['Ab1+cd+ef', 'sessionResult=Ab1%2Bcd%2Bef'],
            'slash' => ['Ab1/cd/ef', 'sessionResult=Ab1%2Fcd%2Fef'],
            'base64 padding' => ['Ab1cd==', 'sessionResult=Ab1cd%3D%3D'],
            'ampersand and equals' => ['a&sessionId=other', 'sessionResult=a%26sessionId%3Dother'],
            'hash and space' => ['part one#fragment', 'sessionResult=part%20one%23fragment'],
            'realistic base64 token' => [
                'Ab02b4c0!BQABAgB+/Xy9zK8wR==&x=1',
                'sessionResult=Ab02b4c0%21BQABAgB%2B%2FXy9zK8wR%3D%3D%26x%3D1',
            ],
            'unreserved characters stay as-is' => ['Ab-1_c.d~e', 'sessionResult=Ab-1_c.d~e'],
            'other sub-delimiters' => ["!*()',;:@\$?[]%", 'sessionResult=%21%2A%28%29%27%2C%3B%3A%40%24%3F%5B%5D%25'],
        ];
    }

    public function testPaymentsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-success.json', 200, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->payments(new \Adyen\Model\Checkout\PaymentRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/payments', (string) $request->getUri());
    }

    public function testPaymentsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-success.json', 200, $container);
        $service = new PaymentsApi($this->createLiveConfiguration(), $client);

        $service->payments(new \Adyen\Model\Checkout\PaymentRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments',
            (string) $request->getUri()
        );
    }

    public function testUpdateSessionSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/updateSession-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->updateSession('CS12345678', new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest());

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/sessions/CS12345678', (string) $request->getUri());
    }

    public function testUpdateSessionSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/updateSession-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createLiveConfiguration(), $client);

        $service->updateSession('CS12345678', new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest());

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/sessions/CS12345678',
            (string) $request->getUri()
        );
    }

    public function testPaymentMethodsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->paymentMethods(new PaymentMethodsRequest());
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testPaymentMethodsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->paymentMethodsAsync(new PaymentMethodsRequest())->wait();
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testPaymentMethodsRejectMalformedSuccessResponse(): void
    {
        $this->apiExceptionScenario()
            ->givenResponse(200, [], '{invalid-json')
            ->whenCalling('paymentMethods', new PaymentMethodsRequest())
            ->expectMessageContains('Error JSON decoding server response');
    }

    public function testPaymentMethodsAsyncRejectMalformedSuccessResponse(): void
    {
        $this->apiExceptionScenario()
            ->givenResponse(200, [], '{invalid-json')
            ->whenCallingAsync('paymentMethodsAsync', new PaymentMethodsRequest())
            ->expectMessageContains('Error JSON decoding server response');
    }

    public function testPaymentMethodsOnConnectionFailureThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenConnectionException()
            ->whenCalling('paymentMethods', new PaymentMethodsRequest())
            ->expectStatus(0)
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testPaymentMethodsAsyncOnConnectionFailureThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenConnectionException()
            ->whenCallingAsync('paymentMethodsAsync', new PaymentMethodsRequest())
            ->expectStatus(0)
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testPaymentMethodsOnRequestExceptionWithoutResponseThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenRequestExceptionWithoutResponse()
            ->whenCalling('paymentMethods', new PaymentMethodsRequest())
            ->expectStatus(0)
            ->expectMessage('[0] Request failed')
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testPaymentMethodsAsyncOnRequestExceptionWithoutResponseThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenRequestExceptionWithoutResponse()
            ->whenCallingAsync('paymentMethodsAsync', new PaymentMethodsRequest())
            ->expectStatus(0)
            ->expectMessage('[0] Request failed')
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testPaymentMethodsOnRequestExceptionWithResponseThrows(): void
    {
        $body = '{"status":422,"errorCode":"010","message":"Invalid request"}';

        $this->apiExceptionScenario()
            ->givenRequestExceptionWithResponse(
                422,
                ['X-Request-ID' => 'request-id'],
                $body
            )
            ->whenCalling('paymentMethods', new PaymentMethodsRequest())
            ->expectStatus(422)
            ->expectMessage('Invalid request')
            ->expectResponse(['X-Request-ID' => ['request-id']], $body)
            ->expectErrorCode('010')
            ->expectPreviousTransportException();
    }

    public function testPaymentMethodsAsyncOnRequestExceptionWithResponseThrows(): void
    {
        $body = '{"status":422,"errorCode":"010","message":"Invalid request"}';

        $this->apiExceptionScenario()
            ->givenRequestExceptionWithResponse(
                422,
                ['X-Request-ID' => 'request-id'],
                $body
            )
            ->whenCallingAsync('paymentMethodsAsync', new PaymentMethodsRequest())
            ->expectStatus(422)
            ->expectMessage('Invalid request')
            ->expectResponse(['X-Request-ID' => ['request-id']], $body)
            ->expectErrorCode('010')
            ->expectPreviousTransportException();
    }

    private function apiExceptionScenario(): ApiExceptionScenario
    {
        return new ApiExceptionScenario(
            $this,
            'POST',
            'https://checkout-test.adyen.com/v72/paymentMethods',
            fn (Client $client): PaymentsApi => new PaymentsApi($this->createConfiguration(), $client)
        );
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentMethodsSuccess(string $jsonFile, int $httpStatus): void
    {

        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $paymentMethodsRequest = new PaymentMethodsRequest();
        $paymentMethodsRequest->setMerchantAccount("YourMerchantAccount");

        $expectedParams = array('merchantAccount' => "YourMerchantAccount");
        $expectedParams['splitCardFundingSources'] = false;

        $result = $service->paymentMethods($paymentMethodsRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertNotNull($result->getPaymentMethods());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentMethodsResponse::class, $result);
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentMethodsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $params = array('merchantAccount' => "YourMerchantAccount");

        $expectedParams = $params;
        $expectedParams['splitCardFundingSources'] = false;

        $result = $service->paymentMethods(new PaymentMethodsRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertNotNull($result['paymentMethods']);
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentMethodsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $paymentMethodsRequest = new PaymentMethodsRequest();
        $paymentMethodsRequest->setMerchantAccount("YourMerchantAccount");

        $result = $service->paymentMethods($paymentMethodsRequest);
        $resultArray = $result->toArray();

        self::assertArrayHasKey('paymentMethods', $resultArray);
    }

    public static function successPaymentMethodsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/payment-methods-success.json', 200)
        );
    }

    public function testPaymentMethodsFailureMissingIdentifierOnLive(): void
    {
        $config = $this->createConfiguration();
        $config->setEnvironment(Environment::LIVE);

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('The live URL prefix is not defined');

        new PaymentsApi($config);
    }

    /**
     * @dataProvider failurePaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentMethodsFailure(
        string $jsonFile,
        int $httpStatus,
        string $expectedExceptionMessage
    ): void {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentsApi($config, $client);
        $paymentMethodsRequest = new PaymentMethodsRequest();
        $paymentMethodsRequest->setMerchantAccount("YourMerchantAccount");

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);
        $service->paymentMethods($paymentMethodsRequest);
    }

    /**
     * @dataProvider failurePaymentMethodsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentMethodsFailureWithArray(
        string $jsonFile,
        int $httpStatus,
        string $expectedExceptionMessage
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $params = array('merchantAccount' => "YourMerchantAccount");

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);
        $service->paymentMethods(new PaymentMethodsRequest($params));
    }

    public function testPaymentMethodsFailureMissingApiKey(): void
    {
        $config = new Configuration();
        $config->setEnvironment(Environment::TEST);

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('API Key or Basic Authentication credentials are undefined');

        new PaymentsApi($config);
    }

    public static function failurePaymentMethodsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/invalid-merchant-account.json', 403, "Invalid Merchant Account"),
            array('tests/Resources/Checkout/payment-methods-forbidden.json', 403, "Forbidden")
        );
    }

    /**
     * @dataProvider successPaymentsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsSuccess(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentsApi($config, $client);

        $paymentMethod = new \Adyen\Model\Checkout\CheckoutPaymentMethod();
        $paymentMethod->setType("scheme");
        $paymentMethod->setNumber("4111111111111111");
        $paymentMethod->setExpiryMonth("08");
        $paymentMethod->setExpiryYear("2025");
        $paymentMethod->setHolderName(self::HOLDER_NAME);
        $paymentMethod->setCvc("737");

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");
        $paymentRequest->setPaymentMethod($paymentMethod);
        $paymentRequest->setAmount($amount);
        $paymentRequest->setReference("Your order number");
        $paymentRequest->setReturnUrl(self::RETURN_URL);
        $paymentRequest->setAdditionalData(array(
            'executeThreeD' => true
        ));

        $expectedParams = array(
            'merchantAccount' => "YourMerchantAccount",
            'amount' => array('currency' => "EUR", 'value' => 1000),
            'paymentMethod' => array(
                'type' => "scheme",
                'number' => "4111111111111111",
                'expiryMonth' => "08",
                'expiryYear' => '2025',
                'holderName' => self::HOLDER_NAME,
                'cvc' => "737"
            ),
            'reference' => "Your order number",
            'returnUrl' => self::RETURN_URL,
            'additionalData' => array('executeThreeD' => true)
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];
        $expectedParams['threeDSAuthenticationOnly'] = false;

        $result = $service->payments($paymentRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertContainsEquals($result->getResultCode(), array('Authorised', 'RedirectShopper'));
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentResponse::class, $result);
    }

    /**
     * Guards the library identification headers stamped by the template: if a future
     * regeneration drops them, this test fails.
     *
     * @throws \Adyen\Exception\AdyenException
     */
    public function testLibraryIdentificationHeaders(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->payments(new \Adyen\Model\Checkout\PaymentRequest());

        $request = $container[0]['request'];
        self::assertEquals(\Adyen\Configuration::LIB_NAME, $request->getHeaderLine('adyen-library-name'));
        self::assertEquals(\Adyen\Configuration::LIB_VERSION, $request->getHeaderLine('adyen-library-version'));
    }

    /**
     * The User-Agent header carries the library name and version, prefixed with the
     * application name when the merchant sets one.
     *
     * @throws \Adyen\Exception\AdyenException
     */
    public function testUserAgentHeader(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->payments(new \Adyen\Model\Checkout\PaymentRequest());

        self::assertEquals(
            \Adyen\Configuration::LIB_NAME . '/' . \Adyen\Configuration::LIB_VERSION,
            $container[0]['request']->getHeaderLine('User-Agent')
        );

        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $config = $this->createConfiguration();
        $config->setApplicationName('MyShopApp');
        $service = new PaymentsApi($config, $client);

        $service->payments(new \Adyen\Model\Checkout\PaymentRequest());

        self::assertEquals(
            'MyShopApp ' . \Adyen\Configuration::LIB_NAME . '/' . \Adyen\Configuration::LIB_VERSION,
            $container[0]['request']->getHeaderLine('User-Agent')
        );
    }

    /**
     * Guards the applicationInfo adyenLibrary block stamped into the request body: if a
     * future regeneration drops the injection, this test fails.
     *
     * @throws \Adyen\Exception\AdyenException
     */
    public function testApplicationInfoInjection(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->payments(new \Adyen\Model\Checkout\PaymentRequest());

        $body = json_decode((string) $container[0]['request']->getBody(), true);
        self::assertEquals(\Adyen\Configuration::LIB_NAME, $body['applicationInfo']['adyenLibrary']['name']);
        self::assertEquals(\Adyen\Configuration::LIB_VERSION, $body['applicationInfo']['adyenLibrary']['version']);
    }

    /**
     * @dataProvider successPaymentsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $params = array(
            'merchantAccount' => "YourMerchantAccount",
            'amount' => array('currency' => "EUR", 'value' => 1000),
            'paymentMethod' => array(
                'type' => "scheme",
                'number' => "4111111111111111",
                'expiryMonth' => "08",
                'expiryYear' => "2018",
                'holderName' => self::HOLDER_NAME,
                'cvc' => "737"
            ),
            'reference' => "Your order number",
            'returnUrl' => self::RETURN_URL,
            'additionalData' => array('executeThreeD' => true)
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];
        $expectedParams['threeDSAuthenticationOnly'] = false;

        $result = $service->payments(new \Adyen\Model\Checkout\PaymentRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertContainsEquals($result['resultCode'], array('Authorised', 'RedirectShopper'),);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsSuccessArrayResponse(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-success.json', 200);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");
        $paymentRequest->setAmount($amount);
        $paymentRequest->setReference("Your order number");

        $resultArray = $service->payments($paymentRequest)->toArray();

        self::assertEquals('Authorised', $resultArray['resultCode']);
        self::assertIsArray($resultArray['fraudResult']);
        self::assertEquals(50, $resultArray['fraudResult']['accountScore']);
        self::assertCount(3, $resultArray['fraudResult']['results']);
        self::assertEquals(
            array('accountScore' => 0, 'checkId' => 2, 'name' => 'CardChunkUsage'),
            $resultArray['fraudResult']['results'][0]
        );
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsWithRequestOptions(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $requestOptions = new RequestOptions();
        $requestOptions->setIdempotencyKey('idempotencyKey');
        $requestOptions->setAdditionalHeaders(array('Custom-Header' => 'CustomValue'));

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        $service->payments($paymentRequest, $requestOptions);

        self::assertCount(1, $container);
        $request = $container[0]['request'];
        self::assertEquals('idempotencyKey', $request->getHeaderLine('Idempotency-Key'));
        self::assertEquals('CustomValue', $request->getHeaderLine('Custom-Header'));
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsWithZeroStringIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $requestOptions = new RequestOptions(['idempotencyKey' => '0']);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        $service->payments($paymentRequest, $requestOptions);

        self::assertCount(1, $container);
        self::assertSame('0', $container[0]['request']->getHeaderLine('Idempotency-Key'));
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsWithoutRequestOptionsSendsNoIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        $service->payments($paymentRequest);

        self::assertCount(1, $container);
        self::assertFalse($container[0]['request']->hasHeader('Idempotency-Key'));
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-success.json', 200);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        list($result, $statusCode, $headers) = $service->paymentsWithHttpInfo($paymentRequest);

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentResponse::class, $result);
        self::assertSame(200, $statusCode);
        self::assertEquals('Authorised', $result->getResultCode());
        self::assertEquals('8535253563623704', $result->getPspReference());
        self::assertIsArray($headers);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsAsync(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-success.json', 200);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        $result = $service->paymentsAsync($paymentRequest)->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentResponse::class, $result);
        self::assertEquals('Authorised', $result->getResultCode());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsAsyncWithHttpInfo(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-success.json',
            200,
            $container
        );
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $requestOptions = new RequestOptions();
        $requestOptions->setIdempotencyKey('idempotencyKeyAsync');

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        list($result, $statusCode, $headers) = $service
            ->paymentsAsyncWithHttpInfo($paymentRequest, $requestOptions)
            ->wait();

        self::assertCount(1, $container);
        self::assertEquals('idempotencyKeyAsync', $container[0]['request']->getHeaderLine('Idempotency-Key'));

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentResponse::class, $result);
        self::assertSame(200, $statusCode);
        self::assertEquals('Authorised', $result->getResultCode());
        self::assertIsArray($headers);
    }

    public function testPaymentsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");

        try {
            $service->paymentsAsync($paymentRequest)->wait();
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public static function successPaymentsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/payments-success.json', 200),
            array('tests/Resources/Checkout/payments-success-3D.json', 200)
        );
    }

    /**
     * @dataProvider failurePaymentsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsFailure(
        string $jsonFile,
        int $httpStatus,
        string $expectedExceptionMessage
    ): void {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $paymentMethod = new \Adyen\Model\Checkout\CheckoutPaymentMethod();
        $paymentMethod->setType("scheme");
        $paymentMethod->setEncryptedCardNumber('test_4111111111111111');
        $paymentMethod->setEncryptedExpiryMonth('test_03');
        $paymentMethod->setEncryptedExpiryYear('test_2030');
        $paymentMethod->setEncryptedSecurityCode('test_737');
        $paymentMethod->setHolderName(self::HOLDER_NAME);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $paymentRequest = new \Adyen\Model\Checkout\PaymentRequest();
        $paymentRequest->setMerchantAccount("YourMerchantAccount");
        $paymentRequest->setAmount($amount);
        $paymentRequest->setPaymentMethod($paymentMethod);
        $paymentRequest->setReturnUrl(self::RETURN_URL);
        $paymentRequest->setReference('yourownreference');

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);
        $service->payments($paymentRequest);
    }

    /**
     * @dataProvider failurePaymentsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsFailureWithArray(
        string $jsonFile,
        int $httpStatus,
        string $expectedExceptionMessage
    ): void {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $params = array(
            'merchantAccount' => "YourMerchantAccount",
            'amount' => array('currency' => "EUR", 'value' => 1000),
            'paymentMethod' => array(
                'type' => "scheme",
                'encryptedCardNumber' => 'test_4111111111111111',
                'encryptedExpiryMonth' => 'test_03',
                'encryptedExpiryYear' => 'test_2030',
                'encryptedSecurityCode' => 'test_737',
                'holderName' => self::HOLDER_NAME
            ),
            'returnUrl' => self::RETURN_URL
        );

        $params['reference'] = 'yourownreference';

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);
        $service->payments(new \Adyen\Model\Checkout\PaymentRequest($params));
    }

    public static function failurePaymentsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/invalid-merchant-account.json', 403, "Invalid Merchant Account"),
            array('tests/Resources/Checkout/payments-forbidden.json', 403, "Forbidden")
        );
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsDetailsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $params = array(
            'merchantAccount' => "YourMerchantAccount",
            'paymentData' => 'Ab02b4c0!BQABAgCJN1wRZuGJmq8dMncmypvknj9s7l5Tj...',
            'details' => array(
                'MD' => 'sdfsdfsdf...',
                'PaRes' => 'sdkfhskdjfsdf...'
            ),
        );

        $result = $service->paymentsDetails(new \Adyen\Model\Checkout\PaymentDetailsRequest($params));

        self::assertEquals('Authorised', $result['resultCode']);
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $paymentCompletionDetails = new \Adyen\Model\Checkout\PaymentCompletionDetails();
        $paymentCompletionDetails->setMD('sdfsdfsdf...');
        $paymentCompletionDetails->setPaRes('sdkfhskdjfsdf...');

        $paymentDetailsRequest = new \Adyen\Model\Checkout\PaymentDetailsRequest();
        $paymentDetailsRequest->setPaymentData('Ab02b4c0!BQABAgCJN1wRZuGJmq8dMncmypvknj9s7l5Tj...');
        $paymentDetailsRequest->setDetails($paymentCompletionDetails);

        $result = $service->paymentsDetails($paymentDetailsRequest);
        self::assertEquals('Authorised', $result->getResultCode());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentDetailsResponse::class, $result);
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentsDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $paymentDetailsRequest = new \Adyen\Model\Checkout\PaymentDetailsRequest();
        $paymentDetailsRequest->setPaymentData('Ab02b4c0!BQABAgCJN1wRZuGJmq8dMncmypvknj9s7l5Tj...');

        $resultArray = $service->paymentsDetails($paymentDetailsRequest)->toArray();

        self::assertEquals('Authorised', $resultArray['resultCode']);
        self::assertEquals(
            array('liabilityShift' => 'true', 'refusalReasonRaw' => 'AUTHORISED'),
            $resultArray['additionalData']
        );
    }

    public static function successPaymentsDetailsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/payments-details-success.json', 200)
        );
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successSessionsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testSessionsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $params = array (
            'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
            'amount' =>
                array (
                    'value' => 100,
                    'currency' => 'EUR',
                ),
            'returnUrl' => 'https://your-company.com/checkout?shopperOrder=12xy..',
            'reference' => 'YOUR_PAYMENT_REFERENCE',
            'countryCode' => 'NL',
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];
        $expectedParams['mode'] = 'embedded';
        $expectedParams['splitCardFundingSources'] = false;
        $expectedParams['threeDSAuthenticationOnly'] = false;

        $result = $service->sessions(new CreateCheckoutSessionRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotNull($result['sessionData']);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successSessionsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testSessionsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(100);

        $createCheckoutSessionRequest = new \Adyen\Model\Checkout\CreateCheckoutSessionRequest();
        $createCheckoutSessionRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $createCheckoutSessionRequest->setAmount($amount);
        $createCheckoutSessionRequest->setReturnUrl('https://your-company.com/checkout?shopperOrder=12xy..');
        $createCheckoutSessionRequest->setReference('YOUR_PAYMENT_REFERENCE');
        $createCheckoutSessionRequest->setCountryCode('NL');

        $expectedParams = array (
            'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
            'amount' =>
                array (
                    'value' => 100,
                    'currency' => 'EUR',
                ),
            'returnUrl' => 'https://your-company.com/checkout?shopperOrder=12xy..',
            'reference' => 'YOUR_PAYMENT_REFERENCE',
            'countryCode' => 'NL',
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];
        $expectedParams['mode'] = 'embedded';
        $expectedParams['splitCardFundingSources'] = false;
        $expectedParams['threeDSAuthenticationOnly'] = false;

        $result = $service->sessions($createCheckoutSessionRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotNull($result->getSessionData());
        self::assertInstanceOf(\Adyen\Model\Checkout\CreateCheckoutSessionResponse::class, $result);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successSessionsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testSessionsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $createCheckoutSessionRequest = new \Adyen\Model\Checkout\CreateCheckoutSessionRequest();
        $createCheckoutSessionRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $createCheckoutSessionRequest->setReference('YOUR_PAYMENT_REFERENCE');

        $resultArray = $service->sessions($createCheckoutSessionRequest)->toArray();

        self::assertEquals('CS16116100127511AF', $resultArray['id']);
        self::assertEquals(array('currency' => 'EUR', 'value' => 100), $resultArray['amount']);
        self::assertEquals('2021-10-07T17:10:07+02:00', $resultArray['expiresAt']);
        self::assertNotEmpty($resultArray['sessionData']);
    }

    public static function successSessionsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/sessions-success.json', 200),
        );
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider invalidSessionsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testSessionsInvalidWithArray(
        string $jsonFile,
        int $httpStatus,
        string $expectedExceptionMessage
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $params = array (
            'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
            'returnUrl' => 'https://your-company.com/checkout?shopperOrder=12xy..',
            'reference' => 'YOUR_PAYMENT_REFERENCE',
            'countryCode' => 'NL',
        );

        $this->expectException(\Adyen\Exception\AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);

        $service->sessions(new CreateCheckoutSessionRequest($params));
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider invalidSessionsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testSessionsInvalid(string $jsonFile, int $httpStatus, string $expectedExceptionMessage): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $createCheckoutSessionRequest = new \Adyen\Model\Checkout\CreateCheckoutSessionRequest();
        $createCheckoutSessionRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $createCheckoutSessionRequest->setReturnUrl('https://your-company.com/checkout?shopperOrder=12xy..');
        $createCheckoutSessionRequest->setReference('YOUR_PAYMENT_REFERENCE');
        $createCheckoutSessionRequest->setCountryCode('NL');

        $this->expectException(\Adyen\Exception\AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);

        $service->sessions($createCheckoutSessionRequest);
    }

    public static function invalidSessionsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/sessions-invalid.json', 422, "Required field 'amount' is null"),
        );
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successCardDetailsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testCardDetailsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);
        $params = array (
            "merchantAccount" => "YOUR_MERCHANT_ACCOUNT",
            "cardNumber" => "411111",
        );

        $expectedParams = $params;

        $result = $service->cardDetails(new CardDetailsRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotNull($result['brands']);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successCardDetailsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testCardDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $cardDetailsRequest = new \Adyen\Model\Checkout\CardDetailsRequest();
        $cardDetailsRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $cardDetailsRequest->setCardNumber("411111");

        $expectedParams = array (
            "merchantAccount" => "YOUR_MERCHANT_ACCOUNT",
            "cardNumber" => "411111",
        );

        $result = $service->cardDetails($cardDetailsRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotNull($result->getBrands());
        self::assertInstanceOf(\Adyen\Model\Checkout\CardDetailsResponse::class, $result);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successCardDetailsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testCardDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $cardDetailsRequest = new \Adyen\Model\Checkout\CardDetailsRequest();
        $cardDetailsRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $cardDetailsRequest->setCardNumber("411111");

        $resultArray = $service->cardDetails($cardDetailsRequest)->toArray();

        self::assertEquals(
            array(
                'brands' => array(
                    array('type' => 'visa', 'supported' => true),
                    array('type' => 'cartebancaire', 'supported' => true),
                ),
            ),
            $resultArray
        );
    }

    public static function successCardDetailsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/cardDetails-success.json', 200),
        );
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successGetResultOfPaymentSessionProvider
     */
    public function testGetResultOfPaymentSessionSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $result = $service->getResultOfPaymentSession('CS12345678', 'X123..');

        $request = $container[0]['request'];
        self::assertEquals('GET', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\SessionResultResponse::class, $result);
        self::assertEquals('CS12345678', $result->getId());
        self::assertEquals('completed', $result->getStatus());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successGetResultOfPaymentSessionProvider
     */
    public function testGetResultOfPaymentSessionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $resultArray = $service->getResultOfPaymentSession('CS12345678', 'X123..')->toArray();

        self::assertEquals('CS12345678', $resultArray['id']);
        self::assertEquals('completed', $resultArray['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdateSessionProvider
     */
    public function testUpdateSessionSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $patchRequest = new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest();
        $patchRequest->setAmount($amount);
        $patchRequest->setSessionData("Ab02b4c0!BQABAgBQvzTGGqRpQ0M...");

        $expectedParams = array(
            'amount' => array('currency' => "EUR", 'value' => 1000),
            'sessionData' => "Ab02b4c0!BQABAgBQvzTGGqRpQ0M...",
        );

        $result = $service->updateSession('CS12345678', $patchRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        $request = $container[0]['request'];
        self::assertEquals('PATCH', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutSessionPatchSessionResponse::class, $result);
        self::assertNotEmpty($result->getSessionData());
    }

    public function testUpdateSessionIncludesApiKey(): void
    {
        $service = new PaymentsApi($this->createConfiguration());

        $request = $service->updateSessionRequest(
            'session-id',
            new CheckoutSessionPatchSessionRequest()
        );

        self::assertSame('MockAPIKey', $request->getHeaderLine('X-API-Key'));
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdateSessionProvider
     */
    public function testUpdateSessionSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $params = array(
            'amount' => array('currency' => "EUR", 'value' => 1000),
            'sessionData' => "Ab02b4c0!BQABAgBQvzTGGqRpQ0M...",
        );

        $expectedParams = $params;

        $result = $service->updateSession(
            'CS12345678',
            new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotEmpty($result['sessionData']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdateSessionProvider
     */
    public function testUpdateSessionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $patchRequest = new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest();
        $patchRequest->setSessionData("Ab02b4c0!BQABAgBQvzTGGqRpQ0M...");

        $resultArray = $service->updateSession('CS12345678', $patchRequest)->toArray();

        self::assertEquals('Ab02b4c0!BQABAgBQvzTGGqRpQ0M...', $resultArray['sessionData']);
    }

    public function testPaymentRequestTaxCalculationAllowsBrazilAndIndia(): void
    {
        $allowedCountryCodes = (new PaymentRequestTaxCalculation())->getTaxCountryCodeAllowableValues();

        self::assertContains(PaymentRequestTaxCalculation::TAX_COUNTRY_CODE_BR, $allowedCountryCodes);
        self::assertContains(PaymentRequestTaxCalculation::TAX_COUNTRY_CODE_IN, $allowedCountryCodes);
    }

    /**
     * @dataProvider paymentsTaxCalculationProvider
     */
    public function testPaymentsSendsTaxCalculation(PaymentRequest $paymentRequest, array $expectedFields): void
    {
        $container = [];
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-success.json', 200, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->payments($paymentRequest);

        $body = json_decode((string) $container[0]['request']->getBody(), true);
        self::assertSame('YOUR_MERCHANT_ACCOUNT', $body['merchantAccount']);
        foreach ($expectedFields as $field => $expectedValue) {
            self::assertArrayHasKey($field, $body);
            self::assertJsonStringEqualsJsonString(
                json_encode($expectedValue, JSON_THROW_ON_ERROR),
                json_encode($body[$field], JSON_THROW_ON_ERROR)
            );
        }
    }

    public static function paymentsTaxCalculationProvider(): array
    {
        return [
            'BR tax amounts' => [
                (new PaymentRequest())
                    ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
                    ->setTaxCalculation(
                        (new BrTaxCalculation())
                            ->setTaxCountryCode('BR')
                            ->setFiscalDocument((new FiscalDocument())->setId('FD0000000000000001'))
                            ->setTaxAmounts([
                                (new TaxAmountEntry())
                                    ->setType(TaxAmountEntry::TYPE_BR_CBS)
                                    ->setTaxAmount((new Amount())->setCurrency('BRL')->setValue(900)),
                                (new TaxAmountEntry())
                                    ->setType(TaxAmountEntry::TYPE_BR_IBS)
                                    ->setTaxAmount((new Amount())->setCurrency('BRL')->setValue(100)),
                            ])
                    ),
                [
                    'taxCalculation' => [
                        'taxCountryCode' => 'BR',
                        'fiscalDocument' => ['id' => 'FD0000000000000001'],
                        'taxAmounts' => [
                            ['type' => 'brCbs', 'taxAmount' => ['currency' => 'BRL', 'value' => 900]],
                            ['type' => 'brIbs', 'taxAmount' => ['currency' => 'BRL', 'value' => 100]],
                        ],
                    ],
                ],
            ],
            'IN tokenized calculation and shopper tax identification' => [
                (new PaymentRequest())
                    ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
                    ->setTaxCalculation(
                        (new TokenizedTaxCalculation())
                            ->setTaxCountryCode('IN')
                            ->setTaxCalculationToken('TCT_0123456789abcdef')
                    )
                    ->setShopperTaxIdentification(
                        (new TokenizedShopperTaxIdentification())
                            ->setVerifiedShopperTaxIdentificationToken('VSTI_0123456789abcdef')
                    ),
                [
                    'taxCalculation' => [
                        'taxCountryCode' => 'IN',
                        'taxCalculationToken' => 'TCT_0123456789abcdef',
                    ],
                    'shopperTaxIdentification' => [
                        'verifiedShopperTaxIdentificationToken' => 'VSTI_0123456789abcdef',
                    ],
                ],
            ],
        ];
    }

    public function testSessionsSendsAndReturnsBrTaxCalculation(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/sessions-tax-calculation-success.json',
            201,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $response = $service->sessions(
            (new CreateCheckoutSessionRequest())
                ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
                ->setReference('YOUR_PAYMENT_REFERENCE')
                ->setTaxCalculation(
                    (new BrTaxCalculation())
                        ->setTaxCountryCode('BR')
                        ->setFiscalDocument((new FiscalDocument())->setId('FD0000000000000001'))
                )
        );

        $body = json_decode((string) $container[0]['request']->getBody(), true);
        self::assertSame('YOUR_PAYMENT_REFERENCE', $body['reference']);
        self::assertJsonStringEqualsJsonString(
            json_encode([
                'taxCountryCode' => 'BR',
                'fiscalDocument' => ['id' => 'FD0000000000000001'],
            ], JSON_THROW_ON_ERROR),
            json_encode($body['taxCalculation'], JSON_THROW_ON_ERROR)
        );

        $taxCalculation = $response->getTaxCalculation();
        self::assertInstanceOf(BrTaxCalculation::class, $taxCalculation);
        self::assertSame('BR', $taxCalculation->getTaxCountryCode());
        self::assertSame('FD0000000000000001', $taxCalculation->getFiscalDocument()->getId());
        self::assertCount(2, $taxCalculation->getTaxAmounts());
        self::assertSame(TaxAmountEntry::TYPE_BR_CBS, $taxCalculation->getTaxAmounts()[0]->getType());
        self::assertSame(900, $taxCalculation->getTaxAmounts()[0]->getTaxAmount()->getValue());
        self::assertSame(TaxAmountEntry::TYPE_BR_IBS, $taxCalculation->getTaxAmounts()[1]->getType());
        self::assertSame('BRL', $taxCalculation->getTaxAmounts()[1]->getTaxAmount()->getCurrency());
    }

    public function testUpdateSessionSendsLineItemsSplitsAndReturnUrl(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/updateSession-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->updateSession(
            'CS12345678',
            (new CheckoutSessionPatchSessionRequest())
                ->setSessionData('Ab02b4c0!BQABAgBQvzTGGqRpQ0M...')
                ->setReturnUrl(self::RETURN_URL)
                ->setLineItems([
                    (new SessionPatchLineItem())
                        ->setId('Item #1')
                        ->setDescription('Red shoes')
                        ->setQuantity(2)
                        ->setAmountIncludingTax(500),
                ])
                ->setSplits([
                    (new SessionPatchSplit())
                        ->setType('BalanceAccount')
                        ->setAccount('BA00000000000000000000001')
                        ->setReference('YOUR_SPLIT_REFERENCE')
                        ->setAmount((new SessionPatchSplitAmount())->setCurrency('EUR')->setValue(1000)),
                ])
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/sessions/CS12345678', (string) $request->getUri());
        self::assertJsonStringEqualsJsonString(
            json_encode([
                'sessionData' => 'Ab02b4c0!BQABAgBQvzTGGqRpQ0M...',
                'returnUrl' => self::RETURN_URL,
                'lineItems' => [
                    ['id' => 'Item #1', 'description' => 'Red shoes', 'quantity' => 2, 'amountIncludingTax' => 500],
                ],
                'splits' => [
                    [
                        'type' => 'BalanceAccount',
                        'account' => 'BA00000000000000000000001',
                        'reference' => 'YOUR_SPLIT_REFERENCE',
                        'amount' => ['currency' => 'EUR', 'value' => 1000],
                    ],
                ],
            ], JSON_THROW_ON_ERROR),
            (string) $request->getBody()
        );
    }

    public function testCardDetailsSendsStoredPaymentMethodFields(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/cardDetails-success.json',
            200,
            $container
        );
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $service->cardDetails(
            (new CardDetailsRequest())
                ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
                ->setShopperReference('YOUR_SHOPPER_REFERENCE')
                ->setStoredPaymentMethodId('8315050000000000')
        );

        self::assertJsonStringEqualsJsonString(
            json_encode([
                'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
                'shopperReference' => 'YOUR_SHOPPER_REFERENCE',
                'storedPaymentMethodId' => '8315050000000000',
            ], JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testPaymentsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->payments(
                new \Adyen\Model\Checkout\PaymentRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     */
    public function testPaymentMethodsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {

        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $service->paymentMethods(new PaymentMethodsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/paymentMethods',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     */
    public function testPaymentMethodsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {

        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();
        $service = new PaymentsApi($config, $client);

        $service->paymentMethods(new PaymentMethodsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/paymentMethods',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     */
    public function testPaymentMethodsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        [$result, $statusCode, $headers] = $service->paymentMethodsWithHttpInfo(new PaymentMethodsRequest());
        self::assertNotNull($result->getPaymentMethods());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentMethodsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     */
    public function testPaymentMethodsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $promise = $service->paymentMethodsAsync(new PaymentMethodsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();
        self::assertNotNull($result->getPaymentMethods());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentMethodsResponse::class, $result);
    }

    /**
     * @dataProvider successPaymentMethodsProvider
     */
    public function testPaymentMethodsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new PaymentsApi($config, $client);

        $promise = $service->paymentMethodsAsyncWithHttpInfo(new PaymentMethodsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();
        self::assertNotNull($result->getPaymentMethods());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentMethodsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     */
    public function testPaymentsDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $service->paymentsDetails(new \Adyen\Model\Checkout\PaymentDetailsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/payments/details',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     */
    public function testPaymentsDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();

        $service = new PaymentsApi($config, $client);

        $service->paymentsDetails(new \Adyen\Model\Checkout\PaymentDetailsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments/details',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     */
    public function testPaymentsDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $paymentCompletionDetails = new \Adyen\Model\Checkout\PaymentCompletionDetails();
        $paymentCompletionDetails->setMD('sdfsdfsdf...');
        $paymentCompletionDetails->setPaRes('sdkfhskdjfsdf...');

        $paymentDetailsRequest = new \Adyen\Model\Checkout\PaymentDetailsRequest();
        $paymentDetailsRequest->setPaymentData('Ab02b4c0!BQABAgCJN1wRZuGJmq8dMncmypvknj9s7l5Tj...');
        $paymentDetailsRequest->setDetails($paymentCompletionDetails);

        [$result, $statusCode, $headers] = $service->paymentsDetailsWithHttpInfo($paymentDetailsRequest);
        self::assertEquals('Authorised', $result->getResultCode());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentDetailsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     */
    public function testPaymentsDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $promise = $service->paymentsDetailsAsync(new \Adyen\Model\Checkout\PaymentDetailsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();
        self::assertEquals('Authorised', $result->getResultCode());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentDetailsResponse::class, $result);
    }

    /**
     * @dataProvider successPaymentsDetailsProvider
     */
    public function testPaymentsDetailsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $promise = $service->paymentsDetailsAsyncWithHttpInfo(new \Adyen\Model\Checkout\PaymentDetailsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();
        self::assertEquals('Authorised', $result->getResultCode());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentDetailsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testPaymentsDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->paymentsDetails(
                new \Adyen\Model\Checkout\PaymentDetailsRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testPaymentsDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->paymentsDetailsAsync(
                new \Adyen\Model\Checkout\PaymentDetailsRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successSessionsProvider
     */
    public function testSessionsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $service->sessions(new \Adyen\Model\Checkout\CreateCheckoutSessionRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/sessions',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSessionsProvider
     */
    public function testSessionsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();

        $service = new PaymentsApi($config, $client);

        $service->sessions(new \Adyen\Model\Checkout\CreateCheckoutSessionRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/sessions',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSessionsProvider
     */
    public function testSessionsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(100);

        $createCheckoutSessionRequest = new \Adyen\Model\Checkout\CreateCheckoutSessionRequest();
        $createCheckoutSessionRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $createCheckoutSessionRequest->setAmount($amount);
        $createCheckoutSessionRequest->setReturnUrl('https://your-company.com/checkout?shopperOrder=12xy..');
        $createCheckoutSessionRequest->setReference('YOUR_PAYMENT_REFERENCE');
        $createCheckoutSessionRequest->setCountryCode('NL');

        [$result, $statusCode, $headers] = $service->sessionsWithHttpInfo($createCheckoutSessionRequest);

        self::assertNotNull($result->getSessionData());
        self::assertInstanceOf(\Adyen\Model\Checkout\CreateCheckoutSessionResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successSessionsProvider
     */
    public function testSessionsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $promise = $service->sessionsAsync(new \Adyen\Model\Checkout\CreateCheckoutSessionRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertNotNull($result->getSessionData());
        self::assertInstanceOf(\Adyen\Model\Checkout\CreateCheckoutSessionResponse::class, $result);
    }

    /**
     * @dataProvider successSessionsProvider
     */
    public function testSessionsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $promise = $service->sessionsAsyncWithHttpInfo(new \Adyen\Model\Checkout\CreateCheckoutSessionRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertNotNull($result->getSessionData());
        self::assertInstanceOf(\Adyen\Model\Checkout\CreateCheckoutSessionResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testSessionsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->sessions(
                new \Adyen\Model\Checkout\CreateCheckoutSessionRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testSessionsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->sessionsAsync(
                new \Adyen\Model\Checkout\CreateCheckoutSessionRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successCardDetailsProvider
     */
    public function testCardDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $service->cardDetails(new \Adyen\Model\Checkout\CardDetailsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/cardDetails',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCardDetailsProvider
     */
    public function testCardDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();

        $service = new PaymentsApi($config, $client);

        $service->cardDetails(new \Adyen\Model\Checkout\CardDetailsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/cardDetails',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCardDetailsProvider
     */
    public function testCardDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $cardDetailsRequest = new \Adyen\Model\Checkout\CardDetailsRequest();
        $cardDetailsRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $cardDetailsRequest->setCardNumber("411111");

        [$result, $statusCode, $headers] = $service->cardDetailsWithHttpInfo($cardDetailsRequest);

        self::assertNotNull($result->getBrands());
        self::assertInstanceOf(\Adyen\Model\Checkout\CardDetailsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successCardDetailsProvider
     */
    public function testCardDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $promise = $service->cardDetailsAsync(new \Adyen\Model\Checkout\CardDetailsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertNotNull($result->getBrands());
        self::assertInstanceOf(\Adyen\Model\Checkout\CardDetailsResponse::class, $result);
    }

    /**
     * @dataProvider successCardDetailsProvider
     */
    public function testCardDetailsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentsApi($config, $client);

        $promise = $service->cardDetailsAsyncWithHttpInfo(new \Adyen\Model\Checkout\CardDetailsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertNotNull($result->getBrands());
        self::assertInstanceOf(\Adyen\Model\Checkout\CardDetailsResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testCardDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->cardDetails(
                new \Adyen\Model\Checkout\CardDetailsRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCardDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->cardDetailsAsync(
                new \Adyen\Model\Checkout\CardDetailsRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetResultOfPaymentSessionProvider(): array
    {
        return [
            ['tests/Resources/Checkout/getResultOfPaymentSession-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetResultOfPaymentSessionProvider
     */
    public function testGetResultOfPaymentSessionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->getResultOfPaymentSessionWithHttpInfo('CS12345678', 'X123..');

        $request = $container[0]['request'];
        self::assertEquals('GET', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\SessionResultResponse::class, $result);
        self::assertEquals('CS12345678', $result->getId());
        self::assertEquals('completed', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetResultOfPaymentSessionProvider
     */
    public function testGetResultOfPaymentSessionAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $promise = $service->getResultOfPaymentSessionAsync('CS12345678', 'X123..');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        $request = $container[0]['request'];
        self::assertEquals('GET', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\SessionResultResponse::class, $result);
        self::assertEquals('CS12345678', $result->getId());
        self::assertEquals('completed', $result->getStatus());
    }

    public function testGetResultOfPaymentSessionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->getResultOfPaymentSession(
                'CS12345678',
                'X123..'
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetResultOfPaymentSessionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->getResultOfPaymentSessionAsync(
                'CS12345678',
                'X123..'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateSessionProvider(): array
    {
        return [
            ['tests/Resources/Checkout/updateSession-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateSessionProvider
     */
    public function testUpdateSessionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $patchRequest = new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest();
        $patchRequest->setAmount($amount);
        $patchRequest->setSessionData("Ab02b4c0!BQABAgBQvzTGGqRpQ0M...");

        [$result, $statusCode, $headers] = $service->updateSessionWithHttpInfo('CS12345678', $patchRequest);

        $request = $container[0]['request'];
        self::assertEquals('PATCH', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutSessionPatchSessionResponse::class, $result);
        self::assertNotEmpty($result->getSessionData());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successUpdateSessionProvider
     */
    public function testUpdateSessionAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $patchRequest = new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest();
        $patchRequest->setAmount($amount);
        $patchRequest->setSessionData("Ab02b4c0!BQABAgBQvzTGGqRpQ0M...");

        $promise = $service->updateSessionAsync('CS12345678', $patchRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        $request = $container[0]['request'];
        self::assertEquals('PATCH', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutSessionPatchSessionResponse::class, $result);
        self::assertNotEmpty($result->getSessionData());
    }

    /**
     * @dataProvider successUpdateSessionProvider
     */
    public function testUpdateSessionAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(1000);

        $patchRequest = new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest();
        $patchRequest->setAmount($amount);
        $patchRequest->setSessionData("Ab02b4c0!BQABAgBQvzTGGqRpQ0M...");

        $promise = $service->updateSessionAsyncWithHttpInfo('CS12345678', $patchRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        $request = $container[0]['request'];
        self::assertEquals('PATCH', $request->getMethod());
        self::assertInstanceOf(\Adyen\Model\Checkout\CheckoutSessionPatchSessionResponse::class, $result);
        self::assertNotEmpty($result->getSessionData());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testUpdateSessionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->updateSession(
                'CS12345678',
                new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateSessionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentsApi($this->createConfiguration(), $client);

        try {
            $service->updateSessionAsync(
                'CS12345678',
                new \Adyen\Model\Checkout\CheckoutSessionPatchSessionRequest()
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
