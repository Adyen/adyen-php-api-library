<?php

namespace Adyen\Tests\Unit\IntegrationSupport;

use Adyen\Tests\Integration\IntegrationTestConfiguration;
use LogicException;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use RuntimeException;
use SebastianBergmann\Exporter\Exporter;

class IntegrationTestConfigurationTest extends TestCase
{
    private const GETTERS = [
        'apiKey' => 'getApiKey',
        'merchantAccount' => 'getMerchantAccount',
        'lemApiKey' => 'getLemApiKey',
        'legalEntityId' => 'getLegalEntityId',
        'pspReference' => 'getPspReference',
    ];

    /** @var string[] */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $this->tempFiles = [];
        parent::tearDown();
    }

    public function testDefaultLocalConfigPathPointsToIntegrationDirectory(): void
    {
        $method = new ReflectionMethod(IntegrationTestConfiguration::class, 'defaultLocalConfigPath');
        $this->assertSame(
            dirname(__DIR__, 3) . '/tests/Integration/resources/test-config.json',
            $method->invoke(null)
        );
    }

    public function testLoadsFromEnvironmentVariableAndTakesPrecedenceOverLocalFile(): void
    {
        $localPath = $this->createTempConfigFile([
            'apiKey' => 'local-secret-key',
            'merchantAccount' => 'LocalMerchant',
        ]);

        $envJson = $this->configurationJson([
            'apiKey' => 'env-secret-key',
            'merchantAccount' => 'EnvMerchant',
            'lemApiKey' => 'env-lem-key',
            'legalEntityId' => 'LE_TEST_123',
            'pspReference' => 'ENV_PSP_REFERENCE',
        ]);

        $config = IntegrationTestConfiguration::load(
            $localPath,
            static function () use ($envJson) {
                return $envJson;
            }
        );

        $this->assertSame('env-secret-key', $config->getApiKey());
        $this->assertSame('EnvMerchant', $config->getMerchantAccount());
        $this->assertSame('env-lem-key', $config->getLemApiKey());
        $this->assertSame('LE_TEST_123', $config->getLegalEntityId());
        $this->assertSame('ENV_PSP_REFERENCE', $config->getPspReference());
        $this->assertStringContainsString(IntegrationTestConfiguration::ENV_VAR, $config->__debugInfo()['source']);
    }

    public function testFallsBackToLocalFileWhenEnvironmentVariableIsAbsentOrBlank(): void
    {
        $localPath = $this->createTempConfigFile([
            'apiKey' => 'local-api-key',
            'merchantAccount' => 'LocalMerchant',
        ]);

        $fromAbsent = IntegrationTestConfiguration::load(
            $localPath,
            static function () {
                return false;
            }
        );
        $this->assertSame('local-api-key', $fromAbsent->getApiKey());
        $this->assertSame('LocalMerchant', $fromAbsent->getMerchantAccount());

        $fromBlank = IntegrationTestConfiguration::load(
            $localPath,
            static function () {
                return "   \t\n  ";
            }
        );
        $this->assertSame('local-api-key', $fromBlank->getApiKey());
        $this->assertSame('LocalMerchant', $fromBlank->getMerchantAccount());
    }

    public function testMalformedEnvironmentJsonFailsWithoutFallingBackToLocalFile(): void
    {
        $localPath = $this->createTempConfigFile([
            'apiKey' => 'local-api-key',
            'merchantAccount' => 'LocalMerchant',
        ]);

        $secretMarker = 'SUPER_SECRET_KEY_VALUE_12345';
        $malformed = '{"apiKey": "' . $secretMarker . '",';

        try {
            IntegrationTestConfiguration::load(
                $localPath,
                static function () use ($malformed) {
                    return $malformed;
                }
            );
            $this->fail('Expected RuntimeException for malformed environment JSON.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('malformed JSON', $exception->getMessage());
            $this->assertStringContainsString(IntegrationTestConfiguration::ENV_VAR, $exception->getMessage());
            $this->assertStringNotContainsString($secretMarker, $exception->getMessage());
        }
    }

    public function testMissingEnvironmentAndMissingFileFailsClearly(): void
    {
        $missingPath = sys_get_temp_dir() . '/adyen-nonexistent-' . bin2hex(random_bytes(8)) . '.json';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(IntegrationTestConfiguration::ENV_VAR);

        IntegrationTestConfiguration::load(
            $missingPath,
            static function () {
                return false;
            }
        );
    }

    public function testMalformedLocalJsonFailsClearly(): void
    {
        $localPath = tempnam(sys_get_temp_dir(), 'adyen-it-bad-');
        $this->assertIsString($localPath);
        $this->tempFiles[] = $localPath;
        file_put_contents($localPath, '{invalid json');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('malformed JSON');

        IntegrationTestConfiguration::load(
            $localPath,
            static function () {
                return false;
            }
        );
    }

    /**
     * @dataProvider nonObjectJsonProvider
     */
    public function testNonObjectJsonIsRejected(string $json): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('must be a JSON object');

        IntegrationTestConfiguration::fromJsonString($json);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public function nonObjectJsonProvider(): array
    {
        return [
            'array list' => ['["a", "b"]'],
            'empty array' => ['[]'],
            'string literal' => ['"hello"'],
            'number literal' => ['42'],
            'boolean literal' => ['true'],
            'null literal' => ['null'],
        ];
    }

    public function testLoadsEveryTypedFieldAndIgnoresUnknownFields(): void
    {
        $values = $this->validValues();
        $config = IntegrationTestConfiguration::fromJsonString($this->configurationJson([
            'futureSdkField' => ['nested' => true],
        ]));
        foreach (self::GETTERS as $field => $getter) {
            $this->assertSame($values[$field], $config->$getter());
        }
    }

    /**
     * @dataProvider invalidFieldProvider
     */
    public function testEachGetterRejectsItsInvalidFieldOnlyWhenRead(string $field, $value, bool $missing): void
    {
        $values = $this->validValues();
        if ($missing) {
            unset($values[$field]);
        } else {
            $values[$field] = $value;
        }

        $config = IntegrationTestConfiguration::fromJsonString(json_encode($values));
        foreach (self::GETTERS as $otherField => $getter) {
            if ($otherField !== $field) {
                $this->assertSame($values[$otherField], $config->$getter());
            }
        }

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage($field);
        $config->{self::GETTERS[$field]}();
    }

    public function invalidFieldProvider(): array
    {
        $cases = [];
        foreach (array_keys(self::GETTERS) as $field) {
            foreach ([null, '   ', 12345, false, ['not', 'a', 'string']] as $index => $value) {
                $cases[$field . '-' . $index] = [$field, $value, false];
            }
            $cases[$field . '-missing'] = [$field, null, true];
        }
        return $cases;
    }
    public function testTrimsEveryTypedField(): void
    {
        $values = $this->validValues();
        $padded = array_map(static fn(string $value): string => "  $value \t", $values);
        $config = IntegrationTestConfiguration::fromJsonString(json_encode($padded));
        foreach (self::GETTERS as $field => $getter) {
            $this->assertSame($values[$field], $config->$getter());
        }
    }

    public function testMissingFieldErrorNamesOnlyThatFieldWithoutValues(): void
    {
        $secret = 'SENSITIVE_API_KEY_9999';
        $config = IntegrationTestConfiguration::fromJsonString($this->configurationJson([
            'apiKey' => $secret,
            'lemApiKey' => 12345,
        ]));

        $this->assertSame($secret, $config->getApiKey());
        try {
            $config->getLemApiKey();
            $this->fail('Expected the invalid lemApiKey to be rejected when read.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('lemApiKey', $exception->getMessage());
            $this->assertStringContainsString(IntegrationTestConfiguration::ENV_VAR, $exception->getMessage());
            $this->assertStringNotContainsString('apiKey must', $exception->getMessage());
            $this->assertStringNotContainsString($secret, $exception->getMessage());
            $this->assertStringNotContainsString('12345', $exception->getMessage());
        }
    }
    public function testValuesAreHiddenFromDumpsExportsAndSerialization(): void
    {
        $secret = 'TOP_SECRET_VALUE_ABC123';
        $config = IntegrationTestConfiguration::fromJsonString($this->configurationJson([
            'apiKey' => $secret,
        ]));

        ob_start();
        var_dump($config);
        $dumps = [
            ob_get_clean(),
            print_r($config, true),
            var_export($config, true),
            json_encode($config),
            (new Exporter())->export($config),
            var_export((array) $config, true),
        ];
        foreach ($dumps as $dump) {
            $this->assertStringNotContainsString($secret, $dump);
        }
        $this->assertSame($secret, $config->getApiKey());

        try {
            $this->assertSame(null, $config);
            $this->fail('Expected the comparison to fail.');
        } catch (ExpectationFailedException $failure) {
            $this->assertStringNotContainsString($secret, $failure->getMessage());
        }

        $this->expectException(LogicException::class);
        serialize($config);
    }

    public function testRejectsLiveEnvironmentAndLiveEndpointPrefix(): void
    {
        try {
            IntegrationTestConfiguration::fromJsonString($this->configurationJson([
                'environment' => 'live',
                'apiKey' => 'key',
            ]));
            $this->fail('Expected LIVE environment to be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('TEST environment', $exception->getMessage());
        }

        try {
            IntegrationTestConfiguration::fromJsonString($this->configurationJson([
                'liveEndpointUrlPrefix' => '1797a841fbb37ca7-AdyenDemo',
                'apiKey' => 'key',
            ]));
            $this->fail('Expected liveEndpointUrlPrefix to be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('liveEndpointUrlPrefix', $exception->getMessage());
        }

        $allowed = IntegrationTestConfiguration::fromJsonString($this->configurationJson([
            'environment' => 'TEST',
            'apiKey' => 'key',
        ]));
        $this->assertSame('key', $allowed->getApiKey());
    }

    public function testIgnoresUnrelatedSharedEndpointFields(): void
    {
        $config = IntegrationTestConfiguration::fromJsonString($this->configurationJson([
            'apiKey' => 'key',
            'webhookEndpoint' => 'https://example.com/hooks',
            'terminalApiEndpoint' => 'https://terminal-api-test.adyen.com',
            'checkoutEndpoint' => 'https://unused.example.com',
            'futureBaseUrl' => ['ignored' => true],
        ]));

        $this->assertSame('key', $config->getApiKey());
    }

    public function testAcceptsNumericKeysAsUnknownFields(): void
    {
        $config = IntegrationTestConfiguration::fromJsonString($this->configurationJson(['0' => 'unused']));
        $this->assertSame('checkout-key', $config->getApiKey());
    }

    public function testEmptyObjectLoadsAndEveryGetterFails(): void
    {
        $config = IntegrationTestConfiguration::fromJsonString('{}');

        foreach (self::GETTERS as $field => $getter) {
            try {
                $config->$getter();
                $this->fail('Expected ' . $getter . ' to fail for an empty configuration.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString($field, $exception->getMessage());
            }
        }
    }
    private function validValues(): array
    {
        return [
            'company' => 'TestCompany',
            'merchantAccount' => 'TestMerchant',
            'balancePlatform' => 'TestBalancePlatform',
            'apiKey' => 'checkout-key',
            'lemApiKey' => 'lem-key',
            'bclApiKey' => 'TestBclApiKey',
            'givingCampaignId' => 'TestGivingCampaignId',
            'legalEntityId' => 'TestLegalEntityId',
            'businessLineId' => 'TestBusinessLineId',
            'documentId' => 'TestDocumentId',
            'accountHolderId' => 'TestAccountHolderId',
            'balanceAccountId' => 'TestBalanceAccountId',
            'pspReference' => 'TestPspReference',
        ];
    }

    private function configurationJson(array $overrides): string
    {
        return json_encode(array_replace($this->validValues(), $overrides));
    }

    /**
     * @param array<string, mixed> $payload
     * @return string
     */
    private function createTempConfigFile(array $payload): string
    {
        $path = tempnam(sys_get_temp_dir(), 'adyen-it-cfg-');
        $this->assertIsString($path);
        $this->tempFiles[] = $path;
        file_put_contents($path, $this->configurationJson($payload));

        return $path;
    }
}
