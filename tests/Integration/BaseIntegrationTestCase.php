<?php

namespace Adyen\Tests\Integration;

use Adyen\Configuration;
use Adyen\Environment;
use Adyen\Model\Checkout\Amount;
use Adyen\Model\Checkout\CardDetails;
use Adyen\Model\Checkout\PaymentRequest;
use Adyen\Exception\AdyenException;
use Adyen\RequestOptions;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Throwable;

abstract class BaseIntegrationTestCase extends TestCase
{
    protected const TEST_VISA_CARD_NUMBER = '4111111111111111';
    protected const TEST_RETURN_URL = 'https://checkout-test.adyen.com/return';

    private static ?IntegrationTestConfiguration $integrationConfig = null;

    /** @var array<string, Configuration> */
    private array $configurations = [];

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::$integrationConfig = IntegrationTestConfiguration::load();
    }

    public static function tearDownAfterClass(): void
    {
        self::$integrationConfig = null;
        parent::tearDownAfterClass();
    }

    protected function tearDown(): void
    {
        $this->configurations = [];
        parent::tearDown();
    }

    protected function getIntegrationConfig(): IntegrationTestConfiguration
    {
        return self::$integrationConfig;
    }

    protected function getCheckoutConfiguration(): Configuration
    {
        return $this->configurations['checkout'] ??= $this->createConfiguration($this->getIntegrationConfig()->getApiKey());
    }

    protected function getLegalEntityManagementConfiguration(): Configuration
    {
        return $this->configurations['legalEntityManagement'] ??= $this->createConfiguration($this->getIntegrationConfig()->getLemApiKey());
    }

    private function createConfiguration(string $apiKey): Configuration
    {
        $configuration = new Configuration();
        $configuration->setEnvironment(Environment::TEST);
        $configuration->setAdyenApiKey($apiKey);
        $configuration->setApplicationName('adyen-php-api-library-integration-tests');
        $configuration->setTimeout(30.0);
        $configuration->setConnectionTimeout(10.0);

        return $configuration;
    }

    protected function createCardPaymentRequest(string $reference, ?Amount $amount = null): PaymentRequest
    {
        $cardDetails = (new CardDetails())
            ->setType(CardDetails::TYPE_SCHEME)
            ->setEncryptedCardNumber('test_' . self::TEST_VISA_CARD_NUMBER)
            ->setEncryptedExpiryMonth('test_03')
            ->setEncryptedExpiryYear('test_2030')
            ->setEncryptedSecurityCode('test_737')
            ->setHolderName('Checkout Shopper');

        return (new PaymentRequest())
            ->setMerchantAccount($this->getIntegrationConfig()->getMerchantAccount())
            ->setAmount($amount ?? $this->createTestAmount())
            ->setReference($reference)
            ->setReturnUrl(self::TEST_RETURN_URL)
            ->setPaymentMethod($cardDetails);
    }

    protected function createTestAmount(): Amount
    {
        return (new Amount())->setCurrency('EUR')->setValue(1000);
    }

    protected function uniqueReference(string $prefix = 'php-it'): string
    {
        return sprintf('%s-%s-%s', $prefix, gmdate('YmdHis'), bin2hex(random_bytes(6)));
    }

    protected function uniqueIdempotencyKey(string $prefix = 'php-it-idem'): string
    {
        return sprintf('%s-%s', $prefix, bin2hex(random_bytes(12)));
    }

    protected function createRequestOptions(?string $idempotencyKey = null): RequestOptions
    {
        return (new RequestOptions())->idempotencyKey($idempotencyKey ?? $this->uniqueIdempotencyKey());
    }

    /**
     * Fails the current test with a one-line summary of an API call failure.
     *
     * The summary only contains safe identifiers: operation, status, Adyen error code and type,
     * PSP reference, and the curl failure category when the request got no HTTP response
     * (DNS, connection, timeout, TLS). Raw exception messages and request data are never included,
     * because they can contain API keys or card details.
     */
    protected function failWithSanitizedException(string $operation, Throwable $exception): void
    {
        $details = [
            'operation=' . $operation,
            'exception=' . get_class($exception),
        ];

        if ($exception instanceof AdyenException) {
            $details[] = 'status=' . $exception->getStatusCode();
            $apiError = $exception->getError();
            if ($apiError !== null) {
                foreach ([
                    'errorCode' => $apiError->getErrorCode(),
                    'errorType' => $apiError->getErrorType(),
                    'pspReference' => $apiError->getPspReference(),
                ] as $label => $value) {
                    if ($value !== null && $value !== '') {
                        $details[] = $label . '=' . preg_replace('/[^a-zA-Z0-9_.:\/-]/', '', $value);
                    }
                }
            }
        } else {
            $details[] = 'code=' . $exception->getCode();
        }

        $cause = $exception->getPrevious() ?? $exception;
        if ($cause instanceof RequestException || $cause instanceof ConnectException) {
            $context = $cause->getHandlerContext();
            $errno = (int) ($context['errno'] ?? 0);
            $category = [
                5 => 'proxy-dns',
                6 => 'dns',
                7 => 'connection',
                28 => 'timeout',
                35 => 'tls',
                51 => 'tls-certificate',
                60 => 'tls-certificate',
            ][$errno] ?? 'transport';
            $details[] = 'cause=' . $category;
            $details[] = 'curlErrno=' . $errno;
        } elseif ($cause instanceof InvalidArgumentException) {
            $details[] = 'cause=request-validation';
            // Generated required-parameter errors contain names, not request values.
            if (preg_match(
                '/^Missing the required parameter \$([a-zA-Z0-9_]+) when calling ([a-zA-Z0-9_]+)$/D',
                $cause->getMessage(),
                $matches
            )) {
                $details[] = 'parameter=' . $matches[1];
                $details[] = 'method=' . $matches[2];
            }
        }

        $this->fail('Integration call failed (' . implode(', ', $details) . ').');
    }
}
