<?php

namespace Adyen\Service\ResourceModel\Account;

/**
 * @deprecated Please consider using the BalancePlatform and LegalEntityManagement services instead
 * @see \Adyen\Service\BalancePlatform\
 * @see \Adyen\Service\LegalEntityManagement\
 */
class DeleteBankAccounts extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;

    /**
     * DeleteBankAccounts constructor.
     * @param $service
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpointAccount') .
            '/' . $service->getClient()->getApiAccountVersion() . '/deleteBankAccounts';
        parent::__construct($service, $this->endpoint);
    }
}
