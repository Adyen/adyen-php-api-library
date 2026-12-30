<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\AmountDTO;
use Adyen\Model\BalancePlatform\AmountUpdate;
use Adyen\Model\BalancePlatform\CreateRecurringTopUp;
use Adyen\Model\BalancePlatform\Href;
use Adyen\Model\BalancePlatform\Link;
use Adyen\Model\BalancePlatform\RecurringTopUp;
use Adyen\Model\BalancePlatform\RecurringTopUpUpdate;
use Adyen\Model\BalancePlatform\RecurringTopUpsResult;
use Adyen\Model\BalancePlatform\Schedule;
use Adyen\Model\BalancePlatform\ScheduleType;
use Adyen\Model\BalancePlatform\ScheduleUpdate;
use Adyen\Model\BalancePlatform\TopUpAmount;
use Adyen\Model\BalancePlatform\TopUpAmountUpdate;
use Adyen\Model\BalancePlatform\TopUpCounterparty;
use Adyen\Model\BalancePlatform\Trigger;
use Adyen\Model\BalancePlatform\TriggerUpdate;
use Adyen\Service\BalancePlatform\RecurringTopUpsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class RecurringTopUpsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $service->createRecurringTopUp(
            'balanceAccountId',
            new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/recurringTopUps',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createLiveConfiguration(), $client);

        $service->createRecurringTopUp(
            'balanceAccountId',
            new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/balanceAccountId/recurringTopUps',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $counterparty = (new TopUpCounterparty())
            ->setTransferInstrumentId('TI_01');

        $fixed = (new AmountDTO())
            ->setCurrency('EUR')
            ->setValue(10000);

        $topUpAmount = (new TopUpAmount())
            ->setFixed($fixed);

        $schedule = (new Schedule())
            ->setType(ScheduleType::WEEKLY);

        $trigger = (new Trigger())
            ->setSchedule($schedule);

        $request = (new CreateRecurringTopUp())
            ->setCounterparty($counterparty)
            ->setDescription('Daily top-up')
            ->setReferenceForBeneficiary('TOPUP_REF_01')
            ->setStatus(CreateRecurringTopUp::STATUS_ACTIVE)
            ->setTopUpAmount($topUpAmount)
            ->setTrigger($trigger);

        $response = $service->createRecurringTopUp('balanceAccountId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createRecurringTopUpRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRecurringTopUpResponse($response);
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $params = $this->createRecurringTopUpRequestData();
        $response = $service->createRecurringTopUp('balanceAccountId', new CreateRecurringTopUp($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRecurringTopUpArray($response);
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $response = $service->createRecurringTopUp(
            'balanceAccountId',
            new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRecurringTopUpArray($resultArray);
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createRecurringTopUpWithHttpInfo(
            'balanceAccountId',
            new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRecurringTopUpResponse($response);
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $promise = $service->createRecurringTopUpAsync(
            'balanceAccountId',
            new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRecurringTopUpResponse($response);
    }

    /**
     * @dataProvider successCreateRecurringTopUpProvider
     */
    public function testCreateRecurringTopUpAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $promise = $service->createRecurringTopUpAsyncWithHttpInfo(
            'balanceAccountId',
            new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRecurringTopUpResponse($response);
    }

    public function testCreateRecurringTopUpOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->createRecurringTopUp(
                'balanceAccountId',
                new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateRecurringTopUpAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->createRecurringTopUpAsync(
                'balanceAccountId',
                new CreateRecurringTopUp($this->createRecurringTopUpRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateRecurringTopUpProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/recurring-top-up-success.json', 200],
        ];
    }

    private function createRecurringTopUpRequestData(): array
    {
        return [
            'counterparty' => [
                'transferInstrumentId' => 'TI_01',
            ],
            'description' => 'Daily top-up',
            'referenceForBeneficiary' => 'TOPUP_REF_01',
            'status' => 'active',
            'topUpAmount' => [
                'fixed' => [
                    'currency' => 'EUR',
                    'value' => 10000,
                ],
            ],
            'trigger' => [
                'schedule' => [
                    'type' => 'weekly',
                ],
            ],
        ];
    }

    public function testDeleteRecurringTopUpSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $service->deleteRecurringTopUp('balanceAccountId', 'topUpId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/recurringTopUps/topUpId',
            (string) $request->getUri()
        );
    }

    public function testDeleteRecurringTopUpSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new RecurringTopUpsApi($this->createLiveConfiguration(), $client);

        $service->deleteRecurringTopUp('balanceAccountId', 'topUpId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/recurringTopUps/topUpId',
            (string) $request->getUri()
        );
    }

    public function testDeleteRecurringTopUpSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteRecurringTopUpWithHttpInfo(
            'balanceAccountId',
            'topUpId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteRecurringTopUpOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->deleteRecurringTopUp('balanceAccountId', 'topUpId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteRecurringTopUpAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->deleteRecurringTopUpAsync('balanceAccountId', 'topUpId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetRecurringTopUpsProvider
     */
    public function testGetRecurringTopUpsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $service->getRecurringTopUps('balanceAccountId', 10, 'CURSOR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/recurringTopUps'
                . '?limit=10'
                . '&cursor=CURSOR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetRecurringTopUpsProvider
     */
    public function testGetRecurringTopUpsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createLiveConfiguration(), $client);

        $service->getRecurringTopUps('balanceAccountId', 10, 'CURSOR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/recurringTopUps'
                . '?limit=10'
                . '&cursor=CURSOR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetRecurringTopUpsProvider
     */
    public function testGetRecurringTopUpsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $response = $service->getRecurringTopUps('balanceAccountId', 10, 'CURSOR_01');
        $this->assertRecurringTopUpsResultResponse($response);
        $this->assertRecurringTopUpsResultArray($response);
    }

    /**
     * @dataProvider successGetRecurringTopUpsProvider
     */
    public function testGetRecurringTopUpsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $response = $service->getRecurringTopUps('balanceAccountId', 10, 'CURSOR_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRecurringTopUpsResultArray($resultArray);
    }

    /**
     * @dataProvider successGetRecurringTopUpsProvider
     */
    public function testGetRecurringTopUpsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getRecurringTopUpsWithHttpInfo(
            'balanceAccountId',
            10,
            'CURSOR_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRecurringTopUpsResultResponse($response);
    }

    /**
     * @dataProvider successGetRecurringTopUpsProvider
     */
    public function testGetRecurringTopUpsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $promise = $service->getRecurringTopUpsAsync('balanceAccountId', 10, 'CURSOR_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRecurringTopUpsResultResponse($response);
    }

    public function testGetRecurringTopUpsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->getRecurringTopUps('balanceAccountId', 10, 'CURSOR_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetRecurringTopUpsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->getRecurringTopUpsAsync('balanceAccountId', 10, 'CURSOR_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetRecurringTopUpsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/recurring-top-ups-result-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $service->updateRecurringTopUps(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/recurringTopUps/topUpId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createLiveConfiguration(), $client);

        $service->updateRecurringTopUps(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/recurringTopUps/topUpId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $fixed = (new AmountUpdate())
            ->setCurrency('EUR')
            ->setValue(10000);

        $topUpAmount = (new TopUpAmountUpdate())
            ->setFixed($fixed);

        $schedule = (new ScheduleUpdate())
            ->setType(ScheduleType::WEEKLY);

        $trigger = (new TriggerUpdate())
            ->setSchedule($schedule);

        $request = (new RecurringTopUpUpdate())
            ->setDescription('Updated top-up')
            ->setReferenceForBeneficiary('TOPUP_REF_01')
            ->setStatus(RecurringTopUpUpdate::STATUS_INACTIVE)
            ->setTopUpAmount($topUpAmount)
            ->setTrigger($trigger);

        $response = $service->updateRecurringTopUps('balanceAccountId', 'topUpId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateRecurringTopUpsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRecurringTopUpResponse($response);
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $params = $this->updateRecurringTopUpsRequestData();
        $response = $service->updateRecurringTopUps(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRecurringTopUpArray($response);
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $response = $service->updateRecurringTopUps(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRecurringTopUpArray($resultArray);
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateRecurringTopUpsWithHttpInfo(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRecurringTopUpResponse($response);
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $promise = $service->updateRecurringTopUpsAsync(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRecurringTopUpResponse($response);
    }

    /**
     * @dataProvider successUpdateRecurringTopUpsProvider
     */
    public function testUpdateRecurringTopUpsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        $promise = $service->updateRecurringTopUpsAsyncWithHttpInfo(
            'balanceAccountId',
            'topUpId',
            new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRecurringTopUpResponse($response);
    }

    public function testUpdateRecurringTopUpsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->updateRecurringTopUps(
                'balanceAccountId',
                'topUpId',
                new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateRecurringTopUpsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);

        try {
            $service->updateRecurringTopUpsAsync(
                'balanceAccountId',
                'topUpId',
                new RecurringTopUpUpdate($this->updateRecurringTopUpsRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider nullableUpdateConstructionProvider
     */
    public function testUpdateRecurringTopUpsPreservesExplicitNulls(bool $fromArray): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/recurring-top-up-success.json',
            200,
            $container
        );
        $service = new RecurringTopUpsApi($this->createConfiguration(), $client);
        $topUpAmount = $fromArray
            ? new TopUpAmountUpdate(['fixed' => null])
            : (new TopUpAmountUpdate())->setFixed(null);
        $trigger = $fromArray
            ? new TriggerUpdate(['schedule' => null])
            : (new TriggerUpdate())->setSchedule(null);
        $request = (new RecurringTopUpUpdate())->setTopUpAmount($topUpAmount)->setTrigger($trigger);

        $service->updateRecurringTopUps('balanceAccountId', 'topUpId', $request);

        self::assertJsonStringEqualsJsonString(
            '{"topUpAmount":{"fixed":null},"trigger":{"schedule":null}}',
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

    public static function successUpdateRecurringTopUpsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/recurring-top-up-success.json', 200],
        ];
    }

    private function updateRecurringTopUpsRequestData(): array
    {
        return [
            'description' => 'Updated top-up',
            'referenceForBeneficiary' => 'TOPUP_REF_01',
            'status' => 'inactive',
            'topUpAmount' => [
                'fixed' => [
                    'currency' => 'EUR',
                    'value' => 10000,
                ],
            ],
            'trigger' => [
                'schedule' => [
                    'type' => 'weekly',
                ],
            ],
        ];
    }

    private function assertRecurringTopUpResponse(RecurringTopUp $response): void
    {
        self::assertInstanceOf(RecurringTopUp::class, $response);
        $counterparty = $response->getCounterparty();
        self::assertInstanceOf(TopUpCounterparty::class, $counterparty);
        self::assertSame('TI_01', $counterparty->getTransferInstrumentId());
        self::assertSame('Daily top-up', $response->getDescription());
        self::assertSame('TOPUP_01', $response->getId());
        self::assertSame('TOPUP_REF_01', $response->getReferenceForBeneficiary());
        self::assertSame(RecurringTopUp::STATUS_ACTIVE, $response->getStatus());
        $topUpAmount = $response->getTopUpAmount();
        self::assertInstanceOf(TopUpAmount::class, $topUpAmount);
        $fixed = $topUpAmount->getFixed();
        self::assertInstanceOf(AmountDTO::class, $fixed);
        self::assertSame('EUR', $fixed->getCurrency());
        self::assertSame(10000, $fixed->getValue());
        $trigger = $response->getTrigger();
        self::assertInstanceOf(Trigger::class, $trigger);
        $schedule = $trigger->getSchedule();
        self::assertInstanceOf(Schedule::class, $schedule);
        self::assertSame(ScheduleType::WEEKLY, $schedule->getType());
    }

    private function assertRecurringTopUpArray(array|RecurringTopUp $response): void
    {
        $counterparty = $response['counterparty'];
        self::assertSame('TI_01', $counterparty['transferInstrumentId']);
        self::assertSame('Daily top-up', $response['description']);
        self::assertSame('TOPUP_01', $response['id']);
        self::assertSame('TOPUP_REF_01', $response['referenceForBeneficiary']);
        self::assertSame(RecurringTopUp::STATUS_ACTIVE, $response['status']);
        $topUpAmount = $response['topUpAmount'];
        $fixed = $topUpAmount['fixed'];
        self::assertSame('EUR', $fixed['currency']);
        self::assertSame(10000, $fixed['value']);
        $trigger = $response['trigger'];
        $schedule = $trigger['schedule'];
        self::assertSame(ScheduleType::WEEKLY, $schedule['type']);
    }

    private function assertRecurringTopUpsResultResponse(RecurringTopUpsResult $response): void
    {
        self::assertInstanceOf(RecurringTopUpsResult::class, $response);
        $link = $response->getLink();
        self::assertInstanceOf(Link::class, $link);
        $next = $link->getNext();
        self::assertInstanceOf(Href::class, $next);
        self::assertSame('https://example.test/next', $next->getHref());
        $previous = $link->getPrevious();
        self::assertInstanceOf(Href::class, $previous);
        self::assertSame('https://example.test/previous', $previous->getHref());
        $recurringTopUps = $response->getRecurringTopUps();
        self::assertCount(1, $recurringTopUps);
        $recurringTopUp = $recurringTopUps[0];
        self::assertInstanceOf(RecurringTopUp::class, $recurringTopUp);
        $counterparty = $recurringTopUp->getCounterparty();
        self::assertInstanceOf(TopUpCounterparty::class, $counterparty);
        self::assertSame('TI_01', $counterparty->getTransferInstrumentId());
        self::assertSame('Daily top-up', $recurringTopUp->getDescription());
        self::assertSame('TOPUP_01', $recurringTopUp->getId());
        self::assertSame('TOPUP_REF_01', $recurringTopUp->getReferenceForBeneficiary());
        self::assertSame(RecurringTopUp::STATUS_ACTIVE, $recurringTopUp->getStatus());
        $topUpAmount = $recurringTopUp->getTopUpAmount();
        self::assertInstanceOf(TopUpAmount::class, $topUpAmount);
        $fixed = $topUpAmount->getFixed();
        self::assertInstanceOf(AmountDTO::class, $fixed);
        self::assertSame('EUR', $fixed->getCurrency());
        self::assertSame(10000, $fixed->getValue());
        $trigger = $recurringTopUp->getTrigger();
        self::assertInstanceOf(Trigger::class, $trigger);
        $schedule = $trigger->getSchedule();
        self::assertInstanceOf(Schedule::class, $schedule);
        self::assertSame(ScheduleType::WEEKLY, $schedule->getType());
    }

    private function assertRecurringTopUpsResultArray(array|RecurringTopUpsResult $response): void
    {
        $link = $response['link'];
        $next = $link['next'];
        self::assertSame('https://example.test/next', $next['href']);
        $previous = $link['previous'];
        self::assertSame('https://example.test/previous', $previous['href']);
        $recurringTopUps = $response['recurringTopUps'];
        self::assertCount(1, $recurringTopUps);
        $recurringTopUp = $recurringTopUps[0];
        $counterparty = $recurringTopUp['counterparty'];
        self::assertSame('TI_01', $counterparty['transferInstrumentId']);
        self::assertSame('Daily top-up', $recurringTopUp['description']);
        self::assertSame('TOPUP_01', $recurringTopUp['id']);
        self::assertSame('TOPUP_REF_01', $recurringTopUp['referenceForBeneficiary']);
        self::assertSame(RecurringTopUp::STATUS_ACTIVE, $recurringTopUp['status']);
        $topUpAmount = $recurringTopUp['topUpAmount'];
        $fixed = $topUpAmount['fixed'];
        self::assertSame('EUR', $fixed['currency']);
        self::assertSame(10000, $fixed['value']);
        $trigger = $recurringTopUp['trigger'];
        $schedule = $trigger['schedule'];
        self::assertSame(ScheduleType::WEEKLY, $schedule['type']);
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
