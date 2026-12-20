<?php

namespace Adyen\Tests\Unit\Capital;

use Adyen\Exception\AdyenException;
use Adyen\Model\Capital\Action;
use Adyen\Model\Capital\Amount;
use Adyen\Model\Capital\Balance;
use Adyen\Model\Capital\Disbursement;
use Adyen\Model\Capital\DisbursementInfoUpdate;
use Adyen\Model\Capital\DisbursementRepayment;
use Adyen\Model\Capital\DisbursementRepaymentInfoUpdate;
use Adyen\Model\Capital\Disbursements;
use Adyen\Model\Capital\Fee;
use Adyen\Model\Capital\FundsCollection;
use Adyen\Model\Capital\FundsCollectionType;
use Adyen\Model\Capital\Grant;
use Adyen\Model\Capital\GrantCounterparty;
use Adyen\Model\Capital\GrantInfo;
use Adyen\Model\Capital\GrantInfoCounterparty;
use Adyen\Model\Capital\Grants;
use Adyen\Model\Capital\IbanAccountIdentification;
use Adyen\Model\Capital\Status;
use Adyen\Service\Capital\GrantsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class GrantsApiTest extends BaseTest
{
    /**
     * @dataProvider successGetAllGrantDisbursementsProvider
     */
    public function testGetAllGrantDisbursementsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $service->getAllGrantDisbursements('GR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grants/GR_01/disbursements',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllGrantDisbursementsProvider
     */
    public function testGetAllGrantDisbursementsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createLiveConfiguration(), $client);

        $service->getAllGrantDisbursements('GR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grants/GR_01/disbursements',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllGrantDisbursementsProvider
     */
    public function testGetAllGrantDisbursementsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getAllGrantDisbursements('GR_01');
        $this->assertDisbursementsResponse($response);
        $this->assertDisbursementsArray($response);
    }

    /**
     * @dataProvider successGetAllGrantDisbursementsProvider
     */
    public function testGetAllGrantDisbursementsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getAllGrantDisbursements('GR_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDisbursementsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllGrantDisbursementsProvider
     */
    public function testGetAllGrantDisbursementsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllGrantDisbursementsWithHttpInfo('GR_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDisbursementsResponse($response);
    }

    /**
     * @dataProvider successGetAllGrantDisbursementsProvider
     */
    public function testGetAllGrantDisbursementsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->getAllGrantDisbursementsAsync('GR_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDisbursementsResponse($response);
    }

    public function testGetAllGrantDisbursementsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getAllGrantDisbursements('GR_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllGrantDisbursementsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getAllGrantDisbursementsAsync('GR_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllGrantDisbursementsProvider(): array
    {
        return [
            ['tests/Resources/Capital/disbursements-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetAllGrantsProvider
     */
    public function testGetAllGrantsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $service->getAllGrants('AH_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grants?counterpartyAccountHolderId=AH_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllGrantsProvider
     */
    public function testGetAllGrantsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createLiveConfiguration(), $client);

        $service->getAllGrants('AH_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grants?counterpartyAccountHolderId=AH_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAllGrantsProvider
     */
    public function testGetAllGrantsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getAllGrants('AH_01');
        $this->assertGrantsResponse($response);
        $this->assertGrantsArray($response);
    }

    /**
     * @dataProvider successGetAllGrantsProvider
     */
    public function testGetAllGrantsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getAllGrants('AH_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantsArray($resultArray);
    }

    /**
     * @dataProvider successGetAllGrantsProvider
     */
    public function testGetAllGrantsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAllGrantsWithHttpInfo('AH_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantsResponse($response);
    }

    /**
     * @dataProvider successGetAllGrantsProvider
     */
    public function testGetAllGrantsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->getAllGrantsAsync('AH_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantsResponse($response);
    }

    public function testGetAllGrantsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getAllGrants('AH_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAllGrantsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getAllGrantsAsync('AH_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAllGrantsProvider(): array
    {
        return [
            ['tests/Resources/Capital/grants-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetGrantProvider
     */
    public function testGetGrantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $service->getGrant('GR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grants/GR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantProvider
     */
    public function testGetGrantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createLiveConfiguration(), $client);

        $service->getGrant('GR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grants/GR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantProvider
     */
    public function testGetGrantSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getGrant('GR_01');
        $this->assertGrantResponse($response);
        $this->assertGrantArray($response);
    }

    /**
     * @dataProvider successGetGrantProvider
     */
    public function testGetGrantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getGrant('GR_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantArray($resultArray);
    }

    /**
     * @dataProvider successGetGrantProvider
     */
    public function testGetGrantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getGrantWithHttpInfo('GR_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantResponse($response);
    }

    /**
     * @dataProvider successGetGrantProvider
     */
    public function testGetGrantAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->getGrantAsync('GR_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantResponse($response);
    }

    public function testGetGrantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getGrant('GR_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetGrantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantAsync('GR_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetGrantProvider(): array
    {
        return [
            ['tests/Resources/Capital/grant-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetGrantDisbursementProvider
     */
    public function testGetGrantDisbursementSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $service->getGrantDisbursement('GR_01', 'DI_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grants/GR_01/disbursements/DI_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantDisbursementProvider
     */
    public function testGetGrantDisbursementSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createLiveConfiguration(), $client);

        $service->getGrantDisbursement('GR_01', 'DI_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grants/GR_01/disbursements/DI_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetGrantDisbursementProvider
     */
    public function testGetGrantDisbursementSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getGrantDisbursement('GR_01', 'DI_01');
        $this->assertDisbursementResponse($response);
        $this->assertDisbursementArray($response);
    }

    /**
     * @dataProvider successGetGrantDisbursementProvider
     */
    public function testGetGrantDisbursementSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->getGrantDisbursement('GR_01', 'DI_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDisbursementArray($resultArray);
    }

    /**
     * @dataProvider successGetGrantDisbursementProvider
     */
    public function testGetGrantDisbursementSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getGrantDisbursementWithHttpInfo('GR_01', 'DI_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDisbursementResponse($response);
    }

    /**
     * @dataProvider successGetGrantDisbursementProvider
     */
    public function testGetGrantDisbursementAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->getGrantDisbursementAsync('GR_01', 'DI_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDisbursementResponse($response);
    }

    public function testGetGrantDisbursementOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantDisbursement('GR_01', 'DI_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetGrantDisbursementAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantDisbursementAsync('GR_01', 'DI_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetGrantDisbursementProvider(): array
    {
        return [
            ['tests/Resources/Capital/disbursement-success.json', 200],
        ];
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $service->requestGrant(new GrantInfo($this->requestGrantRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grants',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createLiveConfiguration(), $client);

        $service->requestGrant(new GrantInfo($this->requestGrantRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grants',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $request = (new GrantInfo())
            ->setCounterparty(
                (new GrantInfoCounterparty())->setBalanceAccountId('BA_01')->setTransferInstrumentId('TI_01')
            )
            ->setGrantAccountId('GA_01')
            ->setGrantOfferId('GO_01');

        $response = $service->requestGrant($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->requestGrantRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGrantResponse($response);
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $params = $this->requestGrantRequestData();
        $response = $service->requestGrant(new GrantInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertGrantArray($response);
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->requestGrant(new GrantInfo($this->requestGrantRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGrantArray($resultArray);
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->requestGrantWithHttpInfo(
            new GrantInfo($this->requestGrantRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantResponse($response);
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->requestGrantAsync(new GrantInfo($this->requestGrantRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGrantResponse($response);
    }

    /**
     * @dataProvider successRequestGrantProvider
     */
    public function testRequestGrantAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->requestGrantAsyncWithHttpInfo(new GrantInfo($this->requestGrantRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGrantResponse($response);
    }

    public function testRequestGrantOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->requestGrant(new GrantInfo($this->requestGrantRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRequestGrantAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->requestGrantAsync(new GrantInfo($this->requestGrantRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRequestGrantProvider(): array
    {
        return [
            ['tests/Resources/Capital/grant-success.json', 200],
        ];
    }

    private function requestGrantRequestData(): array
    {
        return [
            'counterparty' => [
                'balanceAccountId' => 'BA_01',
                'transferInstrumentId' => 'TI_01',
            ],
            'grantAccountId' => 'GA_01',
            'grantOfferId' => 'GO_01',
        ];
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $service->updateGrantDisbursement(
            'GR_01',
            'DI_01',
            new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/capital/v1/grants/GR_01/disbursements/DI_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createLiveConfiguration(), $client);

        $service->updateGrantDisbursement(
            'GR_01',
            'DI_01',
            new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/capital/v1/grants/GR_01/disbursements/DI_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $request = (new DisbursementInfoUpdate())
            ->setRepayment(
                (new DisbursementRepaymentInfoUpdate())
                    ->setBasisPoints(1000)
                    ->setUpdateDescription('Adjusted repayment rate')
            );

        $response = $service->updateGrantDisbursement('GR_01', 'DI_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateGrantDisbursementRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDisbursementResponse($response);
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $params = $this->updateGrantDisbursementRequestData();
        $response = $service->updateGrantDisbursement('GR_01', 'DI_01', new DisbursementInfoUpdate($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDisbursementArray($response);
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $response = $service->updateGrantDisbursement(
            'GR_01',
            'DI_01',
            new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDisbursementArray($resultArray);
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateGrantDisbursementWithHttpInfo(
            'GR_01',
            'DI_01',
            new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDisbursementResponse($response);
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->updateGrantDisbursementAsync(
            'GR_01',
            'DI_01',
            new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDisbursementResponse($response);
    }

    /**
     * @dataProvider successUpdateGrantDisbursementProvider
     */
    public function testUpdateGrantDisbursementAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new GrantsApi($this->createConfiguration(), $client);

        $promise = $service->updateGrantDisbursementAsyncWithHttpInfo(
            'GR_01',
            'DI_01',
            new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDisbursementResponse($response);
    }

    public function testUpdateGrantDisbursementOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->updateGrantDisbursement(
                'GR_01',
                'DI_01',
                new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateGrantDisbursementAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-403-error.json', 403);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->updateGrantDisbursementAsync(
                'GR_01',
                'DI_01',
                new DisbursementInfoUpdate($this->updateGrantDisbursementRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateGrantDisbursementProvider(): array
    {
        return [
            ['tests/Resources/Capital/disbursement-success.json', 200],
        ];
    }

    private function updateGrantDisbursementRequestData(): array
    {
        return [
            'repayment' => [
                'basisPoints' => 1000,
                'updateDescription' => 'Adjusted repayment rate',
            ],
        ];
    }

    public function testGetGrantOnNotFoundResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-404-error.json', 404);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getGrant('GR_MISSING');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertNotFoundException($exception);
        }
    }

    public function testRequestGrantOnValidationErrorThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-422-error.json', 422);
        $service = new GrantsApi($this->createConfiguration(), $client);
        $params = $this->requestGrantRequestData();
        $params['grantAccountId'] = 'GA_INVALID';
        $params['grantOfferId'] = 'GO_INVALID';

        try {
            $service->requestGrant(new GrantInfo($params));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertValidationException($exception);
        }
    }

    public function testGetGrantAsyncOnNotFoundResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-404-error.json', 404);
        $service = new GrantsApi($this->createConfiguration(), $client);

        try {
            $service->getGrantAsync('GR_MISSING')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertNotFoundException($exception);
        }
    }

    public function testRequestGrantAsyncOnValidationErrorThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Capital/capital-422-error.json', 422);
        $service = new GrantsApi($this->createConfiguration(), $client);
        $params = $this->requestGrantRequestData();
        $params['grantAccountId'] = 'GA_INVALID';
        $params['grantOfferId'] = 'GO_INVALID';

        try {
            $service->requestGrantAsync(new GrantInfo($params))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertValidationException($exception);
        }
    }
    private function assertNotFoundException(AdyenException $exception): void
    {
        self::assertSame(404, $exception->getStatusCode());
        self::assertSame('Not Found: Grant GR_MISSING was not found', $exception->getMessage());
        $error = $exception->getError();
        self::assertNotNull($error);
        self::assertSame(404, $error->getStatus());
        self::assertSame('404', $error->getErrorCode());
        self::assertSame('Not Found', $error->getTitle());
        self::assertSame('Grant GR_MISSING was not found', $error->getDetail());
        self::assertSame('https://docs.adyen.com/errors/not-found', $error->getErrorType());
        self::assertSame('/capital/v1/grants/GR_MISSING', $error->getInstance());
        self::assertSame('REQUEST_404', $error->getRequestId());
        self::assertNull($error->getInvalidFields());
    }

    private function assertValidationException(AdyenException $exception): void
    {
        self::assertSame(422, $exception->getStatusCode());
        self::assertSame(
            'Unprocessable Entity: The grant request contains invalid fields',
            $exception->getMessage()
        );
        $error = $exception->getError();
        self::assertNotNull($error);
        self::assertSame(422, $error->getStatus());
        self::assertSame('422', $error->getErrorCode());
        self::assertSame('Unprocessable Entity', $error->getTitle());
        self::assertSame('The grant request contains invalid fields', $error->getDetail());
        self::assertSame('https://docs.adyen.com/errors/validation', $error->getErrorType());
        self::assertSame('/capital/v1/grants', $error->getInstance());
        self::assertSame('REQUEST_422', $error->getRequestId());
        $invalidFields = $error->getInvalidFields();
        self::assertIsArray($invalidFields);
        self::assertCount(2, $invalidFields);
        self::assertSame('grantAccountId', $invalidFields[0]['name']);
        self::assertSame('GA_INVALID', $invalidFields[0]['value']);
        self::assertSame('The grant account does not exist', $invalidFields[0]['message']);
        self::assertSame('grantOfferId', $invalidFields[1]['name']);
        self::assertSame('GO_INVALID', $invalidFields[1]['value']);
        self::assertSame('The grant offer does not exist', $invalidFields[1]['message']);
    }

    private function assertDisbursementsResponse(Disbursements $response): void
    {
        self::assertInstanceOf(Disbursements::class, $response);
        $disbursements = $response->getDisbursements();
        self::assertCount(1, $disbursements);
        $this->assertDisbursementResponse($disbursements[0]);
    }

    private function assertDisbursementsArray(array|Disbursements $response): void
    {
        $disbursements = $response['disbursements'];
        self::assertCount(1, $disbursements);
        $this->assertDisbursementArray($disbursements[0]);
    }

    private function assertGrantsResponse(Grants $response): void
    {
        self::assertInstanceOf(Grants::class, $response);
        $grants = $response->getGrants();
        self::assertCount(1, $grants);
        $this->assertGrantResponse($grants[0]);
    }

    private function assertGrantsArray(array|Grants $response): void
    {
        $grants = $response['grants'];
        self::assertCount(1, $grants);
        $this->assertGrantArray($grants[0]);
    }

    private function assertGrantResponse(Grant $response): void
    {
        self::assertInstanceOf(Grant::class, $response);
        $balances = $response->getBalances();
        self::assertInstanceOf(Balance::class, $balances);
        self::assertSame('EUR', $balances->getCurrency());
        self::assertSame(500, $balances->getFee());
        self::assertSame(10000, $balances->getPrincipal());
        self::assertSame(10500, $balances->getTotal());
        $counterparty = $response->getCounterparty();
        self::assertInstanceOf(GrantCounterparty::class, $counterparty);
        self::assertSame('AH_01', $counterparty->getAccountHolderId());
        self::assertSame('BA_01', $counterparty->getBalanceAccountId());
        self::assertSame('TI_01', $counterparty->getTransferInstrumentId());
        self::assertSame('GA_01', $response->getGrantAccountId());
        self::assertSame('GO_01', $response->getGrantOfferId());
        self::assertSame('GR_01', $response->getId());
        $status = $response->getStatus();
        self::assertInstanceOf(Status::class, $status);
        $actions = $status->getActions();
        self::assertCount(1, $actions);
        $action = $actions[0];
        self::assertInstanceOf(Action::class, $action);
        self::assertSame('signContract', $action->getActionCode());
        self::assertSame(true, $action->getResolved());
        self::assertSame(Status::CODE_ACTIVE, $status->getCode());
    }

    private function assertGrantArray(array|Grant $response): void
    {
        $balances = $response['balances'];
        self::assertSame('EUR', $balances['currency']);
        self::assertSame(500, $balances['fee']);
        self::assertSame(10000, $balances['principal']);
        self::assertSame(10500, $balances['total']);
        $counterparty = $response['counterparty'];
        self::assertSame('AH_01', $counterparty['accountHolderId']);
        self::assertSame('BA_01', $counterparty['balanceAccountId']);
        self::assertSame('TI_01', $counterparty['transferInstrumentId']);
        self::assertSame('GA_01', $response['grantAccountId']);
        self::assertSame('GO_01', $response['grantOfferId']);
        self::assertSame('GR_01', $response['id']);
        $status = $response['status'];
        $actions = $status['actions'];
        self::assertCount(1, $actions);
        $action = $actions[0];
        self::assertSame('signContract', $action['actionCode']);
        self::assertSame(true, $action['resolved']);
        self::assertSame(Status::CODE_ACTIVE, $status['code']);
    }

    private function assertDisbursementResponse(Disbursement $response): void
    {
        self::assertInstanceOf(Disbursement::class, $response);
        self::assertSame('AH_01', $response->getAccountHolderId());
        $amount = $response->getAmount();
        self::assertInstanceOf(Amount::class, $amount);
        self::assertSame('EUR', $amount->getCurrency());
        self::assertSame(10000, $amount->getValue());
        self::assertSame('BA_01', $response->getBalanceAccountId());
        $balances = $response->getBalances();
        self::assertInstanceOf(Balance::class, $balances);
        self::assertSame('EUR', $balances->getCurrency());
        self::assertSame(500, $balances->getFee());
        self::assertSame(10000, $balances->getPrincipal());
        self::assertSame(10500, $balances->getTotal());
        $fee = $response->getFee();
        self::assertInstanceOf(Fee::class, $fee);
        $feeAmount = $fee->getAmount();
        self::assertInstanceOf(Amount::class, $feeAmount);
        self::assertSame('EUR', $feeAmount->getCurrency());
        self::assertSame(500, $feeAmount->getValue());
        $fundsCollections = $response->getFundsCollections();
        self::assertCount(1, $fundsCollections);
        $fundsCollection = $fundsCollections[0];
        self::assertInstanceOf(FundsCollection::class, $fundsCollection);
        $accountIdentification = $fundsCollection->getAccountIdentification();
        self::assertInstanceOf(IbanAccountIdentification::class, $accountIdentification);
        self::assertSame('MOCKNL2A', $accountIdentification->getBic());
        self::assertSame('NL13TEST0123456789', $accountIdentification->getIban());
        self::assertSame('iban', $accountIdentification->getType());
        self::assertSame(FundsCollectionType::UNSCHEDULED_REPAYMENT, $fundsCollection->getFundsCollectionType());
        self::assertSame('GR_01', $response->getGrantId());
        self::assertSame('DI_01', $response->getId());
        $repayment = $response->getRepayment();
        self::assertInstanceOf(DisbursementRepayment::class, $repayment);
        self::assertSame(1000, $repayment->getBasisPoints());
        self::assertSame('Adjusted repayment rate', $repayment->getUpdateDescription());
    }

    private function assertDisbursementArray(array|Disbursement $response): void
    {
        self::assertSame('AH_01', $response['accountHolderId']);
        $amount = $response['amount'];
        self::assertSame('EUR', $amount['currency']);
        self::assertSame(10000, $amount['value']);
        self::assertSame('BA_01', $response['balanceAccountId']);
        $balances = $response['balances'];
        self::assertSame('EUR', $balances['currency']);
        self::assertSame(500, $balances['fee']);
        self::assertSame(10000, $balances['principal']);
        self::assertSame(10500, $balances['total']);
        $fee = $response['fee'];
        $feeAmount = $fee['amount'];
        self::assertSame('EUR', $feeAmount['currency']);
        self::assertSame(500, $feeAmount['value']);
        $fundsCollections = $response['fundsCollections'];
        self::assertCount(1, $fundsCollections);
        $fundsCollection = $fundsCollections[0];
        $accountIdentification = $fundsCollection['accountIdentification'];
        self::assertSame('MOCKNL2A', $accountIdentification['bic']);
        self::assertSame('NL13TEST0123456789', $accountIdentification['iban']);
        self::assertSame('iban', $accountIdentification['type']);
        self::assertSame(FundsCollectionType::UNSCHEDULED_REPAYMENT, $fundsCollection['fundsCollectionType']);
        self::assertSame('GR_01', $response['grantId']);
        self::assertSame('DI_01', $response['id']);
        $repayment = $response['repayment'];
        self::assertSame(1000, $repayment['basisPoints']);
        self::assertSame('Adjusted repayment rate', $repayment['updateDescription']);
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
