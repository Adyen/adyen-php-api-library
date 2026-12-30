<?php

namespace Adyen\Tests\Integration\Service\Checkout;

use Adyen\Model\Checkout\PaymentLinkRequest;
use Adyen\Model\Checkout\PaymentLinkResponse;
use Adyen\Model\Checkout\UpdatePaymentLinkRequest;
use Adyen\Service\Checkout\PaymentLinksApi;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use PHPUnit\Framework\AssertionFailedError;
use Throwable;

/**
 * Checkout PaymentLinksApi lifecycle tests (create, retrieve, and expire).
 */
class PaymentLinksApiTest extends BaseIntegrationTestCase
{
    /**
     * Creates a TEST payment link, retrieves it by ID, and expires it in cleanup.
     */
    public function testCreateRetrieveAndExpirePaymentLink(): void
    {
        $linksApi = $this->getPaymentLinksApi();
        $reference = $this->uniqueReference('checkout-link');
        $createRequest = (new PaymentLinkRequest())
            ->setMerchantAccount($this->getIntegrationConfig()->getMerchantAccount())
            ->setAmount($this->createTestAmount())
            ->setReference($reference)
            ->setCountryCode('NL')
            ->setDescription('PHP SDK integration test payment link');

        try {
            $created = $linksApi->paymentLinks($createRequest, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.paymentLinks', $exception);
            return;
        }

        $this->assertInstanceOf(PaymentLinkResponse::class, $created);
        $linkId = $created->getId();
        $this->assertNotNull($linkId);
        $this->assertNotSame('', trim($linkId));

        $failure = null;
        $operation = 'Checkout.getPaymentLink';
        try {
            $this->assertSame(PaymentLinkResponse::STATUS_ACTIVE, $created->getStatus());
            $this->assertSame($reference, $created->getReference(), 'Created payment link must preserve the reference.');
            $this->assertNotNull($created->getUrl());
            $this->assertNotSame('', trim($created->getUrl()));

            $retrieved = $linksApi->getPaymentLink($linkId);
            $this->assertInstanceOf(PaymentLinkResponse::class, $retrieved);
            $this->assertSame($linkId, $retrieved->getId());
            $this->assertSame($reference, $retrieved->getReference());
            $this->assertSame(PaymentLinkResponse::STATUS_ACTIVE, $retrieved->getStatus());
        } catch (Throwable $exception) {
            $failure = $exception;
        } finally {
            try {
                $expired = $linksApi->updatePaymentLink(
                    $linkId,
                    (new UpdatePaymentLinkRequest())->setStatus(UpdatePaymentLinkRequest::STATUS_EXPIRED)
                );
                $this->assertInstanceOf(PaymentLinkResponse::class, $expired);
                $this->assertSame($linkId, $expired->getId());
                $this->assertSame(PaymentLinkResponse::STATUS_EXPIRED, $expired->getStatus());
            } catch (Throwable $exception) {
                // Cleanup must not replace the failure that caused it to run.
                if ($failure === null) {
                    $failure = $exception;
                    $operation = 'Checkout.updatePaymentLink';
                }
            }
        }

        if ($failure instanceof AssertionFailedError) {
            throw $failure;
        }
        if ($failure !== null) {
            $this->failWithSanitizedException($operation, $failure);
        }
    }

    protected function getPaymentLinksApi(): PaymentLinksApi
    {
        return new PaymentLinksApi($this->getCheckoutConfiguration());
    }
}
