<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Amount;
use Adyen\Model\BalancePlatform\Fee;
use Adyen\Model\BalancePlatform\GrantOffer;
use Adyen\Model\BalancePlatform\GrantOffers;
use Adyen\Model\BalancePlatform\Repayment;
use Adyen\Model\BalancePlatform\RepaymentTerm;
use Adyen\Model\BalancePlatform\ThresholdRepayment;
use Adyen\Service\BalancePlatform\GrantOffersApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class GrantOffersApiTest extends BaseTest
{
    /**
     * @dataProvider successGetAllAvailableGrantOffersProvider
     */
    public function testGetAllAvailableGrantOffersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $service->getAllAvailableGrantOffers('AH_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/grantOffers?accountHolderId=AH_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllAvailableGrantOffersProvider
     */
    public function testGetAllAvailableGrantOffersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new GrantOffersApi($this->createLiveConfiguration(), $client);

        $service->getAllAvailableGrantOffers('AH_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/grantOffers?accountHolderId=AH_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllAvailableGrantOffersProvider
     */
    public function testGetAllAvailableGrantOffersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllAvailableGrantOffers('AH_01');
        $this->assertGrantOffersResponse($response);
        $this->assertGrantOffersArray($response);
    }

    /**
     * @dataProvider successGetAllAvailableGrantOffersProvider
     */
    public function testGetAllAvailableGrantOffersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getAllAvailableGrantOffers('AH_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantOffersArray($resultArray);
    }

    /**
     * @dataProvider successGetAllAvailableGrantOffersProvider
     */
    public function testGetAllAvailableGrantOffersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllAvailableGrantOffersWithHttpInfo('AH_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantOffersResponse($response);
    }

    /**
     * @dataProvider successGetAllAvailableGrantOffersProvider
     */
    public function testGetAllAvailableGrantOffersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $promise = $service->getAllAvailableGrantOffersAsync('AH_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantOffersResponse($response);
    }

    public function testGetAllAvailableGrantOffersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getAllAvailableGrantOffers('AH_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllAvailableGrantOffersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getAllAvailableGrantOffersAsync('AH_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllAvailableGrantOffersProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/grant-offers-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $service->getGrantOffer('grantOfferId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/grantOffers/grantOfferId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new GrantOffersApi($this->createLiveConfiguration(), $client);

        $service->getGrantOffer('grantOfferId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/grantOffers/grantOfferId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getGrantOffer('grantOfferId');
        $this->assertGrantOfferResponse($response);
        $this->assertGrantOfferArray($response);
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $response = $service->getGrantOffer('grantOfferId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantOfferArray($resultArray);
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getGrantOfferWithHttpInfo('grantOfferId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantOfferResponse($response);
    }

    /**
     * @dataProvider successGetGrantOfferProvider
     */
    public function testGetGrantOfferAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        $promise = $service->getGrantOfferAsync('grantOfferId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantOfferResponse($response);
    }

    public function testGetGrantOfferOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getGrantOffer('grantOfferId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetGrantOfferAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new GrantOffersApi($this->createConfiguration(), $client);

        try {
            $service->getGrantOfferAsync('grantOfferId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetGrantOfferProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/grant-offer-success.json', 200],
        ];
    }

    private function assertGrantOffersResponse(GrantOffers $response): void
    {
        self::assertInstanceOf(GrantOffers::class, $response);
        $grantOffers = $response->getGrantOffers();
        self::assertCount(1, $grantOffers);
        $grantOffer = $grantOffers[0];
        self::assertInstanceOf(GrantOffer::class, $grantOffer);
        self::assertSame('AH_01', $grantOffer->getAccountHolderId());
        $amount = $grantOffer->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame(10000, $amount->getValue());
        self::assertSame(GrantOffer::CONTRACT_TYPE_LOAN, $grantOffer->getContractType());
        self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $grantOffer->getExpiresAt());
        $fee = $grantOffer->getFee();
        self::assertInstanceOf(Fee::class, $fee);
        $amount2 = $fee->getAmount();
        self::assertInstanceOf(Amount::class, $amount2);
        self::assertSame('EUR', $amount2->getCurrency());
        self::assertSame(500, $amount2->getValue());
        self::assertSame('GO_01', $grantOffer->getId());
        $repayment = $grantOffer->getRepayment();
        self::assertInstanceOf(Repayment::class, $repayment);
        self::assertSame(1000, $repayment->getBasisPoints());
        $term = $repayment->getTerm();
        self::assertInstanceOf(RepaymentTerm::class, $term);
        self::assertSame(90, $term->getEstimatedDays());
        self::assertSame(180, $term->getMaximumDays());
        $threshold = $repayment->getThreshold();
        self::assertInstanceOf(ThresholdRepayment::class, $threshold);
        $amount3 = $threshold->getAmount();
        self::assertInstanceOf(Amount::class, $amount3);
        self::assertSame('EUR', $amount3->getCurrency());
        self::assertSame(100, $amount3->getValue());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $grantOffer->getStartsAt());
    }

    private function assertGrantOffersArray(array|GrantOffers $response): void
    {
        $grantOffers = $response['grantOffers'];
        self::assertCount(1, $grantOffers);
        $grantOffer = $grantOffers[0];
        self::assertSame('AH_01', $grantOffer['accountHolderId']);
        $amount = $grantOffer['amount'];
        self::assertSame('EUR', $amount['currency']);
        self::assertSame(10000, $amount['value']);
        self::assertSame(GrantOffer::CONTRACT_TYPE_LOAN, $grantOffer['contractType']);
        $fee = $grantOffer['fee'];
        $amount2 = $fee['amount'];
        self::assertSame('EUR', $amount2['currency']);
        self::assertSame(500, $amount2['value']);
        self::assertSame('GO_01', $grantOffer['id']);
        $repayment = $grantOffer['repayment'];
        self::assertSame(1000, $repayment['basisPoints']);
        $term = $repayment['term'];
        self::assertSame(90, $term['estimatedDays']);
        self::assertSame(180, $term['maximumDays']);
        $threshold = $repayment['threshold'];
        $amount3 = $threshold['amount'];
        self::assertSame('EUR', $amount3['currency']);
        self::assertSame(100, $amount3['value']);

        if (is_array($response)) {
            self::assertSame('2026-02-01T12:00:00+01:00', $grantOffer['expiresAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $grantOffer['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $grantOffer['expiresAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $grantOffer['startsAt']);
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
        self::assertInstanceOf(Fee::class, $fee);
        $amount2 = $fee->getAmount();
        self::assertInstanceOf(Amount::class, $amount2);
        self::assertSame('EUR', $amount2->getCurrency());
        self::assertSame(500, $amount2->getValue());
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
        $amount3 = $threshold->getAmount();
        self::assertInstanceOf(Amount::class, $amount3);
        self::assertSame('EUR', $amount3->getCurrency());
        self::assertSame(100, $amount3->getValue());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getStartsAt());
    }

    private function assertGrantOfferArray(array|GrantOffer $response): void
    {
        self::assertSame('AH_01', $response['accountHolderId']);
        $amount = $response['amount'];
        self::assertSame('EUR', $amount['currency']);
        self::assertSame(10000, $amount['value']);
        self::assertSame(GrantOffer::CONTRACT_TYPE_LOAN, $response['contractType']);
        $fee = $response['fee'];
        $amount2 = $fee['amount'];
        self::assertSame('EUR', $amount2['currency']);
        self::assertSame(500, $amount2['value']);
        self::assertSame('GO_01', $response['id']);
        $repayment = $response['repayment'];
        self::assertSame(1000, $repayment['basisPoints']);
        $term = $repayment['term'];
        self::assertSame(90, $term['estimatedDays']);
        self::assertSame(180, $term['maximumDays']);
        $threshold = $repayment['threshold'];
        $amount3 = $threshold['amount'];
        self::assertSame('EUR', $amount3['currency']);
        self::assertSame(100, $amount3['value']);

        if (is_array($response)) {
            self::assertSame('2026-02-01T12:00:00+01:00', $response['expiresAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $response['startsAt']);
        } else {
            self::assertEquals(new DateTime('2026-02-01T12:00:00+01:00'), $response['expiresAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['startsAt']);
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
