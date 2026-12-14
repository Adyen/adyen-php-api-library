<?php

namespace Adyen\Tests\Integration;

use LogicException;
use RuntimeException;

/**
 * Typed loader for the shared Adyen SDK integration-test JSON configuration.
 * All twelve Java configuration fields are validated while loading.
 *
 * Precedence:
 * 1. ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG environment variable (if non-blank).
 *    Malformed JSON in the environment variable fails immediately without falling back.
 * 2. Ignored local fallback file tests/Integration/resources/test-config.json.
 */
final class IntegrationTestConfiguration
{
    public const ENV_VAR = 'ADYEN_API_LIBRARIES_INTEGRATION_TEST_CONFIG';
    public const DEFAULT_LOCAL_CONFIG_RELATIVE_PATH = 'tests/Integration/resources/test-config.json';

    private const REQUIRED_FIELDS = [
        'company',
        'merchantAccount',
        'balancePlatform',
        'apiKey',
        'lemApiKey',
        'bclApiKey',
        'givingCampaignId',
        'legalEntityId',
        'businessLineId',
        'documentId',
        'accountHolderId',
        'balanceAccountId',
    ];

    /**
     * Values live outside instance properties because PHPUnit's exporter, var_export and
     * (array) casts read private properties directly and would print API keys in failures.
     *
     * @var \WeakMap<self, array<string, string>>|null
     */
    private static ?\WeakMap $values = null;

    private string $source;

    /**
     * @param array<string, mixed> $data
     * @param string $source
     */
    private function __construct(array $data, string $source)
    {
        $this->source = $source;
        $this->validateSafetyConstraints($data);
        $values = [];
        $invalidFields = [];
        foreach (self::REQUIRED_FIELDS as $field) {
            $value = $data[$field] ?? null;
            if (!is_string($value) || trim($value) === '') {
                $invalidFields[] = $field;
            } else {
                $values[$field] = trim($value);
            }
        }
        if ($invalidFields !== []) {
            throw new RuntimeException(sprintf(
                'Invalid integration test configuration in %s: %s must be non-blank JSON strings. Set %s or create %s.',
                $source,
                implode(', ', $invalidFields),
                self::ENV_VAR,
                self::DEFAULT_LOCAL_CONFIG_RELATIVE_PATH
            ));
        }
        self::$values ??= new \WeakMap();
        self::$values[$this] = $values;
    }

    /**
     * Load configuration from environment variable or local JSON fallback.
     *
     * @param string|null $localConfigPath Optional override for the fallback file path.
     * @param callable|null $envReader Optional callable(string): (string|false|null) for testing.
     * @return self
     */
    public static function load(?string $localConfigPath = null, ?callable $envReader = null): self
    {
        $rawEnv = $envReader !== null
            ? $envReader(self::ENV_VAR)
            : getenv(self::ENV_VAR);

        if (is_string($rawEnv) && trim($rawEnv) !== '') {
            return self::fromJsonString($rawEnv, 'environment variable ' . self::ENV_VAR);
        }

        $path = $localConfigPath ?? self::defaultLocalConfigPath();
        if (!is_file($path)) {
            throw new RuntimeException(
                sprintf(
                    'Integration test configuration not found. Set %s or create %s.',
                    self::ENV_VAR,
                    self::DEFAULT_LOCAL_CONFIG_RELATIVE_PATH
                )
            );
        }

        if (!is_readable($path)) {
            throw new RuntimeException(
                sprintf('Integration test configuration file is not readable: %s.', $path)
            );
        }

        $contents = file_get_contents($path);
        if ($contents === false || trim($contents) === '') {
            throw new RuntimeException(
                sprintf('Integration test configuration file is empty or unreadable: %s.', $path)
            );
        }

        return self::fromJsonString($contents, 'local config file');
    }

    /**
     * Parse configuration from a raw JSON string.
     *
     * @param string $json
     * @param string $source Human-readable source label (never includes raw content).
     * @return self
     */
    public static function fromJsonString(string $json, string $source = 'JSON input'): self
    {
        try {
            $decoded = json_decode($json, false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new RuntimeException(
                sprintf(
                    'Integration test configuration in %s is malformed JSON (%s).',
                    $source,
                    $exception->getMessage()
                )
            );
        }

        if (!($decoded instanceof \stdClass)) {
            throw new RuntimeException(
                sprintf('Integration test configuration in %s must be a JSON object.', $source)
            );
        }

        return new self((array) $decoded, $source);
    }

    /**
     * @return string
     */
    private static function defaultLocalConfigPath(): string
    {
        return dirname(__DIR__, 2) . '/' . self::DEFAULT_LOCAL_CONFIG_RELATIVE_PATH;
    }

    /**
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }

    /**
     * @return string
     */
    public function getApiKey(): string
    {
        return $this->value('apiKey');
    }

    /**
     * @return string
     */
    public function getMerchantAccount(): string
    {
        return $this->value('merchantAccount');
    }

    /**
     * @return string
     */
    public function getLemApiKey(): string
    {
        return $this->value('lemApiKey');
    }

    /**
     * @return string
     */
    public function getLegalEntityId(): string
    {
        return $this->value('legalEntityId');
    }

    public function getCompany(): string
    {
        return $this->value('company');
    }

    public function getBalancePlatform(): string
    {
        return $this->value('balancePlatform');
    }

    public function getBclApiKey(): string
    {
        return $this->value('bclApiKey');
    }

    public function getGivingCampaignId(): string
    {
        return $this->value('givingCampaignId');
    }

    public function getBusinessLineId(): string
    {
        return $this->value('businessLineId');
    }

    public function getDocumentId(): string
    {
        return $this->value('documentId');
    }

    public function getAccountHolderId(): string
    {
        return $this->value('accountHolderId');
    }

    public function getBalanceAccountId(): string
    {
        return $this->value('balanceAccountId');
    }

    private function value(string $field): string
    {
        return self::$values[$this][$field];
    }

    public function __serialize(): array
    {
        throw new LogicException('Integration test configuration must not be serialized.');
    }

    /**
     * Prevent accidental secret exposure in var_dump and print_r output.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'source' => $this->source,
            'configuredFields' => self::REQUIRED_FIELDS,
        ];
    }

    /**
     * Reject explicitly declared LIVE environment settings.
     *
     * @return void
     */
    private function validateSafetyConstraints(array $data): void
    {
        if (array_key_exists('environment', $data) && $data['environment'] !== null) {
            if (!is_string($data['environment'])) {
                throw new RuntimeException(
                    sprintf(
                        'Integration configuration field "environment" in %s must be a string, got %s.',
                        $this->source,
                        gettype($data['environment'])
                    )
                );
            }

            $env = strtolower(trim($data['environment']));
            if ($env !== '' && $env !== 'test') {
                throw new RuntimeException(
                    'Integration tests only allow the TEST environment; LIVE targets are forbidden.'
                );
            }
        }

        if (array_key_exists('liveEndpointUrlPrefix', $data) && $data['liveEndpointUrlPrefix'] !== null) {
            if (!is_string($data['liveEndpointUrlPrefix']) || trim($data['liveEndpointUrlPrefix']) !== '') {
                throw new RuntimeException(
                    'Integration tests forbid "liveEndpointUrlPrefix"; LIVE targets are not allowed.'
                );
            }
        }
    }
}
