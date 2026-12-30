<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\CreateThemeRequest;
use Adyen\Model\Management\CreateThemeResponse;
use Adyen\Model\Management\ListThemesResponse;
use Adyen\Model\Management\ThemeAsset;
use Adyen\Model\Management\ThemeMode;
use Adyen\Model\Management\ThemeSummary;
use Adyen\Model\Management\ThemeUpdateRequest;
use Adyen\Model\Management\ThemeWithAssetDetails;
use Adyen\Model\Management\UpdateThemeResponse;
use Adyen\Service\Management\TerminalThemesMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;
use SplFileObject;

class TerminalThemesMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->addTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->addTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->addTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $sent = $container[0]['request'];
        $contentType = $sent->getHeaderLine('Content-Type');
        self::assertStringStartsWith('multipart/form-data; boundary=', $contentType);
        $boundary = substr($contentType, strlen("multipart/form-data; boundary="));
        $body = (string) $sent->getBody();
        self::assertStringStartsWith("--" . $boundary . "\r\n", $body);
        self::assertStringContainsString('name="file"; filename="terminal-theme-logo.png"', $body);
        $fileContents = file_get_contents('tests/Resources/Management/terminal-theme-logo.png');
        self::assertStringContainsString("\r\n\r\n" . $fileContents . "\r\n", $body);
        self::assertStringEndsWith("--" . $boundary . "--\r\n", $body);
        $this->assertThemeAssetResponse($response);
        $this->assertThemeAssetArray($response);
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->addTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertThemeAssetArray($resultArray);
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->addTerminalThemeAssetForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThemeAssetResponse($response);
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->addTerminalThemeAssetForMerchantAsync(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertThemeAssetResponse($response);
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForMerchantProvider
     */
    public function testAddTerminalThemeAssetForMerchantAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->addTerminalThemeAssetForMerchantAsyncWithHttpInfo(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThemeAssetResponse($response);
    }

    public function testAddTerminalThemeAssetForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->addTerminalThemeAssetForMerchant(
                'MERCHANT_01',
                'id',
                new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
                'logo',
                'All'
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testAddTerminalThemeAssetForMerchantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->addTerminalThemeAssetForMerchantAsync(
                'MERCHANT_01',
                'id',
                new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
                'logo',
                'All'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successAddTerminalThemeAssetForMerchantProvider(): array
    {
        return [
            ['tests/Resources/Management/add-terminal-theme-asset-for-company-success.json', 201],
        ];
    }

    public function testApplyTerminalThemeForMerchantSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->applyTerminalThemeForMerchant('MERCHANT_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForMerchantSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->applyTerminalThemeForMerchant('MERCHANT_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForMerchantSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->applyTerminalThemeForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id'
        );

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testApplyTerminalThemeForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->applyTerminalThemeForMerchant('MERCHANT_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->createTerminalThemeForMerchant(
            'MERCHANT_01',
            new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createTerminalThemeForMerchant(
            'MERCHANT_01',
            new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new CreateThemeRequest())
            ->setName('MyBrandTheme')
            ->setMode(ThemeMode::DARK);

        $response = $service->createTerminalThemeForMerchant('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTerminalThemeForMerchantRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateThemeResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createTerminalThemeForMerchantRequestData();
        $response = $service->createTerminalThemeForMerchant('MERCHANT_01', new CreateThemeRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTerminalThemeForMerchantRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateThemeArray($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createTerminalThemeForMerchant(
            'MERCHANT_01',
            new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCreateThemeArray($resultArray);
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createTerminalThemeForMerchantWithHttpInfo(
            'MERCHANT_01',
            new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateThemeResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTerminalThemeForMerchantAsync(
            'MERCHANT_01',
            new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCreateThemeResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForMerchantProvider
     */
    public function testCreateTerminalThemeForMerchantAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTerminalThemeForMerchantAsyncWithHttpInfo(
            'MERCHANT_01',
            new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateThemeResponse($response);
    }

    public function testCreateTerminalThemeForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTerminalThemeForMerchant(
                'MERCHANT_01',
                new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateTerminalThemeForMerchantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTerminalThemeForMerchantAsync(
                'MERCHANT_01',
                new CreateThemeRequest($this->createTerminalThemeForMerchantRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateTerminalThemeForMerchantProvider(): array
    {
        return [
            ['tests/Resources/Management/create-terminal-theme-for-company-success.json', 201],
        ];
    }

    private function createTerminalThemeForMerchantRequestData(): array
    {
        return [
            'name' => 'MyBrandTheme',
            'mode' => 'dark',
        ];
    }

    public function testDeleteTerminalThemeAssetForMerchantSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->deleteTerminalThemeAssetForMerchant('MERCHANT_01', 'id', 'logo', 'All');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeAssetForMerchantSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteTerminalThemeAssetForMerchant('MERCHANT_01', 'id', 'logo', 'All');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeAssetForMerchantSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteTerminalThemeAssetForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id',
            'logo',
            'All'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteTerminalThemeAssetForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteTerminalThemeAssetForMerchant('MERCHANT_01', 'id', 'logo', 'All');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteTerminalThemeForMerchantSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->deleteTerminalThemeForMerchant('MERCHANT_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeForMerchantSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteTerminalThemeForMerchant('MERCHANT_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeForMerchantSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteTerminalThemeForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteTerminalThemeForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteTerminalThemeForMerchant('MERCHANT_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->editTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalThemes/id/assets/replace'
                . '?type=logo'
                . '&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->editTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalThemes/id/assets/replace'
                . '?type=logo'
                . '&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->editTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $sent = $container[0]['request'];
        $contentType = $sent->getHeaderLine('Content-Type');
        self::assertStringStartsWith('multipart/form-data; boundary=', $contentType);
        $boundary = substr($contentType, strlen("multipart/form-data; boundary="));
        $body = (string) $sent->getBody();
        self::assertStringStartsWith("--" . $boundary . "\r\n", $body);
        self::assertStringContainsString('name="file"; filename="terminal-theme-logo.png"', $body);
        $fileContents = file_get_contents('tests/Resources/Management/terminal-theme-logo.png');
        self::assertStringContainsString("\r\n\r\n" . $fileContents . "\r\n", $body);
        self::assertStringEndsWith("--" . $boundary . "--\r\n", $body);
        $this->assertThemeAssetResponse($response);
        $this->assertThemeAssetArray($response);
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->editTerminalThemeAssetForMerchant(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertThemeAssetArray($resultArray);
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->editTerminalThemeAssetForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThemeAssetResponse($response);
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->editTerminalThemeAssetForMerchantAsync(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertThemeAssetResponse($response);
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForMerchantProvider
     */
    public function testEditTerminalThemeAssetForMerchantAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->editTerminalThemeAssetForMerchantAsyncWithHttpInfo(
            'MERCHANT_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThemeAssetResponse($response);
    }

    public function testEditTerminalThemeAssetForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->editTerminalThemeAssetForMerchant(
                'MERCHANT_01',
                'id',
                new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
                'logo',
                'All'
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testEditTerminalThemeAssetForMerchantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->editTerminalThemeAssetForMerchantAsync(
                'MERCHANT_01',
                'id',
                new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
                'logo',
                'All'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successEditTerminalThemeAssetForMerchantProvider(): array
    {
        return [
            ['tests/Resources/Management/add-terminal-theme-asset-for-company-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForMerchantProvider
     */
    public function testGetTerminalThemeByIdForMerchantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->getTerminalThemeByIdForMerchant('MERCHANT_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForMerchantProvider
     */
    public function testGetTerminalThemeByIdForMerchantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalThemeByIdForMerchant('MERCHANT_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForMerchantProvider
     */
    public function testGetTerminalThemeByIdForMerchantSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalThemeByIdForMerchant('MERCHANT_01', 'id');
        $this->assertThemeWithAssetDetailsResponse($response);
        $this->assertThemeWithAssetDetailsArray($response);
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForMerchantProvider
     */
    public function testGetTerminalThemeByIdForMerchantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalThemeByIdForMerchant('MERCHANT_01', 'id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertThemeWithAssetDetailsArray($resultArray);
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForMerchantProvider
     */
    public function testGetTerminalThemeByIdForMerchantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalThemeByIdForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThemeWithAssetDetailsResponse($response);
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForMerchantProvider
     */
    public function testGetTerminalThemeByIdForMerchantAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalThemeByIdForMerchantAsync('MERCHANT_01', 'id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertThemeWithAssetDetailsResponse($response);
    }

    public function testGetTerminalThemeByIdForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalThemeByIdForMerchant('MERCHANT_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalThemeByIdForMerchantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalThemeByIdForMerchantAsync('MERCHANT_01', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTerminalThemeByIdForMerchantProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-theme-by-id-for-company-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListTerminalThemesForMerchantProvider
     */
    public function testListTerminalThemesForMerchantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->listTerminalThemesForMerchant('MERCHANT_01', 10, 1, 'Summer & fall');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalThemes'
                . '?pageSize=10'
                . '&page=1'
                . '&search=Summer%20%26%20fall',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalThemesForMerchantProvider
     */
    public function testListTerminalThemesForMerchantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listTerminalThemesForMerchant('MERCHANT_01', 10, 1, 'Summer & fall');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/terminalThemes'
                . '?pageSize=10'
                . '&page=1'
                . '&search=Summer%20%26%20fall',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalThemesForMerchantProvider
     */
    public function testListTerminalThemesForMerchantSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalThemesForMerchant('MERCHANT_01', 10, 1, 'Summer & fall');
        $this->assertListThemesResponse($response);
        $this->assertListThemesArray($response);
    }

    /**
     * @dataProvider successListTerminalThemesForMerchantProvider
     */
    public function testListTerminalThemesForMerchantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalThemesForMerchant('MERCHANT_01', 10, 1, 'Summer & fall');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListThemesArray($resultArray);
    }

    /**
     * @dataProvider successListTerminalThemesForMerchantProvider
     */
    public function testListTerminalThemesForMerchantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listTerminalThemesForMerchantWithHttpInfo(
            'MERCHANT_01',
            10,
            1,
            'Summer & fall'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListThemesResponse($response);
    }

    /**
     * @dataProvider successListTerminalThemesForMerchantProvider
     */
    public function testListTerminalThemesForMerchantAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listTerminalThemesForMerchantAsync('MERCHANT_01', 10, 1, 'Summer & fall');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListThemesResponse($response);
    }

    public function testListTerminalThemesForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalThemesForMerchant('MERCHANT_01', 10, 1, 'Summer & fall');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListTerminalThemesForMerchantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalThemesForMerchantAsync('MERCHANT_01', 10, 1, 'Summer & fall')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListTerminalThemesForMerchantProvider(): array
    {
        return [
            ['tests/Resources/Management/list-terminal-themes-for-company-success.json', 200],
        ];
    }

    public function testUnapplyTerminalThemeForMerchantSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->unapplyTerminalThemeForMerchant('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForMerchantSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->unapplyTerminalThemeForMerchant('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForMerchantSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->unapplyTerminalThemeForMerchantWithHttpInfo(
            'MERCHANT_01'
        );

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUnapplyTerminalThemeForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->unapplyTerminalThemeForMerchant('MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateTerminalThemeForMerchant(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateTerminalThemeForMerchant(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new ThemeUpdateRequest())
            ->setName('ThemeLive')
            ->setMode(ThemeUpdateRequest::MODE_LIGHT);

        $response = $service->updateTerminalThemeForMerchant('MERCHANT_01', 'id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalThemeForMerchantRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateThemeResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateTerminalThemeForMerchantRequestData();
        $response = $service->updateTerminalThemeForMerchant(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalThemeForMerchantRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateThemeArray($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateTerminalThemeForMerchant(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUpdateThemeArray($resultArray);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTerminalThemeForMerchantWithHttpInfo(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateThemeResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalThemeForMerchantAsync(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUpdateThemeResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForMerchantProvider
     */
    public function testUpdateTerminalThemeForMerchantAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalThemeForMerchantAsyncWithHttpInfo(
            'MERCHANT_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateThemeResponse($response);
    }

    public function testUpdateTerminalThemeForMerchantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalThemeForMerchant(
                'MERCHANT_01',
                'id',
                new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateTerminalThemeForMerchantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalThemeForMerchantAsync(
                'MERCHANT_01',
                'id',
                new ThemeUpdateRequest($this->updateTerminalThemeForMerchantRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateTerminalThemeForMerchantProvider(): array
    {
        return [
            ['tests/Resources/Management/update-terminal-theme-for-company-success.json', 200],
        ];
    }

    private function updateTerminalThemeForMerchantRequestData(): array
    {
        return [
            'name' => 'ThemeLive',
            'mode' => 'light',
        ];
    }

    private function assertThemeAssetResponse(ThemeAsset $response): void
    {
        self::assertInstanceOf(ThemeAsset::class, $response);
        self::assertSame('homeScreen', $response->getType());
        self::assertSame('AMS1', $response->getModel());
        self::assertSame(
            'https://cdn.adyen.com/external/TestCompany/themeAssets/abc123.png?token=****************',
            $response->getUrl()
        );
    }

    private function assertThemeAssetArray(array|ThemeAsset $response): void
    {
        self::assertSame('homeScreen', $response['type']);
        self::assertSame('AMS1', $response['model']);
        self::assertSame(
            'https://cdn.adyen.com/external/TestCompany/themeAssets/abc123.png?token=****************',
            $response['url']
        );
    }

    private function assertCreateThemeResponse(CreateThemeResponse $response): void
    {
        self::assertInstanceOf(CreateThemeResponse::class, $response);
        self::assertSame('THEM_001ABC', $response->getId());
        self::assertSame('MyBrandTheme', $response->getName());
        self::assertSame(ThemeMode::DARK, $response->getMode());
    }

    private function assertCreateThemeArray(array|CreateThemeResponse $response): void
    {
        self::assertSame('THEM_001ABC', $response['id']);
        self::assertSame('MyBrandTheme', $response['name']);
        self::assertSame(ThemeMode::DARK, $response['mode']);
    }

    private function assertThemeWithAssetDetailsResponse(ThemeWithAssetDetails $response): void
    {
        self::assertInstanceOf(ThemeWithAssetDetails::class, $response);
        self::assertSame('THEM_001ABC', $response->getId());
        self::assertSame('MyBrandTheme', $response->getName());
        self::assertSame(ThemeMode::DARK, $response->getMode());
        $assets = $response->getAssets();
        self::assertCount(2, $assets);
        $asset = $assets[0];
        self::assertInstanceOf(ThemeAsset::class, $asset);
        self::assertSame('homeScreen', $asset->getType());
        self::assertSame('AMS1', $asset->getModel());
        self::assertSame(
            'https://cdn.adyen.com/external/TestCompany/themeAssets/abc123.png?token=****************',
            $asset->getUrl()
        );
        $asset2 = $assets[1];
        self::assertInstanceOf(ThemeAsset::class, $asset2);
        self::assertSame('logo', $asset2->getType());
        self::assertSame('All', $asset2->getModel());
        self::assertSame(
            'https://cdn.adyen.com/external/default/themeAssets/defaultAdyenLogo.svg?token=****************',
            $asset2->getUrl()
        );
    }

    private function assertThemeWithAssetDetailsArray(array|ThemeWithAssetDetails $response): void
    {
        self::assertSame('THEM_001ABC', $response['id']);
        self::assertSame('MyBrandTheme', $response['name']);
        self::assertSame(ThemeMode::DARK, $response['mode']);
        $assets = $response['assets'];
        self::assertCount(2, $assets);
        $asset = $assets[0];
        self::assertSame('homeScreen', $asset['type']);
        self::assertSame('AMS1', $asset['model']);
        self::assertSame(
            'https://cdn.adyen.com/external/TestCompany/themeAssets/abc123.png?token=****************',
            $asset['url']
        );
        $asset2 = $assets[1];
        self::assertSame('logo', $asset2['type']);
        self::assertSame('All', $asset2['model']);
        self::assertSame(
            'https://cdn.adyen.com/external/default/themeAssets/defaultAdyenLogo.svg?token=****************',
            $asset2['url']
        );
    }

    private function assertListThemesResponse(ListThemesResponse $response): void
    {
        self::assertInstanceOf(ListThemesResponse::class, $response);
        $data = $response->getData();
        self::assertCount(2, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(ThemeSummary::class, $dataItem);
        self::assertSame('THEM_001ABC', $dataItem->getId());
        self::assertSame('BrandDark', $dataItem->getName());
        self::assertSame(ThemeMode::DARK, $dataItem->getMode());
        $dataItem2 = $data[1];
        self::assertInstanceOf(ThemeSummary::class, $dataItem2);
        self::assertSame('THEM_002DEF', $dataItem2->getId());
        self::assertSame('BrandLight', $dataItem2->getName());
        self::assertSame(ThemeMode::LIGHT, $dataItem2->getMode());
        self::assertSame(false, $response->getHasNextPage());
    }

    private function assertListThemesArray(array|ListThemesResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(2, $data);
        $dataItem = $data[0];
        self::assertSame('THEM_001ABC', $dataItem['id']);
        self::assertSame('BrandDark', $dataItem['name']);
        self::assertSame(ThemeMode::DARK, $dataItem['mode']);
        $dataItem2 = $data[1];
        self::assertSame('THEM_002DEF', $dataItem2['id']);
        self::assertSame('BrandLight', $dataItem2['name']);
        self::assertSame(ThemeMode::LIGHT, $dataItem2['mode']);
        self::assertSame(false, $response['hasNextPage']);
    }

    private function assertUpdateThemeResponse(UpdateThemeResponse $response): void
    {
        self::assertInstanceOf(UpdateThemeResponse::class, $response);
        self::assertSame('THEM_001ABC', $response->getId());
        self::assertSame('ThemeLive', $response->getName());
        self::assertSame(ThemeMode::LIGHT, $response->getMode());
    }

    private function assertUpdateThemeArray(array|UpdateThemeResponse $response): void
    {
        self::assertSame('THEM_001ABC', $response['id']);
        self::assertSame('ThemeLive', $response['name']);
        self::assertSame(ThemeMode::LIGHT, $response['mode']);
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
