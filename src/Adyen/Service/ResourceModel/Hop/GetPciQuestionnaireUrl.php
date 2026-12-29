<?php

namespace Adyen\Service\ResourceModel\Hop;

/**
 * @deprecated Please consider using the LegalEntityManagement services instead
 * @see \Adyen\Service\LegalEntityManagement\
 */
class GetPciQuestionnaireUrl extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;

    /**
     * GetPciQuestionnaireUrl constructor.
     * @param $service
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpointHop') .
            '/' . $service->getClient()->getApiHopVersion() . '/getPciQuestionnaireUrl';
        parent::__construct($service, $this->endpoint);
    }
}
