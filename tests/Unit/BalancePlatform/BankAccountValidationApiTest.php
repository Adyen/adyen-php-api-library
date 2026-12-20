<?php

namespace Adyen\Tests\Unit\BalancePlatform;

use Adyen\Exception\AdyenException;
use Adyen\Model\BalancePlatform\BankAccountIdentificationValidationRequest;
use Adyen\Model\BalancePlatform\BankAccountIdentificationValidationRequestAccountIdentification;
use Adyen\Service\BalancePlatform\BankAccountValidationApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class BankAccountValidationApiTest extends BaseTest
{
    public function testValidateBankAccountIdentificationSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BankAccountValidationApi($this->createConfiguration(), $client);

        $service->validateBankAccountIdentification(
            new BankAccountIdentificationValidationRequest($this->validateBankAccountIdentificationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-test.adyen.com/bcl/v2/validateBankAccountIdentification',
            (string) $request->getUri()
        );
    }

    public function testValidateBankAccountIdentificationSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BankAccountValidationApi($this->createLiveConfiguration(), $client);

        $service->validateBankAccountIdentification(
            new BankAccountIdentificationValidationRequest($this->validateBankAccountIdentificationRequestData())
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://balanceplatform-api-live.adyen.com/bcl/v2/validateBankAccountIdentification',
            (string) $request->getUri()
        );
    }

    public function testValidateBankAccountIdentificationSuccess(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BankAccountValidationApi($this->createConfiguration(), $client);

        $accountIdentification = (new BankAccountIdentificationValidationRequestAccountIdentification())
            ->setType(BankAccountIdentificationValidationRequestAccountIdentification::TYPE_IBAN)
            ->setIban('NL13TEST0123456789')
            ->setBic('TESTNL2A');

        $request = (new BankAccountIdentificationValidationRequest())
            ->setAccountIdentification($accountIdentification);

        $service->validateBankAccountIdentification($request);

        self::assertJsonStringEqualsJsonString(
            json_encode($this->validateBankAccountIdentificationRequestData(), JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testValidateBankAccountIdentificationSuccessWithArray(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            null,
            204,
            $container
        );
        $service = new BankAccountValidationApi($this->createConfiguration(), $client);

        $params = $this->validateBankAccountIdentificationRequestData();
        $service->validateBankAccountIdentification(new BankAccountIdentificationValidationRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($params, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
    }

    public function testValidateBankAccountIdentificationSuccessWithHttpInfo(): void
    {
        $client = $this->createMockSerializerClient(
            null,
            204
        );
        $service = new BankAccountValidationApi($this->createConfiguration(), $client);

        [$response, $statusCode, $headers] = $service->validateBankAccountIdentificationWithHttpInfo(
            new BankAccountIdentificationValidationRequest($this->validateBankAccountIdentificationRequestData())
        );

        self::assertSame(204, $statusCode);
        self::assertEmpty($headers);
        self::assertNull($response);
    }

    public function testValidateBankAccountIdentificationOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BankAccountValidationApi($this->createConfiguration(), $client);

        try {
            $service->validateBankAccountIdentification(
                new BankAccountIdentificationValidationRequest($this->validateBankAccountIdentificationRequestData())
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testValidateBankAccountIdentificationAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient(
            'tests/Resources/BalancePlatform/balance-platform-403-error.json',
            403
        );
        $service = new BankAccountValidationApi($this->createConfiguration(), $client);

        try {
            $service->validateBankAccountIdentificationAsync(
                new BankAccountIdentificationValidationRequest($this->validateBankAccountIdentificationRequestData())
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function validateBankAccountIdentificationRequestData(): array
    {
        return [
            'accountIdentification' => [
                'type' => 'iban',
                'iban' => 'NL13TEST0123456789',
                'bic' => 'TESTNL2A',
            ],
        ];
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
