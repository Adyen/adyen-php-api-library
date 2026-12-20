<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\BalanceWebhookSetting;
use Adyen\Model\BalancePlatform\BalanceWebhookSettingInfo;
use Adyen\Model\BalancePlatform\BalanceWebhookSettingInfoUpdate;
use Adyen\Model\BalancePlatform\Condition;
use Adyen\Model\BalancePlatform\SettingType;
use Adyen\Model\BalancePlatform\Target;
use Adyen\Model\BalancePlatform\TargetUpdate;
use Adyen\Model\BalancePlatform\WebhookSetting;
use Adyen\Model\BalancePlatform\WebhookSettings;
use Adyen\Service\BalancePlatform\BalancesApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class BalancesApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $service->createWebhookSetting(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createLiveConfiguration(), $client);

        $service->createWebhookSetting(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $condition = (new Condition())
            ->setBalanceType(Condition::BALANCE_TYPE_AVAILABLE)
            ->setConditionType(Condition::CONDITION_TYPE_LESS_THAN)
            ->setValue(1000);

        $target = (new Target())
            ->setId('BA_01')
            ->setType(Target::TYPE_BALANCE_ACCOUNT);

        $request = (new BalanceWebhookSettingInfo())
            ->setConditions([$condition])
            ->setCurrency('EUR')
            ->setStatus(BalanceWebhookSettingInfo::STATUS_ACTIVE)
            ->setTarget($target)
            ->setType(BalanceWebhookSettingInfo::TYPE_BALANCE);

        $response = $service->createWebhookSetting('balancePlatformId', 'webhookId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createWebhookSettingRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $params = $this->createWebhookSettingRequestData();
        $response = $service->createWebhookSetting(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookSettingArray($response);
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $response = $service->createWebhookSetting(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookSettingArray($resultArray);
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createWebhookSettingWithHttpInfo(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $promise = $service->createWebhookSettingAsync(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successCreateWebhookSettingProvider
     */
    public function testCreateWebhookSettingAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $promise = $service->createWebhookSettingAsyncWithHttpInfo(
            'balancePlatformId',
            'webhookId',
            new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookSettingResponse($response);
    }

    public function testCreateWebhookSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->createWebhookSetting(
                'balancePlatformId',
                'webhookId',
                new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateWebhookSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->createWebhookSettingAsync(
                'balancePlatformId',
                'webhookId',
                new BalanceWebhookSettingInfo($this->createWebhookSettingRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateWebhookSettingProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/webhook-setting-success.json', 200],
        ];
    }

    private function createWebhookSettingRequestData(): array
    {
        return [
            'conditions' => [
                [
                    'balanceType' => 'available',
                    'conditionType' => 'lessThan',
                    'value' => 1000,
                ],
            ],
            'currency' => 'EUR',
            'status' => 'active',
            'target' => [
                'id' => 'BA_01',
                'type' => 'balanceAccount',
            ],
            'type' => 'balance',
        ];
    }

    public function testDeleteWebhookSettingSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $service->deleteWebhookSetting('balancePlatformId', 'webhookId', 'settingId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings/settingId',
            (string) $request->getUri()
        );
    }

    public function testDeleteWebhookSettingSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BalancesApi($this->createLiveConfiguration(), $client);

        $service->deleteWebhookSetting('balancePlatformId', 'webhookId', 'settingId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings/settingId',
            (string) $request->getUri()
        );
    }

    public function testDeleteWebhookSettingSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteWebhookSettingWithHttpInfo(
            'balancePlatformId',
            'webhookId',
            'settingId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteWebhookSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->deleteWebhookSetting('balancePlatformId', 'webhookId', 'settingId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteWebhookSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->deleteWebhookSettingAsync('balancePlatformId', 'webhookId', 'settingId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetAllWebhookSettingsProvider
     */
    public function testGetAllWebhookSettingsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $service->getAllWebhookSettings('balancePlatformId', 'webhookId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllWebhookSettingsProvider
     */
    public function testGetAllWebhookSettingsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createLiveConfiguration(), $client);

        $service->getAllWebhookSettings('balancePlatformId', 'webhookId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllWebhookSettingsProvider
     */
    public function testGetAllWebhookSettingsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $response = $service->getAllWebhookSettings('balancePlatformId', 'webhookId');
        $this->assertWebhookSettingsResponse($response);
        $this->assertWebhookSettingsArray($response);
    }

    /**
     * @dataProvider successGetAllWebhookSettingsProvider
     */
    public function testGetAllWebhookSettingsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $response = $service->getAllWebhookSettings('balancePlatformId', 'webhookId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookSettingsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllWebhookSettingsProvider
     */
    public function testGetAllWebhookSettingsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllWebhookSettingsWithHttpInfo(
            'balancePlatformId',
            'webhookId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookSettingsResponse($response);
    }

    /**
     * @dataProvider successGetAllWebhookSettingsProvider
     */
    public function testGetAllWebhookSettingsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $promise = $service->getAllWebhookSettingsAsync('balancePlatformId', 'webhookId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookSettingsResponse($response);
    }

    public function testGetAllWebhookSettingsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->getAllWebhookSettings('balancePlatformId', 'webhookId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllWebhookSettingsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->getAllWebhookSettingsAsync('balancePlatformId', 'webhookId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllWebhookSettingsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/webhook-settings-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetWebhookSettingProvider
     */
    public function testGetWebhookSettingSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $service->getWebhookSetting('balancePlatformId', 'webhookId', 'settingId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings/settingId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetWebhookSettingProvider
     */
    public function testGetWebhookSettingSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createLiveConfiguration(), $client);

        $service->getWebhookSetting('balancePlatformId', 'webhookId', 'settingId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings/settingId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetWebhookSettingProvider
     */
    public function testGetWebhookSettingSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $response = $service->getWebhookSetting('balancePlatformId', 'webhookId', 'settingId');
        $this->assertWebhookSettingResponse($response);
        $this->assertWebhookSettingArray($response);
    }

    /**
     * @dataProvider successGetWebhookSettingProvider
     */
    public function testGetWebhookSettingSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $response = $service->getWebhookSetting('balancePlatformId', 'webhookId', 'settingId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookSettingArray($resultArray);
    }

    /**
     * @dataProvider successGetWebhookSettingProvider
     */
    public function testGetWebhookSettingSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getWebhookSettingWithHttpInfo(
            'balancePlatformId',
            'webhookId',
            'settingId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successGetWebhookSettingProvider
     */
    public function testGetWebhookSettingAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $promise = $service->getWebhookSettingAsync('balancePlatformId', 'webhookId', 'settingId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookSettingResponse($response);
    }

    public function testGetWebhookSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->getWebhookSetting('balancePlatformId', 'webhookId', 'settingId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetWebhookSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->getWebhookSettingAsync('balancePlatformId', 'webhookId', 'settingId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetWebhookSettingProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/webhook-setting-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $service->updateWebhookSetting(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings/settingId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createLiveConfiguration(), $client);

        $service->updateWebhookSetting(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/webhooks/webhookId/settings/settingId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $condition = (new Condition())
            ->setBalanceType(Condition::BALANCE_TYPE_AVAILABLE)
            ->setConditionType(Condition::CONDITION_TYPE_LESS_THAN)
            ->setValue(2000);

        $target = (new TargetUpdate())
            ->setId('BA_01')
            ->setType(TargetUpdate::TYPE_BALANCE_ACCOUNT);

        $request = (new BalanceWebhookSettingInfoUpdate())
            ->setConditions([$condition])
            ->setCurrency('EUR')
            ->setStatus(BalanceWebhookSettingInfoUpdate::STATUS_INACTIVE)
            ->setTarget($target)
            ->setType(BalanceWebhookSettingInfoUpdate::TYPE_BALANCE);

        $response = $service->updateWebhookSetting('balancePlatformId', 'webhookId', 'settingId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateWebhookSettingRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $params = $this->updateWebhookSettingRequestData();
        $response = $service->updateWebhookSetting(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookSettingArray($response);
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $response = $service->updateWebhookSetting(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookSettingArray($resultArray);
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateWebhookSettingWithHttpInfo(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $promise = $service->updateWebhookSettingAsync(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookSettingResponse($response);
    }

    /**
     * @dataProvider successUpdateWebhookSettingProvider
     */
    public function testUpdateWebhookSettingAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        $promise = $service->updateWebhookSettingAsyncWithHttpInfo(
            'balancePlatformId',
            'webhookId',
            'settingId',
            new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookSettingResponse($response);
    }

    public function testUpdateWebhookSettingOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->updateWebhookSetting(
                'balancePlatformId',
                'webhookId',
                'settingId',
                new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateWebhookSettingAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BalancesApi($this->createConfiguration(), $client);

        try {
            $service->updateWebhookSettingAsync(
                'balancePlatformId',
                'webhookId',
                'settingId',
                new BalanceWebhookSettingInfoUpdate($this->updateWebhookSettingRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateWebhookSettingProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/webhook-setting-success.json', 200],
        ];
    }

    private function updateWebhookSettingRequestData(): array
    {
        return [
            'conditions' => [
                [
                    'balanceType' => 'available',
                    'conditionType' => 'lessThan',
                    'value' => 2000,
                ],
            ],
            'currency' => 'EUR',
            'status' => 'inactive',
            'target' => [
                'id' => 'BA_01',
                'type' => 'balanceAccount',
            ],
            'type' => 'balance',
        ];
    }

    private function assertWebhookSettingResponse(WebhookSetting $response): void
    {
        self::assertInstanceOf(BalanceWebhookSetting::class, $response);
        $conditions = $response->getConditions();
        self::assertCount(1, $conditions);
        $condition = $conditions[0];
        self::assertInstanceOf(Condition::class, $condition);
        self::assertSame(Condition::BALANCE_TYPE_AVAILABLE, $condition->getBalanceType());
        self::assertSame(Condition::CONDITION_TYPE_LESS_THAN, $condition->getConditionType());
        self::assertSame(1000, $condition->getValue());
        self::assertSame('EUR', $response->getCurrency());
        self::assertSame('SETTING_01', $response->getId());
        self::assertSame('active', $response->getStatus());
        $target = $response->getTarget();
        self::assertInstanceOf(Target::class, $target);
        self::assertSame('BA_01', $target->getId());
        self::assertSame(Target::TYPE_BALANCE_ACCOUNT, $target->getType());
        self::assertSame(SettingType::BALANCE, $response->getType());
    }

    private function assertWebhookSettingArray(array|WebhookSetting $response): void
    {
        $conditions = $response['conditions'];
        self::assertCount(1, $conditions);
        $condition = $conditions[0];
        self::assertSame(Condition::BALANCE_TYPE_AVAILABLE, $condition['balanceType']);
        self::assertSame(Condition::CONDITION_TYPE_LESS_THAN, $condition['conditionType']);
        self::assertSame(1000, $condition['value']);
        self::assertSame('EUR', $response['currency']);
        self::assertSame('SETTING_01', $response['id']);
        self::assertSame('active', $response['status']);
        $target = $response['target'];
        self::assertSame('BA_01', $target['id']);
        self::assertSame(Target::TYPE_BALANCE_ACCOUNT, $target['type']);
        self::assertSame(SettingType::BALANCE, $response['type']);
    }

    private function assertWebhookSettingsResponse(WebhookSettings $response): void
    {
        self::assertInstanceOf(WebhookSettings::class, $response);
        $webhookSettings = $response->getWebhookSettings();
        self::assertCount(1, $webhookSettings);
        $webhookSetting = $webhookSettings[0];
        self::assertInstanceOf(BalanceWebhookSetting::class, $webhookSetting);
        $conditions = $webhookSetting->getConditions();
        self::assertCount(1, $conditions);
        $condition = $conditions[0];
        self::assertInstanceOf(Condition::class, $condition);
        self::assertSame(Condition::BALANCE_TYPE_AVAILABLE, $condition->getBalanceType());
        self::assertSame(Condition::CONDITION_TYPE_LESS_THAN, $condition->getConditionType());
        self::assertSame(1000, $condition->getValue());
        self::assertSame('EUR', $webhookSetting->getCurrency());
        self::assertSame('SETTING_01', $webhookSetting->getId());
        self::assertSame('active', $webhookSetting->getStatus());
        $target = $webhookSetting->getTarget();
        self::assertInstanceOf(Target::class, $target);
        self::assertSame('BA_01', $target->getId());
        self::assertSame(Target::TYPE_BALANCE_ACCOUNT, $target->getType());
        self::assertSame(SettingType::BALANCE, $webhookSetting->getType());
    }

    private function assertWebhookSettingsArray(array|WebhookSettings $response): void
    {
        $webhookSettings = $response['webhookSettings'];
        self::assertCount(1, $webhookSettings);
        $webhookSetting = $webhookSettings[0];
        $conditions = $webhookSetting['conditions'];
        self::assertCount(1, $conditions);
        $condition = $conditions[0];
        self::assertSame(Condition::BALANCE_TYPE_AVAILABLE, $condition['balanceType']);
        self::assertSame(Condition::CONDITION_TYPE_LESS_THAN, $condition['conditionType']);
        self::assertSame(1000, $condition['value']);
        self::assertSame('EUR', $webhookSetting['currency']);
        self::assertSame('SETTING_01', $webhookSetting['id']);
        self::assertSame('active', $webhookSetting['status']);
        $target = $webhookSetting['target'];
        self::assertSame('BA_01', $target['id']);
        self::assertSame(Target::TYPE_BALANCE_ACCOUNT, $target['type']);
        self::assertSame(SettingType::BALANCE, $webhookSetting['type']);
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
