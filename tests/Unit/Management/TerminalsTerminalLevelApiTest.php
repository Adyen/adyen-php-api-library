<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListTerminalsResponse;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\Terminal;
use Adyen\Model\Management\TerminalAssignment;
use Adyen\Model\Management\TerminalConnectivity;
use Adyen\Model\Management\TerminalConnectivityBluetooth;
use Adyen\Model\Management\TerminalConnectivityCellular;
use Adyen\Model\Management\TerminalConnectivityEthernet;
use Adyen\Model\Management\TerminalConnectivityWifi;
use Adyen\Model\Management\TerminalReassignmentRequest;
use Adyen\Model\Management\TerminalReassignmentTarget;
use Adyen\Service\Management\TerminalsTerminalLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TerminalsTerminalLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successListTerminalsProvider
     */
    public function testListTerminalsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $service->listTerminals(
            'S1F2-123456789',
            '123456',
            'NL,BE',
            'MERCHANT_01,MERCHANT_02',
            'STORE_01,STORE_02',
            'Verifone.V400m',
            1,
            10
        );

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/terminals'
                . '?searchQuery=S1F2-123456789'
                . '&otpQuery=123456'
                . '&countries=NL%2CBE'
                . '&merchantIds=MERCHANT_01%2CMERCHANT_02'
                . '&storeIds=STORE_01%2CSTORE_02'
                . '&brandModels=Verifone.V400m'
                . '&pageNumber=1'
                . '&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalsProvider
     */
    public function testListTerminalsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->listTerminals(
            'S1F2-123456789',
            '123456',
            'NL,BE',
            'MERCHANT_01,MERCHANT_02',
            'STORE_01,STORE_02',
            'Verifone.V400m',
            1,
            10
        );

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/terminals'
                . '?searchQuery=S1F2-123456789'
                . '&otpQuery=123456'
                . '&countries=NL%2CBE'
                . '&merchantIds=MERCHANT_01%2CMERCHANT_02'
                . '&storeIds=STORE_01%2CSTORE_02'
                . '&brandModels=Verifone.V400m'
                . '&pageNumber=1'
                . '&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalsProvider
     */
    public function testListTerminalsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminals(
            'S1F2-123456789',
            '123456',
            'NL,BE',
            'MERCHANT_01,MERCHANT_02',
            'STORE_01,STORE_02',
            'Verifone.V400m',
            1,
            10
        );
        $this->assertListTerminalsResponse($response);
        $this->assertListTerminalsArray($response);
    }

    /**
     * @dataProvider successListTerminalsProvider
     */
    public function testListTerminalsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminals(
            'S1F2-123456789',
            '123456',
            'NL,BE',
            'MERCHANT_01,MERCHANT_02',
            'STORE_01,STORE_02',
            'Verifone.V400m',
            1,
            10
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListTerminalsArray($resultArray);
    }

    /**
     * @dataProvider successListTerminalsProvider
     */
    public function testListTerminalsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listTerminalsWithHttpInfo(
            'S1F2-123456789',
            '123456',
            'NL,BE',
            'MERCHANT_01,MERCHANT_02',
            'STORE_01,STORE_02',
            'Verifone.V400m',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListTerminalsResponse($response);
    }

    /**
     * @dataProvider successListTerminalsProvider
     */
    public function testListTerminalsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->listTerminalsAsync(
            'S1F2-123456789',
            '123456',
            'NL,BE',
            'MERCHANT_01,MERCHANT_02',
            'STORE_01,STORE_02',
            'Verifone.V400m',
            1,
            10
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListTerminalsResponse($response);
    }

    public function testListTerminalsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminals(
                'S1F2-123456789',
                '123456',
                'NL,BE',
                'MERCHANT_01,MERCHANT_02',
                'STORE_01,STORE_02',
                'Verifone.V400m',
                1,
                10
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListTerminalsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalsAsync(
                'S1F2-123456789',
                '123456',
                'NL,BE',
                'MERCHANT_01,MERCHANT_02',
                'STORE_01,STORE_02',
                'Verifone.V400m',
                1,
                10
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListTerminalsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-terminals-success.json', 200],
        ];
    }

    public function testReassignTerminalSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $service->reassignTerminal(
            'S1F2-123456789',
            new TerminalReassignmentRequest($this->reassignTerminalRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/S1F2-123456789/reassign',
            (string) $request->getUri()
        );
    }

    public function testReassignTerminalSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->reassignTerminal(
            'S1F2-123456789',
            new TerminalReassignmentRequest($this->reassignTerminalRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/S1F2-123456789/reassign',
            (string) $request->getUri()
        );
    }

    public function testReassignTerminalSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $request = (new TerminalReassignmentRequest())
            ->setCompanyId('companyId value')
            ->setInventory(true)
            ->setMerchantId('merchantId value')
            ->setStoreId('storeId value');

        $service->reassignTerminal('S1F2-123456789', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->reassignTerminalRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testReassignTerminalSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        $params = $this->reassignTerminalRequestData();
        $service->reassignTerminal('S1F2-123456789', new TerminalReassignmentRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->reassignTerminalRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testReassignTerminalSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->reassignTerminalWithHttpInfo(
            'S1F2-123456789',
            new TerminalReassignmentRequest($this->reassignTerminalRequestData())
        );

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testReassignTerminalOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->reassignTerminal(
                'S1F2-123456789',
                new TerminalReassignmentRequest($this->reassignTerminalRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testReassignTerminalAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->reassignTerminalAsync(
                'S1F2-123456789',
                new TerminalReassignmentRequest($this->reassignTerminalRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function reassignTerminalRequestData(): array
    {
        return [
            'companyId' => 'companyId value',
            'inventory' => true,
            'merchantId' => 'merchantId value',
            'storeId' => 'storeId value',
        ];
    }

    private function assertListTerminalsResponse(ListTerminalsResponse $response): void
    {
        self::assertInstanceOf(ListTerminalsResponse::class, $response);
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
        self::assertInstanceOf(Terminal::class, $dataItem);
        self::assertSame('applicationFirmwareVersion value', $dataItem->getApplicationFirmwareVersion());
        $assignment = $dataItem->getAssignment();
        self::assertInstanceOf(TerminalAssignment::class, $assignment);
        self::assertSame('companyId value', $assignment->getCompanyId());
        self::assertSame('merchantId value', $assignment->getMerchantId());
        $reassignmentTarget = $assignment->getReassignmentTarget();
        self::assertInstanceOf(TerminalReassignmentTarget::class, $reassignmentTarget);
        self::assertSame('companyId value', $reassignmentTarget->getCompanyId());
        self::assertSame(true, $reassignmentTarget->getInventory());
        self::assertSame('merchantId value', $reassignmentTarget->getMerchantId());
        self::assertSame('storeId value', $reassignmentTarget->getStoreId());
        self::assertSame(TerminalAssignment::STATUS_BOARDED, $assignment->getStatus());
        self::assertSame('storeId value', $assignment->getStoreId());
        self::assertSame('bluetoothFirmwareVersion value', $dataItem->getBluetoothFirmwareVersion());
        self::assertSame('cloudDeviceApiEndpoint value', $dataItem->getCloudDeviceApiEndpoint());
        $connectivity = $dataItem->getConnectivity();
        self::assertInstanceOf(TerminalConnectivity::class, $connectivity);
        $bluetooth = $connectivity->getBluetooth();
        self::assertInstanceOf(TerminalConnectivityBluetooth::class, $bluetooth);
        self::assertSame('ipAddress value', $bluetooth->getIpAddress());
        self::assertSame('macAddress value', $bluetooth->getMacAddress());
        $cellular = $connectivity->getCellular();
        self::assertInstanceOf(TerminalConnectivityCellular::class, $cellular);
        self::assertSame('iccid value', $cellular->getIccid());
        self::assertSame('iccid2 value', $cellular->getIccid2());
        self::assertSame(TerminalConnectivityCellular::STATUS_ACTIVATED, $cellular->getStatus());
        $ethernet = $connectivity->getEthernet();
        self::assertInstanceOf(TerminalConnectivityEthernet::class, $ethernet);
        self::assertSame('ipAddress value', $ethernet->getIpAddress());
        self::assertSame('linkNegotiation value', $ethernet->getLinkNegotiation());
        self::assertSame('macAddress value', $ethernet->getMacAddress());
        $wifi = $connectivity->getWifi();
        self::assertInstanceOf(TerminalConnectivityWifi::class, $wifi);
        self::assertSame('ipAddress value', $wifi->getIpAddress());
        self::assertSame('macAddress value', $wifi->getMacAddress());
        self::assertSame('ssid value', $wifi->getSsid());
        self::assertSame('NL', $dataItem->getCountryCode());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListTerminalsArray(array|ListTerminalsResponse $response): void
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
        self::assertSame('applicationFirmwareVersion value', $dataItem['applicationFirmwareVersion']);
        $assignment = $dataItem['assignment'];
        self::assertSame('companyId value', $assignment['companyId']);
        self::assertSame('merchantId value', $assignment['merchantId']);
        $reassignmentTarget = $assignment['reassignmentTarget'];
        self::assertSame('companyId value', $reassignmentTarget['companyId']);
        self::assertSame(true, $reassignmentTarget['inventory']);
        self::assertSame('merchantId value', $reassignmentTarget['merchantId']);
        self::assertSame('storeId value', $reassignmentTarget['storeId']);
        self::assertSame(TerminalAssignment::STATUS_BOARDED, $assignment['status']);
        self::assertSame('storeId value', $assignment['storeId']);
        self::assertSame('bluetoothFirmwareVersion value', $dataItem['bluetoothFirmwareVersion']);
        self::assertSame('cloudDeviceApiEndpoint value', $dataItem['cloudDeviceApiEndpoint']);
        $connectivity = $dataItem['connectivity'];
        $bluetooth = $connectivity['bluetooth'];
        self::assertSame('ipAddress value', $bluetooth['ipAddress']);
        self::assertSame('macAddress value', $bluetooth['macAddress']);
        $cellular = $connectivity['cellular'];
        self::assertSame('iccid value', $cellular['iccid']);
        self::assertSame('iccid2 value', $cellular['iccid2']);
        self::assertSame(TerminalConnectivityCellular::STATUS_ACTIVATED, $cellular['status']);
        $ethernet = $connectivity['ethernet'];
        self::assertSame('ipAddress value', $ethernet['ipAddress']);
        self::assertSame('linkNegotiation value', $ethernet['linkNegotiation']);
        self::assertSame('macAddress value', $ethernet['macAddress']);
        $wifi = $connectivity['wifi'];
        self::assertSame('ipAddress value', $wifi['ipAddress']);
        self::assertSame('macAddress value', $wifi['macAddress']);
        self::assertSame('ssid value', $wifi['ssid']);
        self::assertSame('NL', $dataItem['countryCode']);
        self::assertSame(100, $response['itemsTotal']);
        self::assertSame(100, $response['pagesTotal']);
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
