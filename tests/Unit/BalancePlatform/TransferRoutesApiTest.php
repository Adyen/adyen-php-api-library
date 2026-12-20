<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\Counterparty;
use Adyen\Model\BalancePlatform\IbanAccountIdentificationRequirement;
use Adyen\Model\BalancePlatform\TransferRoute;
use Adyen\Model\BalancePlatform\TransferRouteRequest;
use Adyen\Model\BalancePlatform\TransferRouteResponse;
use Adyen\Service\BalancePlatform\TransferRoutesApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class TransferRoutesApiTest extends BaseTest
{
    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        $service->calculateTransferRoutes(new TransferRouteRequest($this->calculateTransferRoutesRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/transferRoutes/calculate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferRoutesApi($this->createLiveConfiguration(), $client);

        $service->calculateTransferRoutes(new TransferRouteRequest($this->calculateTransferRoutesRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/transferRoutes/calculate',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        $counterparty = (new Counterparty())
            ->setTransferInstrumentId('TI_01');

        $request = (new TransferRouteRequest())
            ->setBalanceAccountId('BA_01')
            ->setBalancePlatform('BP_01')
            ->setCategory(TransferRouteRequest::CATEGORY_BANK)
            ->setCounterparty($counterparty)
            ->setCountry('NL')
            ->setCurrency('EUR')
            ->setPriorities([TransferRouteRequest::PRIORITIES_REGULAR, TransferRouteRequest::PRIORITIES_INSTANT]);

        $response = $service->calculateTransferRoutes($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->calculateTransferRoutesRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferRouteResponse($response);
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        $params = $this->calculateTransferRoutesRequestData();
        $response = $service->calculateTransferRoutes(new TransferRouteRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferRouteArray($response);
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        $response = $service->calculateTransferRoutes(
            new TransferRouteRequest($this->calculateTransferRoutesRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferRouteArray($resultArray);
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->calculateTransferRoutesWithHttpInfo(
            new TransferRouteRequest($this->calculateTransferRoutesRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferRouteResponse($response);
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        $promise = $service->calculateTransferRoutesAsync(
            new TransferRouteRequest($this->calculateTransferRoutesRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferRouteResponse($response);
    }

    /**
     * @dataProvider successCalculateTransferRoutesProvider
     */
    public function testCalculateTransferRoutesAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        $promise = $service->calculateTransferRoutesAsyncWithHttpInfo(
            new TransferRouteRequest($this->calculateTransferRoutesRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferRouteResponse($response);
    }

    public function testCalculateTransferRoutesOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        try {
            $service->calculateTransferRoutes(new TransferRouteRequest($this->calculateTransferRoutesRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCalculateTransferRoutesAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new TransferRoutesApi($this->createConfiguration(), $client);

        try {
            $service->calculateTransferRoutesAsync(
                new TransferRouteRequest($this->calculateTransferRoutesRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCalculateTransferRoutesProvider(): array
    {
        return [
            ['tests/Resources/BalancePlatform/transfer-route-response-success.json', 200],
        ];
    }

    private function calculateTransferRoutesRequestData(): array
    {
        return [
            'balanceAccountId' => 'BA_01',
            'balancePlatform' => 'BP_01',
            'category' => 'bank',
            'counterparty' => [
                'transferInstrumentId' => 'TI_01',
            ],
            'country' => 'NL',
            'currency' => 'EUR',
            'priorities' => [
                'regular',
                'instant',
            ],
        ];
    }

    private function assertTransferRouteResponse(TransferRouteResponse $response): void
    {
        self::assertInstanceOf(TransferRouteResponse::class, $response);
        $transferRoutes = $response->getTransferRoutes();
        self::assertCount(2, $transferRoutes);
        $transferRoute = $transferRoutes[0];
        self::assertInstanceOf(TransferRoute::class, $transferRoute);
        self::assertSame(TransferRoute::CATEGORY_BANK, $transferRoute->getCategory());
        self::assertSame('NL', $transferRoute->getCountry());
        self::assertSame('EUR', $transferRoute->getCurrency());
        self::assertSame(TransferRoute::PRIORITY_REGULAR, $transferRoute->getPriority());
        $requirements = $transferRoute->getRequirements();
        self::assertCount(0, $requirements);
        $instantRoute = $transferRoutes[1];
        self::assertInstanceOf(TransferRoute::class, $instantRoute);
        self::assertSame(TransferRoute::CATEGORY_BANK, $instantRoute->getCategory());
        self::assertSame('NL', $instantRoute->getCountry());
        self::assertSame('EUR', $instantRoute->getCurrency());
        self::assertSame(TransferRoute::PRIORITY_INSTANT, $instantRoute->getPriority());
        $requirements = $instantRoute->getRequirements();
        self::assertCount(1, $requirements);
        $requirement = $requirements[0];
        self::assertInstanceOf(IbanAccountIdentificationRequirement::class, $requirement);
        self::assertSame(
            IbanAccountIdentificationRequirement::TYPE_IBAN_ACCOUNT_IDENTIFICATION_REQUIREMENT,
            $requirement->getType()
        );
        self::assertSame('An IBAN with a supported prefix is required', $requirement->getDescription());
        self::assertSame(['NL', 'BE'], $requirement->getIbanPrefixes());
    }

    private function assertTransferRouteArray(array|TransferRouteResponse $response): void
    {
        $transferRoutes = $response['transferRoutes'];
        self::assertCount(2, $transferRoutes);
        $transferRoute = $transferRoutes[0];
        self::assertSame(TransferRoute::CATEGORY_BANK, $transferRoute['category']);
        self::assertSame('NL', $transferRoute['country']);
        self::assertSame('EUR', $transferRoute['currency']);
        self::assertSame(TransferRoute::PRIORITY_REGULAR, $transferRoute['priority']);
        $requirements = $transferRoute['requirements'];
        self::assertCount(0, $requirements);
        $instantRoute = $transferRoutes[1];
        self::assertSame(TransferRoute::CATEGORY_BANK, $instantRoute['category']);
        self::assertSame('NL', $instantRoute['country']);
        self::assertSame('EUR', $instantRoute['currency']);
        self::assertSame(TransferRoute::PRIORITY_INSTANT, $instantRoute['priority']);
        $requirements = $instantRoute['requirements'];
        self::assertCount(1, $requirements);
        $requirement = $requirements[0];
        self::assertSame(
            IbanAccountIdentificationRequirement::TYPE_IBAN_ACCOUNT_IDENTIFICATION_REQUIREMENT,
            $requirement['type']
        );
        self::assertSame('An IBAN with a supported prefix is required', $requirement['description']);
        self::assertSame(['NL', 'BE'], $requirement['ibanPrefixes']);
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
