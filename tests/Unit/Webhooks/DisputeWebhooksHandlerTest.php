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

use Adyen\Model\DisputeWebhooks\Amount;
use Adyen\Model\DisputeWebhooks\DisputeEventNotification;
use Adyen\Model\DisputeWebhooks\DisputeNotificationRequest;
use Adyen\Model\DisputeWebhooks\DisputeWebhooksHandler;
use DateTime;

/**
 * Tests the generated DisputeWebhooksHandler against its webhook payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The rejection scenarios live in the shared
 * base class.
 */
class DisputeWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    protected static function handlerClass(): string
    {
        return DisputeWebhooksHandler::class;
    }

    public function testDisputeCreated(): void
    {
        $this->scenario()
            ->givenEvent('balancePlatform.dispute.created', 'dispute-created.json')
            ->whenCalling('getDisputeNotificationRequest')
            ->expectModel(DisputeNotificationRequest::class)
            ->expectField('data.id', 'DS00000000000000000001')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.arn', '12345678901234567890123')
            ->expectField('data.description', 'Goods not received')
            ->expectField('data.disputedAmount.currency', 'EUR')
            ->expectField('data.disputedAmount.value', 10000)
            ->expectField('data.status', 'open')
            ->expectField('data.statusDetail', 'Dispute opened')
            ->expectField('data.transactionId', 'EV00000000000000000001')
            ->expectField('data.type', DisputeEventNotification::TYPE_NOT_DELIVERED)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');

        $payload = file_get_contents(__DIR__ . '/../../Resources/Webhooks/dispute-created.json');
        $webhook = (new DisputeWebhooksHandler($payload))->getDisputeNotificationRequest();

        self::assertInstanceOf(DisputeNotificationRequest::class, $webhook);
        self::assertInstanceOf(DisputeEventNotification::class, $webhook->getData());
        self::assertInstanceOf(Amount::class, $webhook->getData()->getDisputedAmount());
        self::assertInstanceOf(DateTime::class, $webhook->getData()->getCreationDate());
        self::assertEquals(new DateTime('2026-01-15T10:30:00+01:00'), $webhook->getData()->getCreationDate());
    }

    public function testDisputeUpdated(): void
    {
        $this->scenario()
            ->givenEvent('balancePlatform.dispute.updated', 'dispute-updated.json')
            ->whenCalling('getDisputeNotificationRequest')
            ->expectModel(DisputeNotificationRequest::class)
            ->expectField('data.id', 'DS00000000000000000002')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.description', 'Goods differ from their description')
            ->expectField('data.disputedAmount.currency', 'USD')
            ->expectField('data.disputedAmount.value', 2500)
            ->expectField('data.status', 'open')
            ->expectField('data.transactionId', 'EV00000000000000000002')
            ->expectField('data.type', DisputeEventNotification::TYPE_NOT_AS_DESCRIBED)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');

        self::assertContains(
            DisputeEventNotification::TYPE_NOT_AS_DESCRIBED,
            (new DisputeEventNotification())->getTypeAllowableValues()
        );
    }

    public function testCancelledDisputeType(): void
    {
        $handler = new DisputeWebhooksHandler(
            '{"type":"balancePlatform.dispute.updated","data":{"id":"DS00000000000000000003","type":"cancelled"}}'
        );
        $webhook = $handler->getDisputeNotificationRequest();

        self::assertInstanceOf(DisputeNotificationRequest::class, $webhook);
        self::assertSame('balancePlatform.dispute.updated', $webhook->getType());
        self::assertSame('DS00000000000000000003', $webhook->getData()->getId());
        self::assertSame(DisputeEventNotification::TYPE_CANCELLED, $webhook->getData()->getType());
        self::assertContains(
            DisputeEventNotification::TYPE_CANCELLED,
            $webhook->getData()->getTypeAllowableValues()
        );
    }
}
