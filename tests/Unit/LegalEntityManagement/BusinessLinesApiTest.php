<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\BusinessLine;
use Adyen\Model\LegalEntityManagement\BusinessLineInfo;
use Adyen\Model\LegalEntityManagement\BusinessLineInfoUpdate;
use Adyen\Model\LegalEntityManagement\WebData;
use Adyen\Service\LegalEntityManagement\BusinessLinesApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class BusinessLinesApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $service->createBusinessLine(new BusinessLineInfo($this->createBusinessLineRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/businessLines',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createLiveConfiguration(), $client);

        $service->createBusinessLine(new BusinessLineInfo($this->createBusinessLineRequestData()));

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/businessLines',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $request = (new BusinessLineInfo())
            ->setLegalEntityId('LE00000000000000000000001')
            ->setService(BusinessLineInfo::SERVICE_PAYMENT_PROCESSING)
            ->setIndustryCode('5399');

        $response = $service->createBusinessLine($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createBusinessLineRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $params = $this->createBusinessLineRequestData();
        $response = $service->createBusinessLine(new BusinessLineInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createBusinessLineRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBusinessLineArray($response);
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $response = $service->createBusinessLine(new BusinessLineInfo($this->createBusinessLineRequestData()));

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBusinessLineArray($resultArray);
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createBusinessLineWithHttpInfo(
            new BusinessLineInfo($this->createBusinessLineRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $promise = $service->createBusinessLineAsync(new BusinessLineInfo($this->createBusinessLineRequestData()));

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successCreateBusinessLineProvider
     */
    public function testCreateBusinessLineAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $promise = $service->createBusinessLineAsyncWithHttpInfo(
            new BusinessLineInfo($this->createBusinessLineRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBusinessLineResponse($response);
    }

    public function testCreateBusinessLineOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->createBusinessLine(new BusinessLineInfo($this->createBusinessLineRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateBusinessLineAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->createBusinessLineAsync(new BusinessLineInfo($this->createBusinessLineRequestData()))->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateBusinessLineProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/business-line-success.json', 200],
        ];
    }

    private function createBusinessLineRequestData(): array
    {
        return [
            'legalEntityId' => 'LE00000000000000000000001',
            'service' => 'paymentProcessing',
            'industryCode' => '5399',
        ];
    }

    public function testDeleteBusinessLineSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $service->deleteBusinessLine('id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/businessLines/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteBusinessLineSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BusinessLinesApi($this->createLiveConfiguration(), $client);

        $service->deleteBusinessLine('id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/businessLines/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteBusinessLineSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteBusinessLineWithHttpInfo('id');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteBusinessLineOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->deleteBusinessLine('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteBusinessLineAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->deleteBusinessLineAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetBusinessLineProvider
     */
    public function testGetBusinessLineSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $service->getBusinessLine('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/businessLines/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBusinessLineProvider
     */
    public function testGetBusinessLineSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createLiveConfiguration(), $client);

        $service->getBusinessLine('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/businessLines/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetBusinessLineProvider
     */
    public function testGetBusinessLineSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $response = $service->getBusinessLine('id');
        $this->assertBusinessLineResponse($response);
        $this->assertBusinessLineArray($response);
    }

    /**
     * @dataProvider successGetBusinessLineProvider
     */
    public function testGetBusinessLineSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $response = $service->getBusinessLine('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBusinessLineArray($resultArray);
    }

    /**
     * @dataProvider successGetBusinessLineProvider
     */
    public function testGetBusinessLineSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getBusinessLineWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successGetBusinessLineProvider
     */
    public function testGetBusinessLineAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $promise = $service->getBusinessLineAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBusinessLineResponse($response);
    }

    public function testGetBusinessLineOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->getBusinessLine('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetBusinessLineAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->getBusinessLineAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetBusinessLineProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/business-line-success.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $service->updateBusinessLine('id', new BusinessLineInfoUpdate($this->updateBusinessLineRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/businessLines/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createLiveConfiguration(), $client);

        $service->updateBusinessLine('id', new BusinessLineInfoUpdate($this->updateBusinessLineRequestData()));

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/businessLines/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $webDataItem = (new WebData())
            ->setWebAddress('https://merchant.example.com');

        $request = (new BusinessLineInfoUpdate())
            ->setIndustryCode('5399')
            ->setSalesChannels(['eCommerce'])
            ->setWebData([$webDataItem]);

        $response = $service->updateBusinessLine('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateBusinessLineRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $params = $this->updateBusinessLineRequestData();
        $response = $service->updateBusinessLine('id', new BusinessLineInfoUpdate($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateBusinessLineRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertBusinessLineArray($response);
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $response = $service->updateBusinessLine(
            'id',
            new BusinessLineInfoUpdate($this->updateBusinessLineRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertBusinessLineArray($resultArray);
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateBusinessLineWithHttpInfo(
            'id',
            new BusinessLineInfoUpdate($this->updateBusinessLineRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $promise = $service->updateBusinessLineAsync(
            'id',
            new BusinessLineInfoUpdate($this->updateBusinessLineRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertBusinessLineResponse($response);
    }

    /**
     * @dataProvider successUpdateBusinessLineProvider
     */
    public function testUpdateBusinessLineAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        $promise = $service->updateBusinessLineAsyncWithHttpInfo(
            'id',
            new BusinessLineInfoUpdate($this->updateBusinessLineRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertBusinessLineResponse($response);
    }

    public function testUpdateBusinessLineOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->updateBusinessLine('id', new BusinessLineInfoUpdate($this->updateBusinessLineRequestData()));
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateBusinessLineAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new BusinessLinesApi($this->createConfiguration(), $client);

        try {
            $service->updateBusinessLineAsync(
                'id',
                new BusinessLineInfoUpdate($this->updateBusinessLineRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateBusinessLineProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/business-line-success.json', 200],
        ];
    }

    private function updateBusinessLineRequestData(): array
    {
        return [
            'industryCode' => '5399',
            'salesChannels' => [
                'eCommerce',
            ],
            'webData' => [
                [
                    'webAddress' => 'https://merchant.example.com',
                ],
            ],
        ];
    }

    private function assertBusinessLineResponse(BusinessLine $response): void
    {
        self::assertInstanceOf(BusinessLine::class, $response);
        self::assertSame('SE322JV223222F5GVGMLNB83F', $response->getId());
        self::assertSame('LE00000000000000000000001', $response->getLegalEntityId());
        self::assertSame(BusinessLine::SERVICE_PAYMENT_PROCESSING, $response->getService());
        self::assertSame('5399', $response->getIndustryCode());
        $salesChannels = $response->getSalesChannels();
        self::assertCount(1, $salesChannels);
        self::assertSame('eCommerce', $salesChannels[0]);
    }

    private function assertBusinessLineArray(array|BusinessLine $response): void
    {
        self::assertSame('SE322JV223222F5GVGMLNB83F', $response['id']);
        self::assertSame('LE00000000000000000000001', $response['legalEntityId']);
        self::assertSame(BusinessLine::SERVICE_PAYMENT_PROCESSING, $response['service']);
        self::assertSame('5399', $response['industryCode']);
        $salesChannels = $response['salesChannels'];
        self::assertCount(1, $salesChannels);
        self::assertSame('eCommerce', $salesChannels[0]);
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
