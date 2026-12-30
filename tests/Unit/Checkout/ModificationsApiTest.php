<?php
/**
 *                       ######
 *                       ######
 * ############    ####( ######  #####. ######  ############   ############
 * #############  #####( ######  #####. ######  #############  #############
 *        ######  #####( ######  #####. ######  #####  ######  #####  ######
 * ###### ######  #####( ######  #####. ######  #####  #####   #####  ######
 * ###### ######  #####( ######  #####. ######  #####          #####  ######
 * #############  #############  #############  #############  #####  ######
 *  ############   ############  #############   ############  #####  ######
 *                                      ######
 *                               #############
 *                               ############
 *
 * Adyen API Library for PHP
 *
 * Copyright (c) 2020 Adyen B.V.
 * This file is open source and available under the MIT license.
 * See the LICENSE file for more info.
 *
 */

namespace Adyen\Tests\Unit\Checkout;

use Adyen\Exception\AdyenException;
use Adyen\Service\Checkout\ModificationsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class ModificationsApiTest extends BaseTest
{
    public function testCancelAuthorisedPaymentSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/cancelAuthorisedPayment-success.json',
            201,
            $container
        );
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $service->cancelAuthorisedPayment(new \Adyen\Model\Checkout\StandalonePaymentCancelRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/cancels', (string) $request->getUri());
    }

    public function testCancelAuthorisedPaymentSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/cancelAuthorisedPayment-success.json',
            201,
            $container
        );
        $service = new ModificationsApi($this->createLiveConfiguration(), $client);

        $service->cancelAuthorisedPayment(new \Adyen\Model\Checkout\StandalonePaymentCancelRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/cancels',
            (string) $request->getUri()
        );
    }

    public function testCaptureAuthorisedPaymentSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-capture-success.json',
            201,
            $container
        );
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $service->captureAuthorisedPayment(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCaptureRequest()
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/payments/993617894903480A/captures',
            (string) $request->getUri()
        );
    }

    public function testCaptureAuthorisedPaymentSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/payments-capture-success.json',
            201,
            $container
        );
        $service = new ModificationsApi($this->createLiveConfiguration(), $client);

        $service->captureAuthorisedPayment(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCaptureRequest()
        );

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments/993617894903480A/captures',
            (string) $request->getUri()
        );
    }

    public function testCaptureAuthorisedPaymentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->captureAuthorisedPayment(
                'payment-psp-reference',
                new \Adyen\Model\Checkout\PaymentCaptureRequest()
            );
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testCaptureAuthorisedPaymentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->captureAuthorisedPaymentAsync(
                'payment-psp-reference',
                new \Adyen\Model\Checkout\PaymentCaptureRequest()
            )->wait();
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCaptureAuthorisedPaymentProvider
     */
    public function testCaptureAuthorisedPaymentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("USD");
        $amount->setValue(2000);

        $paymentCaptureRequest = new \Adyen\Model\Checkout\PaymentCaptureRequest();
        $paymentCaptureRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCaptureRequest->setReference("YOUR_UNIQUE_REFERENCE");
        $paymentCaptureRequest->setAmount($amount);

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "YOUR_UNIQUE_REFERENCE",
            'amount' => array('currency' => "USD", 'value' => 2000),
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->captureAuthorisedPayment('993617894903480A', $paymentCaptureRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        $request = $container[0]['request'];
        self::assertEquals('POST', $request->getMethod());

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCaptureResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals('USD', $result->getAmount()->getCurrency());
        self::assertEquals(2000, $result->getAmount()->getValue());
        self::assertCount(2, $result->getSplits());
        self::assertEquals('MarketPlace', $result->getSplits()[0]->getType());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCaptureAuthorisedPaymentProvider
     */
    public function testCaptureAuthorisedPaymentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "YOUR_UNIQUE_REFERENCE",
            'amount' => array('currency' => "USD", 'value' => 2000),
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->captureAuthorisedPayment(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCaptureRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('993617894906488A', $result['pspReference']);
        self::assertEquals('received', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCaptureAuthorisedPaymentProvider
     */
    public function testCaptureAuthorisedPaymentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        $paymentCaptureRequest = new \Adyen\Model\Checkout\PaymentCaptureRequest();
        $paymentCaptureRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->captureAuthorisedPayment('993617894903480A', $paymentCaptureRequest)->toArray();

        self::assertEquals(array('currency' => 'USD', 'value' => 2000), $resultArray['amount']);
        self::assertCount(2, $resultArray['splits']);
        self::assertEquals(
            array(
                'account' => '8816080397613514',
                'amount' => array('value' => 1500),
                'reference' => 'Your reference for the sale amount.',
                'type' => 'MarketPlace',
            ),
            $resultArray['splits'][0]
        );
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelAuthorisedPaymentProvider
     */
    public function testCancelAuthorisedPaymentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $standalonePaymentCancelRequest = new \Adyen\Model\Checkout\StandalonePaymentCancelRequest();
        $standalonePaymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $standalonePaymentCancelRequest->setPaymentReference("YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT");

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'paymentReference' => "YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT",
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->cancelAuthorisedPayment($standalonePaymentCancelRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\StandalonePaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT', $result->getPaymentReference());
        self::assertEquals('received', $result->getStatus());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelAuthorisedPaymentProvider
     */
    public function testCancelAuthorisedPaymentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'paymentReference' => "YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT",
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->cancelAuthorisedPayment(
            new \Adyen\Model\Checkout\StandalonePaymentCancelRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('993617894906488A', $result['pspReference']);
        self::assertEquals('received', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelAuthorisedPaymentProvider
     */
    public function testCancelAuthorisedPaymentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $standalonePaymentCancelRequest = new \Adyen\Model\Checkout\StandalonePaymentCancelRequest();
        $standalonePaymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->cancelAuthorisedPayment($standalonePaymentCancelRequest)->toArray();

        self::assertEquals('993617894906488A', $resultArray['pspReference']);
        self::assertEquals('YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT', $resultArray['paymentReference']);
        self::assertEquals('received', $resultArray['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentCancelRequest = new \Adyen\Model\Checkout\PaymentCancelRequest();
        $paymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCancelRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "YOUR_UNIQUE_REFERENCE",
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->cancelAuthorisedPaymentByPspReference('993617894903480A', $paymentCancelRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "YOUR_UNIQUE_REFERENCE",
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->cancelAuthorisedPaymentByPspReference(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCancelRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('993617894906488A', $result['pspReference']);
        self::assertEquals('received', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceSuccessArrayResponse(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentCancelRequest = new \Adyen\Model\Checkout\PaymentCancelRequest();
        $paymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service
            ->cancelAuthorisedPaymentByPspReference('993617894903480A', $paymentCancelRequest)
            ->toArray();

        self::assertEquals('993617894906488A', $resultArray['pspReference']);
        self::assertEquals('993617894903480A', $resultArray['paymentPspReference']);
        self::assertEquals('received', $resultArray['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentRefundRequest = new \Adyen\Model\Checkout\PaymentRefundRequest();
        $paymentRefundRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentRefundRequest->setAmount($amount);

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'amount' => array('currency' => "EUR", 'value' => 2500),
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->refundCapturedPayment('993617894903480A', $paymentRefundRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentRefundResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'amount' => array('currency' => "EUR", 'value' => 2500),
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->refundCapturedPayment(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentRefundRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('993617894906488A', $result['pspReference']);
        self::assertEquals('received', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentRefundRequest = new \Adyen\Model\Checkout\PaymentRefundRequest();
        $paymentRefundRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->refundCapturedPayment('993617894903480A', $paymentRefundRequest)->toArray();

        self::assertEquals('993617894906488A', $resultArray['pspReference']);
        self::assertEquals('received', $resultArray['status']);
        self::assertEquals(array('currency' => 'EUR', 'value' => 2500), $resultArray['amount']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentReversalRequest = new \Adyen\Model\Checkout\PaymentReversalRequest();
        $paymentReversalRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentReversalRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "YOUR_UNIQUE_REFERENCE",
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->refundOrCancelPayment('993617894903480A', $paymentReversalRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentReversalResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'reference' => "YOUR_UNIQUE_REFERENCE",
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->refundOrCancelPayment(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentReversalRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('993617894906488A', $result['pspReference']);
        self::assertEquals('received', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentReversalRequest = new \Adyen\Model\Checkout\PaymentReversalRequest();
        $paymentReversalRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->refundOrCancelPayment('993617894903480A', $paymentReversalRequest)->toArray();

        self::assertEquals('993617894906488A', $resultArray['pspReference']);
        self::assertEquals('993617894903480A', $resultArray['paymentPspReference']);
        self::assertEquals('received', $resultArray['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentAmountUpdateRequest = new \Adyen\Model\Checkout\PaymentAmountUpdateRequest();
        $paymentAmountUpdateRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentAmountUpdateRequest->setAmount($amount);

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'amount' => array('currency' => "EUR", 'value' => 2500),
        );
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->updateAuthorisedAmount('993617894903480A', $paymentAmountUpdateRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentAmountUpdateResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'amount' => array('currency' => "EUR", 'value' => 2500),
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->updateAuthorisedAmount(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentAmountUpdateRequest($params)
        );

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertEquals('993617894906488A', $result['pspReference']);
        self::assertEquals('received', $result['status']);
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentAmountUpdateRequest = new \Adyen\Model\Checkout\PaymentAmountUpdateRequest();
        $paymentAmountUpdateRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->updateAuthorisedAmount('993617894903480A', $paymentAmountUpdateRequest)->toArray();

        self::assertEquals('993617894906488A', $resultArray['pspReference']);
        self::assertEquals('993617894903480A', $resultArray['paymentPspReference']);
        self::assertEquals('received', $resultArray['status']);
        self::assertEquals(array('currency' => 'EUR', 'value' => 2500), $resultArray['amount']);
    }

    public function testDoublePathParamSubstitution(): void
    {
        $client = $this->createMockSerializerClient(null, 201);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2000);

        $paymentCaptureRequest = new \Adyen\Model\Checkout\PaymentCaptureRequest();
        $paymentCaptureRequest->setMerchantAccount("YourMerchantAccount");
        $paymentCaptureRequest->setAmount($amount);

        $firstRequest = $service->captureAuthorisedPaymentRequest('pspRef1', $paymentCaptureRequest);
        $secondRequest = $service->captureAuthorisedPaymentRequest('pspRef2', $paymentCaptureRequest);

        self::assertEquals(
            'https://checkout-test.adyen.com/v72/payments/pspRef1/captures',
            (string) $firstRequest->getUri()
        );
        self::assertEquals(
            'https://checkout-test.adyen.com/v72/payments/pspRef2/captures',
            (string) $secondRequest->getUri()
        );
    }

    public static function successCancelAuthorisedPaymentProvider(): array
    {
        return [
            ['tests/Resources/Checkout/cancelAuthorisedPayment-success.json', 201],
        ];
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentProvider
     */
    public function testCancelAuthorisedPaymentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->cancelAuthorisedPaymentWithHttpInfo(
            new \Adyen\Model\Checkout\StandalonePaymentCancelRequest()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\StandalonePaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT', $result->getPaymentReference());
        self::assertEquals('received', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentProvider
     */
    public function testCancelAuthorisedPaymentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $promise = $service->cancelAuthorisedPaymentAsync(new \Adyen\Model\Checkout\StandalonePaymentCancelRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\StandalonePaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT', $result->getPaymentReference());
        self::assertEquals('received', $result->getStatus());
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentProvider
     */
    public function testCancelAuthorisedPaymentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $standalonePaymentCancelRequest = new \Adyen\Model\Checkout\StandalonePaymentCancelRequest();
        $standalonePaymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $standalonePaymentCancelRequest->setPaymentReference("YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT");

        $promise = $service->cancelAuthorisedPaymentAsyncWithHttpInfo($standalonePaymentCancelRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\StandalonePaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('YOUR_UNIQUE_REFERENCE_FOR_THE_PAYMENT', $result->getPaymentReference());
        self::assertEquals('received', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testCancelAuthorisedPaymentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->cancelAuthorisedPayment(
                new \Adyen\Model\Checkout\StandalonePaymentCancelRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCancelAuthorisedPaymentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->cancelAuthorisedPaymentAsync(
                new \Adyen\Model\Checkout\StandalonePaymentCancelRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successCaptureAuthorisedPaymentProvider(): array
    {
        return [
            ['tests/Resources/Checkout/payments-capture-success.json', 201],
        ];
    }

    /**
     * @dataProvider successCaptureAuthorisedPaymentProvider
     */
    public function testCaptureAuthorisedPaymentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        [$result, $statusCode, $headers] = $service->captureAuthorisedPaymentWithHttpInfo(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCaptureRequest()
        );

        $request = $container[0]['request'];
        self::assertEquals('POST', $request->getMethod());

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCaptureResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals('USD', $result->getAmount()->getCurrency());
        self::assertEquals(2000, $result->getAmount()->getValue());
        self::assertCount(2, $result->getSplits());
        self::assertEquals('MarketPlace', $result->getSplits()[0]->getType());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successCaptureAuthorisedPaymentProvider
     */
    public function testCaptureAuthorisedPaymentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("USD");
        $amount->setValue(2000);

        $paymentCaptureRequest = new \Adyen\Model\Checkout\PaymentCaptureRequest();
        $paymentCaptureRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCaptureRequest->setReference("YOUR_UNIQUE_REFERENCE");
        $paymentCaptureRequest->setAmount($amount);

        $promise = $service->captureAuthorisedPaymentAsync('993617894903480A', $paymentCaptureRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        $request = $container[0]['request'];
        self::assertEquals('POST', $request->getMethod());

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCaptureResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals('USD', $result->getAmount()->getCurrency());
        self::assertEquals(2000, $result->getAmount()->getValue());
        self::assertCount(2, $result->getSplits());
        self::assertEquals('MarketPlace', $result->getSplits()[0]->getType());
    }

    /**
     * @dataProvider successCaptureAuthorisedPaymentProvider
     */
    public function testCaptureAuthorisedPaymentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new ModificationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("USD");
        $amount->setValue(2000);

        $paymentCaptureRequest = new \Adyen\Model\Checkout\PaymentCaptureRequest();
        $paymentCaptureRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCaptureRequest->setReference("YOUR_UNIQUE_REFERENCE");
        $paymentCaptureRequest->setAmount($amount);

        $promise = $service->captureAuthorisedPaymentAsyncWithHttpInfo('993617894903480A', $paymentCaptureRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        $request = $container[0]['request'];
        self::assertEquals('POST', $request->getMethod());

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCaptureResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals('USD', $result->getAmount()->getCurrency());
        self::assertEquals(2000, $result->getAmount()->getValue());
        self::assertCount(2, $result->getSplits());
        self::assertEquals('MarketPlace', $result->getSplits()[0]->getType());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public static function successCancelAuthorisedPaymentByPspReferenceProvider(): array
    {
        return [
            ['tests/Resources/Checkout/cancelAuthorisedPaymentByPspReference-success.json', 201],
        ];
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceSendsExpectedUrlOnTest(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentCancelRequest = new \Adyen\Model\Checkout\PaymentCancelRequest();
        $paymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCancelRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $service->cancelAuthorisedPaymentByPspReference('993617894903480A', $paymentCancelRequest);

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/payments/993617894903480A/cancels',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceSendsExpectedUrlOnLive(
        string $jsonFile,
        int $httpStatus
    ): void {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createLiveConfiguration(), $client);

        $paymentCancelRequest = new \Adyen\Model\Checkout\PaymentCancelRequest();
        $paymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCancelRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $service->cancelAuthorisedPaymentByPspReference('993617894903480A', $paymentCancelRequest);

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments/993617894903480A/cancels',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->cancelAuthorisedPaymentByPspReferenceWithHttpInfo(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCancelRequest()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceAsyncSuccessReturnsModel(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentCancelRequest = new \Adyen\Model\Checkout\PaymentCancelRequest();
        $paymentCancelRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentCancelRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $promise = $service->cancelAuthorisedPaymentByPspReferenceAsync('993617894903480A', $paymentCancelRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
    }

    /**
     * @dataProvider successCancelAuthorisedPaymentByPspReferenceProvider
     */
    public function testCancelAuthorisedPaymentByPspReferenceAsyncSuccessWithHttpInfo(
        string $jsonFile,
        int $httpStatus
    ): void {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $promise = $service->cancelAuthorisedPaymentByPspReferenceAsyncWithHttpInfo(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentCancelRequest()
        );

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentCancelResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('993617894903480A', $result->getPaymentPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testCancelAuthorisedPaymentByPspReferenceOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->cancelAuthorisedPaymentByPspReference(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentCancelRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testCancelAuthorisedPaymentByPspReferenceAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->cancelAuthorisedPaymentByPspReferenceAsync(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentCancelRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRefundCapturedPaymentProvider(): array
    {
        return [
            ['tests/Resources/Checkout/refundCapturedPayment-success.json', 201],
        ];
    }

    /**
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $service->refundCapturedPayment('993617894903480A', new \Adyen\Model\Checkout\PaymentRefundRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/payments/993617894903480A/refunds',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createLiveConfiguration(), $client);

        $service->refundCapturedPayment('993617894903480A', new \Adyen\Model\Checkout\PaymentRefundRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments/993617894903480A/refunds',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->refundCapturedPaymentWithHttpInfo(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentRefundRequest()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentRefundResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentRefundRequest = new \Adyen\Model\Checkout\PaymentRefundRequest();
        $paymentRefundRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentRefundRequest->setAmount($amount);

        $promise = $service->refundCapturedPaymentAsync('993617894903480A', $paymentRefundRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentRefundResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
    }

    /**
     * @dataProvider successRefundCapturedPaymentProvider
     */
    public function testRefundCapturedPaymentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentRefundRequest = new \Adyen\Model\Checkout\PaymentRefundRequest();
        $paymentRefundRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentRefundRequest->setAmount($amount);

        $promise = $service->refundCapturedPaymentAsyncWithHttpInfo('993617894903480A', $paymentRefundRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentRefundResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testRefundCapturedPaymentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->refundCapturedPayment(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentRefundRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRefundCapturedPaymentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->refundCapturedPaymentAsync(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentRefundRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successRefundOrCancelPaymentProvider(): array
    {
        return [
            ['tests/Resources/Checkout/refundOrCancelPayment-success.json', 201],
        ];
    }

    /**
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentReversalRequest = new \Adyen\Model\Checkout\PaymentReversalRequest();
        $paymentReversalRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentReversalRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $service->refundOrCancelPayment('993617894903480A', $paymentReversalRequest);

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/payments/993617894903480A/reversals',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createLiveConfiguration(), $client);

        $paymentReversalRequest = new \Adyen\Model\Checkout\PaymentReversalRequest();
        $paymentReversalRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentReversalRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $service->refundOrCancelPayment('993617894903480A', $paymentReversalRequest);

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments/993617894903480A/reversals',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->refundOrCancelPaymentWithHttpInfo(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentReversalRequest()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentReversalResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentReversalRequest = new \Adyen\Model\Checkout\PaymentReversalRequest();
        $paymentReversalRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentReversalRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $promise = $service->refundOrCancelPaymentAsync('993617894903480A', $paymentReversalRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentReversalResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
    }

    /**
     * @dataProvider successRefundOrCancelPaymentProvider
     */
    public function testRefundOrCancelPaymentAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $paymentReversalRequest = new \Adyen\Model\Checkout\PaymentReversalRequest();
        $paymentReversalRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentReversalRequest->setReference("YOUR_UNIQUE_REFERENCE");

        $promise = $service->refundOrCancelPaymentAsyncWithHttpInfo('993617894903480A', $paymentReversalRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentReversalResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testRefundOrCancelPaymentOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->refundOrCancelPayment(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentReversalRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testRefundOrCancelPaymentAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->refundOrCancelPaymentAsync(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentReversalRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public static function successUpdateAuthorisedAmountProvider(): array
    {
        return [
            ['tests/Resources/Checkout/updateAuthorisedAmount-success.json', 201],
        ];
    }

    /**
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentAmountUpdateRequest = new \Adyen\Model\Checkout\PaymentAmountUpdateRequest();
        $paymentAmountUpdateRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentAmountUpdateRequest->setAmount($amount);

        $service->updateAuthorisedAmount('993617894903480A', $paymentAmountUpdateRequest);

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/payments/993617894903480A/amountUpdates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new ModificationsApi($this->createLiveConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentAmountUpdateRequest = new \Adyen\Model\Checkout\PaymentAmountUpdateRequest();
        $paymentAmountUpdateRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentAmountUpdateRequest->setAmount($amount);

        $service->updateAuthorisedAmount('993617894903480A', $paymentAmountUpdateRequest);

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/payments/993617894903480A/amountUpdates',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        [$result, $statusCode, $headers] = $service->updateAuthorisedAmountWithHttpInfo(
            '993617894903480A',
            new \Adyen\Model\Checkout\PaymentAmountUpdateRequest()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentAmountUpdateResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentAmountUpdateRequest = new \Adyen\Model\Checkout\PaymentAmountUpdateRequest();
        $paymentAmountUpdateRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentAmountUpdateRequest->setAmount($amount);

        $promise = $service->updateAuthorisedAmountAsync('993617894903480A', $paymentAmountUpdateRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentAmountUpdateResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
    }

    /**
     * @dataProvider successUpdateAuthorisedAmountProvider
     */
    public function testUpdateAuthorisedAmountAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("EUR");
        $amount->setValue(2500);

        $paymentAmountUpdateRequest = new \Adyen\Model\Checkout\PaymentAmountUpdateRequest();
        $paymentAmountUpdateRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $paymentAmountUpdateRequest->setAmount($amount);

        $promise = $service->updateAuthorisedAmountAsyncWithHttpInfo('993617894903480A', $paymentAmountUpdateRequest);

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\PaymentAmountUpdateResponse::class, $result);
        self::assertEquals('993617894906488A', $result->getPspReference());
        self::assertEquals('received', $result->getStatus());
        self::assertEquals(2500, $result->getAmount()->getValue());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testUpdateAuthorisedAmountOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->updateAuthorisedAmount(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentAmountUpdateRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testUpdateAuthorisedAmountAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new ModificationsApi($this->createConfiguration(), $client);

        try {
            $service->updateAuthorisedAmountAsync(
                '993617894903480A',
                new \Adyen\Model\Checkout\PaymentAmountUpdateRequest()
            )->wait();
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    private function assertForbiddenException(AdyenException $exception): void
    {
        self::assertSame(403, $exception->getStatusCode());
        self::assertSame('Forbidden', $exception->getMessage());
        self::assertNotNull($exception->getError());
        self::assertSame('010', $exception->getError()->getErrorCode());
        self::assertSame('security', $exception->getError()->getErrorType());
    }
}
