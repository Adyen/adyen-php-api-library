<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\Accessibility;
use Adyen\Model\Management\CardholderReceipt;
use Adyen\Model\Management\Connectivity;
use Adyen\Model\Management\Dcc;
use Adyen\Model\Management\EventUrl;
use Adyen\Model\Management\Gratuity;
use Adyen\Model\Management\Hardware;
use Adyen\Model\Management\HomeScreenSettings;
use Adyen\Model\Management\Logo;
use Adyen\Model\Management\TerminalSettings;
use Adyen\Model\Management\Url;
use Adyen\Model\Management\Volume;
use Adyen\Service\Management\TerminalSettingsTerminalLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TerminalSettingsTerminalLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $service->getTerminalLogo('S1F2-123456789');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/S1F2-123456789/terminalLogos',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalLogo('S1F2-123456789');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/S1F2-123456789/terminalLogos',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalLogo('S1F2-123456789');
        $this->assertLogoResponse($response);
        $this->assertLogoArray($response);
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalLogo('S1F2-123456789');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertLogoArray($resultArray);
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalLogoWithHttpInfo('S1F2-123456789');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertLogoResponse($response);
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalLogoAsync('S1F2-123456789');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertLogoResponse($response);
    }

    public function testGetTerminalLogoOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalLogo('S1F2-123456789');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalLogoAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalLogoAsync('S1F2-123456789')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTerminalLogoProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-logo-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $service->getTerminalSettings('S1F2-123456789');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/S1F2-123456789/terminalSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalSettings('S1F2-123456789');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/S1F2-123456789/terminalSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalSettings('S1F2-123456789');
        $this->assertTerminalSettingsResponse($response);
        $this->assertTerminalSettingsArray($response);
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalSettings('S1F2-123456789');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalSettingsArray($resultArray);
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalSettingsWithHttpInfo('S1F2-123456789');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalSettingsResponse($response);
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalSettingsAsync('S1F2-123456789');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalSettingsResponse($response);
    }

    public function testGetTerminalSettingsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalSettings('S1F2-123456789');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalSettingsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalSettingsAsync('S1F2-123456789')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTerminalSettingsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-settings-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $service->updateLogo('terminalId', new Logo($this->updateLogoRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/terminalId/terminalLogos',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->updateLogo('terminalId', new Logo($this->updateLogoRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/terminalId/terminalLogos',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $request = (new Logo())
            ->setData('dGVzdC1sb2dv');

        $response = $service->updateLogo('terminalId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateLogoRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateLogoResponse($response);
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoWithEmptyRequestReturnsInheritedLogo(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->updateLogo('terminalId', new Logo());

        self::assertJsonStringEqualsJsonString('{}', (string) $container[0]['request']->getBody());
        $this->assertUpdateLogoResponse($response);
        self::assertJsonStringEqualsJsonString(
            json_encode(['data' => $response->getData()], JSON_THROW_ON_ERROR),
            json_encode($response->jsonSerialize(), JSON_THROW_ON_ERROR)
        );
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $params = $this->updateLogoRequestData();
        $response = $service->updateLogo('terminalId', new Logo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateLogoRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateLogoArray($response);
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->updateLogo('terminalId', new Logo($this->updateLogoRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUpdateLogoArray($resultArray);
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateLogoWithHttpInfo(
            'terminalId',
            new Logo($this->updateLogoRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateLogoResponse($response);
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateLogoAsync('terminalId', new Logo($this->updateLogoRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUpdateLogoResponse($response);
    }

    /**
     * @dataProvider successUpdateLogoProvider
     */
    public function testUpdateLogoAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateLogoAsyncWithHttpInfo(
            'terminalId',
            new Logo($this->updateLogoRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateLogoResponse($response);
    }

    public function testUpdateLogoOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateLogo('terminalId', new Logo($this->updateLogoRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateLogoAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateLogoAsync('terminalId', new Logo($this->updateLogoRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateLogoProvider(): array
    {
        return [
            ['tests/Resources/ModelBasedManagement/terminal-logo.json', 200],
        ];
    }

    private function updateLogoRequestData(): array
    {
        return [
            'data' => 'dGVzdC1sb2dv',
        ];
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $service->updateTerminalSettings(
            'S1F2-123456789',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/terminals/S1F2-123456789/terminalSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createLiveConfiguration(), $client);

        $service->updateTerminalSettings(
            'S1F2-123456789',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/terminals/S1F2-123456789/terminalSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider nullableHardwareRequestProvider
     */
    public function testUpdateTerminalSettingsDistinguishesNullFromOmittedFields(
        TerminalSettings $settings,
        string $expectedJson
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Management/get-terminal-settings-success.json',
            200,
            $container
        );
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $service->updateTerminalSettings('S1F2-123456789', $settings);

        self::assertJsonStringEqualsJsonString($expectedJson, (string) $container[0]['request']->getBody());
    }

    public static function nullableHardwareRequestProvider(): array
    {
        return [
            'explicit null hardware' => [(new TerminalSettings())->setHardware(null), '{"hardware":null}'],
            'omitted hardware' => [new TerminalSettings(), '{}'],
            'explicit null hardware fields' => [
                (new TerminalSettings())->setHardware((new Hardware())->setAccessibility(null)->setVolume(null)),
                '{"hardware":{"accessibility":null,"volume":null}}',
            ],
            'omitted hardware fields' => [(new TerminalSettings())->setHardware(new Hardware()), '{"hardware":{}}'],
        ];
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $cardholderReceipt = (new CardholderReceipt())
            ->setHeaderForAuthorizedReceipt('headerForAuthorizedReceipt value');

        $eventLocalUrl = (new Url())
            ->setEncrypted(true)
            ->setPassword('password value')
            ->setUrl('url value')
            ->setUsername('username value');

        $eventPublicUrl = (new Url())
            ->setEncrypted(true)
            ->setPassword('password value')
            ->setUrl('url value')
            ->setUsername('username value');

        $terminalIPAddressURL = (new EventUrl())
            ->setEventLocalUrls([$eventLocalUrl])
            ->setEventPublicUrls([$eventPublicUrl]);

        $connectivity = (new Connectivity())
            ->setSim2Apn('example.apn')
            ->setSimcardStatus(Connectivity::SIMCARD_STATUS_ACTIVATED)
            ->setTerminalIPAddressURL($terminalIPAddressURL);

        $dcc = (new Dcc())
            ->setEnableDcc(true);

        $gratuity = (new Gratuity())
            ->setAllowCustomAmount(true)
            ->setCurrency('EUR')
            ->setPredefinedTipEntries(['VALUE_01'])
            ->setUsePredefinedTipEntries(true);

        $accessibility = (new Accessibility())
            ->setShowAccessibilityButton(true)
            ->setSupportAccessibility(true);

        $volume = (new Volume())
            ->setContactless(100)
            ->setError(100)
            ->setNormal(100);

        $hardware = (new Hardware())
            ->setAccessibility($accessibility)
            ->setDisplayMaximumBackLight(100)
            ->setMaintenanceInterval(100)
            ->setResetTotalsHour(100)
            ->setRestartHour(100)
            ->setVolume($volume);

        $homeScreen = (new HomeScreenSettings())
            ->setHideNavigationBar(true)
            ->setShowPaymentsMenu(true)
            ->setShowSettingsMenu(true);

        $request = (new TerminalSettings())
            ->setCardholderReceipt($cardholderReceipt)
            ->setConnectivity($connectivity)
            ->setDcc($dcc)
            ->setGratuities([$gratuity])
            ->setHardware($hardware)
            ->setHomeScreen($homeScreen);

        $response = $service->updateTerminalSettings('S1F2-123456789', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalSettingsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTerminalSettingsResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $params = $this->updateTerminalSettingsRequestData();
        $response = $service->updateTerminalSettings('S1F2-123456789', new TerminalSettings($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalSettingsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTerminalSettingsArray($response);
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $response = $service->updateTerminalSettings(
            'S1F2-123456789',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTerminalSettingsArray($resultArray);
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTerminalSettingsWithHttpInfo(
            'S1F2-123456789',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalSettingsResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalSettingsAsync(
            'S1F2-123456789',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalSettingsResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalSettingsAsyncWithHttpInfo(
            'S1F2-123456789',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTerminalSettingsResponse($response);
    }

    public function testUpdateTerminalSettingsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalSettings(
                'S1F2-123456789',
                new TerminalSettings($this->updateTerminalSettingsRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateTerminalSettingsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsTerminalLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalSettingsAsync(
                'S1F2-123456789',
                new TerminalSettings($this->updateTerminalSettingsRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateTerminalSettingsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-settings-success.json', 200],
        ];
    }

    private function updateTerminalSettingsRequestData(): array
    {
        return [
            'cardholderReceipt' => [
                'headerForAuthorizedReceipt' => 'headerForAuthorizedReceipt value',
            ],
            'connectivity' => [
                'sim2Apn' => 'example.apn',
                'simcardStatus' => 'ACTIVATED',
                'terminalIPAddressURL' => [
                    'eventLocalUrls' => [
                        [
                            'encrypted' => true,
                            'password' => 'password value',
                            'url' => 'url value',
                            'username' => 'username value',
                        ],
                    ],
                    'eventPublicUrls' => [
                        [
                            'encrypted' => true,
                            'password' => 'password value',
                            'url' => 'url value',
                            'username' => 'username value',
                        ],
                    ],
                ],
            ],
            'dcc' => [
                'enableDcc' => true,
            ],
            'gratuities' => [
                [
                    'allowCustomAmount' => true,
                    'currency' => 'EUR',
                    'predefinedTipEntries' => [
                        'VALUE_01',
                    ],
                    'usePredefinedTipEntries' => true,
                ],
            ],
            'hardware' => [
                'accessibility' => [
                    'showAccessibilityButton' => true,
                    'supportAccessibility' => true,
                ],
                'displayMaximumBackLight' => 100,
                'maintenanceInterval' => 100,
                'resetTotalsHour' => 100,
                'restartHour' => 100,
                'volume' => [
                    'contactless' => 100,
                    'error' => 100,
                    'normal' => 100,
                ],
            ],
            'homeScreen' => [
                'hideNavigationBar' => true,
                'showPaymentsMenu' => true,
                'showSettingsMenu' => true,
            ],
        ];
    }

    private function assertLogoResponse(Logo $response): void
    {
        self::assertInstanceOf(Logo::class, $response);
        self::assertSame('data value', $response->getData());
    }

    private function assertLogoArray(array|Logo $response): void
    {
        self::assertSame('data value', $response['data']);
    }

    private function assertTerminalSettingsResponse(TerminalSettings $response): void
    {
        self::assertInstanceOf(TerminalSettings::class, $response);
        $cardholderReceipt = $response->getCardholderReceipt();
        self::assertInstanceOf(CardholderReceipt::class, $cardholderReceipt);
        self::assertSame('headerForAuthorizedReceipt value', $cardholderReceipt->getHeaderForAuthorizedReceipt());
        $connectivity = $response->getConnectivity();
        self::assertInstanceOf(Connectivity::class, $connectivity);
        self::assertSame('example.apn', $connectivity->getSim2Apn());
        self::assertSame(Connectivity::SIMCARD_STATUS_ACTIVATED, $connectivity->getSimcardStatus());
        $terminalIPAddressURL = $connectivity->getTerminalIPAddressURL();
        self::assertInstanceOf(EventUrl::class, $terminalIPAddressURL);
        $eventLocalUrls = $terminalIPAddressURL->getEventLocalUrls();
        self::assertCount(1, $eventLocalUrls);
        $eventLocalUrl = $eventLocalUrls[0];
        self::assertInstanceOf(Url::class, $eventLocalUrl);
        self::assertSame(true, $eventLocalUrl->getEncrypted());
        self::assertSame('password value', $eventLocalUrl->getPassword());
        self::assertSame('url value', $eventLocalUrl->getUrl());
        self::assertSame('username value', $eventLocalUrl->getUsername());
        $eventPublicUrls = $terminalIPAddressURL->getEventPublicUrls();
        self::assertCount(1, $eventPublicUrls);
        $eventPublicUrl = $eventPublicUrls[0];
        self::assertInstanceOf(Url::class, $eventPublicUrl);
        self::assertSame(true, $eventPublicUrl->getEncrypted());
        self::assertSame('password value', $eventPublicUrl->getPassword());
        self::assertSame('url value', $eventPublicUrl->getUrl());
        self::assertSame('username value', $eventPublicUrl->getUsername());
        $dcc = $response->getDcc();
        self::assertInstanceOf(Dcc::class, $dcc);
        self::assertSame(true, $dcc->getEnableDcc());
        $gratuities = $response->getGratuities();
        self::assertCount(1, $gratuities);
        $gratuity = $gratuities[0];
        self::assertInstanceOf(Gratuity::class, $gratuity);
        self::assertSame(true, $gratuity->getAllowCustomAmount());
        self::assertSame('EUR', $gratuity->getCurrency());
        $predefinedTipEntries = $gratuity->getPredefinedTipEntries();
        self::assertCount(1, $predefinedTipEntries);
        self::assertSame('VALUE_01', $predefinedTipEntries[0]);
        self::assertSame(true, $gratuity->getUsePredefinedTipEntries());
        $hardware = $response->getHardware();
        self::assertInstanceOf(Hardware::class, $hardware);
        $accessibility = $hardware->getAccessibility();
        self::assertInstanceOf(Accessibility::class, $accessibility);
        self::assertSame(true, $accessibility->getShowAccessibilityButton());
        self::assertSame(true, $accessibility->getSupportAccessibility());
        self::assertSame(100, $hardware->getDisplayMaximumBackLight());
        self::assertSame(100, $hardware->getMaintenanceInterval());
        self::assertSame(100, $hardware->getResetTotalsHour());
        self::assertSame(100, $hardware->getRestartHour());
        $volume = $hardware->getVolume();
        self::assertInstanceOf(Volume::class, $volume);
        self::assertSame(100, $volume->getContactless());
        self::assertSame(100, $volume->getError());
        self::assertSame(100, $volume->getNormal());
        $homeScreen = $response->getHomeScreen();
        self::assertInstanceOf(HomeScreenSettings::class, $homeScreen);
        self::assertSame(true, $homeScreen->getHideNavigationBar());
        self::assertSame(true, $homeScreen->getShowPaymentsMenu());
        self::assertSame(true, $homeScreen->getShowSettingsMenu());
    }

    private function assertTerminalSettingsArray(array|TerminalSettings $response): void
    {
        $cardholderReceipt = $response['cardholderReceipt'];
        self::assertSame('headerForAuthorizedReceipt value', $cardholderReceipt['headerForAuthorizedReceipt']);
        $connectivity = $response['connectivity'];
        self::assertSame('example.apn', $connectivity['sim2Apn']);
        self::assertSame(Connectivity::SIMCARD_STATUS_ACTIVATED, $connectivity['simcardStatus']);
        $terminalIPAddressURL = $connectivity['terminalIPAddressURL'];
        $eventLocalUrls = $terminalIPAddressURL['eventLocalUrls'];
        self::assertCount(1, $eventLocalUrls);
        $eventLocalUrl = $eventLocalUrls[0];
        self::assertSame(true, $eventLocalUrl['encrypted']);
        self::assertSame('password value', $eventLocalUrl['password']);
        self::assertSame('url value', $eventLocalUrl['url']);
        self::assertSame('username value', $eventLocalUrl['username']);
        $eventPublicUrls = $terminalIPAddressURL['eventPublicUrls'];
        self::assertCount(1, $eventPublicUrls);
        $eventPublicUrl = $eventPublicUrls[0];
        self::assertSame(true, $eventPublicUrl['encrypted']);
        self::assertSame('password value', $eventPublicUrl['password']);
        self::assertSame('url value', $eventPublicUrl['url']);
        self::assertSame('username value', $eventPublicUrl['username']);
        $dcc = $response['dcc'];
        self::assertSame(true, $dcc['enableDcc']);
        $gratuities = $response['gratuities'];
        self::assertCount(1, $gratuities);
        $gratuity = $gratuities[0];
        self::assertSame(true, $gratuity['allowCustomAmount']);
        self::assertSame('EUR', $gratuity['currency']);
        $predefinedTipEntries = $gratuity['predefinedTipEntries'];
        self::assertCount(1, $predefinedTipEntries);
        self::assertSame('VALUE_01', $predefinedTipEntries[0]);
        self::assertSame(true, $gratuity['usePredefinedTipEntries']);
        $hardware = $response['hardware'];
        $accessibility = $hardware['accessibility'];
        self::assertSame(true, $accessibility['showAccessibilityButton']);
        self::assertSame(true, $accessibility['supportAccessibility']);
        self::assertSame(100, $hardware['displayMaximumBackLight']);
        self::assertSame(100, $hardware['maintenanceInterval']);
        self::assertSame(100, $hardware['resetTotalsHour']);
        self::assertSame(100, $hardware['restartHour']);
        $volume = $hardware['volume'];
        self::assertSame(100, $volume['contactless']);
        self::assertSame(100, $volume['error']);
        self::assertSame(100, $volume['normal']);
        $homeScreen = $response['homeScreen'];
        self::assertSame(true, $homeScreen['hideNavigationBar']);
        self::assertSame(true, $homeScreen['showPaymentsMenu']);
        self::assertSame(true, $homeScreen['showSettingsMenu']);
    }

    private function assertUpdateLogoResponse(Logo $response): void
    {
        self::assertInstanceOf(Logo::class, $response);
        self::assertSame('LOGO_INHERITED_FROM_HIGHER_LEVEL_BASE-64_ENCODED_STRING', $response->getData());
    }

    private function assertUpdateLogoArray(array|Logo $response): void
    {
        self::assertSame('LOGO_INHERITED_FROM_HIGHER_LEVEL_BASE-64_ENCODED_STRING', $response['data']);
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
