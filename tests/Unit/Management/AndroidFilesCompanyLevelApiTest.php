<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AndroidApp;
use Adyen\Model\Management\AndroidAppError;
use Adyen\Model\Management\AndroidAppsResponse;
use Adyen\Model\Management\AndroidCertificate;
use Adyen\Model\Management\AndroidCertificatesResponse;
use Adyen\Model\Management\ReprocessAndroidAppResponse;
use Adyen\Model\Management\UploadAndroidAppResponse;
use Adyen\Model\Management\UploadAndroidCertificateResponse;
use Adyen\Service\Management\AndroidFilesCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class AndroidFilesCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGetAndroidAppProvider
     */
    public function testGetAndroidAppSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $service->getAndroidApp('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/androidApps/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAndroidAppProvider
     */
    public function testGetAndroidAppSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getAndroidApp('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/androidApps/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetAndroidAppProvider
     */
    public function testGetAndroidAppSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getAndroidApp('COMPANY_01', 'id');
        $this->assertAndroidAppResponse($response);
        $this->assertAndroidAppArray($response);
    }

    /**
     * @dataProvider successGetAndroidAppProvider
     */
    public function testGetAndroidAppSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getAndroidApp('COMPANY_01', 'id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAndroidAppArray($resultArray);
    }

    /**
     * @dataProvider successGetAndroidAppProvider
     */
    public function testGetAndroidAppSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getAndroidAppWithHttpInfo('COMPANY_01', 'id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAndroidAppResponse($response);
    }

    /**
     * @dataProvider successGetAndroidAppProvider
     */
    public function testGetAndroidAppAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getAndroidAppAsync('COMPANY_01', 'id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAndroidAppResponse($response);
    }

    public function testGetAndroidAppOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getAndroidApp('COMPANY_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetAndroidAppAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getAndroidAppAsync('COMPANY_01', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetAndroidAppProvider(): array
    {
        return [
            ['tests/Resources/Management/get-android-app-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListAndroidAppsProvider
     */
    public function testListAndroidAppsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $service->listAndroidApps('COMPANY_01', 1, 10, 'com.example.pos', 2);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/androidApps'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&packageName=com.example.pos'
                . '&versionCode=2',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAndroidAppsProvider
     */
    public function testListAndroidAppsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listAndroidApps('COMPANY_01', 1, 10, 'com.example.pos', 2);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/androidApps'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&packageName=com.example.pos'
                . '&versionCode=2',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAndroidAppsProvider
     */
    public function testListAndroidAppsSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listAndroidApps('COMPANY_01', 1, 10, 'com.example.pos', 2);
        $this->assertAndroidAppsResponse($response);
        $this->assertAndroidAppsArray($response);
    }

    /**
     * @dataProvider successListAndroidAppsProvider
     */
    public function testListAndroidAppsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listAndroidApps('COMPANY_01', 1, 10, 'com.example.pos', 2);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAndroidAppsArray($resultArray);
    }

    /**
     * @dataProvider successListAndroidAppsProvider
     */
    public function testListAndroidAppsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listAndroidAppsWithHttpInfo(
            'COMPANY_01',
            1,
            10,
            'com.example.pos',
            2
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAndroidAppsResponse($response);
    }

    /**
     * @dataProvider successListAndroidAppsProvider
     */
    public function testListAndroidAppsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listAndroidAppsAsync('COMPANY_01', 1, 10, 'com.example.pos', 2);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAndroidAppsResponse($response);
    }

    public function testListAndroidAppsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAndroidApps('COMPANY_01', 1, 10, 'com.example.pos', 2);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListAndroidAppsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAndroidAppsAsync('COMPANY_01', 1, 10, 'com.example.pos', 2)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListAndroidAppsProvider(): array
    {
        return [
            ['tests/Resources/Management/list-android-apps-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListAndroidCertificatesProvider
     */
    public function testListAndroidCertificatesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $service->listAndroidCertificates('COMPANY_01', 1, 10, 'POS test');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3'
                . '/companies/COMPANY_01/androidCertificates'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&certificateName=POS%20test',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAndroidCertificatesProvider
     */
    public function testListAndroidCertificatesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listAndroidCertificates('COMPANY_01', 1, 10, 'POS test');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3'
                . '/companies/COMPANY_01/androidCertificates'
                . '?pageNumber=1'
                . '&pageSize=10'
                . '&certificateName=POS%20test',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAndroidCertificatesProvider
     */
    public function testListAndroidCertificatesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listAndroidCertificates('COMPANY_01', 1, 10, 'POS test');
        $this->assertAndroidCertificatesResponse($response);
        $this->assertAndroidCertificatesArray($response);
    }

    /**
     * @dataProvider successListAndroidCertificatesProvider
     */
    public function testListAndroidCertificatesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listAndroidCertificates('COMPANY_01', 1, 10, 'POS test');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertAndroidCertificatesArray($resultArray);
    }

    /**
     * @dataProvider successListAndroidCertificatesProvider
     */
    public function testListAndroidCertificatesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listAndroidCertificatesWithHttpInfo(
            'COMPANY_01',
            1,
            10,
            'POS test'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertAndroidCertificatesResponse($response);
    }

    /**
     * @dataProvider successListAndroidCertificatesProvider
     */
    public function testListAndroidCertificatesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listAndroidCertificatesAsync('COMPANY_01', 1, 10, 'POS test');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertAndroidCertificatesResponse($response);
    }

    public function testListAndroidCertificatesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAndroidCertificates('COMPANY_01', 1, 10, 'POS test');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListAndroidCertificatesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAndroidCertificatesAsync('COMPANY_01', 1, 10, 'POS test')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListAndroidCertificatesProvider(): array
    {
        return [
            ['tests/Resources/Management/list-android-certificates-success.json', 200],
        ];
    }

    /**
     * @dataProvider successReprocessAndroidAppProvider
     */
    public function testReprocessAndroidAppSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $service->reprocessAndroidApp('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/androidApps/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successReprocessAndroidAppProvider
     */
    public function testReprocessAndroidAppSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->reprocessAndroidApp('COMPANY_01', 'id');

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/androidApps/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successReprocessAndroidAppProvider
     */
    public function testReprocessAndroidAppSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->reprocessAndroidApp('COMPANY_01', 'id');
        $this->assertReprocessAndroidAppResponse($response);
        $this->assertReprocessAndroidAppArray($response);
    }

    /**
     * @dataProvider successReprocessAndroidAppProvider
     */
    public function testReprocessAndroidAppSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->reprocessAndroidApp('COMPANY_01', 'id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertReprocessAndroidAppArray($resultArray);
    }

    /**
     * @dataProvider successReprocessAndroidAppProvider
     */
    public function testReprocessAndroidAppSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->reprocessAndroidAppWithHttpInfo('COMPANY_01', 'id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertReprocessAndroidAppResponse($response);
    }

    /**
     * @dataProvider successReprocessAndroidAppProvider
     */
    public function testReprocessAndroidAppAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->reprocessAndroidAppAsync('COMPANY_01', 'id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertReprocessAndroidAppResponse($response);
    }

    public function testReprocessAndroidAppOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->reprocessAndroidApp('COMPANY_01', 'id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testReprocessAndroidAppAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->reprocessAndroidAppAsync('COMPANY_01', 'id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successReprocessAndroidAppProvider(): array
    {
        return [
            ['tests/Resources/Management/reprocess-android-app-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $service->uploadAndroidApp('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/androidApps',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->uploadAndroidApp('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/androidApps',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->uploadAndroidApp('COMPANY_01');
        $this->assertUploadAndroidAppResponse($response);
        $this->assertUploadAndroidAppArray($response);
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->uploadAndroidApp('COMPANY_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUploadAndroidAppArray($resultArray);
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->uploadAndroidAppWithHttpInfo('COMPANY_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUploadAndroidAppResponse($response);
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->uploadAndroidAppAsync('COMPANY_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUploadAndroidAppResponse($response);
    }

    /**
     * @dataProvider successUploadAndroidAppProvider
     */
    public function testUploadAndroidAppAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->uploadAndroidAppAsyncWithHttpInfo('COMPANY_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUploadAndroidAppResponse($response);
    }

    public function testUploadAndroidAppOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->uploadAndroidApp('COMPANY_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUploadAndroidAppAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->uploadAndroidAppAsync('COMPANY_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUploadAndroidAppProvider(): array
    {
        return [
            ['tests/Resources/Management/upload-android-app-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $service->uploadAndroidCertificate('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/androidCertificates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new AndroidFilesCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->uploadAndroidCertificate('COMPANY_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/androidCertificates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->uploadAndroidCertificate('COMPANY_01');
        $this->assertUploadAndroidCertificateResponse($response);
        $this->assertUploadAndroidCertificateArray($response);
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->uploadAndroidCertificate('COMPANY_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertUploadAndroidCertificateArray($resultArray);
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->uploadAndroidCertificateWithHttpInfo('COMPANY_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUploadAndroidCertificateResponse($response);
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->uploadAndroidCertificateAsync('COMPANY_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertUploadAndroidCertificateResponse($response);
    }

    /**
     * @dataProvider successUploadAndroidCertificateProvider
     */
    public function testUploadAndroidCertificateAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->uploadAndroidCertificateAsyncWithHttpInfo('COMPANY_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertUploadAndroidCertificateResponse($response);
    }

    public function testUploadAndroidCertificateOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->uploadAndroidCertificate('COMPANY_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUploadAndroidCertificateAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new AndroidFilesCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->uploadAndroidCertificateAsync('COMPANY_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUploadAndroidCertificateProvider(): array
    {
        return [
            ['tests/Resources/Management/upload-android-app-success.json', 200],
        ];
    }

    private function assertAndroidAppResponse(AndroidApp $response): void
    {
        self::assertInstanceOf(AndroidApp::class, $response);
        self::assertSame('Unit test configuration', $response->getDescription());
        self::assertSame('errorCode value', $response->getErrorCode());
        $errors = $response->getErrors();
        self::assertCount(1, $errors);
        $error = $errors[0];
        self::assertInstanceOf(AndroidAppError::class, $error);
        self::assertSame('errorCode value', $error->getErrorCode());
        $terminalModels = $error->getTerminalModels();
        self::assertCount(1, $terminalModels);
        self::assertSame('VALUE_01', $terminalModels[0]);
        self::assertSame('ID_01', $response->getId());
        self::assertSame('label value', $response->getLabel());
        self::assertSame('packageName value', $response->getPackageName());
        self::assertSame(AndroidApp::STATUS_ARCHIVED, $response->getStatus());
    }

    private function assertAndroidAppArray(array|AndroidApp $response): void
    {
        self::assertSame('Unit test configuration', $response['description']);
        self::assertSame('errorCode value', $response['errorCode']);
        $errors = $response['errors'];
        self::assertCount(1, $errors);
        $error = $errors[0];
        self::assertSame('errorCode value', $error['errorCode']);
        $terminalModels = $error['terminalModels'];
        self::assertCount(1, $terminalModels);
        self::assertSame('VALUE_01', $terminalModels[0]);
        self::assertSame('ID_01', $response['id']);
        self::assertSame('label value', $response['label']);
        self::assertSame('packageName value', $response['packageName']);
        self::assertSame(AndroidApp::STATUS_ARCHIVED, $response['status']);
    }

    private function assertAndroidAppsResponse(AndroidAppsResponse $response): void
    {
        self::assertInstanceOf(AndroidAppsResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(AndroidApp::class, $dataItem);
        self::assertSame('Unit test configuration', $dataItem->getDescription());
        self::assertSame('errorCode value', $dataItem->getErrorCode());
        $errors = $dataItem->getErrors();
        self::assertCount(1, $errors);
        $error = $errors[0];
        self::assertInstanceOf(AndroidAppError::class, $error);
        self::assertSame('errorCode value', $error->getErrorCode());
        $terminalModels = $error->getTerminalModels();
        self::assertCount(1, $terminalModels);
        self::assertSame('VALUE_01', $terminalModels[0]);
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame('label value', $dataItem->getLabel());
        self::assertSame('packageName value', $dataItem->getPackageName());
        self::assertSame(AndroidApp::STATUS_ARCHIVED, $dataItem->getStatus());
    }

    private function assertAndroidAppsArray(array|AndroidAppsResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('Unit test configuration', $dataItem['description']);
        self::assertSame('errorCode value', $dataItem['errorCode']);
        $errors = $dataItem['errors'];
        self::assertCount(1, $errors);
        $error = $errors[0];
        self::assertSame('errorCode value', $error['errorCode']);
        $terminalModels = $error['terminalModels'];
        self::assertCount(1, $terminalModels);
        self::assertSame('VALUE_01', $terminalModels[0]);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame('label value', $dataItem['label']);
        self::assertSame('packageName value', $dataItem['packageName']);
        self::assertSame(AndroidApp::STATUS_ARCHIVED, $dataItem['status']);
    }

    private function assertAndroidCertificatesResponse(AndroidCertificatesResponse $response): void
    {
        self::assertInstanceOf(AndroidCertificatesResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(AndroidCertificate::class, $dataItem);
        self::assertSame('Unit test configuration', $dataItem->getDescription());
        self::assertSame('extension value', $dataItem->getExtension());
        self::assertSame('ID_01', $dataItem->getId());
        self::assertSame('Test device', $dataItem->getName());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getNotAfter());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem->getNotBefore());
    }

    private function assertAndroidCertificatesArray(array|AndroidCertificatesResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('Unit test configuration', $dataItem['description']);
        self::assertSame('extension value', $dataItem['extension']);
        self::assertSame('ID_01', $dataItem['id']);
        self::assertSame('Test device', $dataItem['name']);

        if (is_array($response)) {
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $dataItem['notAfter']);
            self::assertSame((new DateTime('2026-01-24T14:59:11+01:00'))->format(DATE_ATOM), $dataItem['notBefore']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['notAfter']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $dataItem['notBefore']);
        }
    }

    private function assertReprocessAndroidAppResponse(ReprocessAndroidAppResponse $response): void
    {
        self::assertInstanceOf(ReprocessAndroidAppResponse::class, $response);
        self::assertSame('message value', $response->getMessage());
    }

    private function assertReprocessAndroidAppArray(array|ReprocessAndroidAppResponse $response): void
    {
        self::assertSame('message value', $response['message']);
    }

    private function assertUploadAndroidAppResponse(UploadAndroidAppResponse $response): void
    {
        self::assertInstanceOf(UploadAndroidAppResponse::class, $response);
        self::assertSame('ID_01', $response->getId());
    }

    private function assertUploadAndroidAppArray(array|UploadAndroidAppResponse $response): void
    {
        self::assertSame('ID_01', $response['id']);
    }

    private function assertUploadAndroidCertificateResponse(UploadAndroidCertificateResponse $response): void
    {
        self::assertInstanceOf(UploadAndroidCertificateResponse::class, $response);
        self::assertSame('ID_01', $response->getId());
    }

    private function assertUploadAndroidCertificateArray(array|UploadAndroidCertificateResponse $response): void
    {
        self::assertSame('ID_01', $response['id']);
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
