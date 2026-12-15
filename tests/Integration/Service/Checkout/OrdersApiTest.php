<?php

namespace Adyen\Tests\Integration\Service\Checkout;

use Adyen\Model\Checkout\Amount;
use Adyen\Model\Checkout\CancelOrderRequest;
use Adyen\Model\Checkout\CancelOrderResponse;
use Adyen\Model\Checkout\CreateOrderRequest;
use Adyen\Model\Checkout\CreateOrderResponse;
use Adyen\Model\Checkout\EncryptedOrderData;
use Adyen\Tests\Integration\BaseIntegrationTestCase;
use Adyen\Service\Checkout\OrdersApi;
use Throwable;

/**
 * Checkout partial-payment OrdersApi lifecycle tests (create and cancel).
 */
class OrdersApiTest extends BaseIntegrationTestCase
{
    /**
     * Creates a partial-payment Checkout order on TEST and verifies cancelling it with its order data.
     */
    public function testCreateAndCancelOrder(): void
    {
        $config = $this->getIntegrationConfig();
        $ordersApi = new OrdersApi($this->getCheckoutConfiguration());

        $reference = $this->uniqueReference('checkout-order');
        $amount = (new Amount())->setCurrency('EUR')->setValue(2000);

        $createRequest = (new CreateOrderRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setAmount($amount)
            ->setReference($reference);

        try {
            $createResponse = $ordersApi->orders($createRequest, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.orders', $exception);
            return;
        }

        $this->assertInstanceOf(CreateOrderResponse::class, $createResponse);
        $this->assertNotNull($createResponse->getPspReference());
        $this->assertNotSame('', trim($createResponse->getPspReference()));
        $this->assertNotNull($createResponse->getOrderData());
        $this->assertNotSame('', trim($createResponse->getOrderData()));

        $orderData = (new EncryptedOrderData())
            ->setPspReference($createResponse->getPspReference())
            ->setOrderData($createResponse->getOrderData());

        $cancelRequest = (new CancelOrderRequest())
            ->setMerchantAccount($config->getMerchantAccount())
            ->setOrder($orderData);

        try {
            $cancelResponse = $ordersApi->cancelOrder($cancelRequest, $this->createRequestOptions());
        } catch (Throwable $exception) {
            $this->failWithSanitizedException('Checkout.cancelOrder', $exception);
            return;
        }

        $this->assertInstanceOf(CancelOrderResponse::class, $cancelResponse);
        $this->assertSame(CancelOrderResponse::RESULT_CODE_RECEIVED, $cancelResponse->getResultCode());
        $this->assertNotNull($cancelResponse->getPspReference());
        $this->assertNotSame('', trim($cancelResponse->getPspReference()));
    }
}
