<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\ForceRebootDetails;
use Adyen\Model\Management\ScheduleTerminalActionsRequest;
use Adyen\Model\Management\ScheduleTerminalActionsResponse;
use Adyen\Model\Management\TerminalActionScheduleDetail;
use Adyen\Service\Management\TerminalActionsTerminalLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TerminalActionsTerminalLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        $service->createTerminalAction(
            new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/scheduleActions',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->createTerminalAction(
            new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/scheduleActions',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        $actionDetails = (new ForceRebootDetails())
            ->setType(ForceRebootDetails::TYPE_FORCE_REBOOT);

        $request = (new ScheduleTerminalActionsRequest())
            ->setActionDetails($actionDetails)
            ->setScheduledAt('scheduledAt value')
            ->setStoreId('storeId value')
            ->setTerminalIds(['VALUE_01']);

        $response = $service->createTerminalAction($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTerminalActionRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertScheduleTerminalActionsResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        $params = $this->createTerminalActionRequestData();
        $response = $service->createTerminalAction(new ScheduleTerminalActionsRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTerminalActionRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertScheduleTerminalActionsArray($response);
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->createTerminalAction(
            new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertScheduleTerminalActionsArray($resultArray);
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createTerminalActionWithHttpInfo(
            new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertScheduleTerminalActionsResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTerminalActionAsync(
            new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertScheduleTerminalActionsResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalActionProvider
     */
    public function testCreateTerminalActionAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTerminalActionAsyncWithHttpInfo(
            new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertScheduleTerminalActionsResponse($response);
    }

    public function testCreateTerminalActionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTerminalAction(
                new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateTerminalActionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalActionsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTerminalActionAsync(
                new ScheduleTerminalActionsRequest($this->createTerminalActionRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateTerminalActionProvider(): array
    {
        return [
            ['tests/Resources/Management/create-terminal-action-success.json', 200],
        ];
    }

    private function createTerminalActionRequestData(): array
    {
        return [
            'actionDetails' => [
                'type' => 'ForceReboot',
            ],
            'scheduledAt' => 'scheduledAt value',
            'storeId' => 'storeId value',
            'terminalIds' => [
                'VALUE_01',
            ],
        ];
    }

    private function assertScheduleTerminalActionsResponse(ScheduleTerminalActionsResponse $response): void
    {
        self::assertInstanceOf(ScheduleTerminalActionsResponse::class, $response);
        $actionDetails = $response->getActionDetails();
        self::assertInstanceOf(ForceRebootDetails::class, $actionDetails);
        self::assertSame(ForceRebootDetails::TYPE_FORCE_REBOOT, $actionDetails->getType());
        $items = $response->getItems();
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertInstanceOf(TerminalActionScheduleDetail::class, $item);
        self::assertSame('ID_01', $item->getId());
        self::assertSame('terminalId value', $item->getTerminalId());
        self::assertSame('scheduledAt value', $response->getScheduledAt());
        self::assertSame('storeId value', $response->getStoreId());
        $terminalsWithErrors = $response->getTerminalsWithErrors();
        self::assertNotEmpty($terminalsWithErrors);
        self::assertSame(['unit-test'], $terminalsWithErrors['source']);
        self::assertSame(100, $response->getTotalErrors());
    }

    private function assertScheduleTerminalActionsArray(array|ScheduleTerminalActionsResponse $response): void
    {
        $actionDetails = $response['actionDetails'];
        self::assertSame(ForceRebootDetails::TYPE_FORCE_REBOOT, $actionDetails['type']);
        $items = $response['items'];
        self::assertCount(1, $items);
        $item = $items[0];
        self::assertSame('ID_01', $item['id']);
        self::assertSame('terminalId value', $item['terminalId']);
        self::assertSame('scheduledAt value', $response['scheduledAt']);
        self::assertSame('storeId value', $response['storeId']);
        $terminalsWithErrors = $response['terminalsWithErrors'];
        self::assertNotEmpty($terminalsWithErrors);
        self::assertSame(['unit-test'], $terminalsWithErrors['source']);
        self::assertSame(100, $response['totalErrors']);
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
