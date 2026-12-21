<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\CreateMerchantRequest;
use Adyen\Model\Management\CreateMerchantResponse;
use Adyen\Model\Management\DataCenter;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListMerchantResponse;
use Adyen\Model\Management\Merchant;
use Adyen\Model\Management\MerchantLinks;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\RequestActivationResponse;
use Adyen\Service\Management\AccountMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class AccountMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $service->createMerchantAccount(new CreateMerchantRequest($this->createMerchantAccountRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createMerchantAccount(new CreateMerchantRequest($this->createMerchantAccountRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new CreateMerchantRequest())
            ->setBusinessLineId('businessLineId value')
            ->setCompanyId('companyId value')
            ->setDescription('Unit test configuration')
            ->setLegalEntityId('LE_01')
            ->setPricingPlan('pricingPlan value')
            ->setReference('REFERENCE_01');

        $response = $service->createMerchantAccount($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createMerchantAccountRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateMerchantResponse($response);
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createMerchantAccountRequestData();
        $response = $service->createMerchantAccount(new CreateMerchantRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createMerchantAccountRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateMerchantArray($response);
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createMerchantAccount(
            new CreateMerchantRequest($this->createMerchantAccountRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCreateMerchantArray($resultArray);
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createMerchantAccountWithHttpInfo(
            new CreateMerchantRequest($this->createMerchantAccountRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateMerchantResponse($response);
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createMerchantAccountAsync(
            new CreateMerchantRequest($this->createMerchantAccountRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCreateMerchantResponse($response);
    }

    /**
     * @dataProvider successCreateMerchantAccountProvider
     */
    public function testCreateMerchantAccountAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createMerchantAccountAsyncWithHttpInfo(
            new CreateMerchantRequest($this->createMerchantAccountRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateMerchantResponse($response);
    }

    public function testCreateMerchantAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createMerchantAccount(new CreateMerchantRequest($this->createMerchantAccountRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateMerchantAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createMerchantAccountAsync(
                new CreateMerchantRequest($this->createMerchantAccountRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateMerchantAccountProvider(): array
    {
        return [
            ['tests/Resources/Management/create-merchant-account-success.json', 200],
        ];
    }

    private function createMerchantAccountRequestData(): array
    {
        return [
            'businessLineId' => 'businessLineId value',
            'companyId' => 'companyId value',
            'description' => 'Unit test configuration',
            'legalEntityId' => 'LE_01',
            'pricingPlan' => 'pricingPlan value',
            'reference' => 'REFERENCE_01',
        ];
    }

    /**
     * @dataProvider successGetMerchantAccountProvider
     */
    public function testGetMerchantAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $service->getMerchantAccount('TestMerchant1');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/TestMerchant1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetMerchantAccountProvider
     */
    public function testGetMerchantAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getMerchantAccount('TestMerchant1');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/TestMerchant1',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetMerchantAccountProvider
     */
    public function testGetMerchantAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getMerchantAccount('TestMerchant1');
        $this->assertMerchantResponse($response);
        $this->assertMerchantArray($response);
    }

    /**
     * @dataProvider successGetMerchantAccountProvider
     */
    public function testGetMerchantAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getMerchantAccount('TestMerchant1');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertMerchantArray($resultArray);
    }

    /**
     * @dataProvider successGetMerchantAccountProvider
     */
    public function testGetMerchantAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getMerchantAccountWithHttpInfo('TestMerchant1');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertMerchantResponse($response);
    }

    /**
     * @dataProvider successGetMerchantAccountProvider
     */
    public function testGetMerchantAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getMerchantAccountAsync('TestMerchant1');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertMerchantResponse($response);
    }

    public function testGetMerchantAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getMerchantAccount('TestMerchant1');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetMerchantAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getMerchantAccountAsync('TestMerchant1')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetMerchantAccountProvider(): array
    {
        return [
            ['tests/Resources/Management/get-merchant-by-id-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listMerchantAccounts(pageSize: 2);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants?pageSize=2',
            (string) $request->getUri()
        );
        $this->assertListMerchantResponse($response);
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listMerchantAccounts(null, 2);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants?pageSize=2',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listMerchantAccounts();
        $this->assertListMerchantResponse($response);
        $this->assertListMerchantArray($response);
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listMerchantAccounts(null, 2);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListMerchantArray($resultArray);
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listMerchantAccountsWithHttpInfo(null, 2);

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListMerchantResponse($response);
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listMerchantAccountsAsync(null, 2);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListMerchantResponse($response);
    }

    public function testListMerchantAccountsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listMerchantAccounts(null, 2);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListMerchantAccountsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listMerchantAccountsAsync(null, 2)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListMerchantAccountsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-merchants-success.json', 200],
        ];
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $service->requestToActivateMerchantAccount('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/activate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->requestToActivateMerchantAccount('MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/activate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->requestToActivateMerchantAccount('MERCHANT_01');
        $this->assertRequestActivationResponse($response);
        $this->assertRequestActivationArray($response);
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->requestToActivateMerchantAccount('MERCHANT_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRequestActivationArray($resultArray);
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->requestToActivateMerchantAccountWithHttpInfo(
            'MERCHANT_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRequestActivationResponse($response);
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->requestToActivateMerchantAccountAsync('MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRequestActivationResponse($response);
    }

    /**
     * @dataProvider successRequestToActivateMerchantAccountProvider
     */
    public function testRequestToActivateMerchantAccountAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->requestToActivateMerchantAccountAsyncWithHttpInfo('MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRequestActivationResponse($response);
    }

    public function testRequestToActivateMerchantAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->requestToActivateMerchantAccount('MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRequestToActivateMerchantAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->requestToActivateMerchantAccountAsync('MERCHANT_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRequestToActivateMerchantAccountProvider(): array
    {
        return [
            ['tests/Resources/Management/request-to-activate-merchant-account-success.json', 200],
        ];
    }

    private function assertCreateMerchantResponse(CreateMerchantResponse $response): void
    {
        self::assertInstanceOf(CreateMerchantResponse::class, $response);
        self::assertSame('businessLineId value', $response->getBusinessLineId());
        self::assertSame('companyId value', $response->getCompanyId());
        self::assertSame('Unit test configuration', $response->getDescription());
        self::assertSame('ID_01', $response->getId());
        self::assertSame('LE_01', $response->getLegalEntityId());
        self::assertSame('pricingPlan value', $response->getPricingPlan());
    }

    private function assertCreateMerchantArray(array|CreateMerchantResponse $response): void
    {
        self::assertSame('businessLineId value', $response['businessLineId']);
        self::assertSame('companyId value', $response['companyId']);
        self::assertSame('Unit test configuration', $response['description']);
        self::assertSame('ID_01', $response['id']);
        self::assertSame('LE_01', $response['legalEntityId']);
        self::assertSame('pricingPlan value', $response['pricingPlan']);
    }

    private function assertMerchantResponse(Merchant $response): void
    {
        self::assertInstanceOf(Merchant::class, $response);
        self::assertSame('TestMerchant1', $response->getId());
        self::assertSame('TestMerchant1', $response->getName());
        self::assertSame('Demo', $response->getCompanyId());
        self::assertSame('manual', $response->getCaptureDelay());
        self::assertSame('Ecommerce', $response->getDefaultShopperInteraction());
        self::assertSame('Active', $response->getStatus());
        self::assertSame('https://adyen03-TestMerchant1.store/Sites-Site', $response->getShopWebAddress());
        self::assertSame('Amsterdam', $response->getMerchantCity());
        self::assertSame('EUR', $response->getPrimarySettlementCurrency());
        $dataCenters = $response->getDataCenters();
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertInstanceOf(DataCenter::class, $dataCenter);
        self::assertSame('default', $dataCenter->getName());
        self::assertSame('', $dataCenter->getLivePrefix());
        $links = $response->getLinks();
        self::assertInstanceOf(MerchantLinks::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchant1', $self->getHref());
        $apiCredentials = $links->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchant1/apiCredentials',
            $apiCredentials->getHref()
        );
        $users = $links->getUsers();
        self::assertInstanceOf(LinksElement::class, $users);
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchant1/users', $users->getHref());
        $webhooks = $links->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks);
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchant1/webhooks', $webhooks->getHref());
        self::assertSame('TestMerchant1', $response->getDescription());
    }

    private function assertMerchantArray(array|Merchant $response): void
    {
        self::assertSame('TestMerchant1', $response['id']);
        self::assertSame('TestMerchant1', $response['name']);
        self::assertSame('Demo', $response['companyId']);
        self::assertSame('manual', $response['captureDelay']);
        self::assertSame('Ecommerce', $response['defaultShopperInteraction']);
        self::assertSame('Active', $response['status']);
        self::assertSame('https://adyen03-TestMerchant1.store/Sites-Site', $response['shopWebAddress']);
        self::assertSame('Amsterdam', $response['merchantCity']);
        self::assertSame('EUR', $response['primarySettlementCurrency']);
        $dataCenters = $response['dataCenters'];
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertSame('default', $dataCenter['name']);
        self::assertSame('', $dataCenter['livePrefix']);
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchant1', $self['href']);
        $apiCredentials = $links['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchant1/apiCredentials',
            $apiCredentials['href']
        );
        $users = $links['users'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchant1/users', $users['href']);
        $webhooks = $links['webhooks'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchant1/webhooks', $webhooks['href']);
        self::assertSame('TestMerchant1', $response['description']);
    }

    private function assertListMerchantResponse(ListMerchantResponse $response): void
    {
        self::assertInstanceOf(ListMerchantResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(PaginationLinks::class, $links);
        $first = $links->getFirst();
        self::assertInstanceOf(LinksElement::class, $first);
        self::assertSame('https://management-test.adyen.com/v1/merchants?pageNumber=1&pageSize=10', $first->getHref());
        $last = $links->getLast();
        self::assertInstanceOf(LinksElement::class, $last);
        self::assertSame('https://management-test.adyen.com/v1/merchants?pageNumber=1&pageSize=10', $last->getHref());
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('https://management-test.adyen.com/v1/merchants?pageNumber=1&pageSize=10', $self->getHref());
        self::assertSame(2, $response->getItemsTotal());
        self::assertSame(1, $response->getPagesTotal());
        $data = $response->getData();
        self::assertCount(2, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Merchant::class, $dataItem);
        self::assertSame('TestMerchantAccount1', $dataItem->getId());
        self::assertSame('TestMerchantAccount1', $dataItem->getName());
        self::assertSame('Demo', $dataItem->getCompanyId());
        self::assertSame('manual', $dataItem->getCaptureDelay());
        self::assertSame('Ecommerce', $dataItem->getDefaultShopperInteraction());
        self::assertSame('Active', $dataItem->getStatus());
        self::assertSame('https://TestMerchantAccount1.store/Sites-Site', $dataItem->getShopWebAddress());
        self::assertSame('Amsterdam', $dataItem->getMerchantCity());
        self::assertSame('EUR', $dataItem->getPrimarySettlementCurrency());
        $dataCenters = $dataItem->getDataCenters();
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertInstanceOf(DataCenter::class, $dataCenter);
        self::assertSame('default', $dataCenter->getName());
        self::assertSame('', $dataCenter->getLivePrefix());
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(MerchantLinks::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchantAccount1', $self2->getHref());
        $apiCredentials = $links2->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount1/apiCredentials',
            $apiCredentials->getHref()
        );
        $users = $links2->getUsers();
        self::assertInstanceOf(LinksElement::class, $users);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount1/users',
            $users->getHref()
        );
        $webhooks = $links2->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount1/webhooks',
            $webhooks->getHref()
        );
        self::assertSame('TestMerchantAccount1', $dataItem->getDescription());
        $dataItem2 = $data[1];
        self::assertInstanceOf(Merchant::class, $dataItem2);
        self::assertSame('TestMerchantAccount2', $dataItem2->getId());
        self::assertSame('TestMerchantAccount2', $dataItem2->getName());
        self::assertSame('Demo', $dataItem2->getCompanyId());
        self::assertSame('immediate', $dataItem2->getCaptureDelay());
        self::assertSame('Ecommerce', $dataItem2->getDefaultShopperInteraction());
        self::assertSame('Active', $dataItem2->getStatus());
        self::assertSame('https://TestMerchantAccount1.store/Sites-Site', $dataItem2->getShopWebAddress());
        self::assertSame('Amsterdam', $dataItem2->getMerchantCity());
        self::assertSame('EUR', $dataItem2->getPrimarySettlementCurrency());
        $dataCenters2 = $dataItem2->getDataCenters();
        self::assertCount(1, $dataCenters2);
        $dataCenter2 = $dataCenters2[0];
        self::assertInstanceOf(DataCenter::class, $dataCenter2);
        self::assertSame('default', $dataCenter2->getName());
        self::assertSame('', $dataCenter2->getLivePrefix());
        $links3 = $dataItem2->getLinks();
        self::assertInstanceOf(MerchantLinks::class, $links3);
        $self3 = $links3->getSelf();
        self::assertInstanceOf(LinksElement::class, $self3);
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchantAccount2', $self3->getHref());
        $apiCredentials2 = $links3->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials2);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount2/apiCredentials',
            $apiCredentials2->getHref()
        );
        $users2 = $links3->getUsers();
        self::assertInstanceOf(LinksElement::class, $users2);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount2/users',
            $users2->getHref()
        );
        $webhooks2 = $links3->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks2);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount2/webhooks',
            $webhooks2->getHref()
        );
        self::assertSame('TestMerchantAccount2', $dataItem2->getDescription());
    }

    private function assertListMerchantArray(array|ListMerchantResponse $response): void
    {
        $links = $response['links'];
        $first = $links['first'];
        self::assertSame('https://management-test.adyen.com/v1/merchants?pageNumber=1&pageSize=10', $first['href']);
        $last = $links['last'];
        self::assertSame('https://management-test.adyen.com/v1/merchants?pageNumber=1&pageSize=10', $last['href']);
        $self = $links['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants?pageNumber=1&pageSize=10', $self['href']);
        self::assertSame(2, $response['itemsTotal']);
        self::assertSame(1, $response['pagesTotal']);
        $data = $response['data'];
        self::assertCount(2, $data);
        $dataItem = $data[0];
        self::assertSame('TestMerchantAccount1', $dataItem['id']);
        self::assertSame('TestMerchantAccount1', $dataItem['name']);
        self::assertSame('Demo', $dataItem['companyId']);
        self::assertSame('manual', $dataItem['captureDelay']);
        self::assertSame('Ecommerce', $dataItem['defaultShopperInteraction']);
        self::assertSame('Active', $dataItem['status']);
        self::assertSame('https://TestMerchantAccount1.store/Sites-Site', $dataItem['shopWebAddress']);
        self::assertSame('Amsterdam', $dataItem['merchantCity']);
        self::assertSame('EUR', $dataItem['primarySettlementCurrency']);
        $dataCenters = $dataItem['dataCenters'];
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertSame('default', $dataCenter['name']);
        self::assertSame('', $dataCenter['livePrefix']);
        $links2 = $dataItem['links'];
        $self2 = $links2['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchantAccount1', $self2['href']);
        $apiCredentials = $links2['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount1/apiCredentials',
            $apiCredentials['href']
        );
        $users = $links2['users'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchantAccount1/users', $users['href']);
        $webhooks = $links2['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount1/webhooks',
            $webhooks['href']
        );
        self::assertSame('TestMerchantAccount1', $dataItem['description']);
        $dataItem2 = $data[1];
        self::assertSame('TestMerchantAccount2', $dataItem2['id']);
        self::assertSame('TestMerchantAccount2', $dataItem2['name']);
        self::assertSame('Demo', $dataItem2['companyId']);
        self::assertSame('immediate', $dataItem2['captureDelay']);
        self::assertSame('Ecommerce', $dataItem2['defaultShopperInteraction']);
        self::assertSame('Active', $dataItem2['status']);
        self::assertSame('https://TestMerchantAccount1.store/Sites-Site', $dataItem2['shopWebAddress']);
        self::assertSame('Amsterdam', $dataItem2['merchantCity']);
        self::assertSame('EUR', $dataItem2['primarySettlementCurrency']);
        $dataCenters2 = $dataItem2['dataCenters'];
        self::assertCount(1, $dataCenters2);
        $dataCenter2 = $dataCenters2[0];
        self::assertSame('default', $dataCenter2['name']);
        self::assertSame('', $dataCenter2['livePrefix']);
        $links3 = $dataItem2['links'];
        $self3 = $links3['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchantAccount2', $self3['href']);
        $apiCredentials2 = $links3['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount2/apiCredentials',
            $apiCredentials2['href']
        );
        $users2 = $links3['users'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/TestMerchantAccount2/users', $users2['href']);
        $webhooks2 = $links3['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/TestMerchantAccount2/webhooks',
            $webhooks2['href']
        );
        self::assertSame('TestMerchantAccount2', $dataItem2['description']);
    }

    private function assertRequestActivationResponse(RequestActivationResponse $response): void
    {
        self::assertInstanceOf(RequestActivationResponse::class, $response);
        self::assertSame('companyId value', $response->getCompanyId());
        self::assertSame('merchantId value', $response->getMerchantId());
    }

    private function assertRequestActivationArray(array|RequestActivationResponse $response): void
    {
        self::assertSame('companyId value', $response['companyId']);
        self::assertSame('merchantId value', $response['merchantId']);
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
