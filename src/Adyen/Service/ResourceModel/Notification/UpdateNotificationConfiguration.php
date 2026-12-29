<?php

namespace Adyen\Service\ResourceModel\Notification;

/**
 * @deprecated Please consider using the model based services instead (suffix -Api.php)
 * @see \Adyen\Service\BalancePlatform\
 * @see \Adyen\Service\Transfers\
 */
class UpdateNotificationConfiguration extends \Adyen\Service\AbstractResource
{
    /**
     * @var string
     */
    protected $endpoint;

    /**
     * UpdateNotificationConfiguration constructor.
     * @param $service\
     */
    public function __construct($service)
    {
        $this->endpoint = $service->getClient()->getConfig()->get('endpointNotification') .
            '/' . $service->getClient()->getApiNotificationVersion() . '/updateNotificationConfiguration';
        parent::__construct($service, $this->endpoint);
    }
}
