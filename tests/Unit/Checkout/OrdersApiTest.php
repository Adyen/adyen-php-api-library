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
use Adyen\Service\Checkout\OrdersApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class OrdersApiTest extends BaseTest
{
    public function testOrdersSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/orders-success.json', 200, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $service->orders(new \Adyen\Model\Checkout\CreateOrderRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/orders', (string) $request->getUri());
    }

    public function testOrdersSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/orders-success.json', 200, $container);
        $service = new OrdersApi($this->createLiveConfiguration(), $client);

        $service->orders(new \Adyen\Model\Checkout\CreateOrderRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/orders',
            (string) $request->getUri()
        );
    }

    public function testOrdersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new OrdersApi($this->createConfiguration(), $client);

        try {
            $service->orders(new \Adyen\Model\Checkout\CreateOrderRequest());
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testOrdersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new OrdersApi($this->createConfiguration(), $client);

        try {
            $service->ordersAsync(new \Adyen\Model\Checkout\CreateOrderRequest())->wait();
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
     * @dataProvider successOrdersProvider
     */
    public function testOrdersSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $createOrderRequest = new \Adyen\Model\Checkout\CreateOrderRequest();
        $createOrderRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $createOrderRequest->setReference("shopper-reference-ekvL83");
        $createOrderRequest->setAmount($amount);

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "shopper-reference-ekvL83",
            'amount' => array('currency' => "EUR", 'value' => 2500),
        );

        $result = $service->orders($createOrderRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\CreateOrderResponse::class, $result);
        self::assertEquals('8616178914061985', $result->getPspReference());
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(2500, $result->getRemainingAmount()->getValue());
        self::assertNotEmpty($result->getOrderData());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successOrdersProvider
     */
    public function testOrdersSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "shopper-reference-ekvL83",
            'amount' => array('currency' => "EUR", 'value' => 2500),
        );

        $expectedParams = $params;

        $result = $service->orders(new \Adyen\Model\Checkout\CreateOrderRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('8616178914061985', $result['pspReference']);
        self::assertEquals('Success', $result['resultCode']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successOrdersProvider
     */
    public function testOrdersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $createOrderRequest = new \Adyen\Model\Checkout\CreateOrderRequest();
        $createOrderRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->orders($createOrderRequest)->toArray();

        self::assertEquals('8616178914061985', $resultArray['pspReference']);
        self::assertEquals('Success', $resultArray['resultCode']);
        self::assertEquals(array('currency' => 'EUR', 'value' => 2500), $resultArray['remainingAmount']);
        self::assertEquals('2021-04-09T14:16:46Z', $resultArray['expiresAt']);
        self::assertNotEmpty($resultArray['orderData']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $order = new \Adyen\Model\Checkout\EncryptedOrderData();
        $order->setOrderData("823fh892f8f18f4...148f13f9f3f");
        $order->setPspReference("8815517812932012");

        $cancelOrderRequest = new \Adyen\Model\Checkout\CancelOrderRequest();
        $cancelOrderRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $cancelOrderRequest->setOrder($order);

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'order' => array(
                'orderData' => "823fh892f8f18f4...148f13f9f3f",
                'pspReference' => "8815517812932012",
            ),
        );

        $result = $service->cancelOrder($cancelOrderRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\CancelOrderResponse::class, $result);
        self::assertEquals('8816178914079738', $result->getPspReference());
        self::assertEquals('Received', $result->getResultCode());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'order' => array(
                'orderData' => "823fh892f8f18f4...148f13f9f3f",
                'pspReference' => "8815517812932012",
            ),
        );

        $expectedParams = $params;

        $result = $service->cancelOrder(new \Adyen\Model\Checkout\CancelOrderRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('8816178914079738', $result['pspReference']);
        self::assertEquals('Received', $result['resultCode']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $cancelOrderRequest = new \Adyen\Model\Checkout\CancelOrderRequest();
        $cancelOrderRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->cancelOrder($cancelOrderRequest)->toArray();

        self::assertEquals('8816178914079738', $resultArray['pspReference']);
        self::assertEquals('Received', $resultArray['resultCode']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(100);

        $balanceCheckRequest = new \Adyen\Model\Checkout\BalanceCheckRequest();
        $balanceCheckRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $balanceCheckRequest->setAmount($amount);
        $balanceCheckRequest->setPaymentMethod(array('type' => 'giftcard', 'brand' => 'givex'));

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'amount' => array('currency' => "EUR", 'value' => 100),
            'paymentMethod' => array('type' => 'giftcard', 'brand' => 'givex'),
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];
        $expectedParams['threeDSAuthenticationOnly'] = false;

        $result = $service->getBalanceOfGiftCard($balanceCheckRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\BalanceCheckResponse::class, $result);
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(5000, $result->getBalance()->getValue());
        self::assertEquals('EUR', $result->getBalance()->getCurrency());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'amount' => array('currency' => "EUR", 'value' => 100),
            'paymentMethod' => array('type' => 'giftcard', 'brand' => 'givex'),
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];
        $expectedParams['threeDSAuthenticationOnly'] = false;

        $result = $service->getBalanceOfGiftCard(new \Adyen\Model\Checkout\BalanceCheckRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('Success', $result['resultCode']);
        self::assertSame(5000, $result['balance']['value']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $balanceCheckRequest = new \Adyen\Model\Checkout\BalanceCheckRequest();
        $balanceCheckRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->getBalanceOfGiftCard($balanceCheckRequest)->toArray();

        self::assertEquals('KHQC5N7G84BLNK43', $resultArray['pspReference']);
        self::assertEquals('Success', $resultArray['resultCode']);
        self::assertEquals(array('currency' => 'EUR', 'value' => 5000), $resultArray['balance']);
    }

    public static function successOrdersProvider(): array
    {
        return [
            ['tests/Resources/Checkout/orders-success.json', 200],
        ];
    }

    /**
     * @dataProvider successOrdersProvider
     */
    public function testOrdersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->ordersWithHttpInfo(new \Adyen\Model\Checkout\CreateOrderRequest());

        self::assertInstanceOf(\Adyen\Model\Checkout\CreateOrderResponse::class, $result);
        self::assertEquals('8616178914061985', $result->getPspReference());
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(2500, $result->getRemainingAmount()->getValue());
        self::assertNotEmpty($result->getOrderData());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successOrdersProvider
     */
    public function testOrdersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $promise = $service->ordersAsync(new \Adyen\Model\Checkout\CreateOrderRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\CreateOrderResponse::class, $result);
        self::assertEquals('8616178914061985', $result->getPspReference());
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(2500, $result->getRemainingAmount()->getValue());
        self::assertNotEmpty($result->getOrderData());
    }

    /**
     * @dataProvider successOrdersProvider
     */
    public function testOrdersAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $promise = $service->ordersAsyncWithHttpInfo(new \Adyen\Model\Checkout\CreateOrderRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\CreateOrderResponse::class, $result);
        self::assertEquals('8616178914061985', $result->getPspReference());
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(2500, $result->getRemainingAmount()->getValue());
        self::assertNotEmpty($result->getOrderData());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public static function successCancelOrderProvider(): array
    {
        return [
            ['tests/Resources/Checkout/cancelOrder-success.json', 200],
        ];
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $service->cancelOrder(new \Adyen\Model\Checkout\CancelOrderRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/orders/cancel',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createLiveConfiguration(), $client);

        $service->cancelOrder(new \Adyen\Model\Checkout\CancelOrderRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/orders/cancel',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $order = new \Adyen\Model\Checkout\EncryptedOrderData();
        $order->setOrderData("823fh892f8f18f4...148f13f9f3f");
        $order->setPspReference("8815517812932012");

        $cancelOrderRequest = new \Adyen\Model\Checkout\CancelOrderRequest();
        $cancelOrderRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $cancelOrderRequest->setOrder($order);

        [$result, $statusCode, $headers] = $service->cancelOrderWithHttpInfo($cancelOrderRequest);

        self::assertInstanceOf(\Adyen\Model\Checkout\CancelOrderResponse::class, $result);
        self::assertEquals('8816178914079738', $result->getPspReference());
        self::assertEquals('Received', $result->getResultCode());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $promise = $service->cancelOrderAsync(new \Adyen\Model\Checkout\CancelOrderRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\CancelOrderResponse::class, $result);
        self::assertEquals('8816178914079738', $result->getPspReference());
        self::assertEquals('Received', $result->getResultCode());
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $promise = $service->cancelOrderAsyncWithHttpInfo(new \Adyen\Model\Checkout\CancelOrderRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\CancelOrderResponse::class, $result);
        self::assertEquals('8816178914079738', $result->getPspReference());
        self::assertEquals('Received', $result->getResultCode());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testCancelOrderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new OrdersApi($this->createConfiguration(), $client);

        try {
            $service->cancelOrder(
                new \Adyen\Model\Checkout\CancelOrderRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCancelOrderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new OrdersApi($this->createConfiguration(), $client);

        try {
            $service->cancelOrderAsync(
                new \Adyen\Model\Checkout\CancelOrderRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalanceOfGiftCardProvider(): array
    {
        return [
            ['tests/Resources/Checkout/getBalanceOfGiftCard-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $service->getBalanceOfGiftCard(new \Adyen\Model\Checkout\BalanceCheckRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/paymentMethods/balance',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new OrdersApi($this->createLiveConfiguration(), $client);

        $service->getBalanceOfGiftCard(new \Adyen\Model\Checkout\BalanceCheckRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/paymentMethods/balance',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(100);

        $balanceCheckRequest = new \Adyen\Model\Checkout\BalanceCheckRequest();
        $balanceCheckRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $balanceCheckRequest->setAmount($amount);
        $balanceCheckRequest->setPaymentMethod(array('type' => 'giftcard', 'brand' => 'givex'));

        [$result, $statusCode, $headers] = $service->getBalanceOfGiftCardWithHttpInfo($balanceCheckRequest);

        self::assertInstanceOf(\Adyen\Model\Checkout\BalanceCheckResponse::class, $result);
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(5000, $result->getBalance()->getValue());
        self::assertEquals('EUR', $result->getBalance()->getCurrency());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $promise = $service->getBalanceOfGiftCardAsync(new \Adyen\Model\Checkout\BalanceCheckRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\BalanceCheckResponse::class, $result);
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(5000, $result->getBalance()->getValue());
        self::assertEquals('EUR', $result->getBalance()->getCurrency());
    }

    /**
     * @dataProvider successGetBalanceOfGiftCardProvider
     */
    public function testGetBalanceOfGiftCardAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new OrdersApi($this->createConfiguration(), $client);

        $promise = $service->getBalanceOfGiftCardAsyncWithHttpInfo(new \Adyen\Model\Checkout\BalanceCheckRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\BalanceCheckResponse::class, $result);
        self::assertEquals('Success', $result->getResultCode());
        self::assertEquals(5000, $result->getBalance()->getValue());
        self::assertEquals('EUR', $result->getBalance()->getCurrency());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testGetBalanceOfGiftCardOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new OrdersApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceOfGiftCard(
                new \Adyen\Model\Checkout\BalanceCheckRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalanceOfGiftCardAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new OrdersApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceOfGiftCardAsync(
                new \Adyen\Model\Checkout\BalanceCheckRequest()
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
