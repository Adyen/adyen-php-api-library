<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\CreateMerchantUserRequest;
use Adyen\Model\Management\CreateUserResponse;
use Adyen\Model\Management\Links;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListMerchantUsersResponse;
use Adyen\Model\Management\Name;
use Adyen\Model\Management\Name2;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\UpdateMerchantUserRequest;
use Adyen\Model\Management\User;
use Adyen\Service\Management\UsersMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class UsersMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $service->createNewUser(
            'MERCHANT_01',
            new CreateMerchantUserRequest($this->createNewUserRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/users',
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
        $service = new UsersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->createNewUser(
            'MERCHANT_01',
            new CreateMerchantUserRequest($this->createNewUserRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/users',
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
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $name = (new Name())
            ->setFirstName('firstName value')
            ->setLastName('lastName value');

        $request = (new CreateMerchantUserRequest())
            ->setAccountGroups(['VALUE_01'])
            ->setEmail('email value')
            ->setLoginMethod('loginMethod value')
            ->setName($name)
            ->setRoles(['VALUE_01'])
            ->setTimeZoneCode('timeZoneCode value')
            ->setUsername('username value');

        $response = $service->createNewUser('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createNewUserRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateUserResponse($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->createNewUserRequestData();
        $response = $service->createNewUser('MERCHANT_01', new CreateMerchantUserRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createNewUserRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertCreateUserArray($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->createNewUser(
            'MERCHANT_01',
            new CreateMerchantUserRequest($this->createNewUserRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertCreateUserArray($resultArray);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createNewUserWithHttpInfo(
            'MERCHANT_01',
            new CreateMerchantUserRequest($this->createNewUserRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateUserResponse($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createNewUserAsync(
            'MERCHANT_01',
            new CreateMerchantUserRequest($this->createNewUserRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertCreateUserResponse($response);
    }

    /**
     * @dataProvider successCreateNewUserProvider
     */
    public function testCreateNewUserAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->createNewUserAsyncWithHttpInfo(
            'MERCHANT_01',
            new CreateMerchantUserRequest($this->createNewUserRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertCreateUserResponse($response);
    }

    public function testCreateNewUserOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createNewUser(
                'MERCHANT_01',
                new CreateMerchantUserRequest($this->createNewUserRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateNewUserAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->createNewUserAsync(
                'MERCHANT_01',
                new CreateMerchantUserRequest($this->createNewUserRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateNewUserProvider(): array
    {
        return [
            ['tests/Resources/Management/users-merchant-level-create-new-user-success.json', 200],
        ];
    }

    private function createNewUserRequestData(): array
    {
        return [
            'accountGroups' => [
                'VALUE_01',
            ],
            'email' => 'email value',
            'loginMethod' => 'loginMethod value',
            'name' => [
                'firstName' => 'firstName value',
                'lastName' => 'lastName value',
            ],
            'roles' => [
                'VALUE_01',
            ],
            'timeZoneCode' => 'timeZoneCode value',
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
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $service->getUserDetails('MERCHANT_01', 'USER_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/users/USER_01',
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
        $service = new UsersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getUserDetails('MERCHANT_01', 'USER_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getUserDetails('MERCHANT_01', 'USER_01');
        $this->assertUserResponse($response);
        $this->assertUserArray($response);
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getUserDetails('MERCHANT_01', 'USER_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUserArray($resultArray);
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getUserDetailsWithHttpInfo('MERCHANT_01', 'USER_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUserResponse($response);
    }

    /**
     * @dataProvider successGetUserDetailsProvider
     */
    public function testGetUserDetailsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getUserDetailsAsync('MERCHANT_01', 'USER_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUserResponse($response);
    }

    public function testGetUserDetailsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getUserDetails('MERCHANT_01', 'USER_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetUserDetailsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getUserDetailsAsync('MERCHANT_01', 'USER_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetUserDetailsProvider(): array
    {
        return [
            ['tests/Resources/Management/users-merchant-level-create-new-user-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $service->listUsers('MERCHANT_01', 1, 10, 'test.user@example.com');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/users'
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
        $service = new UsersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listUsers('MERCHANT_01', 1, 10, 'test.user@example.com');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/users'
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
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listUsers('MERCHANT_01', 1, 10, 'test.user@example.com');
        $this->assertListMerchantUsersResponse($response);
        $this->assertListMerchantUsersArray($response);
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listUsers('MERCHANT_01', 1, 10, 'test.user@example.com');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListMerchantUsersArray($resultArray);
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listUsersWithHttpInfo(
            'MERCHANT_01',
            1,
            10,
            'test.user@example.com'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListMerchantUsersResponse($response);
    }

    /**
     * @dataProvider successListUsersProvider
     */
    public function testListUsersAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listUsersAsync('MERCHANT_01', 1, 10, 'test.user@example.com');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListMerchantUsersResponse($response);
    }

    public function testListUsersOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listUsers('MERCHANT_01', 1, 10, 'test.user@example.com');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListUsersAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listUsersAsync('MERCHANT_01', 1, 10, 'test.user@example.com')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListUsersProvider(): array
    {
        return [
            ['tests/Resources/Management/users-merchant-level-list-users-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateUser(
            'MERCHANT_01',
            'USER_01',
            new UpdateMerchantUserRequest($this->updateUserRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateUser(
            'MERCHANT_01',
            'USER_01',
            new UpdateMerchantUserRequest($this->updateUserRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/users/USER_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $name = (new Name2())
            ->setFirstName('firstName value')
            ->setLastName('lastName value');

        $request = (new UpdateMerchantUserRequest())
            ->setAccountGroups(['VALUE_01'])
            ->setActive(true)
            ->setEmail('email value')
            ->setLoginMethod('loginMethod value')
            ->setName($name)
            ->setRoles(['VALUE_01']);

        $response = $service->updateUser('MERCHANT_01', 'USER_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateUserRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUserResponse($response);
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateUserRequestData();
        $response = $service->updateUser('MERCHANT_01', 'USER_01', new UpdateMerchantUserRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateUserRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertUserArray($response);
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateUser(
            'MERCHANT_01',
            'USER_01',
            new UpdateMerchantUserRequest($this->updateUserRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUserArray($resultArray);
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateUserWithHttpInfo(
            'MERCHANT_01',
            'USER_01',
            new UpdateMerchantUserRequest($this->updateUserRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUserResponse($response);
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateUserAsync(
            'MERCHANT_01',
            'USER_01',
            new UpdateMerchantUserRequest($this->updateUserRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUserResponse($response);
    }

    /**
     * @dataProvider successUpdateUserProvider
     */
    public function testUpdateUserAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateUserAsyncWithHttpInfo(
            'MERCHANT_01',
            'USER_01',
            new UpdateMerchantUserRequest($this->updateUserRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUserResponse($response);
    }

    public function testUpdateUserOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateUser(
                'MERCHANT_01',
                'USER_01',
                new UpdateMerchantUserRequest($this->updateUserRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateUserAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new UsersMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateUserAsync(
                'MERCHANT_01',
                'USER_01',
                new UpdateMerchantUserRequest($this->updateUserRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateUserProvider(): array
    {
        return [
            ['tests/Resources/Management/users-merchant-level-create-new-user-success.json', 200],
        ];
    }

    private function updateUserRequestData(): array
    {
        return [
            'accountGroups' => [
                'VALUE_01',
            ],
            'active' => true,
            'email' => 'email value',
            'loginMethod' => 'loginMethod value',
            'name' => [
                'firstName' => 'firstName value',
                'lastName' => 'lastName value',
            ],
            'roles' => [
                'VALUE_01',
            ],
        ];
    }

    private function assertCreateUserResponse(CreateUserResponse $response): void
    {
        self::assertInstanceOf(CreateUserResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $accountGroups = $response->getAccountGroups();
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $response->getActive());
        $apps = $response->getApps();
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        self::assertSame('email value', $response->getEmail());
        self::assertSame('ID_01', $response->getId());
        $roles = $response->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response->getTimeZoneCode());
        self::assertSame('username value', $response->getUsername());
    }

    private function assertCreateUserArray(array|CreateUserResponse $response): void
    {
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $accountGroups = $response['accountGroups'];
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $response['active']);
        $apps = $response['apps'];
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        self::assertSame('email value', $response['email']);
        self::assertSame('ID_01', $response['id']);
        $roles = $response['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response['timeZoneCode']);
        self::assertSame('username value', $response['username']);
    }

    private function assertUserResponse(User $response): void
    {
        self::assertInstanceOf(User::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $accountGroups = $response->getAccountGroups();
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $response->getActive());
        $apps = $response->getApps();
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        self::assertSame('email value', $response->getEmail());
        self::assertSame('ID_01', $response->getId());
        $roles = $response->getRoles();
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response->getTimeZoneCode());
        self::assertSame('username value', $response->getUsername());
    }

    private function assertUserArray(array|User $response): void
    {
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $accountGroups = $response['accountGroups'];
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $response['active']);
        $apps = $response['apps'];
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
        self::assertSame('email value', $response['email']);
        self::assertSame('ID_01', $response['id']);
        $roles = $response['roles'];
        self::assertCount(1, $roles);
        self::assertSame('VALUE_01', $roles[0]);
        self::assertSame('timeZoneCode value', $response['timeZoneCode']);
        self::assertSame('username value', $response['username']);
    }

    private function assertListMerchantUsersResponse(ListMerchantUsersResponse $response): void
    {
        self::assertInstanceOf(ListMerchantUsersResponse::class, $response);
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
        self::assertInstanceOf(User::class, $dataItem);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(Links::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        $accountGroups = $dataItem->getAccountGroups();
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $dataItem->getActive());
        $apps = $dataItem->getApps();
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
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

    private function assertListMerchantUsersArray(array|ListMerchantUsersResponse $response): void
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
        $accountGroups = $dataItem['accountGroups'];
        self::assertCount(1, $accountGroups);
        self::assertSame('VALUE_01', $accountGroups[0]);
        self::assertSame(true, $dataItem['active']);
        $apps = $dataItem['apps'];
        self::assertCount(1, $apps);
        self::assertSame('VALUE_01', $apps[0]);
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
