<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\CardOrder;
use Adyen\Model\BalancePlatform\CardOrderItem;
use Adyen\Model\BalancePlatform\PaginatedGetCardOrderItemResponse;
use Adyen\Model\BalancePlatform\PaginatedGetCardOrderResponse;
use Adyen\Service\BalancePlatform\CardOrdersApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class CardOrdersApiTest extends BaseTest
{
    /**
     * @dataProvider successGetCardOrderItemsProvider
     */
    public function testGetCardOrderItemsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $service->getCardOrderItems('id', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/cardorders/id/items?offset=1&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCardOrderItemsProvider
     */
    public function testGetCardOrderItemsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CardOrdersApi($this->createLiveConfiguration(), $client);

        $service->getCardOrderItems('id', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/cardorders/id/items?offset=1&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCardOrderItemsProvider
     */
    public function testGetCardOrderItemsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $response = $service->getCardOrderItems('id', 1, 10);
        $this->assertPaginatedGetCardOrderItemResponse($response);
        $this->assertPaginatedGetCardOrderItemArray($response);
    }

    /**
     * @dataProvider successGetCardOrderItemsProvider
     */
    public function testGetCardOrderItemsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $response = $service->getCardOrderItems('id', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaginatedGetCardOrderItemArray($resultArray);
    }

    /**
     * @dataProvider successGetCardOrderItemsProvider
     */
    public function testGetCardOrderItemsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getCardOrderItemsWithHttpInfo('id', 1, 10);

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaginatedGetCardOrderItemResponse($response);
    }

    /**
     * @dataProvider successGetCardOrderItemsProvider
     */
    public function testGetCardOrderItemsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $promise = $service->getCardOrderItemsAsync('id', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaginatedGetCardOrderItemResponse($response);
    }

    public function testGetCardOrderItemsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        try {
            $service->getCardOrderItems('id', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetCardOrderItemsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        try {
            $service->getCardOrderItemsAsync('id', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetCardOrderItemsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/paginated-get-card-order-item-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListCardOrdersProvider
     */
    public function testListCardOrdersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $service->listCardOrders(
            'id',
            'PROFILE_01',
            'open',
            'visa',
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            'SERVICE_01',
            1,
            10
        );

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/cardorders'
                . '?id=id'
                . '&cardManufacturingProfileId=PROFILE_01'
                . '&status=open'
                . '&txVariantCode=visa'
                . '&createdSince=2026-01-01T10%3A00%3A00%2B01%3A00'
                . '&createdUntil=2026-02-01T10%3A00%3A00%2B01%3A00'
                . '&lockedSince=2026-01-01T10%3A00%3A00%2B01%3A00'
                . '&lockedUntil=2026-02-01T10%3A00%3A00%2B01%3A00'
                . '&serviceCenter=SERVICE_01'
                . '&offset=1'
                . '&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListCardOrdersProvider
     */
    public function testListCardOrdersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CardOrdersApi($this->createLiveConfiguration(), $client);

        $service->listCardOrders(
            'id',
            'PROFILE_01',
            'open',
            'visa',
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            'SERVICE_01',
            1,
            10
        );

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/cardorders'
                . '?id=id'
                . '&cardManufacturingProfileId=PROFILE_01'
                . '&status=open'
                . '&txVariantCode=visa'
                . '&createdSince=2026-01-01T10%3A00%3A00%2B01%3A00'
                . '&createdUntil=2026-02-01T10%3A00%3A00%2B01%3A00'
                . '&lockedSince=2026-01-01T10%3A00%3A00%2B01%3A00'
                . '&lockedUntil=2026-02-01T10%3A00%3A00%2B01%3A00'
                . '&serviceCenter=SERVICE_01'
                . '&offset=1'
                . '&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListCardOrdersProvider
     */
    public function testListCardOrdersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $response = $service->listCardOrders(
            'id',
            'PROFILE_01',
            'open',
            'visa',
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            'SERVICE_01',
            1,
            10
        );
        $this->assertPaginatedGetCardOrderResponse($response);
        $this->assertPaginatedGetCardOrderArray($response);
    }

    /**
     * @dataProvider successListCardOrdersProvider
     */
    public function testListCardOrdersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $response = $service->listCardOrders(
            'id',
            'PROFILE_01',
            'open',
            'visa',
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            'SERVICE_01',
            1,
            10
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPaginatedGetCardOrderArray($resultArray);
    }

    /**
     * @dataProvider successListCardOrdersProvider
     */
    public function testListCardOrdersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listCardOrdersWithHttpInfo(
            'id',
            'PROFILE_01',
            'open',
            'visa',
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            'SERVICE_01',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPaginatedGetCardOrderResponse($response);
    }

    /**
     * @dataProvider successListCardOrdersProvider
     */
    public function testListCardOrdersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        $promise = $service->listCardOrdersAsync(
            'id',
            'PROFILE_01',
            'open',
            'visa',
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            new DateTime('2026-01-01T10:00:00+01:00'),
            new DateTime('2026-02-01T10:00:00+01:00'),
            'SERVICE_01',
            1,
            10
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPaginatedGetCardOrderResponse($response);
    }

    public function testListCardOrdersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        try {
            $service->listCardOrders(
                'id',
                'PROFILE_01',
                'open',
                'visa',
                new DateTime('2026-01-01T10:00:00+01:00'),
                new DateTime('2026-02-01T10:00:00+01:00'),
                new DateTime('2026-01-01T10:00:00+01:00'),
                new DateTime('2026-02-01T10:00:00+01:00'),
                'SERVICE_01',
                1,
                10
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListCardOrdersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CardOrdersApi($this->createConfiguration(), $client);

        try {
            $service->listCardOrdersAsync(
                'id',
                'PROFILE_01',
                'open',
                'visa',
                new DateTime('2026-01-01T10:00:00+01:00'),
                new DateTime('2026-02-01T10:00:00+01:00'),
                new DateTime('2026-01-01T10:00:00+01:00'),
                new DateTime('2026-02-01T10:00:00+01:00'),
                'SERVICE_01',
                1,
                10
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListCardOrdersProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/paginated-get-card-order-response-success.json', 200],
        ];
    }

    private function assertPaginatedGetCardOrderItemResponse(PaginatedGetCardOrderItemResponse $response): void
    {
        self::assertInstanceOf(PaginatedGetCardOrderItemResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(CardOrderItem::class, $dataItem);
        self::assertSame('ITEM_01', $dataItem->getId());
        self::assertSame('ITEM_01', $dataItem->getCardOrderItemId());
        self::assertSame('BP_01', $dataItem->getBalancePlatform());
        self::assertEquals(new DateTime('2026-01-01T10:00:00+01:00'), $dataItem->getCreationDate());
        self::assertSame('PI_01', $dataItem->getPaymentInstrumentId());
        self::assertSame('standard', $dataItem->getShippingMethod());
        self::assertSame(false, $response->getHasNext());
        self::assertSame(false, $response->getHasPrevious());
    }

    private function assertPaginatedGetCardOrderItemArray(array|PaginatedGetCardOrderItemResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('ITEM_01', $dataItem['id']);
        self::assertSame('ITEM_01', $dataItem['cardOrderItemId']);
        self::assertSame('BP_01', $dataItem['balancePlatform']);
        self::assertSame('PI_01', $dataItem['paymentInstrumentId']);
        self::assertSame('standard', $dataItem['shippingMethod']);
        self::assertSame(false, $response['hasNext']);
        self::assertSame(false, $response['hasPrevious']);

        if (is_array($response)) {
            self::assertSame('2026-01-01T10:00:00+01:00', $dataItem['creationDate']);
        } else {
            self::assertEquals(new DateTime('2026-01-01T10:00:00+01:00'), $dataItem['creationDate']);
        }
    }

    private function assertPaginatedGetCardOrderResponse(PaginatedGetCardOrderResponse $response): void
    {
        self::assertInstanceOf(PaginatedGetCardOrderResponse::class, $response);
        $cardOrders = $response->getCardOrders();
        self::assertCount(1, $cardOrders);
        $cardOrder = $cardOrders[0];
        self::assertInstanceOf(CardOrder::class, $cardOrder);
        self::assertSame('ORDER_01', $cardOrder->getId());
        self::assertSame(CardOrder::STATUS_OPEN, $cardOrder->getStatus());
        self::assertEquals(new DateTime('2026-01-01T10:00:00+01:00'), $cardOrder->getBeginDate());
        self::assertSame('PROFILE_01', $cardOrder->getCardManufacturingProfileId());
        self::assertSame('SERVICE_01', $cardOrder->getServiceCenter());
        self::assertSame(false, $response->getHasNext());
        self::assertSame(false, $response->getHasPrevious());
    }

    private function assertPaginatedGetCardOrderArray(array|PaginatedGetCardOrderResponse $response): void
    {
        $cardOrders = $response['cardOrders'];
        self::assertCount(1, $cardOrders);
        $cardOrder = $cardOrders[0];
        self::assertSame('ORDER_01', $cardOrder['id']);
        self::assertSame(CardOrder::STATUS_OPEN, $cardOrder['status']);
        self::assertSame('PROFILE_01', $cardOrder['cardManufacturingProfileId']);
        self::assertSame('SERVICE_01', $cardOrder['serviceCenter']);
        self::assertSame(false, $response['hasNext']);
        self::assertSame(false, $response['hasPrevious']);

        if (is_array($response)) {
            self::assertSame('2026-01-01T10:00:00+01:00', $cardOrder['beginDate']);
        } else {
            self::assertEquals(new DateTime('2026-01-01T10:00:00+01:00'), $cardOrder['beginDate']);
        }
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
