<?php

namespace Adyen\Tests\Unit;

use Adyen\Client;
use Adyen\Configuration;
use Adyen\Environment;
use Adyen\Tests\TestCase;

class ConfigurationTest extends TestCase
{
    public function testLibraryIdentityMatchesClient(): void
    {
        $configuration = new Configuration();

        self::assertSame(Client::LIB_NAME, Configuration::LIB_NAME);
        self::assertSame(Client::LIB_VERSION, Configuration::LIB_VERSION);
        self::assertSame(Client::LIB_NAME, $configuration->getLibraryName());
        self::assertSame(Client::LIB_VERSION, $configuration->getLibraryVersion());
        self::assertSame(Client::LIB_NAME . '/' . Client::LIB_VERSION, $configuration->getUserAgent());
    }

    /**
     * @covers \Adyen\Configuration::__construct
     */
    public function testInitialisationWithArray()
    {
        $params = [
            'environment' => 'live',
            'adyenApiKey' => 'my-api-key',
            'applicationName' => 'my-app',
            'username' => 'test-user',
            'password' => 'test-password',
            'debug' => true,
            'timeout' => 12.5,
            'connectionTimeout' => 3.5
        ];
        $configuration = new Configuration($params);
        $this->assertEquals('live', $configuration->getEnvironment());
        $this->assertEquals('my-api-key', $configuration->getAdyenApiKey());
        $this->assertEquals('my-app', $configuration->getApplicationName());
        $this->assertEquals('test-user', $configuration->getUsername());
        $this->assertEquals('test-password', $configuration->getPassword());
        $this->assertTrue($configuration->getDebug());
        $this->assertSame(12.5, $configuration->getTimeout());
        $this->assertSame(3.5, $configuration->getConnectionTimeout());
    }

    /**
     * Both HTTP timeouts default to 60 seconds, matching Java's connection default.
     */
    public function testDefaultTimeouts(): void
    {
        $configuration = new Configuration();

        self::assertSame(60.0, $configuration->getTimeout());
        self::assertSame(60.0, $configuration->getConnectionTimeout());
    }

    /**
     * Timeout setters support fractional seconds and fluent configuration.
     */
    public function testTimeoutSetters(): void
    {
        $configuration = new Configuration();

        self::assertSame($configuration, $configuration->setTimeout(12.5));
        self::assertSame($configuration, $configuration->setConnectionTimeout(3.5));
        self::assertSame(12.5, $configuration->getTimeout());
        self::assertSame(3.5, $configuration->getConnectionTimeout());
    }

    /**
     * Zero is accepted for callers who want Guzzle's zero-timeout behavior.
     */
    public function testTimeoutsAcceptZero(): void
    {
        $configuration = new Configuration();
        $configuration->setTimeout(0)->setConnectionTimeout(0);

        self::assertSame(0.0, $configuration->getTimeout());
        self::assertSame(0.0, $configuration->getConnectionTimeout());
    }

    public function testNegativeTimeoutIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Configuration())->setTimeout(-1);
    }

    public function testNegativeConnectionTimeoutIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Configuration())->setConnectionTimeout(-1);
    }

    public function testNonFiniteTimeoutIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Configuration())->setTimeout(INF);
    }

    public function testNonFiniteConnectionTimeoutIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Configuration())->setConnectionTimeout(NAN);
    }

    /**
     * @covers \Adyen\Configuration::__construct
     */
    public function testInitialisationWithNull()
    {
        $configuration = new Configuration(null);
        $this->assertEquals(sys_get_temp_dir(), $configuration->getTempFolderPath());
    }

    /**
     * @covers \Adyen\Configuration::__construct
     * @covers \Adyen\Configuration::getTempFolderPath
     */
    public function testConstructor()
    {
        $configuration = new Configuration();
        $this->assertEquals(sys_get_temp_dir(), $configuration->getTempFolderPath());
    }

    /**
     * @covers \Adyen\Configuration::setAccessToken
     * @covers \Adyen\Configuration::getAccessToken
     * @covers \Adyen\Configuration::setBooleanFormatForQueryString
     * @covers \Adyen\Configuration::getBooleanFormatForQueryString
     * @covers \Adyen\Configuration::setUsername
     * @covers \Adyen\Configuration::getUsername
     * @covers \Adyen\Configuration::setPassword
     * @covers \Adyen\Configuration::getPassword
     * @covers \Adyen\Configuration::getUserAgent
     * @covers \Adyen\Configuration::setDebug
     * @covers \Adyen\Configuration::getDebug
     * @covers \Adyen\Configuration::setDebugFile
     * @covers \Adyen\Configuration::getDebugFile
     * @covers \Adyen\Configuration::setTempFolderPath
     * @covers \Adyen\Configuration::getTempFolderPath
     * @covers \Adyen\Configuration::setCertFile
     * @covers \Adyen\Configuration::getCertFile
     * @covers \Adyen\Configuration::setKeyFile
     * @covers \Adyen\Configuration::getKeyFile
     * @covers \Adyen\Configuration::setEnvironment
     * @covers \Adyen\Configuration::getEnvironment
     * @covers \Adyen\Configuration::setApplicationName
     * @covers \Adyen\Configuration::getApplicationName
     * @covers \Adyen\Configuration::setLiveEndpointUrlPrefix
     * @covers \Adyen\Configuration::getLiveEndpointUrlPrefix
     */
    public function testGettersAndSetters()
    {
        $configuration = new Configuration();

        $configuration->setAccessToken('token');
        $this->assertEquals('token', $configuration->getAccessToken());

        $configuration->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);
        $this->assertEquals(Configuration::BOOLEAN_FORMAT_STRING, $configuration->getBooleanFormatForQueryString());

        $configuration->setUsername('user');
        $this->assertEquals('user', $configuration->getUsername());

        $configuration->setPassword('pass');
        $this->assertEquals('pass', $configuration->getPassword());

        $this->assertEquals(
            Configuration::LIB_NAME . '/' . Configuration::LIB_VERSION,
            $configuration->getUserAgent()
        );

        $configuration->setDebug(true);
        $this->assertTrue($configuration->getDebug());

        $configuration->setDebugFile('file');
        $this->assertEquals('file', $configuration->getDebugFile());

        $configuration->setTempFolderPath('temp');
        $this->assertEquals('temp', $configuration->getTempFolderPath());

        $configuration->setCertFile('cert');
        $this->assertEquals('cert', $configuration->getCertFile());

        $configuration->setKeyFile('key');
        $this->assertEquals('key', $configuration->getKeyFile());

        $configuration->setEnvironment(Environment::TEST);
        $this->assertEquals(Environment::TEST, $configuration->getEnvironment());

        $configuration->setApplicationName('app');
        $this->assertEquals('app', $configuration->getApplicationName());
        $this->assertEquals(
            'app ' . Configuration::LIB_NAME . '/' . Configuration::LIB_VERSION,
            $configuration->getUserAgent()
        );

        $configuration->setLiveEndpointUrlPrefix('prefix');
        $this->assertEquals('prefix', $configuration->getLiveEndpointUrlPrefix());
    }

    /**
     * @covers \Adyen\Configuration::setAdyenApiKey
     * @covers \Adyen\Configuration::getAdyenApiKey
     * @covers \Adyen\Configuration::setApiKey
     * @covers \Adyen\Configuration::getApiKey
     */
    public function testApiKey()
    {
        $configuration = new Configuration();

        $configuration->setAdyenApiKey('apikey');
        $this->assertEquals('apikey', $configuration->getAdyenApiKey());
        $this->assertEquals('apikey', $configuration->getApiKey('X-API-Key'));

        $configuration->setApiKey('other', 'value');
        $this->assertEquals('value', $configuration->getApiKey('other'));
        $this->assertNull($configuration->getApiKey('nonexistent'));
    }

    /**
     * @covers \Adyen\Configuration::setApiKeyPrefix
     * @covers \Adyen\Configuration::getApiKeyPrefix
     * @covers \Adyen\Configuration::getApiKeyWithPrefix
     */
    public function testApiKeyPrefix()
    {
        $configuration = new Configuration();

        $configuration->setApiKeyPrefix('X-API-Key', 'Bearer');
        $this->assertEquals('Bearer', $configuration->getApiKeyPrefix('X-API-Key'));

        $configuration->setAdyenApiKey('apikey');
        $this->assertEquals('Bearer apikey', $configuration->getApiKeyWithPrefix('X-API-Key'));

        $configuration->setApiKeyPrefix('X-API-Key', '');
        $this->assertEquals('apikey', $configuration->getApiKeyWithPrefix('X-API-Key'));

        $this->assertNull($configuration->getApiKeyWithPrefix('nonexistent'));
    }

    /**
     * @covers \Adyen\Configuration::getDefaultConfiguration
     * @covers \Adyen\Configuration::setDefaultConfiguration
     */
    public function testDefaultConfiguration()
    {
        $config = new Configuration();
        Configuration::setDefaultConfiguration($config);
        $this->assertSame($config, Configuration::getDefaultConfiguration());
    }

    /**
     * @covers \Adyen\Configuration::toDebugReport
     */
    public function testToDebugReport()
    {
        $report = Configuration::toDebugReport();
        $this->assertStringContainsString('PHP SDK (Adyen) Debug Report:', $report);
        $this->assertStringContainsString('OS:', $report);
        $this->assertStringContainsString('PHP Version:', $report);
    }

    /**
     * @covers \Adyen\Configuration::getHostString
     */
    public function testGetHostString()
    {
        $hostSettings = [
            [
                'url' => 'https://{var}.adyen.com/{path}',
                'variables' => [
                    'var' => [
                        'default_value' => 'default',
                        'enum_values' => ['val1', 'val2']
                    ],
                    'path' => [
                        'default_value' => 'v1'
                    ]
                ]
            ]
        ];

        $url = Configuration::getHostString($hostSettings, 0, ['var' => 'val1', 'path' => 'v2']);
        $this->assertEquals('https://val1.adyen.com/v2', $url);

        $url = Configuration::getHostString($hostSettings, 0, []);
        $this->assertEquals('https://default.adyen.com/v1', $url);
    }

    /**
     * @covers \Adyen\Configuration::getHostString
     */
    public function testGetHostStringInvalidEnum()
    {
        $hostSettings = [
            [
                'url' => 'https://{var}.adyen.com',
                'variables' => [
                    'var' => [
                        'default_value' => 'default',
                        'enum_values' => ['val1', 'val2']
                    ]
                ]
            ]
        ];

        $this->expectException(\InvalidArgumentException::class);
        Configuration::getHostString($hostSettings, 0, ['var' => 'invalid']);
    }

    public function testInvalidEnvironment()
    {
        $this->expectException(\Adyen\Exception\AdyenException::class);
        $this->expectExceptionMessage(
            'This environment does not exist, use test or live'
        );

        (new Configuration())->setEnvironment('staging');
    }

    public function testInvalidEnvironmentInConstructor()
    {
        $this->expectException(\Adyen\Exception\AdyenException::class);
        $this->expectExceptionMessage(
            'This environment does not exist, use test or live'
        );

        new Configuration(['environment' => 'staging']);
    }

    public function testUnsupportedRegionInConstructor()
    {
        $this->expectException(\Adyen\Exception\AdyenException::class);
        $this->expectExceptionMessage('Unsupported region: mars.');

        new Configuration(['region' => 'mars']);
    }

    /**
     * @covers \Adyen\Configuration::setAdyenPaymentSource
     * @covers \Adyen\Configuration::getAdyenPaymentSource
     * @covers \Adyen\Configuration::setExternalPlatform
     * @covers \Adyen\Configuration::getExternalPlatform
     * @covers \Adyen\Configuration::setMerchantApplication
     * @covers \Adyen\Configuration::getMerchantApplication
     */
    public function testApplicationInfoSettings()
    {
        $configuration = new Configuration();

        $this->assertNull($configuration->getAdyenPaymentSource());
        $this->assertNull($configuration->getExternalPlatform());
        $this->assertNull($configuration->getMerchantApplication());

        $configuration->setAdyenPaymentSource('source-test', '1.2.3');
        $this->assertEquals(
            ['name' => 'source-test', 'version' => '1.2.3'],
            $configuration->getAdyenPaymentSource()
        );

        $configuration->setExternalPlatform('platform-test', '2.3.4', 'integrator-test');
        $this->assertEquals(
            ['name' => 'platform-test', 'version' => '2.3.4', 'integrator' => 'integrator-test'],
            $configuration->getExternalPlatform()
        );

        $configuration->setMerchantApplication('merchant-test', '3.4.5');
        $this->assertEquals(
            ['name' => 'merchant-test', 'version' => '3.4.5'],
            $configuration->getMerchantApplication()
        );
    }

    /**
     * @covers \Adyen\Configuration::setExternalPlatform
     */
    public function testExternalPlatformWithoutIntegrator()
    {
        $configuration = new Configuration();
        $configuration->setExternalPlatform('platform-test', '2.3.4');
        $this->assertEquals(
            ['name' => 'platform-test', 'version' => '2.3.4', 'integrator' => ''],
            $configuration->getExternalPlatform()
        );
    }

    /**
     * @covers \Adyen\Configuration::__construct
     * @covers \Adyen\Configuration::setAdyenPaymentSource
     * @covers \Adyen\Configuration::setExternalPlatform
     * @covers \Adyen\Configuration::setMerchantApplication
     */
    public function testInitialisationWithArrayApplicationInfoSettings()
    {
        $configuration = new Configuration([
            'adyenPaymentSource' => ['name' => 'source-test', 'version' => '1.2.3'],
            'externalPlatform' => [
                'name' => 'platform-test',
                'version' => '2.3.4',
                'integrator' => 'integrator-test'
            ],
            'merchantApplication' => ['name' => 'merchant-test', 'version' => '3.4.5']
        ]);

        $this->assertEquals(
            ['name' => 'source-test', 'version' => '1.2.3'],
            $configuration->getAdyenPaymentSource()
        );
        $this->assertEquals(
            ['name' => 'platform-test', 'version' => '2.3.4', 'integrator' => 'integrator-test'],
            $configuration->getExternalPlatform()
        );
        $this->assertEquals(
            ['name' => 'merchant-test', 'version' => '3.4.5'],
            $configuration->getMerchantApplication()
        );
    }

    /**
     * @covers \Adyen\Configuration::__construct
     */
    public function testInitialisationWithEveryOption()
    {
        $configuration = new Configuration([
            'adyenApiKey' => 'adyen-key',
            'apiKey' => ['Other-Key' => 'other-key'],
            'apiKeyPrefix' => ['Other-Key' => 'Bearer'],
            'accessToken' => 'token',
            'booleanFormatForQueryString' => Configuration::BOOLEAN_FORMAT_STRING,
            'username' => 'user',
            'password' => 'pass',
            'timeout' => 12.5,
            'connectionTimeout' => 3.5,
            'debug' => true,
            'debugFile' => '/tmp/adyen-debug.log',
            'tempFolderPath' => '/tmp/adyen',
            'certFile' => '/tmp/cert.pem',
            'keyFile' => '/tmp/key.pem',
            'environment' => Environment::LIVE,
            'applicationName' => 'my-app',
            'liveEndpointUrlPrefix' => 'prefix',
            'region' => \Adyen\Region::AU,
            'adyenPaymentSource' => ['name' => 'source', 'version' => '1'],
            'externalPlatform' => ['name' => 'platform', 'version' => '2', 'integrator' => 'integrator'],
            'merchantApplication' => ['name' => 'merchant', 'version' => '3'],
        ]);

        $this->assertSame('adyen-key', $configuration->getAdyenApiKey());
        $this->assertSame('other-key', $configuration->getApiKey('Other-Key'));
        $this->assertSame('Bearer', $configuration->getApiKeyPrefix('Other-Key'));
        $this->assertSame('token', $configuration->getAccessToken());
        $this->assertSame(Configuration::BOOLEAN_FORMAT_STRING, $configuration->getBooleanFormatForQueryString());
        $this->assertSame('user', $configuration->getUsername());
        $this->assertSame('pass', $configuration->getPassword());
        $this->assertSame(12.5, $configuration->getTimeout());
        $this->assertSame(3.5, $configuration->getConnectionTimeout());
        $this->assertTrue($configuration->getDebug());
        $this->assertSame('/tmp/adyen-debug.log', $configuration->getDebugFile());
        $this->assertSame('/tmp/adyen', $configuration->getTempFolderPath());
        $this->assertSame('/tmp/cert.pem', $configuration->getCertFile());
        $this->assertSame('/tmp/key.pem', $configuration->getKeyFile());
        $this->assertSame(Environment::LIVE, $configuration->getEnvironment());
        $this->assertSame('my-app', $configuration->getApplicationName());
        $this->assertSame('prefix', $configuration->getLiveEndpointUrlPrefix());
        $this->assertSame(\Adyen\Region::AU, $configuration->getRegion());
        $this->assertSame(['name' => 'source', 'version' => '1'], $configuration->getAdyenPaymentSource());
        $this->assertSame(
            ['name' => 'platform', 'version' => '2', 'integrator' => 'integrator'],
            $configuration->getExternalPlatform()
        );
        $this->assertSame(['name' => 'merchant', 'version' => '3'], $configuration->getMerchantApplication());
    }

    /**
     * @covers \Adyen\Configuration::__construct
     */
    public function testApiKeyOptionAsStringSetsAdyenApiKey()
    {
        $configuration = new Configuration(['apiKey' => 'my-api-key']);

        $this->assertSame('my-api-key', $configuration->getAdyenApiKey());
    }

    /**
     * @covers \Adyen\Configuration::__construct
     */
    public function testApiKeyOptionsAsMaps()
    {
        $configuration = new Configuration([
            'apiKey' => ['X-API-Key' => 'adyen-key', 'Other-Key' => 'other-key'],
            'apiKeyPrefix' => ['Other-Key' => 'Bearer'],
        ]);

        $this->assertSame('adyen-key', $configuration->getAdyenApiKey());
        $this->assertSame('other-key', $configuration->getApiKey('Other-Key'));
        $this->assertSame('Bearer other-key', $configuration->getApiKeyWithPrefix('Other-Key'));
        $this->assertSame('adyen-key', $configuration->getApiKeyWithPrefix('X-API-Key'));
    }

    /**
     * @dataProvider malformedApiKeyOptionProvider
     * @covers \Adyen\Configuration::__construct
     */
    public function testMalformedApiKeyOptionIsRejectedWithoutLeakingIt(string $option, $value)
    {
        try {
            new Configuration([$option => $value]);
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringContainsString("The \"$option\" option must be", $e->getMessage());
            $this->assertStringNotContainsString('secret', $e->getMessage());
        }
    }

    public static function malformedApiKeyOptionProvider(): array
    {
        return [
            'apiKey list' => ['apiKey', ['secret']],
            'apiKey integer value' => ['apiKey', ['secret' => 123]],
            'apiKey nested value' => ['apiKey', ['X-API-Key' => ['secret']]],
            'apiKey empty map' => ['apiKey', []],
            'apiKey integer' => ['apiKey', 123],
            'apiKey null' => ['apiKey', null],
            'apiKeyPrefix string' => ['apiKeyPrefix', 'secret'],
            'apiKeyPrefix list' => ['apiKeyPrefix', ['secret']],
            'apiKeyPrefix integer value' => ['apiKeyPrefix', ['secret' => 123]],
            'apiKeyPrefix empty map' => ['apiKeyPrefix', []],
        ];
    }

    /**
     * @dataProvider unknownOptionProvider
     * @covers \Adyen\Configuration::__construct
     */
    public function testUnknownOptionIsRejected(array $params, string $expectedName)
    {
        try {
            new Configuration($params);
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringStartsWith(
                "Unknown configuration option \"$expectedName\". Supported options: adyenApiKey, apiKey,",
                $e->getMessage()
            );
            $this->assertStringNotContainsString('secret', $e->getMessage());
        }
    }

    public static function unknownOptionProvider(): array
    {
        return [
            'typo' => [['adyenApiKy' => 'secret'], 'adyenApiKy'],
            'legacy Config key' => [['x-api-key' => 'secret'], 'x-api-key'],
            'list' => [['secret'], '0'],
        ];
    }

    /**
     * The static default configuration must not be replaceable through an instance constructor.
     *
     * @covers \Adyen\Configuration::__construct
     */
    public function testDefaultConfigurationIsNotAConstructorOption()
    {
        $default = Configuration::getDefaultConfiguration();

        try {
            new Configuration(['defaultConfiguration' => new Configuration()]);
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringStartsWith('Unknown configuration option "defaultConfiguration".', $e->getMessage());
        }

        $this->assertSame($default, Configuration::getDefaultConfiguration());
    }
}
