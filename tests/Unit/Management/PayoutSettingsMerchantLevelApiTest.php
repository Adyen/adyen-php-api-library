<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\PayoutSettings;
use Adyen\Model\Management\PayoutSettingsRequest;
use Adyen\Model\Management\PayoutSettingsResponse;
use Adyen\Model\Management\UpdatePayoutSettingsRequest;
use Adyen\Service\Management\PayoutSettingsMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class PayoutSettingsMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->addPayoutSetting(
            'MERCHANT_01',
            new PayoutSettingsRequest($this->addPayoutSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/payoutSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->addPayoutSetting(
            'MERCHANT_01',
            new PayoutSettingsRequest($this->addPayoutSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/payoutSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new PayoutSettingsRequest())
            ->setEnabled(true)
            ->setEnabledFromDate('enabledFromDate value')
            ->setTransferInstrumentId('TI_01');

        $response = $service->addPayoutSetting('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->addPayoutSettingRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->addPayoutSettingRequestData();
        $response = $service->addPayoutSetting('MERCHANT_01', new PayoutSettingsRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->addPayoutSettingRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPayoutSettingsArray($response);
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->addPayoutSetting(
            'MERCHANT_01',
            new PayoutSettingsRequest($this->addPayoutSettingRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPayoutSettingsArray($resultArray);
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->addPayoutSettingWithHttpInfo(
            'MERCHANT_01',
            new PayoutSettingsRequest($this->addPayoutSettingRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->addPayoutSettingAsync(
            'MERCHANT_01',
            new PayoutSettingsRequest($this->addPayoutSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successAddPayoutSettingProvider
     */
    public function testAddPayoutSettingAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->addPayoutSettingAsyncWithHttpInfo(
            'MERCHANT_01',
            new PayoutSettingsRequest($this->addPayoutSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutSettingsResponse($response);
    }

    public function testAddPayoutSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->addPayoutSetting(
                'MERCHANT_01',
                new PayoutSettingsRequest($this->addPayoutSettingRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testAddPayoutSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->addPayoutSettingAsync(
                'MERCHANT_01',
                new PayoutSettingsRequest($this->addPayoutSettingRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successAddPayoutSettingProvider(): array
    {
        return [
            ['tests/Resources/Management/add-payout-setting-success.json', 200],
        ];
    }

    private function addPayoutSettingRequestData(): array
    {
        return [
            'enabled' => true,
            'enabledFromDate' => 'enabledFromDate value',
            'transferInstrumentId' => 'TI_01',
        ];
    }

    public function testDeletePayoutSettingSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->deletePayoutSetting('MERCHANT_01', 'payoutSettingsId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/payoutSettings/payoutSettingsId',
            (string) $request->getUri()
        );
    }

    public function testDeletePayoutSettingSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->deletePayoutSetting('MERCHANT_01', 'payoutSettingsId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/payoutSettings/payoutSettingsId',
            (string) $request->getUri()
        );
    }

    public function testDeletePayoutSettingSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deletePayoutSettingWithHttpInfo(
            'MERCHANT_01',
            'payoutSettingsId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeletePayoutSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deletePayoutSetting('MERCHANT_01', 'payoutSettingsId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetPayoutSettingProvider
     */
    public function testGetPayoutSettingSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getPayoutSetting('MERCHANT_01', 'payoutSettingsId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/payoutSettings/payoutSettingsId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPayoutSettingProvider
     */
    public function testGetPayoutSettingSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getPayoutSetting('MERCHANT_01', 'payoutSettingsId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/payoutSettings/payoutSettingsId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPayoutSettingProvider
     */
    public function testGetPayoutSettingSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getPayoutSetting('MERCHANT_01', 'payoutSettingsId');
        $this->assertPayoutSettingsResponse($response);
        $this->assertPayoutSettingsArray($response);
    }

    /**
     * @dataProvider successGetPayoutSettingProvider
     */
    public function testGetPayoutSettingSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getPayoutSetting('MERCHANT_01', 'payoutSettingsId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPayoutSettingsArray($resultArray);
    }

    /**
     * @dataProvider successGetPayoutSettingProvider
     */
    public function testGetPayoutSettingSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPayoutSettingWithHttpInfo(
            'MERCHANT_01',
            'payoutSettingsId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successGetPayoutSettingProvider
     */
    public function testGetPayoutSettingAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getPayoutSettingAsync('MERCHANT_01', 'payoutSettingsId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPayoutSettingsResponse($response);
    }

    public function testGetPayoutSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getPayoutSetting('MERCHANT_01', 'payoutSettingsId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPayoutSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getPayoutSettingAsync('MERCHANT_01', 'payoutSettingsId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPayoutSettingProvider(): array
    {
        return [
            ['tests/Resources/Management/add-payout-setting-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListPayoutSettingsProvider
     */
    public function testListPayoutSettingsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->listPayoutSettings('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/payoutSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListPayoutSettingsProvider
     */
    public function testListPayoutSettingsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listPayoutSettings('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/payoutSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListPayoutSettingsProvider
     */
    public function testListPayoutSettingsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listPayoutSettings('MERCHANT_01');
        $this->assertListPayoutSettingsResponse($response);
        $this->assertListPayoutSettingsArray($response);
    }

    /**
     * @dataProvider successListPayoutSettingsProvider
     */
    public function testListPayoutSettingsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listPayoutSettings('MERCHANT_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListPayoutSettingsArray($resultArray);
    }

    /**
     * @dataProvider successListPayoutSettingsProvider
     */
    public function testListPayoutSettingsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listPayoutSettingsWithHttpInfo('MERCHANT_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successListPayoutSettingsProvider
     */
    public function testListPayoutSettingsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listPayoutSettingsAsync('MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListPayoutSettingsResponse($response);
    }

    public function testListPayoutSettingsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listPayoutSettings('MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListPayoutSettingsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listPayoutSettingsAsync('MERCHANT_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListPayoutSettingsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-payout-settings-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->updatePayoutSetting(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/payoutSettings/payoutSettingsId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updatePayoutSetting(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/payoutSettings/payoutSettingsId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new UpdatePayoutSettingsRequest())
            ->setEnabled(true);

        $response = $service->updatePayoutSetting('MERCHANT_01', 'payoutSettingsId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updatePayoutSettingRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updatePayoutSettingRequestData();
        $response = $service->updatePayoutSetting(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updatePayoutSettingRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPayoutSettingsArray($response);
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updatePayoutSetting(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPayoutSettingsArray($resultArray);
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updatePayoutSettingWithHttpInfo(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updatePayoutSettingAsync(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPayoutSettingsResponse($response);
    }

    /**
     * @dataProvider successUpdatePayoutSettingProvider
     */
    public function testUpdatePayoutSettingAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updatePayoutSettingAsyncWithHttpInfo(
            'MERCHANT_01',
            'payoutSettingsId',
            new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutSettingsResponse($response);
    }

    public function testUpdatePayoutSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updatePayoutSetting(
                'MERCHANT_01',
                'payoutSettingsId',
                new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdatePayoutSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new PayoutSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updatePayoutSettingAsync(
                'MERCHANT_01',
                'payoutSettingsId',
                new UpdatePayoutSettingsRequest($this->updatePayoutSettingRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdatePayoutSettingProvider(): array
    {
        return [
            ['tests/Resources/Management/add-payout-setting-success.json', 200],
        ];
    }

    private function updatePayoutSettingRequestData(): array
    {
        return [
            'enabled' => true,
        ];
    }

    private function assertPayoutSettingsResponse(PayoutSettings $response): void
    {
        self::assertInstanceOf(PayoutSettings::class, $response);
        self::assertSame(true, $response->getAllowed());
        self::assertSame(true, $response->getEnabled());
        self::assertSame('enabledFromDate value', $response->getEnabledFromDate());
        self::assertSame('ID_01', $response->getId());
        self::assertSame(PayoutSettings::PRIORITY_FIRST, $response->getPriority());
        self::assertSame('TI_01', $response->getTransferInstrumentId());
    }

    private function assertPayoutSettingsArray(array|PayoutSettings $response): void
    {
        self::assertSame(true, $response['allowed']);
        self::assertSame(true, $response['enabled']);
        self::assertSame('enabledFromDate value', $response['enabledFromDate']);
        self::assertSame('ID_01', $response['id']);
        self::assertSame(PayoutSettings::PRIORITY_FIRST, $response['priority']);
        self::assertSame('TI_01', $response['transferInstrumentId']);
    }

    private function assertListPayoutSettingsResponse(PayoutSettingsResponse $response): void
    {
        self::assertInstanceOf(PayoutSettingsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(PayoutSettings::class, $dataItem);
        self::assertSame(true, $dataItem->getAllowed());
        self::assertSame(true, $dataItem->getEnabled());
        self::assertSame('enabledFromDate value', $dataItem->getEnabledFromDate());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame(PayoutSettings::PRIORITY_FIRST, $dataItem->getPriority());
        self::assertSame('TI_01', $dataItem->getTransferInstrumentId());
    }

    private function assertListPayoutSettingsArray(array|PayoutSettingsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame(true, $dataItem['allowed']);
        self::assertSame(true, $dataItem['enabled']);
        self::assertSame('enabledFromDate value', $dataItem['enabledFromDate']);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame(PayoutSettings::PRIORITY_FIRST, $dataItem['priority']);
        self::assertSame('TI_01', $dataItem['transferInstrumentId']);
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
