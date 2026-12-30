<?php

namespace Adyen\Tests\Unit\BinLookup;

use Adyen\Configuration;
use Adyen\Exception\AdyenException;
use Adyen\RequestOptions;
use Adyen\Model\BinLookup\Amount;
use Adyen\Model\BinLookup\BinDetail;
use Adyen\Model\BinLookup\CardBin;
use Adyen\Model\BinLookup\CostEstimateAssumptions;
use Adyen\Model\BinLookup\CostEstimateRequest;
use Adyen\Model\BinLookup\CostEstimateResponse;
use Adyen\Model\BinLookup\DSPublicKeyDetail;
use Adyen\Model\BinLookup\MerchantDetails;
use Adyen\Model\BinLookup\ThreeDS2CardRangeDetail;
use Adyen\Model\BinLookup\ThreeDSAvailabilityRequest;
use Adyen\Model\BinLookup\ThreeDSAvailabilityResponse;
use Adyen\Service\BinLookup\BinLookupApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Promise\PromiseInterface;

class BinLookupTest extends BaseTest
{
    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilitySendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $service->get3dsAvailability(new ThreeDSAvailabilityRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://pal-test.adyen.com/pal/servlet/BinLookup/v54/get3dsAvailability',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilitySendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createLiveConfiguration(), $client);

        $service->get3dsAvailability(new ThreeDSAvailabilityRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-pal-live.adyenpayments.com/pal/servlet/BinLookup/v54/get3dsAvailability',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilitySuccess(string $jsonFile, int $httpStatus, bool $threeDS2Supported): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $request = (new ThreeDSAvailabilityRequest())
            ->setMerchantAccount('YOUR_MERCHANT_ACCOUNT')
            ->setCardNumber('cardNumber');

        $response = $service->get3dsAvailability($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->threeDSAvailabilityRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(ThreeDSAvailabilityResponse::class, $response);
        $this->assertThreeDSResponse($response, $threeDS2Supported);
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilitySuccessWithArray(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);
        $params = $this->threeDSAvailabilityRequestData();

        $response = $service->get3dsAvailability(new ThreeDSAvailabilityRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(ThreeDSAvailabilityResponse::class, $response);
        $this->assertThreeDSResponseArray($response, $threeDS2Supported);
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilitySuccessArrayResponse(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $response = $service->get3dsAvailability(
            new ThreeDSAvailabilityRequest($this->threeDSAvailabilityRequestData())
        )->toArray();

        self::assertIsArray($response);
        $this->assertThreeDSResponseArray($response, $threeDS2Supported);
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilitySuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->get3dsAvailabilityWithHttpInfo(
            new ThreeDSAvailabilityRequest($this->threeDSAvailabilityRequestData())
        );

        self::assertInstanceOf(ThreeDSAvailabilityResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThreeDSResponse($response, $threeDS2Supported);
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilityAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $promise = $service->get3dsAvailabilityAsync(
            new ThreeDSAvailabilityRequest($this->threeDSAvailabilityRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        self::assertInstanceOf(ThreeDSAvailabilityResponse::class, $response);
        $this->assertThreeDSResponse($response, $threeDS2Supported);
    }

    /**
     * @dataProvider successGet3dsAvailabilityProvider
     */
    public function testGet3dsAvailabilityAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus,
        bool $threeDS2Supported
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $requestOptions = new RequestOptions();
        $requestOptions->setIdempotencyKey('idempotencyKeyAsync');
        $requestOptions->setAdditionalHeaders(['Custom-Header-Async' => 'CustomValueAsync']);

        $promise = $service->get3dsAvailabilityAsyncWithHttpInfo(
            new ThreeDSAvailabilityRequest($this->threeDSAvailabilityRequestData()),
            $requestOptions
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();

        self::assertCount(1, $container);
        $request = $container[0]['request'];
        self::assertSame('idempotencyKeyAsync', $request->getHeaderLine('Idempotency-Key'));
        self::assertSame('CustomValueAsync', $request->getHeaderLine('Custom-Header-Async'));

        self::assertInstanceOf(ThreeDSAvailabilityResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertThreeDSResponse($response, $threeDS2Supported);
    }

    public function testGet3dsAvailabilityOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BinLookup/3ds-availability-401-error.json',
            401
        );
        $service = new BinLookupApi($this->createConfiguration(), $client);

        try {
            $service->get3dsAvailability(new ThreeDSAvailabilityRequest($this->threeDSAvailabilityRequestData()));
            self::fail('Expected an AdyenException for HTTP 401');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    public function testGet3dsAvailabilityAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BinLookup/3ds-availability-401-error.json',
            401
        );
        $service = new BinLookupApi($this->createConfiguration(), $client);

        try {
            $service->get3dsAvailabilityAsync(
                new ThreeDSAvailabilityRequest($this->threeDSAvailabilityRequestData())
            )->wait();
            self::fail('Expected an AdyenException for HTTP 401');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus,
        string $resultCode
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $service->getCostEstimate(new CostEstimateRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://pal-test.adyen.com/pal/servlet/BinLookup/v54/getCostEstimate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus,
        string $resultCode
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createLiveConfiguration(), $client);

        $service->getCostEstimate(new CostEstimateRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-pal-live.adyenpayments.com/pal/servlet/BinLookup/v54/getCostEstimate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateSuccess(string $jsonFile, int $httpStatus, string $resultCode): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $request = (new CostEstimateRequest())
            ->setAmount((new Amount())->setValue(1234)->setCurrency('EUR'))
            ->setAssumptions(
                (new CostEstimateAssumptions())->setAssumeLevel3Data(true)->setAssume3DSecureAuthenticated(true)
            )
            ->setCardNumber('4111111111111111')
            ->setMerchantAccount('TestMerchant')
            ->setMerchantDetails(
                (new MerchantDetails())->setCountryCode('NL')->setMcc('7411')->setEnrolledIn3DSecure(true)
            )
            ->setShopperInteraction(CostEstimateRequest::SHOPPER_INTERACTION_ECOMMERCE);

        $response = $service->getCostEstimate($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->costEstimateRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(CostEstimateResponse::class, $response);
        $this->assertCostEstimateResponse($response, $resultCode);
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateSuccessWithArray(string $jsonFile, int $httpStatus, string $resultCode): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new BinLookupApi($this->createConfiguration(), $client);
        $params = $this->costEstimateRequestData();

        $response = $service->getCostEstimate(new CostEstimateRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(CostEstimateResponse::class, $response);
        $this->assertCostEstimateResponseArray($response, $resultCode);
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateSuccessArrayResponse(string $jsonFile, int $httpStatus, string $resultCode): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $response = $service->getCostEstimate(new CostEstimateRequest($this->costEstimateRequestData()))->toArray();

        self::assertIsArray($response);
        $this->assertCostEstimateResponseArray($response, $resultCode);
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateSuccessWithHttpInfo(string $jsonFile, int $httpStatus, string $resultCode): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getCostEstimateWithHttpInfo(
            new CostEstimateRequest($this->costEstimateRequestData())
        );

        self::assertInstanceOf(CostEstimateResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCostEstimateResponse($response, $resultCode);
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus,
        string $resultCode
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $promise = $service->getCostEstimateAsync(new CostEstimateRequest($this->costEstimateRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        self::assertInstanceOf(CostEstimateResponse::class, $response);
        $this->assertCostEstimateResponse($response, $resultCode);
    }

    /**
     * @dataProvider successGetCostEstimateProvider
     */
    public function testGetCostEstimateAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus,
        string $resultCode
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $promise = $service->getCostEstimateAsyncWithHttpInfo(
            new CostEstimateRequest($this->costEstimateRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(CostEstimateResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCostEstimateResponse($response, $resultCode);
    }

    public function testGetCostEstimateOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BinLookup/3ds-availability-401-error.json',
            401
        );
        $service = new BinLookupApi($this->createConfiguration(), $client);

        try {
            $service->getCostEstimate(new CostEstimateRequest($this->costEstimateRequestData()));
            self::fail('Expected an AdyenException for HTTP 401');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    public function testGetCostEstimateAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BinLookup/3ds-availability-401-error.json',
            401
        );
        $service = new BinLookupApi($this->createConfiguration(), $client);

        try {
            $service->getCostEstimateAsync(new CostEstimateRequest($this->costEstimateRequestData()))->wait();
            self::fail('Expected an AdyenException for HTTP 401');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     */
    public function testGet3dsAvailabilityWithCustomHeaders(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient('tests/Resources/BinLookup/3ds-availability.json', 200, $container);
        $config = $this->createConfiguration();
        $service = new BinLookupApi($config, $client);

        $requestOptions = new RequestOptions();
        $requestOptions->setIdempotencyKey('idempotencyKey');
        $requestOptions->setAdditionalHeaders(['Custom-Header' => 'CustomValue']);

        $threeDSAvailabilityRequest = new ThreeDSAvailabilityRequest();
        $threeDSAvailabilityRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $threeDSAvailabilityRequest->setCardNumber("cardNumber");

        $service->get3dsAvailability($threeDSAvailabilityRequest, $requestOptions);

        self::assertCount(1, $container);
        $request = $container[0]['request'];
        self::assertEquals('idempotencyKey', $request->getHeaderLine('Idempotency-Key'));
        self::assertEquals('CustomValue', $request->getHeaderLine('Custom-Header'));
    }

    public function testGet3dsAvailabilityRejectsMalformedSuccessResponse(): void
    {
        $client = new Client(['handler' => HandlerStack::create(new MockHandler([
            new Response(200, [], '{invalid-json')
        ]))]);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('Error JSON decoding server response');
        $service->get3dsAvailability(new ThreeDSAvailabilityRequest());
    }

    public function testGet3dsAvailabilityAsyncRejectsMalformedSuccessResponse(): void
    {
        $client = new Client(['handler' => HandlerStack::create(new MockHandler([
            new Response(200, [], '{invalid-json')
        ]))]);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $this->expectException(AdyenException::class);
        $this->expectExceptionMessage('Error JSON decoding server response');
        $service->get3dsAvailabilityAsync(new ThreeDSAvailabilityRequest())->wait();
    }

    public function testGet3dsAvailabilityOnConnectionFailureThrowsAdyenException(): void
    {
        $client = new Client(['handler' => HandlerStack::create(new MockHandler([
            new \GuzzleHttp\Exception\ConnectException(
                'Connection refused',
                new \GuzzleHttp\Psr7\Request(
                    'POST',
                    'https://pal-test.adyen.com/pal/servlet/BinLookup/v54/get3dsAvailability'
                )
            )
        ]))]);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $this->expectException(AdyenException::class);
        $service->get3dsAvailability(new ThreeDSAvailabilityRequest());
    }

    public function testGet3dsAvailabilityAsyncOnConnectionFailureThrowsAdyenException(): void
    {
        $client = new Client(['handler' => HandlerStack::create(new MockHandler([
            new \GuzzleHttp\Exception\ConnectException(
                'Connection refused',
                new \GuzzleHttp\Psr7\Request(
                    'POST',
                    'https://pal-test.adyen.com/pal/servlet/BinLookup/v54/get3dsAvailability'
                )
            )
        ]))]);
        $service = new BinLookupApi($this->createConfiguration(), $client);

        $this->expectException(AdyenException::class);
        $service->get3dsAvailabilityAsync(new ThreeDSAvailabilityRequest())->wait();
    }

    public function testRequestUsesBaseUrl(): void
    {
        $service = new BinLookupApi($this->createConfiguration());

        $request = $service->get3dsAvailabilityRequest(
            new ThreeDSAvailabilityRequest()
        );

        self::assertEquals(
            'https://pal-test.adyen.com/pal/servlet/BinLookup/v54/get3dsAvailability',
            (string) $request->getUri()
        );
    }

    public function testConstructorUsesDefaultConfiguration(): void
    {
        $previousConfiguration = Configuration::getDefaultConfiguration();
        $configuration = $this->createConfiguration();
        Configuration::setDefaultConfiguration($configuration);

        try {
            $service = new BinLookupApi();

            self::assertSame($configuration, $service->getConfig());
        } finally {
            Configuration::setDefaultConfiguration($previousConfiguration);
        }
    }

    public static function successGet3dsAvailabilityProvider(): array
    {
        return [
            '3DS1 only' => ['tests/Resources/BinLookup/3ds-availability.json', 200, false],
            '3DS2 details' => ['tests/Resources/BinLookup/3ds-availability-details.json', 200, true],
        ];
    }

    public static function successGetCostEstimateProvider(): array
    {
        return [
            'unsupported' => ['tests/Resources/BinLookup/getCostEstimate-success.json', 200, 'Unsupported'],
            'estimated' => ['tests/Resources/BinLookup/getCostEstimate-estimated.json', 200, 'CostEstimated'],
        ];
    }

    private function threeDSAvailabilityRequestData(): array
    {
        return [
            'merchantAccount' => 'YOUR_MERCHANT_ACCOUNT',
            'cardNumber' => 'cardNumber',
        ];
    }

    private function costEstimateRequestData(): array
    {
        return [
            'amount' => ['value' => 1234, 'currency' => 'EUR'],
            'assumptions' => ['assumeLevel3Data' => true, 'assume3DSecureAuthenticated' => true],
            'cardNumber' => '4111111111111111',
            'merchantAccount' => 'TestMerchant',
            'merchantDetails' => ['countryCode' => 'NL', 'mcc' => '7411', 'enrolledIn3DSecure' => true],
            'shopperInteraction' => 'Ecommerce',
        ];
    }

    private function assertThreeDSResponse(ThreeDSAvailabilityResponse $response, bool $threeDS2Supported): void
    {
        self::assertTrue($response->getThreeDs1Supported());
        self::assertSame($threeDS2Supported, $response->getThreeDs2supported());
        if (!$threeDS2Supported) {
            self::assertSame([], $response->getThreeDS2CardRangeDetails());
            self::assertNull($response->getBinDetails());
            self::assertNull($response->getDsPublicKeys());
            return;
        }

        self::assertInstanceOf(BinDetail::class, $response->getBinDetails());
        self::assertSame('NL', $response->getBinDetails()->getIssuerCountry());
        self::assertCount(1, $response->getDsPublicKeys());
        $key = $response->getDsPublicKeys()[0];
        self::assertInstanceOf(DSPublicKeyDetail::class, $key);
        self::assertSame('visa', $key->getBrand());
        self::assertSame('A000000003', $key->getDirectoryServerId());
        self::assertSame('2.2.0', $key->getFromSDKVersion());
        self::assertSame('bW9jay1wdWJsaWMta2V5', $key->getPublicKey());
        self::assertSame('mock-root-certificates', $key->getRootCertificates());
        self::assertCount(1, $response->getThreeDS2CardRangeDetails());
        $range = $response->getThreeDS2CardRangeDetails()[0];
        self::assertInstanceOf(ThreeDS2CardRangeDetail::class, $range);
        self::assertSame(['01', '02'], $range->getAcsInfoInd());
        self::assertSame('visa', $range->getBrandCode());
        self::assertSame('4111119999999999', $range->getEndRange());
        self::assertSame('4111110000000000', $range->getStartRange());
        self::assertSame(['2.2.0'], $range->getThreeDS2Versions());
        self::assertSame('https://example.com/3ds-method', $range->getThreeDSMethodURL());
    }

    private function assertThreeDSResponseArray(
        array|ThreeDSAvailabilityResponse $response,
        bool $threeDS2Supported
    ): void {
        self::assertTrue($response['threeDS1Supported']);
        self::assertSame($threeDS2Supported, $response['threeDS2supported']);
        if (!$threeDS2Supported) {
            self::assertSame([], $response['threeDS2CardRangeDetails']);
            self::assertNull($response['binDetails'] ?? null);
            self::assertNull($response['dsPublicKeys'] ?? null);
            return;
        }

        self::assertSame('NL', $response['binDetails']['issuerCountry']);
        self::assertCount(1, $response['dsPublicKeys']);
        $key = $response['dsPublicKeys'][0];
        self::assertSame('visa', $key['brand']);
        self::assertSame('A000000003', $key['directoryServerId']);
        self::assertSame('2.2.0', $key['fromSDKVersion']);
        self::assertSame('bW9jay1wdWJsaWMta2V5', $key['publicKey']);
        self::assertSame('mock-root-certificates', $key['rootCertificates']);
        self::assertCount(1, $response['threeDS2CardRangeDetails']);
        $range = $response['threeDS2CardRangeDetails'][0];
        self::assertSame(['01', '02'], $range['acsInfoInd']);
        self::assertSame('visa', $range['brandCode']);
        self::assertSame('4111119999999999', $range['endRange']);
        self::assertSame('4111110000000000', $range['startRange']);
        self::assertSame(['2.2.0'], $range['threeDS2Versions']);
        self::assertSame('https://example.com/3ds-method', $range['threeDSMethodURL']);
    }

    private function assertCostEstimateResponse(CostEstimateResponse $response, string $resultCode): void
    {
        self::assertSame($resultCode, $response->getResultCode());
        self::assertInstanceOf(CardBin::class, $response->getCardBin());
        self::assertSame('1111', $response->getCardBin()->getSummary());
        if ($resultCode === 'Unsupported') {
            self::assertNull($response->getCostEstimateAmount());
            self::assertNull($response->getCostEstimateReference());
            return;
        }

        self::assertInstanceOf(Amount::class, $response->getCostEstimateAmount());
        self::assertSame('EUR', $response->getCostEstimateAmount()->getCurrency());
        self::assertSame(42, $response->getCostEstimateAmount()->getValue());
        self::assertSame('Estimate001', $response->getCostEstimateReference());
        $bin = $response->getCardBin();
        self::assertSame('411111', $bin->getBin());
        self::assertFalse($bin->getCommercial());
        self::assertSame('CREDIT', $bin->getFundingSource());
        self::assertSame('I', $bin->getFundsAvailability());
        self::assertSame('411111', $bin->getIssuerBin());
        self::assertSame('Test Bank', $bin->getIssuingBank());
        self::assertSame('NL', $bin->getIssuingCountry());
        self::assertSame('EUR', $bin->getIssuingCurrency());
        self::assertSame('visa', $bin->getPaymentMethod());
        self::assertSame('Y', $bin->getPayoutEligible());
    }

    private function assertCostEstimateResponseArray(array|CostEstimateResponse $response, string $resultCode): void
    {
        self::assertSame($resultCode, $response['resultCode']);
        self::assertSame('1111', $response['cardBin']['summary']);
        if ($resultCode === 'Unsupported') {
            self::assertNull($response['costEstimateAmount'] ?? null);
            self::assertNull($response['costEstimateReference'] ?? null);
            return;
        }

        self::assertSame('EUR', $response['costEstimateAmount']['currency']);
        self::assertSame(42, $response['costEstimateAmount']['value']);
        self::assertSame('Estimate001', $response['costEstimateReference']);
        $bin = $response['cardBin'];
        self::assertSame('411111', $bin['bin']);
        self::assertFalse($bin['commercial']);
        self::assertSame('CREDIT', $bin['fundingSource']);
        self::assertSame('I', $bin['fundsAvailability']);
        self::assertSame('411111', $bin['issuerBin']);
        self::assertSame('Test Bank', $bin['issuingBank']);
        self::assertSame('NL', $bin['issuingCountry']);
        self::assertSame('EUR', $bin['issuingCurrency']);
        self::assertSame('visa', $bin['paymentMethod']);
        self::assertSame('Y', $bin['payoutEligible']);
    }

    private function assertUnauthorizedException(AdyenException $exception): void
    {
        self::assertSame(401, $exception->getStatusCode());
        self::assertSame('Unauthorized client error', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('000', $exception->getError()->getErrorCode());
        self::assertSame('security', $exception->getError()->getErrorType());
        self::assertNull($exception->getError()->getPspReference());
    }
}
