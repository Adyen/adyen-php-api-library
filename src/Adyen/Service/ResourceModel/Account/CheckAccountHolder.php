<?php

namespace Adyen\Service\ResourceModel\Account;

use Adyen\Service;

/**
 * @deprecated Please consider using the BalancePlatform and LegalEntityManagement services instead
 * @see \Adyen\Service\BalancePlatform\
 * @see \Adyen\Service\LegalEntityManagement\
 */
class CheckAccountHolder extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;

    /**
     *
     * @param Service $service
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpointAccount') .
            '/' . $service->getClient()->getApiAccountVersion() . '/checkAccountHolder';
        parent::__construct($service, $this->endpoint);
    }
}
