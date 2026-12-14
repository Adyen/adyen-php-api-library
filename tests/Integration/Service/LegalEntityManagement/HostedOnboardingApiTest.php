<?php

namespace Adyen\Tests\Integration\Service\LegalEntityManagement;

use Adyen\Model\LegalEntityManagement\OnboardingThemes;
use Adyen\Service\LegalEntityManagement\HostedOnboardingApi;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Throwable;

/**
 * Unattended TEST-environment Legal Entity Management HostedOnboardingApi read-only tests.
 */
class HostedOnboardingApiTest extends BaseIntegrationTestCase
{
    /**
     * Verifies listing hosted onboarding page themes returns an OnboardingThemes response.
     */
    public function testListHostedOnboardingPageThemes(): void
    {
        $service = new HostedOnboardingApi($this->getLegalEntityManagementConfiguration());

        try {
            $response = $service->listHostedOnboardingPageThemes();
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.listHostedOnboardingPageThemes', $exception);
            return;
        }

        $this->assertInstanceOf(OnboardingThemes::class, $response);
        $this->assertIsArray($response->getThemes());
    }
}
