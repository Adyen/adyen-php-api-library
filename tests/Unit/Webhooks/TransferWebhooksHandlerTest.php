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

use Adyen\Model\TransferWebhooks\TransferData;
use Adyen\Model\TransferWebhooks\TransferEvent;
use Adyen\Model\TransferWebhooks\TransferNotificationRequest;
use Adyen\Model\TransferWebhooks\TransferWebhooksHandler;
use DateTime;

/**
 * Tests the generated TransferWebhooksHandler against its webhook payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The Transfer payloads also exercise the
 * dotted paths with numeric segments (e.g. 'data.balances.0.currency').
 * The rejection scenarios live in the shared base class.
 */
class TransferWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    protected static function handlerClass(): string
    {
        return TransferWebhooksHandler::class;
    }

    public function testTransferCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.transfer.created',
                'transfer-created.json'
            )
            ->whenCalling('getTransferNotificationRequest')
            ->expectModel(TransferNotificationRequest::class)
            ->expectField('data.id', '2WT1N05XXY7P9XH9')
            ->expectField('data.status', 'received')
            ->expectField('data.amount.currency', 'EUR')
            ->expectField('data.amount.value', 1000)
            ->expectField('data.accountHolder.id', 'AH00000000000000000000002')
            ->expectField('data.balanceAccount.id', 'BA00000000000000000000002')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.category', 'internal')
            ->expectField('data.direction', 'incoming')
            ->expectField('data.type', 'internalTransfer')
            ->expectField('data.reason', 'approved')
            ->expectField('data.description', 'Your description of the transfer')
            ->expectField('data.reference', 'Your reference of the transfer')
            ->expectField(
                'data.referenceForBeneficiary',
                'Your-reference-for-the-recipient-of-the-transfer-request'
            )
            ->expectField('data.sequenceNumber', 1)
            ->expectField('data.balances.0.currency', 'EUR')
            ->expectField('data.balances.0.received', 1000)
            ->expectField('data.events.0.id', 'JDRF00000000000000000000000001')
            ->expectField('data.events.0.type', 'accounting')
            ->expectField('data.events.0.status', 'received')
            ->expectField('data.events.0.mutations.0.currency', 'EUR')
            ->expectField('data.events.0.mutations.0.received', 1000)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testTransferUpdated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.transfer.updated',
                'transfer-updated.json'
            )
            ->whenCalling('getTransferNotificationRequest')
            ->expectModel(TransferNotificationRequest::class)
            ->expectField('data.id', '01234')
            ->expectField('data.status', 'authorised')
            ->expectField('data.amount.currency', 'EUR')
            ->expectField('data.amount.value', 22700)
            ->expectField('data.accountHolder.id', 'AH1234567890')
            ->expectField('data.balanceAccount.id', 'BA1234567890')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.category', 'platformPayment')
            ->expectField('data.categoryData.type', 'platformPayment')
            ->expectField('data.categoryData.modificationMerchantReference', '<auto>')
            ->expectField('data.categoryData.modificationPspReference', 'ZX1234567890')
            ->expectField('data.categoryData.paymentMerchantReference', 'pv-test')
            ->expectField('data.categoryData.platformPaymentType', 'Remainder')
            ->expectField('data.categoryData.pspPaymentReference', 'PSP01234')
            ->expectField('data.description', 'Remainder Fee for pv-test')
            ->expectField('data.direction', 'incoming')
            ->expectField('data.reason', 'approved')
            ->expectField('data.reference', '<auto>')
            ->expectField('data.type', 'capture')
            ->expectField('data.balances.0.currency', 'EUR')
            ->expectField('data.balances.0.received', 0)
            ->expectField('data.balances.0.reserved', 22700)
            ->expectField('data.eventId', 'EV1234567890')
            ->expectField('data.events.0.id', 'EV1234567890')
            ->expectField('data.events.0.type', 'accounting')
            ->expectField('data.events.0.status', 'received')
            ->expectField('data.events.0.eventsData.0.type', 'interchangeData')
            ->expectField('data.events.0.eventsData.0.interchangeAmount.currency', 'EUR')
            ->expectField('data.events.0.eventsData.0.interchangeAmount.value', 22700)
            ->expectField('data.events.0.eventsData.0.interchangeRateIndicator', 'x')
            ->expectField('data.events.0.mutations.0.currency', 'EUR')
            ->expectField('data.events.0.mutations.0.received', 22700)
            ->expectField('data.events.1.id', 'EV1234567890-2')
            ->expectField('data.events.1.type', 'accounting')
            ->expectField('data.events.1.status', 'authorised')
            ->expectField('data.events.1.mutations.0.currency', 'EUR')
            ->expectField('data.events.1.mutations.0.received', -22700)
            ->expectField('data.events.1.mutations.0.reserved', 22700)
            ->expectField('data.sequenceNumber', 2)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    /**
     * @dataProvider transferDatesProvider
     */
    public function testTransferDates(
        string $fixture,
        string $timestamp,
        string $creationDate,
        array $bookingDates
    ): void {
        $payload = file_get_contents(__DIR__ . '/../../Resources/Webhooks/' . $fixture);
        self::assertIsString($payload);
        $webhook = (new TransferWebhooksHandler($payload))->getTransferNotificationRequest();

        self::assertInstanceOf(TransferNotificationRequest::class, $webhook);
        self::assertSame('test', $webhook->getEnvironment());
        self::assertInstanceOf(DateTime::class, $webhook->getTimestamp());
        self::assertEquals(new DateTime($timestamp), $webhook->getTimestamp());
        self::assertInstanceOf(DateTime::class, $webhook->getData()->getCreationDate());
        self::assertEquals(new DateTime($creationDate), $webhook->getData()->getCreationDate());
        self::assertCount(count($bookingDates), $webhook->getData()->getEvents());
        foreach ($bookingDates as $index => $bookingDate) {
            $event = $webhook->getData()->getEvents()[$index];
            self::assertInstanceOf(DateTime::class, $event->getBookingDate());
            self::assertEquals(new DateTime($bookingDate), $event->getBookingDate());
        }
    }

    public static function transferDatesProvider(): array
    {
        return [
            'created' => [
                'transfer-created.json',
                '2023-02-28T13:27:05+02:00',
                '2023-02-28T13:30:05+02:00',
                ['2023-02-28T13:30:18+02:00'],
            ],
            'updated with milliseconds' => [
                'transfer-updated.json',
                '2025-06-02T11:46:28.635Z',
                '2025-06-02T13:46:27+02:00',
                ['2025-06-02T13:46:27+02:00', '2025-06-02T13:46:27+02:00'],
            ],
        ];
    }

    /**
     * @dataProvider adviceStatusProvider
     */
    public function testAdviceStatus(string $status): void
    {
        $payload = json_encode([
            'type' => 'balancePlatform.transfer.updated',
            'data' => [
                'id' => 'TRANSFER_ADVICE',
                'status' => $status,
                'events' => [['id' => 'EVENT_ADVICE', 'type' => 'accounting', 'status' => $status]],
            ],
        ], JSON_THROW_ON_ERROR);
        $webhook = (new TransferWebhooksHandler($payload))->getTransferNotificationRequest();

        self::assertInstanceOf(TransferNotificationRequest::class, $webhook);
        self::assertInstanceOf(TransferData::class, $webhook->getData());
        self::assertSame($status, $webhook->getData()->getStatus());
        self::assertContains($status, $webhook->getData()->getStatusAllowableValues());
        self::assertCount(1, $webhook->getData()->getEvents());
        $event = $webhook->getData()->getEvents()[0];
        self::assertInstanceOf(TransferEvent::class, $event);
        self::assertSame($status, $event->getStatus());
        self::assertContains($status, $event->getStatusAllowableValues());
    }

    public static function adviceStatusProvider(): array
    {
        return [
            'advice authorised' => ['adviceAuthorised'],
            'advice refused' => ['adviceRefused'],
            'advice adjustment authorised' => ['adviceAuthAdjustmentAuthorised'],
            'advice adjustment refused' => ['adviceAuthAdjustmentRefused'],
        ];
    }

    public function testInterestPayoutType(): void
    {
        $handler = new TransferWebhooksHandler(
            '{"type":"balancePlatform.transfer.created","data":{"id":"INTEREST_PAYOUT","type":"interestPayout"}}'
        );
        $webhook = $handler->getTransferNotificationRequest();

        self::assertInstanceOf(TransferNotificationRequest::class, $webhook);
        self::assertSame('balancePlatform.transfer.created', $webhook->getType());
        self::assertSame('INTEREST_PAYOUT', $webhook->getData()->getId());
        self::assertSame(TransferData::TYPE_INTEREST_PAYOUT, $webhook->getData()->getType());
        self::assertContains('interestPayout', $webhook->getData()->getTypeAllowableValues());
    }
}
