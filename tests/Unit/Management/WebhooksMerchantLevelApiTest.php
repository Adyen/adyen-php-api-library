<?php

namespace Adyen\Tests\Unit\Management;

use Adyen\Exception\AdyenException;
use Adyen\Model\Management\AdditionalSettings;
use Adyen\Model\Management\AdditionalSettingsResponse;
use Adyen\Model\Management\Amount;
use Adyen\Model\Management\CreateMerchantWebhookRequest;
use Adyen\Model\Management\CustomNotification;
use Adyen\Model\Management\GenerateHmacKeyResponse;
use Adyen\Model\Management\LinksElement;
use Adyen\Model\Management\ListWebhooksResponse;
use Adyen\Model\Management\PaginationLinks;
use Adyen\Model\Management\TestOutput;
use Adyen\Model\Management\TestWebhookRequest;
use Adyen\Model\Management\TestWebhookResponse;
use Adyen\Model\Management\UpdateMerchantWebhookRequest;
use Adyen\Model\Management\Webhook;
use Adyen\Model\Management\WebhookLinks;
use Adyen\Service\Management\WebhooksMerchantLevelApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class WebhooksMerchantLevelApiTest extends BaseTest
{
    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->generateHmacKey('merchantAccount', 'webhookId');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/merchantAccount/webhooks/webhookId/generateHmac',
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
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $response = $service->generateHmacKey('merchantAccount', 'webhookId');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/merchantAccount/webhooks/webhookId/generateHmac',
            (string) $request->getUri()
        );
        $this->assertGenerateHmacKeyResponse($response);
        self::assertJsonStringEqualsJsonString(
            json_encode(['hmacKey' => $response->getHmacKey()], JSON_THROW_ON_ERROR),
            json_encode($response->jsonSerialize(), JSON_THROW_ON_ERROR)
        );
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->generateHmacKey('merchantAccount', 'webhookId');
        $this->assertGenerateHmacKeyResponse($response);
        $this->assertGenerateHmacKeyArray($response);
    }

    /**
     * @dataProvider successGenerateHmacKeyProvider
     */
    public function testGenerateHmacKeySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->generateHmacKey('merchantAccount', 'webhookId');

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->generateHmacKeyWithHttpInfo(
            'merchantAccount',
            'webhookId'
        );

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateHmacKeyAsync('merchantAccount', 'webhookId');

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->generateHmacKeyAsyncWithHttpInfo('merchantAccount', 'webhookId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGenerateHmacKeyResponse($response);
    }

    public function testGenerateHmacKeyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateHmacKey('merchantAccount', 'webhookId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGenerateHmacKeyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->generateHmacKeyAsync('merchantAccount', 'webhookId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGenerateHmacKeyProvider(): array
    {
        return [
            ['tests/Resources/ModelBasedManagement/post-merchants-webhooks-generateHmac-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->getWebhook('MERCHANT_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01',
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
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->getWebhook('MERCHANT_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getWebhook('MERCHANT_01', 'WEBHOOK_01');
        $this->assertWebhookResponse($response);
        $this->assertWebhookArray($response);
    }

    /**
     * @dataProvider successGetWebhookProvider
     */
    public function testGetWebhookSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->getWebhook('MERCHANT_01', 'WEBHOOK_01');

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getWebhookWithHttpInfo('MERCHANT_01', 'WEBHOOK_01');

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->getWebhookAsync('MERCHANT_01', 'WEBHOOK_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertWebhookResponse($response);
    }

    public function testGetWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getWebhook('MERCHANT_01', 'WEBHOOK_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->getWebhookAsync('MERCHANT_01', 'WEBHOOK_01')->wait();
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->listAllWebhooks('MERCHANT_01', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/webhooks?pageNumber=1&pageSize=10',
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
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->listAllWebhooks('MERCHANT_01', 1, 10);

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/webhooks?pageNumber=1&pageSize=10',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listAllWebhooks('MERCHANT_01', 1, 10);
        $this->assertListWebhooksResponse($response);
        $this->assertListWebhooksArray($response);
    }

    /**
     * @dataProvider successListAllWebhooksProvider
     */
    public function testListAllWebhooksSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->listAllWebhooks('MERCHANT_01', 1, 10);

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->listAllWebhooksWithHttpInfo('MERCHANT_01', 1, 10);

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->listAllWebhooksAsync('MERCHANT_01', 1, 10);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListWebhooksResponse($response);
    }

    public function testListAllWebhooksOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAllWebhooks('MERCHANT_01', 1, 10);
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testListAllWebhooksAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->listAllWebhooksAsync('MERCHANT_01', 1, 10)->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successListAllWebhooksProvider(): array
    {
        return [
            ['tests/Resources/Management/list-all-webhooks-success.json', 200],
        ];
    }

    public function testRemoveWebhookSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->removeWebhook('MERCHANT_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    public function testRemoveWebhookSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->removeWebhook('MERCHANT_01', 'WEBHOOK_01');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01',
            (string) $request->getUri()
        );
    }

    public function testRemoveWebhookSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(null, 204);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->removeWebhookWithHttpInfo('MERCHANT_01', 'WEBHOOK_01');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testRemoveWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->removeWebhook('MERCHANT_01', 'WEBHOOK_01');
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->setUpWebhook(
            'MerchantAccountId',
            new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MerchantAccountId/webhooks',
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
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->setUpWebhook(
            'MerchantAccountId',
            new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MerchantAccountId/webhooks',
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $request = (new CreateMerchantWebhookRequest())
            ->setType('standard')
            ->setUrl('https://testwebsite.com/')
            ->setUsername('myuser')
            ->setPassword('mypassword')
            ->setActive(true)
            ->setEncryptionProtocol(CreateMerchantWebhookRequest::ENCRYPTION_PROTOCOL_TLSV1_2)
            ->setCommunicationFormat(CreateMerchantWebhookRequest::COMMUNICATION_FORMAT_SOAP)
            ->setAcceptsExpiredCertificate(false)
            ->setAcceptsSelfSignedCertificate(true)
            ->setAcceptsUntrustedRootCertificate(true)
            ->setPopulateSoapActionHeader(false);

        $response = $service->setUpWebhook('MerchantAccountId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->setUpWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSetUpWebhookResponse($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->setUpWebhookRequestData();
        $response = $service->setUpWebhook('MerchantAccountId', new CreateMerchantWebhookRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->setUpWebhookRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertSetUpWebhookArray($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->setUpWebhook(
            'MerchantAccountId',
            new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertSetUpWebhookArray($resultArray);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->setUpWebhookWithHttpInfo(
            'MerchantAccountId',
            new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSetUpWebhookResponse($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->setUpWebhookAsync(
            'MerchantAccountId',
            new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertSetUpWebhookResponse($response);
    }

    /**
     * @dataProvider successSetUpWebhookProvider
     */
    public function testSetUpWebhookAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->setUpWebhookAsyncWithHttpInfo(
            'MerchantAccountId',
            new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertSetUpWebhookResponse($response);
    }

    public function testSetUpWebhookOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->setUpWebhook(
                'MerchantAccountId',
                new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testSetUpWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->setUpWebhookAsync(
                'MerchantAccountId',
                new CreateMerchantWebhookRequest($this->setUpWebhookRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successSetUpWebhookProvider(): array
    {
        return [
            ['tests/Resources/Management/post-companies-webhook-success.json', 200],
        ];
    }

    private function setUpWebhookRequestData(): array
    {
        return [
            'type' => 'standard',
            'url' => 'https://testwebsite.com/',
            'username' => 'myuser',
            'password' => 'mypassword',
            'active' => true,
            'encryptionProtocol' => 'TLSv1.2',
            'communicationFormat' => 'soap',
            'acceptsExpiredCertificate' => false,
            'acceptsSelfSignedCertificate' => true,
            'acceptsUntrustedRootCertificate' => true,
            'populateSoapActionHeader' => false,
        ];
    }

    /**
     * @dataProvider successTestWebhookProvider
     */
    public function testTestWebhookSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->testWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new TestWebhookRequest($this->testWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01/test',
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
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->testWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new TestWebhookRequest($this->testWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01/test',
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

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

        $request = (new TestWebhookRequest())
            ->setNotification($notification)
            ->setTypes(['VALUE_01']);

        $response = $service->testWebhook('MERCHANT_01', 'WEBHOOK_01', $request);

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->testWebhookRequestData();
        $response = $service->testWebhook('MERCHANT_01', 'WEBHOOK_01', new TestWebhookRequest($params));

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->testWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new TestWebhookRequest($this->testWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->testWebhookWithHttpInfo(
            'MERCHANT_01',
            'WEBHOOK_01',
            new TestWebhookRequest($this->testWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->testWebhookAsync(
            'MERCHANT_01',
            'WEBHOOK_01',
            new TestWebhookRequest($this->testWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->testWebhookAsyncWithHttpInfo(
            'MERCHANT_01',
            'WEBHOOK_01',
            new TestWebhookRequest($this->testWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->testWebhook(
                'MERCHANT_01',
                'WEBHOOK_01',
                new TestWebhookRequest($this->testWebhookRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testTestWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->testWebhookAsync(
                'MERCHANT_01',
                'WEBHOOK_01',
                new TestWebhookRequest($this->testWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $service->updateWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-test.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01',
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
        $service = new WebhooksMerchantLevelApi($this->createLiveConfiguration(), $client);

        $service->updateWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://management-live.adyen.com/v3/merchants/MERCHANT_01/webhooks/WEBHOOK_01',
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $properties = [
            'includeARN' => true,
        ];

        $additionalSettings = (new AdditionalSettings())
            ->setIncludeEventCodes(['VALUE_01'])
            ->setProperties($properties);

        $request = (new UpdateMerchantWebhookRequest())
            ->setAcceptsExpiredCertificate(true)
            ->setAcceptsSelfSignedCertificate(true)
            ->setAcceptsUntrustedRootCertificate(true)
            ->setActive(true)
            ->setAdditionalSettings($additionalSettings)
            ->setCommunicationFormat(UpdateMerchantWebhookRequest::COMMUNICATION_FORMAT_SOAP);

        $response = $service->updateWebhook('MERCHANT_01', 'WEBHOOK_01', $request);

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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $params = $this->updateWebhookRequestData();
        $response = $service->updateWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($params)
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $response = $service->updateWebhook(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateWebhookWithHttpInfo(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateWebhookAsync(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        $promise = $service->updateWebhookAsyncWithHttpInfo(
            'MERCHANT_01',
            'WEBHOOK_01',
            new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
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
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateWebhook(
                'MERCHANT_01',
                'WEBHOOK_01',
                new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateWebhookAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Management/forbidden.json', 403);
        $service = new WebhooksMerchantLevelApi($this->createConfiguration(), $client);

        try {
            $service->updateWebhookAsync(
                'MERCHANT_01',
                'WEBHOOK_01',
                new UpdateMerchantWebhookRequest($this->updateWebhookRequestData())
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
        self::assertSame('AG4345BV33J78K17F4F963516FA42AC8813EWS3J8F41E902', $response->getHmacKey());
    }

    private function assertGenerateHmacKeyArray(array|GenerateHmacKeyResponse $response): void
    {
        self::assertSame('AG4345BV33J78K17F4F963516FA42AC8813EWS3J8F41E902', $response['hmacKey']);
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
        self::assertSame('accountReference value', $response->getAccountReference());
        $data = $response->getData();
        self::assertCount(1, $data);
        $dataItem = $data[0];
        self::assertInstanceOf(Webhook::class, $dataItem);
        $links2 = $dataItem->getLinks();
        self::assertInstanceOf(WebhookLinks::class, $links2);
        $company = $links2->getCompany();
        self::assertInstanceOf(LinksElement::class, $company);
        self::assertSame('href value', $company->getHref());
        $generateHmac = $links2->getGenerateHmac();
        self::assertInstanceOf(LinksElement::class, $generateHmac);
        self::assertSame('href value', $generateHmac->getHref());
        $merchant = $links2->getMerchant();
        self::assertInstanceOf(LinksElement::class, $merchant);
        self::assertSame('href value', $merchant->getHref());
        $self2 = $links2->getSelf();
        self::assertInstanceOf(LinksElement::class, $self2);
        self::assertSame('href value', $self2->getHref());
        $testWebhook = $links2->getTestWebhook();
        self::assertInstanceOf(LinksElement::class, $testWebhook);
        self::assertSame('href value', $testWebhook->getHref());
        self::assertSame(true, $dataItem->getAcceptsExpiredCertificate());
        self::assertSame(true, $dataItem->getAcceptsSelfSignedCertificate());
        self::assertSame(true, $dataItem->getAcceptsUntrustedRootCertificate());
        self::assertSame('accountReference value', $dataItem->getAccountReference());
        self::assertSame(true, $dataItem->getActive());
        self::assertSame(Webhook::COMMUNICATION_FORMAT_SOAP, $dataItem->getCommunicationFormat());
        self::assertSame('test', $dataItem->getType());
        self::assertSame('https://www.adyen.com', $dataItem->getUrl());
        self::assertSame(100, $response->getItemsTotal());
        self::assertSame(100, $response->getPagesTotal());
    }

    private function assertListWebhooksArray(array|ListWebhooksResponse $response): void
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
        self::assertSame('accountReference value', $response['accountReference']);
        $data = $response['data'];
        self::assertCount(1, $data);
        $dataItem = $data[0];
        $links2 = $dataItem['links'];
        $company = $links2['company'];
        self::assertSame('href value', $company['href']);
        $generateHmac = $links2['generateHmac'];
        self::assertSame('href value', $generateHmac['href']);
        $merchant = $links2['merchant'];
        self::assertSame('href value', $merchant['href']);
        $self2 = $links2['self'];
        self::assertSame('href value', $self2['href']);
        $testWebhook = $links2['testWebhook'];
        self::assertSame('href value', $testWebhook['href']);
        self::assertSame(true, $dataItem['acceptsExpiredCertificate']);
        self::assertSame(true, $dataItem['acceptsSelfSignedCertificate']);
        self::assertSame(true, $dataItem['acceptsUntrustedRootCertificate']);
        self::assertSame('accountReference value', $dataItem['accountReference']);
        self::assertSame(true, $dataItem['active']);
        self::assertSame(Webhook::COMMUNICATION_FORMAT_SOAP, $dataItem['communicationFormat']);
        self::assertSame('test', $dataItem['type']);
        self::assertSame('https://www.adyen.com', $dataItem['url']);
        self::assertSame(100, $response['itemsTotal']);
        self::assertSame(100, $response['pagesTotal']);
    }

    private function assertSetUpWebhookResponse(Webhook $response): void
    {
        self::assertInstanceOf(Webhook::class, $response);
        self::assertSame('S2-31433949437F', $response->getId());
        self::assertSame('standard', $response->getType());
        self::assertSame('YOUR_WEBHOOK_URL', $response->getUrl());
        self::assertSame('Webhook for YOUR_MERCHANT_ACCOUNT - YOUR_MERCHANT_CODE', $response->getDescription());
        self::assertSame('myuser', $response->getUsername());
        self::assertSame(true, $response->getHasPassword());
        self::assertSame(true, $response->getActive());
        self::assertSame(false, $response->getHasError());
        self::assertSame(Webhook::COMMUNICATION_FORMAT_JSON, $response->getCommunicationFormat());
        self::assertSame(false, $response->getAcceptsExpiredCertificate());
        self::assertSame(true, $response->getAcceptsSelfSignedCertificate());
        self::assertSame(true, $response->getAcceptsUntrustedRootCertificate());
        self::assertSame('signed-test.adyen.com_2022', $response->getCertificateAlias());
        self::assertSame(false, $response->getPopulateSoapActionHeader());
        $additionalSettings = $response->getAdditionalSettings();
        self::assertInstanceOf(AdditionalSettingsResponse::class, $additionalSettings);
        $properties = $additionalSettings->getProperties();
        self::assertNotEmpty($properties);
        self::assertSame(false, $properties['includePosTerminalInfo']);
        self::assertSame(false, $properties['includeARN']);
        self::assertSame(false, $properties['includePosDetails']);
        self::assertSame(false, $properties['includeCardInfoForRecurringContractNotification']);
        $links = $response->getLinks();
        self::assertInstanceOf(WebhookLinks::class, $links);
        $self = $links->getSelf();
        self::assertInstanceOf(LinksElement::class, $self);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT/webhooks/S2-31433949437F',
            $self->getHref()
        );
        $generateHmac = $links->getGenerateHmac();
        self::assertInstanceOf(LinksElement::class, $generateHmac);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT'
                . '/webhooks/S2-31433949437F/generateHmac',
            $generateHmac->getHref()
        );
        $merchant = $links->getMerchant();
        self::assertInstanceOf(LinksElement::class, $merchant);
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT', $merchant->getHref());
        $testWebhook = $links->getTestWebhook();
        self::assertInstanceOf(LinksElement::class, $testWebhook);
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT/webhooks/S2-31433949437F/test',
            $testWebhook->getHref()
        );
    }

    private function assertSetUpWebhookArray(array|Webhook $response): void
    {
        self::assertSame('S2-31433949437F', $response['id']);
        self::assertSame('standard', $response['type']);
        self::assertSame('YOUR_WEBHOOK_URL', $response['url']);
        self::assertSame('Webhook for YOUR_MERCHANT_ACCOUNT - YOUR_MERCHANT_CODE', $response['description']);
        self::assertSame('myuser', $response['username']);
        self::assertSame(true, $response['hasPassword']);
        self::assertSame(true, $response['active']);
        self::assertSame(false, $response['hasError']);
        self::assertSame(Webhook::COMMUNICATION_FORMAT_JSON, $response['communicationFormat']);
        self::assertSame(false, $response['acceptsExpiredCertificate']);
        self::assertSame(true, $response['acceptsSelfSignedCertificate']);
        self::assertSame(true, $response['acceptsUntrustedRootCertificate']);
        self::assertSame('signed-test.adyen.com_2022', $response['certificateAlias']);
        self::assertSame(false, $response['populateSoapActionHeader']);
        $additionalSettings = $response['additionalSettings'];
        $properties = $additionalSettings['properties'];
        self::assertNotEmpty($properties);
        self::assertSame(false, $properties['includePosTerminalInfo']);
        self::assertSame(false, $properties['includeARN']);
        self::assertSame(false, $properties['includePosDetails']);
        self::assertSame(false, $properties['includeCardInfoForRecurringContractNotification']);
        $links = $response['links'];
        $self = $links['self'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT/webhooks/S2-31433949437F',
            $self['href']
        );
        $generateHmac = $links['generateHmac'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT'
                . '/webhooks/S2-31433949437F/generateHmac',
            $generateHmac['href']
        );
        $merchant = $links['merchant'];
        self::assertSame('https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT', $merchant['href']);
        $testWebhook = $links['testWebhook'];
        self::assertSame(
            'https://management-test.adyen.com/v1/merchants/YOUR_MERCHANT_ACCOUNT/webhooks/S2-31433949437F/test',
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
