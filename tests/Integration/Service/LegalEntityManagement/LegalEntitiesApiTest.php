<?php

namespace Adyen\Tests\Integration\Service\LegalEntityManagement;

use Adyen\Model\LegalEntityManagement\Address;
use Adyen\Model\LegalEntityManagement\BusinessLines;
use Adyen\Model\LegalEntityManagement\Individual;
use Adyen\Model\LegalEntityManagement\LegalEntity;
use Adyen\Model\LegalEntityManagement\LegalEntityInfo;
use Adyen\Model\LegalEntityManagement\LegalEntityInfoRequiredType;
use Adyen\Model\LegalEntityManagement\Name;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Adyen\Service\LegalEntityManagement\LegalEntitiesApi;
use Throwable;

/**
 * Unattended TEST-environment Legal Entity Management (LEM) tests using the default Guzzle transport.
 *
 * Read-only tests use the configured TEST legalEntityId without modifying it.
 * Mutation tests create and update a dedicated synthetic test-owned legal entity
 * (LEM does not expose a hard-delete endpoint on TEST).
 */
class LegalEntitiesApiTest extends BaseIntegrationTestCase
{
    /**
     * Verifies retrieving the configured TEST legal entity returns its ID and a non-blank type.
     */
    public function testGetConfiguredLegalEntity(): void
    {
        $config = $this->getIntegrationConfig();
        $legalEntityId = $config->getLegalEntityId();
        $service = new LegalEntitiesApi($this->getLegalEntityManagementConfiguration());

        try {
            $response = $service->getLegalEntity($legalEntityId);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.getLegalEntity', $exception);
            return;
        }

        $this->assertInstanceOf(LegalEntity::class, $response);
        $this->assertSame($legalEntityId, $response->getId());
        $this->assertNotNull($response->getType());
        $this->assertNotSame('', trim($response->getType()));
    }

    /**
     * Verifies listing business lines under the configured TEST legal entity returns a BusinessLines response.
     */
    public function testGetBusinessLinesUnderConfiguredLegalEntity(): void
    {
        $config = $this->getIntegrationConfig();
        $legalEntityId = $config->getLegalEntityId();
        $service = new LegalEntitiesApi($this->getLegalEntityManagementConfiguration());

        try {
            $response = $service->getAllBusinessLinesUnderLegalEntity($legalEntityId);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.getAllBusinessLinesUnderLegalEntity', $exception);
            return;
        }

        $this->assertInstanceOf(BusinessLines::class, $response);
        $this->assertIsArray($response->getBusinessLines());
    }

    /**
     * Creates a synthetic individual legal entity on TEST, retrieves it, and verifies updating its name and reference.
     */
    public function testCreateRetrieveAndUpdateSyntheticIndividualLegalEntity(): void
    {
        $service = new LegalEntitiesApi($this->getLegalEntityManagementConfiguration());

        $initialReference = $this->uniqueReference('lem-ind');
        $updatedReference = $this->uniqueReference('lem-ind-upd');

        $name = (new Name())
            ->setFirstName('Synthetic')
            ->setLastName('Testuser');

        $address = (new Address())
            ->setCountry('NL')
            ->setCity('Amsterdam')
            ->setPostalCode('1011DJ')
            ->setStreet('Simon Carmiggeltstraat 6');

        $individual = (new Individual())
            ->setName($name)
            ->setResidentialAddress($address);

        $createRequest = (new LegalEntityInfoRequiredType())
            ->setType(LegalEntityInfoRequiredType::TYPE_INDIVIDUAL)
            ->setReference($initialReference)
            ->setIndividual($individual);

        try {
            $created = $service->createLegalEntity($createRequest, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.createLegalEntity', $exception);
            return;
        }

        $this->assertInstanceOf(LegalEntity::class, $created);
        $createdId = $created->getId();
        $this->assertNotNull($createdId);
        $this->assertNotSame('', trim($createdId));
        $this->assertSame(LegalEntityInfoRequiredType::TYPE_INDIVIDUAL, $created->getType());
        $this->assertSame($initialReference, $created->getReference());

        try {
            $retrieved = $service->getLegalEntity($createdId);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.getLegalEntity[created]', $exception);
            return;
        }

        $this->assertInstanceOf(LegalEntity::class, $retrieved);
        $this->assertSame($createdId, $retrieved->getId());
        $this->assertSame($initialReference, $retrieved->getReference());

        $updatedName = (new Name())
            ->setFirstName('Synthetic')
            ->setLastName('Updateduser');

        $updatedIndividual = (new Individual())
            ->setName($updatedName)
            ->setResidentialAddress($address);

        $updateRequest = (new LegalEntityInfo())
            ->setReference($updatedReference)
            ->setIndividual($updatedIndividual);

        try {
            $updated = $service->updateLegalEntity($createdId, $updateRequest, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('LEM.updateLegalEntity', $exception);
            return;
        }

        $this->assertInstanceOf(LegalEntity::class, $updated);
        $this->assertSame($createdId, $updated->getId());
        $this->assertSame($updatedReference, $updated->getReference());
        $this->assertNotNull($updated->getIndividual());
        $this->assertNotNull($updated->getIndividual()->getName());
        $this->assertSame('Updateduser', $updated->getIndividual()->getName()->getLastName());
    }
}
