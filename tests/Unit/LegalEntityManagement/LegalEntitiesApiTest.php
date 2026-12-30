<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\Address;
use Adyen\Model\LegalEntityManagement\BirthData;
use Adyen\Model\LegalEntityManagement\BusinessLine;
use Adyen\Model\LegalEntityManagement\BusinessLines;
use Adyen\Model\LegalEntityManagement\CapabilityProblem;
use Adyen\Model\LegalEntityManagement\CapabilityProblemEntity;
use Adyen\Model\LegalEntityManagement\DataReviewConfirmationResponse;
use Adyen\Model\LegalEntityManagement\IdentificationData;
use Adyen\Model\LegalEntityManagement\Individual;
use Adyen\Model\LegalEntityManagement\LegalEntity;
use Adyen\Model\LegalEntityManagement\LegalEntityAssociation;
use Adyen\Model\LegalEntityManagement\LegalEntityInfo;
use Adyen\Model\LegalEntityManagement\LegalEntityInfoRequiredType;
use Adyen\Model\LegalEntityManagement\Name;
use Adyen\Model\LegalEntityManagement\Organization;
use Adyen\Model\LegalEntityManagement\RemediatingAction;
use Adyen\Model\LegalEntityManagement\SourceOfFunds;
use Adyen\Model\LegalEntityManagement\TaxInformation;
use Adyen\Model\LegalEntityManagement\Trust;
use Adyen\Model\LegalEntityManagement\UndefinedBeneficiary;
use Adyen\Model\LegalEntityManagement\UnincorporatedPartnership;
use Adyen\Model\LegalEntityManagement\VerificationError;
use Adyen\Model\LegalEntityManagement\VerificationErrors;
use Adyen\Model\LegalEntityManagement\WebData;
use Adyen\RequestOptions;
use Adyen\Tests\Unit\ApiExceptionScenario;
use GuzzleHttp\Client;
use Adyen\Service\LegalEntityManagement\LegalEntitiesApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class LegalEntitiesApiTest extends BaseTest
{
    /**
     * @dataProvider residentialAddressIndicatorProvider
     */
    public function testResidentialAddressIndicatorSerializesFromArray(
        string $modelClass,
        string $entityType,
        array $data,
        string $expectedJson
    ): void {
        $model = new $modelClass($data);

        self::assertSame($data['residentialAddressIndicator'] ?? null, $model->getResidentialAddressIndicator());
        $this->assertResidentialAddressIndicatorRequest($model, $entityType, $expectedJson);
    }

    /**
     * @dataProvider residentialAddressIndicatorProvider
     */
    public function testResidentialAddressIndicatorSerializesFromSetter(
        string $modelClass,
        string $entityType,
        array $data,
        string $expectedJson
    ): void {
        $model = new $modelClass();
        if (array_key_exists('residentialAddressIndicator', $data)) {
            $model->setResidentialAddressIndicator($data['residentialAddressIndicator']);
        }

        self::assertSame($data['residentialAddressIndicator'] ?? null, $model->getResidentialAddressIndicator());
        $this->assertResidentialAddressIndicatorRequest($model, $entityType, $expectedJson);
    }

    public static function residentialAddressIndicatorProvider(): array
    {
        return [
            'organization true' => [
                Organization::class, LegalEntityInfoRequiredType::TYPE_ORGANIZATION,
                ['residentialAddressIndicator' => true],
                '{"type":"organization","organization":{"residentialAddressIndicator":true}}',
            ],
            'organization false' => [
                Organization::class, LegalEntityInfoRequiredType::TYPE_ORGANIZATION,
                ['residentialAddressIndicator' => false],
                '{"type":"organization","organization":{"residentialAddressIndicator":false}}',
            ],
            'organization omitted' => [
                Organization::class, LegalEntityInfoRequiredType::TYPE_ORGANIZATION, [],
                '{"type":"organization","organization":{}}',
            ],
            'organization explicit null' => [
                Organization::class, LegalEntityInfoRequiredType::TYPE_ORGANIZATION,
                ['residentialAddressIndicator' => null],
                '{"type":"organization","organization":{"residentialAddressIndicator":null}}',
            ],
            'partnership true' => [
                UnincorporatedPartnership::class, LegalEntityInfoRequiredType::TYPE_UNINCORPORATED_PARTNERSHIP,
                ['residentialAddressIndicator' => true],
                '{"type":"unincorporatedPartnership",'
                    . '"unincorporatedPartnership":{"residentialAddressIndicator":true}}',
            ],
            'partnership false' => [
                UnincorporatedPartnership::class, LegalEntityInfoRequiredType::TYPE_UNINCORPORATED_PARTNERSHIP,
                ['residentialAddressIndicator' => false],
                '{"type":"unincorporatedPartnership",'
                    . '"unincorporatedPartnership":{"residentialAddressIndicator":false}}',
            ],
            'partnership omitted' => [
                UnincorporatedPartnership::class, LegalEntityInfoRequiredType::TYPE_UNINCORPORATED_PARTNERSHIP, [],
                '{"type":"unincorporatedPartnership","unincorporatedPartnership":{}}',
            ],
            'partnership explicit null' => [
                UnincorporatedPartnership::class, LegalEntityInfoRequiredType::TYPE_UNINCORPORATED_PARTNERSHIP,
                ['residentialAddressIndicator' => null],
                '{"type":"unincorporatedPartnership",'
                    . '"unincorporatedPartnership":{"residentialAddressIndicator":null}}',
            ],
        ];
    }

    private function assertResidentialAddressIndicatorRequest(
        Organization|UnincorporatedPartnership $model,
        string $entityType,
        string $expectedJson
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/create-legal-entity-response.json',
            200,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);
        $request = (new LegalEntityInfoRequiredType())->setType($entityType);
        if ($model instanceof Organization) {
            $request->setOrganization($model);
        } else {
            $request->setUnincorporatedPartnership($model);
        }

        $service->createLegalEntity($request);

        self::assertJsonStringEqualsJsonString($expectedJson, (string) $container[0]['request']->getBody());
    }
    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->checkLegalEntitysVerificationErrors('id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/checkVerificationErrors',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->checkLegalEntitysVerificationErrors('id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/checkVerificationErrors',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->checkLegalEntitysVerificationErrors('id');
        $this->assertVerificationErrorsResponse($response);
        $this->assertVerificationErrorsArray($response);
    }

    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->checkLegalEntitysVerificationErrors('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertVerificationErrorsArray($resultArray);
    }

    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->checkLegalEntitysVerificationErrorsWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertVerificationErrorsResponse($response);
    }

    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->checkLegalEntitysVerificationErrorsAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertVerificationErrorsResponse($response);
    }

    /**
     * @dataProvider successCheckLegalEntitysVerificationErrorsProvider
     */
    public function testCheckLegalEntitysVerificationErrorsAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->checkLegalEntitysVerificationErrorsAsyncWithHttpInfo('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertVerificationErrorsResponse($response);
    }

    public function testCheckLegalEntitysVerificationErrorsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->checkLegalEntitysVerificationErrors('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCheckLegalEntitysVerificationErrorsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->checkLegalEntitysVerificationErrorsAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCheckLegalEntitysVerificationErrorsProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/verification-errors-success.json', 200],
        ];
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->confirmDataReview('id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/confirmDataReview',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->confirmDataReview('id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/confirmDataReview',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->confirmDataReview('id');
        $this->assertDataReviewConfirmationResponse($response);
        $this->assertDataReviewConfirmationArray($response);
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->confirmDataReview('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDataReviewConfirmationArray($resultArray);
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->confirmDataReviewWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDataReviewConfirmationResponse($response);
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->confirmDataReviewAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDataReviewConfirmationResponse($response);
    }

    /**
     * @dataProvider successConfirmDataReviewProvider
     */
    public function testConfirmDataReviewAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->confirmDataReviewAsyncWithHttpInfo('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDataReviewConfirmationResponse($response);
    }

    public function testConfirmDataReviewOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->confirmDataReview('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testConfirmDataReviewAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->confirmDataReviewAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successConfirmDataReviewProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/data-review-confirmation-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntitySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->createLegalEntity(new LegalEntityInfoRequiredType($this->createLegalEntityRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntitySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->createLegalEntity(new LegalEntityInfoRequiredType($this->createLegalEntityRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntitySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $residentialAddress = (new Address())
            ->setCity('Sydney')
            ->setCountry('AU')
            ->setPostalCode('1122')
            ->setStateOrProvince('NSW')
            ->setStreet('Winfield Avenue')
            ->setStreet2('12');

        $name = (new Name())
            ->setFirstName('Shelly')
            ->setLastName('Eller');

        $identificationData = (new IdentificationData())
            ->setIssuerState('NSW')
            ->setNumber('1234567891')
            ->setType(IdentificationData::TYPE_DRIVERS_LICENSE)
            ->setCardNumber('112327');

        $birthData = (new BirthData())
            ->setDateOfBirth('1991-01-01');

        $individual = (new Individual())
            ->setResidentialAddress($residentialAddress)
            ->setName($name)
            ->setIdentificationData($identificationData)
            ->setBirthData($birthData)
            ->setEmail('s.hopper @example.com');

        $request = (new LegalEntityInfoRequiredType())
            ->setType(LegalEntityInfoRequiredType::TYPE_INDIVIDUAL)
            ->setIndividual($individual);

        $response = $service->createLegalEntity($request);

        self::assertJsonStringEqualsJsonString(
            file_get_contents('tests/Resources/LegalEntityManagement/create-legal-entity-request.json'),
            (string) $container[0]['request']->getBody()
        );
        $this->assertLegalEntityResponse($response);
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntitySuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $params = $this->createLegalEntityRequestData();
        $response = $service->createLegalEntity(new LegalEntityInfoRequiredType($params));

        self::assertJsonStringEqualsJsonString(
            file_get_contents('tests/Resources/LegalEntityManagement/create-legal-entity-request.json'),
            (string) $container[0]['request']->getBody()
        );
        $this->assertLegalEntityArray($response);
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntitySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->createLegalEntity(
            new LegalEntityInfoRequiredType($this->createLegalEntityRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertLegalEntityArray($resultArray);
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntitySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createLegalEntityWithHttpInfo(
            new LegalEntityInfoRequiredType($this->createLegalEntityRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertLegalEntityResponse($response);
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntityAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->createLegalEntityAsync(
            new LegalEntityInfoRequiredType($this->createLegalEntityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertLegalEntityResponse($response);
    }

    /**
     * @dataProvider successCreateLegalEntityProvider
     */
    public function testCreateLegalEntityAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->createLegalEntityAsyncWithHttpInfo(
            new LegalEntityInfoRequiredType($this->createLegalEntityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertLegalEntityResponse($response);
    }

    public function testCreateLegalEntityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->createLegalEntity(new LegalEntityInfoRequiredType($this->createLegalEntityRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateLegalEntityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->createLegalEntityAsync(
                new LegalEntityInfoRequiredType($this->createLegalEntityRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateLegalEntityProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/create-legal-entity-response.json', 200],
        ];
    }

    private function createLegalEntityRequestData(): array
    {
        return [
            'type' => 'individual',
            'individual' => [
                'residentialAddress' => [
                    'city' => 'Sydney',
                    'country' => 'AU',
                    'postalCode' => '1122',
                    'stateOrProvince' => 'NSW',
                    'street' => 'Winfield Avenue',
                    'street2' => '12',
                ],
                'name' => [
                    'firstName' => 'Shelly',
                    'lastName' => 'Eller',
                ],
                'identificationData' => [
                    'issuerState' => 'NSW',
                    'number' => '1234567891',
                    'type' => 'driversLicense',
                    'cardNumber' => '112327',
                ],
                'birthData' => [
                    'dateOfBirth' => '1991-01-01',
                ],
                'email' => 's.hopper @example.com',
            ],
        ];
    }

    /**
     * @dataProvider successGetAllBusinessLinesUnderLegalEntityProvider
     */
    public function testGetAllBusinessLinesUnderLegalEntitySendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->getAllBusinessLinesUnderLegalEntity('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/businessLines',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllBusinessLinesUnderLegalEntityProvider
     */
    public function testGetAllBusinessLinesUnderLegalEntitySendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->getAllBusinessLinesUnderLegalEntity('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/businessLines',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllBusinessLinesUnderLegalEntityProvider
     */
    public function testGetAllBusinessLinesUnderLegalEntitySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->getAllBusinessLinesUnderLegalEntity('id');
        $this->assertBusinessLinesResponse($response);
        $this->assertBusinessLinesArray($response);
    }

    /**
     * @dataProvider successGetAllBusinessLinesUnderLegalEntityProvider
     */
    public function testGetAllBusinessLinesUnderLegalEntitySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->getAllBusinessLinesUnderLegalEntity('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBusinessLinesArray($resultArray);
    }

    /**
     * @dataProvider successGetAllBusinessLinesUnderLegalEntityProvider
     */
    public function testGetAllBusinessLinesUnderLegalEntitySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllBusinessLinesUnderLegalEntityWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBusinessLinesResponse($response);
    }

    /**
     * @dataProvider successGetAllBusinessLinesUnderLegalEntityProvider
     */
    public function testGetAllBusinessLinesUnderLegalEntityAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->getAllBusinessLinesUnderLegalEntityAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBusinessLinesResponse($response);
    }

    public function testGetAllBusinessLinesUnderLegalEntityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->getAllBusinessLinesUnderLegalEntity('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllBusinessLinesUnderLegalEntityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->getAllBusinessLinesUnderLegalEntityAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllBusinessLinesUnderLegalEntityProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/business-lines-under-entity.json', 200],
        ];
    }

    /**
     * @dataProvider successGetLegalEntityProvider
     */
    public function testGetLegalEntitySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->getLegalEntity('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetLegalEntityProvider
     */
    public function testGetLegalEntitySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->getLegalEntity('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetLegalEntityProvider
     */
    public function testGetLegalEntitySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->getLegalEntity('id');
        $this->assertLegalEntityResponse($response);
        $this->assertLegalEntityArray($response);
    }

    /**
     * @dataProvider successGetLegalEntityProvider
     */
    public function testGetLegalEntitySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->getLegalEntity('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertLegalEntityArray($resultArray);
    }

    /**
     * @dataProvider successGetLegalEntityProvider
     */
    public function testGetLegalEntitySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getLegalEntityWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertLegalEntityResponse($response);
    }

    /**
     * @dataProvider successGetLegalEntityProvider
     */
    public function testGetLegalEntityAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->getLegalEntityAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertLegalEntityResponse($response);
    }

    public function testGetLegalEntityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->getLegalEntity('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetLegalEntityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->getLegalEntityAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetLegalEntityProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/create-legal-entity-response.json', 200],
        ];
    }

    public function testRequestPeriodicReviewSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            200,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->requestPeriodicReview('id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id/requestPeriodicReview',
            (string) $request->getUri()
        );
    }

    public function testRequestPeriodicReviewSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            200,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->requestPeriodicReview('id');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id/requestPeriodicReview',
            (string) $request->getUri()
        );
    }

    public function testRequestPeriodicReviewSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            200
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->requestPeriodicReviewWithHttpInfo('id');

        self::assertSame(200, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testRequestPeriodicReviewOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->requestPeriodicReview('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRequestPeriodicReviewAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->requestPeriodicReviewAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntitySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->updateLegalEntity('id', new LegalEntityInfo($this->updateLegalEntityRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntitySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createLiveConfiguration(), $client);

        $service->updateLegalEntity('id', new LegalEntityInfo($this->updateLegalEntityRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/legalEntities/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntitySuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $entityAssociation = (new LegalEntityAssociation())
            ->setLegalEntityId('LE00000000000000000000002')
            ->setType(LegalEntityAssociation::TYPE_SETTLOR)
            ->setEntityType('individual')
            ->setSettlorExemptionReason(['deceased', 'professionalServiceProvider']);

        $request = (new LegalEntityInfo())
            ->setEntityAssociations([$entityAssociation]);

        $response = $service->updateLegalEntity('id', $request);

        self::assertJsonStringEqualsJsonString(
            file_get_contents('tests/Resources/LegalEntityManagement/update-legal-entity-request.json'),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateLegalEntityResponse($response);
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntitySuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $params = $this->updateLegalEntityRequestData();
        $response = $service->updateLegalEntity('id', new LegalEntityInfo($params));

        self::assertJsonStringEqualsJsonString(
            file_get_contents('tests/Resources/LegalEntityManagement/update-legal-entity-request.json'),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUpdateLegalEntityArray($response);
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntitySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $response = $service->updateLegalEntity('id', new LegalEntityInfo($this->updateLegalEntityRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUpdateLegalEntityArray($resultArray);
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntitySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateLegalEntityWithHttpInfo(
            'id',
            new LegalEntityInfo($this->updateLegalEntityRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateLegalEntityResponse($response);
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntityAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->updateLegalEntityAsync(
            'id',
            new LegalEntityInfo($this->updateLegalEntityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUpdateLegalEntityResponse($response);
    }

    /**
     * @dataProvider successUpdateLegalEntityProvider
     */
    public function testUpdateLegalEntityAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $promise = $service->updateLegalEntityAsyncWithHttpInfo(
            'id',
            new LegalEntityInfo($this->updateLegalEntityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUpdateLegalEntityResponse($response);
    }

    public function testUpdateLegalEntityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->updateLegalEntity('id', new LegalEntityInfo($this->updateLegalEntityRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateLegalEntityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        try {
            $service->updateLegalEntityAsync('id', new LegalEntityInfo($this->updateLegalEntityRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateLegalEntityProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/update-legal-entity-response.json', 200],
        ];
    }

    private function updateLegalEntityRequestData(): array
    {
        return [
            'entityAssociations' => [
                [
                    'legalEntityId' => 'LE00000000000000000000002',
                    'type' => 'settlor',
                    'entityType' => 'individual',
                    'settlorExemptionReason' => [
                        'deceased',
                        'professionalServiceProvider',
                    ],
                ],
            ],
        ];
    }

    private function assertVerificationErrorsResponse(VerificationErrors $response): void
    {
        self::assertInstanceOf(VerificationErrors::class, $response);
        $problems = $response->getProblems();
        self::assertCount(1, $problems);
        $problem = $problems[0];
        self::assertInstanceOf(CapabilityProblem::class, $problem);
        $entity = $problem->getEntity();
        self::assertInstanceOf(CapabilityProblemEntity::class, $entity);
        self::assertSame('LE123', $entity->getId());
        self::assertSame(CapabilityProblemEntity::TYPE_LEGAL_ENTITY, $entity->getType());
        $verificationErrors = $problem->getVerificationErrors();
        self::assertCount(1, $verificationErrors);
        $verificationError = $verificationErrors[0];
        self::assertInstanceOf(VerificationError::class, $verificationError);
        self::assertSame('1_100', $verificationError->getCode());
        self::assertSame('Required information is missing', $verificationError->getMessage());
        self::assertSame(VerificationError::TYPE_DATA_MISSING, $verificationError->getType());
        $capabilities = $verificationError->getCapabilities();
        self::assertCount(1, $capabilities);
        self::assertSame(VerificationError::CAPABILITIES_RECEIVE_PAYMENTS, $capabilities[0]);
        $remediatingActions = $verificationError->getRemediatingActions();
        self::assertCount(1, $remediatingActions);
        $remediatingAction = $remediatingActions[0];
        self::assertInstanceOf(RemediatingAction::class, $remediatingAction);
        self::assertSame('1_100', $remediatingAction->getCode());
        self::assertSame('Provide the missing information', $remediatingAction->getMessage());
    }

    private function assertVerificationErrorsArray(array|VerificationErrors $response): void
    {
        $problems = $response['problems'];
        self::assertCount(1, $problems);
        $problem = $problems[0];
        $entity = $problem['entity'];
        self::assertSame('LE123', $entity['id']);
        self::assertSame(CapabilityProblemEntity::TYPE_LEGAL_ENTITY, $entity['type']);
        $verificationErrors = $problem['verificationErrors'];
        self::assertCount(1, $verificationErrors);
        $verificationError = $verificationErrors[0];
        self::assertSame('1_100', $verificationError['code']);
        self::assertSame('Required information is missing', $verificationError['message']);
        self::assertSame(VerificationError::TYPE_DATA_MISSING, $verificationError['type']);
        $capabilities = $verificationError['capabilities'];
        self::assertCount(1, $capabilities);
        self::assertSame(VerificationError::CAPABILITIES_RECEIVE_PAYMENTS, $capabilities[0]);
        $remediatingActions = $verificationError['remediatingActions'];
        self::assertCount(1, $remediatingActions);
        $remediatingAction = $remediatingActions[0];
        self::assertSame('1_100', $remediatingAction['code']);
        self::assertSame('Provide the missing information', $remediatingAction['message']);
    }

    private function assertDataReviewConfirmationResponse(DataReviewConfirmationResponse $response): void
    {
        self::assertInstanceOf(DataReviewConfirmationResponse::class, $response);
        self::assertSame('2026-01-24T14:59:11+01:00', $response->getDataReviewedAt());
    }

    private function assertDataReviewConfirmationArray(array|DataReviewConfirmationResponse $response): void
    {
        self::assertSame('2026-01-24T14:59:11+01:00', $response['dataReviewedAt']);
    }

    private function assertLegalEntityResponse(LegalEntity $response): void
    {
        self::assertInstanceOf(LegalEntity::class, $response);
        $individual = $response->getIndividual();
        self::assertInstanceOf(Individual::class, $individual);
        self::assertSame('s.hopper @example.com', $individual->getEmail());
        $birthData = $individual->getBirthData();
        self::assertInstanceOf(BirthData::class, $birthData);
        self::assertSame('1991-01-01', $birthData->getDateOfBirth());
        $identificationData = $individual->getIdentificationData();
        self::assertInstanceOf(IdentificationData::class, $identificationData);
        self::assertSame('112327', $identificationData->getCardNumber());
        self::assertSame('NSW', $identificationData->getIssuerState());
        self::assertSame('1234567891', $identificationData->getNumber());
        self::assertSame(IdentificationData::TYPE_DRIVERS_LICENSE, $identificationData->getType());
        $name = $individual->getName();
        self::assertInstanceOf(Name::class, $name);
        self::assertSame('Shelly', $name->getFirstName());
        self::assertSame('Eller', $name->getLastName());
        $residentialAddress = $individual->getResidentialAddress();
        self::assertInstanceOf(Address::class, $residentialAddress);
        self::assertSame('Sydney', $residentialAddress->getCity());
        self::assertSame('AU', $residentialAddress->getCountry());
        self::assertSame('1122', $residentialAddress->getPostalCode());
        self::assertSame('NSW', $residentialAddress->getStateOrProvince());
        self::assertSame('Winfield Avenue', $residentialAddress->getStreet());
        self::assertSame('12', $residentialAddress->getStreet2());
        self::assertSame(LegalEntity::TYPE_INDIVIDUAL, $response->getType());
        self::assertSame('LE00000000000000000000001', $response->getId());
    }

    private function assertLegalEntityArray(array|LegalEntity $response): void
    {
        $individual = $response['individual'];
        self::assertSame('s.hopper @example.com', $individual['email']);
        $birthData = $individual['birthData'];
        self::assertSame('1991-01-01', $birthData['dateOfBirth']);
        $identificationData = $individual['identificationData'];
        self::assertSame('112327', $identificationData['cardNumber']);
        self::assertSame('NSW', $identificationData['issuerState']);
        self::assertSame('1234567891', $identificationData['number']);
        self::assertSame(IdentificationData::TYPE_DRIVERS_LICENSE, $identificationData['type']);
        $name = $individual['name'];
        self::assertSame('Shelly', $name['firstName']);
        self::assertSame('Eller', $name['lastName']);
        $residentialAddress = $individual['residentialAddress'];
        self::assertSame('Sydney', $residentialAddress['city']);
        self::assertSame('AU', $residentialAddress['country']);
        self::assertSame('1122', $residentialAddress['postalCode']);
        self::assertSame('NSW', $residentialAddress['stateOrProvince']);
        self::assertSame('Winfield Avenue', $residentialAddress['street']);
        self::assertSame('12', $residentialAddress['street2']);
        self::assertSame(LegalEntity::TYPE_INDIVIDUAL, $response['type']);
        self::assertSame('LE00000000000000000000001', $response['id']);
    }

    private function assertBusinessLinesResponse(BusinessLines $response): void
    {
        self::assertInstanceOf(BusinessLines::class, $response);
        $businessLines = $response->getBusinessLines();
        self::assertCount(2, $businessLines);
        $businessLine = $businessLines[0];
        self::assertInstanceOf(BusinessLine::class, $businessLine);
        self::assertSame(BusinessLine::SERVICE_BANKING, $businessLine->getService());
        self::assertSame('55', $businessLine->getIndustryCode());
        self::assertSame('YOUR_LEGAL_ENTITY', $businessLine->getLegalEntityId());
        $sourceOfFunds = $businessLine->getSourceOfFunds();
        self::assertInstanceOf(SourceOfFunds::class, $sourceOfFunds);
        self::assertSame(false, $sourceOfFunds->getAdyenProcessedFunds());
        self::assertSame('Funds from my flower shop business', $sourceOfFunds->getDescription());
        self::assertSame(SourceOfFunds::TYPE_BUSINESS, $sourceOfFunds->getType());
        $webData = $businessLine->getWebData();
        self::assertCount(1, $webData);
        $webDataItem = $webData[0];
        self::assertInstanceOf(WebData::class, $webDataItem);
        self::assertSame('https://www.adyen.com', $webDataItem->getWebAddress());
        self::assertSame('SE577HA334222K5H8V87B3BPU', $webDataItem->getWebAddressId());
        self::assertSame('SE322JV223222F5GVGMLNB83F', $businessLine->getId());
        $businessLine2 = $businessLines[1];
        self::assertInstanceOf(BusinessLine::class, $businessLine2);
        self::assertSame(BusinessLine::SERVICE_PAYMENT_PROCESSING, $businessLine2->getService());
        self::assertSame('339E', $businessLine2->getIndustryCode());
        self::assertSame('YOUR_LEGAL_ENTITY', $businessLine2->getLegalEntityId());
        $salesChannels = $businessLine2->getSalesChannels();
        self::assertCount(2, $salesChannels);
        self::assertSame('eCommerce', $salesChannels[0]);
        self::assertSame('ecomMoto', $salesChannels[1]);
        $webData2 = $businessLine2->getWebData();
        self::assertCount(1, $webData2);
        $webDataItem2 = $webData2[0];
        self::assertInstanceOf(WebData::class, $webDataItem2);
        self::assertSame('https://yoururl.com', $webDataItem2->getWebAddress());
        self::assertSame('SE908HJ723222F5GVGPNR55YH', $webDataItem2->getWebAddressId());
        self::assertSame('SE322JV223222F5GVGPNRB9GJ', $businessLine2->getId());
    }

    private function assertBusinessLinesArray(array|BusinessLines $response): void
    {
        $businessLines = $response['businessLines'];
        self::assertCount(2, $businessLines);
        $businessLine = $businessLines[0];
        self::assertSame(BusinessLine::SERVICE_BANKING, $businessLine['service']);
        self::assertSame('55', $businessLine['industryCode']);
        self::assertSame('YOUR_LEGAL_ENTITY', $businessLine['legalEntityId']);
        $sourceOfFunds = $businessLine['sourceOfFunds'];
        self::assertSame(false, $sourceOfFunds['adyenProcessedFunds']);
        self::assertSame('Funds from my flower shop business', $sourceOfFunds['description']);
        self::assertSame(SourceOfFunds::TYPE_BUSINESS, $sourceOfFunds['type']);
        $webData = $businessLine['webData'];
        self::assertCount(1, $webData);
        $webDataItem = $webData[0];
        self::assertSame('https://www.adyen.com', $webDataItem['webAddress']);
        self::assertSame('SE577HA334222K5H8V87B3BPU', $webDataItem['webAddressId']);
        self::assertSame('SE322JV223222F5GVGMLNB83F', $businessLine['id']);
        $businessLine2 = $businessLines[1];
        self::assertSame(BusinessLine::SERVICE_PAYMENT_PROCESSING, $businessLine2['service']);
        self::assertSame('339E', $businessLine2['industryCode']);
        self::assertSame('YOUR_LEGAL_ENTITY', $businessLine2['legalEntityId']);
        $salesChannels = $businessLine2['salesChannels'];
        self::assertCount(2, $salesChannels);
        self::assertSame('eCommerce', $salesChannels[0]);
        self::assertSame('ecomMoto', $salesChannels[1]);
        $webData2 = $businessLine2['webData'];
        self::assertCount(1, $webData2);
        $webDataItem2 = $webData2[0];
        self::assertSame('https://yoururl.com', $webDataItem2['webAddress']);
        self::assertSame('SE908HJ723222F5GVGPNR55YH', $webDataItem2['webAddressId']);
        self::assertSame('SE322JV223222F5GVGPNRB9GJ', $businessLine2['id']);
    }

    private function assertUpdateLegalEntityResponse(LegalEntity $response): void
    {
        self::assertInstanceOf(LegalEntity::class, $response);
        $entityAssociations = $response->getEntityAssociations();
        self::assertCount(1, $entityAssociations);
        $entityAssociation = $entityAssociations[0];
        self::assertInstanceOf(LegalEntityAssociation::class, $entityAssociation);
        self::assertSame('LE00000000000000000000001', $entityAssociation->getAssociatorId());
        self::assertSame('LE00000000000000000000002', $entityAssociation->getLegalEntityId());
        self::assertSame(LegalEntityAssociation::TYPE_SETTLOR, $entityAssociation->getType());
        self::assertSame('individual', $entityAssociation->getEntityType());
        $settlorExemptionReason = $entityAssociation->getSettlorExemptionReason();
        self::assertCount(2, $settlorExemptionReason);
        self::assertSame('deceased', $settlorExemptionReason[0]);
        self::assertSame('professionalServiceProvider', $settlorExemptionReason[1]);
        $trust = $response->getTrust();
        self::assertInstanceOf(Trust::class, $trust);
        self::assertSame('Example Trust', $trust->getName());
        self::assertSame(Trust::TYPE_FIXED_UNIT_TRUST, $trust->getType());
        self::assertSame('West\'s Store', $trust->getDoingBusinessAs());
        self::assertSame('AU', $trust->getCountryOfGoverningLaw());
        $taxInformation = $trust->getTaxInformation();
        self::assertCount(1, $taxInformation);
        $taxInformationItem = $taxInformation[0];
        self::assertInstanceOf(TaxInformation::class, $taxInformationItem);
        self::assertSame('AU', $taxInformationItem->getCountry());
        self::assertSame('ABN', $taxInformationItem->getType());
        self::assertSame('12345678901', $taxInformationItem->getNumber());
        $registeredAddress = $trust->getRegisteredAddress();
        self::assertInstanceOf(Address::class, $registeredAddress);
        self::assertSame('Winfield Avenue', $registeredAddress->getStreet());
        self::assertSame('Sydney', $registeredAddress->getCity());
        self::assertSame('1197', $registeredAddress->getPostalCode());
        self::assertSame('NSW', $registeredAddress->getStateOrProvince());
        self::assertSame('AU', $registeredAddress->getCountry());
        $undefinedBeneficiaryInfo = $trust->getUndefinedBeneficiaryInfo();
        self::assertCount(1, $undefinedBeneficiaryInfo);
        $undefinedBeneficiaryInfoItem = $undefinedBeneficiaryInfo[0];
        self::assertInstanceOf(UndefinedBeneficiary::class, $undefinedBeneficiaryInfoItem);
        self::assertSame('My future children', $undefinedBeneficiaryInfoItem->getDescription());
        self::assertSame(LegalEntity::TYPE_TRUST, $response->getType());
        self::assertSame('LE00000000000000000000001', $response->getId());
    }

    private function assertUpdateLegalEntityArray(array|LegalEntity $response): void
    {
        $entityAssociations = $response['entityAssociations'];
        self::assertCount(1, $entityAssociations);
        $entityAssociation = $entityAssociations[0];
        self::assertSame('LE00000000000000000000001', $entityAssociation['associatorId']);
        self::assertSame('LE00000000000000000000002', $entityAssociation['legalEntityId']);
        self::assertSame(LegalEntityAssociation::TYPE_SETTLOR, $entityAssociation['type']);
        self::assertSame('individual', $entityAssociation['entityType']);
        $settlorExemptionReason = $entityAssociation['settlorExemptionReason'];
        self::assertCount(2, $settlorExemptionReason);
        self::assertSame('deceased', $settlorExemptionReason[0]);
        self::assertSame('professionalServiceProvider', $settlorExemptionReason[1]);
        $trust = $response['trust'];
        self::assertSame('Example Trust', $trust['name']);
        self::assertSame(Trust::TYPE_FIXED_UNIT_TRUST, $trust['type']);
        self::assertSame('West\'s Store', $trust['doingBusinessAs']);
        self::assertSame('AU', $trust['countryOfGoverningLaw']);
        $taxInformation = $trust['taxInformation'];
        self::assertCount(1, $taxInformation);
        $taxInformationItem = $taxInformation[0];
        self::assertSame('AU', $taxInformationItem['country']);
        self::assertSame('ABN', $taxInformationItem['type']);
        self::assertSame('12345678901', $taxInformationItem['number']);
        $registeredAddress = $trust['registeredAddress'];
        self::assertSame('Winfield Avenue', $registeredAddress['street']);
        self::assertSame('Sydney', $registeredAddress['city']);
        self::assertSame('1197', $registeredAddress['postalCode']);
        self::assertSame('NSW', $registeredAddress['stateOrProvince']);
        self::assertSame('AU', $registeredAddress['country']);
        $undefinedBeneficiaryInfo = $trust['undefinedBeneficiaryInfo'];
        self::assertCount(1, $undefinedBeneficiaryInfo);
        $undefinedBeneficiaryInfoItem = $undefinedBeneficiaryInfo[0];
        self::assertSame('My future children', $undefinedBeneficiaryInfoItem['description']);
        self::assertSame(LegalEntity::TYPE_TRUST, $response['type']);
        self::assertSame('LE00000000000000000000001', $response['id']);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
    }

    public function testRequestPeriodicReview(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);

        $service->requestPeriodicReview('LE322JV223222F5GVGMLNB83F');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/legalEntities/LE322JV223222F5GVGMLNB83F/requestPeriodicReview',
            (string) $request->getUri()
        );
        // The spec declares no security for this operation, but credentials must still be sent
        self::assertSame('MockAPIKey', $request->getHeaderLine('x-api-key'));
    }

    /**
     * @dataProvider apiKeyHeaderProvider
     */
    public function testCreateLegalEntityMergesAdditionalApiKey(string $headerName, array $expectedValues): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/create-legal-entity-response.json',
            200,
            $container
        );
        $config = $this->createConfiguration();
        $service = new LegalEntitiesApi($config, $client);
        $options = new RequestOptions(['additionalHeaders' => [
            $headerName => 'MerchantAPIKey',
            'adyen-library-name' => 'merchant-name',
            'adyen-library-version' => 'merchant-version'
        ]]);

        $service->createLegalEntity(new LegalEntityInfoRequiredType(['type' => 'individual']), $options);

        $request = $container[0]['request'];
        self::assertSame($expectedValues, $request->getHeader('x-api-key'));
        self::assertSame($config->getLibraryName(), $request->getHeaderLine('adyen-library-name'));
        self::assertSame($config->getLibraryVersion(), $request->getHeaderLine('adyen-library-version'));
        self::assertSame('MockAPIKey', $config->getAdyenApiKey());
    }

    /**
     * @dataProvider apiKeyHeaderProvider
     */
    public function testCreateLegalEntityAsyncMergesAdditionalApiKey(string $headerName, array $expectedValues): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/create-legal-entity-response.json',
            200,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);
        $options = new RequestOptions(['additionalHeaders' => [$headerName => 'MerchantAPIKey']]);

        $result = $service->createLegalEntityAsync(
            new LegalEntityInfoRequiredType(['type' => 'individual']),
            $options
        )->wait();

        self::assertInstanceOf(LegalEntity::class, $result);
        self::assertSame($expectedValues, $container[0]['request']->getHeader('x-api-key'));
    }

    /**
     * @dataProvider apiKeyHeaderProvider
     */
    public function testRequestPeriodicReviewMergesAdditionalApiKey(string $headerName, array $expectedValues): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 200, $container);
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);
        $options = new RequestOptions(['additionalHeaders' => [$headerName => 'MerchantAPIKey']]);

        $service->requestPeriodicReview('LE123', $options);

        self::assertSame($expectedValues, $container[0]['request']->getHeader('x-api-key'));
    }

    public static function apiKeyHeaderProvider(): array
    {
        return [
            'matching name overrides SDK key' => ['x-api-key', ['MerchantAPIKey']],
            'spec casing overrides SDK key' => ['X-API-Key', ['MerchantAPIKey']],
            'mixed case overrides SDK key' => ['X-Api-Key', ['MerchantAPIKey']]
        ];
    }

    public function testCreateLegalEntitySendsIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/create-legal-entity-response.json',
            200,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);
        $options = new RequestOptions(['idempotencyKey' => 'create-legal-entity']);

        [$result, $status, $headers] = $service->createLegalEntityWithHttpInfo(
            new LegalEntityInfoRequiredType(['type' => 'individual']),
            $options
        );

        self::assertInstanceOf(LegalEntity::class, $result);
        self::assertSame('LE00000000000000000000001', $result->getId());
        self::assertSame(200, $status);
        self::assertIsArray($headers);
        self::assertCount(1, $container);
        self::assertSame('create-legal-entity', $container[0]['request']->getHeaderLine('Idempotency-Key'));
        self::assertSame(['MockAPIKey'], $container[0]['request']->getHeader('x-api-key'));
    }

    public function testCreateLegalEntityAsyncSendsIdempotencyKey(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/create-legal-entity-response.json',
            200,
            $container
        );
        $service = new LegalEntitiesApi($this->createConfiguration(), $client);
        $options = new RequestOptions(['idempotencyKey' => 'create-legal-entity-async']);

        $promise = $service->createLegalEntityAsyncWithHttpInfo(
            new LegalEntityInfoRequiredType(['type' => 'individual']),
            $options
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $status, $headers] = $promise->wait();
        self::assertInstanceOf(LegalEntity::class, $result);
        self::assertSame('LE00000000000000000000001', $result->getId());
        self::assertSame(200, $status);
        self::assertIsArray($headers);
        self::assertCount(1, $container);
        self::assertSame('create-legal-entity-async', $container[0]['request']->getHeaderLine('Idempotency-Key'));
        self::assertSame(['MockAPIKey'], $container[0]['request']->getHeader('x-api-key'));
    }

    public function testCreateLegalEntityRejectMalformedSuccessResponse(): void
    {
        $this->apiExceptionScenario()
            ->givenResponse(200, [], '{invalid-json')
            ->whenCalling('createLegalEntity', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectMessageContains('Error JSON decoding server response');
    }

    public function testCreateLegalEntityAsyncRejectMalformedSuccessResponse(): void
    {
        $this->apiExceptionScenario()
            ->givenResponse(200, [], '{invalid-json')
            ->whenCallingAsync('createLegalEntityAsync', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectMessageContains('Error JSON decoding server response');
    }

    public function testCreateLegalEntityOnConnectionFailureThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenConnectionException()
            ->whenCalling('createLegalEntity', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectStatus(0)
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testCreateLegalEntityAsyncOnConnectionFailureThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenConnectionException()
            ->whenCallingAsync('createLegalEntityAsync', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectStatus(0)
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testCreateLegalEntityOnRequestExceptionWithoutResponseThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenRequestExceptionWithoutResponse()
            ->whenCalling('createLegalEntity', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectStatus(0)
            ->expectMessage('[0] Request failed')
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testCreateLegalEntityAsyncOnRequestExceptionWithoutResponseThrows(): void
    {
        $this->apiExceptionScenario()
            ->givenRequestExceptionWithoutResponse()
            ->whenCallingAsync('createLegalEntityAsync', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectStatus(0)
            ->expectMessage('[0] Request failed')
            ->expectNoResponse()
            ->expectPreviousTransportException();
    }

    public function testCreateLegalEntityOnRequestExceptionWithResponseThrows(): void
    {
        $body = '{"status":422,"errorCode":"010","detail":"Invalid request"}';

        $this->apiExceptionScenario()
            ->givenRequestExceptionWithResponse(422, ['X-Request-ID' => 'request-id'], $body)
            ->whenCalling('createLegalEntity', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectStatus(422)
            ->expectMessage('Invalid request')
            ->expectResponse(['X-Request-ID' => ['request-id']], $body)
            ->expectErrorCode('010')
            ->expectPreviousTransportException();
    }

    public function testCreateLegalEntityAsyncOnRequestExceptionWithResponseThrows(): void
    {
        $body = '{"status":422,"errorCode":"010","detail":"Invalid request"}';

        $this->apiExceptionScenario()
            ->givenRequestExceptionWithResponse(422, ['X-Request-ID' => 'request-id'], $body)
            ->whenCallingAsync('createLegalEntityAsync', new LegalEntityInfoRequiredType(['type' => 'individual']))
            ->expectStatus(422)
            ->expectMessage('Invalid request')
            ->expectResponse(['X-Request-ID' => ['request-id']], $body)
            ->expectErrorCode('010')
            ->expectPreviousTransportException();
    }

    private function apiExceptionScenario(): ApiExceptionScenario
    {
        return new ApiExceptionScenario(
            $this,
            'POST',
            'https://kyc-test.adyen.com/lem/v4/legalEntities',
            fn (Client $client): LegalEntitiesApi => new LegalEntitiesApi($this->createConfiguration(), $client)
        );
    }
}
