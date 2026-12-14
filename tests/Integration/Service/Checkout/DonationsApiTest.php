<?php

namespace Adyen\Tests\Integration\Service\Checkout;

use Adyen\Model\Checkout\DonationCampaignsRequest;
use Adyen\Model\Checkout\DonationCampaignsResponse;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Adyen\Service\Checkout\DonationsApi;
use Throwable;

/**
 * Checkout DonationsApi read-only test.
 */
class DonationsApiTest extends BaseIntegrationTestCase
{
    public function testRetrieveDonationCampaigns(): void
    {
        $config = $this->getIntegrationConfig();
        $service = (new DonationsApi($this->getCheckoutConfiguration()));

        $request = (new DonationCampaignsRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setCurrency('EUR');

        try {
            $response = $service->donationCampaigns($request);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.donationCampaigns', $exception);
            return;
        }

        $this->assertInstanceOf(DonationCampaignsResponse::class, $response);
        $this->assertIsArray($response->getDonationCampaigns());
    }
}
