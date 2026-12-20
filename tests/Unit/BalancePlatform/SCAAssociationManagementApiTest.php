<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\ApproveAssociationRequest;
use Adyen\Model\BalancePlatform\ApproveAssociationResponse;
use Adyen\Model\BalancePlatform\Association;
use Adyen\Model\BalancePlatform\AssociationListing;
use Adyen\Model\BalancePlatform\AssociationStatus;
use Adyen\Model\BalancePlatform\Href;
use Adyen\Model\BalancePlatform\Link;
use Adyen\Model\BalancePlatform\ListAssociationsResponse;
use Adyen\Model\BalancePlatform\RemoveAssociationRequest;
use Adyen\Model\BalancePlatform\ScaDeviceType;
use Adyen\Model\BalancePlatform\ScaEntityType;
use Adyen\Service\BalancePlatform\SCAAssociationManagementApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class SCAAssociationManagementApiTest extends BaseTest
{
    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $service->approveAssociation(new ApproveAssociationRequest($this->approveAssociationRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/scaAssociations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createLiveConfiguration(), $client);

        $service->approveAssociation(new ApproveAssociationRequest($this->approveAssociationRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/scaAssociations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $request = (new ApproveAssociationRequest())
            ->setEntityId('PI_01')
            ->setEntityType(ScaEntityType::PAYMENT_INSTRUMENT)
            ->setScaDeviceIds(['DEVICE_01'])
            ->setStatus(AssociationStatus::ACTIVE);

        $response = $service->approveAssociation($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->approveAssociationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertApproveAssociationResponse($response);
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $params = $this->approveAssociationRequestData();
        $response = $service->approveAssociation(new ApproveAssociationRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertApproveAssociationArray($response);
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $response = $service->approveAssociation(
            new ApproveAssociationRequest($this->approveAssociationRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertApproveAssociationArray($resultArray);
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->approveAssociationWithHttpInfo(
            new ApproveAssociationRequest($this->approveAssociationRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertApproveAssociationResponse($response);
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $promise = $service->approveAssociationAsync(
            new ApproveAssociationRequest($this->approveAssociationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertApproveAssociationResponse($response);
    }

    /**
     * @dataProvider successApproveAssociationProvider
     */
    public function testApproveAssociationAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $promise = $service->approveAssociationAsyncWithHttpInfo(
            new ApproveAssociationRequest($this->approveAssociationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertApproveAssociationResponse($response);
    }

    public function testApproveAssociationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        try {
            $service->approveAssociation(new ApproveAssociationRequest($this->approveAssociationRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testApproveAssociationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        try {
            $service->approveAssociationAsync(
                new ApproveAssociationRequest($this->approveAssociationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successApproveAssociationProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/approve-association-response-success.json', 200],
        ];
    }

    private function approveAssociationRequestData(): array
    {
        return [
            'entityId' => 'PI_01',
            'entityType' => 'paymentInstrument',
            'scaDeviceIds' => [
                'DEVICE_01',
            ],
            'status' => 'active',
        ];
    }

    /**
     * @dataProvider successListAssociationsProvider
     */
    public function testListAssociationsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $service->listAssociations('paymentInstrument', 'PI_01', 10, 1);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/scaAssociations'
                . '?entityType=paymentInstrument'
                . '&entityId=PI_01'
                . '&pageSize=10'
                . '&pageNumber=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAssociationsProvider
     */
    public function testListAssociationsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createLiveConfiguration(), $client);

        $service->listAssociations('paymentInstrument', 'PI_01', 10, 1);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/scaAssociations'
                . '?entityType=paymentInstrument'
                . '&entityId=PI_01'
                . '&pageSize=10'
                . '&pageNumber=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAssociationsProvider
     */
    public function testListAssociationsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $response = $service->listAssociations('paymentInstrument', 'PI_01', 10, 1);
        $this->assertListAssociationsResponse($response);
        $this->assertListAssociationsArray($response);
    }

    /**
     * @dataProvider successListAssociationsProvider
     */
    public function testListAssociationsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $response = $service->listAssociations('paymentInstrument', 'PI_01', 10, 1);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListAssociationsArray($resultArray);
    }

    /**
     * @dataProvider successListAssociationsProvider
     */
    public function testListAssociationsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listAssociationsWithHttpInfo(
            'paymentInstrument',
            'PI_01',
            10,
            1
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListAssociationsResponse($response);
    }

    /**
     * @dataProvider successListAssociationsProvider
     */
    public function testListAssociationsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $promise = $service->listAssociationsAsync('paymentInstrument', 'PI_01', 10, 1);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListAssociationsResponse($response);
    }

    public function testListAssociationsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        try {
            $service->listAssociations('paymentInstrument', 'PI_01', 10, 1);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListAssociationsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        try {
            $service->listAssociationsAsync('paymentInstrument', 'PI_01', 10, 1)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListAssociationsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/list-associations-response-success.json', 200],
        ];
    }

    public function testRemoveAssociationSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $service->removeAssociation(new RemoveAssociationRequest($this->removeAssociationRequestData()));

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/scaAssociations',
            (string) $request->getUri()
        );
    }

    public function testRemoveAssociationSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createLiveConfiguration(), $client);

        $service->removeAssociation(new RemoveAssociationRequest($this->removeAssociationRequestData()));

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/scaAssociations',
            (string) $request->getUri()
        );
    }

    public function testRemoveAssociationSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $request = (new RemoveAssociationRequest())
            ->setEntityId('PI_01')
            ->setEntityType(ScaEntityType::PAYMENT_INSTRUMENT)
            ->setScaDeviceIds(['DEVICE_01']);

        $service->removeAssociation($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->removeAssociationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testRemoveAssociationSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        $params = $this->removeAssociationRequestData();
        $service->removeAssociation(new RemoveAssociationRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testRemoveAssociationSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->removeAssociationWithHttpInfo(
            new RemoveAssociationRequest($this->removeAssociationRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testRemoveAssociationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        try {
            $service->removeAssociation(new RemoveAssociationRequest($this->removeAssociationRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRemoveAssociationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCAAssociationManagementApi($this->createConfiguration(), $client);

        try {
            $service->removeAssociationAsync(
                new RemoveAssociationRequest($this->removeAssociationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function removeAssociationRequestData(): array
    {
        return [
            'entityId' => 'PI_01',
            'entityType' => 'paymentInstrument',
            'scaDeviceIds' => [
                'DEVICE_01',
            ],
        ];
    }

    private function assertApproveAssociationResponse(ApproveAssociationResponse $response): void
    {
        self::assertInstanceOf(ApproveAssociationResponse::class, $response);
        $scaAssociations = $response->getScaAssociations();
        self::assertCount(1, $scaAssociations);
        $scaAssociation = $scaAssociations[0];
        self::assertInstanceOf(Association::class, $scaAssociation);
        self::assertSame('PI_01', $scaAssociation->getEntityId());
        self::assertSame(ScaEntityType::PAYMENT_INSTRUMENT, $scaAssociation->getEntityType());
        self::assertSame('DEVICE_01', $scaAssociation->getScaDeviceId());
        self::assertSame(AssociationStatus::ACTIVE, $scaAssociation->getStatus());
    }

    private function assertApproveAssociationArray(array|ApproveAssociationResponse $response): void
    {
        $scaAssociations = $response['scaAssociations'];
        self::assertCount(1, $scaAssociations);
        $scaAssociation = $scaAssociations[0];
        self::assertSame('PI_01', $scaAssociation['entityId']);
        self::assertSame(ScaEntityType::PAYMENT_INSTRUMENT, $scaAssociation['entityType']);
        self::assertSame('DEVICE_01', $scaAssociation['scaDeviceId']);
        self::assertSame(AssociationStatus::ACTIVE, $scaAssociation['status']);
    }

    private function assertListAssociationsResponse(ListAssociationsResponse $response): void
    {
        self::assertInstanceOf(ListAssociationsResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Link::class, $links);
        $next = $links->getNext();
        self::assertInstanceOf(Href::class, $next);
        self::assertSame('https://example.test/next', $next->getHref());
        $previous = $links->getPrevious();
        self::assertInstanceOf(Href::class, $previous);
        self::assertSame('https://example.test/previous', $previous->getHref());
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(AssociationListing::class, $dataItem);
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getCreatedAt());
        self::assertSame('PI_01', $dataItem->getEntityId());
        self::assertSame(ScaEntityType::PAYMENT_INSTRUMENT, $dataItem->getEntityType());
        self::assertSame('DEVICE_01', $dataItem->getScaDeviceId());
        self::assertSame('Browser device', $dataItem->getScaDeviceName());
        self::assertSame(ScaDeviceType::BROWSER, $dataItem->getScaDeviceType());
        self::assertSame(AssociationStatus::ACTIVE, $dataItem->getStatus());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListAssociationsArray(array|ListAssociationsResponse $response): void
    {
        $links = $response['links'];
        $next = $links['next'];
        self::assertSame('https://example.test/next', $next['href']);
        $previous = $links['previous'];
        self::assertSame('https://example.test/previous', $previous['href']);
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('PI_01', $dataItem['entityId']);
        self::assertSame(ScaEntityType::PAYMENT_INSTRUMENT, $dataItem['entityType']);
        self::assertSame('DEVICE_01', $dataItem['scaDeviceId']);
        self::assertSame('Browser device', $dataItem['scaDeviceName']);
        self::assertSame(ScaDeviceType::BROWSER, $dataItem['scaDeviceType']);
        self::assertSame(AssociationStatus::ACTIVE, $dataItem['status']);
        self::assertSame(100, $response['itemsTotal']);
        self::assertSame(100, $response['pagesTotal']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $dataItem['createdAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['createdAt']);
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
