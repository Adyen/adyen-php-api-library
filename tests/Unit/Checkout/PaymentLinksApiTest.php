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
use Adyen\Model\Checkout\PaymentLinkRequest;
use Adyen\Model\Checkout\UpdatePaymentLinkRequest;
use Adyen\Service\Checkout\PaymentLinksApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class PaymentLinksApiTest extends BaseTest
{
    public function testGetPaymentLinkSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payment-links-success.json',
            200,
            $container
        );
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        $service->getPaymentLink('linkId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/paymentLinks/linkId', (string) $request->getUri());
    }

    public function testGetPaymentLinkSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payment-links-success.json',
            200,
            $container
        );
        $service = new PaymentLinksApi($this->createLiveConfiguration(), $client);

        $service->getPaymentLink('linkId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/paymentLinks/linkId',
            (string) $request->getUri()
        );
    }

    public function testPaymentLinksSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payment-links-success.json',
            200,
            $container
        );
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        $service->paymentLinks(new PaymentLinkRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/paymentLinks', (string) $request->getUri());
    }

    public function testPaymentLinksSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payment-links-success.json',
            200,
            $container
        );
        $service = new PaymentLinksApi($this->createLiveConfiguration(), $client);

        $service->paymentLinks(new PaymentLinkRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/paymentLinks',
            (string) $request->getUri()
        );
    }

    public function testUpdatePaymentLinkSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payment-links-expired.json',
            200,
            $container
        );
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        $service->updatePaymentLink('linkId', new UpdatePaymentLinkRequest());

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/paymentLinks/linkId', (string) $request->getUri());
    }

    public function testUpdatePaymentLinkSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payment-links-expired.json',
            200,
            $container
        );
        $service = new PaymentLinksApi($this->createLiveConfiguration(), $client);

        $service->updatePaymentLink('linkId', new UpdatePaymentLinkRequest());

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/paymentLinks/linkId',
            (string) $request->getUri()
        );
    }

    public function testPaymentLinksOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        try {
            $service->paymentLinks(new PaymentLinkRequest());
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testPaymentLinksAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        try {
            $service->paymentLinksAsync(new PaymentLinkRequest())->wait();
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
     * @dataProvider failurePaymentsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentLinksFailure(
        string $jsonFile,
        int $httpStatus,
        string $expectedExceptionMessage
    ): void {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentLinksApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $billingAddress = new \Adyen\Model\Checkout\Address();
        $billingAddress->setStreet("Roque Petroni Jr");
        $billingAddress->setPostalCode("59000060");
        $billingAddress->setCity("São Paulo");
        $billingAddress->setHouseNumberOrName("999");
        $billingAddress->setCountry("BR");
        $billingAddress->setStateOrProvince("SP");

        $deliveryAddress = new \Adyen\Model\Checkout\Address();
        $deliveryAddress->setStreet("Roque Petroni Jr");
        $deliveryAddress->setPostalCode("59000060");
        $deliveryAddress->setCity("São Paulo");
        $deliveryAddress->setHouseNumberOrName("999");
        $deliveryAddress->setCountry("BR");
        $deliveryAddress->setStateOrProvince("SP");

        $paymentLinkRequest = new \Adyen\Model\Checkout\PaymentLinkRequest();
        $paymentLinkRequest->setMerchantAccount("YourMerchantAccount");
        $paymentLinkRequest->setReference('12345');
        $paymentLinkRequest->setAmount($amount);
        $paymentLinkRequest->setCountryCode("BR");
        $paymentLinkRequest->setShopperReference("YourUniqueShopperId");
        $paymentLinkRequest->setShopperEmail("test@email.com");
        $paymentLinkRequest->setShopperLocale("pt_BR");
        $paymentLinkRequest->setBillingAddress($billingAddress);
        $paymentLinkRequest->setDeliveryAddress($deliveryAddress);


        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage($expectedExceptionMessage);
        $service->paymentLinks($paymentLinkRequest);
    }

    public static function failurePaymentsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/invalid-merchant-account.json', 403, "Invalid Merchant Account"),
            array('tests/Resources/Checkout/payments-forbidden.json', 403, "Forbidden")
        );
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successPaymentsLinkProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentLinksSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $params = array(
            'merchantAccount' => "YourMerchantAccount",
            'reference' => '12345',
            'amount' => array('currency' => "BRL", 'value' => 1250),
            'countryCode' => "BR",
            'shopperReference' => "YourUniqueShopperId",
            'shopperEmail' => "test@email.com",
            'shopperLocale' => "pt_BR",
            'billingAddress' => $this->getExampleAddressStruct(),
            'deliveryAddress' => $this->getExampleAddressStruct(),
        );

        $result = $service->paymentLinks(new PaymentLinkRequest($params));

        self::assertStringContainsString('payByLink.shtml', $result['url']);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successPaymentsLinkProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentLinksSuccess(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentLinksApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $billingAddress = new \Adyen\Model\Checkout\Address();
        $billingAddress->setStreet("Roque Petroni Jr");
        $billingAddress->setPostalCode("59000060");
        $billingAddress->setCity("São Paulo");
        $billingAddress->setHouseNumberOrName("999");
        $billingAddress->setCountry("BR");
        $billingAddress->setStateOrProvince("SP");

        $deliveryAddress = new \Adyen\Model\Checkout\Address();
        $deliveryAddress->setStreet("Roque Petroni Jr");
        $deliveryAddress->setPostalCode("59000060");
        $deliveryAddress->setCity("São Paulo");
        $deliveryAddress->setHouseNumberOrName("999");
        $deliveryAddress->setCountry("BR");
        $deliveryAddress->setStateOrProvince("SP");

        $paymentLinkRequest = new \Adyen\Model\Checkout\PaymentLinkRequest();
        $paymentLinkRequest->setMerchantAccount("YourMerchantAccount");
        $paymentLinkRequest->setReference('12345');
        $paymentLinkRequest->setAmount($amount);
        $paymentLinkRequest->setCountryCode("BR");
        $paymentLinkRequest->setShopperReference("YourUniqueShopperId");
        $paymentLinkRequest->setShopperEmail("test@email.com");
        $paymentLinkRequest->setShopperLocale("pt_BR");
        $paymentLinkRequest->setBillingAddress($billingAddress);
        $paymentLinkRequest->setDeliveryAddress($deliveryAddress);

        $result = $service->paymentLinks($paymentLinkRequest);

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
    }

    public static function successPaymentsLinkProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/payment-links-success.json', 200)
        );
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdatePaymentLinkProvider
     */
    public function testUpdatePaymentLinkSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $params = array(
            'status' => "expired"
        );

        $expectedParams = $params;

        $result = $service->updatePaymentLink('linkid', new UpdatePaymentLinkRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('expired', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdatePaymentLinkProvider
     */
    public function testUpdatePaymentLinkSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $updatePaymentLinkRequest = new \Adyen\Model\Checkout\UpdatePaymentLinkRequest();
        $updatePaymentLinkRequest->setStatus("expired");

        $expectedParams = array(
            'status' => "expired"
        );

        $result = $service->updatePaymentLink('linkid', $updatePaymentLinkRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('expired', $result->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdatePaymentLinkProvider
     */
    public function testUpdatePaymentLinkSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $updatePaymentLinkRequest = new \Adyen\Model\Checkout\UpdatePaymentLinkRequest();
        $updatePaymentLinkRequest->setStatus("expired");

        $resultArray = $service->updatePaymentLink('linkid', $updatePaymentLinkRequest)->toArray();

        self::assertEquals('expired', $resultArray['status']);
        self::assertEquals(array('currency' => 'BRL', 'value' => 1250), $resultArray['amount']);
        self::assertEquals('2020-06-30T08:23:18+00:00', $resultArray['expiresAt']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successGetPaymentLinkProvider
     */
    public function testGetPaymentLinkSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $result = $service->getPaymentLink('linkId');

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentLinksInvalidWithArray(): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-links-invalid.json', 422);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $params = array(
            'merchantAccount' => "YourMerchantAccount",
            'amount' => array('currency' => "BRL", 'value' => 1250),
            'countryCode' => "BR",
            'shopperReference' => "YourUniqueShopperId",
            'shopperEmail' => "test@email.com",
            'shopperLocale' => "pt_BR",
            'billingAddress' => $this->getExampleAddressStruct(),
            'deliveryAddress' => $this->getExampleAddressStruct(),
        );

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('Reference Missing');

        $service->paymentLinks(new PaymentLinkRequest($params));
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testPaymentLinksInvalid(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-links-invalid.json', 422);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $billingAddress = new \Adyen\Model\Checkout\Address();
        $billingAddress->setStreet("Roque Petroni Jr");
        $billingAddress->setPostalCode("59000060");
        $billingAddress->setCity("São Paulo");
        $billingAddress->setHouseNumberOrName("999");
        $billingAddress->setCountry("BR");
        $billingAddress->setStateOrProvince("SP");

        $deliveryAddress = new \Adyen\Model\Checkout\Address();
        $deliveryAddress->setStreet("Roque Petroni Jr");
        $deliveryAddress->setPostalCode("59000060");
        $deliveryAddress->setCity("São Paulo");
        $deliveryAddress->setHouseNumberOrName("999");
        $deliveryAddress->setCountry("BR");
        $deliveryAddress->setStateOrProvince("SP");

        $paymentLinkRequest = new \Adyen\Model\Checkout\PaymentLinkRequest();
        $paymentLinkRequest->setMerchantAccount("YourMerchantAccount");
        $paymentLinkRequest->setAmount($amount);
        $paymentLinkRequest->setCountryCode("BR");
        $paymentLinkRequest->setShopperReference("YourUniqueShopperId");
        $paymentLinkRequest->setShopperEmail("test@email.com");
        $paymentLinkRequest->setShopperLocale("pt_BR");
        $paymentLinkRequest->setBillingAddress($billingAddress);
        $paymentLinkRequest->setDeliveryAddress($deliveryAddress);

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('Reference Missing');

        $service->paymentLinks($paymentLinkRequest);
    }

    private function getExampleAddressStruct(): array
    {
        return array(
            'street' => "Roque Petroni Jr",
            'postalCode' => "59000060",
            'city' => "São Paulo",
            'houseNumberOrName' => "999",
            'country' => "BR",
            'stateOrProvince' => "SP",
        );
    }

    /**
     * @dataProvider successPaymentsLinkProvider
     */
    public function testPaymentLinksSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentLinksApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $billingAddress = new \Adyen\Model\Checkout\Address();
        $billingAddress->setStreet("Roque Petroni Jr");
        $billingAddress->setPostalCode("59000060");
        $billingAddress->setCity("São Paulo");
        $billingAddress->setHouseNumberOrName("999");
        $billingAddress->setCountry("BR");
        $billingAddress->setStateOrProvince("SP");

        $deliveryAddress = new \Adyen\Model\Checkout\Address();
        $deliveryAddress->setStreet("Roque Petroni Jr");
        $deliveryAddress->setPostalCode("59000060");
        $deliveryAddress->setCity("São Paulo");
        $deliveryAddress->setHouseNumberOrName("999");
        $deliveryAddress->setCountry("BR");
        $deliveryAddress->setStateOrProvince("SP");

        $paymentLinkRequest = new \Adyen\Model\Checkout\PaymentLinkRequest();
        $paymentLinkRequest->setMerchantAccount("YourMerchantAccount");
        $paymentLinkRequest->setReference('12345');
        $paymentLinkRequest->setAmount($amount);
        $paymentLinkRequest->setCountryCode("BR");
        $paymentLinkRequest->setShopperReference("YourUniqueShopperId");
        $paymentLinkRequest->setShopperEmail("test@email.com");
        $paymentLinkRequest->setShopperLocale("pt_BR");
        $paymentLinkRequest->setBillingAddress($billingAddress);
        $paymentLinkRequest->setDeliveryAddress($deliveryAddress);

        [$result, $statusCode, $headers] = $service->paymentLinksWithHttpInfo($paymentLinkRequest);

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successPaymentsLinkProvider
     */
    public function testPaymentLinksAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentLinksApi($config, $client);

        $promise = $service->paymentLinksAsync(new \Adyen\Model\Checkout\PaymentLinkRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
    }

    /**
     * @dataProvider successPaymentsLinkProvider
     */
    public function testPaymentLinksAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentLinksApi($config, $client);

        $promise = $service->paymentLinksAsyncWithHttpInfo(new \Adyen\Model\Checkout\PaymentLinkRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successPaymentsLinkProvider
     */
    public function testPaymentLinksSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        // create Checkout client
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        // initialize service
        $service = new PaymentLinksApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $billingAddress = new \Adyen\Model\Checkout\Address();
        $billingAddress->setStreet("Roque Petroni Jr");
        $billingAddress->setPostalCode("59000060");
        $billingAddress->setCity("São Paulo");
        $billingAddress->setHouseNumberOrName("999");
        $billingAddress->setCountry("BR");
        $billingAddress->setStateOrProvince("SP");

        $deliveryAddress = new \Adyen\Model\Checkout\Address();
        $deliveryAddress->setStreet("Roque Petroni Jr");
        $deliveryAddress->setPostalCode("59000060");
        $deliveryAddress->setCity("São Paulo");
        $deliveryAddress->setHouseNumberOrName("999");
        $deliveryAddress->setCountry("BR");
        $deliveryAddress->setStateOrProvince("SP");

        $paymentLinkRequest = new \Adyen\Model\Checkout\PaymentLinkRequest();
        $paymentLinkRequest->setMerchantAccount("YourMerchantAccount");
        $paymentLinkRequest->setReference('12345');
        $paymentLinkRequest->setAmount($amount);
        $paymentLinkRequest->setCountryCode("BR");
        $paymentLinkRequest->setShopperReference("YourUniqueShopperId");
        $paymentLinkRequest->setShopperEmail("test@email.com");
        $paymentLinkRequest->setShopperLocale("pt_BR");
        $paymentLinkRequest->setBillingAddress($billingAddress);
        $paymentLinkRequest->setDeliveryAddress($deliveryAddress);

        $result = $service->paymentLinks($paymentLinkRequest);
        $result = $result->toArray();
        self::assertIsArray($result);

        self::assertStringContainsString('payByLink.shtml', $result['url']);
    }

    public static function successGetPaymentLinkProvider(): array
    {
        return [
            ['tests/Resources/Checkout/payment-links-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPaymentLinkProvider
     */
    public function testGetPaymentLinkSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        [$result, $statusCode, $headers] = $service->getPaymentLinkWithHttpInfo('linkId');

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetPaymentLinkProvider
     */
    public function testGetPaymentLinkAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $promise = $service->getPaymentLinkAsync('linkId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertStringContainsString('payByLink.shtml', $result['url']);
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
    }

    /**
     * @dataProvider successGetPaymentLinkProvider
     */
    public function testGetPaymentLinkSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $result = $service->getPaymentLink('linkId');
        $result = $result->toArray();
        self::assertIsArray($result);

        self::assertStringContainsString('payByLink.shtml', $result['url']);
    }

    public function testGetPaymentLinkOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentLink(
                'linkId'
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPaymentLinkAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        try {
            $service->getPaymentLinkAsync(
                'linkId'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdatePaymentLinkProvider(): array
    {
        return [
            ['tests/Resources/Checkout/payment-links-expired.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdatePaymentLinkProvider
     */
    public function testUpdatePaymentLinkSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $updatePaymentLinkRequest = new \Adyen\Model\Checkout\UpdatePaymentLinkRequest();
        $updatePaymentLinkRequest->setStatus("expired");

        [$result, $statusCode, $headers] = $service->updatePaymentLinkWithHttpInfo('linkid', $updatePaymentLinkRequest);

        self::assertEquals('expired', $result->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successUpdatePaymentLinkProvider
     */
    public function testUpdatePaymentLinkAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $promise = $service->updatePaymentLinkAsync('linkid', new \Adyen\Model\Checkout\UpdatePaymentLinkRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertEquals('expired', $result->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
    }

    /**
     * @dataProvider successUpdatePaymentLinkProvider
     */
    public function testUpdatePaymentLinkAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new PaymentLinksApi($config, $client);

        $updatePaymentLinkRequest = new \Adyen\Model\Checkout\UpdatePaymentLinkRequest();
        $updatePaymentLinkRequest->setStatus("expired");

        $promise = $service->updatePaymentLinkAsyncWithHttpInfo('linkid', $updatePaymentLinkRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertEquals('expired', $result->getStatus());
        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentLinkResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testUpdatePaymentLinkOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        try {
            $service->updatePaymentLink(
                'linkId',
                new \Adyen\Model\Checkout\UpdatePaymentLinkRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdatePaymentLinkAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new PaymentLinksApi($this->createConfiguration(), $client);

        try {
            $service->updatePaymentLinkAsync(
                'linkId',
                new \Adyen\Model\Checkout\UpdatePaymentLinkRequest()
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
