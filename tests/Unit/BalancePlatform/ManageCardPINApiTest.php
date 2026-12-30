<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\PinChangeRequest;
use Adyen\Model\BalancePlatform\PinChangeResponse;
use Adyen\Model\BalancePlatform\PublicKeyResponse;
use Adyen\Model\BalancePlatform\RevealPinRequest;
use Adyen\Model\BalancePlatform\RevealPinResponse;
use Adyen\Service\BalancePlatform\ManageCardPINApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class ManageCardPINApiTest extends BaseTest
{
    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $service->changeCardPin(new PinChangeRequest($this->changeCardPinRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/pins/change',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createLiveConfiguration(), $client);

        $service->changeCardPin(new PinChangeRequest($this->changeCardPinRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/pins/change',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $request = (new PinChangeRequest())
            ->setEncryptedKey('mock-encrypted-key')
            ->setEncryptedPinBlock('mock-encrypted-pin-block')
            ->setPaymentInstrumentId('PI_01')
            ->setToken('mock-token');

        $response = $service->changeCardPin($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->changeCardPinRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPinChangeResponse($response);
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $params = $this->changeCardPinRequestData();
        $response = $service->changeCardPin(new PinChangeRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertPinChangeArray($response);
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $response = $service->changeCardPin(new PinChangeRequest($this->changeCardPinRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPinChangeArray($resultArray);
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->changeCardPinWithHttpInfo(
            new PinChangeRequest($this->changeCardPinRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPinChangeResponse($response);
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $promise = $service->changeCardPinAsync(new PinChangeRequest($this->changeCardPinRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPinChangeResponse($response);
    }

    /**
     * @dataProvider successChangeCardPinProvider
     */
    public function testChangeCardPinAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $promise = $service->changeCardPinAsyncWithHttpInfo(
            new PinChangeRequest($this->changeCardPinRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPinChangeResponse($response);
    }

    public function testChangeCardPinOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        try {
            $service->changeCardPin(new PinChangeRequest($this->changeCardPinRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testChangeCardPinAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        try {
            $service->changeCardPinAsync(new PinChangeRequest($this->changeCardPinRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successChangeCardPinProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/pin-change-response-success.json', 200],
        ];
    }

    private function changeCardPinRequestData(): array
    {
        return [
            'encryptedKey' => 'mock-encrypted-key',
            'encryptedPinBlock' => 'mock-encrypted-pin-block',
            'paymentInstrumentId' => 'PI_01',
            'token' => 'mock-token',
        ];
    }

    /**
     * @dataProvider successPublicKeyProvider
     */
    public function testPublicKeySendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $service->publicKey('pinReveal', 'jwk');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/publicKey?purpose=pinReveal&format=jwk',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successPublicKeyProvider
     */
    public function testPublicKeySendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createLiveConfiguration(), $client);

        $service->publicKey('pinReveal', 'jwk');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/publicKey?purpose=pinReveal&format=jwk',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successPublicKeyProvider
     */
    public function testPublicKeySuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $response = $service->publicKey('pinReveal', 'jwk');
        $this->assertPublicKeyResponse($response);
        $this->assertPublicKeyArray($response);
    }

    /**
     * @dataProvider successPublicKeyProvider
     */
    public function testPublicKeySuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $response = $service->publicKey('pinReveal', 'jwk');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertPublicKeyArray($resultArray);
    }

    /**
     * @dataProvider successPublicKeyProvider
     */
    public function testPublicKeySuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->publicKeyWithHttpInfo('pinReveal', 'jwk');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertPublicKeyResponse($response);
    }

    /**
     * @dataProvider successPublicKeyProvider
     */
    public function testPublicKeyAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $promise = $service->publicKeyAsync('pinReveal', 'jwk');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertPublicKeyResponse($response);
    }

    public function testPublicKeyOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        try {
            $service->publicKey('pinReveal', 'jwk');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testPublicKeyAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        try {
            $service->publicKeyAsync('pinReveal', 'jwk')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successPublicKeyProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/public-key-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $service->revealCardPin(new RevealPinRequest($this->revealCardPinRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/pins/reveal',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createLiveConfiguration(), $client);

        $service->revealCardPin(new RevealPinRequest($this->revealCardPinRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/pins/reveal',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $request = (new RevealPinRequest())
            ->setEncryptedKey('mock-encrypted-key')
            ->setPaymentInstrumentId('PI_01');

        $response = $service->revealCardPin($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->revealCardPinRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRevealPinResponse($response);
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $params = $this->revealCardPinRequestData();
        $response = $service->revealCardPin(new RevealPinRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertRevealPinArray($response);
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $response = $service->revealCardPin(new RevealPinRequest($this->revealCardPinRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertRevealPinArray($resultArray);
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->revealCardPinWithHttpInfo(
            new RevealPinRequest($this->revealCardPinRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRevealPinResponse($response);
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $promise = $service->revealCardPinAsync(new RevealPinRequest($this->revealCardPinRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertRevealPinResponse($response);
    }

    /**
     * @dataProvider successRevealCardPinProvider
     */
    public function testRevealCardPinAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        $promise = $service->revealCardPinAsyncWithHttpInfo(
            new RevealPinRequest($this->revealCardPinRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertRevealPinResponse($response);
    }

    public function testRevealCardPinOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        try {
            $service->revealCardPin(new RevealPinRequest($this->revealCardPinRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRevealCardPinAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new ManageCardPINApi($this->createConfiguration(), $client);

        try {
            $service->revealCardPinAsync(new RevealPinRequest($this->revealCardPinRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRevealCardPinProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/reveal-pin-response-success.json', 200],
        ];
    }

    private function revealCardPinRequestData(): array
    {
        return [
            'encryptedKey' => 'mock-encrypted-key',
            'paymentInstrumentId' => 'PI_01',
        ];
    }

    private function assertPinChangeResponse(PinChangeResponse $response): void
    {
        self::assertInstanceOf(PinChangeResponse::class, $response);
        self::assertSame(PinChangeResponse::STATUS_COMPLETED, $response->getStatus());
    }

    private function assertPinChangeArray(array|PinChangeResponse $response): void
    {
        self::assertSame(PinChangeResponse::STATUS_COMPLETED, $response['status']);
    }

    private function assertPublicKeyResponse(PublicKeyResponse $response): void
    {
        self::assertInstanceOf(PublicKeyResponse::class, $response);
        self::assertSame('mock-public-key', $response->getPublicKey());
        self::assertSame('2026-12-31', $response->getPublicKeyExpiryDate());
    }

    private function assertPublicKeyArray(array|PublicKeyResponse $response): void
    {
        self::assertSame('mock-public-key', $response['publicKey']);
        self::assertSame('2026-12-31', $response['publicKeyExpiryDate']);
    }

    private function assertRevealPinResponse(RevealPinResponse $response): void
    {
        self::assertInstanceOf(RevealPinResponse::class, $response);
        self::assertSame('mock-encrypted-pin-block', $response->getEncryptedPinBlock());
        self::assertSame('mock-token', $response->getToken());
    }

    private function assertRevealPinArray(array|RevealPinResponse $response): void
    {
        self::assertSame('mock-encrypted-pin-block', $response['encryptedPinBlock']);
        self::assertSame('mock-token', $response['token']);
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden: Insufficient permissions', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('901', $exception->getError()->getErrorCode());
        self::assertSame('https://docs.adyen.com/errors/forbidden', $exception->getError()->getErrorType());
        self::assertSame('REQUEST_01', $exception->getError()->getRequestId());
    }
}
