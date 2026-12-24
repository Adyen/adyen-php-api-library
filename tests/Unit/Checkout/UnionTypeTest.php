<?php
/**
 * Adyen API Library for PHP
 *
 * Copyright (c) 2020 Adyen B.V.
 * This file is open source and available under the MIT license.
 * See the LICENSE file for more info.
 *
 */

namespace Adyen\Tests\Unit\Checkout;

use Adyen\Model\Checkout\CardDetails;
use Adyen\Model\Checkout\CardDonations;
use Adyen\Model\Checkout\CheckoutPaymentMethod;
use Adyen\Model\Checkout\CheckoutRedirectAction;
use Adyen\Model\Checkout\CheckoutThreeDS2Action;
use Adyen\Model\Checkout\DonationPaymentMethod;
use Adyen\Model\Checkout\ModelInterface;
use Adyen\Model\Checkout\ObjectSerializer as CheckoutObjectSerializer;
use Adyen\Model\Checkout\PaymentDetailsResponseAction;
use Adyen\Model\Checkout\PaymentResponse;
use Adyen\Model\Checkout\PaymentResponseAction;
use PHPUnit\Framework\TestCase;

/**
 * Checks concrete models, fallback handling, and JSON serialization for Checkout unions.
 */
class UnionTypeTest extends TestCase
{
    /**
     * Union fallback models retain the shared model contract.
     */
    public function testUnionFallbackModelsImplementModelInterface(): void
    {
        foreach ([
            PaymentResponseAction::class,
            PaymentDetailsResponseAction::class,
            CheckoutPaymentMethod::class,
            DonationPaymentMethod::class,
        ] as $model) {
            self::assertTrue(is_a($model, ModelInterface::class, true));
            self::assertTrue(is_a($model, \ArrayAccess::class, true));
            self::assertTrue(is_a($model, \JsonSerializable::class, true));
            self::assertTrue(method_exists($model, 'toArray'));
        }
    }

    /**
     * A received redirect exposes its URL directly and preserves the JSON.
     */
    public function testRedirectActionUsesConcreteModelAndPreservesJson(): void
    {
        $data = (object) ['action' => (object) ['type' => 'redirect', 'url' => 'https://example.com']];
        $response = CheckoutObjectSerializer::deserialize($data, PaymentResponse::class);
        $action = $response->getAction();

        self::assertInstanceOf(CheckoutRedirectAction::class, $action);
        self::assertSame('https://example.com', $action->getUrl());
        self::assertEquals($data, CheckoutObjectSerializer::sanitizeForSerialization($response));
        self::assertSame(
            '\Adyen\Model\Checkout\PaymentResponseAction',
            PaymentResponse::openAPITypes()['action']
        );
    }

    /**
     * Unknown and missing action types come back as raw arrays with a logged warning once
     * PaymentResponseAction is an interface, and fall back to the concrete union class before regeneration.
     */
    public function testUnknownAndMissingActionsHandleUnmappedTypes(): void
    {
        foreach ([(object) ['type' => 'future-action'], (object) []] as $data) {
            if (interface_exists(PaymentResponseAction::class)) {
                $log = $this->captureErrorLog(function () use ($data, &$action) {
                    $action = CheckoutObjectSerializer::deserialize($data, PaymentResponseAction::class);
                });

                self::assertSame((array) $data, $action);
                self::assertStringContainsString(PaymentResponseAction::class, $log);
            } else {
                $action = CheckoutObjectSerializer::deserialize($data, PaymentResponseAction::class);

                self::assertInstanceOf(PaymentResponseAction::class, $action);
                self::assertEquals($data, CheckoutObjectSerializer::sanitizeForSerialization($action));
            }
        }
    }

    /**
     * An action type added to the API after this release does not break the payment response,
     * and its data is passed through unchanged.
     */
    public function testUnknownActionInPaymentResponseIsKeptAsArray(): void
    {
        if (!interface_exists(PaymentResponseAction::class)) {
            self::markTestSkipped('PaymentResponseAction is not yet generated as an interface');
        }

        $json = '{"action":{"type":"future-action","url":"https://example.com","data":{"MD":"abc"}},'
            . '"resultCode":"RedirectShopper"}';
        $log = $this->captureErrorLog(function () use ($json, &$response) {
            $response = CheckoutObjectSerializer::deserialize(json_decode($json), PaymentResponse::class);
        });

        self::assertStringContainsString(PaymentResponseAction::class, $log);
        self::assertStringContainsString("'future-action'", $log);
        self::assertSame('RedirectShopper', $response->getResultCode());
        self::assertSame('future-action', $response->getAction()['type']);
        self::assertSame('abc', $response->getAction()['data']['MD']);
        self::assertSame(
            $json,
            json_encode(CheckoutObjectSerializer::sanitizeForSerialization($response), JSON_UNESCAPED_SLASHES)
        );
    }

    /**
     * Both response-action unions deserialize a 3DS action into the same concrete model.
     */
    public function testThreeDSActionDeserializesFromBothResponseUnionTypes(): void
    {
        $data = (object) ['type' => 'threeDS2'];

        foreach ([PaymentResponseAction::class, PaymentDetailsResponseAction::class] as $type) {
            $action = CheckoutObjectSerializer::deserialize($data, $type);

            self::assertInstanceOf(CheckoutThreeDS2Action::class, $action);
            self::assertSame('threeDS2', $action->getType());
            self::assertEquals($data, CheckoutObjectSerializer::sanitizeForSerialization($action));
        }
    }

    /**
     * A received card payment method exposes its card data directly and preserves the JSON.
     */
    public function testPaymentMethodUsesConcreteCardDetails(): void
    {
        $data = (object) ['type' => 'scheme', 'encryptedCardNumber' => 'test-card'];
        $method = CheckoutObjectSerializer::deserialize($data, CheckoutPaymentMethod::class);

        self::assertInstanceOf(CardDetails::class, $method);
        self::assertSame('test-card', $method->getEncryptedCardNumber());
        self::assertEquals($data, CheckoutObjectSerializer::sanitizeForSerialization($method));
    }

    /**
     * A received donation payment method uses its concrete model and preserves inherited card data.
     */
    public function testDonationPaymentMethodUsesConcreteCardDonations(): void
    {
        $data = (object) ['type' => 'scheme', 'encryptedCardNumber' => 'test-card'];
        $method = CheckoutObjectSerializer::deserialize($data, DonationPaymentMethod::class);

        self::assertInstanceOf(CardDonations::class, $method);
        self::assertSame('test-card', $method->getEncryptedCardNumber());
        self::assertEquals($data, CheckoutObjectSerializer::sanitizeForSerialization($method));
    }

    private function captureErrorLog(callable $operation): string
    {
        $originalErrorLog = (string) ini_get('error_log');
        $log = tempnam(sys_get_temp_dir(), 'adyen-union-');
        self::assertIsString($log);

        try {
            ini_set('error_log', $log);
            $operation();

            return (string) file_get_contents($log);
        } finally {
            ini_set('error_log', $originalErrorLog);
            unlink($log);
        }
    }
}
