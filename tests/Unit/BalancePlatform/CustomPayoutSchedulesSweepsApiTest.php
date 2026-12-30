<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\BalanceSweepConfigurationsResponse;
use Adyen\Model\BalancePlatform\CreateSweepConfigurationV2;
use Adyen\Model\BalancePlatform\ExecutionResult;
use Adyen\Model\BalancePlatform\Href;
use Adyen\Model\BalancePlatform\Link;
use Adyen\Model\BalancePlatform\PayoutSweepExecution;
use Adyen\Model\BalancePlatform\PayoutSweepExecutionDetails;
use Adyen\Model\BalancePlatform\PayoutSweepExecutions;
use Adyen\Model\BalancePlatform\SweepConfigurationV2;
use Adyen\Model\BalancePlatform\SweepCounterparty;
use Adyen\Model\BalancePlatform\SweepSchedule;
use Adyen\Model\BalancePlatform\UpdateSweepConfigurationV2;
use Adyen\Service\BalancePlatform\CustomPayoutSchedulesSweepsApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class CustomPayoutSchedulesSweepsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $service->createSweep('balanceAccountId', new CreateSweepConfigurationV2($this->createSweepRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createLiveConfiguration(), $client);

        $service->createSweep('balanceAccountId', new CreateSweepConfigurationV2($this->createSweepRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $counterparty = (new SweepCounterparty())
            ->setBalanceAccountId('BA_DESTINATION_01');

        $schedule = (new SweepSchedule())
            ->setType(SweepSchedule::TYPE_DAILY);

        $sweepAmount = (new Amount())
            ->setCurrency('EUR')
            ->setValue(10000);

        $targetAmount = (new Amount())
            ->setCurrency('EUR')
            ->setValue(1000);

        $triggerAmount = (new Amount())
            ->setCurrency('EUR')
            ->setValue(20000);

        $request = (new CreateSweepConfigurationV2())
            ->setCategory(CreateSweepConfigurationV2::CATEGORY_INTERNAL)
            ->setCounterparty($counterparty)
            ->setCurrency('EUR')
            ->setDescription('Daily sweep')
            ->setReference('SWEEP_REF_01')
            ->setSchedule($schedule)
            ->setStatus(CreateSweepConfigurationV2::STATUS_ACTIVE)
            ->setSweepAmount($sweepAmount)
            ->setTargetAmount($targetAmount)
            ->setTriggerAmount($triggerAmount)
            ->setType(CreateSweepConfigurationV2::TYPE_PUSH);

        $response = $service->createSweep('balanceAccountId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createSweepRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $params = $this->createSweepRequestData();
        $response = $service->createSweep('balanceAccountId', new CreateSweepConfigurationV2($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSweepConfigurationV2Array($response);
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->createSweep(
            'balanceAccountId',
            new CreateSweepConfigurationV2($this->createSweepRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSweepConfigurationV2Array($resultArray);
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createSweepWithHttpInfo(
            'balanceAccountId',
            new CreateSweepConfigurationV2($this->createSweepRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->createSweepAsync(
            'balanceAccountId',
            new CreateSweepConfigurationV2($this->createSweepRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successCreateSweepProvider
     */
    public function testCreateSweepAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->createSweepAsyncWithHttpInfo(
            'balanceAccountId',
            new CreateSweepConfigurationV2($this->createSweepRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSweepConfigurationV2Response($response);
    }

    public function testCreateSweepOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->createSweep('balanceAccountId', new CreateSweepConfigurationV2($this->createSweepRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateSweepAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->createSweepAsync(
                'balanceAccountId',
                new CreateSweepConfigurationV2($this->createSweepRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateSweepProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/sweep-configuration-v2-success.json', 200],
        ];
    }

    private function createSweepRequestData(): array
    {
        return [
            'category' => 'internal',
            'counterparty' => [
                'balanceAccountId' => 'BA_DESTINATION_01',
            ],
            'currency' => 'EUR',
            'description' => 'Daily sweep',
            'reference' => 'SWEEP_REF_01',
            'schedule' => [
                'type' => 'daily',
            ],
            'status' => 'active',
            'sweepAmount' => [
                'currency' => 'EUR',
                'value' => 10000,
            ],
            'targetAmount' => [
                'currency' => 'EUR',
                'value' => 1000,
            ],
            'triggerAmount' => [
                'currency' => 'EUR',
                'value' => 20000,
            ],
            'type' => 'push',
        ];
    }

    public function testDeleteSweepSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $service->deleteSweep('balanceAccountId', 'sweepId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps/sweepId',
            (string) $request->getUri()
        );
    }

    public function testDeleteSweepSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createLiveConfiguration(), $client);

        $service->deleteSweep('balanceAccountId', 'sweepId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps/sweepId',
            (string) $request->getUri()
        );
    }

    public function testDeleteSweepSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteSweepWithHttpInfo('balanceAccountId', 'sweepId');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteSweepOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->deleteSweep('balanceAccountId', 'sweepId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteSweepAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->deleteSweepAsync('balanceAccountId', 'sweepId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetAllSweepsForBalanceAccountProvider
     */
    public function testGetAllSweepsForBalanceAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $service->getAllSweepsForBalanceAccount('balanceAccountId', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/sweeps'
                . '?offset=1'
                . '&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllSweepsForBalanceAccountProvider
     */
    public function testGetAllSweepsForBalanceAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createLiveConfiguration(), $client);

        $service->getAllSweepsForBalanceAccount('balanceAccountId', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/sweeps'
                . '?offset=1'
                . '&limit=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllSweepsForBalanceAccountProvider
     */
    public function testGetAllSweepsForBalanceAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->getAllSweepsForBalanceAccount('balanceAccountId', 1, 10);
        $this->assertBalanceSweepConfigurationsResponse($response);
        $this->assertBalanceSweepConfigurationsArray($response);
    }

    /**
     * @dataProvider successGetAllSweepsForBalanceAccountProvider
     */
    public function testGetAllSweepsForBalanceAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->getAllSweepsForBalanceAccount('balanceAccountId', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBalanceSweepConfigurationsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllSweepsForBalanceAccountProvider
     */
    public function testGetAllSweepsForBalanceAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllSweepsForBalanceAccountWithHttpInfo(
            'balanceAccountId',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBalanceSweepConfigurationsResponse($response);
    }

    /**
     * @dataProvider successGetAllSweepsForBalanceAccountProvider
     */
    public function testGetAllSweepsForBalanceAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->getAllSweepsForBalanceAccountAsync('balanceAccountId', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBalanceSweepConfigurationsResponse($response);
    }

    public function testGetAllSweepsForBalanceAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->getAllSweepsForBalanceAccount('balanceAccountId', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllSweepsForBalanceAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->getAllSweepsForBalanceAccountAsync('balanceAccountId', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllSweepsForBalanceAccountProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/balance-sweep-configurations-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetSweepProvider
     */
    public function testGetSweepSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $service->getSweep('balanceAccountId', 'sweepId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps/sweepId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSweepProvider
     */
    public function testGetSweepSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createLiveConfiguration(), $client);

        $service->getSweep('balanceAccountId', 'sweepId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps/sweepId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSweepProvider
     */
    public function testGetSweepSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->getSweep('balanceAccountId', 'sweepId');
        $this->assertSweepConfigurationV2Response($response);
        $this->assertSweepConfigurationV2Array($response);
    }

    /**
     * @dataProvider successGetSweepProvider
     */
    public function testGetSweepSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->getSweep('balanceAccountId', 'sweepId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSweepConfigurationV2Array($resultArray);
    }

    /**
     * @dataProvider successGetSweepProvider
     */
    public function testGetSweepSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getSweepWithHttpInfo('balanceAccountId', 'sweepId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successGetSweepProvider
     */
    public function testGetSweepAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->getSweepAsync('balanceAccountId', 'sweepId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSweepConfigurationV2Response($response);
    }

    public function testGetSweepOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->getSweep('balanceAccountId', 'sweepId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetSweepAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->getSweepAsync('balanceAccountId', 'sweepId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetSweepProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/sweep-configuration-v2-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetSweepExecutionsProvider
     */
    public function testGetSweepExecutionsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $service->getSweepExecutions('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/sweeps/sweepId/executions'
                . '?results=succeeded'
                . '&limit=10'
                . '&cursor=CURSOR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSweepExecutionsProvider
     */
    public function testGetSweepExecutionsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createLiveConfiguration(), $client);

        $service->getSweepExecutions('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/sweeps/sweepId/executions'
                . '?results=succeeded'
                . '&limit=10'
                . '&cursor=CURSOR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSweepExecutionsProvider
     */
    public function testGetSweepExecutionsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->getSweepExecutions('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01');
        $this->assertPayoutSweepExecutionsResponse($response);
        $this->assertPayoutSweepExecutionsArray($response);
    }

    /**
     * @dataProvider successGetSweepExecutionsProvider
     */
    public function testGetSweepExecutionsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->getSweepExecutions('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPayoutSweepExecutionsArray($resultArray);
    }

    /**
     * @dataProvider successGetSweepExecutionsProvider
     */
    public function testGetSweepExecutionsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getSweepExecutionsWithHttpInfo(
            'balanceAccountId',
            'sweepId',
            'succeeded',
            10,
            'CURSOR_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPayoutSweepExecutionsResponse($response);
    }

    /**
     * @dataProvider successGetSweepExecutionsProvider
     */
    public function testGetSweepExecutionsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->getSweepExecutionsAsync('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPayoutSweepExecutionsResponse($response);
    }

    public function testGetSweepExecutionsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->getSweepExecutions('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetSweepExecutionsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->getSweepExecutionsAsync('balanceAccountId', 'sweepId', 'succeeded', 10, 'CURSOR_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetSweepExecutionsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/payout-sweep-executions-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $service->updateSweep(
            'balanceAccountId',
            'sweepId',
            new UpdateSweepConfigurationV2($this->updateSweepRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps/sweepId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createLiveConfiguration(), $client);

        $service->updateSweep(
            'balanceAccountId',
            'sweepId',
            new UpdateSweepConfigurationV2($this->updateSweepRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/sweeps/sweepId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $schedule = (new SweepSchedule())
            ->setType(SweepSchedule::TYPE_WEEKLY);

        $sweepAmount = (new Amount())
            ->setCurrency('EUR')
            ->setValue(10000);

        $request = (new UpdateSweepConfigurationV2())
            ->setDescription('Updated sweep')
            ->setSchedule($schedule)
            ->setStatus(UpdateSweepConfigurationV2::STATUS_INACTIVE)
            ->setSweepAmount($sweepAmount)
            ->setType(UpdateSweepConfigurationV2::TYPE_PUSH);

        $response = $service->updateSweep('balanceAccountId', 'sweepId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateSweepRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $params = $this->updateSweepRequestData();
        $response = $service->updateSweep('balanceAccountId', 'sweepId', new UpdateSweepConfigurationV2($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSweepConfigurationV2Array($response);
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $response = $service->updateSweep(
            'balanceAccountId',
            'sweepId',
            new UpdateSweepConfigurationV2($this->updateSweepRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSweepConfigurationV2Array($resultArray);
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateSweepWithHttpInfo(
            'balanceAccountId',
            'sweepId',
            new UpdateSweepConfigurationV2($this->updateSweepRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->updateSweepAsync(
            'balanceAccountId',
            'sweepId',
            new UpdateSweepConfigurationV2($this->updateSweepRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSweepConfigurationV2Response($response);
    }

    /**
     * @dataProvider successUpdateSweepProvider
     */
    public function testUpdateSweepAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        $promise = $service->updateSweepAsyncWithHttpInfo(
            'balanceAccountId',
            'sweepId',
            new UpdateSweepConfigurationV2($this->updateSweepRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSweepConfigurationV2Response($response);
    }

    public function testUpdateSweepOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->updateSweep(
                'balanceAccountId',
                'sweepId',
                new UpdateSweepConfigurationV2($this->updateSweepRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateSweepAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new CustomPayoutSchedulesSweepsApi($this->createConfiguration(), $client);

        try {
            $service->updateSweepAsync(
                'balanceAccountId',
                'sweepId',
                new UpdateSweepConfigurationV2($this->updateSweepRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateSweepProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/sweep-configuration-v2-success.json', 200],
        ];
    }

    private function updateSweepRequestData(): array
    {
        return [
            'description' => 'Updated sweep',
            'schedule' => [
                'type' => 'weekly',
            ],
            'status' => 'inactive',
            'sweepAmount' => [
                'currency' => 'EUR',
                'value' => 10000,
            ],
            'type' => 'push',
        ];
    }

    private function assertSweepConfigurationV2Response(SweepConfigurationV2 $response): void
    {
        self::assertInstanceOf(SweepConfigurationV2::class, $response);
        self::assertSame(SweepConfigurationV2::CATEGORY_INTERNAL, $response->getCategory());
        $counterparty = $response->getCounterparty();
        self::assertInstanceOf(SweepCounterparty::class, $counterparty);
        self::assertSame('BA_DESTINATION_01', $counterparty->getBalanceAccountId());
        self::assertSame('EUR', $response->getCurrency());
        self::assertSame('Daily sweep', $response->getDescription());
        self::assertSame('SWEEP_01', $response->getId());
        self::assertSame('SWEEP_REF_01', $response->getReference());
        $schedule = $response->getSchedule();
        self::assertInstanceOf(SweepSchedule::class, $schedule);
        self::assertSame(SweepSchedule::TYPE_DAILY, $schedule->getType());
        self::assertSame(SweepConfigurationV2::STATUS_ACTIVE, $response->getStatus());
        $sweepAmount = $response->getSweepAmount();
        self::assertInstanceOf(Amount::class, $sweepAmount);
        self::assertSame('EUR', $sweepAmount->getCurrency());
        self::assertSame(10000, $sweepAmount->getValue());
        $targetAmount = $response->getTargetAmount();
        self::assertInstanceOf(Amount::class, $targetAmount);
        self::assertSame('EUR', $targetAmount->getCurrency());
        self::assertSame(1000, $targetAmount->getValue());
        $triggerAmount = $response->getTriggerAmount();
        self::assertInstanceOf(Amount::class, $triggerAmount);
        self::assertSame('EUR', $triggerAmount->getCurrency());
        self::assertSame(20000, $triggerAmount->getValue());
        self::assertSame(SweepConfigurationV2::TYPE_PUSH, $response->getType());
    }

    private function assertSweepConfigurationV2Array(array|SweepConfigurationV2 $response): void
    {
        self::assertSame(SweepConfigurationV2::CATEGORY_INTERNAL, $response['category']);
        $counterparty = $response['counterparty'];
        self::assertSame('BA_DESTINATION_01', $counterparty['balanceAccountId']);
        self::assertSame('EUR', $response['currency']);
        self::assertSame('Daily sweep', $response['description']);
        self::assertSame('SWEEP_01', $response['id']);
        self::assertSame('SWEEP_REF_01', $response['reference']);
        $schedule = $response['schedule'];
        self::assertSame(SweepSchedule::TYPE_DAILY, $schedule['type']);
        self::assertSame(SweepConfigurationV2::STATUS_ACTIVE, $response['status']);
        $sweepAmount = $response['sweepAmount'];
        self::assertSame('EUR', $sweepAmount['currency']);
        self::assertSame(10000, $sweepAmount['value']);
        $targetAmount = $response['targetAmount'];
        self::assertSame('EUR', $targetAmount['currency']);
        self::assertSame(1000, $targetAmount['value']);
        $triggerAmount = $response['triggerAmount'];
        self::assertSame('EUR', $triggerAmount['currency']);
        self::assertSame(20000, $triggerAmount['value']);
        self::assertSame(SweepConfigurationV2::TYPE_PUSH, $response['type']);
    }

    private function assertBalanceSweepConfigurationsResponse(BalanceSweepConfigurationsResponse $response): void
    {
        self::assertInstanceOf(BalanceSweepConfigurationsResponse::class, $response);
        self::assertSame(false, $response->getHasNext());
        self::assertSame(false, $response->getHasPrevious());
        $sweeps = $response->getSweeps();
        self::assertCount(1, $sweeps);
        $sweep = $sweeps[0];
        self::assertInstanceOf(SweepConfigurationV2::class, $sweep);
        self::assertSame(SweepConfigurationV2::CATEGORY_INTERNAL, $sweep->getCategory());
        $counterparty = $sweep->getCounterparty();
        self::assertInstanceOf(SweepCounterparty::class, $counterparty);
        self::assertSame('BA_DESTINATION_01', $counterparty->getBalanceAccountId());
        self::assertSame('EUR', $sweep->getCurrency());
        self::assertSame('Daily sweep', $sweep->getDescription());
        self::assertSame('SWEEP_01', $sweep->getId());
        self::assertSame('SWEEP_REF_01', $sweep->getReference());
        $schedule = $sweep->getSchedule();
        self::assertInstanceOf(SweepSchedule::class, $schedule);
        self::assertSame(SweepSchedule::TYPE_DAILY, $schedule->getType());
        self::assertSame(SweepConfigurationV2::STATUS_ACTIVE, $sweep->getStatus());
        $sweepAmount = $sweep->getSweepAmount();
        self::assertInstanceOf(Amount::class, $sweepAmount);
        self::assertSame('EUR', $sweepAmount->getCurrency());
        self::assertSame(10000, $sweepAmount->getValue());
        $targetAmount = $sweep->getTargetAmount();
        self::assertInstanceOf(Amount::class, $targetAmount);
        self::assertSame('EUR', $targetAmount->getCurrency());
        self::assertSame(1000, $targetAmount->getValue());
        $triggerAmount = $sweep->getTriggerAmount();
        self::assertInstanceOf(Amount::class, $triggerAmount);
        self::assertSame('EUR', $triggerAmount->getCurrency());
        self::assertSame(20000, $triggerAmount->getValue());
        self::assertSame(SweepConfigurationV2::TYPE_PUSH, $sweep->getType());
    }

    private function assertBalanceSweepConfigurationsArray(array|BalanceSweepConfigurationsResponse $response): void
    {
        self::assertSame(false, $response['hasNext']);
        self::assertSame(false, $response['hasPrevious']);
        $sweeps = $response['sweeps'];
        self::assertCount(1, $sweeps);
        $sweep = $sweeps[0];
        self::assertSame(SweepConfigurationV2::CATEGORY_INTERNAL, $sweep['category']);
        $counterparty = $sweep['counterparty'];
        self::assertSame('BA_DESTINATION_01', $counterparty['balanceAccountId']);
        self::assertSame('EUR', $sweep['currency']);
        self::assertSame('Daily sweep', $sweep['description']);
        self::assertSame('SWEEP_01', $sweep['id']);
        self::assertSame('SWEEP_REF_01', $sweep['reference']);
        $schedule = $sweep['schedule'];
        self::assertSame(SweepSchedule::TYPE_DAILY, $schedule['type']);
        self::assertSame(SweepConfigurationV2::STATUS_ACTIVE, $sweep['status']);
        $sweepAmount = $sweep['sweepAmount'];
        self::assertSame('EUR', $sweepAmount['currency']);
        self::assertSame(10000, $sweepAmount['value']);
        $targetAmount = $sweep['targetAmount'];
        self::assertSame('EUR', $targetAmount['currency']);
        self::assertSame(1000, $targetAmount['value']);
        $triggerAmount = $sweep['triggerAmount'];
        self::assertSame('EUR', $triggerAmount['currency']);
        self::assertSame(20000, $triggerAmount['value']);
        self::assertSame(SweepConfigurationV2::TYPE_PUSH, $sweep['type']);
    }

    private function assertPayoutSweepExecutionsResponse(PayoutSweepExecutions $response): void
    {
        self::assertInstanceOf(PayoutSweepExecutions::class, $response);
        $link = $response->getLink();
        self::assertInstanceOf(Link::class, $link);
        $next = $link->getNext();
        self::assertInstanceOf(Href::class, $next);
        self::assertSame('https://example.test/next', $next->getHref());
        $previous = $link->getPrevious();
        self::assertInstanceOf(Href::class, $previous);
        self::assertSame('https://example.test/previous', $previous->getHref());
        $sweepExecutions = $response->getSweepExecutions();
        self::assertCount(1, $sweepExecutions);
        $sweepExecution = $sweepExecutions[0];
        self::assertInstanceOf(PayoutSweepExecution::class, $sweepExecution);
        self::assertSame('EXECUTION_01', $sweepExecution->getId());
        self::assertSame(ExecutionResult::SUCCEEDED, $sweepExecution->getResult());
        $resultDetails = $sweepExecution->getResultDetails();
        self::assertInstanceOf(PayoutSweepExecutionDetails::class, $resultDetails);
        self::assertSame(false, $resultDetails->getSweepConfigurationDisabled());
        self::assertSame('TRANSFER_01', $resultDetails->getTransferId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $sweepExecution->getTriggeredAt());
    }

    private function assertPayoutSweepExecutionsArray(array|PayoutSweepExecutions $response): void
    {
        $link = $response['link'];
        $next = $link['next'];
        self::assertSame('https://example.test/next', $next['href']);
        $previous = $link['previous'];
        self::assertSame('https://example.test/previous', $previous['href']);
        $sweepExecutions = $response['sweepExecutions'];
        self::assertCount(1, $sweepExecutions);
        $sweepExecution = $sweepExecutions[0];
        self::assertSame('EXECUTION_01', $sweepExecution['id']);
        self::assertSame(ExecutionResult::SUCCEEDED, $sweepExecution['result']);
        $resultDetails = $sweepExecution['resultDetails'];
        self::assertSame(false, $resultDetails['sweepConfigurationDisabled']);
        self::assertSame('TRANSFER_01', $resultDetails['transferId']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $sweepExecution['triggeredAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $sweepExecution['triggeredAt']);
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
