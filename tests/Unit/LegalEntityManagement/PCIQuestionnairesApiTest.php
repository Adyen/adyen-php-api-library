<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\CalculatePciStatusRequest;
use Adyen\Model\LegalEntityManagement\CalculatePciStatusResponse;
use Adyen\Model\LegalEntityManagement\GeneratePciDescriptionRequest;
use Adyen\Model\LegalEntityManagement\GeneratePciDescriptionResponse;
use Adyen\Model\LegalEntityManagement\GetPciQuestionnaireInfosResponse;
use Adyen\Model\LegalEntityManagement\GetPciQuestionnaireResponse;
use Adyen\Model\LegalEntityManagement\PciDocumentInfo;
use Adyen\Model\LegalEntityManagement\PciSigningRequest;
use Adyen\Model\LegalEntityManagement\PciSigningResponse;
use Adyen\Service\LegalEntityManagement\PCIQuestionnairesApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class PCIQuestionnairesApiTest extends BaseTest
{
    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntitySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $service->calculatePciStatusOfLegalEntity(
            'LE123',
            new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/signingRequired',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntitySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createLiveConfiguration(), $client);

        $service->calculatePciStatusOfLegalEntity(
            'LE123',
            new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/signingRequired',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntitySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $request = (new CalculatePciStatusRequest())
            ->setAdditionalSalesChannels([CalculatePciStatusRequest::ADDITIONAL_SALES_CHANNELS_E_COMMERCE]);

        $response = $service->calculatePciStatusOfLegalEntity('LE123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->calculatePciStatusOfLegalEntityRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCalculatePciStatusResponse($response);
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntitySuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $params = $this->calculatePciStatusOfLegalEntityRequestData();
        $response = $service->calculatePciStatusOfLegalEntity('LE123', new CalculatePciStatusRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->calculatePciStatusOfLegalEntityRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCalculatePciStatusArray($response);
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntitySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->calculatePciStatusOfLegalEntity(
            'LE123',
            new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCalculatePciStatusArray($resultArray);
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntitySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->calculatePciStatusOfLegalEntityWithHttpInfo(
            'LE123',
            new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCalculatePciStatusResponse($response);
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntityAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->calculatePciStatusOfLegalEntityAsync(
            'LE123',
            new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCalculatePciStatusResponse($response);
    }

    /**
     * @dataProvider successCalculatePciStatusOfLegalEntityProvider
     */
    public function testCalculatePciStatusOfLegalEntityAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->calculatePciStatusOfLegalEntityAsyncWithHttpInfo(
            'LE123',
            new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCalculatePciStatusResponse($response);
    }

    public function testCalculatePciStatusOfLegalEntityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->calculatePciStatusOfLegalEntity(
                'LE123',
                new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCalculatePciStatusOfLegalEntityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->calculatePciStatusOfLegalEntityAsync(
                'LE123',
                new CalculatePciStatusRequest($this->calculatePciStatusOfLegalEntityRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCalculatePciStatusOfLegalEntityProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/pci-status-success.json', 200],
        ];
    }

    private function calculatePciStatusOfLegalEntityRequestData(): array
    {
        return [
            'additionalSalesChannels' => [
                'eCommerce',
            ],
        ];
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $service->generatePciQuestionnaire(
            'LE123',
            new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/generatePciTemplates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createLiveConfiguration(), $client);

        $service->generatePciQuestionnaire(
            'LE123',
            new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/generatePciTemplates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $request = (new GeneratePciDescriptionRequest())
            ->setAdditionalSalesChannels([GeneratePciDescriptionRequest::ADDITIONAL_SALES_CHANNELS_E_COMMERCE])
            ->setLanguage('en');

        $response = $service->generatePciQuestionnaire('LE123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->generatePciQuestionnaireRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGeneratePciDescriptionResponse($response);
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $params = $this->generatePciQuestionnaireRequestData();
        $response = $service->generatePciQuestionnaire('LE123', new GeneratePciDescriptionRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->generatePciQuestionnaireRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGeneratePciDescriptionArray($response);
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->generatePciQuestionnaire(
            'LE123',
            new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGeneratePciDescriptionArray($resultArray);
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generatePciQuestionnaireWithHttpInfo(
            'LE123',
            new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGeneratePciDescriptionResponse($response);
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->generatePciQuestionnaireAsync(
            'LE123',
            new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGeneratePciDescriptionResponse($response);
    }

    /**
     * @dataProvider successGeneratePciQuestionnaireProvider
     */
    public function testGeneratePciQuestionnaireAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->generatePciQuestionnaireAsyncWithHttpInfo(
            'LE123',
            new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGeneratePciDescriptionResponse($response);
    }

    public function testGeneratePciQuestionnaireOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->generatePciQuestionnaire(
                'LE123',
                new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGeneratePciQuestionnaireAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->generatePciQuestionnaireAsync(
                'LE123',
                new GeneratePciDescriptionRequest($this->generatePciQuestionnaireRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGeneratePciQuestionnaireProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/generate-pci-description-response-success.json', 200],
        ];
    }

    private function generatePciQuestionnaireRequestData(): array
    {
        return [
            'additionalSalesChannels' => [
                'eCommerce',
            ],
            'language' => 'en',
        ];
    }

    /**
     * @dataProvider successGetPciQuestionnaireProvider
     */
    public function testGetPciQuestionnaireSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $service->getPciQuestionnaire('LE123', 'pciid');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/pciid',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPciQuestionnaireProvider
     */
    public function testGetPciQuestionnaireSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createLiveConfiguration(), $client);

        $service->getPciQuestionnaire('LE123', 'pciid');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/pciid',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPciQuestionnaireProvider
     */
    public function testGetPciQuestionnaireSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->getPciQuestionnaire('LE123', 'pciid');
        $this->assertGetPciQuestionnaireResponse($response);
        $this->assertGetPciQuestionnaireArray($response);
    }

    /**
     * @dataProvider successGetPciQuestionnaireProvider
     */
    public function testGetPciQuestionnaireSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->getPciQuestionnaire('LE123', 'pciid');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetPciQuestionnaireArray($resultArray);
    }

    /**
     * @dataProvider successGetPciQuestionnaireProvider
     */
    public function testGetPciQuestionnaireSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPciQuestionnaireWithHttpInfo('LE123', 'pciid');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetPciQuestionnaireResponse($response);
    }

    /**
     * @dataProvider successGetPciQuestionnaireProvider
     */
    public function testGetPciQuestionnaireAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->getPciQuestionnaireAsync('LE123', 'pciid');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetPciQuestionnaireResponse($response);
    }

    public function testGetPciQuestionnaireOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->getPciQuestionnaire('LE123', 'pciid');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPciQuestionnaireAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->getPciQuestionnaireAsync('LE123', 'pciid')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPciQuestionnaireProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/get-pci-questionnaire-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetPciQuestionnaireDetailsProvider
     */
    public function testGetPciQuestionnaireDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $service->getPciQuestionnaireDetails('LE123');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPciQuestionnaireDetailsProvider
     */
    public function testGetPciQuestionnaireDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createLiveConfiguration(), $client);

        $service->getPciQuestionnaireDetails('LE123');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetPciQuestionnaireDetailsProvider
     */
    public function testGetPciQuestionnaireDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->getPciQuestionnaireDetails('LE123');
        $this->assertGetPciQuestionnaireInfosResponse($response);
        $this->assertGetPciQuestionnaireInfosArray($response);
    }

    /**
     * @dataProvider successGetPciQuestionnaireDetailsProvider
     */
    public function testGetPciQuestionnaireDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->getPciQuestionnaireDetails('LE123');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetPciQuestionnaireInfosArray($resultArray);
    }

    /**
     * @dataProvider successGetPciQuestionnaireDetailsProvider
     */
    public function testGetPciQuestionnaireDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getPciQuestionnaireDetailsWithHttpInfo('LE123');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetPciQuestionnaireInfosResponse($response);
    }

    /**
     * @dataProvider successGetPciQuestionnaireDetailsProvider
     */
    public function testGetPciQuestionnaireDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->getPciQuestionnaireDetailsAsync('LE123');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetPciQuestionnaireInfosResponse($response);
    }

    public function testGetPciQuestionnaireDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->getPciQuestionnaireDetails('LE123');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetPciQuestionnaireDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->getPciQuestionnaireDetailsAsync('LE123')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetPciQuestionnaireDetailsProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/get-pci-questionnaire-infos-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $service->signPciQuestionnaire('LE123', new PciSigningRequest($this->signPciQuestionnaireRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/signPciTemplates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createLiveConfiguration(), $client);

        $service->signPciQuestionnaire('LE123', new PciSigningRequest($this->signPciQuestionnaireRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/LE123/pciQuestionnaires/signPciTemplates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $request = (new PciSigningRequest())
            ->setPciTemplateReferences(['PCI_TEMPLATE_01'])
            ->setSignedBy('LE_SIGNER_01');

        $response = $service->signPciQuestionnaire('LE123', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->signPciQuestionnaireRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPciSigningResponse($response);
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $params = $this->signPciQuestionnaireRequestData();
        $response = $service->signPciQuestionnaire('LE123', new PciSigningRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->signPciQuestionnaireRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPciSigningArray($response);
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $response = $service->signPciQuestionnaire(
            'LE123',
            new PciSigningRequest($this->signPciQuestionnaireRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPciSigningArray($resultArray);
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->signPciQuestionnaireWithHttpInfo(
            'LE123',
            new PciSigningRequest($this->signPciQuestionnaireRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPciSigningResponse($response);
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->signPciQuestionnaireAsync(
            'LE123',
            new PciSigningRequest($this->signPciQuestionnaireRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPciSigningResponse($response);
    }

    /**
     * @dataProvider successSignPciQuestionnaireProvider
     */
    public function testSignPciQuestionnaireAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        $promise = $service->signPciQuestionnaireAsyncWithHttpInfo(
            'LE123',
            new PciSigningRequest($this->signPciQuestionnaireRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPciSigningResponse($response);
    }

    public function testSignPciQuestionnaireOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->signPciQuestionnaire('LE123', new PciSigningRequest($this->signPciQuestionnaireRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testSignPciQuestionnaireAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new PCIQuestionnairesApi($this->createConfiguration(), $client);

        try {
            $service->signPciQuestionnaireAsync(
                'LE123',
                new PciSigningRequest($this->signPciQuestionnaireRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successSignPciQuestionnaireProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/pci-signing-response-success.json', 200],
        ];
    }

    private function signPciQuestionnaireRequestData(): array
    {
        return [
            'pciTemplateReferences' => [
                'PCI_TEMPLATE_01',
            ],
            'signedBy' => 'LE_SIGNER_01',
        ];
    }

    private function assertCalculatePciStatusResponse(CalculatePciStatusResponse $response): void
    {
        self::assertInstanceOf(CalculatePciStatusResponse::class, $response);
        self::assertSame(true, $response->getSigningRequired());
    }

    private function assertCalculatePciStatusArray(array|CalculatePciStatusResponse $response): void
    {
        self::assertSame(true, $response['signingRequired']);
    }

    private function assertGeneratePciDescriptionResponse(GeneratePciDescriptionResponse $response): void
    {
        self::assertInstanceOf(GeneratePciDescriptionResponse::class, $response);
        self::assertSame('dGVzdA==', $response->getContent());
        self::assertSame('en', $response->getLanguage());
        $pciTemplateReferences = $response->getPciTemplateReferences();
        self::assertCount(1, $pciTemplateReferences);
        self::assertSame('PCI_TEMPLATE_01', $pciTemplateReferences[0]);
    }

    private function assertGeneratePciDescriptionArray(array|GeneratePciDescriptionResponse $response): void
    {
        self::assertSame('dGVzdA==', $response['content']);
        self::assertSame('en', $response['language']);
        $pciTemplateReferences = $response['pciTemplateReferences'];
        self::assertCount(1, $pciTemplateReferences);
        self::assertSame('PCI_TEMPLATE_01', $pciTemplateReferences[0]);
    }

    private function assertGetPciQuestionnaireResponse(GetPciQuestionnaireResponse $response): void
    {
        self::assertInstanceOf(GetPciQuestionnaireResponse::class, $response);
        self::assertSame('dGVzdA==', $response->getContent());
        self::assertSame('PCI_01', $response->getId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getCreatedAt());
        self::assertEquals(new DateTime('2027-01-24T14:59:11+01:00'), $response->getValidUntil());
    }

    private function assertGetPciQuestionnaireArray(array|GetPciQuestionnaireResponse $response): void
    {
        self::assertSame('dGVzdA==', $response['content']);
        self::assertSame('PCI_01', $response['id']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $response['createdAt']);
            self::assertSame('2027-01-24T14:59:11+01:00', $response['validUntil']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['createdAt']);
            self::assertEquals(new DateTime('2027-01-24T14:59:11+01:00'), $response['validUntil']);
        }
    }

    private function assertGetPciQuestionnaireInfosResponse(GetPciQuestionnaireInfosResponse $response): void
    {
        self::assertInstanceOf(GetPciQuestionnaireInfosResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(PciDocumentInfo::class, $dataItem);
        self::assertSame('PCI_01', $dataItem->getId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getCreatedAt());
        self::assertEquals(new DateTime('2027-01-24T14:59:11+01:00'), $dataItem->getValidUntil());
    }

    private function assertGetPciQuestionnaireInfosArray(array|GetPciQuestionnaireInfosResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('PCI_01', $dataItem['id']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $dataItem['createdAt']);
            self::assertSame('2027-01-24T14:59:11+01:00', $dataItem['validUntil']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['createdAt']);
            self::assertEquals(new DateTime('2027-01-24T14:59:11+01:00'), $dataItem['validUntil']);
        }
    }

    private function assertPciSigningResponse(PciSigningResponse $response): void
    {
        self::assertInstanceOf(PciSigningResponse::class, $response);
        $pciQuestionnaireIds = $response->getPciQuestionnaireIds();
        self::assertCount(1, $pciQuestionnaireIds);
        self::assertSame('PCI_01', $pciQuestionnaireIds[0]);
        self::assertSame('LE_SIGNER_01', $response->getSignedBy());
    }

    private function assertPciSigningArray(array|PciSigningResponse $response): void
    {
        $pciQuestionnaireIds = $response['pciQuestionnaireIds'];
        self::assertCount(1, $pciQuestionnaireIds);
        self::assertSame('PCI_01', $pciQuestionnaireIds[0]);
        self::assertSame('LE_SIGNER_01', $response['signedBy']);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }
}
