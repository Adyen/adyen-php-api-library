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
use Adyen\Service\Management\TerminalThemesCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;
use SplFileObject;

class TerminalThemesCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->addTerminalThemeAssetForCompany(
            'COMPANY_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->addTerminalThemeAssetForCompany(
            'COMPANY_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->addTerminalThemeAssetForCompany(
            'COMPANY_01',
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
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->addTerminalThemeAssetForCompany(
            'COMPANY_01',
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
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->addTerminalThemeAssetForCompanyWithHttpInfo(
            'COMPANY_01',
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
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->addTerminalThemeAssetForCompanyAsync(
            'COMPANY_01',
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
     * @dataProvider successAddTerminalThemeAssetForCompanyProvider
     */
    public function testAddTerminalThemeAssetForCompanyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->addTerminalThemeAssetForCompanyAsyncWithHttpInfo(
            'COMPANY_01',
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

    public function testAddTerminalThemeAssetForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->addTerminalThemeAssetForCompany(
                'COMPANY_01',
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

    public function testAddTerminalThemeAssetForCompanyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->addTerminalThemeAssetForCompanyAsync(
                'COMPANY_01',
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

    public static function successAddTerminalThemeAssetForCompanyProvider(): array
    {
        return [
            ['tests/Resources/Management/add-terminal-theme-asset-for-company-success.json', 201],
        ];
    }

    public function testApplyTerminalThemeForCompanySendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->applyTerminalThemeForCompany('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForCompanySendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->applyTerminalThemeForCompany('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/id/apply',
            (string) $request->getUri()
        );
    }

    public function testApplyTerminalThemeForCompanySuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->applyTerminalThemeForCompanyWithHttpInfo(
            'COMPANY_01',
            'id'
        );

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testApplyTerminalThemeForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->applyTerminalThemeForCompany('COMPANY_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->createTerminalThemeForCompany(
            'COMPANY_01',
            new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->createTerminalThemeForCompany(
            'COMPANY_01',
            new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $request = (new CreateThemeRequest())
            ->setName('MyBrandTheme')
            ->setMode(ThemeMode::DARK);

        $response = $service->createTerminalThemeForCompany('COMPANY_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTerminalThemeForCompanyRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateThemeResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanySuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->createTerminalThemeForCompanyRequestData();
        $response = $service->createTerminalThemeForCompany('COMPANY_01', new CreateThemeRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTerminalThemeForCompanyRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateThemeArray($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->createTerminalThemeForCompany(
            'COMPANY_01',
            new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCreateThemeArray($resultArray);
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createTerminalThemeForCompanyWithHttpInfo(
            'COMPANY_01',
            new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateThemeResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTerminalThemeForCompanyAsync(
            'COMPANY_01',
            new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCreateThemeResponse($response);
    }

    /**
     * @dataProvider successCreateTerminalThemeForCompanyProvider
     */
    public function testCreateTerminalThemeForCompanyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->createTerminalThemeForCompanyAsyncWithHttpInfo(
            'COMPANY_01',
            new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateThemeResponse($response);
    }

    public function testCreateTerminalThemeForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTerminalThemeForCompany(
                'COMPANY_01',
                new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateTerminalThemeForCompanyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->createTerminalThemeForCompanyAsync(
                'COMPANY_01',
                new CreateThemeRequest($this->createTerminalThemeForCompanyRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateTerminalThemeForCompanyProvider(): array
    {
        return [
            ['tests/Resources/Management/create-terminal-theme-for-company-success.json', 201],
        ];
    }

    private function createTerminalThemeForCompanyRequestData(): array
    {
        return [
            'name' => 'MyBrandTheme',
            'mode' => 'dark',
        ];
    }

    public function testDeleteTerminalThemeAssetForCompanySendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->deleteTerminalThemeAssetForCompany('COMPANY_01', 'id', 'logo', 'All');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeAssetForCompanySendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteTerminalThemeAssetForCompany('COMPANY_01', 'id', 'logo', 'All');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/id/assets?type=logo&model=All',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeAssetForCompanySuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteTerminalThemeAssetForCompanyWithHttpInfo(
            'COMPANY_01',
            'id',
            'logo',
            'All'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteTerminalThemeAssetForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteTerminalThemeAssetForCompany('COMPANY_01', 'id', 'logo', 'All');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteTerminalThemeForCompanySendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->deleteTerminalThemeForCompany('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeForCompanySendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->deleteTerminalThemeForCompany('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteTerminalThemeForCompanySuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteTerminalThemeForCompanyWithHttpInfo(
            'COMPANY_01',
            'id'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteTerminalThemeForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->deleteTerminalThemeForCompany('COMPANY_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->editTerminalThemeAssetForCompany(
            'COMPANY_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/terminalThemes/id/assets/replace'
                . '?type=logo'
                . '&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->editTerminalThemeAssetForCompany(
            'COMPANY_01',
            'id',
            new SplFileObject('tests/Resources/Management/terminal-theme-logo.png'),
            'logo',
            'All'
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/terminalThemes/id/assets/replace'
                . '?type=logo'
                . '&model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->editTerminalThemeAssetForCompany(
            'COMPANY_01',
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
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->editTerminalThemeAssetForCompany(
            'COMPANY_01',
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
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->editTerminalThemeAssetForCompanyWithHttpInfo(
            'COMPANY_01',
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
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanyAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->editTerminalThemeAssetForCompanyAsync(
            'COMPANY_01',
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
     * @dataProvider successEditTerminalThemeAssetForCompanyProvider
     */
    public function testEditTerminalThemeAssetForCompanyAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->editTerminalThemeAssetForCompanyAsyncWithHttpInfo(
            'COMPANY_01',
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

    public function testEditTerminalThemeAssetForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->editTerminalThemeAssetForCompany(
                'COMPANY_01',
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

    public function testEditTerminalThemeAssetForCompanyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->editTerminalThemeAssetForCompanyAsync(
                'COMPANY_01',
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

    public static function successEditTerminalThemeAssetForCompanyProvider(): array
    {
        return [
            ['tests/Resources/Management/add-terminal-theme-asset-for-company-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForCompanyProvider
     */
    public function testGetTerminalThemeByIdForCompanySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->getTerminalThemeByIdForCompany('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForCompanyProvider
     */
    public function testGetTerminalThemeByIdForCompanySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalThemeByIdForCompany('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForCompanyProvider
     */
    public function testGetTerminalThemeByIdForCompanySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalThemeByIdForCompany('COMPANY_01', 'id');
        $this->assertThemeWithAssetDetailsResponse($response);
        $this->assertThemeWithAssetDetailsArray($response);
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForCompanyProvider
     */
    public function testGetTerminalThemeByIdForCompanySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalThemeByIdForCompany('COMPANY_01', 'id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertThemeWithAssetDetailsArray($resultArray);
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForCompanyProvider
     */
    public function testGetTerminalThemeByIdForCompanySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalThemeByIdForCompanyWithHttpInfo(
            'COMPANY_01',
            'id'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThemeWithAssetDetailsResponse($response);
    }

    /**
     * @dataProvider successGetTerminalThemeByIdForCompanyProvider
     */
    public function testGetTerminalThemeByIdForCompanyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalThemeByIdForCompanyAsync('COMPANY_01', 'id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertThemeWithAssetDetailsResponse($response);
    }

    public function testGetTerminalThemeByIdForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalThemeByIdForCompany('COMPANY_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalThemeByIdForCompanyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalThemeByIdForCompanyAsync('COMPANY_01', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTerminalThemeByIdForCompanyProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-theme-by-id-for-company-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListTerminalThemesForCompanyProvider
     */
    public function testListTerminalThemesForCompanySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->listTerminalThemesForCompany('COMPANY_01', 10, 1, 'Summer & fall');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/terminalThemes'
                . '?pageSize=10'
                . '&page=1'
                . '&search=Summer%20%26%20fall',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalThemesForCompanyProvider
     */
    public function testListTerminalThemesForCompanySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listTerminalThemesForCompany('COMPANY_01', 10, 1, 'Summer & fall');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/terminalThemes'
                . '?pageSize=10'
                . '&page=1'
                . '&search=Summer%20%26%20fall',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListTerminalThemesForCompanyProvider
     */
    public function testListTerminalThemesForCompanySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalThemesForCompany('COMPANY_01', 10, 1, 'Summer & fall');
        $this->assertListThemesResponse($response);
        $this->assertListThemesArray($response);
    }

    /**
     * @dataProvider successListTerminalThemesForCompanyProvider
     */
    public function testListTerminalThemesForCompanySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listTerminalThemesForCompany('COMPANY_01', 10, 1, 'Summer & fall');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListThemesArray($resultArray);
    }

    /**
     * @dataProvider successListTerminalThemesForCompanyProvider
     */
    public function testListTerminalThemesForCompanySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listTerminalThemesForCompanyWithHttpInfo(
            'COMPANY_01',
            10,
            1,
            'Summer & fall'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListThemesResponse($response);
    }

    /**
     * @dataProvider successListTerminalThemesForCompanyProvider
     */
    public function testListTerminalThemesForCompanyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listTerminalThemesForCompanyAsync('COMPANY_01', 10, 1, 'Summer & fall');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListThemesResponse($response);
    }

    public function testListTerminalThemesForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalThemesForCompany('COMPANY_01', 10, 1, 'Summer & fall');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListTerminalThemesForCompanyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listTerminalThemesForCompanyAsync('COMPANY_01', 10, 1, 'Summer & fall')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListTerminalThemesForCompanyProvider(): array
    {
        return [
            ['tests/Resources/Management/list-terminal-themes-for-company-success.json', 200],
        ];
    }

    public function testUnapplyTerminalThemeForCompanySendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->unapplyTerminalThemeForCompany('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForCompanySendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->unapplyTerminalThemeForCompany('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/unapply',
            (string) $request->getUri()
        );
    }

    public function testUnapplyTerminalThemeForCompanySuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 200);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->unapplyTerminalThemeForCompanyWithHttpInfo('COMPANY_01');

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUnapplyTerminalThemeForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->unapplyTerminalThemeForCompany('COMPANY_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $service->updateTerminalThemeForCompany(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->updateTerminalThemeForCompany(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/terminalThemes/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $request = (new ThemeUpdateRequest())
            ->setName('ThemeLive')
            ->setMode(ThemeUpdateRequest::MODE_LIGHT);

        $response = $service->updateTerminalThemeForCompany('COMPANY_01', 'id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalThemeForCompanyRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateThemeResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanySuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->updateTerminalThemeForCompanyRequestData();
        $response = $service->updateTerminalThemeForCompany(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalThemeForCompanyRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateThemeArray($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->updateTerminalThemeForCompany(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUpdateThemeArray($resultArray);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTerminalThemeForCompanyWithHttpInfo(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateThemeResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalThemeForCompanyAsync(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUpdateThemeResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalThemeForCompanyProvider
     */
    public function testUpdateTerminalThemeForCompanyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalThemeForCompanyAsyncWithHttpInfo(
            'COMPANY_01',
            'id',
            new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateThemeResponse($response);
    }

    public function testUpdateTerminalThemeForCompanyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalThemeForCompany(
                'COMPANY_01',
                'id',
                new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateTerminalThemeForCompanyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalThemesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalThemeForCompanyAsync(
                'COMPANY_01',
                'id',
                new ThemeUpdateRequest($this->updateTerminalThemeForCompanyRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateTerminalThemeForCompanyProvider(): array
    {
        return [
            ['tests/Resources/Management/update-terminal-theme-for-company-success.json', 200],
        ];
    }

    private function updateTerminalThemeForCompanyRequestData(): array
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
