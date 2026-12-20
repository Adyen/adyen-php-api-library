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

use Adyen\Model\AcsWebhooks\AcsWebhooksHandler;
use Adyen\Model\AcsWebhooks\AuthenticationInfo;
use Adyen\Model\AcsWebhooks\AuthenticationNotificationData;
use Adyen\Model\AcsWebhooks\AuthenticationNotificationRequest;
use Adyen\Model\AcsWebhooks\ChallengeInfo;
use Adyen\Model\AcsWebhooks\RelayedAuthenticationRequest;
use DateTime;

/**
 * Tests the generated AcsWebhooksHandler against its webhook payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The rejection scenarios live in the shared
 * base class.
 */
class AcsWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    private const FIXTURES_DIR = __DIR__ . '/../../Resources/Webhooks/';
    private const CREATED_FIXTURE = 'balanceplatform-authentication-created.json';
    private const RELAYED_FIXTURE = 'balanceplatform-relayed-authentication-request.json';

    protected static function handlerClass(): string
    {
        return AcsWebhooksHandler::class;
    }

    public function testAuthenticationCreated(): void
    {
        $this->scenario()
            ->givenEvent(
                AuthenticationNotificationRequest::TYPE_BALANCE_PLATFORM_AUTHENTICATION_CREATED,
                self::CREATED_FIXTURE
            )
            ->whenCalling('getAuthenticationNotificationRequest')
            ->expectModel(AuthenticationNotificationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('data.id', '497f6eca-6276-4993-bfeb-53cbbbba6f08')
            ->expectField('data.balancePlatform', 'YOUR_BALANCE_PLATFORM')
            ->expectField('data.paymentInstrumentId', 'PI3227C223222B5BPCMFXD2XG')
            ->expectField('data.status', AuthenticationNotificationData::STATUS_AUTHENTICATED)
            ->expectField('data.purchase.date', '2022-12-22T15:49:03+01:00')
            ->expectField('data.purchase.merchantName', 'MyShop')
            ->expectField('data.purchase.originalAmount.currency', 'EUR')
            ->expectField('data.purchase.originalAmount.value', 1000)
            ->expectField('data.authentication.acsTransId', '6a4c1709-a42e-4c7f-96c7-1043adacfc97')
            ->expectField('data.authentication.dsTransID', 'a3b86754-444d-46ca-95a2-ada351d3f42c')
            ->expectField(
                'data.authentication.threeDSServerTransID',
                '6edcc246-23ee-4e94-ac5d-8ae620bea7d9'
            )
            ->expectField('data.authentication.challengeIndicator', '01')
            ->expectField('data.authentication.deviceChannel', AuthenticationInfo::DEVICE_CHANNEL_APP)
            ->expectField(
                'data.authentication.exemptionIndicator',
                AuthenticationInfo::EXEMPTION_INDICATOR_LOW_VALUE
            )
            ->expectField('data.authentication.inPSD2Scope', true)
            ->expectField('data.authentication.messageCategory', AuthenticationInfo::MESSAGE_CATEGORY_PAYMENT)
            ->expectField('data.authentication.messageVersion', '2.2.0')
            ->expectField('data.authentication.riskScore', 0)
            ->expectField('data.authentication.transStatus', AuthenticationInfo::TRANS_STATUS_Y)
            ->expectField('data.authentication.transStatusReason', '01')
            ->expectField('data.authentication.type', AuthenticationInfo::TYPE_CHALLENGE)
            ->expectField('data.authentication.challenge.flow', ChallengeInfo::FLOW_OOB_TRIGGER_FL)
            ->expectField('data.authentication.challenge.challengeCancel', '00')
            ->expectField('data.authentication.challenge.phoneNumber', '1234')
            ->expectField('data.authentication.challenge.resends', 1)
            ->expectField('data.authentication.challenge.retries', 2)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('data.id')
            ->expectMissingFieldYieldsNull('data.authentication.challenge.flow');
    }

    public function testAuthenticationCreatedDeserializesDates(): void
    {
        $webhook = (new AcsWebhooksHandler($this->fixture(self::CREATED_FIXTURE)))
            ->getAuthenticationNotificationRequest();

        self::assertInstanceOf(AuthenticationNotificationRequest::class, $webhook);
        $authentication = $webhook->getData()->getAuthentication();
        self::assertEquals(new DateTime('2022-12-22T15:42:03+01:00'), $webhook->getTimestamp());
        self::assertEquals(new DateTime('2022-12-22T15:45:03+01:00'), $authentication->getCreatedAt());
        self::assertEquals(
            new DateTime('2022-12-22T15:49:03+01:00'),
            $authentication->getChallenge()->getLastInteraction()
        );
    }

    /**
     * @dataProvider challengeFlowProvider
     */
    public function testAuthenticationCreatedAcceptsChallengeFlow(string $flow): void
    {
        $payload = json_decode($this->fixture(self::CREATED_FIXTURE), true);
        $payload['data']['authentication']['challenge']['flow'] = $flow;

        $webhook = (new AcsWebhooksHandler(json_encode($payload)))->getAuthenticationNotificationRequest();

        self::assertInstanceOf(AuthenticationNotificationRequest::class, $webhook);
        $challenge = $webhook->getData()->getAuthentication()->getChallenge();
        self::assertSame($flow, $challenge->getFlow());
        self::assertContains($flow, $challenge->getFlowAllowableValues());
    }

    public static function challengeFlowProvider(): array
    {
        return [
            'PWD_OTP_PHONE_FL' => [ChallengeInfo::FLOW_PWD_OTP_PHONE_FL],
            'PWD_OTP_EMAIL_FL' => [ChallengeInfo::FLOW_PWD_OTP_EMAIL_FL],
            'OOB_TRIGGER_FL' => [ChallengeInfo::FLOW_OOB_TRIGGER_FL],
            'OTP_PHONE_FL' => [ChallengeInfo::FLOW_OTP_PHONE_FL],
            'PASSKEY_TRIGGER_FL' => [ChallengeInfo::FLOW_PASSKEY_TRIGGER_FL],
        ];
    }

    public function testAuthenticationRelayed(): void
    {
        $this->scenario()
            ->givenEvent(
                RelayedAuthenticationRequest::TYPE_BALANCE_PLATFORM_AUTHENTICATION_RELAYED,
                self::RELAYED_FIXTURE
            )
            ->whenCalling('getRelayedAuthenticationRequest')
            ->expectModel(RelayedAuthenticationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('id', '1ea64f8e-d1e1-4b9d-a3a2-3953e385b2c8')
            ->expectField('paymentInstrumentId', 'PI123ABCDEFGHIJKLMN45678')
            ->expectField('threeDSRequestorAppURL', 'https://example.com/3ds-requestor-app')
            ->expectField('purchase.merchantName', 'widgetsInc')
            ->expectField('purchase.originalAmount.currency', 'EUR')
            ->expectField('purchase.originalAmount.value', 14548)
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('id')
            ->expectMissingFieldYieldsNull('threeDSRequestorAppURL');
    }

    public function testAuthenticationRelayedDeserializesDates(): void
    {
        $webhook = (new AcsWebhooksHandler($this->fixture(self::RELAYED_FIXTURE)))
            ->getRelayedAuthenticationRequest();

        self::assertInstanceOf(RelayedAuthenticationRequest::class, $webhook);
        self::assertEquals(new DateTime('2025-07-08T02:01:05+02:00'), $webhook->getTimestamp());
        self::assertEquals(new DateTime('2025-03-06T15:17:55Z'), $webhook->getPurchase()->getDate());
    }

    private function fixture(string $fixtureFile): string
    {
        $payload = file_get_contents(self::FIXTURES_DIR . $fixtureFile);
        self::assertIsString($payload, "Fixture not found: $fixtureFile");

        return $payload;
    }
}
