<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Association;
use Adyen\Model\BalancePlatform\AssociationStatus;
use Adyen\Model\BalancePlatform\BeginScaDeviceRegistrationRequest;
use Adyen\Model\BalancePlatform\BeginScaDeviceRegistrationResponse;
use Adyen\Model\BalancePlatform\FinishScaDeviceRegistrationRequest;
use Adyen\Model\BalancePlatform\FinishScaDeviceRegistrationResponse;
use Adyen\Model\BalancePlatform\ScaDevice;
use Adyen\Model\BalancePlatform\ScaDeviceType;
use Adyen\Model\BalancePlatform\ScaEntity;
use Adyen\Model\BalancePlatform\ScaEntityType;
use Adyen\Model\BalancePlatform\SubmitScaAssociationRequest;
use Adyen\Model\BalancePlatform\SubmitScaAssociationResponse;
use Adyen\Service\BalancePlatform\SCADeviceManagementApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class SCADeviceManagementApiTest extends BaseTest
{
    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $service->beginScaDeviceRegistration(
            new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/scaDevices',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createLiveConfiguration(), $client);

        $service->beginScaDeviceRegistration(
            new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/scaDevices',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $request = (new BeginScaDeviceRegistrationRequest())
            ->setName('Browser device')
            ->setSdkOutput('mock-sdk-output');

        $response = $service->beginScaDeviceRegistration($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->beginScaDeviceRegistrationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBeginScaDeviceRegistrationResponse($response);
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $params = $this->beginScaDeviceRegistrationRequestData();
        $response = $service->beginScaDeviceRegistration(new BeginScaDeviceRegistrationRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBeginScaDeviceRegistrationArray($response);
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $response = $service->beginScaDeviceRegistration(
            new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBeginScaDeviceRegistrationArray($resultArray);
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->beginScaDeviceRegistrationWithHttpInfo(
            new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBeginScaDeviceRegistrationResponse($response);
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $promise = $service->beginScaDeviceRegistrationAsync(
            new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBeginScaDeviceRegistrationResponse($response);
    }

    /**
     * @dataProvider successBeginScaDeviceRegistrationProvider
     */
    public function testBeginScaDeviceRegistrationAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $promise = $service->beginScaDeviceRegistrationAsyncWithHttpInfo(
            new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBeginScaDeviceRegistrationResponse($response);
    }

    public function testBeginScaDeviceRegistrationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->beginScaDeviceRegistration(
                new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testBeginScaDeviceRegistrationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->beginScaDeviceRegistrationAsync(
                new BeginScaDeviceRegistrationRequest($this->beginScaDeviceRegistrationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successBeginScaDeviceRegistrationProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/begin-sca-device-registration-response-success.json', 201],
        ];
    }

    private function beginScaDeviceRegistrationRequestData(): array
    {
        return [
            'name' => 'Browser device',
            'sdkOutput' => 'mock-sdk-output',
        ];
    }

    public function testDeleteScaDeviceSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $service->deleteScaDevice('SCADEVICE000000000000000000001');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/scaDevices/SCADEVICE000000000000000000001',
            (string) $request->getUri()
        );
    }

    public function testDeleteScaDeviceSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new SCADeviceManagementApi($this->createLiveConfiguration(), $client);

        $service->deleteScaDevice('SCADEVICE000000000000000000001');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/scaDevices/SCADEVICE000000000000000000001',
            (string) $request->getUri()
        );
    }

    public function testDeleteScaDeviceSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteScaDeviceWithHttpInfo(
            'SCADEVICE000000000000000000001'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteScaDeviceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->deleteScaDevice('SCADEVICE000000000000000000001');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteScaDeviceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->deleteScaDeviceAsync('SCADEVICE000000000000000000001')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $service->finishScaDeviceRegistration(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/scaDevices/SCADEVICE000000000000000000001',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createLiveConfiguration(), $client);

        $service->finishScaDeviceRegistration(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/scaDevices/SCADEVICE000000000000000000001',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $request = (new FinishScaDeviceRegistrationRequest())
            ->setSdkOutput('mock-sdk-output');

        $response = $service->finishScaDeviceRegistration('SCADEVICE000000000000000000001', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->finishScaDeviceRegistrationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertFinishScaDeviceRegistrationResponse($response);
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $params = $this->finishScaDeviceRegistrationRequestData();
        $response = $service->finishScaDeviceRegistration(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertFinishScaDeviceRegistrationArray($response);
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $response = $service->finishScaDeviceRegistration(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertFinishScaDeviceRegistrationArray($resultArray);
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->finishScaDeviceRegistrationWithHttpInfo(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertFinishScaDeviceRegistrationResponse($response);
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $promise = $service->finishScaDeviceRegistrationAsync(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertFinishScaDeviceRegistrationResponse($response);
    }

    /**
     * @dataProvider successFinishScaDeviceRegistrationProvider
     */
    public function testFinishScaDeviceRegistrationAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $promise = $service->finishScaDeviceRegistrationAsyncWithHttpInfo(
            'SCADEVICE000000000000000000001',
            new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertFinishScaDeviceRegistrationResponse($response);
    }

    public function testFinishScaDeviceRegistrationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->finishScaDeviceRegistration(
                'SCADEVICE000000000000000000001',
                new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testFinishScaDeviceRegistrationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->finishScaDeviceRegistrationAsync(
                'SCADEVICE000000000000000000001',
                new FinishScaDeviceRegistrationRequest($this->finishScaDeviceRegistrationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successFinishScaDeviceRegistrationProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/finish-sca-device-registration-response-success.json', 200],
        ];
    }

    private function finishScaDeviceRegistrationRequestData(): array
    {
        return [
            'sdkOutput' => 'mock-sdk-output',
        ];
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $service->submitScaAssociation(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/scaDevices/SCADEVICE000000000000000000001/scaAssociations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createLiveConfiguration(), $client);

        $service->submitScaAssociation(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/scaDevices/SCADEVICE000000000000000000001/scaAssociations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $entity = (new ScaEntity())
            ->setId('PI_01')
            ->setType(ScaEntityType::PAYMENT_INSTRUMENT);

        $request = (new SubmitScaAssociationRequest())
            ->setEntities([$entity]);

        $response = $service->submitScaAssociation('SCADEVICE000000000000000000001', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->submitScaAssociationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSubmitScaAssociationResponse($response);
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $params = $this->submitScaAssociationRequestData();
        $response = $service->submitScaAssociation(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSubmitScaAssociationArray($response);
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $response = $service->submitScaAssociation(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSubmitScaAssociationArray($resultArray);
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->submitScaAssociationWithHttpInfo(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSubmitScaAssociationResponse($response);
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $promise = $service->submitScaAssociationAsync(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSubmitScaAssociationResponse($response);
    }

    /**
     * @dataProvider successSubmitScaAssociationProvider
     */
    public function testSubmitScaAssociationAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        $promise = $service->submitScaAssociationAsyncWithHttpInfo(
            'SCADEVICE000000000000000000001',
            new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSubmitScaAssociationResponse($response);
    }

    public function testSubmitScaAssociationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->submitScaAssociation(
                'SCADEVICE000000000000000000001',
                new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testSubmitScaAssociationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new SCADeviceManagementApi($this->createConfiguration(), $client);

        try {
            $service->submitScaAssociationAsync(
                'SCADEVICE000000000000000000001',
                new SubmitScaAssociationRequest($this->submitScaAssociationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successSubmitScaAssociationProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/submit-sca-association-response-success.json', 201],
        ];
    }

    private function submitScaAssociationRequestData(): array
    {
        return [
            'entities' => [
                [
                    'id' => 'PI_01',
                    'type' => 'paymentInstrument',
                ],
            ],
        ];
    }

    private function assertBeginScaDeviceRegistrationResponse(BeginScaDeviceRegistrationResponse $response): void
    {
        self::assertInstanceOf(BeginScaDeviceRegistrationResponse::class, $response);
        $scaDevice = $response->getScaDevice();
        self::assertInstanceOf(ScaDevice::class, $scaDevice);
        self::assertSame('DEVICE_01', $scaDevice->getId());
        self::assertSame('Browser device', $scaDevice->getName());
        self::assertSame(ScaDeviceType::BROWSER, $scaDevice->getType());
        self::assertSame('mock-sdk-input', $response->getSdkInput());
    }

    private function assertBeginScaDeviceRegistrationArray(array|BeginScaDeviceRegistrationResponse $response): void
    {
        $scaDevice = $response['scaDevice'];
        self::assertSame('DEVICE_01', $scaDevice['id']);
        self::assertSame('Browser device', $scaDevice['name']);
        self::assertSame(ScaDeviceType::BROWSER, $scaDevice['type']);
        self::assertSame('mock-sdk-input', $response['sdkInput']);
    }

    private function assertFinishScaDeviceRegistrationResponse(FinishScaDeviceRegistrationResponse $response): void
    {
        self::assertInstanceOf(FinishScaDeviceRegistrationResponse::class, $response);
        $scaDevice = $response->getScaDevice();
        self::assertInstanceOf(ScaDevice::class, $scaDevice);
        self::assertSame('DEVICE_01', $scaDevice->getId());
        self::assertSame('Browser device', $scaDevice->getName());
        self::assertSame(ScaDeviceType::BROWSER, $scaDevice->getType());
    }

    private function assertFinishScaDeviceRegistrationArray(array|FinishScaDeviceRegistrationResponse $response): void
    {
        $scaDevice = $response['scaDevice'];
        self::assertSame('DEVICE_01', $scaDevice['id']);
        self::assertSame('Browser device', $scaDevice['name']);
        self::assertSame(ScaDeviceType::BROWSER, $scaDevice['type']);
    }

    private function assertSubmitScaAssociationResponse(SubmitScaAssociationResponse $response): void
    {
        self::assertInstanceOf(SubmitScaAssociationResponse::class, $response);
        $scaAssociations = $response->getScaAssociations();
        self::assertCount(1, $scaAssociations);
        $scaAssociation = $scaAssociations[0];
        self::assertInstanceOf(Association::class, $scaAssociation);
        self::assertSame('PI_01', $scaAssociation->getEntityId());
        self::assertSame(ScaEntityType::PAYMENT_INSTRUMENT, $scaAssociation->getEntityType());
        self::assertSame('DEVICE_01', $scaAssociation->getScaDeviceId());
        self::assertSame(AssociationStatus::ACTIVE, $scaAssociation->getStatus());
    }

    private function assertSubmitScaAssociationArray(array|SubmitScaAssociationResponse $response): void
    {
        $scaAssociations = $response['scaAssociations'];
        self::assertCount(1, $scaAssociations);
        $scaAssociation = $scaAssociations[0];
        self::assertSame('PI_01', $scaAssociation['entityId']);
        self::assertSame(ScaEntityType::PAYMENT_INSTRUMENT, $scaAssociation['entityType']);
        self::assertSame('DEVICE_01', $scaAssociation['scaDeviceId']);
        self::assertSame(AssociationStatus::ACTIVE, $scaAssociation['status']);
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
