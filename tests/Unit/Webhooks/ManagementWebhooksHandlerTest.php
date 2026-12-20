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

namespace Adyen\Tests\Unit\Webhooks;

use Adyen\Model\ManagementWebhooks\AccountCapabilityData;
use Adyen\Model\ManagementWebhooks\ManagementWebhooksHandler;
use Adyen\Model\ManagementWebhooks\MerchantCreatedNotificationRequest;
use Adyen\Model\ManagementWebhooks\MerchantUpdatedNotificationRequest;
use Adyen\Model\ManagementWebhooks\MidServiceNotificationData;
use Adyen\Model\ManagementWebhooks\PaymentMethodCreatedNotificationRequest;
use Adyen\Model\ManagementWebhooks\PaymentMethodRequestRemovedNotificationRequest;
use Adyen\Model\ManagementWebhooks\PaymentMethodScheduledForRemovalNotificationRequest;
use Adyen\Model\ManagementWebhooks\TerminalBoardingNotificationRequest;
use Adyen\Model\ManagementWebhooks\TerminalSettingsData;
use Adyen\Model\ManagementWebhooks\TerminalSettingsNotificationRequest;
use DateTime;

/**
 * Tests the generated ManagementWebhooksHandler against its webhook payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The rejection scenarios live in the shared
 * base class.
 */
class ManagementWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    private const FIXTURES_DIR = __DIR__ . '/../../Resources/Webhooks/';

    protected static function handlerClass(): string
    {
        return ManagementWebhooksHandler::class;
    }

    public function testPaymentMethodCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                PaymentMethodCreatedNotificationRequest::TYPE_PAYMENT_METHOD_CREATED,
                'management-webhook-payment-method-created.json'
            )
            ->whenCalling('getPaymentMethodCreatedNotificationRequest')
            ->expectModel(PaymentMethodCreatedNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.id', 'PM1234567890000000')
            ->expectField('data.merchantId', 'MERCHANT_ACCOUNT')
            ->expectField('data.storeId', 'ST322LJ00000000000')
            ->expectField('data.type', 'visa')
            ->expectField('data.status', MidServiceNotificationData::STATUS_SUCCESS)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testMerchantCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                MerchantCreatedNotificationRequest::TYPE_MERCHANT_CREATED,
                'management-webhook-merchant-created.json'
            )
            ->whenCalling('getMerchantCreatedNotificationRequest')
            ->expectModel(MerchantCreatedNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.merchantId', 'MC3224X22322535GH8D537TJR')
            ->expectField('data.companyId', 'YOUR_COMPANY_ID')
            ->expectField('data.status', 'PreActive')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.merchantId');
    }

    public function testMerchantCreatedDeserializesCapabilitiesAndDate(): void
    {
        $webhook = (new ManagementWebhooksHandler($this->fixture('management-webhook-merchant-created.json')))
            ->getMerchantCreatedNotificationRequest();

        self::assertInstanceOf(MerchantCreatedNotificationRequest::class, $webhook);
        self::assertEquals(new DateTime('2022-08-12T10:50:01+02:00'), $webhook->getCreatedAt());

        $capability = $webhook->getData()->getCapabilities()['sendToTransferInstrument'];
        self::assertInstanceOf(AccountCapabilityData::class, $capability);
        self::assertTrue($capability->getRequested());
        self::assertSame('notApplicable', $capability->getRequestedLevel());
    }

    public function testMerchantUpdated(): void
    {
        $this->scenario()
            ->givenEvent(
                MerchantUpdatedNotificationRequest::TYPE_MERCHANT_UPDATED,
                'management-webhook-merchant-updated.json'
            )
            ->whenCalling('getMerchantUpdatedNotificationRequest')
            ->expectModel(MerchantUpdatedNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.legalEntityId', 'LE322KH223222F5GNNW694PZN')
            ->expectField('data.merchantId', 'YOUR_MERCHANT_ID')
            ->expectField('data.status', 'PreActive')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.legalEntityId');
    }

    public function testMerchantUpdatedDeserializesCapabilities(): void
    {
        $webhook = (new ManagementWebhooksHandler($this->fixture('management-webhook-merchant-updated.json')))
            ->getMerchantUpdatedNotificationRequest();

        self::assertInstanceOf(MerchantUpdatedNotificationRequest::class, $webhook);
        $capability = $webhook->getData()->getCapabilities()['receivePayments'];
        self::assertInstanceOf(AccountCapabilityData::class, $capability);
        self::assertTrue($capability->getAllowed());
        self::assertTrue($capability->getRequested());
        self::assertSame('notApplicable', $capability->getRequestedLevel());
        self::assertSame('valid', $capability->getVerificationStatus());
    }

    public function testPaymentMethodScheduledForRemoval(): void
    {
        $this->scenario()
            ->givenEvent(
                PaymentMethodScheduledForRemovalNotificationRequest::TYPE_PAYMENT_METHOD_REQUEST_SCHEDULED_FOR_REMOVAL,
                'management-webhook-payment-method-scheduled-for-removal.json'
            )
            ->whenCalling('getPaymentMethodScheduledForRemovalNotificationRequest')
            ->expectModel(PaymentMethodScheduledForRemovalNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.id', 'PM1234567890000000')
            ->expectField('data.status', MidServiceNotificationData::STATUS_SUCCESS)
            ->expectField('data.allowed', true)
            ->expectField('data.enabled', false)
            ->expectField('data.merchantId', 'MERCHANT_ACCOUNT')
            ->expectField('data.reference', 'YOUR_REFERENCE')
            ->expectField('data.storeId', 'ST322LJ00000000000')
            ->expectField('data.type', 'visa')
            ->expectField('data.verificationStatus', MidServiceNotificationData::VERIFICATION_STATUS_VALID)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testPaymentMethodRequestRemoved(): void
    {
        $this->scenario()
            ->givenEvent(
                PaymentMethodRequestRemovedNotificationRequest::TYPE_PAYMENT_METHOD_REQUEST_REMOVED,
                'management-webhook-payment-method-request-removed.json'
            )
            ->whenCalling('getPaymentMethodRequestRemovedNotificationRequest')
            ->expectModel(PaymentMethodRequestRemovedNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.id', 'PM1234567890000000')
            ->expectField('data.status', MidServiceNotificationData::STATUS_SUCCESS)
            ->expectField('data.allowed', true)
            ->expectField('data.enabled', true)
            ->expectField('data.merchantId', 'MERCHANT_ACCOUNT')
            ->expectField('data.reference', 'YOUR_REFERENCE')
            ->expectField('data.storeId', 'ST322LJ00000000000')
            ->expectField('data.type', 'visa')
            ->expectField('data.verificationStatus', MidServiceNotificationData::VERIFICATION_STATUS_PENDING)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    /**
     * @dataProvider verificationStatusProvider
     */
    public function testPaymentMethodAcceptsVerificationStatus(string $verificationStatus): void
    {
        $payload = json_decode($this->fixture('management-webhook-payment-method-request-removed.json'), true);
        $payload['data']['verificationStatus'] = $verificationStatus;

        $webhook = (new ManagementWebhooksHandler(json_encode($payload)))
            ->getPaymentMethodRequestRemovedNotificationRequest();

        self::assertInstanceOf(PaymentMethodRequestRemovedNotificationRequest::class, $webhook);
        self::assertSame($verificationStatus, $webhook->getData()->getVerificationStatus());
        self::assertContains($verificationStatus, $webhook->getData()->getVerificationStatusAllowableValues());
    }

    public static function verificationStatusProvider(): array
    {
        return [
            'valid' => [MidServiceNotificationData::VERIFICATION_STATUS_VALID],
            'pending' => [MidServiceNotificationData::VERIFICATION_STATUS_PENDING],
            'invalid' => [MidServiceNotificationData::VERIFICATION_STATUS_INVALID],
            'rejected' => [MidServiceNotificationData::VERIFICATION_STATUS_REJECTED],
        ];
    }

    public function testTerminalBoardingTriggered(): void
    {
        $this->scenario()
            ->givenEvent(
                TerminalBoardingNotificationRequest::TYPE_TERMINAL_BOARDING_TRIGGERED,
                'management-webhook-terminal-boarding.json'
            )
            ->whenCalling('getTerminalBoardingNotificationRequest')
            ->expectModel(TerminalBoardingNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.uniqueTerminalId', 'P400-374560621')
            ->expectField('data.merchantId', 'YOUR_MERCHANT_ID')
            ->expectField('data.companyId', 'YOUR_COMPANY_ID')
            ->expectField('data.storeId', 'ST322LJ00000000000')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.uniqueTerminalId');
    }

    public function testTerminalSettingsModified(): void
    {
        $this->scenario()
            ->givenEvent(
                TerminalSettingsNotificationRequest::TYPE_TERMINAL_SETTINGS_MODIFIED,
                'management-webhook-terminal-settings.json'
            )
            ->whenCalling('getTerminalSettingsNotificationRequest')
            ->expectModel(TerminalSettingsNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.terminalId', 'P400-374560621')
            ->expectField('data.updateSource', TerminalSettingsData::UPDATE_SOURCE_CUSTOMER_AREA)
            ->expectField('data.storeId', 'ST322LJ00000000000')
            ->expectField('data.merchantId', 'YOUR_MERCHANT_ID')
            ->expectField('data.companyId', 'YOUR_COMPANY_ID')
            ->expectField('data.user', 'YOUR_USER')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.terminalId');
    }

    /**
     * Enum values that a newer API version may send must not break parsing:
     * the model keeps the raw value and only logs a warning.
     */
    public function testUnknownEnumValueIsStillDeserialized(): void
    {
        $payload = json_decode($this->fixture('management-webhook-terminal-settings.json'), true);
        $payload['data']['updateSource'] = 'someFutureSource';

        $previousErrorLog = ini_set('error_log', '/dev/null');
        try {
            $webhook = (new ManagementWebhooksHandler(json_encode($payload)))
                ->getTerminalSettingsNotificationRequest();
        } finally {
            ini_set('error_log', (string) $previousErrorLog);
        }

        self::assertInstanceOf(TerminalSettingsNotificationRequest::class, $webhook);
        self::assertSame('someFutureSource', $webhook->getData()->getUpdateSource());
        self::assertNotContains('someFutureSource', $webhook->getData()->getUpdateSourceAllowableValues());
        self::assertSame('P400-374560621', $webhook->getData()->getTerminalId());
    }

    private function fixture(string $fixtureFile): string
    {
        $payload = file_get_contents(self::FIXTURES_DIR . $fixtureFile);
        self::assertIsString($payload, "Fixture not found: $fixtureFile");

        return $payload;
    }
}
