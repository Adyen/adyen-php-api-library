<?php

namespace Adyen\Tests\Unit\Capital;

use Adyen\Exception\AdyenException;
use Adyen\Model\Capital\Amount;
use Adyen\Model\Capital\GrantOffer;
use Adyen\Model\Capital\GrantOfferFee;
use Adyen\Model\Capital\GrantOffers;
use Adyen\Model\Capital\Repayment;
use Adyen\Model\Capital\RepaymentTerm;
use Adyen\Model\Capital\ThresholdRepayment;
use Adyen\Service\Capital\GrantOffersApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class GrantOffersApiTest extends BaseTest
{
    /**
     * @dataProvider successGetAllGrantOffersProvider
     */
    public function testGetAllGrantOffersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $service->getAllGrantOffers('AH_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grantOffers?accountHolderId=AH_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllGrantOffersProvider
     */
    public function testGetAllGrantOffersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantOffersApi($this->createLiveConfiguration(), $client);

        $service->getAllGrantOffers('AH_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grantOffers?accountHolderId=AH_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllGrantOffersProvider
     */
    public function testGetAllGrantOffersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllGrantOffers('AH_01');
        $this->assertGrantOffersResponse($response);
        $this->assertGrantOffersArray($response);
    }

    /**
     * @dataProvider successGetAllGrantOffersProvider
     */
    public function testGetAllGrantOffersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllGrantOffers('AH_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantOffersArray($resultArray);
    }

    /**
     * @dataProvider successGetAllGrantOffersProvider
     */
    public function testGetAllGrantOffersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllGrantOffersWithHttpInfo('AH_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantOffersResponse($response);
    }

    /**
     * @dataProvider successGetAllGrantOffersProvider
     */
    public function testGetAllGrantOffersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $promise = $service->getAllGrantOffersAsync('AH_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantOffersResponse($response);
    }

    public function testGetAllGrantOffersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getAllGrantOffers('AH_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllGrantOffersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getAllGrantOffersAsync('AH_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllGrantOffersProvider(): array
    {
        return [
            ['tests/Resources/Capital/grant-offers-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $service->getGrantOffer('GO_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grantOffers/GO_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantOffersApi($this->createLiveConfiguration(), $client);

        $service->getGrantOffer('GO_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grantOffers/GO_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getGrantOffer('GO_01');
        $this->assertGrantOfferResponse($response);
        $this->assertGrantOfferArray($response);
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getGrantOffer('GO_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantOfferArray($resultArray);
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getGrantOfferWithHttpInfo('GO_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantOfferResponse($response);
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $promise = $service->getGrantOfferAsync('GO_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantOfferResponse($response);
    }

    public function testGetGrantOfferOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getGrantOffer('GO_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetGrantOfferAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getGrantOfferAsync('GO_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetGrantOfferProvider(): array
    {
        return [
            ['tests/Resources/Capital/grant-offer-success.json', 200],
        ];
    }

    private function assertGrantOffersResponse(GrantOffers $response): void
    {
        self::assertInstanceOf(GrantOffers::class, $response);
        $grantOffers = $response->getGrantOffers();
        self::assertCount(1, $grantOffers);
        $this->assertGrantOfferResponse($grantOffers[0]);
    }

    private function assertGrantOffersArray(array|GrantOffers $response): void
    {
        $grantOffers = $response['grantOffers'];
        self::assertCount(1, $grantOffers);
        $this->assertGrantOfferArray($grantOffers[0]);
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
