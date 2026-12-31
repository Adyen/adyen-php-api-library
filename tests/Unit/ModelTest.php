<?php
/**
 * Adyen API Library for PHP
 *
 * Copyright (c) 2020 Adyen B.V.
 * This file is open source and available under the MIT license.
 * See the LICENSE file for more info.
 *
 */

namespace Adyen\Tests\Unit;

use Adyen\Model\BalanceControl\BalanceTransferRequest;
use Adyen\Model\BinLookup\BinDetail;
use Adyen\Model\BinLookup\DSPublicKeyDetail;
use Adyen\Model\BinLookup\ThreeDS2CardRangeDetail;
use Adyen\Model\BinLookup\ThreeDSAvailabilityResponse;
use Adyen\Model\Checkout\CreateCheckoutSessionRequest;
use Adyen\Model\Checkout\DeviceRenderOptions;
use Adyen\Model\Checkout\ObjectSerializer as CheckoutObjectSerializer;
use Adyen\Model\Checkout\PaymentRefundRequest;
use Adyen\Model\Checkout\PayToPaymentMethod;
use Adyen\Model\Checkout\Result;
use Adyen\Model\Checkout\ValidateShopperIdResponse;
use Adyen\Tests\Support\CapturesErrorLogTrait;
use Adyen\Tests\TestCase;

/**
 * Checks shared behavior of Mustache-generated models.
 *
 * BinLookup and Checkout provide representative models for these checks.
 */
class ModelTest extends TestCase
{
    use CapturesErrorLogTrait;

    /**
     * BinLookup getters must return the scalar values, nested models, and lists assigned by setters.
     */
    public function testSettersAndGetters()
    {
        $response = new ThreeDSAvailabilityResponse();

        $binDetails = new BinDetail();
        $binDetails->setIssuerCountry("NL");
        $response->setBinDetails($binDetails);
        $this->assertEquals($binDetails, $response->getBinDetails());

        $dsPublicKey = new DSPublicKeyDetail();
        $dsPublicKey->setBrand("visa");
        $response->setDsPublicKeys([$dsPublicKey]);
        $this->assertEquals([$dsPublicKey], $response->getDsPublicKeys());

        $response->setThreeDS1Supported(true);
        $this->assertTrue($response->getThreeDS1Supported());

        $cardRangeDetail = new ThreeDS2CardRangeDetail();
        $cardRangeDetail->setBrandCode("visa");
        $response->setThreeDS2CardRangeDetails([$cardRangeDetail]);
        $this->assertEquals([$cardRangeDetail], $response->getThreeDS2CardRangeDetails());

        $response->setThreeDS2supported(false);
        $this->assertFalse($response->getThreeDS2supported());

        $this->assertEquals('ThreeDSAvailabilityResponse', $response->getModelName());
    }

    /**
     * A generated model exposes the type, format, and property maps used by the serializer.
     */
    public function testStaticMethods()
    {
        $this->assertIsArray(ThreeDSAvailabilityResponse::openAPITypes());
        $this->assertIsArray(ThreeDSAvailabilityResponse::openAPIFormats());
        $this->assertIsArray(ThreeDSAvailabilityResponse::attributeMap());
        $this->assertIsArray(ThreeDSAvailabilityResponse::setters());
        $this->assertIsArray(ThreeDSAvailabilityResponse::getters());
    }

    /**
     * A BinLookup model supports reading, updating, and removing fields through array access.
     */
    public function testArrayAccess()
    {
        $response = new ThreeDSAvailabilityResponse();
        $response->setThreeDS1Supported(true);

        $this->assertTrue(isset($response['threeDS1Supported']));
        $this->assertTrue($response['threeDS1Supported']);

        $response['threeDS1Supported'] = false;
        $this->assertFalse($response['threeDS1Supported']);

        unset($response['threeDS1Supported']);
        $this->assertFalse(isset($response['threeDS1Supported']));
    }

    /**
     * Converting a model to an array includes its scalar fields and nested model fields.
     */
    public function testToArray()
    {
        $response = new ThreeDSAvailabilityResponse();
        $response->setThreeDS1Supported(true);
        $binDetails = new BinDetail();
        $binDetails->setIssuerCountry("NL");
        $response->setBinDetails($binDetails);

        $array = $response->toArray();
        $this->assertIsArray($array);
        $this->assertEquals(true, $array['threeDS1Supported']);
        $this->assertIsArray($array['binDetails']);
        $this->assertEquals("NL", $array['binDetails']['issuerCountry']);
    }

    /**
     * JSON serialization produces valid JSON and preserves the model's field values.
     */
    public function testJsonSerialize()
    {
        $response = new ThreeDSAvailabilityResponse();
        $response->setThreeDS1Supported(true);

        $json = json_encode($response);
        $this->assertJson($json);
        $decoded = json_decode($json, true);
        $this->assertEquals(true, $decoded['threeDS1Supported']);
    }

    /**
     * A BinLookup model can be converted to a string.
     */
    public function testToString()
    {
        $response = new ThreeDSAvailabilityResponse();
        $this->assertIsString((string)$response);
    }

    /**
     * A model's header representation is returned as a string.
     */
    public function testToHeaderValue()
    {
        $response = new ThreeDSAvailabilityResponse();
        $this->assertIsString($response->toHeaderValue());
    }

    /**
     * A child model's array must include its own fields and the inherited payment type.
     */
    public function testInheritedFieldsAreIncludedInTheArray(): void
    {
        $model = new PayToPaymentMethod(['shopperReference' => 'test-shopper']);

        self::assertSame(
            ['shopperReference' => 'test-shopper', 'type' => 'payTo'],
            $model->toArray()
        );
    }

    /**
     * Missing fields stay omitted, while explicit nulls survive construction and deserialization.
     */
    public function testMissingAndExplicitNullStayDistinct(): void
    {
        $missing = new PaymentRefundRequest();
        $explicitNull = new PaymentRefundRequest(['merchantRefundReason' => null]);

        self::assertSame([], (array) CheckoutObjectSerializer::sanitizeForSerialization($missing));
        self::assertSame(
            ['merchantRefundReason' => null],
            (array) CheckoutObjectSerializer::sanitizeForSerialization($explicitNull)
        );

        $receivedMissing = CheckoutObjectSerializer::deserialize((object) [], PaymentRefundRequest::class);
        $receivedNull = CheckoutObjectSerializer::deserialize(
            (object) ['merchantRefundReason' => null],
            PaymentRefundRequest::class
        );

        self::assertSame([], (array) CheckoutObjectSerializer::sanitizeForSerialization($receivedMissing));
        self::assertSame(
            ['merchantRefundReason' => null],
            (array) CheckoutObjectSerializer::sanitizeForSerialization($receivedNull)
        );
    }

    /**
     * Explicit null survives array conversion until the field is removed.
     */
    public function testExplicitNullSurvivesArrayRoundTrip(): void
    {
        $model = new PaymentRefundRequest(['merchantRefundReason' => null]);

        self::assertSame(
            ['merchantRefundReason' => null],
            $model->toArray()
        );

        $rebuilt = new PaymentRefundRequest($model->toArray());

        self::assertSame(json_encode($model), json_encode($rebuilt));

        unset($model['merchantRefundReason']);

        self::assertSame([], $model->toArray());
    }

    /**
     * A setter can replace repeated null assignments with a value and clear null tracking.
     */
    public function testSetterCanReplaceRepeatedNullsWithAValue(): void
    {
        $model = new PaymentRefundRequest(['merchantRefundReason' => null]);
        $model->setMerchantRefundReason(null);
        $model->setMerchantRefundReason(null);
        $model->setMerchantRefundReason(PaymentRefundRequest::MERCHANT_REFUND_REASON_OTHER);

        self::assertFalse($model->isNullableSetToNull('merchantRefundReason'));
        self::assertSame(
            ['merchantRefundReason' => PaymentRefundRequest::MERCHANT_REFUND_REASON_OTHER],
            (array) CheckoutObjectSerializer::sanitizeForSerialization($model)
        );
    }

    /**
     * Array assignment can store an explicit null and then replace it with a value.
     */
    public function testArrayAccessCanUpdateANullableField(): void
    {
        $model = new PaymentRefundRequest();
        $model['merchantRefundReason'] = null;

        self::assertSame(
            ['merchantRefundReason' => null],
            (array) CheckoutObjectSerializer::sanitizeForSerialization($model)
        );

        $model['merchantRefundReason'] = PaymentRefundRequest::MERCHANT_REFUND_REASON_OTHER;

        self::assertFalse($model->isNullableSetToNull('merchantRefundReason'));
        self::assertSame(
            ['merchantRefundReason' => PaymentRefundRequest::MERCHANT_REFUND_REASON_OTHER],
            (array) CheckoutObjectSerializer::sanitizeForSerialization($model)
        );
    }

    /**
     * Removing a field keeps its getter usable and omits the field from the request.
     */
    public function testUnsetKeepsTheModelReadable(): void
    {
        $model = new PaymentRefundRequest(['merchantRefundReason' => null]);

        unset($model['merchantRefundReason']);

        self::assertNull($model->getMerchantRefundReason());
        self::assertSame([], (array) CheckoutObjectSerializer::sanitizeForSerialization($model));
    }

    /**
     * A known scalar enum keeps its value through serialization and deserialization.
     */
    public function testKnownScalarEnumValueIsPreserved(): void
    {
        $model = new CreateCheckoutSessionRequest();
        $model->setMode(CreateCheckoutSessionRequest::MODE_HOSTED);
        $serialized = CheckoutObjectSerializer::sanitizeForSerialization($model);
        $received = CheckoutObjectSerializer::deserialize($serialized, CreateCheckoutSessionRequest::class);

        self::assertSame(CreateCheckoutSessionRequest::MODE_HOSTED, $serialized->mode);
        self::assertSame(CreateCheckoutSessionRequest::MODE_HOSTED, $received->getMode());
    }

    /**
     * An array of known enum values keeps every entry through serialization and deserialization.
     */
    public function testKnownArrayEnumValuesArePreserved(): void
    {
        $values = [DeviceRenderOptions::SDK_UI_TYPE_TEXT, DeviceRenderOptions::SDK_UI_TYPE_SINGLE_SELECT];
        $model = new DeviceRenderOptions();
        $model->setSdkUiType($values);
        $serialized = CheckoutObjectSerializer::sanitizeForSerialization($model);
        $received = CheckoutObjectSerializer::deserialize($serialized, DeviceRenderOptions::class);

        self::assertSame($values, $serialized->sdkUiType);
        self::assertSame($values, $received->getSdkUiType());
    }

    /**
     * A received known standalone enum value is preserved when serialized.
     */
    public function testKnownStandaloneEnumValueIsPreserved(): void
    {
        $received = CheckoutObjectSerializer::deserialize(
            (object) ['result' => Result::VALID],
            ValidateShopperIdResponse::class
        );

        self::assertSame(Result::VALID, $received->getResult());
        self::assertSame(Result::VALID, CheckoutObjectSerializer::sanitizeForSerialization($received)->result);
    }

    /**
     * An unknown scalar enum value is preserved, with one warning when set and one when received.
     */
    public function testUnknownScalarEnumIsPreservedAndWarns(): void
    {
        $warnings = $this->captureErrorLog(function (): void {
            $model = new CreateCheckoutSessionRequest();
            $model->setMode('future-mode');
            $serialized = CheckoutObjectSerializer::sanitizeForSerialization($model);
            $received = CheckoutObjectSerializer::deserialize($serialized, CreateCheckoutSessionRequest::class);

            self::assertSame('future-mode', $serialized->mode);
            self::assertSame('future-mode', $received->getMode());
        });

        self::assertStringContainsString('mode: unexpected enum value', $warnings);
        self::assertSame(2, substr_count($warnings, 'unexpected enum value'));
    }

    /**
     * A list given to a single-value enum property is kept and sent as is, with a warning.
     */
    public function testListInSingleValueEnumWarns(): void
    {
        $this->skipUnlessEnumChecksAreGenerated();
        $warnings = $this->captureErrorLog(function (): void {
            $model = new CreateCheckoutSessionRequest();
            $model->setMode([CreateCheckoutSessionRequest::MODE_HOSTED]);

            self::assertSame(
                [CreateCheckoutSessionRequest::MODE_HOSTED],
                CheckoutObjectSerializer::sanitizeForSerialization($model)->mode
            );
        });

        self::assertSame(1, substr_count($warnings, 'CreateCheckoutSessionRequest.mode: unexpected enum value array'));
    }

    /**
     * An enum array preserves known and unknown values, warning only for unknown entries.
     */
    public function testUnknownArrayEnumIsPreservedAndWarns(): void
    {
        $values = [DeviceRenderOptions::SDK_UI_TYPE_TEXT, 'future-ui-type'];
        $warnings = $this->captureErrorLog(function () use ($values): void {
            $model = new DeviceRenderOptions();
            $model->setSdkUiType($values);
            $serialized = CheckoutObjectSerializer::sanitizeForSerialization($model);
            $received = CheckoutObjectSerializer::deserialize($serialized, DeviceRenderOptions::class);

            self::assertSame($values, $serialized->sdkUiType);
            self::assertSame($values, $received->getSdkUiType());
        });

        self::assertStringContainsString('sdkUiType: unexpected enum value', $warnings);
        self::assertSame(2, substr_count($warnings, 'unexpected enum value'));
    }

    /**
     * An unknown standalone enum value is preserved during deserialization and serialization, with a warning.
     */
    public function testUnknownStandaloneEnumIsPreservedAndWarns(): void
    {
        $warnings = $this->captureErrorLog(function (): void {
            $received = CheckoutObjectSerializer::deserialize(
                (object) ['result' => 'FUTURE_RESULT'],
                ValidateShopperIdResponse::class
            );
            $serialized = CheckoutObjectSerializer::sanitizeForSerialization($received);

            self::assertSame('FUTURE_RESULT', $received->getResult());
            self::assertSame('FUTURE_RESULT', $serialized->result);
        });

        self::assertStringContainsString('unexpected enum value', $warnings);
    }

    /**
     * Every way of setting an unknown enum value keeps it and warns once; sending it or encoding it as JSON does not warn again.
     */
    public function testUnknownEnumValueWarnsOnceWhenSet(): void
    {
        $this->skipUnlessEnumChecksAreGenerated();
        $ways = [
            'constructor' => fn () => new CreateCheckoutSessionRequest(['mode' => 'future-mode']),
            'arrayAccess' => function (): CreateCheckoutSessionRequest {
                $model = new CreateCheckoutSessionRequest();
                $model['mode'] = 'future-mode';
                return $model;
            },
            'setter' => fn () => (new CreateCheckoutSessionRequest())->setMode('future-mode'),
            'standaloneSetter' => fn () => (new ValidateShopperIdResponse())->setResult('FUTURE_RESULT'),
        ];

        foreach ($ways as $way => $create) {
            $model = null;
            $setWarnings = $this->captureErrorLog(function () use ($create, &$model): void {
                $model = $create();
            });
            $sendWarnings = $this->captureErrorLog(function () use ($model): void {
                CheckoutObjectSerializer::sanitizeForSerialization($model);
                json_encode($model);
                (string) $model;
            });

            self::assertSame(1, substr_count($setWarnings, 'unexpected enum value'), $way);
            self::assertSame('', $sendWarnings, $way);
        }

        $model = null;
        $warning = $this->captureErrorLog(function () use (&$model): void {
            $model = (new CreateCheckoutSessionRequest())->setMode('future-mode');
        });
        self::assertStringContainsString(
            "CreateCheckoutSessionRequest.mode: unexpected enum value 'future-mode' - Supported values are [embedded, hosted]",
            $warning
        );
        self::assertSame('future-mode', $model->getMode());
    }

    /**
     * Known enum values are sent and received without warnings.
     */
    public function testKnownEnumValuesDoNotWarn(): void
    {
        $warnings = $this->captureErrorLog(function (): void {
            $request = (new CreateCheckoutSessionRequest())->setMode(CreateCheckoutSessionRequest::MODE_EMBEDDED);
            CheckoutObjectSerializer::deserialize(
                CheckoutObjectSerializer::sanitizeForSerialization($request),
                CreateCheckoutSessionRequest::class
            );
            $response = (new ValidateShopperIdResponse())->setResult(Result::VALID);
            CheckoutObjectSerializer::deserialize(
                CheckoutObjectSerializer::sanitizeForSerialization($response),
                ValidateShopperIdResponse::class
            );
        });

        self::assertSame('', $warnings);
    }

    /**
     * Lists and maps of standalone enums keep unknown items and warn once per unknown item, when set and when received.
     */
    public function testStandaloneEnumListsWarnPerUnknownItem(): void
    {
        $this->skipUnlessEnumChecksAreGenerated();
        $list = [Result::VALID, 'FUTURE_ONE', 'FUTURE_TWO'];
        $map = ['first' => Result::INVALID, 'second' => 'FUTURE_ONE'];

        // No spec has a list or map of standalone enums yet, so these retype a real model's field.
        $listModel = new class extends ValidateShopperIdResponse {
            public static function openAPITypes(): array
            {
                return ['result' => '\Adyen\Model\Checkout\Result[]'] + parent::openAPITypes();
            }
        };
        $mapModel = new class extends ValidateShopperIdResponse {
            public static function openAPITypes(): array
            {
                return ['result' => 'array<string,\Adyen\Model\Checkout\Result>'] + parent::openAPITypes();
            }
        };

        $warnings = $this->captureErrorLog(function () use ($list, $map, $listModel, $mapModel): void {
            $received = CheckoutObjectSerializer::deserialize(
                json_decode(json_encode(CheckoutObjectSerializer::sanitizeForSerialization($listModel->setResult($list)))),
                get_class($listModel)
            );
            self::assertSame($list, $received->getResult());

            $received = CheckoutObjectSerializer::deserialize(
                json_decode(json_encode(CheckoutObjectSerializer::sanitizeForSerialization($mapModel->setResult($map)))),
                get_class($mapModel)
            );
            self::assertSame($map, $received->getResult());
        });

        self::assertSame(4, substr_count($warnings, "ValidateShopperIdResponse.result: unexpected enum value 'FUTURE_ONE'"));
        self::assertSame(2, substr_count($warnings, "ValidateShopperIdResponse.result: unexpected enum value 'FUTURE_TWO'"));
        self::assertSame(6, substr_count($warnings, 'unexpected enum value'));
    }

    /**
     * A number enum keeps its values as numbers when sent and received, and warns like a string enum when set and received.
     */
    public function testNumberEnumKeepsNumbersAndWarnsOnUnknownValues(): void
    {
        $this->skipUnlessEnumChecksAreGenerated();
        // No spec has a number enum yet, so this turns a real model's field into an inline integer enum.
        $model = new class extends ValidateShopperIdResponse {
            public static function openAPITypes(): array
            {
                return ['result' => 'int'] + parent::openAPITypes();
            }

            public function getResultAllowableValues(): array
            {
                return [1, 2];
            }
        };

        $warnings = $this->captureErrorLog(function () use ($model): void {
            $received = CheckoutObjectSerializer::deserialize(
                json_decode(json_encode(CheckoutObjectSerializer::sanitizeForSerialization($model->setResult(2)))),
                get_class($model)
            );
            self::assertSame(2, $received->getResult());

            $sent = CheckoutObjectSerializer::sanitizeForSerialization($model->setResult(7));
            $received = CheckoutObjectSerializer::deserialize(json_decode(json_encode($sent)), get_class($model));
            self::assertSame(7, $sent->result);
            self::assertSame(7, $received->getResult());
        });

        self::assertSame(
            2,
            substr_count($warnings, 'ValidateShopperIdResponse.result: unexpected enum value 7 - Supported values are [1, 2]')
        );
        self::assertSame(2, substr_count($warnings, 'unexpected enum value'));
    }

    /**
     * An unexpected value is logged on one line, with control characters escaped and long values shortened.
     */
    public function testUnexpectedValueIsLoggedOnOneShortLine(): void
    {
        $this->skipUnlessEnumChecksAreGenerated();
        $value = "future\nCreateCheckoutSessionRequest.mode: forged line " . str_repeat('x', 500);

        $warnings = $this->captureErrorLog(function () use ($value): void {
            $sent = CheckoutObjectSerializer::sanitizeForSerialization(new CreateCheckoutSessionRequest(['mode' => $value]));
            self::assertSame($value, $sent->mode);
        });

        self::assertSame(1, substr_count($warnings, "\n"));
        self::assertStringContainsString("unexpected enum value 'future\\nCreateCheckoutSessionRequest.mode: forged", $warnings);
        self::assertStringContainsString("xxx... - Supported values are [embedded, hosted]", $warnings);
        self::assertLessThan(300, strlen($warnings));
    }

    /**
     * The committed models are regenerated separately from the templates; until then they lack the enum checks.
     */
    private function skipUnlessEnumChecksAreGenerated(): void
    {
        if (!method_exists(CheckoutObjectSerializer::class, 'warnOnUnknownEnumValues')) {
            self::markTestSkipped('Needs Checkout models generated from the current templates.');
        }
    }

    /**
     * Each model field has a JSON_PROPERTY_* constant holding its JSON field name.
     */
    public function testFieldNameConstantsMatchTheModelFields(): void
    {
        self::assertSame('fromMerchant', BalanceTransferRequest::JSON_PROPERTY_FROM_MERCHANT);
        self::assertSame('toMerchant', BalanceTransferRequest::JSON_PROPERTY_TO_MERCHANT);

        $constants = array_filter(
            (new \ReflectionClass(BalanceTransferRequest::class))->getConstants(),
            static fn (string $name): bool => str_starts_with($name, 'JSON_PROPERTY_'),
            ARRAY_FILTER_USE_KEY
        );
        $fieldNames = array_values(BalanceTransferRequest::attributeMap());
        $constantValues = array_values($constants);
        sort($fieldNames);
        sort($constantValues);

        self::assertSame($fieldNames, $constantValues);
    }

    /**
     * Field-name constants can replace string keys when building and reading a model.
     */
    public function testFieldNameConstantsWorkAsArrayKeys(): void
    {
        $model = new BalanceTransferRequest([
            BalanceTransferRequest::JSON_PROPERTY_FROM_MERCHANT => 'MerchantA',
            BalanceTransferRequest::JSON_PROPERTY_REFERENCE => 'transfer-123',
        ]);

        self::assertSame('MerchantA', $model->getFromMerchant());
        self::assertSame('transfer-123', $model[BalanceTransferRequest::JSON_PROPERTY_REFERENCE]);
        self::assertArrayHasKey(BalanceTransferRequest::JSON_PROPERTY_FROM_MERCHANT, $model->toArray());
    }
}
