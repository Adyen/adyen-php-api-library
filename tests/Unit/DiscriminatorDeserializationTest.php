<?php

namespace Adyen\Tests\Unit;

use Adyen\Model\Checkout\CheckoutPaymentMethod;
use Adyen\Model\Checkout\CheckoutRedirectAction;
use Adyen\Model\Checkout\CheckoutThreeDS2Action;
use Adyen\Model\Checkout\CreateCheckoutSessionRequest;
use Adyen\Model\Checkout\ObjectSerializer as CheckoutObjectSerializer;
use Adyen\Model\Checkout\PaymentDetailsResponseAction;
use Adyen\Model\Checkout\PaymentResponseAction;
use Adyen\Model\Checkout\PayToPaymentMethod;
use Adyen\Model\Checkout\ShopperIdPaymentMethod;
use Adyen\Model\ConfigurationWebhooks\MandateBankAccountAccountIdentification;
use Adyen\Model\ConfigurationWebhooks\ObjectSerializer as ConfigurationWebhooksObjectSerializer;
use Adyen\Model\ConfigurationWebhooks\UKLocalMandateAccountIdentification;
use Adyen\Model\TransferWebhooks\IbanAccountIdentification;
use Adyen\Model\TransferWebhooks\TransferNotificationRequest;
use Adyen\Tests\Support\CapturesErrorLogTrait;
use PHPUnit\Framework\TestCase;

/**
 * Regression tests for discriminator-based deserialization: a payload with a
 * discriminator (`type`) must deserialize into the mapped variant model so
 * that variant fields are preserved, and variant models must default to a
 * valid wire type on construction.
 */
class DiscriminatorDeserializationTest extends TestCase
{
    use CapturesErrorLogTrait;

    // allOf subtype: wire type "payTo" dispatches to the mapped subtype.
    public function testDeserializesAllOfSubtypeToPayToPaymentMethod(): void
    {
        $payload = json_decode('{"type":"payTo","shopperReference":"shopper-ref-123"}');

        $result = CheckoutObjectSerializer::deserialize($payload, ShopperIdPaymentMethod::class);

        $this->assertInstanceOf(PayToPaymentMethod::class, $result);
        $this->assertSame('shopper-ref-123', $result->getShopperReference());
        $this->assertSame('payTo', $result->getType());
    }

    // Inline oneOf union: "ukLocal" dispatches to the variant carrying sortCode.
    public function testDeserializesInlineUnionToUkLocalMandateAccountIdentification(): void
    {
        $payload = json_decode(
            '{"type":"ukLocal","accountNumber":"12345678","sortCode":"40-00-04"}'
        );

        $result = ConfigurationWebhooksObjectSerializer::deserialize(
            $payload,
            MandateBankAccountAccountIdentification::class
        );

        $this->assertInstanceOf(UKLocalMandateAccountIdentification::class, $result);
        $this->assertSame('12345678', $result->getAccountNumber());
        $this->assertSame('40-00-04', $result->getSortCode());
        $this->assertSame('ukLocal', $result->getType());
    }

    // oneOf action union: "redirect" dispatches to CheckoutRedirectAction.
    public function testDeserializesActionUnionToRedirectAction(): void
    {
        $payload = json_decode(
            '{"type":"redirect","paymentMethodType":"scheme","method":"GET",'
            . '"url":"https://checkout-test.adyen.com/redirect"}'
        );

        $result = CheckoutObjectSerializer::deserialize($payload, PaymentResponseAction::class);

        $this->assertInstanceOf(CheckoutRedirectAction::class, $result);
        $this->assertSame('https://checkout-test.adyen.com/redirect', $result->getUrl());
        $this->assertSame('redirect', $result->getType());
    }

    // oneOf action union: "threeDS2" dispatches to CheckoutThreeDS2Action.
    public function testDeserializesActionUnionToThreeDs2Action(): void
    {
        $payload = json_decode(
            '{"type":"threeDS2","paymentMethodType":"scheme","token":"three-ds-token"}'
        );

        $result = CheckoutObjectSerializer::deserialize($payload, PaymentDetailsResponseAction::class);

        $this->assertInstanceOf(CheckoutThreeDS2Action::class, $result);
        $this->assertSame('three-ds-token', $result->getToken());
        $this->assertSame('threeDS2', $result->getType());
    }

    // Round-trip: discriminator value and variant fields survive re-serialization.
    public function testRoundTripKeepsDiscriminatorValueAndFields(): void
    {
        $payload = json_decode(
            '{"type":"ukLocal","accountNumber":"12345678","sortCode":"40-00-04"}'
        );

        $result = ConfigurationWebhooksObjectSerializer::deserialize(
            $payload,
            MandateBankAccountAccountIdentification::class
        );

        $json = json_encode(
            ConfigurationWebhooksObjectSerializer::sanitizeForSerialization($result)
        );
        $decoded = json_decode((string) $json, true);

        $this->assertSame('ukLocal', $decoded['type']);
        $this->assertSame('12345678', $decoded['accountNumber']);
        $this->assertSame('40-00-04', $decoded['sortCode']);
    }

    // Unknown wire value on an interface union returns the raw array and logs a warning.
    public function testUnknownDiscriminatorValueBehavior(): void
    {
        $payload = json_decode('{"type":"someFutureType","accountNumber":"12345678"}');

        $log = $this->captureErrorLog(function () use ($payload, &$result) {
            $result = ConfigurationWebhooksObjectSerializer::deserialize(
                $payload,
                MandateBankAccountAccountIdentification::class
            );
        });

        $this->assertSame(['type' => 'someFutureType', 'accountNumber' => '12345678'], $result);
        $this->assertStringContainsString(MandateBankAccountAccountIdentification::class, $log);
    }

    // Missing wire value on an interface union returns the raw array and logs a warning.
    public function testMissingDiscriminatorValueBehavior(): void
    {
        $payload = json_decode('{"accountNumber":"12345678"}');

        $log = $this->captureErrorLog(function () use ($payload, &$result) {
            $result = ConfigurationWebhooksObjectSerializer::deserialize(
                $payload,
                MandateBankAccountAccountIdentification::class
            );
        });

        $this->assertSame(['accountNumber' => '12345678'], $result);
        $this->assertStringContainsString(MandateBankAccountAccountIdentification::class, $log);
    }

    // Cross-namespace dispatch: nested TransferWebhooks models resolve correctly
    // through a ConfigurationWebhooks serializer.
    public function testNestedCrossNamespaceDispatchPreservesVariantFields(): void
    {
        $payload = json_decode(
            '{"type":"balancePlatform.transfer.created","environment":"test",'
            . '"data":{"id":"2WT1N05XXY7P9XH9","counterparty":{"bankAccount":'
            . '{"accountIdentification":{"type":"iban","iban":"NL91ABNA0417164300"}}}}}'
        );

        $result = ConfigurationWebhooksObjectSerializer::deserialize(
            $payload,
            TransferNotificationRequest::class
        );

        $identification = $result->getData()
            ->getCounterparty()
            ->getBankAccount()
            ->getAccountIdentification();

        $this->assertSame(IbanAccountIdentification::class, get_class($identification));
        $this->assertSame('NL91ABNA0417164300', $identification->getIban());
        $this->assertSame('iban', $identification->getType());
    }

    // allOf subtype constructed without a type: it defaults to its mapped
    // wire value, not to its class name.
    public function testVariantModelDefaultsToMappedWireValue(): void
    {
        $model = new PayToPaymentMethod();

        $this->assertSame('payTo', $model->getType());
    }

    // Standalone variant constructed without a type: the spec default for
    // `type` is honored.
    public function testVariantModelDefaultsToSpecDefaultValue(): void
    {
        $model = new UKLocalMandateAccountIdentification();

        $this->assertSame('ukLocal', $model->getType());
    }

    // Concrete allOf base models carry no default type: neither a class name
    // nor an internal generator name.
    public function testAllOfBaseModelHasNoDefaultType(): void
    {
        $this->assertNull((new ShopperIdPaymentMethod())->getType());
    }

    /**
     * @dataProvider unsupportedCheckoutPaymentMethodProvider
     */
    public function testGeneratedCheckoutPaymentMethodReturnsRawDataForUnmappedDiscriminators(
        string $paymentMethodJson,
        string $expectedLogFragment
    ): void {
        $log = $this->captureErrorLog(function () use ($paymentMethodJson, &$result) {
            $result = CheckoutObjectSerializer::deserialize(
                json_decode($paymentMethodJson),
                CheckoutPaymentMethod::class
            );
        });

        $this->assertSame(json_decode($paymentMethodJson, true), $result);
        $this->assertStringContainsString(CheckoutPaymentMethod::class, $log);
        $this->assertStringContainsString($expectedLogFragment, $log);
    }

    public static function unsupportedCheckoutPaymentMethodProvider(): array
    {
        return [
            'unknown discriminator value' => ['{"type":"unknown_future_method"}', "value 'unknown_future_method'"],
            'missing discriminator' => ['{"encryptedCardNumber":"test"}', 'value NULL'],
            'non-string discriminator' => ['{"type":123}', "value '123'"],
            'boolean discriminator' => ['{"type":false}', 'value false'],
        ];
    }

    // Explicit null is preserved instead of being replaced by the spec
    // default; the default only applies when the field is omitted.
    public function testExplicitNullOverridesSpecDefault(): void
    {
        $this->assertSame('embedded', (new CreateCheckoutSessionRequest())->getMode());
        $this->assertNull((new CreateCheckoutSessionRequest(['mode' => null]))->getMode());
    }
}
