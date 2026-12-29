<?php

namespace Adyen\Service\ResourceModel\Notification;

/**
 * @deprecated Please consider using the model based services instead (suffix -Api.php)
 * @see \Adyen\Service\BalancePlatform\
 * @see \Adyen\Service\Transfers\
 */
class TestNotificationConfiguration extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;

    /**
     * TestNotificationConfiguration constructor.
     * @param $service
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpointNotification') .
            '/' . $service->getClient()->getApiNotificationVersion() . '/testNotificationConfiguration';
        parent::__construct($service, $this->endpoint);
    }
}
