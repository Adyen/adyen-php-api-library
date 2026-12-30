<?php

namespace Adyen\Tests\Unit\IntegrationSupport;

use Adyen\Configuration;
use Adyen\Environment;
use Adyen\Exception\AdyenException;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Adyen\Tests\Integration\IntegrationTestConfiguration;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use InvalidArgumentException;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use RuntimeException;

class BaseIntegrationTestCaseTest extends TestCase
{
    public function testCredentialConfigurationsForceTestAndBoundedTimeouts(): void
    {
        $harness = $this->createHarness();
        foreach ([
            'getCheckoutConfiguration' => 'checkout-key',
            'getLegalEntityManagementConfiguration' => 'lem-key',
        ] as $method => $key) {
            $config = $this->invoke($harness, $method);
            $this->assertSame(Environment::TEST, $config->getEnvironment());
            $this->assertSame($key, $config->getAdyenApiKey());
            $this->assertSame(30.0, $config->getTimeout());
            $this->assertSame(10.0, $config->getConnectionTimeout());
            $this->assertSame('adyen-php-api-library-integration-tests', $config->getApplicationName());
        }
    }

    public function testMissingServiceCredentialFailsBeforeNetworkAccess(): void
    {
        $harness = $this->createHarness(['lemApiKey' => null]);
        $this->assertInstanceOf(Configuration::class, $this->invoke($harness, 'getCheckoutConfiguration'));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('lemApiKey');
        $this->invoke($harness, 'getLegalEntityManagementConfiguration');
    }

    public function testReferencesAndRequestOptionsAreUnique(): void
    {
        $harness = $this->createHarness();
        $first = $this->invoke($harness, 'uniqueReference', 'checkout');
        $second = $this->invoke($harness, 'uniqueReference', 'checkout');
        $this->assertStringStartsWith('checkout-', $first);
        $this->assertNotSame($first, $second);

        $firstOptions = $this->invoke($harness, 'createRequestOptions');
        $secondOptions = $this->invoke($harness, 'createRequestOptions');
        $this->assertNotSame($firstOptions->getIdempotencyKey(), $secondOptions->getIdempotencyKey());
        $this->assertLessThanOrEqual(64, strlen($firstOptions->getIdempotencyKey()));
        $this->assertSame('custom-key', $this->invoke($harness, 'createRequestOptions', 'custom-key')->getIdempotencyKey());
    }

    /**
     * @dataProvider transportErrorProvider
     */
    public function testFailWithSanitizedExceptionReportsTransportCategoryWithoutSecrets(
        int $errno,
        string $category
    ): void {
        $secret = 'SYNTHETIC_SECRET_DO_NOT_PRINT';
        $cause = new ConnectException(
            $secret,
            new Request('POST', 'https://checkout-test.adyen.com/payments', ['X-API-Key' => $secret]),
            null,
            ['errno' => $errno, 'error' => $secret]
        );
        $exception = new AdyenException($secret, 0, [], null, $cause);

        try {
            $this->invoke($this->createHarness(), 'failWithSanitizedException', 'Checkout.payments', $exception);
            $this->fail('Expected a sanitized failure.');
        } catch (AssertionFailedError $failure) {
            $this->assertStringContainsString('cause=' . $category, $failure->getMessage());
            $this->assertStringContainsString('curlErrno=' . $errno, $failure->getMessage());
            $this->assertStringNotContainsString($secret, $failure->getMessage());
        }
    }

    public function transportErrorProvider(): array
    {
        return [
            [6, 'dns'],
            [7, 'connection'],
            [28, 'timeout'],
            [35, 'tls'],
            [60, 'tls-certificate'],
            [0, 'transport'],
        ];
    }

    public function testFailWithSanitizedExceptionReportsMissingParameterName(): void
    {
        $exception = new InvalidArgumentException(
            'Missing the required parameter $paymentPspReference when calling captureAuthorisedPayment'
        );
        try {
            $this->invoke($this->createHarness(), 'failWithSanitizedException', 'Checkout.capture', $exception);
            $this->fail('Expected a sanitized failure.');
        } catch (AssertionFailedError $failure) {
            $this->assertStringContainsString('cause=request-validation', $failure->getMessage());
            $this->assertStringContainsString('parameter=paymentPspReference', $failure->getMessage());
            $this->assertStringContainsString('method=captureAuthorisedPayment', $failure->getMessage());
        }
    }

    public function testFailWithSanitizedExceptionHidesOtherValidationMessages(): void
    {
        try {
            $this->invoke(
                $this->createHarness(),
                'failWithSanitizedException',
                'Checkout.payments',
                new InvalidArgumentException('SYNTHETIC_SECRET_DO_NOT_PRINT')
            );
            $this->fail('Expected a sanitized failure.');
        } catch (AssertionFailedError $failure) {
            $this->assertStringContainsString('cause=request-validation', $failure->getMessage());
            $this->assertStringNotContainsString('SYNTHETIC_SECRET_DO_NOT_PRINT', $failure->getMessage());
        }
    }

    public function testFailWithSanitizedExceptionKeepsErrorTypeUrlReadable(): void
    {
        $exception = AdyenException::fromResponse(
            422,
            [],
            json_encode([
                'type' => 'https://docs.adyen.com/errors/validation',
                'title' => 'Invalid file name',
                'status' => 422,
                'detail' => 'SYNTHETIC_SECRET_DO_NOT_PRINT',
                'errorCode' => '29_001',
            ])
        );

        try {
            $this->invoke($this->createHarness(), 'failWithSanitizedException', 'DocumentCollector.upload', $exception);
            $this->fail('Expected a sanitized failure.');
        } catch (AssertionFailedError $failure) {
            $this->assertStringContainsString('status=422', $failure->getMessage());
            $this->assertStringContainsString('errorCode=29_001', $failure->getMessage());
            $this->assertStringContainsString(
                'errorType=https://docs.adyen.com/errors/validation',
                $failure->getMessage()
            );
            $this->assertStringNotContainsString('cause=', $failure->getMessage());
            $this->assertStringNotContainsString('SYNTHETIC_SECRET_DO_NOT_PRINT', $failure->getMessage());
        }
    }


    public function testSharedCheckoutFixtureKeepsManualCaptureExplicit(): void
    {
        $harness = $this->createHarness();
        $request = $this->invoke($harness, 'createCardPaymentRequest', 'reference');
        $this->assertSame('TestMerchant', $request->getMerchantAccount());
        $this->assertSame('reference', $request->getReference());
        $this->assertSame('EUR', $request->getAmount()->getCurrency());
        $this->assertSame(1000, $request->getAmount()->getValue());
        $this->assertSame('test_4111111111111111', $request->getPaymentMethod()->getEncryptedCardNumber());
        $this->assertNull($request->getAdditionalData());
    }

    public function testConfigurationsAreCachedByCredentialAndClearedAfterEachTest(): void
    {
        $harness = $this->createHarness();
        $checkout = $this->invoke($harness, 'getCheckoutConfiguration');
        $lem = $this->invoke($harness, 'getLegalEntityManagementConfiguration');
        $this->assertSame($checkout, $this->invoke($harness, 'getCheckoutConfiguration'));
        $this->assertSame($lem, $this->invoke($harness, 'getLegalEntityManagementConfiguration'));
        $this->assertNotSame($checkout, $lem);
        $this->assertNotSame($checkout, $this->invoke($this->createHarness(), 'getCheckoutConfiguration'));
        $this->invoke($harness, 'tearDown');
        $this->assertNotSame($checkout, $this->invoke($harness, 'getCheckoutConfiguration'));
        $this->assertNotSame($lem, $this->invoke($harness, 'getLegalEntityManagementConfiguration'));
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testClassSetupLoadsConfigurationOnceAndRejectsInvalidNextClass(): void
    {
        putenv(IntegrationTestConfiguration::ENV_VAR . '=' . json_encode($this->validValues()));
        BaseIntegrationTestCase::setUpBeforeClass();
        $harness = $this->getMockBuilder(BaseIntegrationTestCase::class)->getMockForAbstractClass();
        $config = $this->invoke($harness, 'getIntegrationConfig');
        $this->assertSame('checkout-key', $config->getApiKey());

        putenv(IntegrationTestConfiguration::ENV_VAR . '={invalid json');
        $this->assertSame($config, $this->invoke($harness, 'getIntegrationConfig'));
        BaseIntegrationTestCase::tearDownAfterClass();
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('malformed JSON');
        BaseIntegrationTestCase::setUpBeforeClass();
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
        ];
    }

    private function createHarness(?array $values = null): BaseIntegrationTestCase
    {
        $harness = $this->getMockBuilder(BaseIntegrationTestCase::class)
            ->onlyMethods(['getIntegrationConfig'])
            ->getMockForAbstractClass();
        $harness->method('getIntegrationConfig')->willReturn(
            IntegrationTestConfiguration::fromJsonString(json_encode(
                array_replace($this->validValues(), $values ?? [])
            ))
        );

        return $harness;
    }

    private function invoke(BaseIntegrationTestCase $harness, string $method, ...$arguments)
    {
        return (new ReflectionMethod($harness, $method))->invoke($harness, ...$arguments);
    }
}
