<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Service\Management\TerminalThemesStoreLevelApi;
use Adyen\Tests\Unit\BaseTest;

class TerminalThemesStoreLevelApiTest extends BaseTest
{
    public function testApplyTerminalThemeForStoreSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesStoreLevelApi($this->createConfiguration(), $client);

        $service->applyTerminalThemeForStore('STORE_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/stores/STORE_01/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForStoreSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->applyTerminalThemeForStore('STORE_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/stores/STORE_01/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForStoreSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->applyTerminalThemeForStoreWithHttpInfo('STORE_01', 'id');

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testApplyTerminalThemeForStoreOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->applyTerminalThemeForStore('STORE_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUnapplyTerminalThemeForStoreSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesStoreLevelApi($this->createConfiguration(), $client);

        $service->unapplyTerminalThemeForStore('STORE_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/stores/STORE_01/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForStoreSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->unapplyTerminalThemeForStore('STORE_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/stores/STORE_01/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForStoreSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->unapplyTerminalThemeForStoreWithHttpInfo('STORE_01');

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUnapplyTerminalThemeForStoreOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->unapplyTerminalThemeForStore('STORE_01');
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
