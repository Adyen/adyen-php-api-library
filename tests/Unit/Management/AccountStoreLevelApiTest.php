<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\JapaneseLocalizedAddressFields;
use Adyen\Model\Management\Links;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListStoresResponse;
use Adyen\Model\Management\LocalShopperStatement;
use Adyen\Model\Management\LocalStoreName;
use Adyen\Model\Management\LocalizedInformation;
use Adyen\Model\Management\LocalizedInformationLocalizedAddressInner;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\Store;
use Adyen\Model\Management\StoreCreationRequest;
use Adyen\Model\Management\StoreCreationWithMerchantCodeRequest;
use Adyen\Model\Management\StoreLocation;
use Adyen\Model\Management\StoreSplitConfiguration;
use Adyen\Model\Management\UpdatableAddress;
use Adyen\Model\Management\UpdateStoreRequest;
use Adyen\Service\Management\AccountStoreLevelApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class AccountStoreLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->createStore(new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/stores',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->createStore(new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/stores',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $address = (new StoreLocation())
            ->setCity('city value')
            ->setCountry('NL')
            ->setLine1('line1 value')
            ->setLine2('line2 value')
            ->setLine3('line3 value')
            ->setPostalCode('postalCode value');

        $localShopperStatementItem = (new LocalShopperStatement())
            ->setScript('script value')
            ->setValue('value value');

        $localStoreNameItem = (new LocalStoreName())
            ->setScript('script value')
            ->setValue('value value');

        $fields = (new JapaneseLocalizedAddressFields())
            ->setBuilding('building value')
            ->setCity('city value')
            ->setDistrict('district value')
            ->setLine1('line1 value')
            ->setPostalCode('postalCode value')
            ->setPrefecture('prefecture value');

        $localizedAddres = (new LocalizedInformationLocalizedAddressInner())
            ->setFields($fields)
            ->setScript(LocalizedInformationLocalizedAddressInner::SCRIPT_JA_KANA);

        $localizedInformation = (new LocalizedInformation())
            ->setLocalShopperStatement([$localShopperStatementItem])
            ->setLocalStoreName([$localStoreNameItem])
            ->setLocalizedAddress([$localizedAddres]);

        $request = (new StoreCreationWithMerchantCodeRequest())
            ->setAddress($address)
            ->setBusinessLineIds(['VALUE_01'])
            ->setDescription('Unit test configuration')
            ->setExternalReferenceId('externalReferenceId value')
            ->setLocalizedInformation($localizedInformation)
            ->setMerchantId('merchantId value')
            ->setPhoneNumber('phoneNumber value')
            ->setShopperStatement('shopperStatement value');

        $response = $service->createStore($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createStoreRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $params = $this->createStoreRequestData();
        $response = $service->createStore(new StoreCreationWithMerchantCodeRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createStoreRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreArray($response);
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->createStore(
            new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertStoreArray($resultArray);
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createStoreWithHttpInfo(
            new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->createStoreAsync(
            new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successCreateStoreProvider
     */
    public function testCreateStoreAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->createStoreAsyncWithHttpInfo(
            new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    public function testCreateStoreOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->createStore(new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateStoreAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->createStoreAsync(
                new StoreCreationWithMerchantCodeRequest($this->createStoreRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateStoreProvider(): array
    {
        return [
            ['tests/Resources/Management/create-store-success.json', 200],
        ];
    }

    private function createStoreRequestData(): array
    {
        return [
            'address' => [
                'city' => 'city value',
                'country' => 'NL',
                'line1' => 'line1 value',
                'line2' => 'line2 value',
                'line3' => 'line3 value',
                'postalCode' => 'postalCode value',
            ],
            'businessLineIds' => [
                'VALUE_01',
            ],
            'description' => 'Unit test configuration',
            'externalReferenceId' => 'externalReferenceId value',
            'localizedInformation' => [
                'localShopperStatement' => [
                    [
                        'script' => 'script value',
                        'value' => 'value value',
                    ],
                ],
                'localStoreName' => [
                    [
                        'script' => 'script value',
                        'value' => 'value value',
                    ],
                ],
                'localizedAddress' => [
                    [
                        'fields' => [
                            'building' => 'building value',
                            'city' => 'city value',
                            'district' => 'district value',
                            'line1' => 'line1 value',
                            'postalCode' => 'postalCode value',
                            'prefecture' => 'prefecture value',
                        ],
                        'script' => 'ja-Kana',
                    ],
                ],
            ],
            'merchantId' => 'merchantId value',
            'phoneNumber' => 'phoneNumber value',
            'shopperStatement' => 'shopperStatement value',
        ];
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->createStoreByMerchantId(
            'MERCHANT_01',
            new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/stores',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->createStoreByMerchantId(
            'MERCHANT_01',
            new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/stores',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $address = (new StoreLocation())
            ->setCity('city value')
            ->setCountry('NL')
            ->setLine1('line1 value')
            ->setLine2('line2 value')
            ->setLine3('line3 value')
            ->setPostalCode('postalCode value');

        $localShopperStatementItem = (new LocalShopperStatement())
            ->setScript('script value')
            ->setValue('value value');

        $localStoreNameItem = (new LocalStoreName())
            ->setScript('script value')
            ->setValue('value value');

        $fields = (new JapaneseLocalizedAddressFields())
            ->setBuilding('building value')
            ->setCity('city value')
            ->setDistrict('district value')
            ->setLine1('line1 value')
            ->setPostalCode('postalCode value')
            ->setPrefecture('prefecture value');

        $localizedAddres = (new LocalizedInformationLocalizedAddressInner())
            ->setFields($fields)
            ->setScript(LocalizedInformationLocalizedAddressInner::SCRIPT_JA_KANA);

        $localizedInformation = (new LocalizedInformation())
            ->setLocalShopperStatement([$localShopperStatementItem])
            ->setLocalStoreName([$localStoreNameItem])
            ->setLocalizedAddress([$localizedAddres]);

        $request = (new StoreCreationRequest())
            ->setAddress($address)
            ->setBusinessLineIds(['VALUE_01'])
            ->setDescription('Unit test configuration')
            ->setExternalReferenceId('externalReferenceId value')
            ->setLocalizedInformation($localizedInformation)
            ->setPhoneNumber('phoneNumber value')
            ->setShopperStatement('shopperStatement value');

        $response = $service->createStoreByMerchantId('MERCHANT_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createStoreByMerchantIdRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $params = $this->createStoreByMerchantIdRequestData();
        $response = $service->createStoreByMerchantId('MERCHANT_01', new StoreCreationRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createStoreByMerchantIdRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreArray($response);
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->createStoreByMerchantId(
            'MERCHANT_01',
            new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertStoreArray($resultArray);
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createStoreByMerchantIdWithHttpInfo(
            'MERCHANT_01',
            new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->createStoreByMerchantIdAsync(
            'MERCHANT_01',
            new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successCreateStoreByMerchantIdProvider
     */
    public function testCreateStoreByMerchantIdAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->createStoreByMerchantIdAsyncWithHttpInfo(
            'MERCHANT_01',
            new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    public function testCreateStoreByMerchantIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->createStoreByMerchantId(
                'MERCHANT_01',
                new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateStoreByMerchantIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->createStoreByMerchantIdAsync(
                'MERCHANT_01',
                new StoreCreationRequest($this->createStoreByMerchantIdRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateStoreByMerchantIdProvider(): array
    {
        return [
            ['tests/Resources/Management/create-store-success.json', 200],
        ];
    }

    private function createStoreByMerchantIdRequestData(): array
    {
        return [
            'address' => [
                'city' => 'city value',
                'country' => 'NL',
                'line1' => 'line1 value',
                'line2' => 'line2 value',
                'line3' => 'line3 value',
                'postalCode' => 'postalCode value',
            ],
            'businessLineIds' => [
                'VALUE_01',
            ],
            'description' => 'Unit test configuration',
            'externalReferenceId' => 'externalReferenceId value',
            'localizedInformation' => [
                'localShopperStatement' => [
                    [
                        'script' => 'script value',
                        'value' => 'value value',
                    ],
                ],
                'localStoreName' => [
                    [
                        'script' => 'script value',
                        'value' => 'value value',
                    ],
                ],
                'localizedAddress' => [
                    [
                        'fields' => [
                            'building' => 'building value',
                            'city' => 'city value',
                            'district' => 'district value',
                            'line1' => 'line1 value',
                            'postalCode' => 'postalCode value',
                            'prefecture' => 'prefecture value',
                        ],
                        'script' => 'ja-Kana',
                    ],
                ],
            ],
            'phoneNumber' => 'phoneNumber value',
            'shopperStatement' => 'shopperStatement value',
        ];
    }

    /**
     * @dataProvider successGetStoreProvider
     */
    public function testGetStoreSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->getStore('MERCHANT_01', 'STORE_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetStoreProvider
     */
    public function testGetStoreSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->getStore('MERCHANT_01', 'STORE_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetStoreProvider
     */
    public function testGetStoreSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->getStore('MERCHANT_01', 'STORE_01');
        $this->assertStoreResponse($response);
        $this->assertStoreArray($response);
    }

    /**
     * @dataProvider successGetStoreProvider
     */
    public function testGetStoreSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->getStore('MERCHANT_01', 'STORE_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertStoreArray($resultArray);
    }

    /**
     * @dataProvider successGetStoreProvider
     */
    public function testGetStoreSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getStoreWithHttpInfo('MERCHANT_01', 'STORE_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successGetStoreProvider
     */
    public function testGetStoreAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->getStoreAsync('MERCHANT_01', 'STORE_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertStoreResponse($response);
    }

    public function testGetStoreOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->getStore('MERCHANT_01', 'STORE_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetStoreAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->getStoreAsync('MERCHANT_01', 'STORE_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetStoreProvider(): array
    {
        return [
            ['tests/Resources/Management/create-store-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetStoreByIdProvider
     */
    public function testGetStoreByIdSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->getStoreById('STORE_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetStoreByIdProvider
     */
    public function testGetStoreByIdSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->getStoreById('STORE_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetStoreByIdProvider
     */
    public function testGetStoreByIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->getStoreById('STORE_01');
        $this->assertStoreResponse($response);
        $this->assertStoreArray($response);
    }

    /**
     * @dataProvider successGetStoreByIdProvider
     */
    public function testGetStoreByIdSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->getStoreById('STORE_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertStoreArray($resultArray);
    }

    /**
     * @dataProvider successGetStoreByIdProvider
     */
    public function testGetStoreByIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getStoreByIdWithHttpInfo('STORE_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successGetStoreByIdProvider
     */
    public function testGetStoreByIdAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->getStoreByIdAsync('STORE_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertStoreResponse($response);
    }

    public function testGetStoreByIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->getStoreById('STORE_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetStoreByIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->getStoreByIdAsync('STORE_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetStoreByIdProvider(): array
    {
        return [
            ['tests/Resources/Management/create-store-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListStoresProvider
     */
    public function testListStoresSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->listStores(1, 10, 'REF-01', 'MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/stores'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&reference=REF-01'
                . '&merchantId=MERCHANT_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListStoresProvider
     */
    public function testListStoresSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->listStores(1, 10, 'REF-01', 'MERCHANT_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/stores'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&reference=REF-01'
                . '&merchantId=MERCHANT_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListStoresProvider
     */
    public function testListStoresSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->listStores(1, 10, 'REF-01', 'MERCHANT_01');
        $this->assertListStoresResponse($response);
        $this->assertListStoresArray($response);
    }

    /**
     * @dataProvider successListStoresProvider
     */
    public function testListStoresSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->listStores(1, 10, 'REF-01', 'MERCHANT_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListStoresArray($resultArray);
    }

    /**
     * @dataProvider successListStoresProvider
     */
    public function testListStoresSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listStoresWithHttpInfo(1, 10, 'REF-01', 'MERCHANT_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListStoresResponse($response);
    }

    /**
     * @dataProvider successListStoresProvider
     */
    public function testListStoresAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->listStoresAsync(1, 10, 'REF-01', 'MERCHANT_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListStoresResponse($response);
    }

    public function testListStoresOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->listStores(1, 10, 'REF-01', 'MERCHANT_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListStoresAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->listStoresAsync(1, 10, 'REF-01', 'MERCHANT_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListStoresProvider(): array
    {
        return [
            ['tests/Resources/Management/list-stores-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListStoresByMerchantIdProvider
     */
    public function testListStoresByMerchantIdSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->listStoresByMerchantId('MERCHANT_01', 1, 10, 'REF-01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/merchants/MERCHANT_01/stores'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&reference=REF-01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListStoresByMerchantIdProvider
     */
    public function testListStoresByMerchantIdSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->listStoresByMerchantId('MERCHANT_01', 1, 10, 'REF-01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/merchants/MERCHANT_01/stores'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&reference=REF-01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListStoresByMerchantIdProvider
     */
    public function testListStoresByMerchantIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->listStoresByMerchantId('MERCHANT_01', 1, 10, 'REF-01');
        $this->assertListStoresResponse($response);
        $this->assertListStoresArray($response);
    }

    /**
     * @dataProvider successListStoresByMerchantIdProvider
     */
    public function testListStoresByMerchantIdSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->listStoresByMerchantId('MERCHANT_01', 1, 10, 'REF-01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListStoresArray($resultArray);
    }

    /**
     * @dataProvider successListStoresByMerchantIdProvider
     */
    public function testListStoresByMerchantIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listStoresByMerchantIdWithHttpInfo(
            'MERCHANT_01',
            1,
            10,
            'REF-01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListStoresResponse($response);
    }

    /**
     * @dataProvider successListStoresByMerchantIdProvider
     */
    public function testListStoresByMerchantIdAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->listStoresByMerchantIdAsync('MERCHANT_01', 1, 10, 'REF-01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListStoresResponse($response);
    }

    public function testListStoresByMerchantIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->listStoresByMerchantId('MERCHANT_01', 1, 10, 'REF-01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListStoresByMerchantIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->listStoresByMerchantIdAsync('MERCHANT_01', 1, 10, 'REF-01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListStoresByMerchantIdProvider(): array
    {
        return [
            ['tests/Resources/Management/list-stores-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->updateStore(
            'MERCHANT_01',
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->updateStore(
            'MERCHANT_01',
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $address = (new UpdatableAddress())
            ->setCity('city value')
            ->setLine1('line1 value')
            ->setLine2('line2 value')
            ->setLine3('line3 value')
            ->setPostalCode('postalCode value')
            ->setStateOrProvince('stateOrProvince value');

        $splitConfiguration = (new StoreSplitConfiguration())
            ->setBalanceAccountId('BA_01')
            ->setSplitConfigurationId('splitConfigurationId value');

        $request = (new UpdateStoreRequest())
            ->setAddress($address)
            ->setBusinessLineIds(['VALUE_01'])
            ->setDescription('Unit test configuration')
            ->setExternalReferenceId('externalReferenceId value')
            ->setPhoneNumber('phoneNumber value')
            ->setSplitConfiguration($splitConfiguration);

        $response = $service->updateStore('MERCHANT_01', 'STORE_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateStoreRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $params = $this->updateStoreRequestData();
        $response = $service->updateStore('MERCHANT_01', 'STORE_01', new UpdateStoreRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateStoreRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreArray($response);
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->updateStore(
            'MERCHANT_01',
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertStoreArray($resultArray);
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateStoreWithHttpInfo(
            'MERCHANT_01',
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateStoreAsync(
            'MERCHANT_01',
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successUpdateStoreProvider
     */
    public function testUpdateStoreAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateStoreAsyncWithHttpInfo(
            'MERCHANT_01',
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    public function testUpdateStoreOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateStore(
                'MERCHANT_01',
                'STORE_01',
                new UpdateStoreRequest($this->updateStoreRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateStoreAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateStoreAsync(
                'MERCHANT_01',
                'STORE_01',
                new UpdateStoreRequest($this->updateStoreRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateStoreProvider(): array
    {
        return [
            ['tests/Resources/Management/create-store-success.json', 200],
        ];
    }

    private function updateStoreRequestData(): array
    {
        return [
            'address' => [
                'city' => 'city value',
                'line1' => 'line1 value',
                'line2' => 'line2 value',
                'line3' => 'line3 value',
                'postalCode' => 'postalCode value',
                'stateOrProvince' => 'stateOrProvince value',
            ],
            'businessLineIds' => [
                'VALUE_01',
            ],
            'description' => 'Unit test configuration',
            'externalReferenceId' => 'externalReferenceId value',
            'phoneNumber' => 'phoneNumber value',
            'splitConfiguration' => [
                'balanceAccountId' => 'BA_01',
                'splitConfigurationId' => 'splitConfigurationId value',
            ],
        ];
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $service->updateStoreById('STORE_01', new UpdateStoreRequest($this->updateStoreByIdRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createLiveConfiguration(), $client);

        $service->updateStoreById('STORE_01', new UpdateStoreRequest($this->updateStoreByIdRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/stores/STORE_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $address = (new UpdatableAddress())
            ->setCity('city value')
            ->setLine1('line1 value')
            ->setLine2('line2 value')
            ->setLine3('line3 value')
            ->setPostalCode('postalCode value')
            ->setStateOrProvince('stateOrProvince value');

        $splitConfiguration = (new StoreSplitConfiguration())
            ->setBalanceAccountId('BA_01')
            ->setSplitConfigurationId('splitConfigurationId value');

        $request = (new UpdateStoreRequest())
            ->setAddress($address)
            ->setBusinessLineIds(['VALUE_01'])
            ->setDescription('Unit test configuration')
            ->setExternalReferenceId('externalReferenceId value')
            ->setPhoneNumber('phoneNumber value')
            ->setSplitConfiguration($splitConfiguration);

        $response = $service->updateStoreById('STORE_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateStoreByIdRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $params = $this->updateStoreByIdRequestData();
        $response = $service->updateStoreById('STORE_01', new UpdateStoreRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateStoreByIdRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertStoreArray($response);
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $response = $service->updateStoreById(
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreByIdRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertStoreArray($resultArray);
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateStoreByIdWithHttpInfo(
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreByIdRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateStoreByIdAsync(
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreByIdRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertStoreResponse($response);
    }

    /**
     * @dataProvider successUpdateStoreByIdProvider
     */
    public function testUpdateStoreByIdAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateStoreByIdAsyncWithHttpInfo(
            'STORE_01',
            new UpdateStoreRequest($this->updateStoreByIdRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertStoreResponse($response);
    }

    public function testUpdateStoreByIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateStoreById('STORE_01', new UpdateStoreRequest($this->updateStoreByIdRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateStoreByIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AccountStoreLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateStoreByIdAsync(
                'STORE_01',
                new UpdateStoreRequest($this->updateStoreByIdRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateStoreByIdProvider(): array
    {
        return [
            ['tests/Resources/Management/create-store-success.json', 200],
        ];
    }

    private function updateStoreByIdRequestData(): array
    {
        return [
            'address' => [
                'city' => 'city value',
                'line1' => 'line1 value',
                'line2' => 'line2 value',
                'line3' => 'line3 value',
                'postalCode' => 'postalCode value',
                'stateOrProvince' => 'stateOrProvince value',
            ],
            'businessLineIds' => [
                'VALUE_01',
            ],
            'description' => 'Unit test configuration',
            'externalReferenceId' => 'externalReferenceId value',
            'phoneNumber' => 'phoneNumber value',
            'splitConfiguration' => [
                'balanceAccountId' => 'BA_01',
                'splitConfigurationId' => 'splitConfigurationId value',
            ],
        ];
    }

    private function assertStoreResponse(Store $response): void
    {
        self::assertInstanceOf(Store::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(Links::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $address = $response->getAddress();
        self::assertInstanceOf(StoreLocation::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('line1 value', $address->getLine1());
        self::assertSame('line2 value', $address->getLine2());
        self::assertSame('line3 value', $address->getLine3());
        self::assertSame('postalCode value', $address->getPostalCode());
        $businessLineIds = $response->getBusinessLineIds();
        self::assertCount(1, $businessLineIds);
        self::assertSame('VALUE_01', $businessLineIds[0]);
        self::assertSame('Unit test configuration', $response->getDescription());
        self::assertSame('externalReferenceId value', $response->getExternalReferenceId());
        self::assertSame('ID_01', $response->getId());
    }

    private function assertStoreArray(array|Store $response): void
    {
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $address = $response['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('NL', $address['country']);
        self::assertSame('line1 value', $address['line1']);
        self::assertSame('line2 value', $address['line2']);
        self::assertSame('line3 value', $address['line3']);
        self::assertSame('postalCode value', $address['postalCode']);
        $businessLineIds = $response['businessLineIds'];
        self::assertCount(1, $businessLineIds);
        self::assertSame('VALUE_01', $businessLineIds[0]);
        self::assertSame('Unit test configuration', $response['description']);
        self::assertSame('externalReferenceId value', $response['externalReferenceId']);
        self::assertSame('ID_01', $response['id']);
    }

    private function assertListStoresResponse(ListStoresResponse $response): void
    {
        self::assertInstanceOf(ListStoresResponse::class, $response);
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
        self::assertInstanceOf(Store::class, $dataItem);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(Links::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        $address = $dataItem->getAddress();
        self::assertInstanceOf(StoreLocation::class, $address);
        self::assertSame('city value', $address->getCity());
        self::assertSame('NL', $address->getCountry());
        self::assertSame('line1 value', $address->getLine1());
        self::assertSame('line2 value', $address->getLine2());
        self::assertSame('line3 value', $address->getLine3());
        self::assertSame('postalCode value', $address->getPostalCode());
        $businessLineIds = $dataItem->getBusinessLineIds();
        self::assertCount(1, $businessLineIds);
        self::assertSame('VALUE_01', $businessLineIds[0]);
        self::assertSame('Unit test configuration', $dataItem->getDescription());
        self::assertSame('externalReferenceId value', $dataItem->getExternalReferenceId());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListStoresArray(array|ListStoresResponse $response): void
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
        $address = $dataItem['address'];
        self::assertSame('city value', $address['city']);
        self::assertSame('NL', $address['country']);
        self::assertSame('line1 value', $address['line1']);
        self::assertSame('line2 value', $address['line2']);
        self::assertSame('line3 value', $address['line3']);
        self::assertSame('postalCode value', $address['postalCode']);
        $businessLineIds = $dataItem['businessLineIds'];
        self::assertCount(1, $businessLineIds);
        self::assertSame('VALUE_01', $businessLineIds[0]);
        self::assertSame('Unit test configuration', $dataItem['description']);
        self::assertSame('externalReferenceId value', $dataItem['externalReferenceId']);
        self::assertSame('ID_01', $dataItem['id']);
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
