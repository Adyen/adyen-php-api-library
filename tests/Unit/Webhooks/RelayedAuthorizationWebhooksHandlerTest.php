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

use Adyen\Model\RelayedAuthorizationWebhooks\PaymentInstrument;
use Adyen\Model\RelayedAuthorizationWebhooks\RelayedAuthorisationRequest;
use Adyen\Model\RelayedAuthorizationWebhooks\RelayedAuthorizationWebhooksHandler;

/**
 * Tests the generated RelayedAuthorizationWebhooksHandler against its
 * webhook payloads.
 *
 * Each webhook gets one test method that reads as a scenario: given the
 * event, when deserializing it, then expect the model, its fields and
 * the resilience guarantees. The rejection scenarios live in the shared
 * base class.
 *
 * Unlike most banking webhooks, this payload has no "data" wrapper: the
 * authorisation fields sit at the top level of the request.
 */
class RelayedAuthorizationWebhooksHandlerTest extends WebhooksHandlerTestCase
{
    protected static function handlerClass(): string
    {
        return RelayedAuthorizationWebhooksHandler::class;
    }

    public function testAuthorisationRelayed(): void
    {
        $this->scenario()
            ->givenEvent(
                RelayedAuthorisationRequest::TYPE_BALANCE_PLATFORM_AUTHORISATION_RELAYED,
                'balanceplatform-authorisation-relayed.json'
            )
            ->whenCalling('getRelayedAuthorisationRequest')
            ->expectModel(RelayedAuthorisationRequest::class)
            ->expectField('environment', 'test')
            ->expectField('id', '2ABCBA13456ABCDE')
            ->expectField('reference', 'ABCDEFGHIJ')
            ->expectField('balancePlatform', 'TestBalancePlatform')
            ->expectField('authCode', '123456')
            ->expectField('authorisationType', 'finalAuthorisation')
            ->expectField('entryMode', 'contactless')
            ->expectField('processingType', 'token')
            ->expectField('schemeUniqueTransactionId', 'ABCDEFU2B1305')
            ->expectField('amount.currency', 'EUR')
            ->expectField('amount.value', -2700)
            ->expectField('originalAmount.value', -2700)
            ->expectField('accountHolder.id', 'AH123ABCDEFGHIJKLMN456789')
            ->expectField('balanceAccount.id', 'BA123ABCDEFGHIJKLMN456789')
            ->expectField('authorisationDecision.status', 'Authorised')
            ->expectField('authorisationDecision.reasonCode', 'APPROVED')
            ->expectField('authorisationDecision.statusCode', 'APPROVED')
            ->expectField('balanceMutations.0.type', 'AuthorisedOutgoing')
            ->expectField('balanceMutations.0.balanceBefore.value', 221190)
            ->expectField('balanceMutations.0.balanceAfter.value', 221163)
            ->expectField('balanceMutations.0.mutationAmount.value', -2700)
            ->expectField('merchantData.mcc', '5813')
            ->expectField('merchantData.merchantId', '000123450000123')
            ->expectField('merchantData.nameLocation.city', 'Amsterdam')
            ->expectField('merchantData.nameLocation.country', 'NLD')
            ->expectField('paymentInstrument.id', 'PI123ABCDEFGHIJKLMN456789')
            ->expectField('paymentInstrument.status', PaymentInstrument::STATUS_ACTIVE)
            ->expectField('paymentInstrument.type', PaymentInstrument::TYPE_CARD)
            ->expectField('paymentInstrument.card.brand', 'mc')
            ->expectField('paymentInstrument.card.lastFour', '0000')
            ->expectField('paymentInstrument.card.expiration.month', '09')
            ->expectField('paymentInstrument.card.expiration.year', '2027')
            ->expectField('paymentInstrument.card.authentication.email', 'john.doe@provider.com')
            ->expectField('transactionRulesResult.allHardBlockRulesPassed', true)
            ->expectField('transactionRulesResult.score', 80)
            ->expectField('validationResult.0.type', 'TransactionValidation')
            ->expectField('validationResult.0.result', 'valid')
            ->expectField('validationResult.1.result', 'notValidated')
            ->expectUnknownFieldsAreIgnored()
            ->expectOtherTypedGettersReturnNull()
            ->expectMissingFieldYieldsNull('id')
            ->expectMissingFieldYieldsNull('authCode')
            ->expectMissingFieldYieldsNull('merchantData.nameLocation.city');
    }
}
