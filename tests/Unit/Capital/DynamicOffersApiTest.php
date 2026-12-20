<?php

namespace Adyen\Tests\Unit\Capital;

use Adyen\Exception\AdyenException;
use Adyen\Model\Capital\Amount;
use Adyen\Model\Capital\CalculateGrantOfferRequest;
use Adyen\Model\Capital\CalculatedGrantOffer;
use Adyen\Model\Capital\CreateGrantOfferRequest;
use Adyen\Model\Capital\DynamicOffer;
use Adyen\Model\Capital\DynamicOfferRepayment;
use Adyen\Model\Capital\FinancingType;
use Adyen\Model\Capital\GetDynamicOffersResponse;
use Adyen\Model\Capital\GrantOffer;
use Adyen\Model\Capital\GrantOfferFee;
use Adyen\Model\Capital\Repayment;
use Adyen\Model\Capital\RepaymentTerm;
use Adyen\Model\Capital\ThresholdRepayment;
use Adyen\Service\Capital\DynamicOffersApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class DynamicOffersApiTest extends BaseTest
{
    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $service->calculatePreliminaryOfferFromDynamicOffer(
            'DO_01',
            new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/dynamicOffers/DO_01/calculate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createLiveConfiguration(), $client);

        $service->calculatePreliminaryOfferFromDynamicOffer(
            'DO_01',
            new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/dynamicOffers/DO_01/calculate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $request = (new CalculateGrantOfferRequest())
            ->setAmount((new Amount())->setCurrency('EUR')->setValue(10000));

        $response = $service->calculatePreliminaryOfferFromDynamicOffer('DO_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->calculatePreliminaryOfferFromDynamicOfferRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCalculatedGrantOfferResponse($response);
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferSuccessWithArray(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $params = $this->calculatePreliminaryOfferFromDynamicOfferRequestData();
        $response = $service->calculatePreliminaryOfferFromDynamicOffer(
            'DO_01',
            new CalculateGrantOfferRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCalculatedGrantOfferArray($response);
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $response = $service->calculatePreliminaryOfferFromDynamicOffer(
            'DO_01',
            new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCalculatedGrantOfferArray($resultArray);
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->calculatePreliminaryOfferFromDynamicOfferWithHttpInfo(
            'DO_01',
            new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCalculatedGrantOfferResponse($response);
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $promise = $service->calculatePreliminaryOfferFromDynamicOfferAsync(
            'DO_01',
            new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCalculatedGrantOfferResponse($response);
    }

    /**
     * @dataProvider successCalculatePreliminaryOfferFromDynamicOfferProvider
     */
    public function testCalculatePreliminaryOfferFromDynamicOfferAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $promise = $service->calculatePreliminaryOfferFromDynamicOfferAsyncWithHttpInfo(
            'DO_01',
            new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCalculatedGrantOfferResponse($response);
    }

    public function testCalculatePreliminaryOfferFromDynamicOfferOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        try {
            $service->calculatePreliminaryOfferFromDynamicOffer(
                'DO_01',
                new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCalculatePreliminaryOfferFromDynamicOfferAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        try {
            $service->calculatePreliminaryOfferFromDynamicOfferAsync(
                'DO_01',
                new CalculateGrantOfferRequest($this->calculatePreliminaryOfferFromDynamicOfferRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCalculatePreliminaryOfferFromDynamicOfferProvider(): array
    {
        return [
            ['tests/Resources/Capital/calculated-grant-offer-success.json', 200],
        ];
    }

    private function calculatePreliminaryOfferFromDynamicOfferRequestData(): array
    {
        return [
            'amount' => [
                'currency' => 'EUR',
                'value' => 10000,
            ],
        ];
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $service->createStaticOfferFromDynamicOffer(
            'DO_01',
            new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/dynamicOffers/DO_01/grantOffer',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createLiveConfiguration(), $client);

        $service->createStaticOfferFromDynamicOffer(
            'DO_01',
            new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/dynamicOffers/DO_01/grantOffer',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $request = (new CreateGrantOfferRequest())
            ->setAmount((new Amount())->setCurrency('EUR')->setValue(10000));

        $response = $service->createStaticOfferFromDynamicOffer('DO_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createStaticOfferFromDynamicOfferRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGrantOfferResponse($response);
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $params = $this->createStaticOfferFromDynamicOfferRequestData();
        $response = $service->createStaticOfferFromDynamicOffer('DO_01', new CreateGrantOfferRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGrantOfferArray($response);
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $response = $service->createStaticOfferFromDynamicOffer(
            'DO_01',
            new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantOfferArray($resultArray);
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createStaticOfferFromDynamicOfferWithHttpInfo(
            'DO_01',
            new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantOfferResponse($response);
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $promise = $service->createStaticOfferFromDynamicOfferAsync(
            'DO_01',
            new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantOfferResponse($response);
    }

    /**
     * @dataProvider successCreateStaticOfferFromDynamicOfferProvider
     */
    public function testCreateStaticOfferFromDynamicOfferAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $promise = $service->createStaticOfferFromDynamicOfferAsyncWithHttpInfo(
            'DO_01',
            new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantOfferResponse($response);
    }

    public function testCreateStaticOfferFromDynamicOfferOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        try {
            $service->createStaticOfferFromDynamicOffer(
                'DO_01',
                new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateStaticOfferFromDynamicOfferAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        try {
            $service->createStaticOfferFromDynamicOfferAsync(
                'DO_01',
                new CreateGrantOfferRequest($this->createStaticOfferFromDynamicOfferRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateStaticOfferFromDynamicOfferProvider(): array
    {
        return [
            ['tests/Resources/Capital/grant-offer-success.json', 200],
        ];
    }

    private function createStaticOfferFromDynamicOfferRequestData(): array
    {
        return [
            'amount' => [
                'currency' => 'EUR',
                'value' => 10000,
            ],
        ];
    }

    /**
     * @dataProvider successGetAllDynamicOffersProvider
     */
    public function testGetAllDynamicOffersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $service->getAllDynamicOffers('AH_01', FinancingType::BUSINESS_FINANCING);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/dynamicOffers'
                . '?accountHolderId=AH_01&financingType=businessFinancing',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllDynamicOffersProvider
     */
    public function testGetAllDynamicOffersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DynamicOffersApi($this->createLiveConfiguration(), $client);

        $service->getAllDynamicOffers('AH_01', FinancingType::BUSINESS_FINANCING);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/dynamicOffers'
                . '?accountHolderId=AH_01&financingType=businessFinancing',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllDynamicOffersProvider
     */
    public function testGetAllDynamicOffersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllDynamicOffers('AH_01', FinancingType::BUSINESS_FINANCING);
        $this->assertDynamicOffersResponse($response);
        $this->assertDynamicOffersArray($response);
    }

    /**
     * @dataProvider successGetAllDynamicOffersProvider
     */
    public function testGetAllDynamicOffersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllDynamicOffers('AH_01', FinancingType::BUSINESS_FINANCING);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDynamicOffersArray($resultArray);
    }

    /**
     * @dataProvider successGetAllDynamicOffersProvider
     */
    public function testGetAllDynamicOffersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllDynamicOffersWithHttpInfo(
            'AH_01',
            FinancingType::BUSINESS_FINANCING
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDynamicOffersResponse($response);
    }

    /**
     * @dataProvider successGetAllDynamicOffersProvider
     */
    public function testGetAllDynamicOffersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $promise = $service->getAllDynamicOffersAsync('AH_01', FinancingType::BUSINESS_FINANCING);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDynamicOffersResponse($response);
    }

    public function testGetAllDynamicOffersOmitsOptionalFinancingType(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Capital/dynamic-offers-success.json',
            200,
            $container
        );
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllDynamicOffers('AH_01');

        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/dynamicOffers?accountHolderId=AH_01',
            (string) $container[0]['request']->getUri()
        );
        $this->assertDynamicOffersResponse($response);
    }

    public function testGetAllDynamicOffersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        try {
            $service->getAllDynamicOffers('AH_01', FinancingType::BUSINESS_FINANCING);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllDynamicOffersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new DynamicOffersApi($this->createConfiguration(), $client);

        try {
            $service->getAllDynamicOffersAsync('AH_01', FinancingType::BUSINESS_FINANCING)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllDynamicOffersProvider(): array
    {
        return [
            ['tests/Resources/Capital/dynamic-offers-success.json', 200],
        ];
    }

    private function assertCalculatedGrantOfferResponse(CalculatedGrantOffer $response): void
    {
        self::assertInstanceOf(CalculatedGrantOffer::class, $response);
        self::assertSame('AH_01', $response->getAccountHolderId());
        $amount = $response->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame(10000, $amount->getValue());
        self::assertSame(CalculatedGrantOffer::CONTRACT_TYPE_LOAN, $response->getContractType());
        self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $response->getExpiresAt());
        $fee = $response->getFee();
        self::assertInstanceOf(GrantOfferFee::class, $fee);
        $feeAmount = $fee->getAmount();
        self::assertInstanceOf(Amount::class, $feeAmount);
        self::assertSame('EUR', $feeAmount->getCurrency());
        self::assertSame(500, $feeAmount->getValue());
        self::assertSame(1200, $fee->getAprBasisPoints());
        $repayment = $response->getRepayment();
        self::assertInstanceOf(Repayment::class, $repayment);
        self::assertSame(1000, $repayment->getBasisPoints());
        $term = $repayment->getTerm();
        self::assertInstanceOf(RepaymentTerm::class, $term);
        self::assertSame(90, $term->getEstimatedDays());
        self::assertSame(180, $term->getMaximumDays());
        $threshold = $repayment->getThreshold();
        self::assertInstanceOf(ThresholdRepayment::class, $threshold);
        $thresholdAmount = $threshold->getAmount();
        self::assertInstanceOf(Amount::class, $thresholdAmount);
        self::assertSame('EUR', $thresholdAmount->getCurrency());
        self::assertSame(100, $thresholdAmount->getValue());
        self::assertEquals(new DateTime('2026-01-01T12:00:00+01:00'), $response->getStartsAt());
    }

    private function assertCalculatedGrantOfferArray(array|CalculatedGrantOffer $response): void
    {
        self::assertSame('AH_01', $response['accountHolderId']);
        $amount = $response['amount'];
        self::assertSame('EUR', $amount['currency']);
        self::assertSame(10000, $amount['value']);
        self::assertSame(CalculatedGrantOffer::CONTRACT_TYPE_LOAN, $response['contractType']);
        $fee = $response['fee'];
        $feeAmount = $fee['amount'];
        self::assertSame('EUR', $feeAmount['currency']);
        self::assertSame(500, $feeAmount['value']);
        self::assertSame(1200, $fee['aprBasisPoints']);
        $repayment = $response['repayment'];
        self::assertSame(1000, $repayment['basisPoints']);
        $term = $repayment['term'];
        self::assertSame(90, $term['estimatedDays']);
        self::assertSame(180, $term['maximumDays']);
        $threshold = $repayment['threshold'];
        $thresholdAmount = $threshold['amount'];
        self::assertSame('EUR', $thresholdAmount['currency']);
        self::assertSame(100, $thresholdAmount['value']);

        if (is_array($response)) {
            self::assertSame('2026-02-01T12:00:00+01:00', $response['expiresAt']);
            self::assertSame('2026-01-01T12:00:00+01:00', $response['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $response['expiresAt']);
            self::assertEquals(new DateTime('2026-01-01T12:00:00+01:00'), $response['startsAt']);
        }
    }

    private function assertGrantOfferResponse(GrantOffer $response): void
    {
        self::assertInstanceOf(GrantOffer::class, $response);
        self::assertSame('AH_01', $response->getAccountHolderId());
        $amount = $response->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame(10000, $amount->getValue());
        self::assertSame(GrantOffer::CONTRACT_TYPE_LOAN, $response->getContractType());
        self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $response->getExpiresAt());
        $fee = $response->getFee();
        self::assertInstanceOf(GrantOfferFee::class, $fee);
        $feeAmount = $fee->getAmount();
        self::assertInstanceOf(Amount::class, $feeAmount);
        self::assertSame('EUR', $feeAmount->getCurrency());
        self::assertSame(500, $feeAmount->getValue());
        self::assertSame(1200, $fee->getAprBasisPoints());
        self::assertSame('GO_01', $response->getId());
        $repayment = $response->getRepayment();
        self::assertInstanceOf(Repayment::class, $repayment);
        self::assertSame(1000, $repayment->getBasisPoints());
        $term = $repayment->getTerm();
        self::assertInstanceOf(RepaymentTerm::class, $term);
        self::assertSame(90, $term->getEstimatedDays());
        self::assertSame(180, $term->getMaximumDays());
        $threshold = $repayment->getThreshold();
        self::assertInstanceOf(ThresholdRepayment::class, $threshold);
        $thresholdAmount = $threshold->getAmount();
        self::assertInstanceOf(Amount::class, $thresholdAmount);
        self::assertSame('EUR', $thresholdAmount->getCurrency());
        self::assertSame(100, $thresholdAmount->getValue());
        self::assertEquals(new DateTime('2026-01-01T12:00:00+01:00'), $response->getStartsAt());
    }

    private function assertGrantOfferArray(array|GrantOffer $response): void
    {
        self::assertSame('AH_01', $response['accountHolderId']);
        $amount = $response['amount'];
        self::assertSame('EUR', $amount['currency']);
        self::assertSame(10000, $amount['value']);
        self::assertSame(GrantOffer::CONTRACT_TYPE_LOAN, $response['contractType']);
        $fee = $response['fee'];
        $feeAmount = $fee['amount'];
        self::assertSame('EUR', $feeAmount['currency']);
        self::assertSame(500, $feeAmount['value']);
        self::assertSame(1200, $fee['aprBasisPoints']);
        self::assertSame('GO_01', $response['id']);
        $repayment = $response['repayment'];
        self::assertSame(1000, $repayment['basisPoints']);
        $term = $repayment['term'];
        self::assertSame(90, $term['estimatedDays']);
        self::assertSame(180, $term['maximumDays']);
        $threshold = $repayment['threshold'];
        $thresholdAmount = $threshold['amount'];
        self::assertSame('EUR', $thresholdAmount['currency']);
        self::assertSame(100, $thresholdAmount['value']);

        if (is_array($response)) {
            self::assertSame('2026-02-01T12:00:00+01:00', $response['expiresAt']);
            self::assertSame('2026-01-01T12:00:00+01:00', $response['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $response['expiresAt']);
            self::assertEquals(new DateTime('2026-01-01T12:00:00+01:00'), $response['startsAt']);
        }
    }

    private function assertDynamicOffersResponse(GetDynamicOffersResponse $response): void
    {
        self::assertInstanceOf(GetDynamicOffersResponse::class, $response);
        $dynamicOffers = $response->getDynamicOffers();
        self::assertCount(1, $dynamicOffers);
        $dynamicOffer = $dynamicOffers[0];
        self::assertInstanceOf(DynamicOffer::class, $dynamicOffer);
        self::assertSame('AH_01', $dynamicOffer->getAccountHolderId());
        self::assertSame(DynamicOffer::CONTRACT_TYPE_LOAN, $dynamicOffer->getContractType());
        self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $dynamicOffer->getExpiresAt());
        self::assertSame(FinancingType::BUSINESS_FINANCING, $dynamicOffer->getFinancingType());
        self::assertSame('DO_01', $dynamicOffer->getId());
        $maximumAmount = $dynamicOffer->getMaximumAmount();
        self::assertInstanceOf(Amount::class, $maximumAmount);
        self::assertSame('EUR', $maximumAmount->getCurrency());
        self::assertSame(50000, $maximumAmount->getValue());
        $minimumAmount = $dynamicOffer->getMinimumAmount();
        self::assertInstanceOf(Amount::class, $minimumAmount);
        self::assertSame('EUR', $minimumAmount->getCurrency());
        self::assertSame(1000, $minimumAmount->getValue());
        $repayment = $dynamicOffer->getRepayment();
        self::assertInstanceOf(DynamicOfferRepayment::class, $repayment);
        $term = $repayment->getTerm();
        self::assertInstanceOf(RepaymentTerm::class, $term);
        self::assertSame(90, $term->getEstimatedDays());
        self::assertSame(180, $term->getMaximumDays());
        self::assertEquals(new DateTime('2026-01-01T12:00:00+01:00'), $dynamicOffer->getStartsAt());
    }

    private function assertDynamicOffersArray(array|GetDynamicOffersResponse $response): void
    {
        $dynamicOffers = $response['dynamicOffers'];
        self::assertCount(1, $dynamicOffers);
        $dynamicOffer = $dynamicOffers[0];
        self::assertSame('AH_01', $dynamicOffer['accountHolderId']);
        self::assertSame(DynamicOffer::CONTRACT_TYPE_LOAN, $dynamicOffer['contractType']);
        self::assertSame(FinancingType::BUSINESS_FINANCING, $dynamicOffer['financingType']);
        self::assertSame('DO_01', $dynamicOffer['id']);
        $maximumAmount = $dynamicOffer['maximumAmount'];
        self::assertSame('EUR', $maximumAmount['currency']);
        self::assertSame(50000, $maximumAmount['value']);
        $minimumAmount = $dynamicOffer['minimumAmount'];
        self::assertSame('EUR', $minimumAmount['currency']);
        self::assertSame(1000, $minimumAmount['value']);
        $repayment = $dynamicOffer['repayment'];
        $term = $repayment['term'];
        self::assertSame(90, $term['estimatedDays']);
        self::assertSame(180, $term['maximumDays']);

        if (is_array($response)) {
            self::assertSame('2026-02-01T12:00:00+01:00', $dynamicOffer['expiresAt']);
            self::assertSame('2026-01-01T12:00:00+01:00', $dynamicOffer['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $dynamicOffer['expiresAt']);
            self::assertEquals(new DateTime('2026-01-01T12:00:00+01:00'), $dynamicOffer['startsAt']);
        }
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('901', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
        self::assertSame('REQUEST_01', $exception->getError()->getRequestId());
    }
}
