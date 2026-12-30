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

use Adyen\Model\ReportWebhooks\ReportNotificationRequest;
use Adyen\Model\ReportWebhooks\ReportWebhooksHandler;
use DateTime;

/**
 * Tests the generated ReportWebhooksHandler against its webhook payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The rejection scenarios live in the shared
 * base class.
 */
class ReportWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    private const FIXTURE = 'report-created.json';

    protected static function handlerClass(): string
    {
        return ReportWebhooksHandler::class;
    }

    public function testReportCreated(): void
    {
        $this->scenario()
            ->givenEvent(ReportNotificationRequest::TYPE_BALANCE_PLATFORM_REPORT_CREATED, self::FIXTURE)
            ->whenCalling('getReportNotificationRequest')
            ->expectModel(ReportNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.id', 'balanceplatform_accounting_report_2024_07_01.csv')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.reportType', 'balanceplatform_accounting_report')
            ->expectField('data.fileName', 'balanceplatform_accounting_report_2024_07_01.csv')
            ->expectField(
                'data.downloadUrl',
                'https://balanceplatform-test.adyen.com/balanceplatform/.../.../.../'
                . 'balanceplatform_accounting_report_2024_07_01.csv'
            )
            ->expectField('data.accountHolder.id', 'AH00000000000000000000001')
            ->expectField('data.accountHolder.description', 'Your description of the account holder')
            ->expectField('data.accountHolder.reference', 'Your reference of the account holder')
            ->expectField('data.balanceAccount.id', 'BA00000000000000000000001')
            ->expectField('data.balanceAccount.description', 'Your description of the balance account')
            ->expectField('data.balanceAccount.reference', 'Your reference of the balance account')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id')
            ->expectMissingFieldYieldsNull('data.downloadUrl');
    }

    public function testReportCreatedDeserializesDates(): void
    {
        $payload = file_get_contents(__DIR__ . '/../../Resources/Webhooks/' . self::FIXTURE);
        $webhook = (new ReportWebhooksHandler($payload))->getReportNotificationRequest();

        self::assertInstanceOf(ReportNotificationRequest::class, $webhook);
        self::assertEquals(new DateTime('2024-07-02T02:01:05+02:00'), $webhook->getTimestamp());
        self::assertEquals(new DateTime('2024-07-02T02:01:08+02:00'), $webhook->getData()->getCreationDate());
    }
}
