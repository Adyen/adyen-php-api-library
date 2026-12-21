<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\ExternalTerminalAction;
use Adyen\Model\Management\ListExternalTerminalActionsResponse;
use Adyen\Service\Management\TerminalActionsCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class TerminalActionsCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGetTerminalActionProvider
     */
    public function testGetTerminalActionSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $service->getTerminalAction('COMPANY_01', 'actionId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalActions/actionId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalActionProvider
     */
    public function testGetTerminalActionSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalAction('COMPANY_01', 'actionId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalActions/actionId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalActionProvider
     */
    public function testGetTerminalActionSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalAction('COMPANY_01', 'actionId');
        $this->assertExternalTerminalActionResponse($response);
        $this->assertExternalTerminalActionArray($response);
    }

    /**
     * @dataProvider successGetTerminalActionProvider
     */
    public function testGetTerminalActionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalAction('COMPANY_01', 'actionId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertExternalTerminalActionArray($resultArray);
    }

    /**
     * @dataProvider successGetTerminalActionProvider
     */
    public function testGetTerminalActionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalActionWithHttpInfo('COMPANY_01', 'actionId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertExternalTerminalActionResponse($response);
    }

    /**
     * @dataProvider successGetTerminalActionProvider
     */
    public function testGetTerminalActionAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalActionAsync('COMPANY_01', 'actionId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertExternalTerminalActionResponse($response);
    }

    public function testGetTerminalActionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalAction('COMPANY_01', 'actionId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalActionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalActionAsync('COMPANY_01', 'actionId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTerminalActionProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-action-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListTerminalActionsProvider
     */
    public function testListTerminalActionsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $service->listTerminalActions('COMPANY_01', 1, 10, 'active', 'logo');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/terminalActions'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&status=active'
                . '&type=logo',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalActionsProvider
     */
    public function testListTerminalActionsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalActionsCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listTerminalActions('COMPANY_01', 1, 10, 'active', 'logo');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/terminalActions'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&status=active'
                . '&type=logo',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalActionsProvider
     */
    public function testListTerminalActionsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalActions('COMPANY_01', 1, 10, 'active', 'logo');
        $this->assertListExternalTerminalActionsResponse($response);
        $this->assertListExternalTerminalActionsArray($response);
    }

    /**
     * @dataProvider successListTerminalActionsProvider
     */
    public function testListTerminalActionsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalActions('COMPANY_01', 1, 10, 'active', 'logo');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListExternalTerminalActionsArray($resultArray);
    }

    /**
     * @dataProvider successListTerminalActionsProvider
     */
    public function testListTerminalActionsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listTerminalActionsWithHttpInfo(
            'COMPANY_01',
            1,
            10,
            'active',
            'logo'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListExternalTerminalActionsResponse($response);
    }

    /**
     * @dataProvider successListTerminalActionsProvider
     */
    public function testListTerminalActionsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listTerminalActionsAsync('COMPANY_01', 1, 10, 'active', 'logo');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListExternalTerminalActionsResponse($response);
    }

    public function testListTerminalActionsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalActions('COMPANY_01', 1, 10, 'active', 'logo');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListTerminalActionsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalActionsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalActionsAsync('COMPANY_01', 1, 10, 'active', 'logo')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListTerminalActionsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-terminal-actions-success.json', 200],
        ];
    }

    private function assertExternalTerminalActionResponse(ExternalTerminalAction $response): void
    {
        self::assertInstanceOf(ExternalTerminalAction::class, $response);
        self::assertSame('actionType value', $response->getActionType());
        self::assertSame('config value', $response->getConfig());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getConfirmedAt());
        self::assertSame('ID_01', $response->getId());
        self::assertSame('result value', $response->getResult());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getScheduledAt());
    }

    private function assertExternalTerminalActionArray(array|ExternalTerminalAction $response): void
    {
        self::assertSame('actionType value', $response['actionType']);
        self::assertSame('config value', $response['config']);
        self::assertSame('ID_01', $response['id']);
        self::assertSame('result value', $response['result']);

        if (is_array($response)) {
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $response['confirmedAt']);
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $response['scheduledAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['confirmedAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['scheduledAt']);
        }
    }

    private function assertListExternalTerminalActionsResponse(ListExternalTerminalActionsResponse $response): void
    {
        self::assertInstanceOf(ListExternalTerminalActionsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(ExternalTerminalAction::class, $dataItem);
        self::assertSame('actionType value', $dataItem->getActionType());
        self::assertSame('config value', $dataItem->getConfig());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getConfirmedAt());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame('result value', $dataItem->getResult());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getScheduledAt());
    }

    private function assertListExternalTerminalActionsArray(array|ListExternalTerminalActionsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('actionType value', $dataItem['actionType']);
        self::assertSame('config value', $dataItem['config']);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame('result value', $dataItem['result']);

        if (is_array($response)) {
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $dataItem['confirmedAt']);
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $dataItem['scheduledAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['confirmedAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['scheduledAt']);
        }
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
