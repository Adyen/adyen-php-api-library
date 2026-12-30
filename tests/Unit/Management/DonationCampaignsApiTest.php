<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\DisplayTextField;
use Adyen\Model\Management\DonationAmount;
use Adyen\Model\Management\DonationAmountUpdate;
use Adyen\Model\Management\DonationCampaign;
use Adyen\Model\Management\DonationCampaignNonprofitCause;
use Adyen\Model\Management\DonationCampaignRequest;
use Adyen\Model\Management\DonationCampaignStatus;
use Adyen\Model\Management\DonationCampaignUpdate;
use Adyen\Model\Management\DonationFlow;
use Adyen\Model\Management\DonationType;
use Adyen\Model\Management\InPersonDonationSettings;
use Adyen\Model\Management\InPersonDonationSettingsResponse;
use Adyen\Model\Management\InPersonDonationSettingsUpdate;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListDonationCampaignsResponse;
use Adyen\Model\Management\ListNonprofitsRequest;
use Adyen\Model\Management\ListNonprofitsResponse;
use Adyen\Model\Management\Nonprofit;
use Adyen\Model\Management\NonprofitCause;
use Adyen\Model\Management\OnlineDonationSettings;
use Adyen\Model\Management\OnlineDonationSettingsUpdate;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Service\Management\DonationCampaignsApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class DonationCampaignsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $service->createDonationCampaign(
            'COMPANY_01',
            new DonationCampaignRequest($this->createDonationCampaignRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/campaignManagement',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createLiveConfiguration(), $client);

        $service->createDonationCampaign(
            'COMPANY_01',
            new DonationCampaignRequest($this->createDonationCampaignRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/campaignManagement',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $defaultAmount = (new DonationAmount())
            ->setAmounts([2025])
            ->setCurrencyCode('currencyCode value');

        $inPerson = (new InPersonDonationSettings())
            ->setDefaultAmount($defaultAmount)
            ->setDisplayTextField(DisplayTextField::CAUSE_NAME)
            ->setDonationFlow(DonationFlow::ONE_STEP)
            ->setDonationType(DonationType::ROUNDUP)
            ->setMerchantAccounts(['VALUE_01'])
            ->setPresentCardTimeoutMs(100);

        $defaultAmount2 = (new DonationAmount())
            ->setAmounts([2025])
            ->setCurrencyCode('currencyCode value');

        $online = (new OnlineDonationSettings())
            ->setDefaultAmount($defaultAmount2)
            ->setDonationType(DonationType::ROUNDUP)
            ->setMerchantAccounts(['VALUE_01'])
            ->setStoreIds(['VALUE_01']);

        $request = (new DonationCampaignRequest())
            ->setAccountHolderIds(['VALUE_01'])
            ->setInPerson($inPerson)
            ->setName('Test device')
            ->setNonprofitCauseId('nonprofitCauseId value')
            ->setOnline($online);

        $response = $service->createDonationCampaign('COMPANY_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createDonationCampaignRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $params = $this->createDonationCampaignRequestData();
        $response = $service->createDonationCampaign('COMPANY_01', new DonationCampaignRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createDonationCampaignRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDonationCampaignArray($response);
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->createDonationCampaign(
            'COMPANY_01',
            new DonationCampaignRequest($this->createDonationCampaignRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDonationCampaignArray($resultArray);
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createDonationCampaignWithHttpInfo(
            'COMPANY_01',
            new DonationCampaignRequest($this->createDonationCampaignRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->createDonationCampaignAsync(
            'COMPANY_01',
            new DonationCampaignRequest($this->createDonationCampaignRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successCreateDonationCampaignProvider
     */
    public function testCreateDonationCampaignAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->createDonationCampaignAsyncWithHttpInfo(
            'COMPANY_01',
            new DonationCampaignRequest($this->createDonationCampaignRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDonationCampaignResponse($response);
    }

    public function testCreateDonationCampaignOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->createDonationCampaign(
                'COMPANY_01',
                new DonationCampaignRequest($this->createDonationCampaignRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateDonationCampaignAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->createDonationCampaignAsync(
                'COMPANY_01',
                new DonationCampaignRequest($this->createDonationCampaignRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateDonationCampaignProvider(): array
    {
        return [
            ['tests/Resources/Management/create-donation-campaign-success.json', 200],
        ];
    }

    private function createDonationCampaignRequestData(): array
    {
        return [
            'accountHolderIds' => [
                'VALUE_01',
            ],
            'inPerson' => [
                'defaultAmount' => [
                    'amounts' => [
                        2025,
                    ],
                    'currencyCode' => 'currencyCode value',
                ],
                'displayTextField' => 'causeName',
                'donationFlow' => 'oneStep',
                'donationType' => 'roundup',
                'merchantAccounts' => [
                    'VALUE_01',
                ],
                'presentCardTimeoutMs' => 100,
            ],
            'name' => 'Test device',
            'nonprofitCauseId' => 'nonprofitCauseId value',
            'online' => [
                'defaultAmount' => [
                    'amounts' => [
                        2025,
                    ],
                    'currencyCode' => 'currencyCode value',
                ],
                'donationType' => 'roundup',
                'merchantAccounts' => [
                    'VALUE_01',
                ],
                'storeIds' => [
                    'VALUE_01',
                ],
            ],
        ];
    }

    public function testDeleteDonationCampaignSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $service->deleteDonationCampaign('COMPANY_01', 'donationCampaignId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/campaignManagement/donationCampaignId',
            (string) $request->getUri()
        );
    }

    public function testDeleteDonationCampaignSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new DonationCampaignsApi($this->createLiveConfiguration(), $client);

        $service->deleteDonationCampaign('COMPANY_01', 'donationCampaignId');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/campaignManagement/donationCampaignId',
            (string) $request->getUri()
        );
    }

    public function testDeleteDonationCampaignSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteDonationCampaignWithHttpInfo(
            'COMPANY_01',
            'donationCampaignId'
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteDonationCampaignOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->deleteDonationCampaign('COMPANY_01', 'donationCampaignId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successListDonationCampaignsForAccountHolderProvider
     */
    public function testListDonationCampaignsForAccountHolderSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $service->listDonationCampaignsForAccountHolder('COMPANY_01', 'accountHolderId', 'active', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/campaignManagement/accountHolders/accountHolderId'
                . '?status=active'
                . '&pageNumber=1'
                . '&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListDonationCampaignsForAccountHolderProvider
     */
    public function testListDonationCampaignsForAccountHolderSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createLiveConfiguration(), $client);

        $service->listDonationCampaignsForAccountHolder('COMPANY_01', 'accountHolderId', 'active', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/campaignManagement/accountHolders/accountHolderId'
                . '?status=active'
                . '&pageNumber=1'
                . '&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListDonationCampaignsForAccountHolderProvider
     */
    public function testListDonationCampaignsForAccountHolderSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->listDonationCampaignsForAccountHolder(
            'COMPANY_01',
            'accountHolderId',
            'active',
            1,
            10
        );
        $this->assertListDonationCampaignsResponse($response);
        $this->assertListDonationCampaignsArray($response);
    }

    /**
     * @dataProvider successListDonationCampaignsForAccountHolderProvider
     */
    public function testListDonationCampaignsForAccountHolderSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->listDonationCampaignsForAccountHolder(
            'COMPANY_01',
            'accountHolderId',
            'active',
            1,
            10
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListDonationCampaignsArray($resultArray);
    }

    /**
     * @dataProvider successListDonationCampaignsForAccountHolderProvider
     */
    public function testListDonationCampaignsForAccountHolderSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listDonationCampaignsForAccountHolderWithHttpInfo(
            'COMPANY_01',
            'accountHolderId',
            'active',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListDonationCampaignsResponse($response);
    }

    /**
     * @dataProvider successListDonationCampaignsForAccountHolderProvider
     */
    public function testListDonationCampaignsForAccountHolderAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->listDonationCampaignsForAccountHolderAsync(
            'COMPANY_01',
            'accountHolderId',
            'active',
            1,
            10
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListDonationCampaignsResponse($response);
    }

    public function testListDonationCampaignsForAccountHolderOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->listDonationCampaignsForAccountHolder('COMPANY_01', 'accountHolderId', 'active', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListDonationCampaignsForAccountHolderAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->listDonationCampaignsForAccountHolderAsync(
                'COMPANY_01',
                'accountHolderId',
                'active',
                1,
                10
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListDonationCampaignsForAccountHolderProvider(): array
    {
        return [
            ['tests/Resources/Management/list-donation-campaigns-for-account-holder-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $service->listNonprofits(
            'COMPANY_01',
            new ListNonprofitsRequest($this->listNonprofitsRequestData()),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/nonprofits'
                . '?searchTerm=Summer%20%26%20fall'
                . '&pageNumber=1'
                . '&pageSize=10'
                . '&goal=climate'
                . '&goal=education',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createLiveConfiguration(), $client);

        $service->listNonprofits(
            'COMPANY_01',
            new ListNonprofitsRequest($this->listNonprofitsRequestData()),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/nonprofits'
                . '?searchTerm=Summer%20%26%20fall'
                . '&pageNumber=1'
                . '&pageSize=10'
                . '&goal=climate'
                . '&goal=education',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $request = (new ListNonprofitsRequest())
            ->setAccountHolderIds(['VALUE_01']);

        $response = $service->listNonprofits(
            'COMPANY_01',
            $request,
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->listNonprofitsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertListNonprofitsResponse($response);
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $params = $this->listNonprofitsRequestData();
        $response = $service->listNonprofits(
            'COMPANY_01',
            new ListNonprofitsRequest($params),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->listNonprofitsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertListNonprofitsArray($response);
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->listNonprofits(
            'COMPANY_01',
            new ListNonprofitsRequest($this->listNonprofitsRequestData()),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListNonprofitsArray($resultArray);
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listNonprofitsWithHttpInfo(
            'COMPANY_01',
            new ListNonprofitsRequest($this->listNonprofitsRequestData()),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListNonprofitsResponse($response);
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->listNonprofitsAsync(
            'COMPANY_01',
            new ListNonprofitsRequest($this->listNonprofitsRequestData()),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListNonprofitsResponse($response);
    }

    /**
     * @dataProvider successListNonprofitsProvider
     */
    public function testListNonprofitsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->listNonprofitsAsyncWithHttpInfo(
            'COMPANY_01',
            new ListNonprofitsRequest($this->listNonprofitsRequestData()),
            'Summer & fall',
            1,
            10,
            ['climate', 'education']
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListNonprofitsResponse($response);
    }

    public function testListNonprofitsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->listNonprofits(
                'COMPANY_01',
                new ListNonprofitsRequest($this->listNonprofitsRequestData()),
                'Summer & fall',
                1,
                10,
                ['climate', 'education']
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListNonprofitsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->listNonprofitsAsync(
                'COMPANY_01',
                new ListNonprofitsRequest($this->listNonprofitsRequestData()),
                'Summer & fall',
                1,
                10,
                ['climate', 'education']
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListNonprofitsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-nonprofits-success.json', 200],
        ];
    }

    private function listNonprofitsRequestData(): array
    {
        return [
            'accountHolderIds' => [
                'VALUE_01',
            ],
        ];
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $service->updateDonationCampaign(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/campaignManagement/donationCampaignId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createLiveConfiguration(), $client);

        $service->updateDonationCampaign(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/campaignManagement/donationCampaignId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $defaultAmount = (new DonationAmountUpdate())
            ->setAmounts([2025])
            ->setCurrencyCode('currencyCode value');

        $inPerson = (new InPersonDonationSettingsUpdate())
            ->setDefaultAmount($defaultAmount)
            ->setDisplayTextField(DisplayTextField::CAUSE_NAME)
            ->setDonationFlow(DonationFlow::ONE_STEP)
            ->setDonationType(DonationType::ROUNDUP)
            ->setMerchantAccounts(['VALUE_01'])
            ->setPresentCardTimeoutMs(100);

        $defaultAmount2 = (new DonationAmountUpdate())
            ->setAmounts([2025])
            ->setCurrencyCode('currencyCode value');

        $online = (new OnlineDonationSettingsUpdate())
            ->setDefaultAmount($defaultAmount2)
            ->setDonationType(DonationType::ROUNDUP)
            ->setMerchantAccounts(['VALUE_01'])
            ->setStoreIds(['VALUE_01']);

        $request = (new DonationCampaignUpdate())
            ->setAccountHolderIds(['VALUE_01'])
            ->setInPerson($inPerson)
            ->setName('Test device')
            ->setOnline($online);

        $response = $service->updateDonationCampaign('COMPANY_01', 'donationCampaignId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateDonationCampaignRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $params = $this->updateDonationCampaignRequestData();
        $response = $service->updateDonationCampaign(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateDonationCampaignRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertDonationCampaignArray($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->updateDonationCampaign(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDonationCampaignArray($resultArray);
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateDonationCampaignWithHttpInfo(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->updateDonationCampaignAsync(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignProvider
     */
    public function testUpdateDonationCampaignAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->updateDonationCampaignAsyncWithHttpInfo(
            'COMPANY_01',
            'donationCampaignId',
            new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDonationCampaignResponse($response);
    }

    public function testUpdateDonationCampaignOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->updateDonationCampaign(
                'COMPANY_01',
                'donationCampaignId',
                new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateDonationCampaignAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->updateDonationCampaignAsync(
                'COMPANY_01',
                'donationCampaignId',
                new DonationCampaignUpdate($this->updateDonationCampaignRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateDonationCampaignProvider(): array
    {
        return [
            ['tests/Resources/Management/create-donation-campaign-success.json', 200],
        ];
    }

    private function updateDonationCampaignRequestData(): array
    {
        return [
            'accountHolderIds' => [
                'VALUE_01',
            ],
            'inPerson' => [
                'defaultAmount' => [
                    'amounts' => [
                        2025,
                    ],
                    'currencyCode' => 'currencyCode value',
                ],
                'displayTextField' => 'causeName',
                'donationFlow' => 'oneStep',
                'donationType' => 'roundup',
                'merchantAccounts' => [
                    'VALUE_01',
                ],
                'presentCardTimeoutMs' => 100,
            ],
            'name' => 'Test device',
            'online' => [
                'defaultAmount' => [
                    'amounts' => [
                        2025,
                    ],
                    'currencyCode' => 'currencyCode value',
                ],
                'donationType' => 'roundup',
                'merchantAccounts' => [
                    'VALUE_01',
                ],
                'storeIds' => [
                    'VALUE_01',
                ],
            ],
        ];
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $service->updateDonationCampaignStatus('COMPANY_01', 'donationCampaignId', 'active');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/campaignManagement/donationCampaignId/status/active',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationCampaignsApi($this->createLiveConfiguration(), $client);

        $service->updateDonationCampaignStatus('COMPANY_01', 'donationCampaignId', 'active');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/campaignManagement/donationCampaignId/status/active',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->updateDonationCampaignStatus('COMPANY_01', 'donationCampaignId', 'active');
        $this->assertDonationCampaignResponse($response);
        $this->assertDonationCampaignArray($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $response = $service->updateDonationCampaignStatus('COMPANY_01', 'donationCampaignId', 'active');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertDonationCampaignArray($resultArray);
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateDonationCampaignStatusWithHttpInfo(
            'COMPANY_01',
            'donationCampaignId',
            'active'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->updateDonationCampaignStatusAsync('COMPANY_01', 'donationCampaignId', 'active');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertDonationCampaignResponse($response);
    }

    /**
     * @dataProvider successUpdateDonationCampaignStatusProvider
     */
    public function testUpdateDonationCampaignStatusAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        $promise = $service->updateDonationCampaignStatusAsyncWithHttpInfo(
            'COMPANY_01',
            'donationCampaignId',
            'active'
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertDonationCampaignResponse($response);
    }

    public function testUpdateDonationCampaignStatusOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->updateDonationCampaignStatus('COMPANY_01', 'donationCampaignId', 'active');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateDonationCampaignStatusAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new DonationCampaignsApi($this->createConfiguration(), $client);

        try {
            $service->updateDonationCampaignStatusAsync('COMPANY_01', 'donationCampaignId', 'active')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateDonationCampaignStatusProvider(): array
    {
        return [
            ['tests/Resources/Management/create-donation-campaign-success.json', 200],
        ];
    }

    private function assertDonationCampaignResponse(DonationCampaign $response): void
    {
        self::assertInstanceOf(DonationCampaign::class, $response);
        $accountHolderIds = $response->getAccountHolderIds();
        self::assertCount(1, $accountHolderIds);
        self::assertSame('VALUE_01', $accountHolderIds[0]);
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getActivatedAt());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getEndedAt());
        self::assertSame('ID_01', $response->getId());
        $inPerson = $response->getInPerson();
        self::assertInstanceOf(InPersonDonationSettingsResponse::class, $inPerson);
        $amounts = $inPerson->getAmounts();
        self::assertCount(1, $amounts);
        $amount = $amounts[0];
        self::assertInstanceOf(DonationAmount::class, $amount);
        $amounts2 = $amount->getAmounts();
        self::assertCount(1, $amounts2);
        self::assertSame(2025, $amounts2[0]);
        self::assertSame('currencyCode value', $amount->getCurrencyCode());
        self::assertSame('defaultCurrency value', $inPerson->getDefaultCurrency());
        self::assertSame(DisplayTextField::CAUSE_NAME, $inPerson->getDisplayTextField());
        self::assertSame(DonationFlow::ONE_STEP, $inPerson->getDonationFlow());
        self::assertSame(DonationType::ROUNDUP, $inPerson->getDonationType());
        $merchantAccounts = $inPerson->getMerchantAccounts();
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        self::assertSame('Test device', $response->getName());
        $nonprofitCause = $response->getNonprofitCause();
        self::assertInstanceOf(DonationCampaignNonprofitCause::class, $nonprofitCause);
        self::assertSame('bannerUrl value', $nonprofitCause->getBannerUrl());
        self::assertSame('causeId value', $nonprofitCause->getCauseId());
        self::assertSame('Unit test configuration', $nonprofitCause->getDescription());
        self::assertSame('globalWebsiteUrl value', $nonprofitCause->getGlobalWebsiteUrl());
        $goals = $nonprofitCause->getGoals();
        self::assertCount(1, $goals);
        self::assertSame('VALUE_01', $goals[0]);
        self::assertSame('logoUrl value', $nonprofitCause->getLogoUrl());
        self::assertSame(DonationCampaignStatus::ACTIVE, $response->getStatus());
    }

    private function assertDonationCampaignArray(array|DonationCampaign $response): void
    {
        $accountHolderIds = $response['accountHolderIds'];
        self::assertCount(1, $accountHolderIds);
        self::assertSame('VALUE_01', $accountHolderIds[0]);
        self::assertSame('ID_01', $response['id']);
        $inPerson = $response['inPerson'];
        $amounts = $inPerson['amounts'];
        self::assertCount(1, $amounts);
        $amount = $amounts[0];
        $amounts2 = $amount['amounts'];
        self::assertCount(1, $amounts2);
        self::assertSame(2025, $amounts2[0]);
        self::assertSame('currencyCode value', $amount['currencyCode']);
        self::assertSame('defaultCurrency value', $inPerson['defaultCurrency']);
        self::assertSame(DisplayTextField::CAUSE_NAME, $inPerson['displayTextField']);
        self::assertSame(DonationFlow::ONE_STEP, $inPerson['donationFlow']);
        self::assertSame(DonationType::ROUNDUP, $inPerson['donationType']);
        $merchantAccounts = $inPerson['merchantAccounts'];
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        self::assertSame('Test device', $response['name']);
        $nonprofitCause = $response['nonprofitCause'];
        self::assertSame('bannerUrl value', $nonprofitCause['bannerUrl']);
        self::assertSame('causeId value', $nonprofitCause['causeId']);
        self::assertSame('Unit test configuration', $nonprofitCause['description']);
        self::assertSame('globalWebsiteUrl value', $nonprofitCause['globalWebsiteUrl']);
        $goals = $nonprofitCause['goals'];
        self::assertCount(1, $goals);
        self::assertSame('VALUE_01', $goals[0]);
        self::assertSame('logoUrl value', $nonprofitCause['logoUrl']);
        self::assertSame(DonationCampaignStatus::ACTIVE, $response['status']);

        if (is_array($response)) {
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $response['activatedAt']);
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $response['endedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['activatedAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['endedAt']);
        }
    }

    private function assertListDonationCampaignsResponse(ListDonationCampaignsResponse $response): void
    {
        self::assertInstanceOf(ListDonationCampaignsResponse::class, $response);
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
        $campaigns = $response->getCampaigns();
        self::assertCount(1, $campaigns);
        $campaign = $campaigns[0];
        self::assertInstanceOf(DonationCampaign::class, $campaign);
        $accountHolderIds = $campaign->getAccountHolderIds();
        self::assertCount(1, $accountHolderIds);
        self::assertSame('VALUE_01', $accountHolderIds[0]);
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $campaign->getActivatedAt());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $campaign->getEndedAt());
        self::assertSame('ID_01', $campaign->getId());
        $inPerson = $campaign->getInPerson();
        self::assertInstanceOf(InPersonDonationSettingsResponse::class, $inPerson);
        $amounts = $inPerson->getAmounts();
        self::assertCount(1, $amounts);
        $amount = $amounts[0];
        self::assertInstanceOf(DonationAmount::class, $amount);
        $amounts2 = $amount->getAmounts();
        self::assertCount(1, $amounts2);
        self::assertSame(2025, $amounts2[0]);
        self::assertSame('currencyCode value', $amount->getCurrencyCode());
        self::assertSame('defaultCurrency value', $inPerson->getDefaultCurrency());
        self::assertSame(DisplayTextField::CAUSE_NAME, $inPerson->getDisplayTextField());
        self::assertSame(DonationFlow::ONE_STEP, $inPerson->getDonationFlow());
        self::assertSame(DonationType::ROUNDUP, $inPerson->getDonationType());
        $merchantAccounts = $inPerson->getMerchantAccounts();
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        self::assertSame('Test device', $campaign->getName());
        $nonprofitCause = $campaign->getNonprofitCause();
        self::assertInstanceOf(DonationCampaignNonprofitCause::class, $nonprofitCause);
        self::assertSame('bannerUrl value', $nonprofitCause->getBannerUrl());
        self::assertSame('causeId value', $nonprofitCause->getCauseId());
        self::assertSame('Unit test configuration', $nonprofitCause->getDescription());
        self::assertSame('globalWebsiteUrl value', $nonprofitCause->getGlobalWebsiteUrl());
        $goals = $nonprofitCause->getGoals();
        self::assertCount(1, $goals);
        self::assertSame('VALUE_01', $goals[0]);
        self::assertSame('logoUrl value', $nonprofitCause->getLogoUrl());
        self::assertSame(DonationCampaignStatus::ACTIVE, $campaign->getStatus());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListDonationCampaignsArray(array|ListDonationCampaignsResponse $response): void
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
        $campaigns = $response['campaigns'];
        self::assertCount(1, $campaigns);
        $campaign = $campaigns[0];
        $accountHolderIds = $campaign['accountHolderIds'];
        self::assertCount(1, $accountHolderIds);
        self::assertSame('VALUE_01', $accountHolderIds[0]);
        self::assertSame('ID_01', $campaign['id']);
        $inPerson = $campaign['inPerson'];
        $amounts = $inPerson['amounts'];
        self::assertCount(1, $amounts);
        $amount = $amounts[0];
        $amounts2 = $amount['amounts'];
        self::assertCount(1, $amounts2);
        self::assertSame(2025, $amounts2[0]);
        self::assertSame('currencyCode value', $amount['currencyCode']);
        self::assertSame('defaultCurrency value', $inPerson['defaultCurrency']);
        self::assertSame(DisplayTextField::CAUSE_NAME, $inPerson['displayTextField']);
        self::assertSame(DonationFlow::ONE_STEP, $inPerson['donationFlow']);
        self::assertSame(DonationType::ROUNDUP, $inPerson['donationType']);
        $merchantAccounts = $inPerson['merchantAccounts'];
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        self::assertSame('Test device', $campaign['name']);
        $nonprofitCause = $campaign['nonprofitCause'];
        self::assertSame('bannerUrl value', $nonprofitCause['bannerUrl']);
        self::assertSame('causeId value', $nonprofitCause['causeId']);
        self::assertSame('Unit test configuration', $nonprofitCause['description']);
        self::assertSame('globalWebsiteUrl value', $nonprofitCause['globalWebsiteUrl']);
        $goals = $nonprofitCause['goals'];
        self::assertCount(1, $goals);
        self::assertSame('VALUE_01', $goals[0]);
        self::assertSame('logoUrl value', $nonprofitCause['logoUrl']);
        self::assertSame(DonationCampaignStatus::ACTIVE, $campaign['status']);
        self::assertSame(100, $response['itemsTotal']);
        self::assertSame(100, $response['pagesTotal']);

        if (is_array($response)) {
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $campaign['activatedAt']);
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $campaign['endedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $campaign['activatedAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $campaign['endedAt']);
        }
    }

    private function assertListNonprofitsResponse(ListNonprofitsResponse $response): void
    {
        self::assertInstanceOf(ListNonprofitsResponse::class, $response);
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
        self::assertSame(100, $response->getItemsTotal());
        $nonprofits = $response->getNonprofits();
        self::assertCount(1, $nonprofits);
        $nonprofit = $nonprofits[0];
        self::assertInstanceOf(Nonprofit::class, $nonprofit);
        $causes = $nonprofit->getCauses();
        self::assertCount(1, $causes);
        $cause = $causes[0];
        self::assertInstanceOf(NonprofitCause::class, $cause);
        self::assertSame('bannerUrl value', $cause->getBannerUrl());
        self::assertSame('Unit test configuration', $cause->getDescription());
        self::assertSame('ID_01', $cause->getId());
        $locales = $cause->getLocales();
        self::assertCount(1, $locales);
        self::assertSame('VALUE_01', $locales[0]);
        self::assertSame('Test device', $cause->getName());
        self::assertSame('Unit test configuration', $nonprofit->getDescription());
        $goals = $nonprofit->getGoals();
        self::assertCount(1, $goals);
        self::assertSame('VALUE_01', $goals[0]);
        self::assertSame('ID_01', $nonprofit->getId());
        $locales2 = $nonprofit->getLocales();
        self::assertCount(1, $locales2);
        self::assertSame('VALUE_01', $locales2[0]);
        self::assertSame('logoUrl value', $nonprofit->getLogoUrl());
        self::assertSame('Test device', $nonprofit->getName());
        $regions = $nonprofit->getRegions();
        self::assertCount(1, $regions);
        self::assertSame('VALUE_01', $regions[0]);
        self::assertSame('termsAndConditionsUrl value', $nonprofit->getTermsAndConditionsUrl());
        self::assertSame('website value', $nonprofit->getWebsite());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListNonprofitsArray(array|ListNonprofitsResponse $response): void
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
        self::assertSame(100, $response['itemsTotal']);
        $nonprofits = $response['nonprofits'];
        self::assertCount(1, $nonprofits);
        $nonprofit = $nonprofits[0];
        $causes = $nonprofit['causes'];
        self::assertCount(1, $causes);
        $cause = $causes[0];
        self::assertSame('bannerUrl value', $cause['bannerUrl']);
        self::assertSame('Unit test configuration', $cause['description']);
        self::assertSame('ID_01', $cause['id']);
        $locales = $cause['locales'];
        self::assertCount(1, $locales);
        self::assertSame('VALUE_01', $locales[0]);
        self::assertSame('Test device', $cause['name']);
        self::assertSame('Unit test configuration', $nonprofit['description']);
        $goals = $nonprofit['goals'];
        self::assertCount(1, $goals);
        self::assertSame('VALUE_01', $goals[0]);
        self::assertSame('ID_01', $nonprofit['id']);
        $locales2 = $nonprofit['locales'];
        self::assertCount(1, $locales2);
        self::assertSame('VALUE_01', $locales2[0]);
        self::assertSame('logoUrl value', $nonprofit['logoUrl']);
        self::assertSame('Test device', $nonprofit['name']);
        $regions = $nonprofit['regions'];
        self::assertCount(1, $regions);
        self::assertSame('VALUE_01', $regions[0]);
        self::assertSame('termsAndConditionsUrl value', $nonprofit['termsAndConditionsUrl']);
        self::assertSame('website value', $nonprofit['website']);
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
