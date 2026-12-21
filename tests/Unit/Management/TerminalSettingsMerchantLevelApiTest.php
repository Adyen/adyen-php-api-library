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
use Adyen\Service\Management\TerminalSettingsMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TerminalSettingsMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getTerminalLogo('MERCHANT_01', 'All');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalLogos?model=All',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalLogo('MERCHANT_01', 'All');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalLogos?model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalLogo('MERCHANT_01', 'All');
        $this->assertLogoResponse($response);
        $this->assertLogoArray($response);
    }

    /**
     * @dataProvider successGetTerminalLogoProvider
     */
    public function testGetTerminalLogoSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalLogo('MERCHANT_01', 'All');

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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalLogoWithHttpInfo('MERCHANT_01', 'All');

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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalLogoAsync('MERCHANT_01', 'All');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertLogoResponse($response);
    }

    public function testGetTerminalLogoOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalLogo('MERCHANT_01', 'All');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalLogoAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalLogoAsync('MERCHANT_01', 'All')->wait();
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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->getTerminalSettings('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalSettings',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getTerminalSettings('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalSettings('MERCHANT_01');
        $this->assertTerminalSettingsResponse($response);
        $this->assertTerminalSettingsArray($response);
    }

    /**
     * @dataProvider successGetTerminalSettingsProvider
     */
    public function testGetTerminalSettingsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getTerminalSettings('MERCHANT_01');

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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTerminalSettingsWithHttpInfo('MERCHANT_01');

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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getTerminalSettingsAsync('MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTerminalSettingsResponse($response);
    }

    public function testGetTerminalSettingsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalSettings('MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTerminalSettingsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getTerminalSettingsAsync('MERCHANT_01')->wait();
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
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateTerminalLogo('MERCHANT_01', new Logo($this->updateTerminalLogoRequestData()), 'All');

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalLogos?model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateTerminalLogo('MERCHANT_01', new Logo($this->updateTerminalLogoRequestData()), 'All');

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalLogos?model=All',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new Logo())
            ->setData('data value');

        $response = $service->updateTerminalLogo('MERCHANT_01', $request, 'All');

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalLogoRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertLogoResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateTerminalLogoRequestData();
        $response = $service->updateTerminalLogo('MERCHANT_01', new Logo($params), 'All');

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTerminalLogoRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertLogoArray($response);
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateTerminalLogo(
            'MERCHANT_01',
            new Logo($this->updateTerminalLogoRequestData()),
            'All'
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertLogoArray($resultArray);
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTerminalLogoWithHttpInfo(
            'MERCHANT_01',
            new Logo($this->updateTerminalLogoRequestData()),
            'All'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertLogoResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalLogoAsync(
            'MERCHANT_01',
            new Logo($this->updateTerminalLogoRequestData()),
            'All'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertLogoResponse($response);
    }

    /**
     * @dataProvider successUpdateTerminalLogoProvider
     */
    public function testUpdateTerminalLogoAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalLogoAsyncWithHttpInfo(
            'MERCHANT_01',
            new Logo($this->updateTerminalLogoRequestData()),
            'All'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertLogoResponse($response);
    }

    public function testUpdateTerminalLogoOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalLogo('MERCHANT_01', new Logo($this->updateTerminalLogoRequestData()), 'All');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateTerminalLogoAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalLogoAsync(
                'MERCHANT_01',
                new Logo($this->updateTerminalLogoRequestData()),
                'All'
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateTerminalLogoProvider(): array
    {
        return [
            ['tests/Resources/Management/get-terminal-logo-success.json', 200],
        ];
    }

    private function updateTerminalLogoRequestData(): array
    {
        return [
            'data' => 'data value',
        ];
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateTerminalSettings(
            'MERCHANT_01',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/terminalSettings',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateTerminalSettings(
            'MERCHANT_01',
            new TerminalSettings($this->updateTerminalSettingsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/terminalSettings',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTerminalSettingsProvider
     */
    public function testUpdateTerminalSettingsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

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

        $response = $service->updateTerminalSettings('MERCHANT_01', $request);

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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateTerminalSettingsRequestData();
        $response = $service->updateTerminalSettings('MERCHANT_01', new TerminalSettings($params));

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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateTerminalSettings(
            'MERCHANT_01',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTerminalSettingsWithHttpInfo(
            'MERCHANT_01',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalSettingsAsync(
            'MERCHANT_01',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateTerminalSettingsAsyncWithHttpInfo(
            'MERCHANT_01',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalSettings(
                'MERCHANT_01',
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
        $service = new TerminalSettingsMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateTerminalSettingsAsync(
                'MERCHANT_01',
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

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }
}
