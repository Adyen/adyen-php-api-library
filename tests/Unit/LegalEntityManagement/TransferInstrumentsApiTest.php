<?php

namespace Adyen\Tests\Unit\LegalEntityManagement;

use Adyen\Exception\AdyenException;
use Adyen\Model\LegalEntityManagement\AULocalAccountIdentification;
use Adyen\Model\LegalEntityManagement\BankAccountInfo;
use Adyen\Model\LegalEntityManagement\CapabilityProblem;
use Adyen\Model\LegalEntityManagement\CapabilityProblemEntity;
use Adyen\Model\LegalEntityManagement\CapabilityProblemEntityRecursive;
use Adyen\Model\LegalEntityManagement\DocumentReference;
use Adyen\Model\LegalEntityManagement\RemediatingAction;
use Adyen\Model\LegalEntityManagement\SupportingEntityCapability;
use Adyen\Model\LegalEntityManagement\TransferInstrument;
use Adyen\Model\LegalEntityManagement\TransferInstrumentInfo;
use Adyen\Model\LegalEntityManagement\VerificationError;
use Adyen\Model\LegalEntityManagement\VerificationErrorRecursive;
use Adyen\Service\LegalEntityManagement\TransferInstrumentsApi;
use Adyen\Tests\Unit\BaseTest;
use DateTime;
use GuzzleHttp\Promise\PromiseInterface;

class TransferInstrumentsApiTest extends BaseTest
{
    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $service->createTransferInstrument(
            new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/transferInstruments',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->createTransferInstrument(
            new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/transferInstruments',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $accountIdentification = (new AULocalAccountIdentification())
            ->setType(AULocalAccountIdentification::TYPE_AU_LOCAL)
            ->setAccountNumber('123456789')
            ->setBsbCode('123456');

        $bankAccount = (new BankAccountInfo())
            ->setCountryCode('AU')
            ->setAccountIdentification($accountIdentification);

        $request = (new TransferInstrumentInfo())
            ->setLegalEntityId('LE123')
            ->setType(TransferInstrumentInfo::TYPE_BANK_ACCOUNT)
            ->setBankAccount($bankAccount);

        $response = $service->createTransferInstrument($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTransferInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $params = $this->createTransferInstrumentRequestData();
        $response = $service->createTransferInstrument(new TransferInstrumentInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->createTransferInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferInstrumentArray($response);
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->createTransferInstrument(
            new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferInstrumentArray($resultArray);
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->createTransferInstrumentWithHttpInfo(
            new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->createTransferInstrumentAsync(
            new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successCreateTransferInstrumentProvider
     */
    public function testCreateTransferInstrumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->createTransferInstrumentAsyncWithHttpInfo(
            new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferInstrumentResponse($response);
    }

    public function testCreateTransferInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->createTransferInstrument(
                new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCreateTransferInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->createTransferInstrumentAsync(
                new TransferInstrumentInfo($this->createTransferInstrumentRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCreateTransferInstrumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/transfer-instrument-patch.json', 200],
        ];
    }

    private function createTransferInstrumentRequestData(): array
    {
        return [
            'legalEntityId' => 'LE123',
            'type' => 'bankAccount',
            'bankAccount' => [
                'countryCode' => 'AU',
                'accountIdentification' => [
                    'type' => 'auLocal',
                    'accountNumber' => '123456789',
                    'bsbCode' => '123456',
                ],
            ],
        ];
    }

    public function testDeleteTransferInstrumentSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $service->deleteTransferInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/transferInstruments/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteTransferInstrumentSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new TransferInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->deleteTransferInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/transferInstruments/id',
            (string) $request->getUri()
        );
    }

    public function testDeleteTransferInstrumentSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->deleteTransferInstrumentWithHttpInfo('id');

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testDeleteTransferInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->deleteTransferInstrument('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDeleteTransferInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->deleteTransferInstrumentAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    /**
     * @dataProvider successGetTransferInstrumentProvider
     */
    public function testGetTransferInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $service->getTransferInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/transferInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTransferInstrumentProvider
     */
    public function testGetTransferInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->getTransferInstrument('id');

        $request = $container[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/transferInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successGetTransferInstrumentProvider
     */
    public function testGetTransferInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getTransferInstrument('id');
        $this->assertTransferInstrumentResponse($response);
        $this->assertTransferInstrumentArray($response);
    }

    /**
     * @dataProvider successGetTransferInstrumentProvider
     */
    public function testGetTransferInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->getTransferInstrument('id');

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferInstrumentArray($resultArray);
    }

    /**
     * @dataProvider successGetTransferInstrumentProvider
     */
    public function testGetTransferInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->getTransferInstrumentWithHttpInfo('id');

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successGetTransferInstrumentProvider
     */
    public function testGetTransferInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->getTransferInstrumentAsync('id');

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferInstrumentResponse($response);
    }

    public function testGetTransferInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getTransferInstrument('id');
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testGetTransferInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->getTransferInstrumentAsync('id')->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successGetTransferInstrumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/transfer-instrument-patch.json', 200],
        ];
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $service->updateTransferInstrument(
            'id',
            new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-test.adyen.com/lem/v4/transferInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createLiveConfiguration(), $client);

        $service->updateTransferInstrument(
            'id',
            new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame(
            'https://kyc-live.adyen.com/lem/v4/transferInstruments/id',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $accountIdentification = (new AULocalAccountIdentification())
            ->setType(AULocalAccountIdentification::TYPE_AU_LOCAL)
            ->setAccountNumber('123456789')
            ->setBsbCode('123456');

        $bankAccount = (new BankAccountInfo())
            ->setCountryCode('AU')
            ->setAccountIdentification($accountIdentification);

        $request = (new TransferInstrumentInfo())
            ->setLegalEntityId('LE123')
            ->setType(TransferInstrumentInfo::TYPE_BANK_ACCOUNT)
            ->setBankAccount($bankAccount);

        $response = $service->updateTransferInstrument('id', $request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTransferInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus,
            $container
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $params = $this->updateTransferInstrumentRequestData();
        $response = $service->updateTransferInstrument('id', new TransferInstrumentInfo($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($this->updateTransferInstrumentRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        $this->assertTransferInstrumentArray($response);
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $response = $service->updateTransferInstrument(
            'id',
            new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
        );

        $resultArray = $response->toArray();
        self::assertIsArray($resultArray);
        $this->assertTransferInstrumentArray($resultArray);
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->updateTransferInstrumentWithHttpInfo(
            'id',
            new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
        );

        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->updateTransferInstrumentAsync(
            'id',
            new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $response = $promise->wait();
        $this->assertTransferInstrumentResponse($response);
    }

    /**
     * @dataProvider successUpdateTransferInstrumentProvider
     */
    public function testUpdateTransferInstrumentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient(
            $jsonFile,
            $httpStatus
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        $promise = $service->updateTransferInstrumentAsyncWithHttpInfo(
            'id',
            new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$response, $statusCode, $headers] = $promise->wait();
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
        $this->assertTransferInstrumentResponse($response);
    }

    public function testUpdateTransferInstrumentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->updateTransferInstrument(
                'id',
                new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateTransferInstrumentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/LegalEntityManagement/forbidden.json',
            403
        );
        $service = new TransferInstrumentsApi($this->createConfiguration(), $client);

        try {
            $service->updateTransferInstrumentAsync(
                'id',
                new TransferInstrumentInfo($this->updateTransferInstrumentRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateTransferInstrumentProvider(): array
    {
        return [
            ['tests/Resources/LegalEntityManagement/transfer-instrument-patch.json', 200],
        ];
    }

    private function updateTransferInstrumentRequestData(): array
    {
        return [
            'legalEntityId' => 'LE123',
            'type' => 'bankAccount',
            'bankAccount' => [
                'countryCode' => 'AU',
                'accountIdentification' => [
                    'type' => 'auLocal',
                    'accountNumber' => '123456789',
                    'bsbCode' => '123456',
                ],
            ],
        ];
    }

    private function assertTransferInstrumentResponse(TransferInstrument $response): void
    {
        self::assertInstanceOf(TransferInstrument::class, $response);
        $bankAccount = $response->getBankAccount();
        self::assertInstanceOf(BankAccountInfo::class, $bankAccount);
        $accountIdentification = $bankAccount->getAccountIdentification();
        self::assertInstanceOf(AULocalAccountIdentification::class, $accountIdentification);
        self::assertSame('string', $accountIdentification->getAccountNumber());
        self::assertSame('string', $accountIdentification->getBsbCode());
        self::assertSame(AULocalAccountIdentification::TYPE_AU_LOCAL, $accountIdentification->getType());
        self::assertSame('string', $bankAccount->getCountryCode());
        $capabilities = $response->getCapabilities();
        self::assertCount(3, $capabilities);
        $additionalProp1 = $capabilities['additionalProp1'];
        self::assertInstanceOf(SupportingEntityCapability::class, $additionalProp1);
        self::assertSame(true, $additionalProp1->getAllowed());
        self::assertSame('string', $additionalProp1->getId());
        self::assertSame(true, $additionalProp1->getRequested());
        self::assertSame('string', $additionalProp1->getVerificationStatus());
        $additionalProp2 = $capabilities['additionalProp2'];
        self::assertInstanceOf(SupportingEntityCapability::class, $additionalProp2);
        self::assertSame(true, $additionalProp2->getAllowed());
        self::assertSame('string', $additionalProp2->getId());
        self::assertSame(true, $additionalProp2->getRequested());
        self::assertSame('string', $additionalProp2->getVerificationStatus());
        $additionalProp3 = $capabilities['additionalProp3'];
        self::assertInstanceOf(SupportingEntityCapability::class, $additionalProp3);
        self::assertSame(true, $additionalProp3->getAllowed());
        self::assertSame('string', $additionalProp3->getId());
        self::assertSame(true, $additionalProp3->getRequested());
        self::assertSame('string', $additionalProp3->getVerificationStatus());
        $documentDetails = $response->getDocumentDetails();
        self::assertCount(1, $documentDetails);
        $documentDetail = $documentDetails[0];
        self::assertInstanceOf(DocumentReference::class, $documentDetail);
        self::assertSame(true, $documentDetail->getActive());
        self::assertSame('string', $documentDetail->getDescription());
        self::assertSame('string', $documentDetail->getFileName());
        self::assertSame('string', $documentDetail->getId());
        self::assertEquals(new DateTime('2023-04-03T09:46:26.482Z'), $documentDetail->getModificationDate());
        self::assertSame('string', $documentDetail->getType());
        self::assertSame('SE322JV223222F5GVGMLNB83F', $response->getId());
        self::assertSame('string', $response->getLegalEntityId());
        $problems = $response->getProblems();
        self::assertCount(1, $problems);
        $problem = $problems[0];
        self::assertInstanceOf(CapabilityProblem::class, $problem);
        $entity = $problem->getEntity();
        self::assertInstanceOf(CapabilityProblemEntity::class, $entity);
        $documents = $entity->getDocuments();
        self::assertCount(1, $documents);
        self::assertSame('string', $documents[0]);
        self::assertSame('string', $entity->getId());
        $owner = $entity->getOwner();
        self::assertInstanceOf(CapabilityProblemEntityRecursive::class, $owner);
        $documents2 = $owner->getDocuments();
        self::assertCount(1, $documents2);
        self::assertSame('string', $documents2[0]);
        self::assertSame('string', $owner->getId());
        self::assertSame(CapabilityProblemEntityRecursive::TYPE_BANK_ACCOUNT, $owner->getType());
        self::assertSame(CapabilityProblemEntity::TYPE_BANK_ACCOUNT, $entity->getType());
        $verificationErrors = $problem->getVerificationErrors();
        self::assertCount(1, $verificationErrors);
        $verificationError = $verificationErrors[0];
        self::assertInstanceOf(VerificationError::class, $verificationError);
        $capabilities2 = $verificationError->getCapabilities();
        self::assertCount(1, $capabilities2);
        self::assertSame(VerificationError::CAPABILITIES_ACCEPT_EXTERNAL_FUNDING, $capabilities2[0]);
        self::assertSame('string', $verificationError->getCode());
        self::assertSame('string', $verificationError->getMessage());
        $remediatingActions = $verificationError->getRemediatingActions();
        self::assertCount(1, $remediatingActions);
        $remediatingAction = $remediatingActions[0];
        self::assertInstanceOf(RemediatingAction::class, $remediatingAction);
        self::assertSame('string', $remediatingAction->getCode());
        self::assertSame('string', $remediatingAction->getMessage());
        $subErrors = $verificationError->getSubErrors();
        self::assertCount(1, $subErrors);
        $subError = $subErrors[0];
        self::assertInstanceOf(VerificationErrorRecursive::class, $subError);
        $capabilities3 = $subError->getCapabilities();
        self::assertCount(1, $capabilities3);
        self::assertSame(VerificationErrorRecursive::CAPABILITIES_ACCEPT_EXTERNAL_FUNDING, $capabilities3[0]);
        self::assertSame('string', $subError->getCode());
        self::assertSame('string', $subError->getMessage());
        self::assertSame(VerificationErrorRecursive::TYPE_DATA_MISSING, $subError->getType());
        $remediatingActions2 = $subError->getRemediatingActions();
        self::assertCount(1, $remediatingActions2);
        $remediatingAction2 = $remediatingActions2[0];
        self::assertInstanceOf(RemediatingAction::class, $remediatingAction2);
        self::assertSame('string', $remediatingAction2->getCode());
        self::assertSame('string', $remediatingAction2->getMessage());
        self::assertSame(VerificationError::TYPE_DATA_MISSING, $verificationError->getType());
        self::assertSame(TransferInstrument::TYPE_BANK_ACCOUNT, $response->getType());
    }

    private function assertTransferInstrumentArray(array|TransferInstrument $response): void
    {
        $bankAccount = $response['bankAccount'];
        $accountIdentification = $bankAccount['accountIdentification'];
        self::assertSame('string', $accountIdentification['accountNumber']);
        self::assertSame('string', $accountIdentification['bsbCode']);
        self::assertSame(AULocalAccountIdentification::TYPE_AU_LOCAL, $accountIdentification['type']);
        self::assertSame('string', $bankAccount['countryCode']);
        $capabilities = $response['capabilities'];
        self::assertCount(3, $capabilities);
        $additionalProp1 = $capabilities['additionalProp1'];
        self::assertSame(true, $additionalProp1['allowed']);
        self::assertSame('string', $additionalProp1['id']);
        self::assertSame(true, $additionalProp1['requested']);
        self::assertSame('string', $additionalProp1['verificationStatus']);
        $additionalProp2 = $capabilities['additionalProp2'];
        self::assertSame(true, $additionalProp2['allowed']);
        self::assertSame('string', $additionalProp2['id']);
        self::assertSame(true, $additionalProp2['requested']);
        self::assertSame('string', $additionalProp2['verificationStatus']);
        $additionalProp3 = $capabilities['additionalProp3'];
        self::assertSame(true, $additionalProp3['allowed']);
        self::assertSame('string', $additionalProp3['id']);
        self::assertSame(true, $additionalProp3['requested']);
        self::assertSame('string', $additionalProp3['verificationStatus']);
        $documentDetails = $response['documentDetails'];
        self::assertCount(1, $documentDetails);
        $documentDetail = $documentDetails[0];
        self::assertSame(true, $documentDetail['active']);
        self::assertSame('string', $documentDetail['description']);
        self::assertSame('string', $documentDetail['fileName']);
        self::assertSame('string', $documentDetail['id']);
        self::assertSame('string', $documentDetail['type']);
        self::assertSame('SE322JV223222F5GVGMLNB83F', $response['id']);
        self::assertSame('string', $response['legalEntityId']);
        $problems = $response['problems'];
        self::assertCount(1, $problems);
        $problem = $problems[0];
        $entity = $problem['entity'];
        $documents = $entity['documents'];
        self::assertCount(1, $documents);
        self::assertSame('string', $documents[0]);
        self::assertSame('string', $entity['id']);
        $owner = $entity['owner'];
        $documents2 = $owner['documents'];
        self::assertCount(1, $documents2);
        self::assertSame('string', $documents2[0]);
        self::assertSame('string', $owner['id']);
        self::assertSame(CapabilityProblemEntityRecursive::TYPE_BANK_ACCOUNT, $owner['type']);
        self::assertSame(CapabilityProblemEntity::TYPE_BANK_ACCOUNT, $entity['type']);
        $verificationErrors = $problem['verificationErrors'];
        self::assertCount(1, $verificationErrors);
        $verificationError = $verificationErrors[0];
        $capabilities2 = $verificationError['capabilities'];
        self::assertCount(1, $capabilities2);
        self::assertSame(VerificationError::CAPABILITIES_ACCEPT_EXTERNAL_FUNDING, $capabilities2[0]);
        self::assertSame('string', $verificationError['code']);
        self::assertSame('string', $verificationError['message']);
        $remediatingActions = $verificationError['remediatingActions'];
        self::assertCount(1, $remediatingActions);
        $remediatingAction = $remediatingActions[0];
        self::assertSame('string', $remediatingAction['code']);
        self::assertSame('string', $remediatingAction['message']);
        $subErrors = $verificationError['subErrors'];
        self::assertCount(1, $subErrors);
        $subError = $subErrors[0];
        $capabilities3 = $subError['capabilities'];
        self::assertCount(1, $capabilities3);
        self::assertSame(VerificationErrorRecursive::CAPABILITIES_ACCEPT_EXTERNAL_FUNDING, $capabilities3[0]);
        self::assertSame('string', $subError['code']);
        self::assertSame('string', $subError['message']);
        self::assertSame(VerificationErrorRecursive::TYPE_DATA_MISSING, $subError['type']);
        $remediatingActions2 = $subError['remediatingActions'];
        self::assertCount(1, $remediatingActions2);
        $remediatingAction2 = $remediatingActions2[0];
        self::assertSame('string', $remediatingAction2['code']);
        self::assertSame('string', $remediatingAction2['message']);
        self::assertSame(VerificationError::TYPE_DATA_MISSING, $verificationError['type']);
        self::assertSame(TransferInstrument::TYPE_BANK_ACCOUNT, $response['type']);

        if (is_array($response)) {
            self::assertSame('2023-04-03T09:46:26+00:00', $documentDetail['modificationDate']);
        } else {
            self::assertEquals(new DateTime('2023-04-03T09:46:26.482Z'), $documentDetail['modificationDate']);
        }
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
