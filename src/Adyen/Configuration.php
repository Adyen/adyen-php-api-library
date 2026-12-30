<?php

namespace Adyen;

/**
 * Configuration Class
 *
 * @package  Adyen
 */
class Configuration
{
    public const BOOLEAN_FORMAT_INT = 'int';
    public const BOOLEAN_FORMAT_STRING = 'string';

    /**
     * Library identity, sent with every request as identification headers.
     * LIB_VERSION is the single source of the library version (Client::LIB_VERSION refers to it).
     * Don't edit it by hand: the release workflow (Adyen/release-automation-action) updates it.
     */
    public const LIB_NAME = 'adyen-php-api-library';
    public const LIB_VERSION = '30.1.0';

    /**
     * @var Configuration
     */
    private static ?Configuration $defaultConfiguration = null;

    /**
     * Associate array to store API key(s)
     *
     * @var string[]
     */
    protected array $apiKeys = [];

    /**
     * Associate array to store API prefix (e.g. Bearer)
     *
     * @var string[]
     */
    protected array $apiKeyPrefixes = [];

    /**
     * Access token for OAuth/Bearer authentication
     *
     * @var string
     */
    protected string $accessToken = '';

    /**
     * Boolean format for query string
     *
     * @var string
     */
    protected string $booleanFormatForQueryString = self::BOOLEAN_FORMAT_INT;

    /**
     * Username for HTTP basic authentication
     *
     * @var string
     */
    protected string $username = '';

    /**
     * Password for HTTP basic authentication
     *
     * @var string
     */
    protected string $password = '';

    /**
     * Total request timeout in seconds for SDK-created HTTP clients.
     *
     * @var float
     */
    protected float $timeout = 60.0;

    /**
     * Connection timeout in seconds for SDK-created HTTP clients.
     *
     * @var float
     */
    protected float $connectionTimeout = 60.0;

    /**
     * Debug switch (default set to false)
     *
     * @var bool
     */
    protected bool $debug = false;

    /**
     * Debug file location (log to STDOUT by default)
     *
     * @var string
     */
    protected string $debugFile = 'php://output';

    /**
     * Debug file location (log to STDOUT by default)
     *
     * @var string
     */
    protected string $tempFolderPath;

    /**
     * Path to a certificate file, for mTLS
     *
     * @var string|null
     */
    protected ?string $certFile = null;

    /**
     * Path to a key file, for mTLS
     *
     * @var string|null
     */
    protected ?string $keyFile = null;

    /**
     * Environment (Test | Live))
     * @var string
     */
    protected string $environment = '';

    /**
     * Application name: additional information included in HTTP User-Agent header
     * @var
     */
    protected string $applicationName= '';

    /**
     * Live endpoint prefix: prefix for LIVE endpoints (required by some APIs)
     * @var string|null
     */
    protected ?string $liveEndpointUrlPrefix = null;

    /**
     * Region used to select the live host of APIs that have regional live endpoints
     * @var string|null
     */
    protected ?string $region = null;

    /**
     * Adyen library name, sent with every request as the adyen-library-name header
     *
     * @var string
     */
    protected string $libraryName = self::LIB_NAME;

    /**
     * Adyen library version, sent with every request as the adyen-library-version header
     *
     * @var string
     */
    protected string $libraryVersion = self::LIB_VERSION;

    /**
     * Adyen payment source name and version, included in applicationInfo.adyenPaymentSource of requests
     *
     * @var array{name: string, version: string}|null
     */
    protected ?array $adyenPaymentSource = null;

    /**
     * External platform name, version and integrator, included in applicationInfo.externalPlatform of requests
     *
     * @var array{name: string, version: string, integrator: string}|null
     */
    protected ?array $externalPlatform = null;

    /**
     * Merchant application name and version, included in applicationInfo.merchantApplication of requests
     *
     * @var array{name: string, version: string}|null
     */
    protected ?array $merchantApplication = null;

    /**
     * Constructor options and the method each one is applied with.
     *
     * Every option maps to the setter of the same name, except `apiKey` and `apiKeyPrefix`,
     * whose setters take a scheme name as well as a value.
     */
    private const CONSTRUCTOR_OPTIONS = [
        'adyenApiKey' => 'setAdyenApiKey',
        'apiKey' => 'applyApiKeyOption',
        'apiKeyPrefix' => 'applyApiKeyPrefixOption',
        'accessToken' => 'setAccessToken',
        'booleanFormatForQueryString' => 'setBooleanFormatForQueryString',
        'username' => 'setUsername',
        'password' => 'setPassword',
        'timeout' => 'setTimeout',
        'connectionTimeout' => 'setConnectionTimeout',
        'debug' => 'setDebug',
        'debugFile' => 'setDebugFile',
        'tempFolderPath' => 'setTempFolderPath',
        'certFile' => 'setCertFile',
        'keyFile' => 'setKeyFile',
        'environment' => 'setEnvironment',
        'applicationName' => 'setApplicationName',
        'liveEndpointUrlPrefix' => 'setLiveEndpointUrlPrefix',
        'region' => 'setRegion',
        'adyenPaymentSource' => 'setAdyenPaymentSource',
        'externalPlatform' => 'setExternalPlatform',
        'merchantApplication' => 'setMerchantApplication',
    ];

    /**
     * Constructor
     *
     * Each option is applied with the setter of the same name. The supported options are
     * adyenApiKey, apiKey, apiKeyPrefix, accessToken, booleanFormatForQueryString, username,
     * password, timeout, connectionTimeout, debug, debugFile, tempFolderPath, certFile, keyFile,
     * environment, applicationName, liveEndpointUrlPrefix, region, adyenPaymentSource,
     * externalPlatform and merchantApplication.
     *
     * `apiKey` takes either a string, which sets the Adyen API key, or a non-empty map of API
     * key identifiers to keys. `apiKeyPrefix` takes a non-empty map of API key identifiers to
     * prefixes.
     *
     * @param array<string, mixed>|null $params Configuration options
     * @throws \InvalidArgumentException when an option is unknown or an API key option is malformed
     * @throws \Adyen\Exception\AdyenException when the environment or region option is not supported
     */
    public function __construct(?array $params = null)
    {
        $this->tempFolderPath = sys_get_temp_dir();

        foreach ($params ?? [] as $key => $value) {
            if (!is_string($key) || !array_key_exists($key, self::CONSTRUCTOR_OPTIONS)) {
                throw new \InvalidArgumentException(
                    "Unknown configuration option \"$key\". Supported options: " .
                    implode(', ', array_keys(self::CONSTRUCTOR_OPTIONS))
                );
            }

            $this->{self::CONSTRUCTOR_OPTIONS[$key]}($value);
        }
    }

    /**
     * Applies the `apiKey` constructor option
     *
     * @param mixed $value the Adyen API key, or a non-empty map of API key identifiers to keys
     * @throws \InvalidArgumentException when the value is neither a string nor such a map
     */
    private function applyApiKeyOption(mixed $value): void
    {
        if (is_string($value)) {
            $this->setAdyenApiKey($value);
            return;
        }

        if (!self::isStringMap($value)) {
            throw new \InvalidArgumentException(
                'The "apiKey" option must be a string or a non-empty map of string API key identifiers ' .
                'to string keys.'
            );
        }

        foreach ($value as $apiKeyIdentifier => $key) {
            $this->setApiKey($apiKeyIdentifier, $key);
        }
    }

    /**
     * Applies the `apiKeyPrefix` constructor option
     *
     * @param mixed $value a non-empty map of API key identifiers to prefixes
     * @throws \InvalidArgumentException when the value is not such a map
     */
    private function applyApiKeyPrefixOption(mixed $value): void
    {
        if (!self::isStringMap($value)) {
            throw new \InvalidArgumentException(
                'The "apiKeyPrefix" option must be a non-empty map of string API key identifiers ' .
                'to string prefixes.'
            );
        }

        foreach ($value as $apiKeyIdentifier => $prefix) {
            $this->setApiKeyPrefix($apiKeyIdentifier, $prefix);
        }
    }

    /**
     * Whether the value is a non-empty array with only string keys and string values
     *
     * The check runs before any setter is called because, without strict types, PHP would
     * silently turn an integer key such as the 0 of ['secret'] into the identifier '0'.
     */
    private static function isStringMap(mixed $value): bool
    {
        if (!is_array($value) || $value === []) {
            return false;
        }

        foreach ($value as $key => $item) {
            if (!is_string($key) || !is_string($item)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param $key
     * @return Configuration Adyen API key
     */
    public function setAdyenApiKey($key): self
    {
        return $this->setApiKey('X-API-Key', $key);
    }

    /**
     * @return string|null Adyen API Key when defined
     */
    public function getAdyenApiKey(): ?string
    {
        return $this->getApiKey('X-API-Key');
    }

    /**
     * Sets API key
     *
     * @param string $apiKeyIdentifier API key identifier (authentication scheme)
     * @param string $key              API key or token
     *
     * @return $this
     */
    public function setApiKey(string $apiKeyIdentifier, string $key): self
    {
        $this->apiKeys[$apiKeyIdentifier] = $key;
        return $this;
    }

    /**
     * Gets API key
     *
     * @param string $apiKeyIdentifier API key identifier (authentication scheme)
     *
     * @return null|string API key or token
     */
    public function getApiKey(string $apiKeyIdentifier): ?string
    {
        return $this->apiKeys[$apiKeyIdentifier] ?? null;
    }

    /**
     * Sets the prefix for API key (e.g. Bearer)
     *
     * @param string $apiKeyIdentifier API key identifier (authentication scheme)
     * @param string $prefix           API key prefix, e.g. Bearer
     *
     * @return $this
     */
    public function setApiKeyPrefix(string $apiKeyIdentifier, string $prefix): self
    {
        $this->apiKeyPrefixes[$apiKeyIdentifier] = $prefix;
        return $this;
    }

    /**
     * Gets API key prefix
     *
     * @param string $apiKeyIdentifier API key identifier (authentication scheme)
     *
     * @return null|string
     */
    public function getApiKeyPrefix(string $apiKeyIdentifier): ?string
    {
        return $this->apiKeyPrefixes[$apiKeyIdentifier] ?? null;
    }

    /**
     * Sets the access token for OAuth
     *
     * @param string $accessToken Token for OAuth
     *
     * @return $this
     */
    public function setAccessToken(string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    /**
     * Gets the access token for OAuth
     *
     * @return string Access token for OAuth
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    /**
     * Sets boolean format for query string.
     *
     * @param string $booleanFormat Boolean format for query string
     *
     * @return $this
     */
    public function setBooleanFormatForQueryString(string $booleanFormat): self
    {
        $this->booleanFormatForQueryString = $booleanFormat;

        return $this;
    }

    /**
     * Gets boolean format for query string.
     *
     * @return string Boolean format for query string
     */
    public function getBooleanFormatForQueryString(): string
    {
        return $this->booleanFormatForQueryString;
    }

    /**
     * Sets the username for HTTP basic authentication
     *
     * @param string $username Username for HTTP basic authentication
     *
     * @return $this
     */
    public function setUsername($username): self
    {
        $this->username = $username;
        return $this;
    }

    /**
     * Gets the username for HTTP basic authentication
     *
     * @return string Username for HTTP basic authentication
     */
    public function getUsername(): string
    {
        return $this->username;
    }

    /**
     * Sets the password for HTTP basic authentication
     *
     * @param string $password Password for HTTP basic authentication
     *
     * @return $this
     */
    public function setPassword($password): self
    {
        $this->password = $password;
        return $this;
    }

    /**
     * Gets the password for HTTP basic authentication
     *
     * @return string Password for HTTP basic authentication
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Gets the User-Agent for HTTP requests: the application name (if set) followed by
     * the library name and version in the format "adyen-php-api-library/<version>".
     *
     * @return string user agent
     */
    public function getUserAgent(): string
    {
        $suffix = self::LIB_NAME . '/' . self::LIB_VERSION;
        return $this->applicationName !== ''
            ? $this->applicationName . ' ' . $suffix
            : $suffix;
    }

    /**
     * Sets the total request timeout in seconds for SDK-created HTTP clients.
     * Changes apply to subsequent requests. Zero disables the timeout.
     * Injected HTTP clients keep their own timeout settings.
     *
     * @param float $timeout Finite, non-negative timeout in seconds.
     * @return $this
     * @throws \InvalidArgumentException
     */
    public function setTimeout(float $timeout): self
    {
        if (!is_finite($timeout) || $timeout < 0) {
            throw new \InvalidArgumentException('Timeout must be a finite, non-negative number of seconds.');
        }

        $this->timeout = $timeout;
        return $this;
    }

    /**
     * Gets the total request timeout in seconds (default: 60).
     *
     * @return float
     */
    public function getTimeout(): float
    {
        return $this->timeout;
    }

    /**
     * Sets the connection timeout in seconds for SDK-created HTTP clients.
     * Changes apply to subsequent requests. Zero uses the HTTP handler's default.
     * Injected HTTP clients keep their own timeout settings.
     *
     * @param float $connectionTimeout Finite, non-negative timeout in seconds.
     * @return $this
     * @throws \InvalidArgumentException
     */
    public function setConnectionTimeout(float $connectionTimeout): self
    {
        if (!is_finite($connectionTimeout) || $connectionTimeout < 0) {
            throw new \InvalidArgumentException('Connection timeout must be a finite, non-negative number of seconds.');
        }

        $this->connectionTimeout = $connectionTimeout;
        return $this;
    }

    /**
     * Gets the connection timeout in seconds (default: 60).
     *
     * @return float
     */
    public function getConnectionTimeout(): float
    {
        return $this->connectionTimeout;
    }

    /**
     * Sets debug flag
     *
     * @param bool $debug Debug flag
     *
     * @return $this
     */
    public function setDebug($debug): self
    {
        $this->debug = $debug;
        return $this;
    }

    /**
     * Gets the debug flag
     *
     * @return bool
     */
    public function getDebug(): bool
    {
        return $this->debug;
    }

    /**
     * Sets the debug file
     *
     * @param string $debugFile Debug file
     *
     * @return $this
     */
    public function setDebugFile($debugFile): self
    {
        $this->debugFile = $debugFile;
        return $this;
    }

    /**
     * Gets the debug file
     *
     * @return string
     */
    public function getDebugFile(): string
    {
        return $this->debugFile;
    }

    /**
     * Sets the temp folder path
     *
     * @param string $tempFolderPath Temp folder path
     *
     * @return $this
     */
    public function setTempFolderPath(string $tempFolderPath): self
    {
        $this->tempFolderPath = $tempFolderPath;
        return $this;
    }

    /**
     * Gets the temp folder path
     *
     * @return string Temp folder path
     */
    public function getTempFolderPath(): string
    {
        return $this->tempFolderPath;
    }

    /**
     * Sets the certificate file path, for mTLS
     *
     * @return $this
     */
    public function setCertFile(?string $certFile): self
    {
        $this->certFile = $certFile;
        return $this;
    }

    /**
     * Gets the certificate file path, for mTLS
     *
     * @return string Certificate file path
     */
    public function getCertFile(): ?string
    {
        return $this->certFile;
    }

    /**
     * Sets the certificate key path, for mTLS
     *
     * @return $this
     */
    public function setKeyFile($keyFile): self
    {
        $this->keyFile = $keyFile;
        return $this;
    }

    /**
     * Gets the certificate key path, for mTLS
     *
     * @return string|null Certificate key path
     */
    public function getKeyFile(): ?string
    {
        return $this->keyFile;
    }

    /**
     * Sets the Environment
     *
     * @param string $environment
     * @return $this
     * @throws \Adyen\Exception\AdyenException when the environment is not test or live
     */
    public function setEnvironment(string $environment): self
    {
        if (!in_array($environment, [Environment::TEST, Environment::LIVE], true)) {
            throw new \Adyen\Exception\AdyenException(
                "This environment does not exist, use " .
                Environment::TEST . ' or ' . Environment::LIVE
            );
        }

        $this->environment = $environment;
        return $this;
    }

    /**
     * Gets the Environment
     *
     * @return string Environment
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }

    /**
     * Sets the applicationName
     * @param $applicationName
     * @return $this
     */
    public function setApplicationName($applicationName): self
    {
        $this->applicationName = $applicationName;
        return $this;
    }

    /**
     * Gets the applicationName
     * @return string Application name
     */
    public function getApplicationName(): string
    {
        return $this->applicationName;
    }

    /**
     * @return string|null
     */
    public function getLiveEndpointUrlPrefix(): ?string
    {
        return $this->liveEndpointUrlPrefix;
    }

    /**
     * @param string $liveEndpointUrlPrefix
     */
    public function setLiveEndpointUrlPrefix(string $liveEndpointUrlPrefix): self
    {
        $this->liveEndpointUrlPrefix = $liveEndpointUrlPrefix;
        return $this;
    }

    /**
     * Sets the region used to select the live host of APIs that have regional live endpoints,
     * such as the SoftPOS configuration API. Null selects the EU host.
     *
     * @param string|null $region One of the Region constants with a regional live host
     * @return $this
     * @throws \Adyen\Exception\AdyenException when the region has no regional live host
     */
    public function setRegion(?string $region): self
    {
        if ($region !== null && !array_key_exists($region, Region::REGIONAL_LIVE_URL_TEMPLATES)) {
            throw new \Adyen\Exception\AdyenException(
                "Unsupported region: $region. Use one of: " .
                implode(', ', array_keys(Region::REGIONAL_LIVE_URL_TEMPLATES))
            );
        }

        $this->region = $region;
        return $this;
    }

    /**
     * Gets the region used to select regional live hosts
     *
     * @return string|null
     */
    public function getRegion(): ?string
    {
        return $this->region;
    }

    /**
     * Gets the library name
     *
     * @return string library name
     */
    public function getLibraryName(): string
    {
        return $this->libraryName;
    }

    /**
     * Gets the library version
     *
     * @return string library version
     */
    public function getLibraryVersion(): string
    {
        return $this->libraryVersion;
    }

    /**
     * Sets the Adyen payment source name and version
     *
     * @param string|array{name: string, version: string} $name
     * @param string|null $version
     * @return $this
     */
    public function setAdyenPaymentSource(string|array $name, ?string $version = null): self
    {
        if (is_array($name)) {
            $version = $name['version'] ?? '';
            $name = $name['name'] ?? '';
        }
        $this->adyenPaymentSource = ['name' => $name, 'version' => $version ?? ''];
        return $this;
    }

    /**
     * Gets the Adyen payment source
     *
     * @return array{name: string, version: string}|null
     */
    public function getAdyenPaymentSource(): ?array
    {
        return $this->adyenPaymentSource;
    }

    /**
     * Sets the external platform name, version and integrator
     *
     * @param string|array{name: string, version: string, integrator?: string} $name
     * @param string|null $version
     * @param string|null $integrator
     * @return $this
     */
    public function setExternalPlatform(
        string|array $name,
        ?string $version = null,
        ?string $integrator = null
    ): self {
        if (is_array($name)) {
            $integrator = $name['integrator'] ?? '';
            $version = $name['version'] ?? '';
            $name = $name['name'] ?? '';
        }
        $this->externalPlatform = [
            'name' => $name,
            'version' => $version ?? '',
            'integrator' => $integrator ?? ''
        ];
        return $this;
    }

    /**
     * Gets the external platform
     *
     * @return array{name: string, version: string, integrator: string}|null
     */
    public function getExternalPlatform(): ?array
    {
        return $this->externalPlatform;
    }

    /**
     * Sets the merchant application name and version
     *
     * @param string|array{name: string, version: string} $name
     * @param string|null $version
     * @return $this
     */
    public function setMerchantApplication(string|array $name, ?string $version = null): self
    {
        if (is_array($name)) {
            $version = $name['version'] ?? '';
            $name = $name['name'] ?? '';
        }
        $this->merchantApplication = ['name' => $name, 'version' => $version ?? ''];
        return $this;
    }

    /**
     * Gets the merchant application
     *
     * @return array{name: string, version: string}|null
     */
    public function getMerchantApplication(): ?array
    {
        return $this->merchantApplication;
    }

    /**
     * Gets the default configuration instance
     *
     * @return Configuration
     */
    public static function getDefaultConfiguration(): Configuration
    {
        if (self::$defaultConfiguration === null) {
            self::$defaultConfiguration = new Configuration();
        }

        return self::$defaultConfiguration;
    }

    /**
     * Sets the default configuration instance
     *
     * @param Configuration $config An instance of the Configuration Object
     *
     * @return void
     */
    public static function setDefaultConfiguration(Configuration $config): void
    {
        self::$defaultConfiguration = $config;
    }

    /**
     * Gets the essential information for debugging
     *
     * @return string The report for debugging
     */
    public static function toDebugReport(): string
    {
        $report  = 'PHP SDK (Adyen) Debug Report:' . PHP_EOL;
        $report .= '    OS: ' . php_uname() . PHP_EOL;
        $report .= '    PHP Version: ' . PHP_VERSION . PHP_EOL;
        $report .= '    The version of the OpenAPI document: 54' . PHP_EOL;
        $report .= '    Temp Folder Path: ' . self::getDefaultConfiguration()->getTempFolderPath() . PHP_EOL;

        return $report;
    }

    /**
     * Get API key (with prefix if set)
     *
     * @param string $apiKeyIdentifier name of apikey
     *
     * @return null|string API key with the prefix
     */
    public function getApiKeyWithPrefix(string $apiKeyIdentifier): ?string
    {
        $prefix = $this->getApiKeyPrefix($apiKeyIdentifier);
        $apiKey = $this->getApiKey($apiKeyIdentifier);

        if ($apiKey === null) {
            return null;
        }

        if ($prefix === null || $prefix === '') {
            $keyWithPrefix = $apiKey;
        } else {
            $keyWithPrefix = $prefix . ' ' . $apiKey;
        }

        return $keyWithPrefix;
    }

    /**
     * Returns an array of host settings
     *
     * @return array an array of host settings
     */
    public function getHostSettings(): array
    {
        return [];
    }

    /**
     * Returns URL based on host settings, index and variables
     *
     * @param array $hostSettings array of host settings, generated from getHostSettings() or equivalent from the API clients
     * @param int $hostIndex index of the host settings
     * @param array|null $variables hash of variable and the corresponding value (optional)
     * @return string|null URL based on host settings
     */
    public static function getHostString(array $hostSettings, int $hostIndex, ?array $variables = null): ?string
    {

        if (count($hostSettings) == 0) {
            return null;
        }
        if (null === $variables) {
            $variables = [];
        }

        // check array index out of bound
        if ($hostIndex < 0 || $hostIndex >= count($hostSettings)) {
            throw new \InvalidArgumentException("Invalid index $hostIndex when selecting the host. Must be less than ".count($hostSettings));
        }

        $host = $hostSettings[$hostIndex];
        $url = $host["url"];

        // go through variable and assign a value
        foreach ($host["variables"] ?? [] as $name => $variable) {
            if (array_key_exists($name, $variables)) { // check to see if it's in the variables provided by the user
                if (!isset($variable['enum_values']) || in_array($variables[$name], $variable["enum_values"], true)) { // check to see if the value is in the enum
                    $url = str_replace("{".$name."}", $variables[$name], $url);
                } else {
                    throw new \InvalidArgumentException("The variable `$name` in the host URL has invalid value ".$variables[$name].". Must be ".join(',', $variable["enum_values"]).".");
                }
            } else {
                // use default value
                $url = str_replace("{".$name."}", $variable["default_value"], $url);
            }
        }

        return $url;
    }

    /**
     * Returns URL based on the index and variables
     *
     * @param int $index index of the host settings
     * @param array|null $variables hash of variable and the corresponding value (optional)
     * @return string|null URL based on host settings
     */
    public function getHostFromSettings(int $index, ?array $variables = null): ?string
    {
        return self::getHostString($this->getHostSettings(), $index, $variables);
    }
}
