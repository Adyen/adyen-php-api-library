<?php

namespace Adyen\Service\ResourceModel\Notification;

/**
 * @deprecated Please consider using the model based services instead (suffix -Api.php)
 * @see \Adyen\Service\BalancePlatform\
 * @see \Adyen\Service\Transfers\
 */
class GetNotificationConfigurationList extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;

    /**
     * GetNotificationConfigurationList constructor.
     * @param $service
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpointNotification') .
            '/' . $service->getClient()->getApiNotificationVersion() . '/getNotificationConfigurationList';
        parent::__construct($service, $this->endpoint);
    }
}
