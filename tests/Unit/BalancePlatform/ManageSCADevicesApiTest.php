<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\AssociationDelegatedAuthenticationData;
use Adyen\Model\BalancePlatform\AssociationFinaliseRequest;
use Adyen\Model\BalancePlatform\AssociationFinaliseResponse;
use Adyen\Model\BalancePlatform\AssociationInitiateRequest;
use Adyen\Model\BalancePlatform\AssociationInitiateResponse;
use Adyen\Model\BalancePlatform\DelegatedAuthenticationData;
use Adyen\Model\BalancePlatform\Device;
use Adyen\Model\BalancePlatform\Href;
use Adyen\Model\BalancePlatform\Link;
use Adyen\Model\BalancePlatform\RegisterSCAFinalResponse;
use Adyen\Model\BalancePlatform\RegisterSCARequest;
use Adyen\Model\BalancePlatform\RegisterSCAResponse;
use Adyen\Model\BalancePlatform\SearchRegisteredDevicesResponse;
use Adyen\Service\BalancePlatform\ManageSCADevicesApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class ManageSCADevicesApiTest extends BaseTest
{
    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $service->completeAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/registeredDevices/deviceId/associations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createLiveConfiguration(), $client);

        $service->completeAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/registeredDevices/deviceId/associations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $strongCustomerAuthentication = (new AssociationDelegatedAuthenticationData())
            ->setSdkOutput('mock-sdk-output');

        $request = (new AssociationFinaliseRequest())
            ->setIds(['PI_01'])
            ->setStrongCustomerAuthentication($strongCustomerAuthentication)
            ->setType(AssociationFinaliseRequest::TYPE_PAYMENT_INSTRUMENT);

        $response = $service->completeAssociationBetweenScaDeviceAndResource('deviceId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->completeAssociationBetweenScaDeviceAndResourceRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAssociationFinaliseResponse($response);
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceSuccessWithArray(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $params = $this->completeAssociationBetweenScaDeviceAndResourceRequestData();
        $response = $service->completeAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationFinaliseRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAssociationFinaliseArray($response);
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $response = $service->completeAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAssociationFinaliseArray($resultArray);
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->completeAssociationBetweenScaDeviceAndResourceWithHttpInfo(
            'deviceId',
            new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAssociationFinaliseResponse($response);
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->completeAssociationBetweenScaDeviceAndResourceAsync(
            'deviceId',
            new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAssociationFinaliseResponse($response);
    }

    /**
     * @dataProvider successCompleteAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testCompleteAssociationBetweenScaDeviceAndResourceAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->completeAssociationBetweenScaDeviceAndResourceAsyncWithHttpInfo(
            'deviceId',
            new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAssociationFinaliseResponse($response);
    }

    public function testCompleteAssociationBetweenScaDeviceAndResourceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->completeAssociationBetweenScaDeviceAndResource(
                'deviceId',
                new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCompleteAssociationBetweenScaDeviceAndResourceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->completeAssociationBetweenScaDeviceAndResourceAsync(
                'deviceId',
                new AssociationFinaliseRequest($this->completeAssociationBetweenScaDeviceAndResourceRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCompleteAssociationBetweenScaDeviceAndResourceProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/association-finalise-response-success.json', 200],
        ];
    }

    private function completeAssociationBetweenScaDeviceAndResourceRequestData(): array
    {
        return [
            'ids' => [
                'PI_01',
            ],
            'strongCustomerAuthentication' => [
                'sdkOutput' => 'mock-sdk-output',
            ],
            'type' => 'PaymentInstrument',
        ];
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $service->completeRegistrationOfScaDevice(
            'id',
            new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/registeredDevices/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createLiveConfiguration(), $client);

        $service->completeRegistrationOfScaDevice(
            'id',
            new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/registeredDevices/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $strongCustomerAuthentication = (new DelegatedAuthenticationData())
            ->setSdkOutput('mock-sdk-output');

        $request = (new RegisterSCARequest())
            ->setName('Browser device')
            ->setPaymentInstrumentId('PI_01')
            ->setStrongCustomerAuthentication($strongCustomerAuthentication);

        $response = $service->completeRegistrationOfScaDevice('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->completeRegistrationOfScaDeviceRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRegisterSCAFinalResponse($response);
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $params = $this->completeRegistrationOfScaDeviceRequestData();
        $response = $service->completeRegistrationOfScaDevice('id', new RegisterSCARequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRegisterSCAFinalArray($response);
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $response = $service->completeRegistrationOfScaDevice(
            'id',
            new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRegisterSCAFinalArray($resultArray);
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->completeRegistrationOfScaDeviceWithHttpInfo(
            'id',
            new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRegisterSCAFinalResponse($response);
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->completeRegistrationOfScaDeviceAsync(
            'id',
            new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRegisterSCAFinalResponse($response);
    }

    /**
     * @dataProvider successCompleteRegistrationOfScaDeviceProvider
     */
    public function testCompleteRegistrationOfScaDeviceAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->completeRegistrationOfScaDeviceAsyncWithHttpInfo(
            'id',
            new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRegisterSCAFinalResponse($response);
    }

    public function testCompleteRegistrationOfScaDeviceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->completeRegistrationOfScaDevice(
                'id',
                new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCompleteRegistrationOfScaDeviceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->completeRegistrationOfScaDeviceAsync(
                'id',
                new RegisterSCARequest($this->completeRegistrationOfScaDeviceRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCompleteRegistrationOfScaDeviceProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/register-scafinal-response-success.json', 200],
        ];
    }

    private function completeRegistrationOfScaDeviceRequestData(): array
    {
        return [
            'name' => 'Browser device',
            'paymentInstrumentId' => 'PI_01',
            'strongCustomerAuthentication' => [
                'sdkOutput' => 'mock-sdk-output',
            ],
        ];
    }

    public function testDeleteRegistrationOfScaDeviceSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $service->deleteRegistrationOfScaDevice('id', 'paymentInstrumentId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/registeredDevices/id'
                . '?paymentInstrumentId=paymentInstrumentId',
            (string) $request->getUri()
        );
    }

    public function testDeleteRegistrationOfScaDeviceSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new ManageSCADevicesApi($this->createLiveConfiguration(), $client);

        $service->deleteRegistrationOfScaDevice('id', 'paymentInstrumentId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/registeredDevices/id'
                . '?paymentInstrumentId=paymentInstrumentId',
            (string) $request->getUri()
        );
    }

    public function testDeleteRegistrationOfScaDeviceSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteRegistrationOfScaDeviceWithHttpInfo(
            'id',
            'paymentInstrumentId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteRegistrationOfScaDeviceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->deleteRegistrationOfScaDevice('id', 'paymentInstrumentId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteRegistrationOfScaDeviceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->deleteRegistrationOfScaDeviceAsync('id', 'paymentInstrumentId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $service->initiateAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/registeredDevices/deviceId/associations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createLiveConfiguration(), $client);

        $service->initiateAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/registeredDevices/deviceId/associations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $request = (new AssociationInitiateRequest())
            ->setIds(['PI_01'])
            ->setType(AssociationInitiateRequest::TYPE_PAYMENT_INSTRUMENT);

        $response = $service->initiateAssociationBetweenScaDeviceAndResource('deviceId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->initiateAssociationBetweenScaDeviceAndResourceRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAssociationInitiateResponse($response);
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceSuccessWithArray(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $params = $this->initiateAssociationBetweenScaDeviceAndResourceRequestData();
        $response = $service->initiateAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationInitiateRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertAssociationInitiateArray($response);
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $response = $service->initiateAssociationBetweenScaDeviceAndResource(
            'deviceId',
            new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAssociationInitiateArray($resultArray);
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->initiateAssociationBetweenScaDeviceAndResourceWithHttpInfo(
            'deviceId',
            new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAssociationInitiateResponse($response);
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->initiateAssociationBetweenScaDeviceAndResourceAsync(
            'deviceId',
            new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAssociationInitiateResponse($response);
    }

    /**
     * @dataProvider successInitiateAssociationBetweenScaDeviceAndResourceProvider
     */
    public function testInitiateAssociationBetweenScaDeviceAndResourceAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->initiateAssociationBetweenScaDeviceAndResourceAsyncWithHttpInfo(
            'deviceId',
            new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAssociationInitiateResponse($response);
    }

    public function testInitiateAssociationBetweenScaDeviceAndResourceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->initiateAssociationBetweenScaDeviceAndResource(
                'deviceId',
                new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testInitiateAssociationBetweenScaDeviceAndResourceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->initiateAssociationBetweenScaDeviceAndResourceAsync(
                'deviceId',
                new AssociationInitiateRequest($this->initiateAssociationBetweenScaDeviceAndResourceRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successInitiateAssociationBetweenScaDeviceAndResourceProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/association-initiate-response-success.json', 200],
        ];
    }

    private function initiateAssociationBetweenScaDeviceAndResourceRequestData(): array
    {
        return [
            'ids' => [
                'PI_01',
            ],
            'type' => 'PaymentInstrument',
        ];
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $service->initiateRegistrationOfScaDevice(
            new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/registeredDevices',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createLiveConfiguration(), $client);

        $service->initiateRegistrationOfScaDevice(
            new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/registeredDevices',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $strongCustomerAuthentication = (new DelegatedAuthenticationData())
            ->setSdkOutput('mock-sdk-output');

        $request = (new RegisterSCARequest())
            ->setName('Browser device')
            ->setPaymentInstrumentId('PI_01')
            ->setStrongCustomerAuthentication($strongCustomerAuthentication);

        $response = $service->initiateRegistrationOfScaDevice($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->initiateRegistrationOfScaDeviceRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRegisterSCAResponse($response);
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $params = $this->initiateRegistrationOfScaDeviceRequestData();
        $response = $service->initiateRegistrationOfScaDevice(new RegisterSCARequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRegisterSCAArray($response);
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $response = $service->initiateRegistrationOfScaDevice(
            new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRegisterSCAArray($resultArray);
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->initiateRegistrationOfScaDeviceWithHttpInfo(
            new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRegisterSCAResponse($response);
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->initiateRegistrationOfScaDeviceAsync(
            new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRegisterSCAResponse($response);
    }

    /**
     * @dataProvider successInitiateRegistrationOfScaDeviceProvider
     */
    public function testInitiateRegistrationOfScaDeviceAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->initiateRegistrationOfScaDeviceAsyncWithHttpInfo(
            new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRegisterSCAResponse($response);
    }

    public function testInitiateRegistrationOfScaDeviceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->initiateRegistrationOfScaDevice(
                new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testInitiateRegistrationOfScaDeviceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->initiateRegistrationOfScaDeviceAsync(
                new RegisterSCARequest($this->initiateRegistrationOfScaDeviceRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successInitiateRegistrationOfScaDeviceProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/register-scaresponse-success.json', 200],
        ];
    }

    private function initiateRegistrationOfScaDeviceRequestData(): array
    {
        return [
            'name' => 'Browser device',
            'paymentInstrumentId' => 'PI_01',
            'strongCustomerAuthentication' => [
                'sdkOutput' => 'mock-sdk-output',
            ],
        ];
    }

    /**
     * @dataProvider successListRegisteredScaDevicesProvider
     */
    public function testListRegisteredScaDevicesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $service->listRegisteredScaDevices('paymentInstrumentId', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/registeredDevices'
                . '?paymentInstrumentId=paymentInstrumentId'
                . '&pageNumber=1'
                . '&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListRegisteredScaDevicesProvider
     */
    public function testListRegisteredScaDevicesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageSCADevicesApi($this->createLiveConfiguration(), $client);

        $service->listRegisteredScaDevices('paymentInstrumentId', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/registeredDevices'
                . '?paymentInstrumentId=paymentInstrumentId'
                . '&pageNumber=1'
                . '&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListRegisteredScaDevicesProvider
     */
    public function testListRegisteredScaDevicesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $response = $service->listRegisteredScaDevices('paymentInstrumentId', 1, 10);
        $this->assertSearchRegisteredDevicesResponse($response);
        $this->assertSearchRegisteredDevicesArray($response);
    }

    /**
     * @dataProvider successListRegisteredScaDevicesProvider
     */
    public function testListRegisteredScaDevicesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $response = $service->listRegisteredScaDevices('paymentInstrumentId', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSearchRegisteredDevicesArray($resultArray);
    }

    /**
     * @dataProvider successListRegisteredScaDevicesProvider
     */
    public function testListRegisteredScaDevicesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listRegisteredScaDevicesWithHttpInfo(
            'paymentInstrumentId',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSearchRegisteredDevicesResponse($response);
    }

    /**
     * @dataProvider successListRegisteredScaDevicesProvider
     */
    public function testListRegisteredScaDevicesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        $promise = $service->listRegisteredScaDevicesAsync('paymentInstrumentId', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSearchRegisteredDevicesResponse($response);
    }

    public function testListRegisteredScaDevicesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->listRegisteredScaDevices('paymentInstrumentId', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListRegisteredScaDevicesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageSCADevicesApi($this->createConfiguration(), $client);

        try {
            $service->listRegisteredScaDevicesAsync('paymentInstrumentId', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListRegisteredScaDevicesProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/search-registered-devices-response-success.json', 200],
        ];
    }

    private function assertAssociationFinaliseResponse(AssociationFinaliseResponse $response): void
    {
        self::assertInstanceOf(AssociationFinaliseResponse::class, $response);
        self::assertSame('DEVICE_01', $response->getDeviceId());
        $ids = $response->getIds();
        self::assertCount(1, $ids);
        self::assertSame('PI_01', $ids[0]);
        self::assertSame(AssociationFinaliseResponse::TYPE_PAYMENT_INSTRUMENT, $response->getType());
    }

    private function assertAssociationFinaliseArray(array|AssociationFinaliseResponse $response): void
    {
        self::assertSame('DEVICE_01', $response['deviceId']);
        $ids = $response['ids'];
        self::assertCount(1, $ids);
        self::assertSame('PI_01', $ids[0]);
        self::assertSame(AssociationFinaliseResponse::TYPE_PAYMENT_INSTRUMENT, $response['type']);
    }

    private function assertRegisterSCAFinalResponse(RegisterSCAFinalResponse $response): void
    {
        self::assertInstanceOf(RegisterSCAFinalResponse::class, $response);
        self::assertSame(true, $response->getSuccess());
    }

    private function assertRegisterSCAFinalArray(array|RegisterSCAFinalResponse $response): void
    {
        self::assertSame(true, $response['success']);
    }

    private function assertAssociationInitiateResponse(AssociationInitiateResponse $response): void
    {
        self::assertInstanceOf(AssociationInitiateResponse::class, $response);
        self::assertSame('mock-sdk-input', $response->getSdkInput());
    }

    private function assertAssociationInitiateArray(array|AssociationInitiateResponse $response): void
    {
        self::assertSame('mock-sdk-input', $response['sdkInput']);
    }

    private function assertRegisterSCAResponse(RegisterSCAResponse $response): void
    {
        self::assertInstanceOf(RegisterSCAResponse::class, $response);
        self::assertSame('DEVICE_01', $response->getId());
        self::assertSame('PI_01', $response->getPaymentInstrumentId());
        self::assertSame('mock-sdk-input', $response->getSdkInput());
        self::assertSame(true, $response->getSuccess());
    }

    private function assertRegisterSCAArray(array|RegisterSCAResponse $response): void
    {
        self::assertSame('DEVICE_01', $response['id']);
        self::assertSame('PI_01', $response['paymentInstrumentId']);
        self::assertSame('mock-sdk-input', $response['sdkInput']);
        self::assertSame(true, $response['success']);
    }

    private function assertSearchRegisteredDevicesResponse(SearchRegisteredDevicesResponse $response): void
    {
        self::assertInstanceOf(SearchRegisteredDevicesResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Device::class, $dataItem);
        self::assertSame('DEVICE_01', $dataItem->getId());
        self::assertSame('Browser device', $dataItem->getName());
        self::assertSame('PI_01', $dataItem->getPaymentInstrumentId());
        self::assertSame(Device::TYPE_BROWSER, $dataItem->getType());
        self::assertSame(100, $response->getItemsTotal());
        $link = $response->getLink();
        self::assertInstanceOf(Link::class, $link);
        $next = $link->getNext();
        self::assertInstanceOf(Href::class, $next);
        self::assertSame('https://example.test/next', $next->getHref());
        $previous = $link->getPrevious();
        self::assertInstanceOf(Href::class, $previous);
        self::assertSame('https://example.test/previous', $previous->getHref());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertSearchRegisteredDevicesArray(array|SearchRegisteredDevicesResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('DEVICE_01', $dataItem['id']);
        self::assertSame('Browser device', $dataItem['name']);
        self::assertSame('PI_01', $dataItem['paymentInstrumentId']);
        self::assertSame(Device::TYPE_BROWSER, $dataItem['type']);
        self::assertSame(100, $response['itemsTotal']);
        $link = $response['link'];
        $next = $link['next'];
        self::assertSame('https://example.test/next', $next['href']);
        $previous = $link['previous'];
        self::assertSame('https://example.test/previous', $previous['href']);
        self::assertSame(100, $response['pagesTotal']);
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
