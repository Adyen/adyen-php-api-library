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

use Adyen\Model\ConfigurationWebhooks\AccountHolderNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\AccountPayoutAutoApplicationNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\BalanceAccountNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\CardOrderNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\ConfigurationWebhooksHandler;
use Adyen\Model\ConfigurationWebhooks\MandateNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\NetworkTokenNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\PaymentNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\PayoutScheduleBANotificationRequest;
use Adyen\Model\ConfigurationWebhooks\PayoutScheduleBPNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\PayoutScheduleStateNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\ScoreNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\SweepConfigurationNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\SweepExecutionNotificationRequest;
use Adyen\Model\ConfigurationWebhooks\TopUpConfigurationEventRequest;
use Adyen\Model\ConfigurationWebhooks\TopUpConfigurationUpdatedEventRequest;
use DateTime;

/**
 * Tests the generated ConfigurationWebhooksHandler against its webhook
 * payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The rejection scenarios live in the shared
 * base class.
 */
class ConfigurationWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    protected static function handlerClass(): string
    {
        return ConfigurationWebhooksHandler::class;
    }

    public function testAccountHolderCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.accountHolder.created',
                'configuration-webhook-account-holder-created.json'
            )
            ->whenCalling('getAccountHolderNotificationRequest')
            ->expectModel(AccountHolderNotificationRequest::class)
            ->expectField('data.accountHolder.id', 'AH00000000000000000000001')
            ->expectField('data.accountHolder.status', 'active')
            ->expectField('data.accountHolder.legalEntityId', 'LE00000000000000000000001')
            ->expectField('data.accountHolder.primaryBalanceAccount', 'BA00000000000000000000001')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.accountHolder.id');
    }

    public function testBalanceAccountCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccount.created',
                'configuration-webhook-balance-account-created.json'
            )
            ->whenCalling('getBalanceAccountNotificationRequest')
            ->expectModel(BalanceAccountNotificationRequest::class)
            ->expectField('data.balanceAccount.id', 'BA00000000000000000000001')
            ->expectField('data.balanceAccount.accountHolderId', 'AH00000000000000000000001')
            ->expectField('data.balanceAccount.status', 'active')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.balanceAccount.id');
    }

    public function testCardOrderCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.cardorder.created',
                'configuration-webhook-card-order-created.json'
            )
            ->whenCalling('getCardOrderNotificationRequest')
            ->expectModel(CardOrderNotificationRequest::class)
            ->expectField('data.id', 'CO00000000000000000000001')
            ->expectField('data.cardOrderItemId', 'OI00000000000000000000001')
            ->expectField('data.card.status', 'delivered')
            ->expectField('data.shippingMethod', 'standard')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testMandateCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.mandate.created',
                'configuration-webhook-mandate-created.json'
            )
            ->whenCalling('getMandateNotificationRequest')
            ->expectModel(MandateNotificationRequest::class)
            ->expectField('data.mandate.id', 'MD00000000000000000000001')
            ->expectField('data.mandate.status', 'approved')
            ->expectField('data.mandate.type', 'bacs')
            ->expectField('data.mandate.balanceAccountId', 'BA00000000000000000000001')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.mandate.id');
    }

    public function testNetworkTokenCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.networkToken.created',
                'configuration-webhook-network-token-created.json'
            )
            ->whenCalling('getNetworkTokenNotificationRequest')
            ->expectModel(NetworkTokenNotificationRequest::class)
            ->expectField('data.id', 'NT00000000000000000000001')
            ->expectField('data.tokenLastFour', '5678')
            ->expectField('data.authenticationApplied', true)
            ->expectField('data.status', 'Active')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testBalanceAccountPayoutScheduleCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccountPayoutSchedule.created',
                'configuration-webhook-payout-schedule-ba-created.json'
            )
            ->whenCalling('getPayoutScheduleBANotificationRequest')
            ->expectModel(PayoutScheduleBANotificationRequest::class)
            ->expectField('data.balanceAccountPayoutScheduleId', 'BPS0000000000000000000001')
            ->expectField('data.currency', 'EUR')
            ->expectField('data.enabled', true)
            ->expectField('data.frequency', 'daily')
            ->expectField('data.minPayoutAmount', 100)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.balanceAccountPayoutScheduleId');
    }

    public function testPayoutScheduleAutoApplicationFailed(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccountPayoutScheduleAutoApplication.failed',
                'configuration-webhook-payout-auto-application-failed.json'
            )
            ->whenCalling('getAccountPayoutAutoApplicationNotificationRequest')
            ->expectModel(AccountPayoutAutoApplicationNotificationRequest::class)
            ->expectField('data.reason', 'The payout schedule is disabled')
            ->expectField('data.balanceAccountId', 'BA00000000000000000000001')
            ->expectField('data.transferInstrumentId', 'TI00000000000000000000001')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.reason');
    }

    public function testPayoutScheduleExecutionSucceeded(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccountPayoutScheduleExecution.succeeded',
                'configuration-webhook-payout-schedule-execution-succeeded.json'
            )
            ->whenCalling('getPayoutScheduleStateNotificationRequest')
            ->expectModel(PayoutScheduleStateNotificationRequest::class)
            ->expectField('data.result', 'succeeded')
            ->expectField('data.balanceAccountId', 'BA00000000000000000000001')
            ->expectField('data.balanceAccountPayoutScheduleId', 'BPS0000000000000000000001')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.result');
    }

    public function testBalancePlatformPayoutScheduleCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balancePlatformPayoutSchedule.created',
                'configuration-webhook-payout-schedule-bp-created.json'
            )
            ->whenCalling('getPayoutScheduleBPNotificationRequest')
            ->expectModel(PayoutScheduleBPNotificationRequest::class)
            ->expectField('data.balancePlatformPayoutScheduleId', 'PPS0000000000000000000001')
            ->expectField('data.currency', 'EUR')
            ->expectField('data.countryCode', 'NL')
            ->expectField('data.defaultFrequency', 'daily')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.balancePlatformPayoutScheduleId');
    }

    public function testScoreTriggered(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.score.triggered',
                'configuration-webhook-score-triggered.json'
            )
            ->whenCalling('getScoreNotificationRequest')
            ->expectModel(ScoreNotificationRequest::class)
            ->expectField('data.id', 'SI00000000000000000000001')
            ->expectField('data.riskScore', 100)
            ->expectField('data.scoreSignalsTriggered.0', 'signals.autoBlock')
            ->expectField('data.accountHolder.id', 'AH00000000000000000000001')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testSweepCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccountSweep.created',
                'configuration-webhook-sweep-created.json'
            )
            ->whenCalling('getSweepConfigurationNotificationRequest')
            ->expectModel(SweepConfigurationNotificationRequest::class)
            ->expectField('data.sweep.id', 'SW00000000000000000000001')
            ->expectField('data.sweep.status', 'active')
            ->expectField('data.sweep.currency', 'EUR')
            ->expectField('data.sweep.type', 'push')
            ->expectField('data.sweep.priorities.0', 'regular')
            ->expectField('data.accountId', 'BA00000000000000000000001')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.sweep.id');
    }

    public function testRecurringTopUpCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccount.recurringTopUp.created',
                'configuration-webhook-recurring-top-up-created.json'
            )
            ->whenCalling('getTopUpConfigurationEventRequest')
            ->expectModel(TopUpConfigurationEventRequest::class)
            ->expectField('data.id', 'RC00000000000000000000001')
            ->expectField('data.accountId', 'BA00000000000000000000001')
            ->expectField('data.webhookTopUpConfiguration.id', 'TC00000000000000000000001')
            ->expectField('data.webhookTopUpConfiguration.status', 'active')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testRecurringTopUpDeleted(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccount.recurringTopUp.deleted',
                'configuration-webhook-recurring-top-up-deleted.json'
            )
            ->whenCalling('getTopUpConfigurationEventRequest')
            ->expectModel(TopUpConfigurationEventRequest::class)
            ->expectField('data.id', 'RC00000000000000000000002')
            ->expectField('data.webhookTopUpConfiguration.id', 'TC00000000000000000000002')
            ->expectField('data.webhookTopUpConfiguration.status', 'inactive')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testRecurringTopUpUpdated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccount.recurringTopUp.updated',
                'configuration-webhook-recurring-top-up-updated.json'
            )
            ->whenCalling('getTopUpConfigurationUpdatedEventRequest')
            ->expectModel(TopUpConfigurationUpdatedEventRequest::class)
            ->expectField('data.id', 'RC00000000000000000000003')
            ->expectField('data.webhookTopUpConfiguration.id', 'TC00000000000000000000003')
            ->expectField('data.webhookTopUpConfiguration.status', 'inactive')
            ->expectField('data.webhookTopUpConfiguration.disabledReason', 'mandateSuspended')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id');
    }

    public function testPaymentInstrumentCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.paymentInstrument.created',
                'configuration-webhook-payment-instrument-created.json'
            )
            ->whenCalling('getPaymentNotificationRequest')
            ->expectModel(PaymentNotificationRequest::class)
            ->expectField('data.paymentInstrument.id', 'PI00000000000000000000001')
            ->expectField('data.paymentInstrument.balanceAccountId', 'BA00000000000000000000001')
            ->expectField('data.paymentInstrument.status', 'active')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.paymentInstrument.id');
    }

    /**
     * @dataProvider lifecycleEventProvider
     */
    public function testLifecycleEvent(
        string $eventType,
        string $fixture,
        string $getter,
        string $model,
        array $fields
    ): void {
        $scenario = $this->scenario()
            ->givenEvent($eventType, $fixture)
            ->whenCalling($getter)
            ->expectModel($model);

        foreach ($fields as $path => $value) {
            $scenario->expectField($path, $value);
        }

        $scenario->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull(array_key_first($fields));
    }

    /**
     * @dataProvider sweepExecutionProvider
     */
    public function testSweepExecution(
        string $result,
        ?string $reason,
        ?string $reasonCode,
        bool $disabled,
        ?string $transferId
    ): void {
        $this->scenario()
            ->givenEvent(
                'balancePlatform.balanceAccountSweepExecution.' . $result,
                'configuration-webhook-sweep-execution-' . $result . '.json'
            )
            ->whenCalling('getSweepExecutionNotificationRequest')
            ->expectModel(SweepExecutionNotificationRequest::class)
            ->expectField('data.id', 'SE00000000000000000000001')
            ->expectField('data.balanceAccountId', 'BA00000000000000000000001')
            ->expectField('data.balanceAccountSweepId', 'SW00000000000000000000001')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.result', $result)
            ->expectField('data.resultDetails.reason', $reason)
            ->expectField('data.resultDetails.reasonCode', $reasonCode)
            ->expectField('data.resultDetails.sweepConfigurationDisabled', $disabled)
            ->expectField('data.resultDetails.transferId', $transferId)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id')
            ->expectMissingFieldYieldsNull('data.resultDetails.sweepConfigurationDisabled');
    }

    public static function sweepExecutionProvider(): array
    {
        return [
            'succeeded' => ['succeeded', null, null, false, 'TR00000000000000000000001'],
            'skipped' => ['skipped', 'Not enough balance', 'notEnoughBalance', false, null],
            'failed' => ['failed', 'Counterparty account closed', 'counterpartyAccountClosed', true, null],
        ];
    }

    /**
     * @dataProvider dateFieldsProvider
     */
    public function testDateFields(string $fixture, array $getterPaths): void
    {
        $payload = file_get_contents(__DIR__ . '/../../Resources/Webhooks/' . $fixture);
        self::assertIsString($payload);
        $webhook = (new ConfigurationWebhooksHandler($payload))->getGenericWebhook();
        self::assertIsObject($webhook);
        self::assertSame('test', $webhook->getEnvironment());
        self::assertInstanceOf(DateTime::class, $webhook->getTimestamp());
        self::assertEquals(new DateTime('2023-02-28T13:30:05+02:00'), $webhook->getTimestamp());

        foreach ($getterPaths as $getters) {
            $date = $webhook;
            foreach ($getters as $getter) {
                $date = $date->$getter();
            }

            self::assertInstanceOf(DateTime::class, $date);
            self::assertEquals(new DateTime('2023-02-28T13:30:05+02:00'), $date);
        }
    }

    public static function dateFieldsProvider(): array
    {
        return [
            ['configuration-webhook-mandate-created.json', [
                ['getData', 'getMandate', 'getCreatedAt'],
                ['getData', 'getMandate', 'getUpdatedAt'],
            ]],
            ['configuration-webhook-card-order-created.json', [['getData', 'getCreationDate']]],
            ['configuration-webhook-score-triggered.json', [['getData', 'getCreationDate']]],
            ['configuration-webhook-recurring-top-up-created.json', [['getData', 'getCreationDate']]],
            ['configuration-webhook-recurring-top-up-deleted.json', [['getData', 'getCreationDate']]],
            ['configuration-webhook-recurring-top-up-updated.json', [['getData', 'getCreationDate']]],
            ['configuration-webhook-payout-schedule-execution-succeeded.json', [['getData', 'getTriggeredAt']]],
            ['configuration-webhook-payout-schedule-execution-skipped.json', [['getData', 'getTriggeredAt']]],
            ['configuration-webhook-payout-schedule-execution-failed.json', [['getData', 'getTriggeredAt']]],
            ['configuration-webhook-sweep-execution-succeeded.json', [['getData', 'getTriggeredAt']]],
            ['configuration-webhook-sweep-execution-skipped.json', [['getData', 'getTriggeredAt']]],
            ['configuration-webhook-sweep-execution-failed.json', [['getData', 'getTriggeredAt']]],
        ];
    }
    public static function lifecycleEventProvider(): array
    {
        return [
            'account-holder-updated' => [
                'balancePlatform.accountHolder.updated',
                'configuration-webhook-account-holder-updated.json',
                'getAccountHolderNotificationRequest',
                AccountHolderNotificationRequest::class,
                [
                    'data.accountHolder.id' => 'AH00000000000000000000001',
                    'data.accountHolder.status' => 'suspended',
                    'data.balancePlatform' => 'YOUR_BALANCE_PLATFORM',
                ],
            ],
            'balance-account-updated' => [
                'balancePlatform.balanceAccount.updated',
                'configuration-webhook-balance-account-updated.json',
                'getBalanceAccountNotificationRequest',
                BalanceAccountNotificationRequest::class,
                [
                    'data.balanceAccount.id' => 'BA00000000000000000000001',
                    'data.balanceAccount.status' => 'suspended',
                    'data.balanceAccount.accountHolderId' => 'AH00000000000000000000001',
                ],
            ],
            'card-order-updated' => [
                'balancePlatform.cardorder.updated',
                'configuration-webhook-card-order-updated.json',
                'getCardOrderNotificationRequest',
                CardOrderNotificationRequest::class,
                [
                    'data.id' => 'CO00000000000000000000001',
                    'data.card.status' => 'shipped',
                    'data.card.trackingNumber' => '1Z999AA10123456784',
                ],
            ],
            'mandate-updated' => [
                'balancePlatform.mandate.updated',
                'configuration-webhook-mandate-updated.json',
                'getMandateNotificationRequest',
                MandateNotificationRequest::class,
                [
                    'data.mandate.id' => 'MD00000000000000000000001',
                    'data.mandate.status' => 'cancelled',
                    'data.mandate.type' => 'bacs',
                ],
            ],
            'network-token-updated' => [
                'balancePlatform.networkToken.updated',
                'configuration-webhook-network-token-updated.json',
                'getNetworkTokenNotificationRequest',
                NetworkTokenNotificationRequest::class,
                [
                    'data.id' => 'NT00000000000000000000001',
                    'data.status' => 'Active',
                    'data.tokenLastFour' => '5678',
                    'data.authenticationApplied' => true,
                ],
            ],
            'payment-instrument-updated' => [
                'balancePlatform.paymentInstrument.updated',
                'configuration-webhook-payment-instrument-updated.json',
                'getPaymentNotificationRequest',
                PaymentNotificationRequest::class,
                [
                    'data.paymentInstrument.id' => 'PI00000000000000000000001',
                    'data.paymentInstrument.status' => 'suspended',
                    'data.paymentInstrument.balanceAccountId' => 'BA00000000000000000000001',
                ],
            ],
            'sweep-updated' => [
                'balancePlatform.balanceAccountSweep.updated',
                'configuration-webhook-sweep-updated.json',
                'getSweepConfigurationNotificationRequest',
                SweepConfigurationNotificationRequest::class,
                [
                    'data.sweep.id' => 'SW00000000000000000000001',
                    'data.sweep.status' => 'inactive',
                    'data.sweep.type' => 'push',
                    'data.sweep.priorities.0' => 'regular',
                ],
            ],
            'sweep-deleted' => [
                'balancePlatform.balanceAccountSweep.deleted',
                'configuration-webhook-sweep-deleted.json',
                'getSweepConfigurationNotificationRequest',
                SweepConfigurationNotificationRequest::class,
                [
                    'data.sweep.id' => 'SW00000000000000000000001',
                    'data.sweep.status' => 'inactive',
                    'data.sweep.type' => 'push',
                    'data.sweep.priorities.0' => 'regular',
                ],
            ],
            'payout-schedule-ba-updated' => [
                'balancePlatform.balanceAccountPayoutSchedule.updated',
                'configuration-webhook-payout-schedule-ba-updated.json',
                'getPayoutScheduleBANotificationRequest',
                PayoutScheduleBANotificationRequest::class,
                [
                    'data.balanceAccountPayoutScheduleId' => 'BPS0000000000000000000001',
                    'data.enabled' => false,
                    'data.currency' => 'EUR',
                    'data.balanceAccountId' => 'BA00000000000000000000001',
                ],
            ],
            'payout-schedule-ba-deleted' => [
                'balancePlatform.balanceAccountPayoutSchedule.deleted',
                'configuration-webhook-payout-schedule-ba-deleted.json',
                'getPayoutScheduleBANotificationRequest',
                PayoutScheduleBANotificationRequest::class,
                [
                    'data.balanceAccountPayoutScheduleId' => 'BPS0000000000000000000001',
                    'data.enabled' => false,
                    'data.currency' => 'EUR',
                    'data.balanceAccountId' => 'BA00000000000000000000001',
                ],
            ],
            'payout-schedule-bp-updated' => [
                'balancePlatform.balancePlatformPayoutSchedule.updated',
                'configuration-webhook-payout-schedule-bp-updated.json',
                'getPayoutScheduleBPNotificationRequest',
                PayoutScheduleBPNotificationRequest::class,
                [
                    'data.balancePlatformPayoutScheduleId' => 'PPS0000000000000000000001',
                    'data.defaultFrequency' => 'weekly',
                    'data.currency' => 'EUR',
                    'data.countryCode' => 'NL',
                ],
            ],
            'payout-schedule-bp-deleted' => [
                'balancePlatform.balancePlatformPayoutSchedule.deleted',
                'configuration-webhook-payout-schedule-bp-deleted.json',
                'getPayoutScheduleBPNotificationRequest',
                PayoutScheduleBPNotificationRequest::class,
                [
                    'data.balancePlatformPayoutScheduleId' => 'PPS0000000000000000000001',
                    'data.defaultFrequency' => 'weekly',
                    'data.currency' => 'EUR',
                    'data.countryCode' => 'NL',
                ],
            ],
            'payout-schedule-execution-failed' => [
                'balancePlatform.balanceAccountPayoutScheduleExecution.failed',
                'configuration-webhook-payout-schedule-execution-failed.json',
                'getPayoutScheduleStateNotificationRequest',
                PayoutScheduleStateNotificationRequest::class,
                [
                    'data.balanceAccountPayoutScheduleId' => 'BPS0000000000000000000001',
                    'data.balanceAccountId' => 'BA00000000000000000000001',
                    'data.result' => 'failed',
                ],
            ],
            'payout-schedule-execution-skipped' => [
                'balancePlatform.balanceAccountPayoutScheduleExecution.skipped',
                'configuration-webhook-payout-schedule-execution-skipped.json',
                'getPayoutScheduleStateNotificationRequest',
                PayoutScheduleStateNotificationRequest::class,
                [
                    'data.balanceAccountPayoutScheduleId' => 'BPS0000000000000000000001',
                    'data.balanceAccountId' => 'BA00000000000000000000001',
                    'data.result' => 'skipped',
                ],
            ],
        ];
    }
}
