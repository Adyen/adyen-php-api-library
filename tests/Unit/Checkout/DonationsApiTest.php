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
use Adyen\Model\Checkout\DonationPaymentRequest;
use Adyen\Model\Checkout\DonationPaymentMethod;
use Adyen\Service\Checkout\DonationsApi;
use Adyen\Tests\Unit\BaseTest;
use GuzzleHttp\Promise\PromiseInterface;

class DonationsApiTest extends BaseTest
{
    const HOLDER_NAME = "John Smith";
    const RETURN_URL = "https://your-company.com/...";

    public function testDonationCampaignsSendsExpectedUrlOnTest(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/donationCampaigns-success.json',
            200,
            $container
        );
        $service = new DonationsApi($this->createConfiguration(), $client);

        $service->donationCampaigns(new \Adyen\Model\Checkout\DonationCampaignsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://checkout-test.adyen.com/v72/donationCampaigns', (string) $request->getUri());
    }

    public function testDonationCampaignsSendsExpectedUrlOnLive(): void
    {
        $container = [];
        $client = $this->createMockSerializerClient(
            'tests/Resources/Checkout/donationCampaigns-success.json',
            200,
            $container
        );
        $service = new DonationsApi($this->createLiveConfiguration(), $client);

        $service->donationCampaigns(new \Adyen\Model\Checkout\DonationCampaignsRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/donationCampaigns',
            (string) $request->getUri()
        );
    }

    public function testDonationsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new DonationsApi($this->createConfiguration(), $client);

        try {
            $service->donations(new DonationPaymentRequest());
            $this->fail('Expected an AdyenException for HTTP 403');
        } catch (AdyenException $exception) {
            self::assertSame(403, $exception->getStatusCode());
            self::assertSame('Forbidden', $exception->getMessage());
            $error = $exception->getError();
            self::assertNotNull($error);
            self::assertSame('010', $error->getErrorCode());
        }
    }

    public function testDonationsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payment-methods-forbidden.json', 403);
        $service = new DonationsApi($this->createConfiguration(), $client);

        try {
            $service->donationsAsync(new DonationPaymentRequest())->wait();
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
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successDonationsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testDonationsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new DonationsApi($config, $client);

        $params = array(
            'amount' => array('currency' => "BRL", 'value' => 1250),
            'reference' => '12345',
            'merchantAccount' => "YourMerchantAccount",
            'paymentMethod' => array(
                'type' => "scheme",
                'encryptedCardNumber' => 'test_4111111111111111',
                'encryptedExpiryMonth' => 'test_03',
                'encryptedExpiryYear' => 'test_2030',
                'encryptedSecurityCode' => 'test_737',
                'holderName' => self::HOLDER_NAME
            ),
            'donationToken' => "YOUR_DONATION_TOKEN",
            'donationOriginalPspReference' => "991559660454807J",
            'donationAccount' => "CHARITY_ACCOUNT",
            'returnUrl' => self::RETURN_URL,
            'shopperInteraction' => "Ecommerce"
        );

        $expectedParams = $params;
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->donations(new DonationPaymentRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertEquals('YOUR_DONATION_REFERENCE', $result['reference']);
        self::assertEquals('completed', $result['status']);
        self::assertEquals('1234567890', $result['payment']['pspReference']);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successDonationsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testDonationsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new DonationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $paymentMethod = new \Adyen\Model\Checkout\DonationPaymentMethod();
        $paymentMethod->setType("scheme");
        $paymentMethod->setEncryptedCardNumber('test_4111111111111111');
        $paymentMethod->setEncryptedExpiryMonth('test_03');
        $paymentMethod->setEncryptedExpiryYear('test_2030');
        $paymentMethod->setEncryptedSecurityCode('test_737');
        $paymentMethod->setHolderName(self::HOLDER_NAME);

        $donationPaymentRequest = new \Adyen\Model\Checkout\DonationPaymentRequest();
        $donationPaymentRequest->setAmount($amount);
        $donationPaymentRequest->setReference('12345');
        $donationPaymentRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $donationPaymentRequest->setPaymentMethod($paymentMethod);
        $donationPaymentRequest->setDonationToken("YOUR_DONATION_TOKEN");
        $donationPaymentRequest->setDonationOriginalPspReference("991559660454807J");
        $donationPaymentRequest->setDonationAccount("CHARITY_ACCOUNT");
        $donationPaymentRequest->setReturnUrl(self::RETURN_URL);
        $donationPaymentRequest->setShopperInteraction("Ecommerce");

        $expectedParams = array(
            'amount' => array('currency' => "BRL", 'value' => 1250),
            'reference' => '12345',
            'merchantAccount' => "YourMerchantAccount",
            'paymentMethod' => array(
                'type' => "scheme",
                'encryptedCardNumber' => 'test_4111111111111111',
                'encryptedExpiryMonth' => 'test_03',
                'encryptedExpiryYear' => 'test_2030',
                'encryptedSecurityCode' => 'test_737',
                'holderName' => self::HOLDER_NAME
            ),
            'donationToken' => "YOUR_DONATION_TOKEN",
            'donationOriginalPspReference' => "991559660454807J",
            'donationAccount' => "CHARITY_ACCOUNT",
            'returnUrl' => self::RETURN_URL,
            'shopperInteraction' => "Ecommerce"
        );
        $expectedParams['merchantAccount'] = 'YOUR_MERCHANT_ACCOUNT';
        $expectedParams['applicationInfo'] = [
            'adyenLibrary' => [
                'name' => \Adyen\Configuration::LIB_NAME,
                'version' => \Adyen\Configuration::LIB_VERSION,
            ],
        ];

        $result = $service->donations($donationPaymentRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );
        self::assertEquals('YOUR_DONATION_REFERENCE', $result->getReference());
        self::assertEquals('completed', $result->getStatus());
        self::assertEquals('1234567890', $result->getPayment()->getPspReference());
        self::assertInstanceOf(\Adyen\Model\Checkout\DonationPaymentResponse::class, $result);
    }

    /**
     * @param string $jsonFile
     * @param int $httpStatus
     *
     * @dataProvider successDonationsProvider
     * @throws \Adyen\Exception\AdyenException
     */
    public function testDonationsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();
        $service = new DonationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $donationPaymentRequest = new \Adyen\Model\Checkout\DonationPaymentRequest();
        $donationPaymentRequest->setAmount($amount);
        $donationPaymentRequest->setReference('12345');
        $donationPaymentRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $donationPaymentRequest->setDonationAccount("CHARITY_ACCOUNT");
        $donationPaymentRequest->setReturnUrl(self::RETURN_URL);

        $resultArray = $service->donations($donationPaymentRequest)->toArray();

        self::assertEquals('completed', $resultArray['status']);
        self::assertIsArray($resultArray['payment']);
        self::assertEquals('1234567890', $resultArray['payment']['pspReference']);
        self::assertEquals(
            array('currency' => 'EUR', 'value' => 1000),
            $resultArray['payment']['amount']
        );
    }

    public static function successDonationsProvider(): array
    {
        return array(
            array('tests/Resources/Checkout/donations-success.json', 200),
        );
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successDonationCampaignsProvider
     */
    public function testDonationCampaignsSuccess(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationsApi($this->createConfiguration(), $client);

        $donationCampaignsRequest = new \Adyen\Model\Checkout\DonationCampaignsRequest();
        $donationCampaignsRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $donationCampaignsRequest->setCurrency("EUR");
        $donationCampaignsRequest->setLocale("en-US");

        $expectedParams = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'currency' => "EUR",
            'locale' => "en-US",
        );

        $result = $service->donationCampaigns($donationCampaignsRequest);

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertInstanceOf(\Adyen\Model\Checkout\DonationCampaignsResponse::class, $result);
        self::assertNotEmpty($result->getDonationCampaigns());
        self::assertEquals('DONATION_CAMPAIGN_ID', $result->getDonationCampaigns()[0]->getId());
        self::assertEquals('NONPROFIT_NAME', $result->getDonationCampaigns()[0]->getNonprofitName());
    }

    /**
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successDonationCampaignsProvider
     */
    public function testDonationCampaignsSuccessWithArray(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $service = new DonationsApi($this->createConfiguration(), $client);

        $params = array(
            'merchantAccount' => "YOUR_MERCHANT_ACCOUNT",
            'currency' => "EUR",
            'locale' => "en-US",
        );

        $expectedParams = $params;

        $result = $service->donationCampaigns(new \Adyen\Model\Checkout\DonationCampaignsRequest($params));

        self::assertJsonStringEqualsJsonString(
            json_encode($expectedParams, JSON_THROW_ON_ERROR),
            (string) $container[0]['request']->getBody()
        );

        self::assertNotEmpty($result['donationCampaigns']);
        self::assertEquals('DONATION_CAMPAIGN_ID', $result['donationCampaigns'][0]['id']);
    }

    /**
     * Covers a response shape the other array tests do not reach: a list of models, each holding a
     * nested model that itself holds a list of scalars.
     *
     * @throws \Adyen\Exception\AdyenException
     * @dataProvider successDonationCampaignsProvider
     */
    public function testDonationCampaignsSuccessArrayResponse(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationsApi($this->createConfiguration(), $client);

        $donationCampaignsRequest = new \Adyen\Model\Checkout\DonationCampaignsRequest();
        $donationCampaignsRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");

        $resultArray = $service->donationCampaigns($donationCampaignsRequest)->toArray();

        self::assertCount(2, $resultArray['donationCampaigns']);
        self::assertEquals(
            array('currency' => 'EUR', 'donationType' => 'fixedAmounts', 'type' => 'fixedAmounts',
                'values' => array(100, 200, 300)),
            $resultArray['donationCampaigns'][0]['donation']
        );
    }

    /**
     * @dataProvider successDonationsProvider
     */
    public function testDonationsSendsExpectedUrlOnTest(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createConfiguration();

        $service = new DonationsApi($config, $client);

        $service->donations(new \Adyen\Model\Checkout\DonationPaymentRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://checkout-test.adyen.com/v72/donations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDonationsProvider
     */
    public function testDonationsSendsExpectedUrlOnLive(string $jsonFile, int $httpStatus): void
    {
        $container = [];
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus, $container);
        $config = $this->createLiveConfiguration();

        $service = new DonationsApi($config, $client);

        $service->donations(new \Adyen\Model\Checkout\DonationPaymentRequest());

        $request = $container[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame(
            'https://mycompany-checkout-live.adyenpayments.com/checkout/v72/donations',
            (string) $request->getUri()
        );
    }

    /**
     * @dataProvider successDonationsProvider
     */
    public function testDonationsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new DonationsApi($config, $client);

        $amount = new \Adyen\Model\Checkout\Amount();
        $amount->setCurrency("BRL");
        $amount->setValue(1250);

        $paymentMethod = new \Adyen\Model\Checkout\DonationPaymentMethod();
        $paymentMethod->setType("scheme");
        $paymentMethod->setEncryptedCardNumber('test_4111111111111111');
        $paymentMethod->setEncryptedExpiryMonth('test_03');
        $paymentMethod->setEncryptedExpiryYear('test_2030');
        $paymentMethod->setEncryptedSecurityCode('test_737');
        $paymentMethod->setHolderName(self::HOLDER_NAME);

        $donationPaymentRequest = new \Adyen\Model\Checkout\DonationPaymentRequest();
        $donationPaymentRequest->setAmount($amount);
        $donationPaymentRequest->setReference('12345');
        $donationPaymentRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $donationPaymentRequest->setPaymentMethod($paymentMethod);
        $donationPaymentRequest->setDonationToken("YOUR_DONATION_TOKEN");
        $donationPaymentRequest->setDonationOriginalPspReference("991559660454807J");
        $donationPaymentRequest->setDonationAccount("CHARITY_ACCOUNT");
        $donationPaymentRequest->setReturnUrl(self::RETURN_URL);
        $donationPaymentRequest->setShopperInteraction("Ecommerce");

        [$result, $statusCode, $headers] = $service->donationsWithHttpInfo($donationPaymentRequest);
        self::assertEquals('YOUR_DONATION_REFERENCE', $result->getReference());
        self::assertEquals('completed', $result->getStatus());
        self::assertEquals('1234567890', $result->getPayment()->getPspReference());
        self::assertInstanceOf(\Adyen\Model\Checkout\DonationPaymentResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successDonationsProvider
     */
    public function testDonationsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new DonationsApi($config, $client);

        $promise = $service->donationsAsync(new \Adyen\Model\Checkout\DonationPaymentRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();
        self::assertEquals('YOUR_DONATION_REFERENCE', $result->getReference());
        self::assertEquals('completed', $result->getStatus());
        self::assertEquals('1234567890', $result->getPayment()->getPspReference());
        self::assertInstanceOf(\Adyen\Model\Checkout\DonationPaymentResponse::class, $result);
    }

    /**
     * @dataProvider successDonationsProvider
     */
    public function testDonationsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $config = $this->createConfiguration();

        $service = new DonationsApi($config, $client);

        $promise = $service->donationsAsyncWithHttpInfo(new \Adyen\Model\Checkout\DonationPaymentRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();
        self::assertEquals('YOUR_DONATION_REFERENCE', $result->getReference());
        self::assertEquals('completed', $result->getStatus());
        self::assertEquals('1234567890', $result->getPayment()->getPspReference());
        self::assertInstanceOf(\Adyen\Model\Checkout\DonationPaymentResponse::class, $result);
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public static function successDonationCampaignsProvider(): array
    {
        return [
            ['tests/Resources/Checkout/donationCampaigns-success.json', 200],
        ];
    }

    /**
     * @dataProvider successDonationCampaignsProvider
     */
    public function testDonationCampaignsSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationsApi($this->createConfiguration(), $client);

        $donationCampaignsRequest = new \Adyen\Model\Checkout\DonationCampaignsRequest();
        $donationCampaignsRequest->setMerchantAccount("YOUR_MERCHANT_ACCOUNT");
        $donationCampaignsRequest->setCurrency("EUR");
        $donationCampaignsRequest->setLocale("en-US");

        [$result, $statusCode, $headers] = $service->donationCampaignsWithHttpInfo($donationCampaignsRequest);

        self::assertInstanceOf(\Adyen\Model\Checkout\DonationCampaignsResponse::class, $result);
        self::assertNotEmpty($result->getDonationCampaigns());
        self::assertEquals('DONATION_CAMPAIGN_ID', $result->getDonationCampaigns()[0]->getId());
        self::assertEquals('NONPROFIT_NAME', $result->getDonationCampaigns()[0]->getNonprofitName());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    /**
     * @dataProvider successDonationCampaignsProvider
     */
    public function testDonationCampaignsAsyncSuccessReturnsModel(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationsApi($this->createConfiguration(), $client);

        $promise = $service->donationCampaignsAsync(new \Adyen\Model\Checkout\DonationCampaignsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        $result = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\DonationCampaignsResponse::class, $result);
        self::assertNotEmpty($result->getDonationCampaigns());
        self::assertEquals('DONATION_CAMPAIGN_ID', $result->getDonationCampaigns()[0]->getId());
        self::assertEquals('NONPROFIT_NAME', $result->getDonationCampaigns()[0]->getNonprofitName());
    }

    /**
     * @dataProvider successDonationCampaignsProvider
     */
    public function testDonationCampaignsAsyncSuccessWithHttpInfo(string $jsonFile, int $httpStatus): void
    {
        $client = $this->createMockSerializerClient($jsonFile, $httpStatus);
        $service = new DonationsApi($this->createConfiguration(), $client);

        $promise = $service->donationCampaignsAsyncWithHttpInfo(new \Adyen\Model\Checkout\DonationCampaignsRequest());

        self::assertInstanceOf(PromiseInterface::class, $promise);
        [$result, $statusCode, $headers] = $promise->wait();

        self::assertInstanceOf(\Adyen\Model\Checkout\DonationCampaignsResponse::class, $result);
        self::assertNotEmpty($result->getDonationCampaigns());
        self::assertEquals('DONATION_CAMPAIGN_ID', $result->getDonationCampaigns()[0]->getId());
        self::assertEquals('NONPROFIT_NAME', $result->getDonationCampaigns()[0]->getNonprofitName());
        self::assertSame($httpStatus, $statusCode);
        self::assertEmpty($headers);
    }

    public function testDonationCampaignsOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new DonationsApi($this->createConfiguration(), $client);

        try {
            $service->donationCampaigns(
                new \Adyen\Model\Checkout\DonationCampaignsRequest()
            );
            self::fail('Expected AdyenException to be thrown');
        } catch (AdyenException $exception) {
            $this->assertForbiddenException($exception);
        }
    }

    public function testDonationCampaignsAsyncOnErrorResponseThrows(): void
    {
        $client = $this->createMockSerializerClient('tests/Resources/Checkout/payments-forbidden.json', 403);
        $service = new DonationsApi($this->createConfiguration(), $client);

        try {
            $service->donationCampaignsAsync(
                new \Adyen\Model\Checkout\DonationCampaignsRequest()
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
