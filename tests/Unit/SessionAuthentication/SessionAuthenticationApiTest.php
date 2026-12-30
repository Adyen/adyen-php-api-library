<?php

namespace Adyen\Tests\Unit\SessionAuthentication;

use Adyen\Exception\AdyenException;
use Adyen\Model\SessionAuthentication\AccountHolderResource;
use Adyen\Model\SessionAuthentication\AuthenticationSessionRequest;
use Adyen\Model\SessionAuthentication\AuthenticationSessionResponse;
use Adyen\Model\SessionAuthentication\LegalEntityResource;
use Adyen\Model\SessionAuthentication\PaymentInstrumentResource;
use Adyen\Model\SessionAuthentication\Policy;
use Adyen\Model\SessionAuthentication\ProductType;
use Adyen\Model\SessionAuthentication\Resource;
use Adyen\Model\SessionAuthentication\ResourceType;
use Adyen\Service\SessionAuthentication\SessionAuthenticationApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class SessionAuthenticationApiTest extends BaseTest
{
    private const SESSION_ID = 'e5ed5d5a-c4d0-4ac9-9bd2-af1a4f3d3a3c';
    private const SESSION_TOKEN = 'eyJraWQiOiJhdXRoZS1zZXNzaW9uLXRva2VuIiwiYWxnIjoiUlMyNTYifQ'
        . '.eyJzdWIiOiJMRTMyMjdDMjIzMjIyRDVENkYzNTdIUFZOIn0.signature';

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $service->createAuthenticationSession(new AuthenticationSessionRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://test.adyen.com/authe/api/v1/sessions', (string) $request->getUri());
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createLiveConfiguration(), $client);

        $service->createAuthenticationSession(new AuthenticationSessionRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://authe-live.adyen.com/authe/api/v1/sessions', (string) $request->getUri());
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $request = (new AuthenticationSessionRequest())
            ->setAllowOrigin('https://www.your-website.com')
            ->setProduct(ProductType::ONBOARDING)
            ->setPolicy(
                (new Policy())
                    ->setResources([(new LegalEntityResource())->setLegalEntityId('LE00000000000000000000001')])
                    ->setRoles(['createTransferInstrumentComponent'])
            );

        $response = $service->createAuthenticationSession($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createAuthenticationSessionRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertInstanceOf(AuthenticationSessionResponse::class, $response);
        self::assertSame(self::SESSION_ID, $response->getId());
        self::assertSame(self::SESSION_TOKEN, $response->getToken());
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);
        $params = $this->createAuthenticationSessionRequestData();

        $response = $service->createAuthenticationSession(new AuthenticationSessionRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertSame(self::SESSION_ID, $response['id']);
        self::assertSame(self::SESSION_TOKEN, $response['token']);
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $resultArray = $service->createAuthenticationSession(
            new AuthenticationSessionRequest($this->createAuthenticationSessionRequestData())
        )->toArray();

        self::assertIsArray($resultArray);
        self::assertSame(self::SESSION_ID, $resultArray['id']);
        self::assertSame(self::SESSION_TOKEN, $resultArray['token']);
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createAuthenticationSessionWithHttpInfo(
            new AuthenticationSessionRequest($this->createAuthenticationSessionRequestData())
        );

        self::assertInstanceOf(AuthenticationSessionResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        self::assertSame(self::SESSION_ID, $response->getId());
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $promise = $service->createAuthenticationSessionAsync(
            new AuthenticationSessionRequest($this->createAuthenticationSessionRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        self::assertInstanceOf(AuthenticationSessionResponse::class, $response);
        self::assertSame(self::SESSION_TOKEN, $response->getToken());
    }

    /**
     * @dataProvider successCreateAuthenticationSessionProvider
     */
    public function testCreateAuthenticationSessionAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $promise = $service->createAuthenticationSessionAsyncWithHttpInfo(
            new AuthenticationSessionRequest($this->createAuthenticationSessionRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertInstanceOf(AuthenticationSessionResponse::class, $response);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testCreateAuthenticationSessionOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/SessionAuthentication/create-session-401-error.json',
            401
        );
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        try {
            $service->createAuthenticationSession(
                new AuthenticationSessionRequest($this->createAuthenticationSessionRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    public function testCreateAuthenticationSessionAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/SessionAuthentication/create-session-401-error.json',
            401
        );
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        try {
            $service->createAuthenticationSessionAsync(
                new AuthenticationSessionRequest($this->createAuthenticationSessionRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertUnauthorizedException($exception);
        }
    }

    public function testCreateAuthenticationSessionOnValidationErrorThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/SessionAuthentication/create-session-422-error.json',
            422
        );
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        try {
            $service->createAuthenticationSession(
                (new AuthenticationSessionRequest())->setProduct(ProductType::ONBOARDING)
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            self::assertSame(422, $exception->getStatusCode());
            self::assertStringContainsString(
                'It is mandatory to specify a legalEntityId',
                $exception->getMessage()
            );
            self::assertNotNull($exception->getError());
            self::assertSame('30_112', $exception->getError()->getErrorCode());
            self::assertSame('https://docs.adyen.com/errors/validation', $exception->getError()->getErrorType());
        }
    }

    /**
     * Each resource subclass must serialize its discriminator so the API knows the resource type.
     *
     * @dataProvider policyResourceProvider
     */
    public function testCreateAuthenticationSessionSendsPolicyResourceType(
        string $product,
        Resource $resource,
        array $expectedResource
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/SessionAuthentication/create-session-response.json',
            200,
            $container
        );
        $service = new SessionAuthenticationApi($this->createConfiguration(), $client);

        $service->createAuthenticationSession(
            (new AuthenticationSessionRequest())
                ->setAllowOrigin('https://www.your-website.com')
                ->setProduct($product)
                ->setPolicy((new Policy())->setResources([$resource])->setRoles(['someRole']))
        );

        self::assertJsonStringEqualsJsonString(
            json_encode([
                'allowOrigin' => 'https://www.your-website.com',
                'product' => $product,
                'policy' => [
                    'resources' => [$expectedResource],
                    'roles' => ['someRole'],
                ],
            ], JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public static function successCreateAuthenticationSessionProvider(): array
    {
        return [
            ['tests/Resources/SessionAuthentication/create-session-response.json', 200],
        ];
    }

    public static function policyResourceProvider(): array
    {
        return [
            'legal entity' => [
                ProductType::ONBOARDING,
                (new LegalEntityResource())->setLegalEntityId('LE00000000000000000000001'),
                ['type' => ResourceType::LEGAL_ENTITY, 'legalEntityId' => 'LE00000000000000000000001'],
            ],
            'account holder' => [
                ProductType::PLATFORM,
                (new AccountHolderResource())->setAccountHolderId('AH00000000000000000000001'),
                ['type' => ResourceType::ACCOUNT_HOLDER, 'accountHolderId' => 'AH00000000000000000000001'],
            ],
            'payment instrument' => [
                ProductType::BANK,
                (new PaymentInstrumentResource())->setPaymentInstrumentId('PI00000000000000000000001'),
                ['type' => ResourceType::PAYMENT_INSTRUMENT, 'paymentInstrumentId' => 'PI00000000000000000000001'],
            ],
        ];
    }

    private function createAuthenticationSessionRequestData(): array
    {
        return [
            'allowOrigin' => 'https://www.your-website.com',
            'product' => 'onboarding',
            'policy' => [
                'resources' => [
                    [
                        'type' => 'legalEntity',
                        'legalEntityId' => 'LE00000000000000000000001',
                    ],
                ],
                'roles' => ['createTransferInstrumentComponent'],
            ],
        ];
    }

    private function assertUnauthorizedException(AdyenException $exception): void
    {
        self::assertSame(401, $exception->getStatusCode());
        self::assertSame('HTTP Status Response - Unauthorized', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('00_401', $exception->getError()->getErrorCode());
        self::assertSame('security', $exception->getError()->getErrorType());
    }
}
