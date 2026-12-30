<?php

namespace Adyen\Tests\Integration\Service\Checkout;

use Adyen\Model\Checkout\Amount;
use Adyen\Model\Checkout\PaymentCancelRequest;
use Adyen\Model\Checkout\PaymentCancelResponse;
use Adyen\Model\Checkout\PaymentCaptureRequest;
use Adyen\Model\Checkout\PaymentCaptureResponse;
use Adyen\Model\Checkout\PaymentResponse;
use Adyen\Model\Checkout\PaymentReversalRequest;
use Adyen\Model\Checkout\PaymentReversalResponse;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Adyen\Service\Checkout\PaymentsApi;
use Adyen\Service\Checkout\ModificationsApi;
use Throwable;

/**
 * Checkout payment modification lifecycle tests (capture, cancel, reversal).
 * Each test creates and owns its own TEST payment and asserts modification acceptance.
 */
class ModificationsApiTest extends BaseIntegrationTestCase
{
    /**
     * Authorises a manual-capture TEST card payment and verifies full capture acceptance.
     */
    public function testAuthoriseAndCapturePayment(): void
    {
        $config = $this->getIntegrationConfig();
        $amount = (new Amount())->setCurrency('EUR')->setValue(1500);

        $paymentPspReference = $this->authoriseManualCapturePayment('checkout-capture-src', $amount);
        $captureReference = $this->uniqueReference('checkout-capture');

        $captureRequest = (new PaymentCaptureRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setAmount($amount)
            ->setReference($captureReference);

        try {
            $response = (new ModificationsApi($this->getCheckoutConfiguration()))->captureAuthorisedPayment(
                $paymentPspReference,
                $captureRequest,
                $this->createRequestOptions()
            );
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.captureAuthorisedPayment', $exception);
            return;
        }

        $this->assertInstanceOf(PaymentCaptureResponse::class, $response);
        $this->assertSame(PaymentCaptureResponse::STATUS_RECEIVED, $response->getStatus());
        $this->assertSame($paymentPspReference, $response->getPaymentPspReference());
        $this->assertNotNull($response->getPspReference());
        $this->assertNotSame('', trim($response->getPspReference()));
        $this->assertNotNull($response->getAmount());
        $this->assertSame('EUR', $response->getAmount()->getCurrency());
        $this->assertSame(1500, $response->getAmount()->getValue());
    }

    /**
     * Authorises a manual-capture TEST card payment and verifies cancellation by PSP reference.
     */
    public function testAuthoriseAndCancelPayment(): void
    {
        $config = $this->getIntegrationConfig();
        $amount = (new Amount())->setCurrency('EUR')->setValue(1200);

        $paymentPspReference = $this->authoriseManualCapturePayment('checkout-cancel-src', $amount);
        $cancelReference = $this->uniqueReference('checkout-cancel');

        $cancelRequest = (new PaymentCancelRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setReference($cancelReference);

        try {
            $response = (new ModificationsApi($this->getCheckoutConfiguration()))->cancelAuthorisedPaymentByPspReference(
                $paymentPspReference,
                $cancelRequest,
                $this->createRequestOptions()
            );
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.cancelAuthorisedPaymentByPspReference', $exception);
            return;
        }

        $this->assertInstanceOf(PaymentCancelResponse::class, $response);
        $this->assertSame(PaymentCancelResponse::STATUS_RECEIVED, $response->getStatus());
        $this->assertSame($paymentPspReference, $response->getPaymentPspReference());
        $this->assertNotNull($response->getPspReference());
        $this->assertNotSame('', trim($response->getPspReference()));
    }

    /**
     * Authorises a manual-capture TEST card payment and verifies reversal (refund or cancel) acceptance.
     */
    public function testAuthoriseAndReversePayment(): void
    {
        $config = $this->getIntegrationConfig();
        $amount = (new Amount())->setCurrency('EUR')->setValue(1100);

        $paymentPspReference = $this->authoriseManualCapturePayment('checkout-reversal-src', $amount);
        $reversalReference = $this->uniqueReference('checkout-reversal');

        $reversalRequest = (new PaymentReversalRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setReference($reversalReference);

        try {
            $response = (new ModificationsApi($this->getCheckoutConfiguration()))->refundOrCancelPayment(
                $paymentPspReference,
                $reversalRequest,
                $this->createRequestOptions()
            );
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.refundOrCancelPayment', $exception);
            return;
        }

        $this->assertInstanceOf(PaymentReversalResponse::class, $response);
        $this->assertSame(PaymentReversalResponse::STATUS_RECEIVED, $response->getStatus());
        $this->assertSame($paymentPspReference, $response->getPaymentPspReference());
        $this->assertNotNull($response->getPspReference());
        $this->assertNotSame('', trim($response->getPspReference()));
    }

    private function authoriseManualCapturePayment(string $prefix, Amount $amount): string
    {
        $reference = $this->uniqueReference($prefix);

        $request = $this->createCardPaymentRequest($reference, $amount)
            ->setAdditionalData(['manualCapture' => 'true']);

        try {
            $response = (new PaymentsApi($this->getCheckoutConfiguration()))->payments($request, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.payments[manual-capture]', $exception);
            return '';
        }

        $this->assertInstanceOf(PaymentResponse::class, $response);
        $this->assertSame(PaymentResponse::RESULT_CODE_AUTHORISED, $response->getResultCode());
        $this->assertNotNull($response->getPspReference());
        $this->assertNotSame('', trim($response->getPspReference()));

        return $response->getPspReference();
    }
}
