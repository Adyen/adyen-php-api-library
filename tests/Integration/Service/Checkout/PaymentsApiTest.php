<?php

namespace Adyen\Tests\Integration\Service\Checkout;

use Adyen\Exception\AdyenException;
use Adyen\Model\Checkout\Amount;
use Adyen\Model\Checkout\CardBrandDetails;
use Adyen\Model\Checkout\CardDetailsRequest;
use Adyen\Model\Checkout\CardDetailsResponse;
use Adyen\Model\Checkout\CreateCheckoutSessionRequest;
use Adyen\Model\Checkout\CreateCheckoutSessionResponse;
use Adyen\Model\Checkout\PaymentMethod;
use Adyen\Model\Checkout\PaymentMethodsRequest;
use Adyen\Model\Checkout\PaymentMethodsResponse;
use Adyen\Model\Checkout\PaymentResponse;
use Adyen\RequestOptions;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Adyen\Service\Checkout\PaymentsApi;
use PHPUnit\Framework\AssertionFailedError;
use Throwable;

/**
 * Unattended TEST-environment Checkout smoke, idempotency, async, WithHttpInfo,
 * and server-side validation tests using the default Guzzle transport.
 */
class PaymentsApiTest extends BaseIntegrationTestCase
{
    /**
     * Verifies listing enabled Checkout payment methods for NL/EUR on TEST.
     */
    public function testListPaymentMethods(): void
    {
        $service = $this->getPaymentsApi();
        $request = $this->createPaymentMethodsRequest();

        try {
            $response = $service->paymentMethods($request);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.paymentMethods', $exception);
            return;
        }

        $this->assertInstanceOf(PaymentMethodsResponse::class, $response);
        $methods = $response->getPaymentMethods();
        $this->assertIsArray($methods);
        $this->assertNotEmpty($methods, 'Expected at least one enabled payment method.');

        foreach ($methods as $method) {
            $this->assertInstanceOf(PaymentMethod::class, $method);
            $hasIdentifier = ($method->getType() !== null && trim($method->getType()) !== '')
                || ($method->getName() !== null && trim($method->getName()) !== '');
            $this->assertTrue($hasIdentifier, 'Expected each payment method to have a non-blank type or name.');
        }
    }

    /**
     * Verifies cardDetails returns Visa among the detected brands for the TEST Visa card number.
     */
    public function testCardDetailsIncludesSupportedVisaBrand(): void
    {
        $config = $this->getIntegrationConfig();
        $service = $this->getPaymentsApi();

        $request = (new CardDetailsRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setCardNumber(self::TEST_VISA_CARD_NUMBER)
            ->setSupportedBrands(['visa', 'mc']);

        try {
            $response = $service->cardDetails($request);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.cardDetails', $exception);
            return;
        }

        $this->assertInstanceOf(CardDetailsResponse::class, $response);
        $brands = $response->getBrands();
        $this->assertIsArray($brands);
        $this->assertNotEmpty($brands, 'Expected at least one card brand for the TEST Visa BIN.');

        $brandTypes = [];
        foreach ($brands as $brand) {
            $this->assertInstanceOf(CardBrandDetails::class, $brand);
            if ($brand->getType() !== null) {
                $brandTypes[] = strtolower($brand->getType());
            }
        }

        $this->assertContains('visa', $brandTypes, 'Expected visa to appear among returned card brands.');
    }

    /**
     * Verifies creating a Checkout session returns a non-blank session ID matching the request reference.
     */
    public function testCreateSession(): void
    {
        $config = $this->getIntegrationConfig();
        $service = $this->getPaymentsApi();

        $reference = $this->uniqueReference('checkout-session');
        $request = (new CreateCheckoutSessionRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setAmount($this->createTestAmount())
            ->setReference($reference)
            ->setReturnUrl(self::TEST_RETURN_URL)
            ->setCountryCode('NL')
            ->setChannel(CreateCheckoutSessionRequest::CHANNEL_WEB);

        try {
            $response = $service->sessions($request, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.sessions', $exception);
            return;
        }

        $this->assertInstanceOf(CreateCheckoutSessionResponse::class, $response);
        $this->assertNotNull($response->getId());
        $this->assertNotSame('', trim($response->getId()), 'Expected a non-blank Checkout session ID.');
        $this->assertSame($reference, $response->getReference());
    }

    /**
     * Verifies authorising a synthetic TEST Visa card payment returns Authorised with a PSP reference.
     */
    public function testAuthoriseCardPayment(): void
    {
        $service = $this->getPaymentsApi();

        $reference = $this->uniqueReference('checkout-payment');
        $request = $this->createCardPaymentRequest($reference);

        try {
            $response = $service->payments($request, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.payments', $exception);
            return;
        }

        $this->assertAuthorisedPaymentResponse($response, $reference);
    }

    /**
     * Verifies sending two payment requests with the same Idempotency-Key returns the same PSP reference.
     */
    public function testIdempotentPaymentWithSameKeyReturnsSamePspReference(): void
    {
        $service = $this->getPaymentsApi();

        $reference = $this->uniqueReference('checkout-idem-same');
        $idempotencyKey = $this->uniqueIdempotencyKey('checkout-idem');
        $request = $this->createCardPaymentRequest($reference);
        $options = $this->createRequestOptions($idempotencyKey);

        try {
            $first = $service->payments($request, $options);
            $second = $service->payments($request, $options);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.payments[idempotent]', $exception);
            return;
        }

        $this->assertAuthorisedPaymentResponse($first, $reference);
        $this->assertAuthorisedPaymentResponse($second, $reference);
        $this->assertSame($first->getPspReference(), $second->getPspReference());
    }

    /**
     * Verifies payments sent without an Idempotency-Key (omitted, null, or empty RequestOptions) get distinct PSP references.
     */
    public function testPaymentsWithoutIdempotencyKeyReturnDistinctPspReferences(): void
    {
        $service = $this->getPaymentsApi();

        $reference = $this->uniqueReference('checkout-nokey');
        $request = $this->createCardPaymentRequest($reference);

        try {
            $respOmitted = $service->payments($request);
            $respNull = $service->payments($request, null);
            $respEmpty = $service->payments($request, new RequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.payments[no-idempotency-key]', $exception);
            return;
        }

        $this->assertAuthorisedPaymentResponse($respOmitted, $reference);
        $this->assertAuthorisedPaymentResponse($respNull, $reference);
        $this->assertAuthorisedPaymentResponse($respEmpty, $reference);

        $pspReferences = [
            $respOmitted->getPspReference(),
            $respNull->getPspReference(),
            $respEmpty->getPspReference(),
        ];
        $this->assertCount(3, array_unique($pspReferences), 'Expected distinct PSP references without idempotency keys.');
    }

    /**
     * Verifies asynchronous paymentMethodsAsync() resolves to a PaymentMethodsResponse via wait().
     */
    public function testPaymentMethodsAsyncAwaitedWithWait(): void
    {
        $service = $this->getPaymentsApi();
        $request = $this->createPaymentMethodsRequest();

        try {
            $response = $service->paymentMethodsAsync($request)->wait();
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.paymentMethodsAsync', $exception);
            return;
        }

        $this->assertInstanceOf(PaymentMethodsResponse::class, $response);
        $this->assertNotEmpty($response->getPaymentMethods());
    }

    /**
     * Verifies paymentMethodsWithHttpInfo() returns the response model, HTTP 200 status, and headers.
     */
    public function testPaymentMethodsWithHttpInfoReturnsModelStatusAndHeaders(): void
    {
        $service = $this->getPaymentsApi();
        $request = $this->createPaymentMethodsRequest();

        try {
            $result = $service->paymentMethodsWithHttpInfo($request);
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.paymentMethodsWithHttpInfo', $exception);
            return;
        }

        $this->assertCount(3, $result);
        [$model, $statusCode, $headers] = $result;

        $this->assertInstanceOf(PaymentMethodsResponse::class, $model);
        $this->assertNotEmpty($model->getPaymentMethods());
        $this->assertSame(200, $statusCode);
        $this->assertIsArray($headers);
        $this->assertNotEmpty($headers);
        foreach ($headers as $headerName => $headerValues) {
            $this->assertIsString($headerName);
            $this->assertIsArray($headerValues);
        }
    }

    /**
     * Verifies submitting an unsupported currency (ZZZ) raises a 422 AdyenException with error code 138.
     */
    public function testDeterministicServerSideValidationFailure(): void
    {
        $service = $this->getPaymentsApi();

        $reference = $this->uniqueReference('checkout-invalid-currency');
        $invalidAmount = (new Amount())
            ->setCurrency('ZZZ')
            ->setValue(1000);
        $request = $this->createCardPaymentRequest($reference, $invalidAmount);

        try {
            $service->payments($request);
            $this->fail('Expected server-side validation failure for unsupported currency ZZZ.');
        } catch (AdyenException $exception) {
            $this->assertSame(422, $exception->getStatusCode());
            $apiError = $exception->getError();
            $this->assertNotNull($apiError, 'Expected parsed ApiError on 422 response.');
            // https://docs.adyen.com/development-resources/error-codes/#138-field-currency-is-not-valid
            $this->assertSame('138', $apiError->getErrorCode(), 'Expected the invalid-currency error.');
        } catch (AssertionFailedError $failure) {
            throw $failure;
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.payments[invalid-currency]', $exception);
        }
    }

    protected function getPaymentsApi(): PaymentsApi
    {
        return new PaymentsApi($this->getCheckoutConfiguration());
    }

    private function createPaymentMethodsRequest(): PaymentMethodsRequest
    {
        return (new PaymentMethodsRequest())
            ->setMerchantAccount($this->getIntegrationConfig()->getMerchantAccount())
            ->setCountryCode('NL')
            ->setChannel(PaymentMethodsRequest::CHANNEL_WEB)
            ->setAmount($this->createTestAmount());
    }

    private function assertAuthorisedPaymentResponse(?PaymentResponse $response, string $expectedReference): void
    {
        $this->assertInstanceOf(PaymentResponse::class, $response);
        $this->assertSame(PaymentResponse::RESULT_CODE_AUTHORISED, $response->getResultCode());
        $this->assertNotNull($response->getPspReference());
        $this->assertNotSame('', trim($response->getPspReference()), 'Expected a non-blank PSP reference.');
        $this->assertSame($expectedReference, $response->getMerchantReference());
    }
}
