<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\BalanceAccountConfiguration;
use Adyen\Model\BalancePlatform\BalanceAccountConfigurationRequest;
use Adyen\Model\BalancePlatform\BalanceAccountConfigurationUpdate;
use Adyen\Model\BalancePlatform\BalanceAccountConfigurations;
use Adyen\Model\BalancePlatform\BalancePlatformConfiguration;
use Adyen\Model\BalancePlatform\BalancePlatformConfigurations;
use Adyen\Model\BalancePlatform\ExecutionResult;
use Adyen\Model\BalancePlatform\Href;
use Adyen\Model\BalancePlatform\Link;
use Adyen\Model\BalancePlatform\PayoutScheduleExecution;
use Adyen\Model\BalancePlatform\PayoutScheduleExecutionDetails;
use Adyen\Model\BalancePlatform\PayoutScheduleExecutions;
use Adyen\Service\BalancePlatform\ManagedPayoutSchedulesApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class ManagedPayoutSchedulesApiTest extends BaseTest
{
    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->applyManagedSchedule(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->applyManagedSchedule(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $request = (new BalanceAccountConfigurationRequest())
            ->setBalancePlatformPayoutScheduleId('SCHEDULE_01')
            ->setCurrency('EUR')
            ->setDescription('Daily payout')
            ->setEnabled(true)
            ->setFrequency(BalanceAccountConfigurationRequest::FREQUENCY_DAILY)
            ->setMaxPayoutAmount(100000)
            ->setMinPayoutAmount(1000)
            ->setReference('PAYOUT_REF_01')
            ->setRetainedAmount(500)
            ->setSalesDayClosingTime('23:00')
            ->setTransferInstrumentId('TI_01');

        $response = $service->applyManagedSchedule('balanceAccountId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->applyManagedScheduleRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $params = $this->applyManagedScheduleRequestData();
        $response = $service->applyManagedSchedule(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountConfigurationArray($response);
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->applyManagedSchedule(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->applyManagedScheduleWithHttpInfo(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->applyManagedScheduleAsync(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successApplyManagedScheduleProvider
     */
    public function testApplyManagedScheduleAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->applyManagedScheduleAsyncWithHttpInfo(
            'balanceAccountId',
            new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    public function testApplyManagedScheduleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->applyManagedSchedule(
                'balanceAccountId',
                new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testApplyManagedScheduleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->applyManagedScheduleAsync(
                'balanceAccountId',
                new BalanceAccountConfigurationRequest($this->applyManagedScheduleRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successApplyManagedScheduleProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-configuration-success.json', 200],
        ];
    }

    private function applyManagedScheduleRequestData(): array
    {
        return [
            'balancePlatformPayoutScheduleId' => 'SCHEDULE_01',
            'currency' => 'EUR',
            'description' => 'Daily payout',
            'enabled' => true,
            'frequency' => 'daily',
            'maxPayoutAmount' => 100000,
            'minPayoutAmount' => 1000,
            'reference' => 'PAYOUT_REF_01',
            'retainedAmount' => 500,
            'salesDayClosingTime' => '23:00',
            'transferInstrumentId' => 'TI_01',
        ];
    }

    public function testDeleteBalanceAccountManagedScheduleSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->deleteBalanceAccountManagedSchedule('balanceAccountId', 'id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteBalanceAccountManagedScheduleSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->deleteBalanceAccountManagedSchedule('balanceAccountId', 'id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteBalanceAccountManagedScheduleSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteBalanceAccountManagedScheduleWithHttpInfo(
            'balanceAccountId',
            'id'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteBalanceAccountManagedScheduleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->deleteBalanceAccountManagedSchedule('balanceAccountId', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteBalanceAccountManagedScheduleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->deleteBalanceAccountManagedScheduleAsync('balanceAccountId', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetBalanceAccountManagedScheduleByIdProvider
     */
    public function testGetBalanceAccountManagedScheduleByIdSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->getBalanceAccountManagedScheduleById('balanceAccountId', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceAccountManagedScheduleByIdProvider
     */
    public function testGetBalanceAccountManagedScheduleByIdSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->getBalanceAccountManagedScheduleById('balanceAccountId', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceAccountManagedScheduleByIdProvider
     */
    public function testGetBalanceAccountManagedScheduleByIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalanceAccountManagedScheduleById('balanceAccountId', 'id');
        $this->assertBalanceAccountConfigurationResponse($response);
        $this->assertBalanceAccountConfigurationArray($response);
    }

    /**
     * @dataProvider successGetBalanceAccountManagedScheduleByIdProvider
     */
    public function testGetBalanceAccountManagedScheduleByIdSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalanceAccountManagedScheduleById('balanceAccountId', 'id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successGetBalanceAccountManagedScheduleByIdProvider
     */
    public function testGetBalanceAccountManagedScheduleByIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBalanceAccountManagedScheduleByIdWithHttpInfo(
            'balanceAccountId',
            'id'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successGetBalanceAccountManagedScheduleByIdProvider
     */
    public function testGetBalanceAccountManagedScheduleByIdAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->getBalanceAccountManagedScheduleByIdAsync('balanceAccountId', 'id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    public function testGetBalanceAccountManagedScheduleByIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceAccountManagedScheduleById('balanceAccountId', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalanceAccountManagedScheduleByIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceAccountManagedScheduleByIdAsync('balanceAccountId', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalanceAccountManagedScheduleByIdProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-configuration-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetBalanceAccountManagedSchedulesProvider
     */
    public function testGetBalanceAccountManagedSchedulesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->getBalanceAccountManagedSchedules('balanceAccountId', 'EUR', 'CURSOR_01', 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/payoutSchedules'
                . '?currency=EUR'
                . '&cursor=CURSOR_01'
                . '&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceAccountManagedSchedulesProvider
     */
    public function testGetBalanceAccountManagedSchedulesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->getBalanceAccountManagedSchedules('balanceAccountId', 'EUR', 'CURSOR_01', 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/payoutSchedules'
                . '?currency=EUR'
                . '&cursor=CURSOR_01'
                . '&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalanceAccountManagedSchedulesProvider
     */
    public function testGetBalanceAccountManagedSchedulesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalanceAccountManagedSchedules('balanceAccountId', 'EUR', 'CURSOR_01', 10);
        $this->assertBalanceAccountConfigurationsResponse($response);
        $this->assertBalanceAccountConfigurationsArray($response);
    }

    /**
     * @dataProvider successGetBalanceAccountManagedSchedulesProvider
     */
    public function testGetBalanceAccountManagedSchedulesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalanceAccountManagedSchedules('balanceAccountId', 'EUR', 'CURSOR_01', 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountConfigurationsArray($resultArray);
    }

    /**
     * @dataProvider successGetBalanceAccountManagedSchedulesProvider
     */
    public function testGetBalanceAccountManagedSchedulesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBalanceAccountManagedSchedulesWithHttpInfo(
            'balanceAccountId',
            'EUR',
            'CURSOR_01',
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountConfigurationsResponse($response);
    }

    /**
     * @dataProvider successGetBalanceAccountManagedSchedulesProvider
     */
    public function testGetBalanceAccountManagedSchedulesAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->getBalanceAccountManagedSchedulesAsync('balanceAccountId', 'EUR', 'CURSOR_01', 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountConfigurationsResponse($response);
    }

    public function testGetBalanceAccountManagedSchedulesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceAccountManagedSchedules('balanceAccountId', 'EUR', 'CURSOR_01', 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalanceAccountManagedSchedulesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalanceAccountManagedSchedulesAsync('balanceAccountId', 'EUR', 'CURSOR_01', 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalanceAccountManagedSchedulesProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-configurations-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetBalancePlatformManagedScheduleByIdProvider
     */
    public function testGetBalancePlatformManagedScheduleByIdSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->getBalancePlatformManagedScheduleById('balancePlatformId', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balancePlatforms/balancePlatformId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalancePlatformManagedScheduleByIdProvider
     */
    public function testGetBalancePlatformManagedScheduleByIdSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->getBalancePlatformManagedScheduleById('balancePlatformId', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balancePlatforms/balancePlatformId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalancePlatformManagedScheduleByIdProvider
     */
    public function testGetBalancePlatformManagedScheduleByIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalancePlatformManagedScheduleById('balancePlatformId', 'id');
        $this->assertBalancePlatformConfigurationResponse($response);
        $this->assertBalancePlatformConfigurationArray($response);
    }

    /**
     * @dataProvider successGetBalancePlatformManagedScheduleByIdProvider
     */
    public function testGetBalancePlatformManagedScheduleByIdSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalancePlatformManagedScheduleById('balancePlatformId', 'id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalancePlatformConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successGetBalancePlatformManagedScheduleByIdProvider
     */
    public function testGetBalancePlatformManagedScheduleByIdSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBalancePlatformManagedScheduleByIdWithHttpInfo(
            'balancePlatformId',
            'id'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalancePlatformConfigurationResponse($response);
    }

    /**
     * @dataProvider successGetBalancePlatformManagedScheduleByIdProvider
     */
    public function testGetBalancePlatformManagedScheduleByIdAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->getBalancePlatformManagedScheduleByIdAsync('balancePlatformId', 'id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalancePlatformConfigurationResponse($response);
    }

    public function testGetBalancePlatformManagedScheduleByIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalancePlatformManagedScheduleById('balancePlatformId', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalancePlatformManagedScheduleByIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalancePlatformManagedScheduleByIdAsync('balancePlatformId', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalancePlatformManagedScheduleByIdProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-platform-configuration-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetBalancePlatformManagedSchedulesProvider
     */
    public function testGetBalancePlatformManagedSchedulesSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->getBalancePlatformManagedSchedules('balancePlatformId', 'NL', 'EUR');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/payoutSchedules'
                . '?countryCode=NL'
                . '&currency=EUR',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalancePlatformManagedSchedulesProvider
     */
    public function testGetBalancePlatformManagedSchedulesSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->getBalancePlatformManagedSchedules('balancePlatformId', 'NL', 'EUR');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balancePlatforms/balancePlatformId/payoutSchedules'
                . '?countryCode=NL'
                . '&currency=EUR',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBalancePlatformManagedSchedulesProvider
     */
    public function testGetBalancePlatformManagedSchedulesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalancePlatformManagedSchedules('balancePlatformId', 'NL', 'EUR');
        $this->assertBalancePlatformConfigurationsResponse($response);
        $this->assertBalancePlatformConfigurationsArray($response);
    }

    /**
     * @dataProvider successGetBalancePlatformManagedSchedulesProvider
     */
    public function testGetBalancePlatformManagedSchedulesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getBalancePlatformManagedSchedules('balancePlatformId', 'NL', 'EUR');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalancePlatformConfigurationsArray($resultArray);
    }

    /**
     * @dataProvider successGetBalancePlatformManagedSchedulesProvider
     */
    public function testGetBalancePlatformManagedSchedulesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBalancePlatformManagedSchedulesWithHttpInfo(
            'balancePlatformId',
            'NL',
            'EUR'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalancePlatformConfigurationsResponse($response);
    }

    /**
     * @dataProvider successGetBalancePlatformManagedSchedulesProvider
     */
    public function testGetBalancePlatformManagedSchedulesAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->getBalancePlatformManagedSchedulesAsync('balancePlatformId', 'NL', 'EUR');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalancePlatformConfigurationsResponse($response);
    }

    public function testGetBalancePlatformManagedSchedulesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalancePlatformManagedSchedules('balancePlatformId', 'NL', 'EUR');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBalancePlatformManagedSchedulesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getBalancePlatformManagedSchedulesAsync('balancePlatformId', 'NL', 'EUR')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBalancePlatformManagedSchedulesProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-platform-configurations-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPayoutScheduleExecutionsProvider
     */
    public function testGetPayoutScheduleExecutionsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->getPayoutScheduleExecutions('balanceAccountId', 'id', 1, 'succeeded', 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/payoutSchedules/id/executions'
                . '?results=succeeded'
                . '&limit=10'
                . '&offset=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPayoutScheduleExecutionsProvider
     */
    public function testGetPayoutScheduleExecutionsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->getPayoutScheduleExecutions('balanceAccountId', 'id', 1, 'succeeded', 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/payoutSchedules/id/executions'
                . '?results=succeeded'
                . '&limit=10'
                . '&offset=1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPayoutScheduleExecutionsProvider
     */
    public function testGetPayoutScheduleExecutionsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getPayoutScheduleExecutions('balanceAccountId', 'id', 1, 'succeeded', 10);
        $this->assertPayoutScheduleExecutionsResponse($response);
        $this->assertPayoutScheduleExecutionsArray($response);
    }

    /**
     * @dataProvider successGetPayoutScheduleExecutionsProvider
     */
    public function testGetPayoutScheduleExecutionsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->getPayoutScheduleExecutions('balanceAccountId', 'id', 1, 'succeeded', 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPayoutScheduleExecutionsArray($resultArray);
    }

    /**
     * @dataProvider successGetPayoutScheduleExecutionsProvider
     */
    public function testGetPayoutScheduleExecutionsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPayoutScheduleExecutionsWithHttpInfo(
            'balanceAccountId',
            'id',
            1,
            'succeeded',
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutScheduleExecutionsResponse($response);
    }

    /**
     * @dataProvider successGetPayoutScheduleExecutionsProvider
     */
    public function testGetPayoutScheduleExecutionsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->getPayoutScheduleExecutionsAsync('balanceAccountId', 'id', 1, 'succeeded', 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPayoutScheduleExecutionsResponse($response);
    }

    public function testGetPayoutScheduleExecutionsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getPayoutScheduleExecutions('balanceAccountId', 'id', 1, 'succeeded', 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPayoutScheduleExecutionsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->getPayoutScheduleExecutionsAsync('balanceAccountId', 'id', 1, 'succeeded', 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPayoutScheduleExecutionsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payout-schedule-executions-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $service->updateBalanceAccountManagedSchedule(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createLiveConfiguration(), $client);

        $service->updateBalanceAccountManagedSchedule(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/payoutSchedules/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $request = (new BalanceAccountConfigurationUpdate())
            ->setDescription('Weekly payout')
            ->setEnabled(true)
            ->setFrequency(BalanceAccountConfigurationUpdate::FREQUENCY_WEEKLY)
            ->setFrequencyValue(1)
            ->setReference('PAYOUT_REF_01')
            ->setRetainedAmount(500);

        $response = $service->updateBalanceAccountManagedSchedule('balanceAccountId', 'id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateBalanceAccountManagedScheduleRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $params = $this->updateBalanceAccountManagedScheduleRequestData();
        $response = $service->updateBalanceAccountManagedSchedule(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBalanceAccountConfigurationArray($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $response = $service->updateBalanceAccountManagedSchedule(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceAccountConfigurationArray($resultArray);
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateBalanceAccountManagedScheduleWithHttpInfo(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->updateBalanceAccountManagedScheduleAsync(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    /**
     * @dataProvider successUpdateBalanceAccountManagedScheduleProvider
     */
    public function testUpdateBalanceAccountManagedScheduleAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        $promise = $service->updateBalanceAccountManagedScheduleAsyncWithHttpInfo(
            'balanceAccountId',
            'id',
            new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceAccountConfigurationResponse($response);
    }

    public function testUpdateBalanceAccountManagedScheduleOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->updateBalanceAccountManagedSchedule(
                'balanceAccountId',
                'id',
                new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateBalanceAccountManagedScheduleAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);

        try {
            $service->updateBalanceAccountManagedScheduleAsync(
                'balanceAccountId',
                'id',
                new BalanceAccountConfigurationUpdate($this->updateBalanceAccountManagedScheduleRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider nullableUpdateConstructionProvider
     */
    public function testUpdateBalanceAccountManagedSchedulePreservesExplicitNulls(bool $fromArray): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-account-configuration-success.json',
            200,
            $container
        );
        $service = new ManagedPayoutSchedulesApi($this->createConfiguration(), $client);
        $request = $fromArray
            ? new BalanceAccountConfigurationUpdate(['description' => null, 'retainedAmount' => null])
            : (new BalanceAccountConfigurationUpdate())->setDescription(null)->setRetainedAmount(null);

        $service->updateBalanceAccountManagedSchedule('balanceAccountId', 'id', $request);

        self::assertJsonStringEqualsJsonString(
            '{"description":null,"retainedAmount":null}',
            (string) $container[0]['request']->getBody()
        );
    }

    public static function nullableUpdateConstructionProvider(): array
    {
        return [
            'fluent setters' => [false],
            'array constructors' => [true],
        ];
    }

    public static function successUpdateBalanceAccountManagedScheduleProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-account-configuration-success.json', 200],
        ];
    }

    private function updateBalanceAccountManagedScheduleRequestData(): array
    {
        return [
            'description' => 'Weekly payout',
            'enabled' => true,
            'frequency' => 'weekly',
            'frequencyValue' => 1,
            'reference' => 'PAYOUT_REF_01',
            'retainedAmount' => 500,
        ];
    }

    private function assertBalanceAccountConfigurationResponse(BalanceAccountConfiguration $response): void
    {
        self::assertInstanceOf(BalanceAccountConfiguration::class, $response);
        self::assertSame('BA_01', $response->getBalanceAccountId());
        self::assertSame('SCHEDULE_01', $response->getBalancePlatformPayoutScheduleId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getCreatedAt());
        self::assertSame('EUR', $response->getCurrency());
        self::assertSame('Daily payout', $response->getDescription());
        self::assertSame(true, $response->getEnabled());
        self::assertSame('daily', $response->getFrequency());
        self::assertSame('PAYOUT_01', $response->getId());
        self::assertSame(100000, $response->getMaxPayoutAmount());
        self::assertSame(1000, $response->getMinPayoutAmount());
        self::assertSame('PAYOUT_REF_01', $response->getReference());
        self::assertSame(500, $response->getRetainedAmount());
        self::assertSame('TI_01', $response->getTransferInstrumentId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getUpdatedAt());
    }

    private function assertBalanceAccountConfigurationArray(array|BalanceAccountConfiguration $response): void
    {
        self::assertSame('BA_01', $response['balanceAccountId']);
        self::assertSame('SCHEDULE_01', $response['balancePlatformPayoutScheduleId']);
        self::assertSame('EUR', $response['currency']);
        self::assertSame('Daily payout', $response['description']);
        self::assertSame(true, $response['enabled']);
        self::assertSame('daily', $response['frequency']);
        self::assertSame('PAYOUT_01', $response['id']);
        self::assertSame(100000, $response['maxPayoutAmount']);
        self::assertSame(1000, $response['minPayoutAmount']);
        self::assertSame('PAYOUT_REF_01', $response['reference']);
        self::assertSame(500, $response['retainedAmount']);
        self::assertSame('TI_01', $response['transferInstrumentId']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $response['createdAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $response['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['createdAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['updatedAt']);
        }
    }

    private function assertBalanceAccountConfigurationsResponse(BalanceAccountConfigurations $response): void
    {
        self::assertInstanceOf(BalanceAccountConfigurations::class, $response);
        $balanceAccountPayoutSchedules = $response->getBalanceAccountPayoutSchedules();
        self::assertCount(1, $balanceAccountPayoutSchedules);
        $balanceAccountPayoutSchedule = $balanceAccountPayoutSchedules[0];
        self::assertInstanceOf(BalanceAccountConfiguration::class, $balanceAccountPayoutSchedule);
        self::assertSame('BA_01', $balanceAccountPayoutSchedule->getBalanceAccountId());
        self::assertSame('SCHEDULE_01', $balanceAccountPayoutSchedule->getBalancePlatformPayoutScheduleId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balanceAccountPayoutSchedule->getCreatedAt());
        self::assertSame('EUR', $balanceAccountPayoutSchedule->getCurrency());
        self::assertSame('Daily payout', $balanceAccountPayoutSchedule->getDescription());
        self::assertSame(true, $balanceAccountPayoutSchedule->getEnabled());
        self::assertSame('daily', $balanceAccountPayoutSchedule->getFrequency());
        self::assertSame('PAYOUT_01', $balanceAccountPayoutSchedule->getId());
        self::assertSame(100000, $balanceAccountPayoutSchedule->getMaxPayoutAmount());
        self::assertSame(1000, $balanceAccountPayoutSchedule->getMinPayoutAmount());
        self::assertSame('PAYOUT_REF_01', $balanceAccountPayoutSchedule->getReference());
        self::assertSame(500, $balanceAccountPayoutSchedule->getRetainedAmount());
        self::assertSame('TI_01', $balanceAccountPayoutSchedule->getTransferInstrumentId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balanceAccountPayoutSchedule->getUpdatedAt());
        $link = $response->getLink();
        self::assertInstanceOf(Link::class, $link);
        $next = $link->getNext();
        self::assertInstanceOf(Href::class, $next);
        self::assertSame('https://example.test/next', $next->getHref());
        $previous = $link->getPrevious();
        self::assertInstanceOf(Href::class, $previous);
        self::assertSame('https://example.test/previous', $previous->getHref());
    }

    private function assertBalanceAccountConfigurationsArray(array|BalanceAccountConfigurations $response): void
    {
        $balanceAccountPayoutSchedules = $response['balanceAccountPayoutSchedules'];
        self::assertCount(1, $balanceAccountPayoutSchedules);
        $balanceAccountPayoutSchedule = $balanceAccountPayoutSchedules[0];
        self::assertSame('BA_01', $balanceAccountPayoutSchedule['balanceAccountId']);
        self::assertSame('SCHEDULE_01', $balanceAccountPayoutSchedule['balancePlatformPayoutScheduleId']);
        self::assertSame('EUR', $balanceAccountPayoutSchedule['currency']);
        self::assertSame('Daily payout', $balanceAccountPayoutSchedule['description']);
        self::assertSame(true, $balanceAccountPayoutSchedule['enabled']);
        self::assertSame('daily', $balanceAccountPayoutSchedule['frequency']);
        self::assertSame('PAYOUT_01', $balanceAccountPayoutSchedule['id']);
        self::assertSame(100000, $balanceAccountPayoutSchedule['maxPayoutAmount']);
        self::assertSame(1000, $balanceAccountPayoutSchedule['minPayoutAmount']);
        self::assertSame('PAYOUT_REF_01', $balanceAccountPayoutSchedule['reference']);
        self::assertSame(500, $balanceAccountPayoutSchedule['retainedAmount']);
        self::assertSame('TI_01', $balanceAccountPayoutSchedule['transferInstrumentId']);
        $link = $response['link'];
        $next = $link['next'];
        self::assertSame('https://example.test/next', $next['href']);
        $previous = $link['previous'];
        self::assertSame('https://example.test/previous', $previous['href']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $balanceAccountPayoutSchedule['createdAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $balanceAccountPayoutSchedule['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balanceAccountPayoutSchedule['createdAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balanceAccountPayoutSchedule['updatedAt']);
        }
    }

    private function assertBalancePlatformConfigurationResponse(BalancePlatformConfiguration $response): void
    {
        self::assertInstanceOf(BalancePlatformConfiguration::class, $response);
        self::assertSame(true, $response->getAutomaticApplication());
        self::assertSame('BP_01', $response->getBalancePlatformId());
        self::assertSame('NL', $response->getCountryCode());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getCreatedAt());
        self::assertSame('EUR', $response->getCurrency());
        self::assertSame('Daily payout', $response->getDefaultDescription());
        self::assertSame('daily', $response->getDefaultFrequency());
        self::assertSame('PAYOUT_REF_01', $response->getDefaultReference());
        self::assertSame(true, $response->getEnabled());
        self::assertSame('SCHEDULE_01', $response->getId());
        self::assertSame(100000, $response->getMaxPayoutAmount());
        self::assertSame(1000, $response->getMinPayoutAmount());
        self::assertSame('Default payout schedule', $response->getPayoutScheduleDescription());
        self::assertSame(500, $response->getRetainedAmount());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getUpdatedAt());
        self::assertSame(1, $response->getUserSettlementDelay());
        self::assertSame('23:00', $response->getUserSettlementTime());
        self::assertSame('Europe/Amsterdam', $response->getUserSettlementTimeZone());
    }

    private function assertBalancePlatformConfigurationArray(array|BalancePlatformConfiguration $response): void
    {
        self::assertSame(true, $response['automaticApplication']);
        self::assertSame('BP_01', $response['balancePlatformId']);
        self::assertSame('NL', $response['countryCode']);
        self::assertSame('EUR', $response['currency']);
        self::assertSame('Daily payout', $response['defaultDescription']);
        self::assertSame('daily', $response['defaultFrequency']);
        self::assertSame('PAYOUT_REF_01', $response['defaultReference']);
        self::assertSame(true, $response['enabled']);
        self::assertSame('SCHEDULE_01', $response['id']);
        self::assertSame(100000, $response['maxPayoutAmount']);
        self::assertSame(1000, $response['minPayoutAmount']);
        self::assertSame('Default payout schedule', $response['payoutScheduleDescription']);
        self::assertSame(500, $response['retainedAmount']);
        self::assertSame(1, $response['userSettlementDelay']);
        self::assertSame('23:00', $response['userSettlementTime']);
        self::assertSame('Europe/Amsterdam', $response['userSettlementTimeZone']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $response['createdAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $response['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['createdAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['updatedAt']);
        }
    }

    private function assertBalancePlatformConfigurationsResponse(BalancePlatformConfigurations $response): void
    {
        self::assertInstanceOf(BalancePlatformConfigurations::class, $response);
        $balancePlatformPayoutSchedules = $response->getBalancePlatformPayoutSchedules();
        self::assertCount(1, $balancePlatformPayoutSchedules);
        $balancePlatformPayoutSchedule = $balancePlatformPayoutSchedules[0];
        self::assertInstanceOf(BalancePlatformConfiguration::class, $balancePlatformPayoutSchedule);
        self::assertSame(true, $balancePlatformPayoutSchedule->getAutomaticApplication());
        self::assertSame('BP_01', $balancePlatformPayoutSchedule->getBalancePlatformId());
        self::assertSame('NL', $balancePlatformPayoutSchedule->getCountryCode());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balancePlatformPayoutSchedule->getCreatedAt());
        self::assertSame('EUR', $balancePlatformPayoutSchedule->getCurrency());
        self::assertSame('Daily payout', $balancePlatformPayoutSchedule->getDefaultDescription());
        self::assertSame('daily', $balancePlatformPayoutSchedule->getDefaultFrequency());
        self::assertSame('PAYOUT_REF_01', $balancePlatformPayoutSchedule->getDefaultReference());
        self::assertSame(true, $balancePlatformPayoutSchedule->getEnabled());
        self::assertSame('SCHEDULE_01', $balancePlatformPayoutSchedule->getId());
        self::assertSame(100000, $balancePlatformPayoutSchedule->getMaxPayoutAmount());
        self::assertSame(1000, $balancePlatformPayoutSchedule->getMinPayoutAmount());
        self::assertSame('Default payout schedule', $balancePlatformPayoutSchedule->getPayoutScheduleDescription());
        self::assertSame(500, $balancePlatformPayoutSchedule->getRetainedAmount());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balancePlatformPayoutSchedule->getUpdatedAt());
        self::assertSame(1, $balancePlatformPayoutSchedule->getUserSettlementDelay());
        self::assertSame('23:00', $balancePlatformPayoutSchedule->getUserSettlementTime());
        self::assertSame('Europe/Amsterdam', $balancePlatformPayoutSchedule->getUserSettlementTimeZone());
    }

    private function assertBalancePlatformConfigurationsArray(array|BalancePlatformConfigurations $response): void
    {
        $balancePlatformPayoutSchedules = $response['balancePlatformPayoutSchedules'];
        self::assertCount(1, $balancePlatformPayoutSchedules);
        $balancePlatformPayoutSchedule = $balancePlatformPayoutSchedules[0];
        self::assertSame(true, $balancePlatformPayoutSchedule['automaticApplication']);
        self::assertSame('BP_01', $balancePlatformPayoutSchedule['balancePlatformId']);
        self::assertSame('NL', $balancePlatformPayoutSchedule['countryCode']);
        self::assertSame('EUR', $balancePlatformPayoutSchedule['currency']);
        self::assertSame('Daily payout', $balancePlatformPayoutSchedule['defaultDescription']);
        self::assertSame('daily', $balancePlatformPayoutSchedule['defaultFrequency']);
        self::assertSame('PAYOUT_REF_01', $balancePlatformPayoutSchedule['defaultReference']);
        self::assertSame(true, $balancePlatformPayoutSchedule['enabled']);
        self::assertSame('SCHEDULE_01', $balancePlatformPayoutSchedule['id']);
        self::assertSame(100000, $balancePlatformPayoutSchedule['maxPayoutAmount']);
        self::assertSame(1000, $balancePlatformPayoutSchedule['minPayoutAmount']);
        self::assertSame('Default payout schedule', $balancePlatformPayoutSchedule['payoutScheduleDescription']);
        self::assertSame(500, $balancePlatformPayoutSchedule['retainedAmount']);
        self::assertSame(1, $balancePlatformPayoutSchedule['userSettlementDelay']);
        self::assertSame('23:00', $balancePlatformPayoutSchedule['userSettlementTime']);
        self::assertSame('Europe/Amsterdam', $balancePlatformPayoutSchedule['userSettlementTimeZone']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $balancePlatformPayoutSchedule['createdAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $balancePlatformPayoutSchedule['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balancePlatformPayoutSchedule['createdAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $balancePlatformPayoutSchedule['updatedAt']);
        }
    }

    private function assertPayoutScheduleExecutionsResponse(PayoutScheduleExecutions $response): void
    {
        self::assertInstanceOf(PayoutScheduleExecutions::class, $response);
        $payoutScheduleExecutions = $response->getPayoutScheduleExecutions();
        self::assertCount(1, $payoutScheduleExecutions);
        $payoutScheduleExecution = $payoutScheduleExecutions[0];
        self::assertInstanceOf(PayoutScheduleExecution::class, $payoutScheduleExecution);
        self::assertSame('EXECUTION_01', $payoutScheduleExecution->getId());
        self::assertSame(ExecutionResult::SUCCEEDED, $payoutScheduleExecution->getResult());
        $resultDetails = $payoutScheduleExecution->getResultDetails();
        self::assertInstanceOf(PayoutScheduleExecutionDetails::class, $resultDetails);
        self::assertSame('TRANSFER_01', $resultDetails->getTransferId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $payoutScheduleExecution->getTriggeredAt());
    }

    private function assertPayoutScheduleExecutionsArray(array|PayoutScheduleExecutions $response): void
    {
        $payoutScheduleExecutions = $response['payoutScheduleExecutions'];
        self::assertCount(1, $payoutScheduleExecutions);
        $payoutScheduleExecution = $payoutScheduleExecutions[0];
        self::assertSame('EXECUTION_01', $payoutScheduleExecution['id']);
        self::assertSame(ExecutionResult::SUCCEEDED, $payoutScheduleExecution['result']);
        $resultDetails = $payoutScheduleExecution['resultDetails'];
        self::assertSame('TRANSFER_01', $resultDetails['transferId']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $payoutScheduleExecution['triggeredAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $payoutScheduleExecution['triggeredAt']);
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
