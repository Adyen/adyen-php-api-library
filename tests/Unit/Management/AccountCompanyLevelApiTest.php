<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\Company;
use Adyen\Model\Management\CompanyLinks;
use Adyen\Model\Management\DataCenter;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListCompanyResponse;
use Adyen\Model\Management\ListMerchantResponse;
use Adyen\Model\Management\Merchant;
use Adyen\Model\Management\MerchantLinks;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Service\Management\AccountCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class AccountCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGetCompanyAccountProvider
     */
    public function testGetCompanyAccountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $service->getCompanyAccount('YOUR_COMPANY_ACCOUNT');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/YOUR_COMPANY_ACCOUNT',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCompanyAccountProvider
     */
    public function testGetCompanyAccountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getCompanyAccount('YOUR_COMPANY_ACCOUNT');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/YOUR_COMPANY_ACCOUNT',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetCompanyAccountProvider
     */
    public function testGetCompanyAccountSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getCompanyAccount('YOUR_COMPANY_ACCOUNT');
        $this->assertCompanyResponse($response);
        $this->assertCompanyArray($response);
    }

    /**
     * @dataProvider successGetCompanyAccountProvider
     */
    public function testGetCompanyAccountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getCompanyAccount('YOUR_COMPANY_ACCOUNT');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCompanyArray($resultArray);
    }

    /**
     * @dataProvider successGetCompanyAccountProvider
     */
    public function testGetCompanyAccountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getCompanyAccountWithHttpInfo('YOUR_COMPANY_ACCOUNT');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyResponse($response);
    }

    /**
     * @dataProvider successGetCompanyAccountProvider
     */
    public function testGetCompanyAccountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getCompanyAccountAsync('YOUR_COMPANY_ACCOUNT');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCompanyResponse($response);
    }

    public function testGetCompanyAccountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getCompanyAccount('YOUR_COMPANY_ACCOUNT');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetCompanyAccountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getCompanyAccountAsync('YOUR_COMPANY_ACCOUNT')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetCompanyAccountProvider(): array
    {
        return [
            ['tests/Resources/Management/get-companies-companyId-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListCompanyAccountsProvider
     */
    public function testListCompanyAccountsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $service->listCompanyAccounts(1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListCompanyAccountsProvider
     */
    public function testListCompanyAccountsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listCompanyAccounts(1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListCompanyAccountsProvider
     */
    public function testListCompanyAccountsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listCompanyAccounts(1, 10);
        $this->assertListCompanyResponse($response);
        $this->assertListCompanyArray($response);
    }

    /**
     * @dataProvider successListCompanyAccountsProvider
     */
    public function testListCompanyAccountsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listCompanyAccounts(1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListCompanyArray($resultArray);
    }

    /**
     * @dataProvider successListCompanyAccountsProvider
     */
    public function testListCompanyAccountsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listCompanyAccountsWithHttpInfo(1, 10);

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListCompanyResponse($response);
    }

    /**
     * @dataProvider successListCompanyAccountsProvider
     */
    public function testListCompanyAccountsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listCompanyAccountsAsync(1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListCompanyResponse($response);
    }

    public function testListCompanyAccountsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listCompanyAccounts(1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListCompanyAccountsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listCompanyAccountsAsync(1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListCompanyAccountsProvider(): array
    {
        return [
            ['tests/Resources/Management/get-companies-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $service->listMerchantAccounts('COMPANY_01', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/merchants?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listMerchantAccounts('COMPANY_01', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/merchants?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listMerchantAccounts('COMPANY_01', 1, 10);
        $this->assertListMerchantResponse($response);
        $this->assertListMerchantArray($response);
    }

    /**
     * @dataProvider successListMerchantAccountsProvider
     */
    public function testListMerchantAccountsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listMerchantAccounts('COMPANY_01', 1, 10);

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
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listMerchantAccountsWithHttpInfo('COMPANY_01', 1, 10);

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
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listMerchantAccountsAsync('COMPANY_01', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListMerchantResponse($response);
    }

    public function testListMerchantAccountsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listMerchantAccounts('COMPANY_01', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListMerchantAccountsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listMerchantAccountsAsync('COMPANY_01', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListMerchantAccountsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-merchant-accounts-success.json', 200],
        ];
    }

    private function assertCompanyResponse(Company $response): void
    {
        self::assertInstanceOf(Company::class, $response);
        self::assertSame('YOUR_COMPANY_ACCOUNT', $response->getId());
        self::assertSame('YOUR_SHOP_NAME', $response->getName());
        self::assertSame('Active', $response->getStatus());
        $dataCenters = $response->getDataCenters();
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertInstanceOf(DataCenter::class, $dataCenter);
        self::assertSame('default', $dataCenter->getName());
        self::assertSame('', $dataCenter->getLivePrefix());
        $links = $response->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT', $self->getHref());
        $apiCredentials = $links->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/apiCredentials',
            $apiCredentials->getHref()
        );
        $users = $links->getUsers();
        self::assertInstanceOf(LinksElement::class, $users);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/users',
            $users->getHref()
        );
        $webhooks = $links->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks',
            $webhooks->getHref()
        );
    }

    private function assertCompanyArray(array|Company $response): void
    {
        self::assertSame('YOUR_COMPANY_ACCOUNT', $response['id']);
        self::assertSame('YOUR_SHOP_NAME', $response['name']);
        self::assertSame('Active', $response['status']);
        $dataCenters = $response['dataCenters'];
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertSame('default', $dataCenter['name']);
        self::assertSame('', $dataCenter['livePrefix']);
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT', $self['href']);
        $apiCredentials = $links['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/apiCredentials',
            $apiCredentials['href']
        );
        $users = $links['users'];
        self::assertSame('https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/users', $users['href']);
        $webhooks = $links['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks',
            $webhooks['href']
        );
    }

    private function assertListCompanyResponse(ListCompanyResponse $response): void
    {
        self::assertInstanceOf(ListCompanyResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(PaginationLinks::class, $links);
        $first = $links->getFirst();
        self::assertInstanceOf(LinksElement::class, $first);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=1&pageSize=10',
            $first->getHref()
        );
        $last = $links->getLast();
        self::assertInstanceOf(LinksElement::class, $last);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=3&pageSize=10',
            $last->getHref()
        );
        $next = $links->getNext();
        self::assertInstanceOf(LinksElement::class, $next);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=2&pageSize=10',
            $next->getHref()
        );
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=1&pageSize=10',
            $self->getHref()
        );
        self::assertSame(22, $response->getItemsTotal());
        self::assertSame(3, $response->getPagesTotal());
        $data = $response->getData();
        self::assertCount(10, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Company::class, $dataItem);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_1', $dataItem->getId());
        self::assertSame('YOUR_MERCHANT_NAME_1', $dataItem->getName());
        self::assertSame('Active', $dataItem->getStatus());
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1', $self2->getHref());
        $apiCredentials = $links2->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1/apiCredentials',
            $apiCredentials->getHref()
        );
        $users = $links2->getUsers();
        self::assertInstanceOf(LinksElement::class, $users);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1/users',
            $users->getHref()
        );
        $webhooks = $links2->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1/webhooks',
            $webhooks->getHref()
        );
        $dataItem2 = $data[1];
        self::assertInstanceOf(Company::class, $dataItem2);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_2', $dataItem2->getId());
        self::assertSame('YOUR_MERCHANT_NAME_2', $dataItem2->getName());
        self::assertSame('Active', $dataItem2->getStatus());
        $links3 = $dataItem2->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links3);
        $self3 = $links3->getSelf();
        self::assertInstanceOf(LinksElement::class, $self3);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2', $self3->getHref());
        $apiCredentials2 = $links3->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials2);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2/apiCredentials',
            $apiCredentials2->getHref()
        );
        $users2 = $links3->getUsers();
        self::assertInstanceOf(LinksElement::class, $users2);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2/users',
            $users2->getHref()
        );
        $webhooks2 = $links3->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks2);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2/webhooks',
            $webhooks2->getHref()
        );
        $dataItem3 = $data[2];
        self::assertInstanceOf(Company::class, $dataItem3);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_3', $dataItem3->getId());
        self::assertSame('Active', $dataItem3->getStatus());
        $links4 = $dataItem3->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links4);
        $self4 = $links4->getSelf();
        self::assertInstanceOf(LinksElement::class, $self4);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3', $self4->getHref());
        $apiCredentials3 = $links4->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials3);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3/apiCredentials',
            $apiCredentials3->getHref()
        );
        $users3 = $links4->getUsers();
        self::assertInstanceOf(LinksElement::class, $users3);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3/users',
            $users3->getHref()
        );
        $webhooks3 = $links4->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks3);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3/webhooks',
            $webhooks3->getHref()
        );
        $dataItem4 = $data[3];
        self::assertInstanceOf(Company::class, $dataItem4);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_4', $dataItem4->getId());
        self::assertSame('YOUR_MERCHANT_NAME_4', $dataItem4->getName());
        self::assertSame('Active', $dataItem4->getStatus());
        $links5 = $dataItem4->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links5);
        $self5 = $links5->getSelf();
        self::assertInstanceOf(LinksElement::class, $self5);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4', $self5->getHref());
        $apiCredentials4 = $links5->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials4);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4/apiCredentials',
            $apiCredentials4->getHref()
        );
        $users4 = $links5->getUsers();
        self::assertInstanceOf(LinksElement::class, $users4);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4/users',
            $users4->getHref()
        );
        $webhooks4 = $links5->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks4);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4/webhooks',
            $webhooks4->getHref()
        );
        $dataItem5 = $data[4];
        self::assertInstanceOf(Company::class, $dataItem5);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_5', $dataItem5->getId());
        self::assertSame('YOUR_MERCHANT_NAME_5', $dataItem5->getName());
        self::assertSame('Active', $dataItem5->getStatus());
        $links6 = $dataItem5->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links6);
        $self6 = $links6->getSelf();
        self::assertInstanceOf(LinksElement::class, $self6);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5', $self6->getHref());
        $apiCredentials5 = $links6->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials5);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5/apiCredentials',
            $apiCredentials5->getHref()
        );
        $users5 = $links6->getUsers();
        self::assertInstanceOf(LinksElement::class, $users5);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5/users',
            $users5->getHref()
        );
        $webhooks5 = $links6->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks5);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5/webhooks',
            $webhooks5->getHref()
        );
        $dataItem6 = $data[5];
        self::assertInstanceOf(Company::class, $dataItem6);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_6', $dataItem6->getId());
        self::assertSame('YOUR_MERCHANT_NAME_6', $dataItem6->getName());
        self::assertSame('Active', $dataItem6->getStatus());
        $links7 = $dataItem6->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links7);
        $self7 = $links7->getSelf();
        self::assertInstanceOf(LinksElement::class, $self7);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6', $self7->getHref());
        $apiCredentials6 = $links7->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials6);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6/apiCredentials',
            $apiCredentials6->getHref()
        );
        $users6 = $links7->getUsers();
        self::assertInstanceOf(LinksElement::class, $users6);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6/users',
            $users6->getHref()
        );
        $webhooks6 = $links7->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks6);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6/webhooks',
            $webhooks6->getHref()
        );
        $dataItem7 = $data[6];
        self::assertInstanceOf(Company::class, $dataItem7);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_7', $dataItem7->getId());
        self::assertSame('YOUR_MERCHANT_NAME_7', $dataItem7->getName());
        self::assertSame('Active', $dataItem7->getStatus());
        $links8 = $dataItem7->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links8);
        $self8 = $links8->getSelf();
        self::assertInstanceOf(LinksElement::class, $self8);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7', $self8->getHref());
        $apiCredentials7 = $links8->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials7);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7/apiCredentials',
            $apiCredentials7->getHref()
        );
        $users7 = $links8->getUsers();
        self::assertInstanceOf(LinksElement::class, $users7);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7/users',
            $users7->getHref()
        );
        $webhooks7 = $links8->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks7);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7/webhooks',
            $webhooks7->getHref()
        );
        $dataItem8 = $data[7];
        self::assertInstanceOf(Company::class, $dataItem8);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_8', $dataItem8->getId());
        self::assertSame('YOUR_MERCHANT_NAME_8', $dataItem8->getName());
        self::assertSame('Active', $dataItem8->getStatus());
        $links9 = $dataItem8->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links9);
        $self9 = $links9->getSelf();
        self::assertInstanceOf(LinksElement::class, $self9);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8', $self9->getHref());
        $apiCredentials8 = $links9->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials8);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8/apiCredentials',
            $apiCredentials8->getHref()
        );
        $users8 = $links9->getUsers();
        self::assertInstanceOf(LinksElement::class, $users8);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8/users',
            $users8->getHref()
        );
        $webhooks8 = $links9->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks8);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8/webhooks',
            $webhooks8->getHref()
        );
        $dataItem9 = $data[8];
        self::assertInstanceOf(Company::class, $dataItem9);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_9', $dataItem9->getId());
        self::assertSame('YOUR_MERCHANT_NAME_9', $dataItem9->getName());
        self::assertSame('Active', $dataItem9->getStatus());
        $links10 = $dataItem9->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links10);
        $self10 = $links10->getSelf();
        self::assertInstanceOf(LinksElement::class, $self10);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9', $self10->getHref());
        $apiCredentials9 = $links10->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials9);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9/apiCredentials',
            $apiCredentials9->getHref()
        );
        $users9 = $links10->getUsers();
        self::assertInstanceOf(LinksElement::class, $users9);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9/users',
            $users9->getHref()
        );
        $webhooks9 = $links10->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks9);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9/webhooks',
            $webhooks9->getHref()
        );
        $dataItem10 = $data[9];
        self::assertInstanceOf(Company::class, $dataItem10);
        self::assertSame('YOUR_MERCHANT_ACCOUNT_10', $dataItem10->getId());
        self::assertSame('YOUR_MERCHANT_NAME_10', $dataItem10->getName());
        self::assertSame('Active', $dataItem10->getStatus());
        $links11 = $dataItem10->getLinks();
        self::assertInstanceOf(CompanyLinks::class, $links11);
        $self11 = $links11->getSelf();
        self::assertInstanceOf(LinksElement::class, $self11);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10', $self11->getHref());
        $apiCredentials10 = $links11->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials10);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10/apiCredentials',
            $apiCredentials10->getHref()
        );
        $users10 = $links11->getUsers();
        self::assertInstanceOf(LinksElement::class, $users10);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10/users',
            $users10->getHref()
        );
        $webhooks10 = $links11->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks10);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10/webhooks',
            $webhooks10->getHref()
        );
    }

    private function assertListCompanyArray(array|ListCompanyResponse $response): void
    {
        $links = $response['links'];
        $first = $links['first'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=1&pageSize=10',
            $first['href']
        );
        $last = $links['last'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=3&pageSize=10',
            $last['href']
        );
        $next = $links['next'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=2&pageSize=10',
            $next['href']
        );
        $self = $links['self'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/merchants?pageNumber=1&pageSize=10',
            $self['href']
        );
        self::assertSame(22, $response['itemsTotal']);
        self::assertSame(3, $response['pagesTotal']);
        $data = $response['data'];
        self::assertCount(10, $data);
        $dataItem = $data[0];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_1', $dataItem['id']);
        self::assertSame('YOUR_MERCHANT_NAME_1', $dataItem['name']);
        self::assertSame('Active', $dataItem['status']);
        $links2 = $dataItem['links'];
        $self2 = $links2['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1', $self2['href']);
        $apiCredentials = $links2['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1/apiCredentials',
            $apiCredentials['href']
        );
        $users = $links2['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1/users',
            $users['href']
        );
        $webhooks = $links2['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_1/webhooks',
            $webhooks['href']
        );
        $dataItem2 = $data[1];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_2', $dataItem2['id']);
        self::assertSame('YOUR_MERCHANT_NAME_2', $dataItem2['name']);
        self::assertSame('Active', $dataItem2['status']);
        $links3 = $dataItem2['links'];
        $self3 = $links3['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2', $self3['href']);
        $apiCredentials2 = $links3['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2/apiCredentials',
            $apiCredentials2['href']
        );
        $users2 = $links3['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2/users',
            $users2['href']
        );
        $webhooks2 = $links3['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_2/webhooks',
            $webhooks2['href']
        );
        $dataItem3 = $data[2];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_3', $dataItem3['id']);
        self::assertSame('Active', $dataItem3['status']);
        $links4 = $dataItem3['links'];
        $self4 = $links4['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3', $self4['href']);
        $apiCredentials3 = $links4['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3/apiCredentials',
            $apiCredentials3['href']
        );
        $users3 = $links4['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3/users',
            $users3['href']
        );
        $webhooks3 = $links4['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_3/webhooks',
            $webhooks3['href']
        );
        $dataItem4 = $data[3];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_4', $dataItem4['id']);
        self::assertSame('YOUR_MERCHANT_NAME_4', $dataItem4['name']);
        self::assertSame('Active', $dataItem4['status']);
        $links5 = $dataItem4['links'];
        $self5 = $links5['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4', $self5['href']);
        $apiCredentials4 = $links5['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4/apiCredentials',
            $apiCredentials4['href']
        );
        $users4 = $links5['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4/users',
            $users4['href']
        );
        $webhooks4 = $links5['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_4/webhooks',
            $webhooks4['href']
        );
        $dataItem5 = $data[4];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_5', $dataItem5['id']);
        self::assertSame('YOUR_MERCHANT_NAME_5', $dataItem5['name']);
        self::assertSame('Active', $dataItem5['status']);
        $links6 = $dataItem5['links'];
        $self6 = $links6['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5', $self6['href']);
        $apiCredentials5 = $links6['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5/apiCredentials',
            $apiCredentials5['href']
        );
        $users5 = $links6['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5/users',
            $users5['href']
        );
        $webhooks5 = $links6['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_5/webhooks',
            $webhooks5['href']
        );
        $dataItem6 = $data[5];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_6', $dataItem6['id']);
        self::assertSame('YOUR_MERCHANT_NAME_6', $dataItem6['name']);
        self::assertSame('Active', $dataItem6['status']);
        $links7 = $dataItem6['links'];
        $self7 = $links7['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6', $self7['href']);
        $apiCredentials6 = $links7['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6/apiCredentials',
            $apiCredentials6['href']
        );
        $users6 = $links7['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6/users',
            $users6['href']
        );
        $webhooks6 = $links7['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_6/webhooks',
            $webhooks6['href']
        );
        $dataItem7 = $data[6];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_7', $dataItem7['id']);
        self::assertSame('YOUR_MERCHANT_NAME_7', $dataItem7['name']);
        self::assertSame('Active', $dataItem7['status']);
        $links8 = $dataItem7['links'];
        $self8 = $links8['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7', $self8['href']);
        $apiCredentials7 = $links8['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7/apiCredentials',
            $apiCredentials7['href']
        );
        $users7 = $links8['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7/users',
            $users7['href']
        );
        $webhooks7 = $links8['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_7/webhooks',
            $webhooks7['href']
        );
        $dataItem8 = $data[7];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_8', $dataItem8['id']);
        self::assertSame('YOUR_MERCHANT_NAME_8', $dataItem8['name']);
        self::assertSame('Active', $dataItem8['status']);
        $links9 = $dataItem8['links'];
        $self9 = $links9['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8', $self9['href']);
        $apiCredentials8 = $links9['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8/apiCredentials',
            $apiCredentials8['href']
        );
        $users8 = $links9['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8/users',
            $users8['href']
        );
        $webhooks8 = $links9['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_8/webhooks',
            $webhooks8['href']
        );
        $dataItem9 = $data[8];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_9', $dataItem9['id']);
        self::assertSame('YOUR_MERCHANT_NAME_9', $dataItem9['name']);
        self::assertSame('Active', $dataItem9['status']);
        $links10 = $dataItem9['links'];
        $self10 = $links10['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9', $self10['href']);
        $apiCredentials9 = $links10['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9/apiCredentials',
            $apiCredentials9['href']
        );
        $users9 = $links10['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9/users',
            $users9['href']
        );
        $webhooks9 = $links10['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_9/webhooks',
            $webhooks9['href']
        );
        $dataItem10 = $data[9];
        self::assertSame('YOUR_MERCHANT_ACCOUNT_10', $dataItem10['id']);
        self::assertSame('YOUR_MERCHANT_NAME_10', $dataItem10['name']);
        self::assertSame('Active', $dataItem10['status']);
        $links11 = $dataItem10['links'];
        $self11 = $links11['self'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10', $self11['href']);
        $apiCredentials10 = $links11['apiCredentials'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10/apiCredentials',
            $apiCredentials10['href']
        );
        $users10 = $links11['users'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10/users',
            $users10['href']
        );
        $webhooks10 = $links11['webhooks'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT_10/webhooks',
            $webhooks10['href']
        );
    }

    private function assertListMerchantResponse(ListMerchantResponse $response): void
    {
        self::assertInstanceOf(ListMerchantResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(PaginationLinks::class, $links);
        $first = $links->getFirst();
        self::assertInstanceOf(LinksElement::class, $first);
        self::assertSame('href value', $first->getHref());
        $last = $links->getLast();
        self::assertInstanceOf(LinksElement::class, $last);
        self::assertSame('href value', $last->getHref());
        $next = $links->getNext();
        self::assertInstanceOf(LinksElement::class, $next);
        self::assertSame('href value', $next->getHref());
        $prev = $links->getPrev();
        self::assertInstanceOf(LinksElement::class, $prev);
        self::assertSame('href value', $prev->getHref());
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Merchant::class, $dataItem);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(MerchantLinks::class, $links2);
        $apiCredentials = $links2->getApiCredentials();
        self::assertInstanceOf(LinksElement::class, $apiCredentials);
        self::assertSame('href value', $apiCredentials->getHref());
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        $users = $links2->getUsers();
        self::assertInstanceOf(LinksElement::class, $users);
        self::assertSame('href value', $users->getHref());
        $webhooks = $links2->getWebhooks();
        self::assertInstanceOf(LinksElement::class, $webhooks);
        self::assertSame('href value', $webhooks->getHref());
        self::assertSame('captureDelay value', $dataItem->getCaptureDelay());
        self::assertSame('companyId value', $dataItem->getCompanyId());
        $dataCenters = $dataItem->getDataCenters();
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertInstanceOf(DataCenter::class, $dataCenter);
        self::assertSame('livePrefix value', $dataCenter->getLivePrefix());
        self::assertSame('Test device', $dataCenter->getName());
        self::assertSame('defaultShopperInteraction value', $dataItem->getDefaultShopperInteraction());
        self::assertSame('Unit test configuration', $dataItem->getDescription());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListMerchantArray(array|ListMerchantResponse $response): void
    {
        $links = $response['links'];
        $first = $links['first'];
        self::assertSame('href value', $first['href']);
        $last = $links['last'];
        self::assertSame('href value', $last['href']);
        $next = $links['next'];
        self::assertSame('href value', $next['href']);
        $prev = $links['prev'];
        self::assertSame('href value', $prev['href']);
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $links2 = $dataItem['links'];
        $apiCredentials = $links2['apiCredentials'];
        self::assertSame('href value', $apiCredentials['href']);
        $self2 = $links2['self'];
        self::assertSame('href value', $self2['href']);
        $users = $links2['users'];
        self::assertSame('href value', $users['href']);
        $webhooks = $links2['webhooks'];
        self::assertSame('href value', $webhooks['href']);
        self::assertSame('captureDelay value', $dataItem['captureDelay']);
        self::assertSame('companyId value', $dataItem['companyId']);
        $dataCenters = $dataItem['dataCenters'];
        self::assertCount(1, $dataCenters);
        $dataCenter = $dataCenters[0];
        self::assertSame('livePrefix value', $dataCenter['livePrefix']);
        self::assertSame('Test device', $dataCenter['name']);
        self::assertSame('defaultShopperInteraction value', $dataItem['defaultShopperInteraction']);
        self::assertSame('Unit test configuration', $dataItem['description']);
        self::assertSame(100, $response['itemsTotal']);
        self::assertSame(100, $response['pagesTotal']);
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
