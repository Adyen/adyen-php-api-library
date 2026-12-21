<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AccountAccess;
use Adyen\Model\Management\CompanyUser;
use Adyen\Model\Management\CreateCompanyUserRequest;
use Adyen\Model\Management\CreateCompanyUserResponse;
use Adyen\Model\Management\Links;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListCompanyUsersResponse;
use Adyen\Model\Management\Name;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\UpdateCompanyUserRequest;
use Adyen\Service\Management\UsersCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class UsersCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $service->createNewUser('COMPANY_01', new CreateCompanyUserRequest($this->createNewUserRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/users',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->createNewUser('COMPANY_01', new CreateCompanyUserRequest($this->createNewUserRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/users',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $accountAccess = (new AccountAccess())
            ->setAccountGroups(['VALUE_01'])
            ->setCompany(true)
            ->setMerchantAccounts(['VALUE_01']);

        $name = (new Name())
            ->setFirstName('firstName value')
            ->setLastName('lastName value');

        $request = (new CreateCompanyUserRequest())
            ->setAccountAccess($accountAccess)
            ->setAccountGroups(['VALUE_01'])
            ->setAssociatedMerchantAccounts(['VALUE_01'])
            ->setEmail('email value')
            ->setLoginMethod('loginMethod value')
            ->setName($name)
            ->setUsername('username value');

        $response = $service->createNewUser('COMPANY_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createNewUserRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateCompanyUserResponse($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->createNewUserRequestData();
        $response = $service->createNewUser('COMPANY_01', new CreateCompanyUserRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createNewUserRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateCompanyUserArray($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->createNewUser(
            'COMPANY_01',
            new CreateCompanyUserRequest($this->createNewUserRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCreateCompanyUserArray($resultArray);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createNewUserWithHttpInfo(
            'COMPANY_01',
            new CreateCompanyUserRequest($this->createNewUserRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateCompanyUserResponse($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->createNewUserAsync(
            'COMPANY_01',
            new CreateCompanyUserRequest($this->createNewUserRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCreateCompanyUserResponse($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->createNewUserAsyncWithHttpInfo(
            'COMPANY_01',
            new CreateCompanyUserRequest($this->createNewUserRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateCompanyUserResponse($response);
    }

    public function testCreateNewUserOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->createNewUser('COMPANY_01', new CreateCompanyUserRequest($this->createNewUserRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateNewUserAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->createNewUserAsync(
                'COMPANY_01',
                new CreateCompanyUserRequest($this->createNewUserRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateNewUserProvider(): array
    {
        return [
            ['tests/Resources/Management/create-new-user-success.json', 200],
        ];
    }

    private function createNewUserRequestData(): array
    {
        return [
            'accountAccess' => [
                'accountGroups' => [
                    'VALUE_01',
                ],
                'company' => true,
                'merchantAccounts' => [
                    'VALUE_01',
                ],
            ],
            'accountGroups' => [
                'VALUE_01',
            ],
            'associatedMerchantAccounts' => [
                'VALUE_01',
            ],
            'email' => 'email value',
            'loginMethod' => 'loginMethod value',
            'name' => [
                'firstName' => 'firstName value',
                'lastName' => 'lastName value',
            ],
            'username' => 'username value',
        ];
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $service->getUserDetails('COMPANY_01', 'USER_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getUserDetails('COMPANY_01', 'USER_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getUserDetails('COMPANY_01', 'USER_01');
        $this->assertCompanyUserResponse($response);
        $this->assertCompanyUserArray($response);
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getUserDetails('COMPANY_01', 'USER_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCompanyUserArray($resultArray);
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getUserDetailsWithHttpInfo('COMPANY_01', 'USER_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyUserResponse($response);
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getUserDetailsAsync('COMPANY_01', 'USER_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCompanyUserResponse($response);
    }

    public function testGetUserDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getUserDetails('COMPANY_01', 'USER_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetUserDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getUserDetailsAsync('COMPANY_01', 'USER_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetUserDetailsProvider(): array
    {
        return [
            ['tests/Resources/Management/create-new-user-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $service->listUsers('COMPANY_01', 1, 10, 'test.user@example.com');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/users'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&username=test.user%40example.com',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listUsers('COMPANY_01', 1, 10, 'test.user@example.com');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/users'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&username=test.user%40example.com',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listUsers('COMPANY_01', 1, 10, 'test.user@example.com');
        $this->assertListCompanyUsersResponse($response);
        $this->assertListCompanyUsersArray($response);
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listUsers('COMPANY_01', 1, 10, 'test.user@example.com');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListCompanyUsersArray($resultArray);
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listUsersWithHttpInfo(
            'COMPANY_01',
            1,
            10,
            'test.user@example.com'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListCompanyUsersResponse($response);
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listUsersAsync('COMPANY_01', 1, 10, 'test.user@example.com');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListCompanyUsersResponse($response);
    }

    public function testListUsersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listUsers('COMPANY_01', 1, 10, 'test.user@example.com');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListUsersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listUsersAsync('COMPANY_01', 1, 10, 'test.user@example.com')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListUsersProvider(): array
    {
        return [
            ['tests/Resources/Management/list-users-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $service->updateUserDetails(
            'COMPANY_01',
            'USER_01',
            new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->updateUserDetails(
            'COMPANY_01',
            'USER_01',
            new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $accountAccess = (new AccountAccess())
            ->setAccountGroups(['VALUE_01'])
            ->setCompany(true)
            ->setMerchantAccounts(['VALUE_01']);

        $request = (new UpdateCompanyUserRequest())
            ->setAccountAccess($accountAccess)
            ->setAccountGroups(['VALUE_01'])
            ->setActive(true)
            ->setAssociatedMerchantAccounts(['VALUE_01'])
            ->setEmail('email value')
            ->setLoginMethod('loginMethod value');

        $response = $service->updateUserDetails('COMPANY_01', 'USER_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateUserDetailsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCompanyUserResponse($response);
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->updateUserDetailsRequestData();
        $response = $service->updateUserDetails('COMPANY_01', 'USER_01', new UpdateCompanyUserRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateUserDetailsRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCompanyUserArray($response);
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->updateUserDetails(
            'COMPANY_01',
            'USER_01',
            new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCompanyUserArray($resultArray);
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateUserDetailsWithHttpInfo(
            'COMPANY_01',
            'USER_01',
            new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyUserResponse($response);
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateUserDetailsAsync(
            'COMPANY_01',
            'USER_01',
            new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCompanyUserResponse($response);
    }

    /**
     * @dataProvider successUpdateUserDetailsProvider
     */
    public function testUpdateUserDetailsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateUserDetailsAsyncWithHttpInfo(
            'COMPANY_01',
            'USER_01',
            new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCompanyUserResponse($response);
    }

    public function testUpdateUserDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateUserDetails(
                'COMPANY_01',
                'USER_01',
                new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateUserDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateUserDetailsAsync(
                'COMPANY_01',
                'USER_01',
                new UpdateCompanyUserRequest($this->updateUserDetailsRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateUserDetailsProvider(): array
    {
        return [
            ['tests/Resources/Management/create-new-user-success.json', 200],
        ];
    }

    private function updateUserDetailsRequestData(): array
    {
        return [
            'accountAccess' => [
                'accountGroups' => [
                    'VALUE_01',
                ],
                'company' => true,
                'merchantAccounts' => [
                    'VALUE_01',
                ],
            ],
            'accountGroups' => [
                'VALUE_01',
            ],
            'active' => true,
            'associatedMerchantAccounts' => [
                'VALUE_01',
            ],
            'email' => 'email value',
            'loginMethod' => 'loginMethod value',
        ];
    }

    private function assertCreateCompanyUserResponse(CreateCompanyUserResponse $response): void
    {
        self::assertInstanceOf(CreateCompanyUserResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $accountAccess = $response->getAccountAccess();
        self::assertInstanceOf(AccountAccess::class, $accountAccess);
        $accountGroups = $accountAccess->getAccountGroups();
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $accountAccess->getCompany());
        $merchantAccounts = $accountAccess->getMerchantAccounts();
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        $accountGroups2 = $response->getAccountGroups();
        self::assertCount(1, $accountGroups2);
        self::assertSame('VALUE_01', $accountGroups2[0]);
        self::assertSame(true, $response->getActive());
        $apps = $response->getApps();
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        $associatedMerchantAccounts = $response->getAssociatedMerchantAccounts();
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('email value', $response->getEmail());
        self::assertSame('ID_01', $response->getId());
        $roles = $response->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response->getTimeZoneCode());
        self::assertSame('username value', $response->getUsername());
    }

    private function assertCreateCompanyUserArray(array|CreateCompanyUserResponse $response): void
    {
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $accountAccess = $response['accountAccess'];
        $accountGroups = $accountAccess['accountGroups'];
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $accountAccess['company']);
        $merchantAccounts = $accountAccess['merchantAccounts'];
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        $accountGroups2 = $response['accountGroups'];
        self::assertCount(1, $accountGroups2);
        self::assertSame('VALUE_01', $accountGroups2[0]);
        self::assertSame(true, $response['active']);
        $apps = $response['apps'];
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        $associatedMerchantAccounts = $response['associatedMerchantAccounts'];
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('email value', $response['email']);
        self::assertSame('ID_01', $response['id']);
        $roles = $response['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response['timeZoneCode']);
        self::assertSame('username value', $response['username']);
    }

    private function assertCompanyUserResponse(CompanyUser $response): void
    {
        self::assertInstanceOf(CompanyUser::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $accountAccess = $response->getAccountAccess();
        self::assertInstanceOf(AccountAccess::class, $accountAccess);
        $accountGroups = $accountAccess->getAccountGroups();
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $accountAccess->getCompany());
        $merchantAccounts = $accountAccess->getMerchantAccounts();
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        $accountGroups2 = $response->getAccountGroups();
        self::assertCount(1, $accountGroups2);
        self::assertSame('VALUE_01', $accountGroups2[0]);
        self::assertSame(true, $response->getActive());
        $apps = $response->getApps();
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        $associatedMerchantAccounts = $response->getAssociatedMerchantAccounts();
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('email value', $response->getEmail());
        self::assertSame('ID_01', $response->getId());
        $roles = $response->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response->getTimeZoneCode());
        self::assertSame('username value', $response->getUsername());
    }

    private function assertCompanyUserArray(array|CompanyUser $response): void
    {
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $accountAccess = $response['accountAccess'];
        $accountGroups = $accountAccess['accountGroups'];
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $accountAccess['company']);
        $merchantAccounts = $accountAccess['merchantAccounts'];
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        $accountGroups2 = $response['accountGroups'];
        self::assertCount(1, $accountGroups2);
        self::assertSame('VALUE_01', $accountGroups2[0]);
        self::assertSame(true, $response['active']);
        $apps = $response['apps'];
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        $associatedMerchantAccounts = $response['associatedMerchantAccounts'];
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('email value', $response['email']);
        self::assertSame('ID_01', $response['id']);
        $roles = $response['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response['timeZoneCode']);
        self::assertSame('username value', $response['username']);
    }

    private function assertListCompanyUsersResponse(ListCompanyUsersResponse $response): void
    {
        self::assertInstanceOf(ListCompanyUsersResponse::class, $response);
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
        self::assertInstanceOf(CompanyUser::class, $dataItem);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(Links::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        $accountAccess = $dataItem->getAccountAccess();
        self::assertInstanceOf(AccountAccess::class, $accountAccess);
        $accountGroups = $accountAccess->getAccountGroups();
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $accountAccess->getCompany());
        $merchantAccounts = $accountAccess->getMerchantAccounts();
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        $accountGroups2 = $dataItem->getAccountGroups();
        self::assertCount(1, $accountGroups2);
        self::assertSame('VALUE_01', $accountGroups2[0]);
        self::assertSame(true, $dataItem->getActive());
        $apps = $dataItem->getApps();
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        $associatedMerchantAccounts = $dataItem->getAssociatedMerchantAccounts();
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('email value', $dataItem->getEmail());
        self::assertSame('ID_01', $dataItem->getId());
        $roles = $dataItem->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $dataItem->getTimeZoneCode());
        self::assertSame('username value', $dataItem->getUsername());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListCompanyUsersArray(array|ListCompanyUsersResponse $response): void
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
        $self2 = $links2['self'];
        self::assertSame('href value', $self2['href']);
        $accountAccess = $dataItem['accountAccess'];
        $accountGroups = $accountAccess['accountGroups'];
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $accountAccess['company']);
        $merchantAccounts = $accountAccess['merchantAccounts'];
        self::assertCount(1, $merchantAccounts);
        self::assertSame('VALUE_01', $merchantAccounts[0]);
        $accountGroups2 = $dataItem['accountGroups'];
        self::assertCount(1, $accountGroups2);
        self::assertSame('VALUE_01', $accountGroups2[0]);
        self::assertSame(true, $dataItem['active']);
        $apps = $dataItem['apps'];
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        $associatedMerchantAccounts = $dataItem['associatedMerchantAccounts'];
        self::assertCount(1, $associatedMerchantAccounts);
        self::assertSame('VALUE_01', $associatedMerchantAccounts[0]);
        self::assertSame('email value', $dataItem['email']);
        self::assertSame('ID_01', $dataItem['id']);
        $roles = $dataItem['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $dataItem['timeZoneCode']);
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
