<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AdditionalSettings;
use Adyen\Model\Management\AdditionalSettingsResponse;
use Adyen\Model\Management\Amount;
use Adyen\Model\Management\CreateCompanyWebhookRequest;
use Adyen\Model\Management\CustomNotification;
use Adyen\Model\Management\GenerateHmacKeyResponse;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListWebhooksResponse;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\TestCompanyWebhookRequest;
use Adyen\Model\Management\TestOutput;
use Adyen\Model\Management\TestWebhookResponse;
use Adyen\Model\Management\UpdateCompanyWebhookRequest;
use Adyen\Model\Management\Webhook;
use Adyen\Model\Management\WebhookLinks;
use Adyen\Service\Management\WebhooksCompanyLevelApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class WebhooksCompanyLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->generateHmacKey('COMPANY_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01/generateHmac',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->generateHmacKey('COMPANY_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01/generateHmac',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->generateHmacKey('COMPANY_01', 'WEBHOOK_01');
        $this->assertGenerateHmacKeyResponse($response);
        $this->assertGenerateHmacKeyArray($response);
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->generateHmacKey('COMPANY_01', 'WEBHOOK_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGenerateHmacKeyArray($resultArray);
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generateHmacKeyWithHttpInfo('COMPANY_01', 'WEBHOOK_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateHmacKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateHmacKeyAsync('COMPANY_01', 'WEBHOOK_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGenerateHmacKeyResponse($response);
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeyAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateHmacKeyAsyncWithHttpInfo('COMPANY_01', 'WEBHOOK_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateHmacKeyResponse($response);
    }

    public function testGenerateHmacKeyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateHmacKey('COMPANY_01', 'WEBHOOK_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGenerateHmacKeyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateHmacKeyAsync('COMPANY_01', 'WEBHOOK_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGenerateHmacKeyProvider(): array
    {
        return [
            ['tests/Resources/Management/generate-hmac-key-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->getWebhook('COMPANY_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->getWebhook('COMPANY_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getWebhook('COMPANY_01', 'WEBHOOK_01');
        $this->assertWebhookResponse($response);
        $this->assertWebhookArray($response);
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->getWebhook('COMPANY_01', 'WEBHOOK_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookArray($resultArray);
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getWebhookWithHttpInfo('COMPANY_01', 'WEBHOOK_01');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->getWebhookAsync('COMPANY_01', 'WEBHOOK_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookResponse($response);
    }

    public function testGetWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getWebhook('COMPANY_01', 'WEBHOOK_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->getWebhookAsync('COMPANY_01', 'WEBHOOK_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetWebhookProvider(): array
    {
        return [
            ['tests/Resources/Management/get-webhook-success.json', 200],
        ];
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->listAllWebhooks('YOUR_COMPANY_ACCOUNT', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->listAllWebhooks('YOUR_COMPANY_ACCOUNT', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listAllWebhooks('YOUR_COMPANY_ACCOUNT', 1, 10);
        $this->assertListWebhooksResponse($response);
        $this->assertListWebhooksArray($response);
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->listAllWebhooks('YOUR_COMPANY_ACCOUNT', 1, 10);

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListWebhooksArray($resultArray);
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listAllWebhooksWithHttpInfo(
            'YOUR_COMPANY_ACCOUNT',
            1,
            10
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListWebhooksResponse($response);
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->listAllWebhooksAsync('YOUR_COMPANY_ACCOUNT', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListWebhooksResponse($response);
    }

    public function testListAllWebhooksOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAllWebhooks('YOUR_COMPANY_ACCOUNT', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListAllWebhooksAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAllWebhooksAsync('YOUR_COMPANY_ACCOUNT', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListAllWebhooksProvider(): array
    {
        return [
            ['tests/Resources/Management/get-companies-companyId-web-hooks-success.json', 200],
        ];
    }

    public function testRemoveWebhookSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->removeWebhook('COMPANY_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    public function testRemoveWebhookSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->removeWebhook('COMPANY_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    public function testRemoveWebhookSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->removeWebhookWithHttpInfo('COMPANY_01', 'WEBHOOK_01');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testRemoveWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->removeWebhook('COMPANY_01', 'WEBHOOK_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->setUpWebhook('COMPANY_01', new CreateCompanyWebhookRequest($this->setUpWebhookRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/webhooks',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->setUpWebhook('COMPANY_01', new CreateCompanyWebhookRequest($this->setUpWebhookRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/webhooks',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $properties = [
            'includeARN' => true,
        ];

        $additionalSettings = (new AdditionalSettings())
            ->setIncludeEventCodes(['VALUE_01'])
            ->setProperties($properties);

        $request = (new CreateCompanyWebhookRequest())
            ->setAcceptsExpiredCertificate(true)
            ->setAcceptsSelfSignedCertificate(true)
            ->setAcceptsUntrustedRootCertificate(true)
            ->setActive(true)
            ->setAdditionalSettings($additionalSettings)
            ->setCommunicationFormat(CreateCompanyWebhookRequest::COMMUNICATION_FORMAT_SOAP)
            ->setFilterMerchantAccountType(CreateCompanyWebhookRequest::FILTER_MERCHANT_ACCOUNT_TYPE_ALL_ACCOUNTS)
            ->setFilterMerchantAccounts(['VALUE_01'])
            ->setType('test')
            ->setUrl('https://www.adyen.com');

        $response = $service->setUpWebhook('COMPANY_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->setUpWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->setUpWebhookRequestData();
        $response = $service->setUpWebhook('COMPANY_01', new CreateCompanyWebhookRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->setUpWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookArray($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->setUpWebhook(
            'COMPANY_01',
            new CreateCompanyWebhookRequest($this->setUpWebhookRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookArray($resultArray);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->setUpWebhookWithHttpInfo(
            'COMPANY_01',
            new CreateCompanyWebhookRequest($this->setUpWebhookRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->setUpWebhookAsync(
            'COMPANY_01',
            new CreateCompanyWebhookRequest($this->setUpWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->setUpWebhookAsyncWithHttpInfo(
            'COMPANY_01',
            new CreateCompanyWebhookRequest($this->setUpWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookResponse($response);
    }

    public function testSetUpWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->setUpWebhook('COMPANY_01', new CreateCompanyWebhookRequest($this->setUpWebhookRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testSetUpWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->setUpWebhookAsync(
                'COMPANY_01',
                new CreateCompanyWebhookRequest($this->setUpWebhookRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successSetUpWebhookProvider(): array
    {
        return [
            ['tests/Resources/Management/get-webhook-success.json', 200],
        ];
    }

    private function setUpWebhookRequestData(): array
    {
        return [
            'acceptsExpiredCertificate' => true,
            'acceptsSelfSignedCertificate' => true,
            'acceptsUntrustedRootCertificate' => true,
            'active' => true,
            'additionalSettings' => [
                'includeEventCodes' => [
                    'VALUE_01',
                ],
                'properties' => [
                    'includeARN' => true,
                ],
            ],
            'communicationFormat' => 'soap',
            'filterMerchantAccountType' => 'allAccounts',
            'filterMerchantAccounts' => [
                'VALUE_01',
            ],
            'type' => 'test',
            'url' => 'https://www.adyen.com',
        ];
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->testWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new TestCompanyWebhookRequest($this->testWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01/test',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->testWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new TestCompanyWebhookRequest($this->testWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01/test',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $amount = (new Amount())
            ->setCurrency('EUR')
            ->setValue(100);

        $notification = (new CustomNotification())
            ->setAmount($amount)
            ->setEventCode('eventCode value')
            ->setEventDate(new DateTime('2026-01-24T14:59:11+01:00'))
            ->setMerchantReference('merchantReference value')
            ->setPaymentMethod('paymentMethod value')
            ->setReason('reason value');

        $request = (new TestCompanyWebhookRequest())
            ->setMerchantIds(['VALUE_01'])
            ->setNotification($notification)
            ->setTypes(['VALUE_01']);

        $response = $service->testWebhook('COMPANY_01', 'WEBHOOK_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->testWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTestWebhookResponse($response);
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->testWebhookRequestData();
        $response = $service->testWebhook('COMPANY_01', 'WEBHOOK_01', new TestCompanyWebhookRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->testWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTestWebhookArray($response);
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->testWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new TestCompanyWebhookRequest($this->testWebhookRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTestWebhookArray($resultArray);
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->testWebhookWithHttpInfo(
            'COMPANY_01',
            'WEBHOOK_01',
            new TestCompanyWebhookRequest($this->testWebhookRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTestWebhookResponse($response);
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->testWebhookAsync(
            'COMPANY_01',
            'WEBHOOK_01',
            new TestCompanyWebhookRequest($this->testWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTestWebhookResponse($response);
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->testWebhookAsyncWithHttpInfo(
            'COMPANY_01',
            'WEBHOOK_01',
            new TestCompanyWebhookRequest($this->testWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTestWebhookResponse($response);
    }

    public function testTestWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->testWebhook(
                'COMPANY_01',
                'WEBHOOK_01',
                new TestCompanyWebhookRequest($this->testWebhookRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testTestWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->testWebhookAsync(
                'COMPANY_01',
                'WEBHOOK_01',
                new TestCompanyWebhookRequest($this->testWebhookRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successTestWebhookProvider(): array
    {
        return [
            ['tests/Resources/Management/test-webhook-success.json', 200],
        ];
    }

    private function testWebhookRequestData(): array
    {
        return [
            'merchantIds' => [
                'VALUE_01',
            ],
            'notification' => [
                'amount' => [
                    'currency' => 'EUR',
                    'value' => 100,
                ],
                'eventCode' => 'eventCode value',
                'eventDate' => '2026-01-24T14:59:11+01:00',
                'merchantReference' => 'merchantReference value',
                'paymentMethod' => 'paymentMethod value',
                'reason' => 'reason value',
            ],
            'types' => [
                'VALUE_01',
            ],
        ];
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $service->updateWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createLiveConfiguration(), $client);

        $service->updateWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/companies/COMPANY_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $properties = [
            'includeARN' => true,
        ];

        $additionalSettings = (new AdditionalSettings())
            ->setIncludeEventCodes(['VALUE_01'])
            ->setProperties($properties);

        $request = (new UpdateCompanyWebhookRequest())
            ->setAcceptsExpiredCertificate(true)
            ->setAcceptsSelfSignedCertificate(true)
            ->setAcceptsUntrustedRootCertificate(true)
            ->setActive(true)
            ->setAdditionalSettings($additionalSettings)
            ->setCommunicationFormat(UpdateCompanyWebhookRequest::COMMUNICATION_FORMAT_SOAP);

        $response = $service->updateWebhook('COMPANY_01', 'WEBHOOK_01', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $params = $this->updateWebhookRequestData();
        $response = $service->updateWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertWebhookArray($response);
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $response = $service->updateWebhook(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertWebhookArray($resultArray);
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateWebhookWithHttpInfo(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateWebhookAsync(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookResponse($response);
    }

    /**
     * @dataProvider successUpdateWebhookProvider
     */
    public function testUpdateWebhookAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateWebhookAsyncWithHttpInfo(
            'COMPANY_01',
            'WEBHOOK_01',
            new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertWebhookResponse($response);
    }

    public function testUpdateWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateWebhook(
                'COMPANY_01',
                'WEBHOOK_01',
                new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksCompanyLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateWebhookAsync(
                'COMPANY_01',
                'WEBHOOK_01',
                new UpdateCompanyWebhookRequest($this->updateWebhookRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateWebhookProvider(): array
    {
        return [
            ['tests/Resources/Management/get-webhook-success.json', 200],
        ];
    }

    private function updateWebhookRequestData(): array
    {
        return [
            'acceptsExpiredCertificate' => true,
            'acceptsSelfSignedCertificate' => true,
            'acceptsUntrustedRootCertificate' => true,
            'active' => true,
            'additionalSettings' => [
                'includeEventCodes' => [
                    'VALUE_01',
                ],
                'properties' => [
                    'includeARN' => true,
                ],
            ],
            'communicationFormat' => 'soap',
        ];
    }

    private function assertGenerateHmacKeyResponse(GenerateHmacKeyResponse $response): void
    {
        self::assertInstanceOf(GenerateHmacKeyResponse::class, $response);
        self::assertSame('hmacKey value', $response->getHmacKey());
    }

    private function assertGenerateHmacKeyArray(array|GenerateHmacKeyResponse $response): void
    {
        self::assertSame('hmacKey value', $response['hmacKey']);
    }

    private function assertWebhookResponse(Webhook $response): void
    {
        self::assertInstanceOf(Webhook::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(WebhookLinks::class, $links);
        $company = $links->getCompany();
        self::assertInstanceOf(LinksElement::class, $company);
        self::assertSame('href value', $company->getHref());
        $generateHmac = $links->getGenerateHmac();
        self::assertInstanceOf(LinksElement::class, $generateHmac);
        self::assertSame('href value', $generateHmac->getHref());
        $merchant = $links->getMerchant();
        self::assertInstanceOf(LinksElement::class, $merchant);
        self::assertSame('href value', $merchant->getHref());
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame('href value', $self->getHref());
        $testWebhook = $links->getTestWebhook();
        self::assertInstanceOf(LinksElement::class, $testWebhook);
        self::assertSame('href value', $testWebhook->getHref());
        self::assertSame(true, $response->getAcceptsExpiredCertificate());
        self::assertSame(true, $response->getAcceptsSelfSignedCertificate());
        self::assertSame(true, $response->getAcceptsUntrustedRootCertificate());
        self::assertSame('accountReference value', $response->getAccountReference());
        self::assertSame(true, $response->getActive());
        self::assertSame(Webhook::COMMUNICATION_FORMAT_SOAP, $response->getCommunicationFormat());
        self::assertSame('test', $response->getType());
        self::assertSame('https://www.adyen.com', $response->getUrl());
    }

    private function assertWebhookArray(array|Webhook $response): void
    {
        $links = $response['links'];
        $company = $links['company'];
        self::assertSame('href value', $company['href']);
        $generateHmac = $links['generateHmac'];
        self::assertSame('href value', $generateHmac['href']);
        $merchant = $links['merchant'];
        self::assertSame('href value', $merchant['href']);
        $self = $links['self'];
        self::assertSame('href value', $self['href']);
        $testWebhook = $links['testWebhook'];
        self::assertSame('href value', $testWebhook['href']);
        self::assertSame(true, $response['acceptsExpiredCertificate']);
        self::assertSame(true, $response['acceptsSelfSignedCertificate']);
        self::assertSame(true, $response['acceptsUntrustedRootCertificate']);
        self::assertSame('accountReference value', $response['accountReference']);
        self::assertSame(true, $response['active']);
        self::assertSame(Webhook::COMMUNICATION_FORMAT_SOAP, $response['communicationFormat']);
        self::assertSame('test', $response['type']);
        self::assertSame('https://www.adyen.com', $response['url']);
    }

    private function assertListWebhooksResponse(ListWebhooksResponse $response): void
    {
        self::assertInstanceOf(ListWebhooksResponse::class, $response);
        $links = $response->getLinks();
        self::assertInstanceOf(PaginationLinks::class, $links);
        $first = $links->getFirst();
        self::assertInstanceOf(LinksElement::class, $first);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            $first->getHref()
        );
        $last = $links->getLast();
        self::assertInstanceOf(LinksElement::class, $last);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            $last->getHref()
        );
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            $self->getHref()
        );
        self::assertSame(1, $response->getItemsTotal());
        self::assertSame(1, $response->getPagesTotal());
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Webhook::class, $dataItem);
        self::assertSame('S2-4A3B33202A46', $dataItem->getId());
        self::assertSame('standard', $dataItem->getType());
        self::assertSame('YOUR_WEBHOOK_URL', $dataItem->getUrl());
        self::assertSame('Webhook for YOUR_COMPANY_ACCOUNT - YOUR_COMPANY_CODE', $dataItem->getDescription());
        self::assertSame(Webhook::FILTER_MERCHANT_ACCOUNT_TYPE_ALL_ACCOUNTS, $dataItem->getFilterMerchantAccountType());
        self::assertSame('adyen', $dataItem->getUsername());
        self::assertSame(true, $dataItem->getHasPassword());
        self::assertSame(true, $dataItem->getActive());
        self::assertSame(false, $dataItem->getHasError());
        self::assertSame(Webhook::COMMUNICATION_FORMAT_JSON, $dataItem->getCommunicationFormat());
        self::assertSame(false, $dataItem->getAcceptsExpiredCertificate());
        self::assertSame(false, $dataItem->getAcceptsSelfSignedCertificate());
        self::assertSame(false, $dataItem->getAcceptsUntrustedRootCertificate());
        self::assertSame(false, $dataItem->getPopulateSoapActionHeader());
        $additionalSettings = $dataItem->getAdditionalSettings();
        self::assertInstanceOf(AdditionalSettingsResponse::class, $additionalSettings);
        $properties = $additionalSettings->getProperties();
        self::assertNotEmpty($properties);
        self::assertSame(false, $properties['includePosTerminalInfo']);
        self::assertSame(false, $properties['includeARN']);
        self::assertSame(false, $properties['includePosDetails']);
        self::assertSame(false, $properties['includeCardInfoForRecurringContractNotification']);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(WebhookLinks::class, $links2);
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks/S2-4A3B33202A46',
            $self2->getHref()
        );
        $company = $links2->getCompany();
        self::assertInstanceOf(LinksElement::class, $company);
        self::assertSame('https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT', $company->getHref());
        $generateHmac = $links2->getGenerateHmac();
        self::assertInstanceOf(LinksElement::class, $generateHmac);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks/S2-4A3B33202A46/generateHmac',
            $generateHmac->getHref()
        );
        $testWebhook = $links2->getTestWebhook();
        self::assertInstanceOf(LinksElement::class, $testWebhook);
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks/S2-4A3B33202A46/test',
            $testWebhook->getHref()
        );
    }

    private function assertListWebhooksArray(array|ListWebhooksResponse $response): void
    {
        $links = $response['links'];
        $first = $links['first'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            $first['href']
        );
        $last = $links['last'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            $last['href']
        );
        $self = $links['self'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks?pageNumber=1&pageSize=10',
            $self['href']
        );
        self::assertSame(1, $response['itemsTotal']);
        self::assertSame(1, $response['pagesTotal']);
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('S2-4A3B33202A46', $dataItem['id']);
        self::assertSame('standard', $dataItem['type']);
        self::assertSame('YOUR_WEBHOOK_URL', $dataItem['url']);
        self::assertSame('Webhook for YOUR_COMPANY_ACCOUNT - YOUR_COMPANY_CODE', $dataItem['description']);
        self::assertSame(Webhook::FILTER_MERCHANT_ACCOUNT_TYPE_ALL_ACCOUNTS, $dataItem['filterMerchantAccountType']);
        self::assertSame('adyen', $dataItem['username']);
        self::assertSame(true, $dataItem['hasPassword']);
        self::assertSame(true, $dataItem['active']);
        self::assertSame(false, $dataItem['hasError']);
        self::assertSame(Webhook::COMMUNICATION_FORMAT_JSON, $dataItem['communicationFormat']);
        self::assertSame(false, $dataItem['acceptsExpiredCertificate']);
        self::assertSame(false, $dataItem['acceptsSelfSignedCertificate']);
        self::assertSame(false, $dataItem['acceptsUntrustedRootCertificate']);
        self::assertSame(false, $dataItem['populateSoapActionHeader']);
        $additionalSettings = $dataItem['additionalSettings'];
        $properties = $additionalSettings['properties'];
        self::assertNotEmpty($properties);
        self::assertSame(false, $properties['includePosTerminalInfo']);
        self::assertSame(false, $properties['includeARN']);
        self::assertSame(false, $properties['includePosDetails']);
        self::assertSame(false, $properties['includeCardInfoForRecurringContractNotification']);
        $links2 = $dataItem['links'];
        $self2 = $links2['self'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks/S2-4A3B33202A46',
            $self2['href']
        );
        $company = $links2['company'];
        self::assertSame('https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT', $company['href']);
        $generateHmac = $links2['generateHmac'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks/S2-4A3B33202A46/generateHmac',
            $generateHmac['href']
        );
        $testWebhook = $links2['testWebhook'];
        self::assertSame(
            'https://management-test.adyen.com/v1/companies/YOUR_COMPANY_ACCOUNT/webhooks/S2-4A3B33202A46/test',
            $testWebhook['href']
        );
    }

    private function assertTestWebhookResponse(TestWebhookResponse $response): void
    {
        self::assertInstanceOf(TestWebhookResponse::class, $response);
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(TestOutput::class, $dataItem);
        self::assertSame('merchantId value', $dataItem->getMerchantId());
        self::assertSame('output value', $dataItem->getOutput());
        self::assertSame('requestSent value', $dataItem->getRequestSent());
        self::assertSame('200', $dataItem->getResponseCode());
        self::assertSame('responseTime value', $dataItem->getResponseTime());
        self::assertSame('status value', $dataItem->getStatus());
    }

    private function assertTestWebhookArray(array|TestWebhookResponse $response): void
    {
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertSame('merchantId value', $dataItem['merchantId']);
        self::assertSame('output value', $dataItem['output']);
        self::assertSame('requestSent value', $dataItem['requestSent']);
        self::assertSame('200', $dataItem['responseCode']);
        self::assertSame('responseTime value', $dataItem['responseTime']);
        self::assertSame('status value', $dataItem['status']);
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
