<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\ApproveTransferLimitRequest;
use Adyen\Model\BalancePlatform\CreateScaInformation;
use Adyen\Model\BalancePlatform\CreateTransferLimitRequest;
use Adyen\Model\BalancePlatform\LimitStatus;
use Adyen\Model\BalancePlatform\ScaExemption;
use Adyen\Model\BalancePlatform\ScaInformation;
use Adyen\Model\BalancePlatform\ScaStatus;
use Adyen\Model\BalancePlatform\Scope;
use Adyen\Model\BalancePlatform\TransferLimit;
use Adyen\Model\BalancePlatform\TransferLimitListResponse;
use Adyen\Model\BalancePlatform\TransferType;
use Adyen\Service\BalancePlatform\TransferLimitsBalanceAccountLevelApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class TransferLimitsBalanceAccountLevelApiTest extends BaseTest
{
    public function testApprovePendingTransferLimitsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $service->approvePendingTransferLimits(
            'id',
            new ApproveTransferLimitRequest($this->approvePendingTransferLimitsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id/transferLimits/approve',
            (string) $request->getUri()
        );
    }

    public function testApprovePendingTransferLimitsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createLiveConfiguration(), $client);

        $service->approvePendingTransferLimits(
            'id',
            new ApproveTransferLimitRequest($this->approvePendingTransferLimitsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id/transferLimits/approve',
            (string) $request->getUri()
        );
    }

    public function testApprovePendingTransferLimitsSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $request = (new ApproveTransferLimitRequest())
            ->setTransferLimitIds(['VALUE_01']);

        $service->approvePendingTransferLimits('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->approvePendingTransferLimitsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testApprovePendingTransferLimitsSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $params = $this->approvePendingTransferLimitsRequestData();
        $service->approvePendingTransferLimits('id', new ApproveTransferLimitRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testApprovePendingTransferLimitsSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->approvePendingTransferLimitsWithHttpInfo(
            'id',
            new ApproveTransferLimitRequest($this->approvePendingTransferLimitsRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testApprovePendingTransferLimitsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->approvePendingTransferLimits(
                'id',
                new ApproveTransferLimitRequest($this->approvePendingTransferLimitsRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testApprovePendingTransferLimitsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->approvePendingTransferLimitsAsync(
                'id',
                new ApproveTransferLimitRequest($this->approvePendingTransferLimitsRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function approvePendingTransferLimitsRequestData(): array
    {
        return [
            'transferLimitIds' => [
                'VALUE_01',
            ],
        ];
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $service->createTransferLimit(
            'id',
            new CreateTransferLimitRequest($this->createTransferLimitRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id/transferLimits',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createLiveConfiguration(), $client);

        $service->createTransferLimit(
            'id',
            new CreateTransferLimitRequest($this->createTransferLimitRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id/transferLimits',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $amount = (new Amount())
            ->setCurrency('EUR')
            ->setValue(10000);

        $scaInformation = (new CreateScaInformation())
            ->setExemption(ScaExemption::INITIAL_LIMIT)
            ->setScaOnApproval(false);

        $request = (new CreateTransferLimitRequest())
            ->setAmount($amount)
            ->setEndsAt(new DateTime('2026-08-13T23:00:00+01:00'))
            ->setReference('Your reference for the transfer limit')
            ->setScaInformation($scaInformation)
            ->setScope(Scope::PER_DAY)
            ->setStartsAt(new DateTime('2025-08-13T23:00:00+01:00'))
            ->setTransferType(TransferType::INSTANT);

        $response = $service->createTransferLimit('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTransferLimitRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferLimitResponse($response);
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $params = $this->createTransferLimitRequestData();
        $response = $service->createTransferLimit('id', new CreateTransferLimitRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferLimitArray($response);
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->createTransferLimit(
            'id',
            new CreateTransferLimitRequest($this->createTransferLimitRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferLimitArray($resultArray);
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createTransferLimitWithHttpInfo(
            'id',
            new CreateTransferLimitRequest($this->createTransferLimitRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferLimitResponse($response);
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTransferLimitAsync(
            'id',
            new CreateTransferLimitRequest($this->createTransferLimitRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferLimitResponse($response);
    }

    /**
     * @dataProvider successCreateTransferLimitProvider
     */
    public function testCreateTransferLimitAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTransferLimitAsyncWithHttpInfo(
            'id',
            new CreateTransferLimitRequest($this->createTransferLimitRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferLimitResponse($response);
    }

    public function testCreateTransferLimitOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTransferLimit(
                'id',
                new CreateTransferLimitRequest($this->createTransferLimitRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateTransferLimitAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTransferLimitAsync(
                'id',
                new CreateTransferLimitRequest($this->createTransferLimitRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateTransferLimitProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transfer-limit-success.json', 200],
        ];
    }

    private function createTransferLimitRequestData(): array
    {
        return [
            'amount' => [
                'currency' => 'EUR',
                'value' => 10000,
            ],
            'endsAt' => '2026-08-13T23:00:00+01:00',
            'reference' => 'Your reference for the transfer limit',
            'scaInformation' => [
                'exemption' => 'initialLimit',
                'scaOnApproval' => false,
            ],
            'scope' => 'perDay',
            'startsAt' => '2025-08-13T23:00:00+01:00',
            'transferType' => 'instant',
        ];
    }

    public function testDeletePendingTransferLimitSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $service->deletePendingTransferLimit('id', 'transferLimitId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id/transferLimits/transferLimitId',
            (string) $request->getUri()
        );
    }

    public function testDeletePendingTransferLimitSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createLiveConfiguration(), $client);

        $service->deletePendingTransferLimit('id', 'transferLimitId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id/transferLimits/transferLimitId',
            (string) $request->getUri()
        );
    }

    public function testDeletePendingTransferLimitSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deletePendingTransferLimitWithHttpInfo(
            'id',
            'transferLimitId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeletePendingTransferLimitOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->deletePendingTransferLimit('id', 'transferLimitId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeletePendingTransferLimitAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->deletePendingTransferLimitAsync('id', 'transferLimitId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetCurrentTransferLimitsProvider
     */
    public function testGetCurrentTransferLimitsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $service->getCurrentTransferLimits('balanceAccountId', 'perDay', 'instant');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/transferLimits/current'
                . '?scope=perDay'
                . '&transferType=instant',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCurrentTransferLimitsProvider
     */
    public function testGetCurrentTransferLimitsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createLiveConfiguration(), $client);

        $service->getCurrentTransferLimits('balanceAccountId', 'perDay', 'instant');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/balanceAccountId/transferLimits/current'
                . '?scope=perDay'
                . '&transferType=instant',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCurrentTransferLimitsProvider
     */
    public function testGetCurrentTransferLimitsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->getCurrentTransferLimits('balanceAccountId', 'perDay', 'instant');
        $this->assertTransferLimitListResponse($response);
        $this->assertTransferLimitListArray($response);
    }

    /**
     * @dataProvider successGetCurrentTransferLimitsProvider
     */
    public function testGetCurrentTransferLimitsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->getCurrentTransferLimits('balanceAccountId', 'perDay', 'instant');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferLimitListArray($resultArray);
    }

    /**
     * @dataProvider successGetCurrentTransferLimitsProvider
     */
    public function testGetCurrentTransferLimitsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getCurrentTransferLimitsWithHttpInfo(
            'balanceAccountId',
            'perDay',
            'instant'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferLimitListResponse($response);
    }

    /**
     * @dataProvider successGetCurrentTransferLimitsProvider
     */
    public function testGetCurrentTransferLimitsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $promise = $service->getCurrentTransferLimitsAsync('balanceAccountId', 'perDay', 'instant');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferLimitListResponse($response);
    }

    public function testGetCurrentTransferLimitsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->getCurrentTransferLimits('balanceAccountId', 'perDay', 'instant');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetCurrentTransferLimitsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->getCurrentTransferLimitsAsync('balanceAccountId', 'perDay', 'instant')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetCurrentTransferLimitsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/get-current-transfer-limits.json', 200],
        ];
    }

    /**
     * @dataProvider successGetSpecificTransferLimitProvider
     */
    public function testGetSpecificTransferLimitSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $service->getSpecificTransferLimit('id', 'transferLimitId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/balanceAccounts/id/transferLimits/transferLimitId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSpecificTransferLimitProvider
     */
    public function testGetSpecificTransferLimitSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createLiveConfiguration(), $client);

        $service->getSpecificTransferLimit('id', 'transferLimitId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/balanceAccounts/id/transferLimits/transferLimitId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetSpecificTransferLimitProvider
     */
    public function testGetSpecificTransferLimitSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->getSpecificTransferLimit('id', 'transferLimitId');
        $this->assertTransferLimitResponse($response);
        $this->assertTransferLimitArray($response);
    }

    /**
     * @dataProvider successGetSpecificTransferLimitProvider
     */
    public function testGetSpecificTransferLimitSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->getSpecificTransferLimit('id', 'transferLimitId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferLimitArray($resultArray);
    }

    /**
     * @dataProvider successGetSpecificTransferLimitProvider
     */
    public function testGetSpecificTransferLimitSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getSpecificTransferLimitWithHttpInfo(
            'id',
            'transferLimitId'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferLimitResponse($response);
    }

    /**
     * @dataProvider successGetSpecificTransferLimitProvider
     */
    public function testGetSpecificTransferLimitAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $promise = $service->getSpecificTransferLimitAsync('id', 'transferLimitId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferLimitResponse($response);
    }

    public function testGetSpecificTransferLimitOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->getSpecificTransferLimit('id', 'transferLimitId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetSpecificTransferLimitAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->getSpecificTransferLimitAsync('id', 'transferLimitId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetSpecificTransferLimitProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transfer-limit-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTransferLimitsProvider
     */
    public function testGetTransferLimitsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $service->getTransferLimits('id', 'perDay', 'instant', 'active');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/balanceAccounts/id/transferLimits'
                . '?scope=perDay'
                . '&transferType=instant'
                . '&status=active',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTransferLimitsProvider
     */
    public function testGetTransferLimitsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createLiveConfiguration(), $client);

        $service->getTransferLimits('id', 'perDay', 'instant', 'active');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/balanceAccounts/id/transferLimits'
                . '?scope=perDay'
                . '&transferType=instant'
                . '&status=active',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTransferLimitsProvider
     */
    public function testGetTransferLimitsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->getTransferLimits('id', 'perDay', 'instant', 'active');
        $this->assertGetTransferLimitsResponse($response);
        $this->assertGetTransferLimitsArray($response);
    }

    /**
     * @dataProvider successGetTransferLimitsProvider
     */
    public function testGetTransferLimitsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $response = $service->getTransferLimits('id', 'perDay', 'instant', 'active');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetTransferLimitsArray($resultArray);
    }

    /**
     * @dataProvider successGetTransferLimitsProvider
     */
    public function testGetTransferLimitsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTransferLimitsWithHttpInfo(
            'id',
            'perDay',
            'instant',
            'active'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetTransferLimitsResponse($response);
    }

    /**
     * @dataProvider successGetTransferLimitsProvider
     */
    public function testGetTransferLimitsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTransferLimitsAsync('id', 'perDay', 'instant', 'active');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetTransferLimitsResponse($response);
    }

    public function testGetTransferLimitsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTransferLimits('id', 'perDay', 'instant', 'active');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTransferLimitsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferLimitsBalanceAccountLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTransferLimitsAsync('id', 'perDay', 'instant', 'active')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTransferLimitsProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transfer-limit-list-response-success.json', 200],
        ];
    }

    private function assertTransferLimitResponse(TransferLimit $response): void
    {
        self::assertInstanceOf(TransferLimit::class, $response);
        $amount = $response->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame(10000, $amount->getValue());
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame('TRLI00000000000000000000000001', $response->getId());
        self::assertEquals(new DateTime('2026-08-13T23:00:00+01:00'), $response->getEndsAt());
        self::assertSame(Scope::PER_DAY, $response->getScope());
        self::assertSame('Your reference for the transfer limit', $response->getReference());
        $scaInformation = $response->getScaInformation();
        self::assertInstanceOf(ScaInformation::class, $scaInformation);
        self::assertSame(ScaExemption::INITIAL_LIMIT, $scaInformation->getExemption());
        self::assertSame(ScaStatus::NOT_PERFORMED, $scaInformation->getStatus());
        self::assertEquals(new DateTime('2025-08-13T23:00:00+01:00'), $response->getStartsAt());
        self::assertSame(LimitStatus::ACTIVE, $response->getLimitStatus());
        self::assertSame(TransferType::INSTANT, $response->getTransferType());
    }

    private function assertTransferLimitArray(array|TransferLimit $response): void
    {
        $amount = $response['amount'];
        self::assertSame(10000, $amount['value']);
        self::assertSame('EUR', $amount['currency']);
        self::assertSame('TRLI00000000000000000000000001', $response['id']);
        self::assertSame(Scope::PER_DAY, $response['scope']);
        self::assertSame('Your reference for the transfer limit', $response['reference']);
        $scaInformation = $response['scaInformation'];
        self::assertSame(ScaExemption::INITIAL_LIMIT, $scaInformation['exemption']);
        self::assertSame(ScaStatus::NOT_PERFORMED, $scaInformation['status']);
        self::assertSame(LimitStatus::ACTIVE, $response['limitStatus']);
        self::assertSame(TransferType::INSTANT, $response['transferType']);

        if (is_array($response)) {
            self::assertSame('2026-08-13T23:00:00+01:00', $response['endsAt']);
            self::assertSame('2025-08-13T23:00:00+01:00', $response['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-08-13T23:00:00+01:00'), $response['endsAt']);
            self::assertEquals(new DateTime('2025-08-13T23:00:00+01:00'), $response['startsAt']);
        }
    }

    private function assertTransferLimitListResponse(TransferLimitListResponse $response): void
    {
        self::assertInstanceOf(TransferLimitListResponse::class, $response);
        $transferLimits = $response->getTransferLimits();
        self::assertCount(1, $transferLimits);
        $transferLimit = $transferLimits[0];
        self::assertInstanceOf(TransferLimit::class, $transferLimit);
        $amount = $transferLimit->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame(10000, $amount->getValue());
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame('TRLI00000000000000000000000001', $transferLimit->getId());
        self::assertEquals(new DateTime('2026-08-13T23:00:00+01:00'), $transferLimit->getEndsAt());
        self::assertSame(Scope::PER_DAY, $transferLimit->getScope());
        self::assertSame('Your reference for the transfer limit', $transferLimit->getReference());
        $scaInformation = $transferLimit->getScaInformation();
        self::assertInstanceOf(ScaInformation::class, $scaInformation);
        self::assertSame(ScaExemption::INITIAL_LIMIT, $scaInformation->getExemption());
        self::assertSame(ScaStatus::NOT_PERFORMED, $scaInformation->getStatus());
        self::assertEquals(new DateTime('2025-08-13T23:00:00+01:00'), $transferLimit->getStartsAt());
        self::assertSame(LimitStatus::ACTIVE, $transferLimit->getLimitStatus());
        self::assertSame(TransferType::INSTANT, $transferLimit->getTransferType());
    }

    private function assertTransferLimitListArray(array|TransferLimitListResponse $response): void
    {
        $transferLimits = $response['transferLimits'];
        self::assertCount(1, $transferLimits);
        $transferLimit = $transferLimits[0];
        $amount = $transferLimit['amount'];
        self::assertSame(10000, $amount['value']);
        self::assertSame('EUR', $amount['currency']);
        self::assertSame('TRLI00000000000000000000000001', $transferLimit['id']);
        self::assertSame(Scope::PER_DAY, $transferLimit['scope']);
        self::assertSame('Your reference for the transfer limit', $transferLimit['reference']);
        $scaInformation = $transferLimit['scaInformation'];
        self::assertSame(ScaExemption::INITIAL_LIMIT, $scaInformation['exemption']);
        self::assertSame(ScaStatus::NOT_PERFORMED, $scaInformation['status']);
        self::assertSame(LimitStatus::ACTIVE, $transferLimit['limitStatus']);
        self::assertSame(TransferType::INSTANT, $transferLimit['transferType']);

        if (is_array($response)) {
            self::assertSame('2026-08-13T23:00:00+01:00', $transferLimit['endsAt']);
            self::assertSame('2025-08-13T23:00:00+01:00', $transferLimit['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-08-13T23:00:00+01:00'), $transferLimit['endsAt']);
            self::assertEquals(new DateTime('2025-08-13T23:00:00+01:00'), $transferLimit['startsAt']);
        }
    }

    private function assertGetTransferLimitsResponse(TransferLimitListResponse $response): void
    {
        self::assertInstanceOf(TransferLimitListResponse::class, $response);
        $transferLimits = $response->getTransferLimits();
        self::assertCount(1, $transferLimits);
        $transferLimit = $transferLimits[0];
        self::assertInstanceOf(TransferLimit::class, $transferLimit);
        $amount = $transferLimit->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame(10000, $amount->getValue());
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame('TRLI00000000000000000000000001', $transferLimit->getId());
        self::assertEquals(new DateTime('2026-08-13T23:00:00+01:00'), $transferLimit->getEndsAt());
        self::assertSame(Scope::PER_DAY, $transferLimit->getScope());
        self::assertSame('Your reference for the transfer limit', $transferLimit->getReference());
        $scaInformation = $transferLimit->getScaInformation();
        self::assertInstanceOf(ScaInformation::class, $scaInformation);
        self::assertSame(ScaExemption::INITIAL_LIMIT, $scaInformation->getExemption());
        self::assertSame(ScaStatus::NOT_PERFORMED, $scaInformation->getStatus());
        self::assertEquals(new DateTime('2025-08-13T23:00:00+01:00'), $transferLimit->getStartsAt());
        self::assertSame(LimitStatus::ACTIVE, $transferLimit->getLimitStatus());
        self::assertSame(TransferType::INSTANT, $transferLimit->getTransferType());
    }

    private function assertGetTransferLimitsArray(array|TransferLimitListResponse $response): void
    {
        $transferLimits = $response['transferLimits'];
        self::assertCount(1, $transferLimits);
        $transferLimit = $transferLimits[0];
        $amount = $transferLimit['amount'];
        self::assertSame(10000, $amount['value']);
        self::assertSame('EUR', $amount['currency']);
        self::assertSame('TRLI00000000000000000000000001', $transferLimit['id']);
        self::assertSame(Scope::PER_DAY, $transferLimit['scope']);
        self::assertSame('Your reference for the transfer limit', $transferLimit['reference']);
        $scaInformation = $transferLimit['scaInformation'];
        self::assertSame(ScaExemption::INITIAL_LIMIT, $scaInformation['exemption']);
        self::assertSame(ScaStatus::NOT_PERFORMED, $scaInformation['status']);
        self::assertSame(LimitStatus::ACTIVE, $transferLimit['limitStatus']);
        self::assertSame(TransferType::INSTANT, $transferLimit['transferType']);

        if (is_array($response)) {
            self::assertSame('2026-08-13T23:00:00+01:00', $transferLimit['endsAt']);
            self::assertSame('2025-08-13T23:00:00+01:00', $transferLimit['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-08-13T23:00:00+01:00'), $transferLimit['endsAt']);
            self::assertEquals(new DateTime('2025-08-13T23:00:00+01:00'), $transferLimit['startsAt']);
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
