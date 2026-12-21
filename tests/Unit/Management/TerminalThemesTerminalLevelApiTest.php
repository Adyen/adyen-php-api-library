<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Service\Management\TerminalThemesTerminalLevelApi;
use Adyen\Tests\Unit\BaseTest;

class TerminalThemesTerminalLevelApiTest extends BaseTest
{
    public function testApplyTerminalThemeForTerminalSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesTerminalLevelApi($this->createConfiguration(), $client);

        $service->applyTerminalThemeForTerminal('S1F2-123456789', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/S1F2-123456789/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForTerminalSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->applyTerminalThemeForTerminal('S1F2-123456789', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/S1F2-123456789/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForTerminalSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->applyTerminalThemeForTerminalWithHttpInfo(
            'S1F2-123456789',
            'id'
        );

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testApplyTerminalThemeForTerminalOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->applyTerminalThemeForTerminal('S1F2-123456789', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUnapplyTerminalThemeForTerminalSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesTerminalLevelApi($this->createConfiguration(), $client);

        $service->unapplyTerminalThemeForTerminal('S1F2-123456789');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/S1F2-123456789/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForTerminalSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->unapplyTerminalThemeForTerminal('S1F2-123456789');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/S1F2-123456789/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForTerminalSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->unapplyTerminalThemeForTerminalWithHttpInfo(
            'S1F2-123456789'
        );

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUnapplyTerminalThemeForTerminalOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->unapplyTerminalThemeForTerminal('S1F2-123456789');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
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
