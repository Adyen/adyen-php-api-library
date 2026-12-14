<?php

namespace Adyen\Tests\Integration\Service\LegalEntityManagement;

use Adyen\Model\LegalEntityManagement\CalculateTermsOfServiceStatusResponse;
use Adyen\Service\LegalEntityManagement\TermsOfServiceApi;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Throwable;

/**
 * Unattended TEST-environment Legal Entity Management TermsOfServiceApi read-only tests.
 */
class TermsOfServiceApiTest extends BaseIntegrationTestCase
{
    /**
     * Verifies retrieving the Terms of Service status for the configured TEST legal entity.
     */
    public function testGetTermsOfServiceStatus(): void
    {
        $legalEntityId = $this->getIntegrationConfig()->getLegalEntityId();
        $service = new TermsOfServiceApi($this->getLegalEntityManagementConfiguration());

        try {
            $response = $service->getTermsOfServiceStatus($legalEntityId);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.getTermsOfServiceStatus', $exception);
            return;
        }

        $this->assertInstanceOf(CalculateTermsOfServiceStatusResponse::class, $response);
        $types = $response->getTermsOfServiceTypes();
        $this->assertIsArray($types);
        foreach ($types as $type) {
            $this->assertIsString($type);
            $this->assertNotSame('', trim($type));
        }
    }
}
