<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AllowedOrigin;
use Adyen\Model\Management\ApiCredentialLinks;
use Adyen\Model\Management\CompanyApiCredential;
use Adyen\Model\Management\CreateCompanyApiCredentialRequest;
use Adyen\Model\Management\CreateCompanyApiCredentialResponse;
use Adyen\Model\Management\Links;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListCompanyApiCredentialsResponse;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\UpdateCompanyApiCredentialRequest;
use Adyen\Service\Management\APICredentialsCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class APICredentialsCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $service->createApiCredential(
            'COMPANY_01',
            new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/apiCredentials',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->createApiCredential(
            'COMPANY_01',
            new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/apiCredentials',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $request = (new CreateCompanyApiCredentialRequest())
            ->setAllowedOrigins(['VALUE_01'])
            ->setAssociatedMerchantAccounts(['VALUE_01'])
            ->setDescription('Unit test configuration')
            ->setRoles(['VALUE_01']);

        $response = $service->createApiCredential('COMPANY_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createApiCredentialRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->createApiCredentialRequestData();
        $response = $service->createApiCredential('COMPANY_01', new CreateCompanyApiCredentialRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createApiCredentialRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateCompanyApiCredentialArray($response);
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->createApiCredential(
            'COMPANY_01',
            new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCreateCompanyApiCredentialArray($resultArray);
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createApiCredentialWithHttpInfo(
            'COMPANY_01',
            new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->createApiCredentialAsync(
            'COMPANY_01',
            new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCreateCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successCreateApiCredentialProvider
     */
    public function testCreateApiCredentialAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->createApiCredentialAsyncWithHttpInfo(
            'COMPANY_01',
            new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateCompanyApiCredentialResponse($response);
    }

    public function testCreateApiCredentialOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->createApiCredential(
                'COMPANY_01',
                new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateApiCredentialAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->createApiCredentialAsync(
                'COMPANY_01',
                new CreateCompanyApiCredentialRequest($this->createApiCredentialRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateApiCredentialProvider(): array
    {
        return [
            ['tests/Resources/Management/create-api-credential-success.json', 200],
        ];
    }

    private function createApiCredentialRequestData(): array
    {
        return [
            'allowedOrigins' => [
                'VALUE_01',
            ],
            'associatedMerchantAccounts' => [
                'VALUE_01',
            ],
            'description' => 'Unit test configuration',
            'roles' => [
                'VALUE_01',
            ],
        ];
    }

    /**
     * @dataProvider successGetApiCredentialProvider
     */
    public function testGetApiCredentialSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $service->getApiCredential('COMPANY_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/apiCredentials/API_CREDENTIAL_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApiCredentialProvider
     */
    public function testGetApiCredentialSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getApiCredential('COMPANY_01', 'API_CREDENTIAL_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/apiCredentials/API_CREDENTIAL_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetApiCredentialProvider
     */
    public function testGetApiCredentialSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getApiCredential('COMPANY_01', 'API_CREDENTIAL_01');
        $this->assertCompanyApiCredentialResponse($response);
        $this->assertCompanyApiCredentialArray($response);
    }

    /**
     * @dataProvider successGetApiCredentialProvider
     */
    public function testGetApiCredentialSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getApiCredential('COMPANY_01', 'API_CREDENTIAL_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCompanyApiCredentialArray($resultArray);
    }

    /**
     * @dataProvider successGetApiCredentialProvider
     */
    public function testGetApiCredentialSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getApiCredentialWithHttpInfo(
            'COMPANY_01',
            'API_CREDENTIAL_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successGetApiCredentialProvider
     */
    public function testGetApiCredentialAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getApiCredentialAsync('COMPANY_01', 'API_CREDENTIAL_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCompanyApiCredentialResponse($response);
    }

    public function testGetApiCredentialOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getApiCredential('COMPANY_01', 'API_CREDENTIAL_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetApiCredentialAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getApiCredentialAsync('COMPANY_01', 'API_CREDENTIAL_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetApiCredentialProvider(): array
    {
        return [
            ['tests/Resources/Management/get-api-credential-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListApiCredentialsProvider
     */
    public function testListApiCredentialsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $service->listApiCredentials('COMPANY_01', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/apiCredentials?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListApiCredentialsProvider
     */
    public function testListApiCredentialsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listApiCredentials('COMPANY_01', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/apiCredentials?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListApiCredentialsProvider
     */
    public function testListApiCredentialsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listApiCredentials('COMPANY_01', 1, 10);
        $this->assertListCompanyApiCredentialsResponse($response);
        $this->assertListCompanyApiCredentialsArray($response);
    }

    /**
     * @dataProvider successListApiCredentialsProvider
     */
    public function testListApiCredentialsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listApiCredentials('COMPANY_01', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListCompanyApiCredentialsArray($resultArray);
    }

    /**
     * @dataProvider successListApiCredentialsProvider
     */
    public function testListApiCredentialsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listApiCredentialsWithHttpInfo('COMPANY_01', 1, 10);

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListCompanyApiCredentialsResponse($response);
    }

    /**
     * @dataProvider successListApiCredentialsProvider
     */
    public function testListApiCredentialsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listApiCredentialsAsync('COMPANY_01', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListCompanyApiCredentialsResponse($response);
    }

    public function testListApiCredentialsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listApiCredentials('COMPANY_01', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListApiCredentialsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listApiCredentialsAsync('COMPANY_01', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListApiCredentialsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-api-credentials-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $service->updateApiCredential(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/apiCredentials/API_CREDENTIAL_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->updateApiCredential(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/apiCredentials/API_CREDENTIAL_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $request = (new UpdateCompanyApiCredentialRequest())
            ->setActive(true)
            ->setAllowedOrigins(['VALUE_01'])
            ->setAssociatedMerchantAccounts(['VALUE_01'])
            ->setDescription('Unit test configuration')
            ->setRoles(['VALUE_01'])
            ->setSubjectDN('subjectDN value');

        $response = $service->updateApiCredential('COMPANY_01', 'API_CREDENTIAL_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateApiCredentialRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->updateApiCredentialRequestData();
        $response = $service->updateApiCredential(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateApiCredentialRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCompanyApiCredentialArray($response);
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->updateApiCredential(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCompanyApiCredentialArray($resultArray);
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateApiCredentialWithHttpInfo(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateApiCredentialAsync(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCompanyApiCredentialResponse($response);
    }

    /**
     * @dataProvider successUpdateApiCredentialProvider
     */
    public function testUpdateApiCredentialAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateApiCredentialAsyncWithHttpInfo(
            'COMPANY_01',
            'API_CREDENTIAL_01',
            new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyApiCredentialResponse($response);
    }

    public function testUpdateApiCredentialOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateApiCredential(
                'COMPANY_01',
                'API_CREDENTIAL_01',
                new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateApiCredentialAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new APICredentialsCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateApiCredentialAsync(
                'COMPANY_01',
                'API_CREDENTIAL_01',
                new UpdateCompanyApiCredentialRequest($this->updateApiCredentialRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateApiCredentialProvider(): array
    {
        return [
            ['tests/Resources/Management/get-api-credential-success.json', 200],
        ];
    }

    private function updateApiCredentialRequestData(): array
    {
        return [
            'active' => true,
            'allowedOrigins' => [
                'VALUE_01',
            ],
            'associatedMerchantAccounts' => [
                'VALUE_01',
            ],
            'description' => 'Unit test configuration',
            'roles' => [
                'VALUE_01',
            ],
            'subjectDN' => 'subjectDN value',
        ];
    }

    private function assertCreateCompanyApiCredentialResponse(CreateCompanyApiCredentialResponse $response): void
    {
        self::assertInstanceOf(CreateCompanyApiCredentialResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(ApiCredentialLinks::class, $links);
        $allowedOrigins = $links->getAllowedOrigins();
        self::assertInstanceOf(LinksElement::class, $allowedOrigins);
        self::assertSame('href value', $allowedOrigins->getHref());
        $company = $links->getCompany();
        self::assertInstanceOf(LinksElement::class, $company);
        self::assertSame('href value', $company->getHref());
        $generateApiKey = $links->getGenerateApiKey();
        self::assertInstanceOf(LinksElement::class, $generateApiKey);
        self::assertSame('href value', $generateApiKey->getHref());
        $generateClientKey = $links->getGenerateClientKey();
        self::assertInstanceOf(LinksElement::class, $generateClientKey);
        self::assertSame('href value', $generateClientKey->getHref());
        $merchant = $links->getMerchant();
        self::assertInstanceOf(LinksElement::class, $merchant);
        self::assertSame('href value', $merchant->getHref());
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        self::assertSame(true, $response->getActive());
        $allowedIpAddresses = $response->getAllowedIpAddresses();
        self::assertCount(1, $allowedIpAddresses);
        self::assertSame('VALUE_01', $allowedIpAddresses[0]);
        $allowedOrigins2 = $response->getAllowedOrigins();
        self::assertCount(1, $allowedOrigins2);
        $allowedOrigin = $allowedOrigins2[0];
        self::assertInstanceOf(AllowedOrigin::class, $allowedOrigin);
        $links2 = $allowedOrigin->getLinks();
        self::assertInstanceOf(Links::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        self::assertSame('https://adyen.com', $allowedOrigin->getDomain());
        self::assertSame('ID_01', $allowedOrigin->getId());
        self::assertSame('apiKey value', $response->getApiKey());
        $associatedMerchantAccounts = $response->getAssociatedMerchantAccounts();
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('clientKey value', $response->getClientKey());
        self::assertSame('ID_01', $response->getId());
        self::assertSame('password value', $response->getPassword());
        $roles = $response->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('username value', $response->getUsername());
    }

    private function assertCreateCompanyApiCredentialArray(array|CreateCompanyApiCredentialResponse $response): void
    {
        $links = $response['links'];
        $allowedOrigins = $links['allowedOrigins'];
        self::assertSame('href value', $allowedOrigins['href']);
        $company = $links['company'];
        self::assertSame('href value', $company['href']);
        $generateApiKey = $links['generateApiKey'];
        self::assertSame('href value', $generateApiKey['href']);
        $generateClientKey = $links['generateClientKey'];
        self::assertSame('href value', $generateClientKey['href']);
        $merchant = $links['merchant'];
        self::assertSame('href value', $merchant['href']);
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        self::assertSame(true, $response['active']);
        $allowedIpAddresses = $response['allowedIpAddresses'];
        self::assertCount(1, $allowedIpAddresses);
        self::assertSame('VALUE_01', $allowedIpAddresses[0]);
        $allowedOrigins2 = $response['allowedOrigins'];
        self::assertCount(1, $allowedOrigins2);
        $allowedOrigin = $allowedOrigins2[0];
        $links2 = $allowedOrigin['links'];
        $self2 = $links2['self'];
        self::assertSame('href value', $self2['href']);
        self::assertSame('https://adyen.com', $allowedOrigin['domain']);
        self::assertSame('ID_01', $allowedOrigin['id']);
        self::assertSame('apiKey value', $response['apiKey']);
        $associatedMerchantAccounts = $response['associatedMerchantAccounts'];
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('clientKey value', $response['clientKey']);
        self::assertSame('ID_01', $response['id']);
        self::assertSame('password value', $response['password']);
        $roles = $response['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('username value', $response['username']);
    }

    private function assertCompanyApiCredentialResponse(CompanyApiCredential $response): void
    {
        self::assertInstanceOf(CompanyApiCredential::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(ApiCredentialLinks::class, $links);
        $allowedOrigins = $links->getAllowedOrigins();
        self::assertInstanceOf(LinksElement::class, $allowedOrigins);
        self::assertSame('href value', $allowedOrigins->getHref());
        $company = $links->getCompany();
        self::assertInstanceOf(LinksElement::class, $company);
        self::assertSame('href value', $company->getHref());
        $generateApiKey = $links->getGenerateApiKey();
        self::assertInstanceOf(LinksElement::class, $generateApiKey);
        self::assertSame('href value', $generateApiKey->getHref());
        $generateClientKey = $links->getGenerateClientKey();
        self::assertInstanceOf(LinksElement::class, $generateClientKey);
        self::assertSame('href value', $generateClientKey->getHref());
        $merchant = $links->getMerchant();
        self::assertInstanceOf(LinksElement::class, $merchant);
        self::assertSame('href value', $merchant->getHref());
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        self::assertSame(true, $response->getActive());
        $allowedIpAddresses = $response->getAllowedIpAddresses();
        self::assertCount(1, $allowedIpAddresses);
        self::assertSame('VALUE_01', $allowedIpAddresses[0]);
        $allowedOrigins2 = $response->getAllowedOrigins();
        self::assertCount(1, $allowedOrigins2);
        $allowedOrigin = $allowedOrigins2[0];
        self::assertInstanceOf(AllowedOrigin::class, $allowedOrigin);
        $links2 = $allowedOrigin->getLinks();
        self::assertInstanceOf(Links::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        self::assertSame('https://adyen.com', $allowedOrigin->getDomain());
        self::assertSame('ID_01', $allowedOrigin->getId());
        $associatedMerchantAccounts = $response->getAssociatedMerchantAccounts();
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('clientKey value', $response->getClientKey());
        self::assertSame('ID_01', $response->getId());
        $roles = $response->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('username value', $response->getUsername());
    }

    private function assertCompanyApiCredentialArray(array|CompanyApiCredential $response): void
    {
        $links = $response['links'];
        $allowedOrigins = $links['allowedOrigins'];
        self::assertSame('href value', $allowedOrigins['href']);
        $company = $links['company'];
        self::assertSame('href value', $company['href']);
        $generateApiKey = $links['generateApiKey'];
        self::assertSame('href value', $generateApiKey['href']);
        $generateClientKey = $links['generateClientKey'];
        self::assertSame('href value', $generateClientKey['href']);
        $merchant = $links['merchant'];
        self::assertSame('href value', $merchant['href']);
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        self::assertSame(true, $response['active']);
        $allowedIpAddresses = $response['allowedIpAddresses'];
        self::assertCount(1, $allowedIpAddresses);
        self::assertSame('VALUE_01', $allowedIpAddresses[0]);
        $allowedOrigins2 = $response['allowedOrigins'];
        self::assertCount(1, $allowedOrigins2);
        $allowedOrigin = $allowedOrigins2[0];
        $links2 = $allowedOrigin['links'];
        $self2 = $links2['self'];
        self::assertSame('href value', $self2['href']);
        self::assertSame('https://adyen.com', $allowedOrigin['domain']);
        self::assertSame('ID_01', $allowedOrigin['id']);
        $associatedMerchantAccounts = $response['associatedMerchantAccounts'];
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('clientKey value', $response['clientKey']);
        self::assertSame('ID_01', $response['id']);
        $roles = $response['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('username value', $response['username']);
    }

    private function assertListCompanyApiCredentialsResponse(ListCompanyApiCredentialsResponse $response): void
    {
        self::assertInstanceOf(ListCompanyApiCredentialsResponse::class, $response);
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
        self::assertInstanceOf(CompanyApiCredential::class, $dataItem);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(ApiCredentialLinks::class, $links2);
        $allowedOrigins = $links2->getAllowedOrigins();
        self::assertInstanceOf(LinksElement::class, $allowedOrigins);
        self::assertSame('href value', $allowedOrigins->getHref());
        $company = $links2->getCompany();
        self::assertInstanceOf(LinksElement::class, $company);
        self::assertSame('href value', $company->getHref());
        $generateApiKey = $links2->getGenerateApiKey();
        self::assertInstanceOf(LinksElement::class, $generateApiKey);
        self::assertSame('href value', $generateApiKey->getHref());
        $generateClientKey = $links2->getGenerateClientKey();
        self::assertInstanceOf(LinksElement::class, $generateClientKey);
        self::assertSame('href value', $generateClientKey->getHref());
        $merchant = $links2->getMerchant();
        self::assertInstanceOf(LinksElement::class, $merchant);
        self::assertSame('href value', $merchant->getHref());
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        self::assertSame(true, $dataItem->getActive());
        $allowedIpAddresses = $dataItem->getAllowedIpAddresses();
        self::assertCount(1, $allowedIpAddresses);
        self::assertSame('VALUE_01', $allowedIpAddresses[0]);
        $allowedOrigins2 = $dataItem->getAllowedOrigins();
        self::assertCount(1, $allowedOrigins2);
        $allowedOrigin = $allowedOrigins2[0];
        self::assertInstanceOf(AllowedOrigin::class, $allowedOrigin);
        $links3 = $allowedOrigin->getLinks();
        self::assertInstanceOf(Links::class, $links3);
        self::assertSame('https://adyen.com', $allowedOrigin->getDomain());
        self::assertSame('ID_01', $allowedOrigin->getId());
        $associatedMerchantAccounts = $dataItem->getAssociatedMerchantAccounts();
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('clientKey value', $dataItem->getClientKey());
        self::assertSame('ID_01', $dataItem->getId());
        $roles = $dataItem->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('username value', $dataItem->getUsername());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListCompanyApiCredentialsArray(array|ListCompanyApiCredentialsResponse $response): void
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
        $allowedOrigins = $links2['allowedOrigins'];
        self::assertSame('href value', $allowedOrigins['href']);
        $company = $links2['company'];
        self::assertSame('href value', $company['href']);
        $generateApiKey = $links2['generateApiKey'];
        self::assertSame('href value', $generateApiKey['href']);
        $generateClientKey = $links2['generateClientKey'];
        self::assertSame('href value', $generateClientKey['href']);
        $merchant = $links2['merchant'];
        self::assertSame('href value', $merchant['href']);
        $self2 = $links2['self'];
        self::assertSame('href value', $self2['href']);
        self::assertSame(true, $dataItem['active']);
        $allowedIpAddresses = $dataItem['allowedIpAddresses'];
        self::assertCount(1, $allowedIpAddresses);
        self::assertSame('VALUE_01', $allowedIpAddresses[0]);
        $allowedOrigins2 = $dataItem['allowedOrigins'];
        self::assertCount(1, $allowedOrigins2);
        $allowedOrigin = $allowedOrigins2[0];
        $links3 = $allowedOrigin['links'];
        self::assertSame('https://adyen.com', $allowedOrigin['domain']);
        self::assertSame('ID_01', $allowedOrigin['id']);
        $associatedMerchantAccounts = $dataItem['associatedMerchantAccounts'];
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('clientKey value', $dataItem['clientKey']);
        self::assertSame('ID_01', $dataItem['id']);
        $roles = $dataItem['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('username value', $dataItem['username']);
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
