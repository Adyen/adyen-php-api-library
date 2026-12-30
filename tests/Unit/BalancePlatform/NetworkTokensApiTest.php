<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\GetNetworkTokenResponse;
use Adyen\Model\BalancePlatform\NetworkToken;
use Adyen\Model\BalancePlatform\UpdateNetworkTokenRequest;
use Adyen\Service\BalancePlatform\NetworkTokensApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class NetworkTokensApiTest extends BaseTest
{
    /**
     * @dataProvider successGetNetworkTokenProvider
     */
    public function testGetNetworkTokenSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $service->getNetworkToken('networkTokenId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/networkTokens/networkTokenId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetNetworkTokenProvider
     */
    public function testGetNetworkTokenSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new NetworkTokensApi($this->createLiveConfiguration(), $client);

        $service->getNetworkToken('networkTokenId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/networkTokens/networkTokenId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetNetworkTokenProvider
     */
    public function testGetNetworkTokenSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $response = $service->getNetworkToken('networkTokenId');
        $this->assertGetNetworkTokenResponse($response);
        $this->assertGetNetworkTokenArray($response);
    }

    /**
     * @dataProvider successGetNetworkTokenProvider
     */
    public function testGetNetworkTokenSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $response = $service->getNetworkToken('networkTokenId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertGetNetworkTokenArray($resultArray);
    }

    /**
     * @dataProvider successGetNetworkTokenProvider
     */
    public function testGetNetworkTokenSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getNetworkTokenWithHttpInfo('networkTokenId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertGetNetworkTokenResponse($response);
    }

    /**
     * @dataProvider successGetNetworkTokenProvider
     */
    public function testGetNetworkTokenAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $promise = $service->getNetworkTokenAsync('networkTokenId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertGetNetworkTokenResponse($response);
    }

    public function testGetNetworkTokenOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        try {
            $service->getNetworkToken('networkTokenId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetNetworkTokenAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        try {
            $service->getNetworkTokenAsync('networkTokenId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetNetworkTokenProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/get-network-token-response-success.json', 200],
        ];
    }

    public function testUpdateNetworkTokenSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $service->updateNetworkToken(
            'networkTokenId',
            new UpdateNetworkTokenRequest($this->updateNetworkTokenRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/networkTokens/networkTokenId',
            (string) $request->getUri()
        );
    }

    public function testUpdateNetworkTokenSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new NetworkTokensApi($this->createLiveConfiguration(), $client);

        $service->updateNetworkToken(
            'networkTokenId',
            new UpdateNetworkTokenRequest($this->updateNetworkTokenRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/networkTokens/networkTokenId',
            (string) $request->getUri()
        );
    }

    public function testUpdateNetworkTokenSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $request = (new UpdateNetworkTokenRequest())
            ->setStatus(UpdateNetworkTokenRequest::STATUS_ACTIVE);

        $service->updateNetworkToken('networkTokenId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateNetworkTokenRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testUpdateNetworkTokenSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        $params = $this->updateNetworkTokenRequestData();
        $service->updateNetworkToken('networkTokenId', new UpdateNetworkTokenRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testUpdateNetworkTokenSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateNetworkTokenWithHttpInfo(
            'networkTokenId',
            new UpdateNetworkTokenRequest($this->updateNetworkTokenRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUpdateNetworkTokenOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        try {
            $service->updateNetworkToken(
                'networkTokenId',
                new UpdateNetworkTokenRequest($this->updateNetworkTokenRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateNetworkTokenAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new NetworkTokensApi($this->createConfiguration(), $client);

        try {
            $service->updateNetworkTokenAsync(
                'networkTokenId',
                new UpdateNetworkTokenRequest($this->updateNetworkTokenRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function updateNetworkTokenRequestData(): array
    {
        return [
            'status' => 'active',
        ];
    }

    private function assertGetNetworkTokenResponse(GetNetworkTokenResponse $response): void
    {
        self::assertInstanceOf(GetNetworkTokenResponse::class, $response);
        $token = $response->getToken();
        self::assertInstanceOf(NetworkToken::class, $token);
        self::assertSame('visa', $token->getBrandVariant());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $token->getCreationDate());
        self::assertSame('NT_01', $token->getId());
        self::assertSame('PI_01', $token->getPaymentInstrumentId());
        self::assertSame(NetworkToken::STATUS_ACTIVE, $token->getStatus());
        self::assertSame('1234', $token->getTokenLastFour());
        self::assertSame('networkToken', $token->getType());
    }

    private function assertGetNetworkTokenArray(array|GetNetworkTokenResponse $response): void
    {
        $token = $response['token'];
        self::assertSame('visa', $token['brandVariant']);
        self::assertSame('NT_01', $token['id']);
        self::assertSame('PI_01', $token['paymentInstrumentId']);
        self::assertSame(NetworkToken::STATUS_ACTIVE, $token['status']);
        self::assertSame('1234', $token['tokenLastFour']);
        self::assertSame('networkToken', $token['type']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $token['creationDate']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $token['creationDate']);
        }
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
