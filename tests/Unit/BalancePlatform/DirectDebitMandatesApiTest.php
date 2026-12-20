<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Href;
use Adyen\Model\BalancePlatform\Link;
use Adyen\Model\BalancePlatform\ListMandatesResponse;
use Adyen\Model\BalancePlatform\Mandate;
use Adyen\Model\BalancePlatform\MandateStatus;
use Adyen\Model\BalancePlatform\MandateType;
use Adyen\Model\BalancePlatform\MandateUpdate;
use Adyen\Service\BalancePlatform\DirectDebitMandatesApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class DirectDebitMandatesApiTest extends BaseTest
{
    public function testCancelMandateSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $service->cancelMandate('mandateId');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/mandates/mandateId/cancel',
            (string) $request->getUri()
        );
    }

    public function testCancelMandateSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createLiveConfiguration(), $client);

        $service->cancelMandate('mandateId');

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/mandates/mandateId/cancel',
            (string) $request->getUri()
        );
    }

    public function testCancelMandateSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->cancelMandateWithHttpInfo('mandateId');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testCancelMandateOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->cancelMandate('mandateId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCancelMandateAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->cancelMandateAsync('mandateId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetListOfMandatesProvider
     */
    public function testGetListOfMandatesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $service->getListOfMandates('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2'
                . '/mandates'
                . '?balanceAccountId=balanceAccountId'
                . '&paymentInstrumentId=paymentInstrumentId'
                . '&cursor=CURSOR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetListOfMandatesProvider
     */
    public function testGetListOfMandatesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createLiveConfiguration(), $client);

        $service->getListOfMandates('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2'
                . '/mandates'
                . '?balanceAccountId=balanceAccountId'
                . '&paymentInstrumentId=paymentInstrumentId'
                . '&cursor=CURSOR_01',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetListOfMandatesProvider
     */
    public function testGetListOfMandatesSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $response = $service->getListOfMandates('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01');
        $this->assertListMandatesResponse($response);
        $this->assertListMandatesArray($response);
    }

    /**
     * @dataProvider successGetListOfMandatesProvider
     */
    public function testGetListOfMandatesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $response = $service->getListOfMandates('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertListMandatesArray($resultArray);
    }

    /**
     * @dataProvider successGetListOfMandatesProvider
     */
    public function testGetListOfMandatesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getListOfMandatesWithHttpInfo(
            'balanceAccountId',
            'paymentInstrumentId',
            'CURSOR_01'
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertListMandatesResponse($response);
    }

    /**
     * @dataProvider successGetListOfMandatesProvider
     */
    public function testGetListOfMandatesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $promise = $service->getListOfMandatesAsync('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertListMandatesResponse($response);
    }

    public function testGetListOfMandatesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->getListOfMandates('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetListOfMandatesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->getListOfMandatesAsync('balanceAccountId', 'paymentInstrumentId', 'CURSOR_01')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetListOfMandatesProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/list-mandates-response-success.json', 200],
        ];
    }

    /**
     * @dataProvider successGetMandateByIdProvider
     */
    public function testGetMandateByIdSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $service->getMandateById('mandateId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/mandates/mandateId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetMandateByIdProvider
     */
    public function testGetMandateByIdSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createLiveConfiguration(), $client);

        $service->getMandateById('mandateId');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/mandates/mandateId',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetMandateByIdProvider
     */
    public function testGetMandateByIdSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $response = $service->getMandateById('mandateId');
        $this->assertMandateResponse($response);
        $this->assertMandateArray($response);
    }

    /**
     * @dataProvider successGetMandateByIdProvider
     */
    public function testGetMandateByIdSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $response = $service->getMandateById('mandateId');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertMandateArray($resultArray);
    }

    /**
     * @dataProvider successGetMandateByIdProvider
     */
    public function testGetMandateByIdSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getMandateByIdWithHttpInfo('mandateId');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertMandateResponse($response);
    }

    /**
     * @dataProvider successGetMandateByIdProvider
     */
    public function testGetMandateByIdAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $promise = $service->getMandateByIdAsync('mandateId');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertMandateResponse($response);
    }

    public function testGetMandateByIdOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->getMandateById('mandateId');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetMandateByIdAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->getMandateByIdAsync('mandateId')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetMandateByIdProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/mandate-success.json', 200],
        ];
    }

    public function testUpdateMandateSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $service->updateMandate('mandateId', new MandateUpdate($this->updateMandateRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/mandates/mandateId',
            (string) $request->getUri()
        );
    }

    public function testUpdateMandateSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createLiveConfiguration(), $client);

        $service->updateMandate('mandateId', new MandateUpdate($this->updateMandateRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/mandates/mandateId',
            (string) $request->getUri()
        );
    }

    public function testUpdateMandateSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $request = (new MandateUpdate())
            ->setPaymentInstrumentId('PI_UPDATED_01');

        $service->updateMandate('mandateId', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateMandateRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testUpdateMandateSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        $params = $this->updateMandateRequestData();
        $service->updateMandate('mandateId', new MandateUpdate($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testUpdateMandateSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateMandateWithHttpInfo(
            'mandateId',
            new MandateUpdate($this->updateMandateRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testUpdateMandateOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->updateMandate('mandateId', new MandateUpdate($this->updateMandateRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateMandateAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);

        try {
            $service->updateMandateAsync('mandateId', new MandateUpdate($this->updateMandateRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider nullableMandateUpdateProvider
     */
    public function testUpdateMandateDistinguishesNullFromOmitted(
        bool $fromArray,
        bool $explicitNull
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient(null, 204, $container);
        $service = new DirectDebitMandatesApi($this->createConfiguration(), $client);
        $request = $fromArray
            ? new MandateUpdate($explicitNull ? ['paymentInstrumentId' => null] : [])
            : new MandateUpdate();
        if (!$fromArray && $explicitNull) {
            $request->setPaymentInstrumentId(null);
        }

        $service->updateMandate('mandateId', $request);

        self::assertJsonStringEqualsJsonString(
            $explicitNull ? '{"paymentInstrumentId":null}' : '{}',
            (string) $container[0]['request']->getBody()
        );
    }

    public static function nullableMandateUpdateProvider(): array
    {
        return [
            'setter null' => [false, true],
            'setter omitted' => [false, false],
            'array null' => [true, true],
            'array omitted' => [true, false],
        ];
    }

    private function updateMandateRequestData(): array
    {
        return [
            'paymentInstrumentId' => 'PI_UPDATED_01',
        ];
    }

    private function assertListMandatesResponse(ListMandatesResponse $response): void
    {
        self::assertInstanceOf(ListMandatesResponse::class, $response);
        $link = $response->getLink();
        self::assertInstanceOf(Link::class, $link);
        $next = $link->getNext();
        self::assertInstanceOf(Href::class, $next);
        self::assertSame('https://example.test/next', $next->getHref());
        $previous = $link->getPrevious();
        self::assertInstanceOf(Href::class, $previous);
        self::assertSame('https://example.test/previous', $previous->getHref());
        $mandates = $response->getMandates();
        self::assertCount(1, $mandates);
        $mandate = $mandates[0];
        self::assertInstanceOf(Mandate::class, $mandate);
        self::assertSame('BA_01', $mandate->getBalanceAccountId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $mandate->getCreatedAt());
        self::assertSame('MANDATE_01', $mandate->getId());
        self::assertSame('PI_01', $mandate->getPaymentInstrumentId());
        self::assertSame(MandateStatus::APPROVED, $mandate->getStatus());
        self::assertSame(MandateType::BACS, $mandate->getType());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $mandate->getUpdatedAt());
    }

    private function assertListMandatesArray(array|ListMandatesResponse $response): void
    {
        $link = $response['link'];
        $next = $link['next'];
        self::assertSame('https://example.test/next', $next['href']);
        $previous = $link['previous'];
        self::assertSame('https://example.test/previous', $previous['href']);
        $mandates = $response['mandates'];
        self::assertCount(1, $mandates);
        $mandate = $mandates[0];
        self::assertSame('BA_01', $mandate['balanceAccountId']);
        self::assertSame('MANDATE_01', $mandate['id']);
        self::assertSame('PI_01', $mandate['paymentInstrumentId']);
        self::assertSame(MandateStatus::APPROVED, $mandate['status']);
        self::assertSame(MandateType::BACS, $mandate['type']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $mandate['createdAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $mandate['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $mandate['createdAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $mandate['updatedAt']);
        }
    }

    private function assertMandateResponse(Mandate $response): void
    {
        self::assertInstanceOf(Mandate::class, $response);
        self::assertSame('BA_01', $response->getBalanceAccountId());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getCreatedAt());
        self::assertSame('MANDATE_01', $response->getId());
        self::assertSame('PI_01', $response->getPaymentInstrumentId());
        self::assertSame(MandateStatus::APPROVED, $response->getStatus());
        self::assertSame(MandateType::BACS, $response->getType());
        self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response->getUpdatedAt());
    }

    private function assertMandateArray(array|Mandate $response): void
    {
        self::assertSame('BA_01', $response['balanceAccountId']);
        self::assertSame('MANDATE_01', $response['id']);
        self::assertSame('PI_01', $response['paymentInstrumentId']);
        self::assertSame(MandateStatus::APPROVED, $response['status']);
        self::assertSame(MandateType::BACS, $response['type']);

        if (is_array($response)) {
            self::assertSame('2026-01-24T14:59:11+01:00', $response['createdAt']);
            self::assertSame('2026-01-24T14:59:11+01:00', $response['updatedAt']);
        } else {
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['createdAt']);
            self::assertEquals(new DateTime('2026-01-24T14:59:11+01:00'), $response['updatedAt']);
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
