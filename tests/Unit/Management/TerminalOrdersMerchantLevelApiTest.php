<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\Address;
use Adyen\Model\Management\BillingEntitiesResponse;
use Adyen\Model\Management\BillingEntity;
use Adyen\Model\Management\Contact;
use Adyen\Model\Management\IdName;
use Adyen\Model\Management\OrderItem;
use Adyen\Model\Management\ShippingLocation;
use Adyen\Model\Management\ShippingLocationsResponse;
use Adyen\Model\Management\TerminalModelsResponse;
use Adyen\Model\Management\TerminalOrder;
use Adyen\Model\Management\TerminalOrderRequest;
use Adyen\Model\Management\TerminalOrdersResponse;
use Adyen\Model\Management\TerminalProduct;
use Adyen\Model\Management\TerminalProductPrice;
use Adyen\Model\Management\TerminalProductsResponse;
use Adyen\Service\Management\TerminalOrdersMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TerminalOrdersMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->cancelOrder('MERCHANT_01', 'orderId');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalOrders/orderId/cancel',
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
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->cancelOrder('MERCHANT_01', 'orderId');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalOrders/orderId/cancel',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->cancelOrder('MERCHANT_01', 'orderId');
        $this->assertTerminalOrderResponse($response);
        $this->assertTerminalOrderArray($response);
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->cancelOrder('MERCHANT_01', 'orderId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalOrderArray($resultArray);
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->cancelOrderWithHttpInfo('MERCHANT_01', 'orderId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->cancelOrderAsync('MERCHANT_01', 'orderId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successCancelOrderProvider
     */
    public function testCancelOrderAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->cancelOrderAsyncWithHttpInfo('MERCHANT_01', 'orderId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    public function testCancelOrderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->cancelOrder('MERCHANT_01', 'orderId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCancelOrderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->cancelOrderAsync('MERCHANT_01', 'orderId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCancelOrderProvider(): array
    {
        return [
            ['tests/Resources/Management/cancel-order-success.json', 200],
        ];
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->createOrder('MERCHANT_01', new TerminalOrderRequest($this->createOrderRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalOrders',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createOrder('MERCHANT_01', new TerminalOrderRequest($this->createOrderRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalOrders',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $item = (new OrderItem())
            ->setId('ID_01')
            ->setInstallments(100)
            ->setName('Test device')
            ->setQuantity(100);

        $request = (new TerminalOrderRequest())
            ->setBillingEntityId('billingEntityId value')
            ->setCustomerOrderReference('customerOrderReference value')
            ->setItems([$item])
            ->setOrderType('orderType value')
            ->setShippingLocationId('shippingLocationId value')
            ->setTaxId('taxId value');

        $response = $service->createOrder('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createOrderRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createOrderRequestData();
        $response = $service->createOrder('MERCHANT_01', new TerminalOrderRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createOrderRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTerminalOrderArray($response);
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createOrder(
            'MERCHANT_01',
            new TerminalOrderRequest($this->createOrderRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalOrderArray($resultArray);
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createOrderWithHttpInfo(
            'MERCHANT_01',
            new TerminalOrderRequest($this->createOrderRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createOrderAsync(
            'MERCHANT_01',
            new TerminalOrderRequest($this->createOrderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successCreateOrderProvider
     */
    public function testCreateOrderAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createOrderAsyncWithHttpInfo(
            'MERCHANT_01',
            new TerminalOrderRequest($this->createOrderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    public function testCreateOrderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createOrder('MERCHANT_01', new TerminalOrderRequest($this->createOrderRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateOrderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createOrderAsync(
                'MERCHANT_01',
                new TerminalOrderRequest($this->createOrderRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateOrderProvider(): array
    {
        return [
            ['tests/Resources/Management/cancel-order-success.json', 200],
        ];
    }

    private function createOrderRequestData(): array
    {
        return [
            'billingEntityId' => 'billingEntityId value',
            'customerOrderReference' => 'customerOrderReference value',
            'items' => [
                [
                    'id' => 'ID_01',
                    'installments' => 100,
                    'name' => 'Test device',
                    'quantity' => 100,
                ],
            ],
            'orderType' => 'orderType value',
            'shippingLocationId' => 'shippingLocationId value',
            'taxId' => 'taxId value',
        ];
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->createShippingLocation(
            'MERCHANT_01',
            new ShippingLocation($this->createShippingLocationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/shippingLocations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createShippingLocation(
            'MERCHANT_01',
            new ShippingLocation($this->createShippingLocationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/shippingLocations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $address = (new Address())
            ->setCity('city value')
            ->setCompanyName('companyName value')
            ->setCountry('NL')
            ->setPostalCode('postalCode value')
            ->setStateOrProvince('stateOrProvince value')
            ->setStreetAddress('streetAddress value');

        $contact = (new Contact())
            ->setEmail('email value')
            ->setFirstName('firstName value')
            ->setInfix('infix value')
            ->setLastName('lastName value')
            ->setPhoneNumber('phoneNumber value');

        $request = (new ShippingLocation())
            ->setAddress($address)
            ->setContact($contact)
            ->setId('ID_01')
            ->setName('Test device');

        $response = $service->createShippingLocation('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createShippingLocationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertShippingLocationResponse($response);
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createShippingLocationRequestData();
        $response = $service->createShippingLocation('MERCHANT_01', new ShippingLocation($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createShippingLocationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertShippingLocationArray($response);
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createShippingLocation(
            'MERCHANT_01',
            new ShippingLocation($this->createShippingLocationRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertShippingLocationArray($resultArray);
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createShippingLocationWithHttpInfo(
            'MERCHANT_01',
            new ShippingLocation($this->createShippingLocationRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertShippingLocationResponse($response);
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createShippingLocationAsync(
            'MERCHANT_01',
            new ShippingLocation($this->createShippingLocationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertShippingLocationResponse($response);
    }

    /**
     * @dataProvider successCreateShippingLocationProvider
     */
    public function testCreateShippingLocationAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createShippingLocationAsyncWithHttpInfo(
            'MERCHANT_01',
            new ShippingLocation($this->createShippingLocationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertShippingLocationResponse($response);
    }

    public function testCreateShippingLocationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createShippingLocation(
                'MERCHANT_01',
                new ShippingLocation($this->createShippingLocationRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateShippingLocationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createShippingLocationAsync(
                'MERCHANT_01',
                new ShippingLocation($this->createShippingLocationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateShippingLocationProvider(): array
    {
        return [
            ['tests/Resources/Management/create-shipping-location-success.json', 200],
        ];
    }

    private function createShippingLocationRequestData(): array
    {
        return [
            'address' => [
                'city' => 'city value',
                'companyName' => 'companyName value',
                'country' => 'NL',
                'postalCode' => 'postalCode value',
                'stateOrProvince' => 'stateOrProvince value',
                'streetAddress' => 'streetAddress value',
            ],
            'contact' => [
                'email' => 'email value',
                'firstName' => 'firstName value',
                'infix' => 'infix value',
                'lastName' => 'lastName value',
                'phoneNumber' => 'phoneNumber value',
            ],
            'id' => 'ID_01',
            'name' => 'Test device',
        ];
    }

    /**
     * @dataProvider successGetOrderProvider
     */
    public function testGetOrderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->getOrder('MERCHANT_01', 'orderId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalOrders/orderId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetOrderProvider
     */
    public function testGetOrderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getOrder('MERCHANT_01', 'orderId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalOrders/orderId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetOrderProvider
     */
    public function testGetOrderSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getOrder('MERCHANT_01', 'orderId');
        $this->assertTerminalOrderResponse($response);
        $this->assertTerminalOrderArray($response);
    }

    /**
     * @dataProvider successGetOrderProvider
     */
    public function testGetOrderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getOrder('MERCHANT_01', 'orderId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalOrderArray($resultArray);
    }

    /**
     * @dataProvider successGetOrderProvider
     */
    public function testGetOrderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getOrderWithHttpInfo('MERCHANT_01', 'orderId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successGetOrderProvider
     */
    public function testGetOrderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getOrderAsync('MERCHANT_01', 'orderId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalOrderResponse($response);
    }

    public function testGetOrderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getOrder('MERCHANT_01', 'orderId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetOrderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getOrderAsync('MERCHANT_01', 'orderId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetOrderProvider(): array
    {
        return [
            ['tests/Resources/Management/cancel-order-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListBillingEntitiesProvider
     */
    public function testListBillingEntitiesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->listBillingEntities('MERCHANT_01', 'Summer & fall');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/billingEntities?name=Summer%20%26%20fall',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListBillingEntitiesProvider
     */
    public function testListBillingEntitiesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listBillingEntities('MERCHANT_01', 'Summer & fall');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/billingEntities?name=Summer%20%26%20fall',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListBillingEntitiesProvider
     */
    public function testListBillingEntitiesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listBillingEntities('MERCHANT_01', 'Summer & fall');
        $this->assertBillingEntitiesResponse($response);
        $this->assertBillingEntitiesArray($response);
    }

    /**
     * @dataProvider successListBillingEntitiesProvider
     */
    public function testListBillingEntitiesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listBillingEntities('MERCHANT_01', 'Summer & fall');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBillingEntitiesArray($resultArray);
    }

    /**
     * @dataProvider successListBillingEntitiesProvider
     */
    public function testListBillingEntitiesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listBillingEntitiesWithHttpInfo(
            'MERCHANT_01',
            'Summer & fall'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBillingEntitiesResponse($response);
    }

    /**
     * @dataProvider successListBillingEntitiesProvider
     */
    public function testListBillingEntitiesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listBillingEntitiesAsync('MERCHANT_01', 'Summer & fall');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBillingEntitiesResponse($response);
    }

    public function testListBillingEntitiesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listBillingEntities('MERCHANT_01', 'Summer & fall');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListBillingEntitiesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listBillingEntitiesAsync('MERCHANT_01', 'Summer & fall')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListBillingEntitiesProvider(): array
    {
        return [
            ['tests/Resources/Management/list-billing-entities-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListOrdersProvider
     */
    public function testListOrdersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->listOrders('MERCHANT_01', 'ORDER-01', 'active', 2, 5);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalOrders'
                . '?customerOrderReference=ORDER-01'
                . '&status=active'
                . '&offset=2'
                . '&limit=5',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListOrdersProvider
     */
    public function testListOrdersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listOrders('MERCHANT_01', 'ORDER-01', 'active', 2, 5);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalOrders'
                . '?customerOrderReference=ORDER-01'
                . '&status=active'
                . '&offset=2'
                . '&limit=5',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListOrdersProvider
     */
    public function testListOrdersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listOrders('MERCHANT_01', 'ORDER-01', 'active', 2, 5);
        $this->assertTerminalOrdersResponse($response);
        $this->assertTerminalOrdersArray($response);
    }

    /**
     * @dataProvider successListOrdersProvider
     */
    public function testListOrdersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listOrders('MERCHANT_01', 'ORDER-01', 'active', 2, 5);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalOrdersArray($resultArray);
    }

    /**
     * @dataProvider successListOrdersProvider
     */
    public function testListOrdersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listOrdersWithHttpInfo(
            'MERCHANT_01',
            'ORDER-01',
            'active',
            2,
            5
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrdersResponse($response);
    }

    /**
     * @dataProvider successListOrdersProvider
     */
    public function testListOrdersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listOrdersAsync('MERCHANT_01', 'ORDER-01', 'active', 2, 5);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalOrdersResponse($response);
    }

    public function testListOrdersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listOrders('MERCHANT_01', 'ORDER-01', 'active', 2, 5);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListOrdersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listOrdersAsync('MERCHANT_01', 'ORDER-01', 'active', 2, 5)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListOrdersProvider(): array
    {
        return [
            ['tests/Resources/Management/list-orders-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListShippingLocationsProvider
     */
    public function testListShippingLocationsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->listShippingLocations('MERCHANT_01', 'Summer & fall', 2, 5);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/shippingLocations'
                . '?name=Summer%20%26%20fall'
                . '&offset=2'
                . '&limit=5',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListShippingLocationsProvider
     */
    public function testListShippingLocationsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listShippingLocations('MERCHANT_01', 'Summer & fall', 2, 5);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/shippingLocations'
                . '?name=Summer%20%26%20fall'
                . '&offset=2'
                . '&limit=5',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListShippingLocationsProvider
     */
    public function testListShippingLocationsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listShippingLocations('MERCHANT_01', 'Summer & fall', 2, 5);
        $this->assertShippingLocationsResponse($response);
        $this->assertShippingLocationsArray($response);
    }

    /**
     * @dataProvider successListShippingLocationsProvider
     */
    public function testListShippingLocationsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listShippingLocations('MERCHANT_01', 'Summer & fall', 2, 5);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertShippingLocationsArray($resultArray);
    }

    /**
     * @dataProvider successListShippingLocationsProvider
     */
    public function testListShippingLocationsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listShippingLocationsWithHttpInfo(
            'MERCHANT_01',
            'Summer & fall',
            2,
            5
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertShippingLocationsResponse($response);
    }

    /**
     * @dataProvider successListShippingLocationsProvider
     */
    public function testListShippingLocationsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listShippingLocationsAsync('MERCHANT_01', 'Summer & fall', 2, 5);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertShippingLocationsResponse($response);
    }

    public function testListShippingLocationsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listShippingLocations('MERCHANT_01', 'Summer & fall', 2, 5);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListShippingLocationsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listShippingLocationsAsync('MERCHANT_01', 'Summer & fall', 2, 5)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListShippingLocationsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-shipping-locations-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListTerminalModelsProvider
     */
    public function testListTerminalModelsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->listTerminalModels('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalModels',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalModelsProvider
     */
    public function testListTerminalModelsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listTerminalModels('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalModels',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalModelsProvider
     */
    public function testListTerminalModelsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalModels('MERCHANT_01');
        $this->assertTerminalModelsResponse($response);
        $this->assertTerminalModelsArray($response);
    }

    /**
     * @dataProvider successListTerminalModelsProvider
     */
    public function testListTerminalModelsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalModels('MERCHANT_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalModelsArray($resultArray);
    }

    /**
     * @dataProvider successListTerminalModelsProvider
     */
    public function testListTerminalModelsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listTerminalModelsWithHttpInfo('MERCHANT_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalModelsResponse($response);
    }

    /**
     * @dataProvider successListTerminalModelsProvider
     */
    public function testListTerminalModelsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listTerminalModelsAsync('MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalModelsResponse($response);
    }

    public function testListTerminalModelsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalModels('MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListTerminalModelsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalModelsAsync('MERCHANT_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListTerminalModelsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-terminal-models-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListTerminalProductsProvider
     */
    public function testListTerminalProductsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->listTerminalProducts('MERCHANT_01', 'NL', 'S1F2', 2, 5);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalProducts'
                . '?country=NL'
                . '&terminalModelId=S1F2'
                . '&offset=2'
                . '&limit=5',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalProductsProvider
     */
    public function testListTerminalProductsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listTerminalProducts('MERCHANT_01', 'NL', 'S1F2', 2, 5);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalProducts'
                . '?country=NL'
                . '&terminalModelId=S1F2'
                . '&offset=2'
                . '&limit=5',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalProductsProvider
     */
    public function testListTerminalProductsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalProducts('MERCHANT_01', 'NL', 'S1F2', 2, 5);
        $this->assertTerminalProductsResponse($response);
        $this->assertTerminalProductsArray($response);
    }

    /**
     * @dataProvider successListTerminalProductsProvider
     */
    public function testListTerminalProductsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalProducts('MERCHANT_01', 'NL', 'S1F2', 2, 5);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalProductsArray($resultArray);
    }

    /**
     * @dataProvider successListTerminalProductsProvider
     */
    public function testListTerminalProductsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listTerminalProductsWithHttpInfo(
            'MERCHANT_01',
            'NL',
            'S1F2',
            2,
            5
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalProductsResponse($response);
    }

    /**
     * @dataProvider successListTerminalProductsProvider
     */
    public function testListTerminalProductsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listTerminalProductsAsync('MERCHANT_01', 'NL', 'S1F2', 2, 5);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalProductsResponse($response);
    }

    public function testListTerminalProductsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalProducts('MERCHANT_01', 'NL', 'S1F2', 2, 5);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListTerminalProductsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalProductsAsync('MERCHANT_01', 'NL', 'S1F2', 2, 5)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListTerminalProductsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-terminal-products-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateOrder(
            'MERCHANT_01',
            'orderId',
            new TerminalOrderRequest($this->updateOrderRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalOrders/orderId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateOrder(
            'MERCHANT_01',
            'orderId',
            new TerminalOrderRequest($this->updateOrderRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalOrders/orderId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $item = (new OrderItem())
            ->setId('ID_01')
            ->setInstallments(100)
            ->setName('Test device')
            ->setQuantity(100);

        $request = (new TerminalOrderRequest())
            ->setBillingEntityId('billingEntityId value')
            ->setCustomerOrderReference('customerOrderReference value')
            ->setItems([$item])
            ->setOrderType('orderType value')
            ->setShippingLocationId('shippingLocationId value')
            ->setTaxId('taxId value');

        $response = $service->updateOrder('MERCHANT_01', 'orderId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateOrderRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateOrderRequestData();
        $response = $service->updateOrder('MERCHANT_01', 'orderId', new TerminalOrderRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateOrderRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTerminalOrderArray($response);
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateOrder(
            'MERCHANT_01',
            'orderId',
            new TerminalOrderRequest($this->updateOrderRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalOrderArray($resultArray);
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateOrderWithHttpInfo(
            'MERCHANT_01',
            'orderId',
            new TerminalOrderRequest($this->updateOrderRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateOrderAsync(
            'MERCHANT_01',
            'orderId',
            new TerminalOrderRequest($this->updateOrderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalOrderResponse($response);
    }

    /**
     * @dataProvider successUpdateOrderProvider
     */
    public function testUpdateOrderAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateOrderAsyncWithHttpInfo(
            'MERCHANT_01',
            'orderId',
            new TerminalOrderRequest($this->updateOrderRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalOrderResponse($response);
    }

    public function testUpdateOrderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateOrder(
                'MERCHANT_01',
                'orderId',
                new TerminalOrderRequest($this->updateOrderRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateOrderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalOrdersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateOrderAsync(
                'MERCHANT_01',
                'orderId',
                new TerminalOrderRequest($this->updateOrderRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateOrderProvider(): array
    {
        return [
            ['tests/Resources/Management/cancel-order-success.json', 200],
        ];
    }

    private function updateOrderRequestData(): array
    {
        return [
            'billingEntityId' => 'billingEntityId value',
            'customerOrderReference' => 'customerOrderReference value',
            'items' => [
                [
                    'id' => 'ID_01',
                    'installments' => 100,
                    'name' => 'Test device',
                    'quantity' => 100,
                ],
            ],
            'orderType' => 'orderType value',
            'shippingLocationId' => 'shippingLocationId value',
            'taxId' => 'taxId value',
        ];
    }

    private function assertTerminalOrderResponse(TerminalOrder $response): void
    {
        self::assertInstanceOf(TerminalOrder::class, $response);
        $billingEntity = $response->getBillingEntity();
        self::assertInstanceOf(BillingEntity::class, $billingEntity);
        $address = $billingEntity->getAddress();
        self::assertInstanceOf(Address::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('companyName value', $address->getCompanyName());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('postalCode value', $address->getPostalCode());
        self::assertSame('stateOrProvince value', $address->getStateOrProvince());
        self::assertSame('streetAddress value', $address->getStreetAddress());
        self::assertSame('email value', $billingEntity->getEmail());
        self::assertSame('ID_01', $billingEntity->getId());
        self::assertSame('Test device', $billingEntity->getName());
        self::assertSame('taxId value', $billingEntity->getTaxId());
        self::assertSame('customerOrderReference value', $response->getCustomerOrderReference());
        self::assertSame('ID_01', $response->getId());
        $items = $response->getItems();
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertInstanceOf(OrderItem::class, $item);
        self::assertSame('ID_01', $item->getId());
        self::assertSame(100, $item->getInstallments());
        self::assertSame('Test device', $item->getName());
        self::assertSame(100, $item->getQuantity());
        self::assertSame('orderDate value', $response->getOrderDate());
        $shippingLocation = $response->getShippingLocation();
        self::assertInstanceOf(ShippingLocation::class, $shippingLocation);
        $address2 = $shippingLocation->getAddress();
        self::assertInstanceOf(Address::class, $address2);
        self::assertSame('city value', $address2->getCity());
        self::assertSame('companyName value', $address2->getCompanyName());
        self::assertSame('NL', $address2->getCountry());
        self::assertSame('postalCode value', $address2->getPostalCode());
        self::assertSame('stateOrProvince value', $address2->getStateOrProvince());
        self::assertSame('streetAddress value', $address2->getStreetAddress());
        $contact = $shippingLocation->getContact();
        self::assertInstanceOf(Contact::class, $contact);
        self::assertSame('email value', $contact->getEmail());
        self::assertSame('firstName value', $contact->getFirstName());
        self::assertSame('infix value', $contact->getInfix());
        self::assertSame('lastName value', $contact->getLastName());
        self::assertSame('phoneNumber value', $contact->getPhoneNumber());
        self::assertSame('ID_01', $shippingLocation->getId());
        self::assertSame('Test device', $shippingLocation->getName());
    }

    private function assertTerminalOrderArray(array|TerminalOrder $response): void
    {
        $billingEntity = $response['billingEntity'];
        $address = $billingEntity['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('companyName value', $address['companyName']);
        self::assertSame('NL', $address['country']);
        self::assertSame('postalCode value', $address['postalCode']);
        self::assertSame('stateOrProvince value', $address['stateOrProvince']);
        self::assertSame('streetAddress value', $address['streetAddress']);
        self::assertSame('email value', $billingEntity['email']);
        self::assertSame('ID_01', $billingEntity['id']);
        self::assertSame('Test device', $billingEntity['name']);
        self::assertSame('taxId value', $billingEntity['taxId']);
        self::assertSame('customerOrderReference value', $response['customerOrderReference']);
        self::assertSame('ID_01', $response['id']);
        $items = $response['items'];
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertSame('ID_01', $item['id']);
        self::assertSame(100, $item['installments']);
        self::assertSame('Test device', $item['name']);
        self::assertSame(100, $item['quantity']);
        self::assertSame('orderDate value', $response['orderDate']);
        $shippingLocation = $response['shippingLocation'];
        $address2 = $shippingLocation['address'];
        self::assertSame('city value', $address2['city']);
        self::assertSame('companyName value', $address2['companyName']);
        self::assertSame('NL', $address2['country']);
        self::assertSame('postalCode value', $address2['postalCode']);
        self::assertSame('stateOrProvince value', $address2['stateOrProvince']);
        self::assertSame('streetAddress value', $address2['streetAddress']);
        $contact = $shippingLocation['contact'];
        self::assertSame('email value', $contact['email']);
        self::assertSame('firstName value', $contact['firstName']);
        self::assertSame('infix value', $contact['infix']);
        self::assertSame('lastName value', $contact['lastName']);
        self::assertSame('phoneNumber value', $contact['phoneNumber']);
        self::assertSame('ID_01', $shippingLocation['id']);
        self::assertSame('Test device', $shippingLocation['name']);
    }

    private function assertShippingLocationResponse(ShippingLocation $response): void
    {
        self::assertInstanceOf(ShippingLocation::class, $response);
        $address = $response->getAddress();
        self::assertInstanceOf(Address::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('companyName value', $address->getCompanyName());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('postalCode value', $address->getPostalCode());
        self::assertSame('stateOrProvince value', $address->getStateOrProvince());
        self::assertSame('streetAddress value', $address->getStreetAddress());
        $contact = $response->getContact();
        self::assertInstanceOf(Contact::class, $contact);
        self::assertSame('email value', $contact->getEmail());
        self::assertSame('firstName value', $contact->getFirstName());
        self::assertSame('infix value', $contact->getInfix());
        self::assertSame('lastName value', $contact->getLastName());
        self::assertSame('phoneNumber value', $contact->getPhoneNumber());
        self::assertSame('ID_01', $response->getId());
        self::assertSame('Test device', $response->getName());
    }

    private function assertShippingLocationArray(array|ShippingLocation $response): void
    {
        $address = $response['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('companyName value', $address['companyName']);
        self::assertSame('NL', $address['country']);
        self::assertSame('postalCode value', $address['postalCode']);
        self::assertSame('stateOrProvince value', $address['stateOrProvince']);
        self::assertSame('streetAddress value', $address['streetAddress']);
        $contact = $response['contact'];
        self::assertSame('email value', $contact['email']);
        self::assertSame('firstName value', $contact['firstName']);
        self::assertSame('infix value', $contact['infix']);
        self::assertSame('lastName value', $contact['lastName']);
        self::assertSame('phoneNumber value', $contact['phoneNumber']);
        self::assertSame('ID_01', $response['id']);
        self::assertSame('Test device', $response['name']);
    }

    private function assertBillingEntitiesResponse(BillingEntitiesResponse $response): void
    {
        self::assertInstanceOf(BillingEntitiesResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(BillingEntity::class, $dataItem);
        $address = $dataItem->getAddress();
        self::assertInstanceOf(Address::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('companyName value', $address->getCompanyName());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('postalCode value', $address->getPostalCode());
        self::assertSame('stateOrProvince value', $address->getStateOrProvince());
        self::assertSame('streetAddress value', $address->getStreetAddress());
        self::assertSame('email value', $dataItem->getEmail());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame('Test device', $dataItem->getName());
        self::assertSame('taxId value', $dataItem->getTaxId());
    }

    private function assertBillingEntitiesArray(array|BillingEntitiesResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $address = $dataItem['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('companyName value', $address['companyName']);
        self::assertSame('NL', $address['country']);
        self::assertSame('postalCode value', $address['postalCode']);
        self::assertSame('stateOrProvince value', $address['stateOrProvince']);
        self::assertSame('streetAddress value', $address['streetAddress']);
        self::assertSame('email value', $dataItem['email']);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame('Test device', $dataItem['name']);
        self::assertSame('taxId value', $dataItem['taxId']);
    }

    private function assertTerminalOrdersResponse(TerminalOrdersResponse $response): void
    {
        self::assertInstanceOf(TerminalOrdersResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(TerminalOrder::class, $dataItem);
        $billingEntity = $dataItem->getBillingEntity();
        self::assertInstanceOf(BillingEntity::class, $billingEntity);
        $address = $billingEntity->getAddress();
        self::assertInstanceOf(Address::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('companyName value', $address->getCompanyName());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('postalCode value', $address->getPostalCode());
        self::assertSame('stateOrProvince value', $address->getStateOrProvince());
        self::assertSame('streetAddress value', $address->getStreetAddress());
        self::assertSame('email value', $billingEntity->getEmail());
        self::assertSame('ID_01', $billingEntity->getId());
        self::assertSame('Test device', $billingEntity->getName());
        self::assertSame('taxId value', $billingEntity->getTaxId());
        self::assertSame('customerOrderReference value', $dataItem->getCustomerOrderReference());
        self::assertSame('ID_01', $dataItem->getId());
        $items = $dataItem->getItems();
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertInstanceOf(OrderItem::class, $item);
        self::assertSame('ID_01', $item->getId());
        self::assertSame(100, $item->getInstallments());
        self::assertSame('Test device', $item->getName());
        self::assertSame(100, $item->getQuantity());
        self::assertSame('orderDate value', $dataItem->getOrderDate());
        $shippingLocation = $dataItem->getShippingLocation();
        self::assertInstanceOf(ShippingLocation::class, $shippingLocation);
        $address2 = $shippingLocation->getAddress();
        self::assertInstanceOf(Address::class, $address2);
        self::assertSame('city value', $address2->getCity());
        self::assertSame('companyName value', $address2->getCompanyName());
        self::assertSame('NL', $address2->getCountry());
        self::assertSame('postalCode value', $address2->getPostalCode());
        self::assertSame('stateOrProvince value', $address2->getStateOrProvince());
        self::assertSame('streetAddress value', $address2->getStreetAddress());
        $contact = $shippingLocation->getContact();
        self::assertInstanceOf(Contact::class, $contact);
        self::assertSame('email value', $contact->getEmail());
        self::assertSame('firstName value', $contact->getFirstName());
        self::assertSame('infix value', $contact->getInfix());
        self::assertSame('lastName value', $contact->getLastName());
        self::assertSame('phoneNumber value', $contact->getPhoneNumber());
        self::assertSame('ID_01', $shippingLocation->getId());
        self::assertSame('Test device', $shippingLocation->getName());
    }

    private function assertTerminalOrdersArray(array|TerminalOrdersResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $billingEntity = $dataItem['billingEntity'];
        $address = $billingEntity['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('companyName value', $address['companyName']);
        self::assertSame('NL', $address['country']);
        self::assertSame('postalCode value', $address['postalCode']);
        self::assertSame('stateOrProvince value', $address['stateOrProvince']);
        self::assertSame('streetAddress value', $address['streetAddress']);
        self::assertSame('email value', $billingEntity['email']);
        self::assertSame('ID_01', $billingEntity['id']);
        self::assertSame('Test device', $billingEntity['name']);
        self::assertSame('taxId value', $billingEntity['taxId']);
        self::assertSame('customerOrderReference value', $dataItem['customerOrderReference']);
        self::assertSame('ID_01', $dataItem['id']);
        $items = $dataItem['items'];
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertSame('ID_01', $item['id']);
        self::assertSame(100, $item['installments']);
        self::assertSame('Test device', $item['name']);
        self::assertSame(100, $item['quantity']);
        self::assertSame('orderDate value', $dataItem['orderDate']);
        $shippingLocation = $dataItem['shippingLocation'];
        $address2 = $shippingLocation['address'];
        self::assertSame('city value', $address2['city']);
        self::assertSame('companyName value', $address2['companyName']);
        self::assertSame('NL', $address2['country']);
        self::assertSame('postalCode value', $address2['postalCode']);
        self::assertSame('stateOrProvince value', $address2['stateOrProvince']);
        self::assertSame('streetAddress value', $address2['streetAddress']);
        $contact = $shippingLocation['contact'];
        self::assertSame('email value', $contact['email']);
        self::assertSame('firstName value', $contact['firstName']);
        self::assertSame('infix value', $contact['infix']);
        self::assertSame('lastName value', $contact['lastName']);
        self::assertSame('phoneNumber value', $contact['phoneNumber']);
        self::assertSame('ID_01', $shippingLocation['id']);
        self::assertSame('Test device', $shippingLocation['name']);
    }

    private function assertShippingLocationsResponse(ShippingLocationsResponse $response): void
    {
        self::assertInstanceOf(ShippingLocationsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(ShippingLocation::class, $dataItem);
        $address = $dataItem->getAddress();
        self::assertInstanceOf(Address::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('companyName value', $address->getCompanyName());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('postalCode value', $address->getPostalCode());
        self::assertSame('stateOrProvince value', $address->getStateOrProvince());
        self::assertSame('streetAddress value', $address->getStreetAddress());
        $contact = $dataItem->getContact();
        self::assertInstanceOf(Contact::class, $contact);
        self::assertSame('email value', $contact->getEmail());
        self::assertSame('firstName value', $contact->getFirstName());
        self::assertSame('infix value', $contact->getInfix());
        self::assertSame('lastName value', $contact->getLastName());
        self::assertSame('phoneNumber value', $contact->getPhoneNumber());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame('Test device', $dataItem->getName());
    }

    private function assertShippingLocationsArray(array|ShippingLocationsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $address = $dataItem['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('companyName value', $address['companyName']);
        self::assertSame('NL', $address['country']);
        self::assertSame('postalCode value', $address['postalCode']);
        self::assertSame('stateOrProvince value', $address['stateOrProvince']);
        self::assertSame('streetAddress value', $address['streetAddress']);
        $contact = $dataItem['contact'];
        self::assertSame('email value', $contact['email']);
        self::assertSame('firstName value', $contact['firstName']);
        self::assertSame('infix value', $contact['infix']);
        self::assertSame('lastName value', $contact['lastName']);
        self::assertSame('phoneNumber value', $contact['phoneNumber']);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame('Test device', $dataItem['name']);
    }

    private function assertTerminalModelsResponse(TerminalModelsResponse $response): void
    {
        self::assertInstanceOf(TerminalModelsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(IdName::class, $dataItem);
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame('Test device', $dataItem->getName());
    }

    private function assertTerminalModelsArray(array|TerminalModelsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame('Test device', $dataItem['name']);
    }

    private function assertTerminalProductsResponse(TerminalProductsResponse $response): void
    {
        self::assertInstanceOf(TerminalProductsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(TerminalProduct::class, $dataItem);
        self::assertSame('Unit test configuration', $dataItem->getDescription());
        self::assertSame('ID_01', $dataItem->getId());
        $itemsIncluded = $dataItem->getItemsIncluded();
        self::assertCount(1, $itemsIncluded);
        self::assertSame('VALUE_01', $itemsIncluded[0]);
        self::assertSame('Test device', $dataItem->getName());
        $price = $dataItem->getPrice();
        self::assertInstanceOf(TerminalProductPrice::class, $price);
        self::assertSame('EUR', $price->getCurrency());
        self::assertSame(100.0, $price->getValue());
    }

    private function assertTerminalProductsArray(array|TerminalProductsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('Unit test configuration', $dataItem['description']);
        self::assertSame('ID_01', $dataItem['id']);
        $itemsIncluded = $dataItem['itemsIncluded'];
        self::assertCount(1, $itemsIncluded);
        self::assertSame('VALUE_01', $itemsIncluded[0]);
        self::assertSame('Test device', $dataItem['name']);
        $price = $dataItem['price'];
        self::assertSame('EUR', $price['currency']);
        self::assertSame(100.0, $price['value']);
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
